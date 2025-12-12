<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registro extends Model
{
     /**
     * Los atributos que se pueden asignar de forma masiva.
     * Esto es SEGURIDAD: solo estos campos se pueden llenar con Registro::create()
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'user_id' // Para que el controlador pueda asignarlo con auth()->id()
    ];

    /**
     * Relación: Un Registro pertenece a un Usuario.
     * Esto permite hacer: $registro->user (para obtener datos del dueño)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
