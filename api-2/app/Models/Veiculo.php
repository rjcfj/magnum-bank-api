<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Veiculo extends Model
{

    use HasFactory;

    protected $fillable = [
        'codigo',
        'marca_id',
        'modelo',
        'observacoes'
    ];
}
