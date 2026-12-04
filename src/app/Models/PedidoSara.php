<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PedidoSara extends Model
{
    public const STATUS_LABELS = [
        'AGUARDANDO_DISPENSA' => 'Aguardando dispensa',
        'ENVIADO_DISPENSA' => 'Enviado à dispensa',
        'EXECUTANDO_DISPENSA' => 'Dispensa em andamento',
        'COMANDO_CONCLUIDO' => 'Comando concluído; conferir retirada',
        'ERRO_DISPENSA' => 'Dispensa requer conferência',
        'AGUARDANDO_SENSOR' => 'Na fila do S.A.R.A.',
        'OBJETO_DETECTADO' => 'Objeto detectado',
        'COR_IDENTIFICADA' => 'Cor identificada',
        'EM_DIRECIONAMENTO' => 'Sendo direcionado',
        'CAIU_NA_CAIXA' => 'Caiu na caixa',
        'COR_DIVERGENTE' => 'Cor diferente da solicitada',
    ];

    protected $table = 'tbl_pedidos_sara';

    protected $primaryKey = 'id_pedido_sara';

    protected $fillable = [
        'codigo_pedido',
        'id_produto',
        'nome_produto',
        'cor_produto',
        'status_pedido',
        'objeto_detectado_em',
        'cor_identificada_em',
        'direcionamento_em',
        'queda_confirmada_em',
        'notificacao_em',
    ];

    protected $casts = [
        'objeto_detectado_em' => 'datetime',
        'cor_identificada_em' => 'datetime',
        'direcionamento_em' => 'datetime',
        'queda_confirmada_em' => 'datetime',
        'notificacao_em' => 'datetime',
    ];

    public function eventos(): HasMany
    {
        return $this->hasMany(EventoSara::class, 'id_pedido_sara', 'id_pedido_sara')
            ->orderBy('id_evento_sara');
    }
}
