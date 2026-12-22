<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bilders', function (Blueprint $table) {
            $table->foreignId('laden_id')->nullable()->constrained('ladens')->cascadeOnDelete();
            $table->string('url')->nullable();
            $table->string('alt')->nullable();
            $table->unsignedSmallInteger('sortierung')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('bilders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('laden_id');
            $table->dropColumn(['url', 'alt', 'sortierung']);
        });
    }
};
