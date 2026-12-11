<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Crea y elimina la tabla de solicitudes de turno.
 */
return new class extends Migration
{
    /**
    * Run the migration.
     */
    public function up(): void
    {
        Schema::create('appointment_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->dateTime('requested_for');
            $table->text('message')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
    * Reverse the migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_requests');
        Schema::dropIfExists('solicitudes_turno');
    }
};
