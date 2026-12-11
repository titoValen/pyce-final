<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('mercado_pago_payments')]
/** Representa un intento de pago de Mercado Pago para una contratación. */
class MercadoPagoPayment extends Model
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'service_contract_id',
        'external_reference',
        'mercado_pago_payment_id',
        'preference_id',
        'amount',
        'currency',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /** Obtiene el usuario dueño del intento de pago. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Obtiene la contratación asociada al pago. */
    public function serviceContract(): BelongsTo
    {
        return $this->belongsTo(ServiceContract::class);
    }
}
