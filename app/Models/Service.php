<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Table('services')]
/**
 * Representa un servicio ofrecido por el estudio.
 */
class Service extends Model
{
    /** @var string Clave primaria de la tabla. */
    protected $primaryKey = "id";

    /** @var array<int, string> Atributos que pueden asignarse masivamente. */
    protected $fillable = ['name', 'description', 'base_price', 'estimated_duration', 'style', 'image', 'is_active'];

    /** @var array<string, string> Conversión de atributos del modelo. */
    protected $casts = [
        'is_active' => 'boolean',
        'base_price' => 'decimal:2',
    ];

    /**
    * Obtiene las solicitudes de turno del servicio.
     */
    public function appointmentRequests(): HasMany
    {
        return $this->hasMany(AppointmentRequest::class, 'service_id');
    }

    /** Obtiene los contratos asociados al servicio. */
    public function serviceContracts(): HasMany
    {
        return $this->hasMany(ServiceContract::class, 'service_id');
    }

    /**
    * Obtiene los tatuadores asociados al servicio.
     */
    public function tattooArtists(): BelongsToMany
    {
        return $this->belongsToMany(
            TattooArtist::class,
            'service_tattoo_artist',
            'service_id',
            'tattoo_artist_id'
        );
    }

    /** Devuelve el precio con formato local. */
    public function getFormattedPriceAttribute(): string
    {
        return (float) $this->base_price <= 0
            ? 'Sin cargo'
            : '$' . number_format((float) $this->base_price, 0, ',', '.');
    }

    /** Devuelve la duración estimada en un formato legible. */
    public function getReadableDurationAttribute(): string
    {
        $duration = Carbon::parse($this->estimated_duration);

        return $duration->format('G\h i\m');
    }
}
