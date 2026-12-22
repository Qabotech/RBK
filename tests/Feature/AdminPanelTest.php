<?php

namespace Tests\Feature;

use App\Filament\Resources\Bewertungs\BewertungResource;
use App\Filament\Resources\Bewertungs\Pages\ListBewertungs;
use App\Filament\Resources\Ladens\LadenResource;
use App\Filament\Resources\Ladens\Pages\CreateLaden;
use App\Filament\Resources\Ladens\Pages\EditLaden;
use App\Models\Bewertung;
use App\Models\Kategorie;
use App\Models\Laden;
use App\Models\Ort;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoDataSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->forceFill(['is_admin' => true])->save();
    }

    public function test_guests_are_sent_to_login_and_non_admins_are_refused(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_every_page(): void
    {
        $this->actingAs($this->admin);
        $laden = Laden::first();

        foreach (['/admin', '/admin/laeden', '/admin/laeden/create', "/admin/laeden/{$laden->slug}/edit",
            '/admin/bewertungen', '/admin/kategorien', '/admin/orte', '/admin/profile'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_can_create_a_business_with_halal_criteria(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(CreateLaden::class)
            ->fillForm([
                'name' => 'Neuer Testladen',
                'slug' => 'neuer-testladen',
                'kategorie_id' => Kategorie::first()->id,
                'ort_id' => Ort::first()->id,
                'halal_bewertung' => 4.5,
                'halal_zertifiziert' => true,
                'zertifizierer' => 'Test-Stelle',
                'halal_kriterien' => ['kein_schwein', 'kein_alkohol'],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $laden = Laden::where('slug', 'neuer-testladen')->firstOrFail();
        $this->assertTrue($laden->halal_kriterien['kein_schwein']);
        $this->assertFalse($laden->halal_kriterien['halal_fleisch']);
        $this->assertSame(4.5, $laden->halal_bewertung);

        // shows up in the public API
        $this->getJson('/api/laeden/neuer-testladen')->assertOk()->assertJsonPath('data.halal.zertifizierer', 'Test-Stelle');
    }

    public function test_edit_form_loads_stored_criteria(): void
    {
        $this->actingAs($this->admin);
        $laden = Laden::where('slug', 'metzgerei-bereket')->first();

        $state = Livewire::test(EditLaden::class, ['record' => $laden->getRouteKey()])->get('data.halal_kriterien');

        $this->assertEqualsCanonicalizing(
            ['halal_fleisch', 'kein_schwein', 'kein_alkohol', 'getrennte_zubereitung', 'zutaten_transparent'],
            array_values($state)
        );
    }

    public function test_admin_can_hide_and_approve_reviews(): void
    {
        $this->actingAs($this->admin);
        $bewertung = Bewertung::first();

        Livewire::test(ListBewertungs::class)
            ->callAction(TestAction::make('verbergen')->table($bewertung));
        $this->assertFalse($bewertung->fresh()->freigegeben);

        Livewire::test(ListBewertungs::class)
            ->callAction(TestAction::make('freigeben')->table($bewertung));
        $this->assertTrue($bewertung->fresh()->freigegeben);
    }

    public function test_pending_reviews_show_a_navigation_badge(): void
    {
        $this->assertNull(BewertungResource::getNavigationBadge());
        Bewertung::limit(2)->update(['freigegeben' => false]);
        $this->assertSame('2', BewertungResource::getNavigationBadge());
    }

    public function test_admin_command_creates_admin(): void
    {
        $this->artisan('rbk:admin', ['email' => 'chef@example.com'])
            ->expectsOutputToContain('Admin angelegt')
            ->assertSuccessful();

        $this->assertTrue(User::where('email', 'chef@example.com')->first()->is_admin);
    }
}
