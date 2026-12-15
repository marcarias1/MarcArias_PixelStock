<?php

namespace App\Models;

use App\Enums\Departament;
use Illuminate\Database\Eloquent\Model;

class Empleat extends Model
{
    protected $table = 'empleats';

    protected $fillable = ['nom', 'email', 'departament', 'hores_setmanals', 'sou', 'telefon'];

    protected function casts(): array
    {
        return [
            'departament' => Departament::class,
            'sou' => 'decimal:2',
        ];
    }
}
