<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Crea y elimina la tabla intermedia de tatuadores y servicios.
 */
return new class extends Migration
{
    /**
    * Run the migration.
     */
    public function up(): void
    {
        Schema::create('service_tattoo_artist', function (Blueprint $table) {
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->foreignId('tattoo_artist_id')->constrained('tattoo_artists')->cascadeOnDelete();
            $table->primary(['service_id', 'tattoo_artist_id']);
        });
    }

    /**
    * Reverse the migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_tattoo_artist');
    }
};
