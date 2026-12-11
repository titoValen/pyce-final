<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table('tattoo_artists')]
/**
 * Representa a un tatuador que ofrece servicios en el estudio.
 */
class TattooArtist extends Model
{
    /** @var string Clave primaria de la tabla. */
    protected $primaryKey = "id";

    /** @var array<int, string> Atributos que pueden asignarse masivamente. */
    protected $fillable = ['name', 'specialty', 'bio', 'photo'];

    /**
    * Obtiene los servicios ofrecidos por el tatuador.
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(
            Service::class,
            'service_tattoo_artist',
            'tattoo_artist_id',
            'service_id'
        );
    }
}
