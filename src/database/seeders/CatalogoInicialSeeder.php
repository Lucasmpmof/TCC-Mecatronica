<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** Cardapio de referencia do backup ajustarNoBanco.sql; precos precisam de revisao. */
class CatalogoInicialSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['tbl_categoria', 'tbl_produtos', 'tbl_banner'] as $tabela) {
            if (! Schema::hasTable($tabela)) {
                throw new \RuntimeException('Execute as migrations antes de carregar o catálogo.');
            }
        }

        DB::transaction(function (): void {
            // Nao mesclar, sobrescrever ou reativar dados de um catalogo existente.
            foreach (['tbl_categoria', 'tbl_produtos', 'tbl_banner'] as $tabela) {
                if (DB::table($tabela)->exists()) {
                    $this->command?->warn('Catálogo não importado: pelo menos uma das três tabelas já contém dados.');
                    return;
                }
            }

            $categorias = [
                ['Bolos Fit', 'Bolos artesanais com proposta mais leve, ideais para vitrine e encomendas especiais.'],
                ['Doces Fit', 'Doces delicados e saborosos para presentear, celebrar ou adoçar o dia com equilíbrio.'],
                ['Tortas Fit', 'Tortas leves e especiais, vendidas por fatia ou sob encomenda.'],
                ['Bebidas', 'Bebidas quentes e cremosas para acompanhar a experiência da confeitaria.'],
                ['Kits Presente', 'Kits especiais para presentear com praticidade, charme e sabor.'],
            ];
            $ids = [];
            foreach ($categorias as $i => [$nome, $descricao]) {
                $ids[$i+1] = DB::table('tbl_categoria')->insertGetId([
                    'nome_categoria' => $nome, 'descricao_categoria' => $descricao,
                    'status_categoria' => 'ATIVO', 'ordem_categoria' => $i+1,
                    'criado_em_categoria' => now(), 'atualizado_em_categoria' => now(),
                ]);
            }

            // nome, categoria, descricao, tamanho, unidade, preco historico, foto, destaque
            $produtos = [
                ['Bolo Banana Fit',1,'Fatia de bolo de banana com canela, textura macia e preparo artesanal.','Médio','FT',14.90,'bolo-banana-fit.png','SIM'],
                ['Bolo Cacau Fit',1,'Fatia de bolo de cacau com cobertura leve e sabor marcante.','Médio','FT',15.90,'bolo-cacau-fit.png','SIM'],
                ['Mini Bolo Cenoura',1,'Mini bolo de cenoura com cobertura de chocolate e apresentação delicada.','Pequeno','UN',18.90,'mini-bolo-cenoura.png','NAO'],
                ['Brownie Fit',2,'Brownie artesanal com textura macia e uma proposta mais equilibrada.','Pequeno','UN',8.90,'brownie-fit.png','SIM'],
                ['Brigadeiro Fit',2,'Brigadeiro especial com sabor intenso e porção individual.','Pequeno','UN',4.50,'brigadeiro-fit.png','NAO'],
                ['Caixa 4 Doces Fit',2,'Caixa com 4 doces variados para presentear ou experimentar.','Pequeno','CX',24.90,'caixa-4-doces-fit.png','SIM'],
                ['Torta Limão Fit',3,'Fatia de torta de limão com leveza, frescor e cremosidade.','Médio','FT',16.50,'torta-limao-fit.png','SIM'],
                ['Cheesecake Fit',3,'Cheesecake com frutas vermelhas e apresentação elegante para vitrine.','Grande','UN',18.90,'cheesecake-fit.png','NAO'],
                ['Cafe Expresso',4,'Café expresso encorpado para acompanhar doces e bolos.','Pequeno','ML',6.50,'cafe-expresso.png','NAO'],
                ['Cappuccino Cremoso',4,'Cappuccino cremoso com toque especial da casa.','Grande','ML',11.90,'cappuccino-cremoso.png','SIM'],
                ['Kit Presente Fit',5,'Kit com mini bolo e doces selecionados para presentear com charme.','Grande','UN',54.90,'kit-presente-fit.png','SIM'],
                ['Kit Cafe Saudavel',5,'Kit com bebida e doces especiais para uma experiência acolhedora.','Grande','UN',59.90,'kit-cafe-saudavel.png','NAO'],
            ];
            foreach ($produtos as $i => [$nome,$categoria,$descricao,$tamanho,$unidade,$valor,$foto,$destaque]) {
                // Escolha inicial autorizada para demonstracao: confirmar na montagem fisica.
                $cor = match ($nome) {
                    'Brownie Fit' => 'VERMELHO',
                    'Bolo Banana Fit' => 'VERDE',
                    'Torta Limão Fit' => 'AZUL',
                    default => null,
                };
                DB::table('tbl_produtos')->insert([
                    'nome_produto'=>$nome, 'slug_produto'=>Str::slug($nome), 'id_categoria'=>$ids[$categoria],
                    'descricao_produto'=>$descricao, 'tamanho_produto'=>$tamanho, 'unid_med_produto'=>$unidade,
                    'valor_produto'=>$valor, 'foto_produto'=>'produto/'.$foto, 'status_produto'=>'ATIVO',
                    'destaque_produto'=>$destaque, 'ordem_produto'=>$i+1, 'cor_produto'=>$cor,
                    'criado_em_produto'=>now(), 'atualizado_em_produto'=>now(),
                ]);
            }

            $banners = [
                ['home-vitrine','Confeitaria saudável com sabor de verdade','Bolos, doces e kits especiais para momentos que merecem carinho','O S.A.R.A. une apresentação, leveza e praticidade em uma experiência artesanal pensada para quem quer comer bem sem abrir mão do sabor.','Ver cardápio','/cardapio','home-vitrine-the-gusta.png'],
                ['home-encomenda','Encomendas especiais para celebrar com mais leveza','Pedidos feitos com cuidado para aniversários, presentes e datas especiais','Organize seu pedido com mais praticidade e encontre opções que combinam com o seu momento.','Fazer pedido','/cardapio','home-encomendas-the-gusta.png'],
                ['home-cafe','Seu café da tarde pode ser ainda mais especial','Combinações perfeitas entre bolos, doces e bebidas','Uma vitrine pensada para encantar no visual, no sabor e na experiência.','Entrar em contato','/contato','home-cafe-the-gusta.png'],
            ];
            foreach ($banners as $i => [$nome,$titulo,$subtitulo,$descricao,$botao,$link,$foto]) {
                DB::table('tbl_banner')->insert([
                    'nome_banner'=>$nome, 'titulo_banner'=>$titulo, 'subtitulo_banner'=>$subtitulo,
                    'descricao_banner'=>$descricao, 'texto_botao_banner'=>$botao, 'link_botao_banner'=>$link,
                    'ordem_banner'=>$i+1, 'foto_banner'=>'banner/'.$foto, 'status_banner'=>'ATIVO',
                ]);
            }
            $this->command?->info('Catálogo de referência importado. Revise preços e confirme os compartimentos no painel.');
        });
    }
}
