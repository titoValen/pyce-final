<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Registra los pagos de Mercado Pago asociados a una contratación. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mercado_pago_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('service_contract_id')->constrained('service_contracts')->cascadeOnDelete();
            $table->string('external_reference')->unique();
            $table->string('mercado_pago_payment_id')->nullable()->unique();
            $table->string('preference_id')->nullable()->unique();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('ARS');
            $table->string('status')->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mercado_pago_payments');
    }
};
