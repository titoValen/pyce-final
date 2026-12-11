<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('appointment_requests')]
/**
 * Representa una solicitud de turno enviada por un cliente.
 */
class AppointmentRequest extends Model
{
    /** Estado inicial de una solicitud de turno. */
    public const PENDING = 'pending';

    /** Estado de una solicitud de turno aceptada. */
    public const CONFIRMED = 'confirmed';

    /** Estado de una solicitud de turno rechazada. */
    public const CANCELLED = 'cancelled';

    /** @var string Clave primaria de la tabla. */
    protected $primaryKey = "id";

    /** @var array<int, string> Atributos que pueden asignarse masivamente. */
    protected $fillable = ['name', 'email', 'phone', 'requested_for', 'message', 'status', 'service_id'];

    /** @var array<string, string> Conversión de atributos del modelo. */
    protected $casts = [
        'requested_for' => 'datetime',
    ];

    /**
    * Obtiene el servicio asociado a la solicitud.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
