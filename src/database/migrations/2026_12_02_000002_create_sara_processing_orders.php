<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tbl_pedidos_sara')) {
            Schema::create('tbl_pedidos_sara', function (Blueprint $table): void {
                $table->bigIncrements('id_pedido_sara');
                $table->uuid('codigo_pedido')->unique();
                $table->unsignedInteger('id_produto')->index();
                $table->string('nome_produto', 30);
                $table->string('cor_produto', 10);
                $table->string('status_pedido', 32)->default('AGUARDANDO_SENSOR');
                $table->dateTime('objeto_detectado_em')->nullable();
                $table->dateTime('cor_identificada_em')->nullable();
                $table->dateTime('direcionamento_em')->nullable();
                $table->dateTime('queda_confirmada_em')->nullable();
                $table->dateTime('notificacao_em')->nullable();
                $table->timestamps();
                $table->index(['status_pedido', 'created_at']);
            });
        }

        if (! Schema::hasTable('tbl_sara_eventos')) {
            Schema::create('tbl_sara_eventos', function (Blueprint $table): void {
                $table->bigIncrements('id_evento_sara');
                $table->foreignId('id_pedido_sara')
                    ->constrained('tbl_pedidos_sara', 'id_pedido_sara')
                    ->cascadeOnDelete();
                $table->string('evento', 32);
                $table->string('cor_detectada', 10)->nullable();
                $table->string('id_evento_externo', 100)->nullable()->unique();
                $table->string('mensagem', 180);
                $table->dateTime('recebido_em')->useCurrent();
                $table->index(['id_pedido_sara', 'id_evento_sara']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_sara_eventos');
        Schema::dropIfExists('tbl_pedidos_sara');
    }
};