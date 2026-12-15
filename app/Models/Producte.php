<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Model;

class Producte extends Model
{
    protected $table = 'productes';

    protected $fillable = ['sku', 'nom', 'plataforma', 'preu_venda'];

    protected function casts(): array
    {
        return [
            'plataforma' => Plataforma::class,
            'preu_venda' => 'decimal:2',
        ];
    }
}
