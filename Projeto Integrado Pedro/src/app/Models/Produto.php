<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;

class Produto extends Model
{
    protected $table = "tbl_produto";
    protected $primaryKey = 'id_produto';
    public $timestamps = true;
    
    const CREATED_AT = 'criado_em_produto';
    const UPDATED_AT = 'atualizado_em_produto';

    protected $fillable = [
        'nome_produto',
        'slug_produto',
        'id_categoria',
        'descricao_produto',
        'tamanho_produto',
        'unid_med_produto',
        'valor_produto',
        'custo_produto',
        'servo_num',
        'automacao_ativo',
        'foto_produto',
        'status_produto',
        'destaque_produto',
        'ordem_produto'
    ];


    // Relacionamento um produto pertence a uma categoria
    public function CategoriaProduto(){
        return $this->belongsTo(Categoria::class, 'id_categoria','id_categoria');
    }

    public function pedidosAutomacao()
    {
        return $this->hasMany(Pedido::class, 'id_produto', 'id_produto');
    }

    public function scopeAtivosAutomacao($query)
    {
        return $query
            ->where('status_produto', 'ATIVO')
            ->where('automacao_ativo', true)
            ->whereNotNull('slug_produto')
            ->whereNotNull('servo_num');
    }
}
