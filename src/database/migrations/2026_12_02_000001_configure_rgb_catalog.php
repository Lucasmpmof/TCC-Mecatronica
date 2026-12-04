<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $colors = [
        'AZUL' => [
            'label' => 'Azul',
            'slug' => 'caixa-azul',
            'image' => 'produto/sara-azul.svg',
            'description' => 'Objeto azul identificado pelo sensor TCS3200 e direcionado ao funil azul.',
        ],
        'VERMELHO' => [
            'label' => 'Vermelho',
            'slug' => 'caixa-vermelha',
            'image' => 'produto/sara-vermelho.svg',
            'description' => 'Objeto vermelho identificado pelo sensor TCS3200 e direcionado ao funil vermelho.',
        ],
        'VERDE' => [
            'label' => 'Verde',
            'slug' => 'caixa-verde',
            'image' => 'produto/sara-verde.svg',
            'description' => 'Objeto verde identificado pelo sensor TCS3200 e direcionado ao funil verde.',
        ],
    ];

    public function up(): void
    {
        if (! Schema::hasColumn('tbl_produtos', 'cor_produto')) {
            Schema::table('tbl_produtos', function (Blueprint $table): void {
                $table->string('cor_produto', 10)->nullable();
            });
        }

        DB::table('tbl_produtos')->update(['status_produto' => 'INATIVO']);
        DB::table('tbl_categoria')
            ->whereNotIn('nome_categoria', array_column($this->colors, 'label'))
            ->update(['status_categoria' => 'INATIVO']);

        foreach ($this->colors as $color => $details) {
            $now = now()->format('Y-m-d H:i:s');
            $category = DB::table('tbl_categoria')
                ->where('nome_categoria', $details['label'])
                ->orderBy('id_categoria')
                ->first();

            if ($category === null) {
                $categoryId = DB::table('tbl_categoria')->insertGetId([
                    'nome_categoria' => $details['label'],
                    'descricao_categoria' => 'Objetos separados pela cor ' . strtolower($details['label']) . '.',
                    'status_categoria' => 'ATIVO',
                    'ordem_categoria' => array_search($color, array_keys($this->colors), true) + 1,
                    'criado_em_categoria' => $now,
                    'atualizado_em_categoria' => $now,
                ], 'id_categoria');
            } else {
                $categoryId = $category->id_categoria;
                DB::table('tbl_categoria')
                    ->where('id_categoria', $categoryId)
                    ->update([
                        'status_categoria' => 'ATIVO',
                        'ordem_categoria' => array_search($color, array_keys($this->colors), true) + 1,
                        'atualizado_em_categoria' => $now,
                    ]);
            }

            $product = DB::table('tbl_produtos')->where('slug_produto', $details['slug'])->first();
            $values = [
                'nome_produto' => 'Caixa ' . $details['label'],
                'slug_produto' => $details['slug'],
                'id_categoria' => $categoryId,
                'descricao_produto' => $details['description'],
                'tamanho_produto' => 'Unico',
                'unid_med_produto' => 'UN',
                'valor_produto' => 0,
                'foto_produto' => $details['image'],
                'status_produto' => 'ATIVO',
                'destaque_produto' => 'SIM',
                'ordem_produto' => array_search($color, array_keys($this->colors), true) + 1,
                'cor_produto' => $color,
                'atualizado_em_produto' => $now,
            ];

            if ($product === null) {
                $values['criado_em_produto'] = $now;
                DB::table('tbl_produtos')->insert($values);
            } else {
                DB::table('tbl_produtos')
                    ->where('id_produto', $product->id_produto)
                    ->update($values);
            }
        }
    }

    public function down(): void
    {
        // Keep catalog data and color assignments when rolling back.
    }
};