<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pregunta extends Model
{
    use HasFactory;

    protected $fillable = [
        'pregunta',
    ];

    /**
     * Get the respuestas for the pregunta.
     */
    public function respuestas()
    {
        return $this->hasMany(Respuesta::class);
    }
}
