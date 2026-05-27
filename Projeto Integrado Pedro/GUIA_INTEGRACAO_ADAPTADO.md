# Guia de Integracao Adaptado ao Projeto do Pedro

Esta pasta e uma copia integrada do `repopedro-main.zip` com os arquivos de MySQL, Firebase, Laravel e ESP32 adaptados ao padrao real do projeto.

## O que foi adaptado

O pacote original gerado assumia uma tabela chamada `produtos`, com campos `id`, `slug`, `nome`, `preco`, `custo` e `servo_num`.

O projeto do Pedro usa:

- `tbl_produto`
- `id_produto`
- `slug_produto`
- `nome_produto`
- `valor_produto`
- `status_produto`

Por isso, a integracao foi adaptada para nao substituir o model `Produto.php` original e nao quebrar o cardapio/admin.

## Arquivos principais alterados/criados

- `src/bootstrap/app.php`
  - adiciona carregamento de `routes/api.php`

- `src/config/services.php`
  - adiciona configuracao do Firebase

- `src/app/Models/Produto.php`
  - mantem o model existente e adiciona suporte a automacao

- `src/app/Models/Pedido.php`
  - novo model para pedidos da automacao

- `src/app/Http/Controllers/PedidoController.php`
  - API que salva no MySQL e publica no Firebase

- `src/app/Services/FirebaseService.php`
  - ponte unica entre Laravel e Firebase RTDB

- `src/routes/api.php`
  - rotas `/api/produtos`, `/api/pedidos`, `/api/dashboard`

- `src/database/schema-integracao-tcc.sql`
  - alteracoes no MySQL para custo, servo e pedidos de automacao

- `src/resources/views/site/pedidos/sidebar-page.blade.php`
  - pagina `/pedidos` agora cria pedidos via API

- `src/resources/views/admin/dash/dashboard.blade.php`
  - dashboard do `Teste-git` integrado ao Laravel

- `src/public/tcc-dashboard/`
  - CSS, JavaScript visual e camada de dados do dashboard

## Passos para rodar no Docker

Na raiz do projeto:

```bash
docker compose up -d --build
```

Depois entre no container PHP:

```bash
docker compose run --rm composer install
docker compose exec php php artisan key:generate
```

No MySQL, rode primeiro o banco original do Pedro, se ainda nao tiver sido importado. Depois rode:

```bash
docker compose exec mysql mysql -u user -puser davilla < /caminho/schema-integracao-tcc.sql
```

Se o redirecionamento nao funcionar no Windows, abra o MySQL Workbench e execute o arquivo:

```text
src/database/schema-integracao-tcc.sql
```

## Variaveis no .env

O `.env.example` ja foi ajustado para o Docker:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=davilla
DB_USERNAME=user
DB_PASSWORD=user

FIREBASE_DATABASE_URL=https://tcc-teste2-ddf7b-default-rtdb.firebaseio.com
FIREBASE_SECRET=COLOQUE_SEU_DATABASE_SECRET
```

## Testes rapidos

Produtos habilitados para automacao:

```text
GET http://localhost:8081/api/produtos
```

Criar pedido:

```text
POST http://localhost:8081/api/pedidos
Content-Type: application/json

{
  "produto_slug": "bolo-de-chocolate-fatia",
  "quantidade": 1
}
```

Dashboard:

```text
GET http://localhost:8081/api/dashboard?periodo=mes
```

Dashboard visual integrado:

```text
http://localhost:8081/admin
```

O painel visual busca os dados em:

```text
GET http://localhost:8081/api/produtos
GET http://localhost:8081/api/pedidos?per_page=500
```

Pagina de pedidos:

```text
http://localhost:8081/pedidos
```

## Observacao importante

Os 10 arquivos originais gerados foram mantidos em `integracao-gerada-original/` para referencia, mas a versao aplicada ao Laravel esta adaptada ao banco real do projeto do Pedro.
