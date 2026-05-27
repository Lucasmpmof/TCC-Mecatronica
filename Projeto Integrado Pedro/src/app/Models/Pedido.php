<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'tbl_pedido_automacao';
    protected $primaryKey = 'id_pedido';
    public $timestamps = true;

    const CREATED_AT = 'criado_em_pedido';
    const UPDATED_AT = 'atualizado_em_pedido';

    protected $fillable = [
        'id_produto',
        'quantidade',
        'preco_unit',
        'custo_unit',
        'receita',
        'lucro',
        'status',
        'firebase_key',
        'erro_msg',
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }

    public static function calcular(Produto $produto, int $quantidade): array
    {
        $preco = (float) $produto->valor_produto;
        $custo = (float) ($produto->custo_produto ?? 0);
        $receita = round($quantidade * $preco, 2);
        $custoTotal = round($quantidade * $custo, 2);

        return [
            'id_produto' => $produto->id_produto,
            'quantidade' => $quantidade,
            'preco_unit' => $preco,
            'custo_unit' => $custo,
            'receita' => $receita,
            'lucro' => $receita - $custoTotal,
            'status' => 'novo',
        ];
    }
}
