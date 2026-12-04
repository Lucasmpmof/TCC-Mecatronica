<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventoSara extends Model
{
    public $timestamps = false;

    protected $table = 'tbl_sara_eventos';

    protected $primaryKey = 'id_evento_sara';

    protected $fillable = [
        'id_pedido_sara',
        'evento',
        'cor_detectada',
        'id_evento_externo',
        'mensagem',
        'recebido_em',
    ];

    protected $casts = [
        'recebido_em' => 'datetime',
    ];

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(PedidoSara::class, 'id_pedido_sara', 'id_pedido_sara');
    }
}