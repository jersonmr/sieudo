<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Respuesta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pregunta_id',
        'respuesta',
    ];

    /**
     * Get the user that owns the respuesta.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the pregunta that owns the respuesta.
     */
    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class);
    }
}
