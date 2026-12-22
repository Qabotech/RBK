<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bewertungen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laden_id')->constrained('ladens')->cascadeOnDelete();
            $table->string('name', 80);
            $table->unsignedTinyInteger('sterne');        // general customer rating 1–5
            $table->unsignedTinyInteger('halal_sterne');  // how halal the customer thinks it is 1–5
            $table->text('kommentar')->nullable();
            $table->boolean('freigegeben')->default(true); // moderation switch
            $table->string('ip_hash', 64)->nullable();     // hashed, for spam limits only
            $table->timestamps();

            $table->index(['laden_id', 'freigegeben']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bewertungen');
    }
};
