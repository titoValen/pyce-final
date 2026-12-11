<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table("users")]
/**
 * Representa una cuenta regular o administrativa.
 */
class User extends Authenticatable
{
    use HasFactory;

    /** @var string Clave primaria de la tabla. */
    protected $primaryKey = "id";

    /** @var array<int, string> Atributos que pueden asignarse masivamente. */
    protected $fillable = ['name', 'email', 'password', 'role'];

    /**
    * Obtiene las publicaciones creadas por el usuario.
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    /** Obtiene los contratos de servicios asociados al usuario. */
    public function serviceContracts(): HasMany
    {
        return $this->hasMany(ServiceContract::class, 'user_id');
    }
}
