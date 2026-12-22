<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ladens', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->foreignId('kategorie_id')->nullable()->after('slug')->constrained('kategorien')->nullOnDelete();
            $table->string('strasse')->nullable();
            $table->text('beschreibung')->nullable();
            $table->string('telefon')->nullable();
            $table->string('website')->nullable();
            $table->string('titelbild_url')->nullable();

            // Our (editorial) halal assessment, 0.0 – 5.0 "moons"
            $table->decimal('halal_bewertung', 2, 1)->nullable();
            $table->boolean('halal_zertifiziert')->default(false);
            $table->string('zertifizierer')->nullable();
            // e.g. {"halal_fleisch":true,"kein_schwein":true,"kein_alkohol":false,...}
            $table->json('halal_kriterien')->nullable();
            $table->date('geprueft_am')->nullable();
            $table->boolean('ist_demo')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('ladens', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategorie_id');
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug', 'strasse', 'beschreibung', 'telefon', 'website', 'titelbild_url',
                'halal_bewertung', 'halal_zertifiziert', 'zertifizierer', 'halal_kriterien',
                'geprueft_am', 'ist_demo',
            ]);
        });
    }
};
