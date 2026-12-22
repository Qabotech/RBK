<?php

namespace Database\Seeders;

use App\Models\Besitzer;
use App\Models\Bewertung;
use App\Models\Kategorie;
use App\Models\Laden;
use App\Models\Ort;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Fictional demo businesses (ist_demo = true). Names, addresses and reviews are made up.
 * Re-runnable: removes previous demo rows first.
 */
class DemoDataSeeder extends Seeder
{
    private const IMG = 'https://images.unsplash.com/photo-%s?w=1200&q=70&auto=format&fit=crop';

    public function run(): void
    {
        mt_srand(786);

        DB::transaction(function () {
            Laden::where('ist_demo', true)->delete(); // cascades bilder + bewertungen

            $kategorien = collect([
                ['Restaurant', 'restaurant', 'fa-utensils'],
                ['Imbiss & Döner', 'imbiss', 'fa-burger'],
                ['Metzgerei', 'metzgerei', 'fa-drumstick-bite'],
                ['Supermarkt', 'supermarkt', 'fa-cart-shopping'],
                ['Bäckerei & Café', 'baeckerei-cafe', 'fa-mug-hot'],
                ['Süßwaren', 'suesswaren', 'fa-candy-cane'],
            ])->mapWithKeys(fn ($k, $i) => [$k[1] => Kategorie::updateOrCreate(
                ['slug' => $k[1]],
                ['name' => $k[0], 'icon' => $k[2], 'sortierung' => $i]
            )]);

            $orte = collect([
                ['97070', 'Würzburg'],
                ['97080', 'Würzburg-Lengfeld'],
                ['97225', 'Zellingen'],
                ['97318', 'Kitzingen'],
                ['97421', 'Schweinfurt'],
            ])->mapWithKeys(fn ($o) => [$o[1] => Ort::firstOrCreate(['plz' => $o[0], 'name' => $o[1]])]);

            foreach ($this->laeden() as $l) {
                $besitzer = Besitzer::firstOrCreate(['name' => $l['besitzer']]);

                $laden = Laden::create([
                    'name' => $l['name'],
                    'slug' => Str::slug($l['name']),
                    'kategorie_id' => $kategorien[$l['kategorie']]->id,
                    'ort_id' => $orte[$l['ort']]->id,
                    'besiter_id' => $besitzer->id,
                    'strasse' => $l['strasse'],
                    'beschreibung' => $l['beschreibung'],
                    'telefon' => '0931 '.mt_rand(100000, 999999),
                    'titelbild_url' => sprintf(self::IMG, $l['bilder'][0]),
                    'halal_bewertung' => $l['halal'],
                    'halal_zertifiziert' => $l['zertifizierer'] !== null,
                    'zertifizierer' => $l['zertifizierer'],
                    'halal_kriterien' => $l['kriterien'],
                    'geprueft_am' => now()->subDays(mt_rand(5, 200))->toDateString(),
                    'ist_demo' => true,
                ]);

                foreach ($l['bilder'] as $i => $id) {
                    $laden->bilder()->create(['url' => sprintf(self::IMG, $id), 'alt' => $l['name'], 'sortierung' => $i]);
                }

                $this->bewertungen($laden, $l['halal']);
            }
        });
    }

    private function bewertungen(Laden $laden, float $halal): void
    {
        $namen = ['Aylin K.', 'Yusuf B.', 'Fatima S.', 'Omar A.', 'Leyla D.', 'Hamza R.', 'Mariam T.',
            'Ibrahim N.', 'Sara M.', 'Bilal H.', 'Amina Ö.', 'Khalid Z.', 'Elif Y.', 'Tarek F.'];

        $texte = [
            'hoch' => [
                'Zertifikat hängt sichtbar aus, Personal beantwortet alle Fragen zur Herkunft.',
                'Kein Alkohol, kein Schwein, alles transparent. Hier gehe ich mit gutem Gewissen hin.',
                'Sehr sauber und ehrlich. Man merkt, dass Halal hier ernst genommen wird.',
                'Super lecker und 100 % halal laut Inhaber. Gerne wieder!',
            ],
            'mittel' => [
                'Fleisch ist halal, aber es wird auch Alkohol ausgeschenkt.',
                'Essen gut, aber zur Zubereitung (getrennte Grills?) gab es keine klare Antwort.',
                'Halal-Fleisch ja, Zertifikat konnte man mir aber nicht zeigen.',
                'Geschmacklich top, beim Halal-Status bin ich mir nicht ganz sicher.',
            ],
            'niedrig' => [
                'Auf Nachfrage wusste niemand, woher das Fleisch kommt.',
                'Es gibt auch Schweinefleisch auf der Karte, gleiche Fritteuse. Für mich nicht halal.',
                'Schild „Halal“ an der Tür, aber keine Belege. Lieber vorsichtig sein.',
            ],
        ];

        $stufe = $halal >= 4 ? 'hoch' : ($halal >= 2.5 ? 'mittel' : 'niedrig');
        $anzahl = mt_rand(3, 9);
        $vergeben = array_rand(array_flip($namen), $anzahl);

        foreach ((array) $vergeben as $name) {
            $halalSterne = max(1, min(5, (int) round($halal + mt_rand(-10, 10) / 10)));
            Bewertung::create([
                'laden_id' => $laden->id,
                'name' => $name,
                'sterne' => mt_rand(3, 5),
                'halal_sterne' => $halalSterne,
                'kommentar' => $texte[$stufe][array_rand($texte[$stufe])],
                'freigegeben' => true,
                'created_at' => $datum = now()->subDays(mt_rand(1, 300)),
                'updated_at' => $datum,
            ]);
        }
    }

    private function laeden(): array
    {
        $k = fn (bool ...$v) => array_combine(
            array_keys(Laden::HALAL_KRITERIEN),
            array_pad($v, count(Laden::HALAL_KRITERIEN), false)
        );
        // order: halal_fleisch, kein_schwein, kein_alkohol, getrennte_zubereitung, zutaten_transparent, gebetsraum

        return [
            ['name' => 'Restaurant Al-Bahar', 'kategorie' => 'restaurant', 'ort' => 'Würzburg', 'strasse' => 'Musterstraße 12',
                'besitzer' => 'Demo Inhaber 1', 'halal' => 4.8, 'zertifizierer' => 'Demo Halal-Zertifizierungsstelle',
                'kriterien' => $k(true, true, true, true, true, true),
                'beschreibung' => 'Arabische und mediterrane Küche, Fisch und Grillgerichte. Komplett alkoholfrei, mit eigenem Gebetsraum.',
                'bilder' => ['1517248135467-4c7edcad34c4', '1414235077428-338989a2e8c0', '1544025162-d76694265947']],
            ['name' => 'Anatolia Grillhaus', 'kategorie' => 'restaurant', 'ort' => 'Würzburg', 'strasse' => 'Beispielgasse 4',
                'besitzer' => 'Demo Inhaber 2', 'halal' => 3.5, 'zertifizierer' => null,
                'kriterien' => $k(true, true, false, true, true),
                'beschreibung' => 'Türkische Grillspezialitäten vom Holzkohlegrill. Fleisch halal, Bier und Wein auf der Karte.',
                'bilder' => ['1555396273-367ea4eb4db5', '1529193591184-b1d58069ecdd', '1600891964092-4316c288032e']],
            ['name' => 'Bella Napoli Demo', 'kategorie' => 'restaurant', 'ort' => 'Kitzingen', 'strasse' => 'Am Demoplatz 8',
                'besitzer' => 'Demo Inhaber 3', 'halal' => 1.5, 'zertifizierer' => null,
                'kriterien' => $k(false, false, false, false, true),
                'beschreibung' => 'Italienische Pizzeria. Einige Pizzen mit Halal-Salami, aber auch Schinken und Wein im Angebot.',
                'bilder' => ['1513104890138-7c749659a591', '1565299624946-b28f40a0ae38']],
            ['name' => 'Persepolis Küche', 'kategorie' => 'restaurant', 'ort' => 'Schweinfurt', 'strasse' => 'Testallee 21',
                'besitzer' => 'Demo Inhaber 4', 'halal' => 4.3, 'zertifizierer' => null,
                'kriterien' => $k(true, true, true, true, true),
                'beschreibung' => 'Persische Spezialitäten wie Kebab Koobideh und Ghormeh Sabzi. Alkoholfrei, Fleisch vom Halal-Metzger.',
                'bilder' => ['1504674900247-0877df9cc836', '1559339352-11d035aa65de']],

            ['name' => 'Mister Döner Demo', 'kategorie' => 'imbiss', 'ort' => 'Würzburg', 'strasse' => 'Musterstraße 55',
                'besitzer' => 'Demo Inhaber 5', 'halal' => 4.0, 'zertifizierer' => 'Demo Halal-Zertifizierungsstelle',
                'kriterien' => $k(true, true, true, false, true),
                'beschreibung' => 'Döner, Dürüm und Lahmacun. Zertifiziertes Kalbfleisch, Fritteuse wird auch für Chicken Nuggets genutzt.',
                'bilder' => ['1529042410759-befb1204b468', '1561651823-34feb02250e4']],
            ['name' => 'Burger Garage', 'kategorie' => 'imbiss', 'ort' => 'Würzburg-Lengfeld', 'strasse' => 'Beispielweg 3',
                'besitzer' => 'Demo Inhaber 6', 'halal' => 2.5, 'zertifizierer' => null,
                'kriterien' => $k(true, false, false, false, false),
                'beschreibung' => 'Smash-Burger mit Halal-Rind. Bacon-Burger wird jedoch auf demselben Grill zubereitet.',
                'bilder' => ['1550547660-d9450f859349', '1586190848861-99aa4a171e90']],
            ['name' => 'Falafel Freunde', 'kategorie' => 'imbiss', 'ort' => 'Zellingen', 'strasse' => 'Hauptstraße 1a (Demo)',
                'besitzer' => 'Demo Inhaber 7', 'halal' => 4.6, 'zertifizierer' => null,
                'kriterien' => $k(true, true, true, true, true),
                'beschreibung' => 'Vegetarischer Imbiss mit Falafel, Hummus und Halloumi. Kein Fleisch außer Halal-Hähnchen.',
                'bilder' => ['1608039829572-78524f79c4c7', '1603360946369-dc9bb6258143']],

            ['name' => 'Metzgerei Bereket', 'kategorie' => 'metzgerei', 'ort' => 'Würzburg', 'strasse' => 'Beispielgasse 17',
                'besitzer' => 'Demo Inhaber 8', 'halal' => 5.0, 'zertifizierer' => 'Demo Halal-Zertifizierungsstelle',
                'kriterien' => $k(true, true, true, true, true),
                'beschreibung' => 'Halal-Metzgerei mit Lamm, Rind und Geflügel. Schlachtnachweise liegen im Laden aus.',
                'bilder' => ['1603360946369-dc9bb6258143', '1544025162-d76694265947']],
            ['name' => 'Fleischerei Demo-Nord', 'kategorie' => 'metzgerei', 'ort' => 'Schweinfurt', 'strasse' => 'Testallee 2',
                'besitzer' => 'Demo Inhaber 9', 'halal' => 3.0, 'zertifizierer' => null,
                'kriterien' => $k(true, true, true, false, false),
                'beschreibung' => 'Kleine Metzgerei mit Halal-Theke. Herkunftsnachweise auf Nachfrage, kein Zertifikat.',
                'bilder' => ['1600891964092-4316c288032e']],

            ['name' => 'Orient Markt', 'kategorie' => 'supermarkt', 'ort' => 'Würzburg', 'strasse' => 'Am Demoplatz 30',
                'besitzer' => 'Demo Inhaber 10', 'halal' => 4.5, 'zertifizierer' => 'Demo Halal-Zertifizierungsstelle',
                'kriterien' => $k(true, true, true, true, true),
                'beschreibung' => 'Großer orientalischer Supermarkt mit Frischfleisch-Theke, Gewürzen, Obst und Gemüse.',
                'bilder' => ['1542838132-92c53300491e', '1534723452862-4c874018d66d']],
            ['name' => 'Sultan Lebensmittel', 'kategorie' => 'supermarkt', 'ort' => 'Kitzingen', 'strasse' => 'Musterstraße 9',
                'besitzer' => 'Demo Inhaber 11', 'halal' => 3.8, 'zertifizierer' => null,
                'kriterien' => $k(true, true, true, false, true),
                'beschreibung' => 'Lebensmittel aus der Türkei und dem Balkan. Fleischprodukte halal gekennzeichnet.',
                'bilder' => ['1534723452862-4c874018d66d']],
            ['name' => 'Asia & Halal Shop', 'kategorie' => 'supermarkt', 'ort' => 'Würzburg-Lengfeld', 'strasse' => 'Beispielweg 14',
                'besitzer' => 'Demo Inhaber 12', 'halal' => 2.0, 'zertifizierer' => null,
                'kriterien' => $k(true, false, false, false, false),
                'beschreibung' => 'Asiatische Produkte mit kleiner Halal-Ecke. Alkohol und Schweinefleisch werden ebenfalls verkauft.',
                'bilder' => ['1542838132-92c53300491e']],

            ['name' => 'Café Simit', 'kategorie' => 'baeckerei-cafe', 'ort' => 'Würzburg', 'strasse' => 'Musterstraße 77',
                'besitzer' => 'Demo Inhaber 13', 'halal' => 4.7, 'zertifizierer' => null,
                'kriterien' => $k(false, true, true, true, true),
                'beschreibung' => 'Türkisches Frühstück, Simit, Börek und Tee. Gelatinefreie Backwaren.',
                'bilder' => ['1509440159596-0249088772ff', '1495474472287-4d71bcdd2085']],
            ['name' => 'Bäckerei Demo-Brot', 'kategorie' => 'baeckerei-cafe', 'ort' => 'Zellingen', 'strasse' => 'Hauptstraße 40 (Demo)',
                'besitzer' => 'Demo Inhaber 14', 'halal' => 2.8, 'zertifizierer' => null,
                'kriterien' => $k(false, true, false, false, true),
                'beschreibung' => 'Klassische Bäckerei. Zutatenliste für alle Produkte verfügbar, einige Kuchen enthalten Gelatine oder Alkohol.',
                'bilder' => ['1509440159596-0249088772ff']],
            ['name' => 'Rösterei Mokka', 'kategorie' => 'baeckerei-cafe', 'ort' => 'Schweinfurt', 'strasse' => 'Testallee 9',
                'besitzer' => 'Demo Inhaber 15', 'halal' => 4.2, 'zertifizierer' => null,
                'kriterien' => $k(false, true, true, false, true),
                'beschreibung' => 'Kaffeerösterei mit arabischem Kaffee, Datteln und hausgemachtem Kuchen.',
                'bilder' => ['1501339847302-ac426a4a7cbb', '1495474472287-4d71bcdd2085']],

            ['name' => 'Baklava Palast', 'kategorie' => 'suesswaren', 'ort' => 'Würzburg', 'strasse' => 'Beispielgasse 2',
                'besitzer' => 'Demo Inhaber 16', 'halal' => 4.9, 'zertifizierer' => 'Demo Halal-Zertifizierungsstelle',
                'kriterien' => $k(false, true, true, true, true),
                'beschreibung' => 'Baklava, Künefe und Lokum aus eigener Herstellung. Zertifiziert, ohne Gelatine und Alkohol.',
                'bilder' => ['1569917761875-e2897cee7d80', '1565982540206-bb4f9d4e3fa4']],
        ];
    }
}
