<?php
// app/Models/Pedido.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'produto_id',
        'quantidade',
        'preco_unit',
        'custo_unit',
        'receita',
        'lucro',
        'status',
        'firebase_key',
        'erro_msg',
    ];

    // Relacionamento com produto
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    // Calcula e preenche receita e lucro antes de salvar
    public static function calcular(Produto $produto, int $quantidade): array
    {
        $receita = round($quantidade * $produto->preco, 2);
        $custo   = round($quantidade * $produto->custo, 2);

        return [
            'produto_id' => $produto->id,
            'quantidade' => $quantidade,
            'preco_unit' => $produto->preco,
            'custo_unit' => $produto->custo,
            'receita'    => $receita,
            'lucro'      => $receita - $custo,
            'status'     => 'novo',
        ];
    }
}
