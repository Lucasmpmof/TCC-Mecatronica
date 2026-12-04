# TCC de Mecatrônica — S.A.R.A.
Aplicação Laravel, banco MySQL, documentação e firmwares ESP32 do projeto.


## Executar o S.A.R.A.

1. Copie `src/.env.example` para `src/.env`.
2. Inicie os servicos com `docker compose up --build -d`.
3. Instale as dependencias PHP com `docker compose run --rm composer install`.
4. Gere a chave com `docker compose exec php php artisan key:generate`.
5. Crie ou atualize as tabelas com `docker compose exec php php artisan migrate --force`.

O site fica disponível em `http://localhost:8081`. Em uma base vazia, as migrations criam as tabelas necessárias. O cardápio usa produtos cadastrados no banco e a associação com a automação fica interna.

Opcionalmente, para preencher uma base nova com o cardápio de referência do backup, execute `docker compose exec php php artisan db:seed --class=CatalogoInicialSeeder`. A importação só ocorre se as tabelas de categorias, produtos e banners estiverem **todas vazias**; dados existentes não são modificados. Os preços são históricos e precisam ser revisados no painel. O mapeamento inicial para a demonstração é Brownie Fit → vermelho, Bolo Banana Fit → verde e Torta Limão Fit → azul: confirme os produtos e as cores nos compartimentos reais antes de operar. Os demais itens não têm associação e não aceitam pedido até serem configurados no painel.

Para entrar no painel `/admin`, crie um usuário local após as migrations com `docker compose exec php php artisan tinker` e substitua o e-mail e a senha fictícios no exemplo:

```php
\App\Models\Usuario::create([
    'nome_usuario' => 'Administrador',
    'email_usuario' => 'admin@example.test',
    'senha_usuario' => \Illuminate\Support\Facades\Hash::make('troque-esta-senha'),
    'perfil_usuario' => 'Administrador',
    'status_usuario' => 'ATIVO',
]);
```
## Fluxo de pedidos e integração S.A.R.A.

O botão Fazer pedido cria uma solicitação para a dispensa, sem registrar venda ou pagamento. O admin acompanha os pedidos em /admin/pedidos e configura o compartimento interno de cada produto. A ponte e sua configuração estão em docs/sara-firebase-integration.md. O passo 5 acima aplica as migrations dos pedidos e eventos.

Configure SARA_FIREBASE_URL e SARA_FIREBASE_TOKEN no .env do servidor e execute `php artisan sara:sincronizar-dispensa`. O firmware da dispensa usa o mesmo Firebase. A configuração e a validação física ainda são necessárias.

## TCC de Mecatrônica

Este repositório reúne o site Laravel e MySQL, o firmware da dispensa e o firmware da esteira e braço. Os firmwares físicos são entregues bloqueados até o comissionamento. Distâncias, referências de cor, trajetórias, fiação, alimentação e integração devem ser conferidas no equipamento real.

Consulte [`docs/tcc/README.md`](docs/tcc/README.md) para o mapa dos materiais e o estado conhecido de cada parte. Arquivos de teste, simulações e materiais internos de planejamento foram retirados da versão atual.

Para instalar em outro computador e preparar os ESP32, siga o [guia para levar à escola](docs/tcc/LEVAR_PARA_ESCOLA.md).
