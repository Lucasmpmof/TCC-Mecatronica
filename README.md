# TCC de Mecatrônica — DaVilla e S.A.R.A.
Aplicação Laravel, banco MySQL, documentação e firmwares ESP32 do projeto.


## Executar o DaVilla

1. Copie `src/.env.example` para `src/.env`.
2. Inicie os servicos com `docker compose up --build -d`.
3. Instale as dependencias PHP com `docker compose run --rm composer install`.
4. Gere a chave com `docker compose exec php php artisan key:generate`.
5. Crie ou atualize as tabelas com `docker compose exec php php artisan migrate --force`.

O site fica disponível em `http://localhost:8081`. Em uma base vazia, as migrations criam as tabelas necessárias e o catálogo RGB. Dumps do banco não são distribuídos neste repositório.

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

O botão Adicionar à triagem cria uma solicitação na fila do projeto, sem registrar uma venda ou coletar dados pessoais. O admin acompanha os pedidos em /admin/pedidos. As etapas esperadas e o contrato da API com o dispositivo/Firebase estão em docs/sara-firebase-integration.md. O passo 5 acima aplica a migration que cria as tabelas da fila e dos eventos.

Configure SARA_DEVICE_TOKEN no .env do servidor antes de conectar o serviço Firebase. A Cloud Function deve usar o token no cabeçalho Authorization: Bearer. A integração Firebase ainda precisa ser implementada e configurada.

## TCC de Mecatrônica

Este repositório reúne o site Laravel e o MySQL em `src/`, a documentação em `docs/tcc/` e os firmwares em `firmware/`. O firmware da dispensa consulta a fila Firebase `/fila`; a ponte que publicaria os pedidos atuais do site nessa fila ainda precisa ser implementada. O firmware da esteira e do braço está em simulação de fluxo e diagnóstico dos sensores, sem acionar motor ou servos.

Consulte [`docs/tcc/README.md`](docs/tcc/README.md) para o mapa dos materiais e o estado conhecido de cada parte. Os sketches temporários de teste e seus arquivos de bancada não foram incluídos.
