<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameLegacyTable('tbl_produto', 'tbl_produtos');
        $this->renameLegacyTable('tbl_usuario', 'tbl_usuarios');

        $this->createMissingTables();
        $this->addMissingColumns();
        $this->fillMissingProductSlugs();
    }

    private function renameLegacyTable(string $legacy, string $current): void
    {
        if (! Schema::hasTable($current) && Schema::hasTable($legacy)) {
            Schema::rename($legacy, $current);
        }
    }

    private function createMissingTables(): void
    {
        if (! Schema::hasTable('tbl_categoria')) {
            Schema::create('tbl_categoria', function (Blueprint $table): void {
                $table->increments('id_categoria');
                $table->string('nome_categoria', 30);
                $table->text('descricao_categoria');
                $table->string('status_categoria', 10)->default('ATIVO');
                $table->integer('ordem_categoria')->default(0);
                $table->dateTime('criado_em_categoria')->useCurrent();
                $table->dateTime('atualizado_em_categoria')->useCurrent();
            });
        }

        if (! Schema::hasTable('tbl_produtos')) {
            Schema::create('tbl_produtos', function (Blueprint $table): void {
                $table->increments('id_produto');
                $table->unsignedInteger('id_categoria');
                $table->string('nome_produto', 30);
                $table->string('slug_produto', 150)->nullable();
                $table->text('descricao_produto');
                $table->string('tamanho_produto', 10);
                $table->string('unid_med_produto', 2);
                $table->string('foto_produto', 60);
                $table->decimal('valor_produto', 10, 2);
                $table->string('status_produto', 10)->default('ATIVO');
                $table->string('destaque_produto', 3)->default('NAO');
                $table->integer('ordem_produto')->default(0);
                $table->dateTime('criado_em_produto')->useCurrent();
                $table->dateTime('atualizado_em_produto')->useCurrent();
                $table->index('id_categoria');
            });
        }

        if (! Schema::hasTable('tbl_banner')) {
            Schema::create('tbl_banner', function (Blueprint $table): void {
                $table->increments('id_banner');
                $table->string('nome_banner', 30);
                $table->string('titulo_banner', 80)->nullable();
                $table->string('subtitulo_banner', 120)->nullable();
                $table->text('descricao_banner')->nullable();
                $table->string('texto_botao_banner', 30)->nullable();
                $table->string('link_botao_banner', 120)->nullable();
                $table->integer('ordem_banner')->default(0);
                $table->string('foto_banner', 50);
                $table->string('status_banner', 10)->default('ATIVO');
            });
        }

        if (! Schema::hasTable('tbl_usuarios')) {
            Schema::create('tbl_usuarios', function (Blueprint $table): void {
                $table->increments('id_usuario');
                $table->string('nome_usuario', 50);
                $table->string('email_usuario', 80)->unique();
                $table->string('senha_usuario');
                $table->string('perfil_usuario', 13);
                $table->string('foto_usuario', 30)->nullable();
                $table->string('status_usuario', 10)->default('ATIVO');
                $table->dateTime('criado_em_usuario')->useCurrent();
                $table->dateTime('atualizado_em_usuario')->useCurrent();
            });
        }

        if (! Schema::hasTable('tbl_cliente')) {
            Schema::create('tbl_cliente', function (Blueprint $table): void {
                $table->increments('id_cliente');
                $table->string('nome_cliente', 50);
                $table->string('tipo_cliente', 2);
                $table->string('cpf_cnpj_cliente', 18);
                $table->date('data_nasc_cliente')->nullable();
                $table->string('endereco_cliente', 40);
                $table->string('numero_cliente', 6);
                $table->string('complemento_cliente', 50)->nullable();
                $table->string('bairro_cliente', 40);
                $table->string('cidade_cliente', 40);
                $table->string('uf_cliente', 2);
                $table->string('cep_cliente', 9);
                $table->string('email_cliente', 80);
                $table->string('senha_cliente');
                $table->string('telefone_cliente', 14);
                $table->string('foto_cliente', 60)->nullable();
                $table->string('status_cliente', 10)->default('ATIVO');
                $table->dateTime('criado_em_cliente')->useCurrent();
                $table->dateTime('atualizado_em_cliente')->useCurrent();
            });
        }

        if (! Schema::hasTable('tbl_vendas')) {
            Schema::create('tbl_vendas', function (Blueprint $table): void {
                $table->increments('id_venda');
                $table->unsignedInteger('id_cliente');
                $table->unsignedInteger('id_usuario');
                $table->dateTime('data_venda')->useCurrent();
                $table->decimal('valor_venda', 10, 2);
                $table->string('status_venda', 12)->default('EM ANDAMENTO');
                $table->dateTime('data_entrega_venda')->nullable();
                $table->dateTime('atualizado_em_venda')->useCurrent();
                $table->index('id_cliente');
                $table->index('id_usuario');
            });
        }

        if (! Schema::hasTable('tbl_itens_venda')) {
            Schema::create('tbl_itens_venda', function (Blueprint $table): void {
                $table->increments('id_item');
                $table->unsignedInteger('id_venda');
                $table->unsignedInteger('id_produto');
                $table->decimal('valor_unit_item', 10, 2);
                $table->decimal('qtde_item', 10, 2);
                $table->string('status_item', 10)->default('ATIVO');
                $table->dateTime('atualizado_em_item')->useCurrent();
                $table->index('id_venda');
                $table->index('id_produto');
            });
        }
    }

    private function addMissingColumns(): void
    {
        $this->addColumnIfMissing('tbl_categoria', 'status_categoria', function (Blueprint $table): void {
            $table->string('status_categoria', 10)->default('ATIVO');
        });
        $this->addColumnIfMissing('tbl_categoria', 'ordem_categoria', function (Blueprint $table): void {
            $table->integer('ordem_categoria')->default(0);
        });

        $this->addColumnIfMissing('tbl_produtos', 'slug_produto', function (Blueprint $table): void {
            $table->string('slug_produto', 150)->nullable();
        });
        $this->addColumnIfMissing('tbl_produtos', 'destaque_produto', function (Blueprint $table): void {
            $table->string('destaque_produto', 3)->default('NAO');
        });
        $this->addColumnIfMissing('tbl_produtos', 'ordem_produto', function (Blueprint $table): void {
            $table->integer('ordem_produto')->default(0);
        });

        $this->addColumnIfMissing('tbl_banner', 'titulo_banner', function (Blueprint $table): void {
            $table->string('titulo_banner', 80)->nullable();
        });
        $this->addColumnIfMissing('tbl_banner', 'subtitulo_banner', function (Blueprint $table): void {
            $table->string('subtitulo_banner', 120)->nullable();
        });
        $this->addColumnIfMissing('tbl_banner', 'descricao_banner', function (Blueprint $table): void {
            $table->text('descricao_banner')->nullable();
        });
        $this->addColumnIfMissing('tbl_banner', 'texto_botao_banner', function (Blueprint $table): void {
            $table->string('texto_botao_banner', 30)->nullable();
        });
        $this->addColumnIfMissing('tbl_banner', 'link_botao_banner', function (Blueprint $table): void {
            $table->string('link_botao_banner', 120)->nullable();
        });
        $this->addColumnIfMissing('tbl_banner', 'ordem_banner', function (Blueprint $table): void {
            $table->integer('ordem_banner')->default(0);
        });
    }

    private function addColumnIfMissing(string $tableName, string $columnName, callable $definition): void
    {
        if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, $columnName)) {
            Schema::table($tableName, $definition);
        }
    }

    private function fillMissingProductSlugs(): void
    {
        $usedSlugs = [];
        $products = DB::table('tbl_produtos')->orderBy('id_produto')->get([
            'id_produto',
            'nome_produto',
            'slug_produto',
        ]);

        foreach ($products as $product) {
            $existingSlug = trim((string) $product->slug_produto);

            if ($existingSlug !== '') {
                $usedSlugs[mb_strtolower($existingSlug)] = true;
                continue;
            }

            $baseSlug = Str::slug((string) $product->nome_produto) ?: 'produto';
            $slug = $baseSlug;

            if (isset($usedSlugs[mb_strtolower($slug)])) {
                $slug = $baseSlug . '-' . $product->id_produto;
            }

            while (isset($usedSlugs[mb_strtolower($slug)])) {
                $slug .= '-' . $product->id_produto;
            }

            DB::table('tbl_produtos')
                ->where('id_produto', $product->id_produto)
                ->update(['slug_produto' => $slug]);

            $usedSlugs[mb_strtolower($slug)] = true;
        }
    }

    public function down(): void
    {
        // Retain domain tables and data on rollback.
    }
};