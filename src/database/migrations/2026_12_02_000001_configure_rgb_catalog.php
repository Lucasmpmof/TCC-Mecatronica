<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A cor e uma configuracao interna de automacao; nao modifica o cardapio.
        if (! Schema::hasColumn('tbl_produtos', 'cor_produto')) {
            Schema::table('tbl_produtos', function (Blueprint $table): void {
                $table->string('cor_produto', 10)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Preserva o mapeamento e os dados existentes.
    }
};
