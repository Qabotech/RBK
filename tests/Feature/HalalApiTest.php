<?php

namespace Tests\Feature;

use App\Models\Laden;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalalApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoDataSeeder::class);
    }

    public function test_lists_categories_with_counts(): void
    {
        $this->getJson('/api/kategorien')
            ->assertOk()
            ->assertJsonCount(6, 'data')
            ->assertJsonPath('data.0.slug', 'restaurant');
    }

    public function test_lists_businesses_sorted_by_halal_rating(): void
    {
        $res = $this->getJson('/api/laeden?per_page=50')->assertOk();

        $scores = collect($res->json('data'))->pluck('halal.bewertung');
        $this->assertSame($scores->sortDesc()->values()->all(), $scores->all());
        $res->assertJsonStructure(['data' => [[
            'slug', 'name', 'adresse', 'titelbild', 'kunden_sterne', 'bewertungen_anzahl',
            'kategorie' => ['slug'], 'halal' => ['bewertung', 'zertifiziert', 'community', 'kriterien'],
        ]], 'meta' => ['total']]);
    }

    public function test_filters_by_category_certification_and_search(): void
    {
        $this->getJson('/api/laeden?kategorie=metzgerei')->assertJsonPath('meta.total', 2);

        $zert = $this->getJson('/api/laeden?zertifiziert=1&per_page=50')->json('data');
        $this->assertNotEmpty($zert);
        $this->assertTrue(collect($zert)->every(fn ($l) => $l['halal']['zertifiziert']));

        $this->getJson('/api/laeden?q=Baklava')->assertJsonPath('data.0.slug', 'baklava-palast');
    }

    public function test_shows_business_details_with_images_and_reviews(): void
    {
        $this->getJson('/api/laeden/baklava-palast')
            ->assertOk()
            ->assertJsonPath('data.name', 'Baklava Palast')
            ->assertJsonStructure(['data' => ['telefon', 'bilder' => [['url']], 'bewertungen' => [['name', 'sterne', 'halal_sterne', 'datum']]]]);

        $this->getJson('/api/laeden/gibt-es-nicht')->assertNotFound();
    }

    public function test_customer_can_post_a_review_and_it_updates_the_count(): void
    {
        $vorher = Laden::where('slug', 'orient-markt')->first()->bewertungen()->count();

        $this->postJson('/api/laeden/orient-markt/bewertungen', [
            'name' => 'Test Kunde', 'sterne' => 5, 'halal_sterne' => 5, 'kommentar' => 'Alles halal.',
        ])->assertCreated()->assertJsonPath('data.name', 'Test Kunde')->assertJsonMissingPath('data.ip_hash');

        $this->getJson('/api/laeden/orient-markt')->assertJsonPath('data.bewertungen_anzahl', $vorher + 1);
    }

    public function test_review_validation_and_honeypot(): void
    {
        $this->postJson('/api/laeden/orient-markt/bewertungen', ['name' => 'X', 'sterne' => 9])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'sterne', 'halal_sterne']);

        $this->postJson('/api/laeden/orient-markt/bewertungen', [
            'name' => 'Bot', 'sterne' => 5, 'halal_sterne' => 5, 'website' => 'http://spam',
        ])->assertJsonValidationErrors(['website']);
    }

    public function test_reviews_are_rate_limited(): void
    {
        $payload = ['name' => 'Spam Test', 'sterne' => 1, 'halal_sterne' => 1];
        foreach (range(1, 3) as $_) {
            $this->postJson('/api/laeden/orient-markt/bewertungen', $payload)->assertCreated();
        }
        $this->postJson('/api/laeden/orient-markt/bewertungen', $payload)->assertTooManyRequests();
    }

    public function test_unapproved_reviews_are_hidden(): void
    {
        config(['rbk.bewertungen_sofort_freigeben' => false]);
        $this->postJson('/api/laeden/orient-markt/bewertungen', ['name' => 'Versteckt', 'sterne' => 5, 'halal_sterne' => 5])
            ->assertCreated();

        $namen = collect($this->getJson('/api/laeden/orient-markt')->json('data.bewertungen'))->pluck('name');
        $this->assertNotContains('Versteckt', $namen);
    }

    public function test_seeder_is_rerunnable(): void
    {
        $this->seed(DemoDataSeeder::class);
        $this->assertSame(16, Laden::count());
    }
}
