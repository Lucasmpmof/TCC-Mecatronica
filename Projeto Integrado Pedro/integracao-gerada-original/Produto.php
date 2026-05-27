<?php
// app/Models/Produto.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = ['slug', 'nome', 'preco', 'custo', 'servo_num', 'ativo'];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    // Retorna só os produtos ativos para exibir no site
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }
}
