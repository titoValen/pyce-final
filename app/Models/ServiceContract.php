<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('service_contracts')]
/** Representa un contrato de servicio asociado a un usuario. */
class ServiceContract extends Model
{
    /** Estado de una contratación vigente. */
    public const ACTIVE = 'active';

    /** Estado de una contratación pendiente de pago. */
    public const PENDING = 'pending';

    /** Estado de una contratación cuyo pago falló. */
    public const FAILED = 'failed';

    /** Estado de una contratación cancelada por el cliente. */
    public const CANCELLED = 'cancelled';

    protected $fillable = ['user_id', 'service_id', 'contracted_at', 'status'];

    protected $casts = [
        'contracted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function mercadoPagoPayment(): HasOne
    {
        return $this->hasOne(MercadoPagoPayment::class, 'service_contract_id');
    }
}