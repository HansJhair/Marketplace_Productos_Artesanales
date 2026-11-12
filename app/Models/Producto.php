<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $fillable = [
        'user_id',
        'nombre',
        'categoria',
        'precio',
        'descripcion',
        'estado'
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }
}
