<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tbl_produtos')) return;

        // Desativa exclusivamente os tres itens de demonstracao intactos criados
        // pela migration antiga. Nunca reativa produtos ou categorias existentes:
        // o estado anterior deles nao pode ser recuperado com seguranca.
        foreach (['caixa-azul' => ['Caixa Azul', 'produto/sara-azul.svg'], 'caixa-vermelha' => ['Caixa Vermelho', 'produto/sara-vermelho.svg'], 'caixa-verde' => ['Caixa Verde', 'produto/sara-verde.svg']] as $slug => [$nome, $foto]) {
            DB::table('tbl_produtos')->where('slug_produto', $slug)
                ->where('nome_produto', $nome)->where('foto_produto', $foto)
                ->update(['status_produto' => 'INATIVO', 'cor_produto' => null]);
        }
        if (Schema::hasTable('tbl_categoria')) {
            foreach (['Azul', 'Vermelho', 'Verde'] as $nome) {
                $categoria = DB::table('tbl_categoria')->where('nome_categoria', $nome)
                    ->where('descricao_categoria', 'Objetos separados pela cor '.strtolower($nome).'.')->first();
                if ($categoria && ! DB::table('tbl_produtos')->where('id_categoria', $categoria->id_categoria)->where('status_produto', 'ATIVO')->exists()) {
                    DB::table('tbl_categoria')->where('id_categoria', $categoria->id_categoria)->update(['status_categoria' => 'INATIVO']);
                }
            }
        }
    }

    public function down(): void {}
};
