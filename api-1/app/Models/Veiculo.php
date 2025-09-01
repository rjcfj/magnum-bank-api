<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    protected $fillable = ['codigo', 'modelo', 'observacoes', 'marca_id'];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }
}
