<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mueble extends Model
{
    protected $fillable = ['nombre', 'material', 'precio', 'stock', 'proveedor_id', 'imagen'];

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }
}