<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Crea y elimina la tabla de tatuadores.
 */
return new class extends Migration
{
    /**
    * Run the migration.
     */
    public function up(): void
    {
        Schema::create('tattoo_artists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialty');
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
    * Reverse the migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tattoo_artists');
    }
};
