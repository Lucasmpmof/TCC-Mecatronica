# Pedidos da dispensa: Laravel, Firebase e ESP32

A triagem dos blocos por cor é independente de pedidos. Após o bloco ser guardado, o visitante pode solicitar uma unidade da cor desejada. O Laravel registra o pedido no MySQL; a ponte o publica em `/fila` no Firebase Realtime Database; o ESP32 da dispensa aciona o servo; a ponte reflete o estado no MySQL.

## Configuração

1. Instale as dependências e aplique as migrations conforme o README principal. O pedido não é uma venda nem pagamento.
2. Configure `SARA_FIREBASE_URL` e `SARA_FIREBASE_TOKEN` no `.env` do Laravel. Use URL HTTPS do Realtime Database e uma credencial autorizada pelas regras. Os valores não devem ir ao Git. O servidor precisa acessar o Firebase.
3. Execute `php artisan config:clear` e depois `php artisan sara:sincronizar-dispensa`. O processo deve permanecer em execução enquanto o sistema opera. Para uma única passagem use `--uma-vez`. No Docker, rode `docker compose exec php php artisan sara:sincronizar-dispensa` depois de iniciar os serviços. Use apenas uma instância, com cache compartilhado para o lock.
4. Configure no ESP32 da dispensa o mesmo projeto Firebase, uma credencial válida e o Wi-Fi. Siga seu README, calibre os servos e habilite `DISPENSA_COMISSIONADA`. Use apenas um ESP32 consumidor.
5. No painel administrativo, em Produtos, edite cada alimento e defina o **Compartimento interno**. Essa associação não aparece na vitrine. Produtos sem associação permanecem visíveis, mas não podem gerar pedido até sua configuração. Um compartimento só pode ser associado a um produto; se um banco antigo tiver associações duplicadas, os pedidos desses produtos serão bloqueados até corrigir o cadastro. A cor fica gravada no pedido, mesmo que o produto seja editado depois: conclua ou confira os pedidos pendentes antes de mudar a organização física. Confirme a organização e o conteúdo de cada compartimento antes de habilitar qualquer associação.

A ponte usa a chave UUID do pedido e criação condicional no Firebase. Não recrie ou apague entradas da fila durante a operação: uma interrupção deve ser conferida manualmente para evitar duas liberações. Cores mapeadas: vermelho = servo 1, verde = servo 2, azul = servo 3. Confira se a instalação física usa essa mesma ordem.

Os estados atuais são `AGUARDANDO_DISPENSA`, `ENVIADO_DISPENSA`, `EXECUTANDO_DISPENSA`, `COMANDO_CONCLUIDO` e `ERRO_DISPENSA`. Sem sensor de saída, comando concluído significa que o servo terminou a sequência; não confirma a saída do objeto. Se houver reinício durante o movimento, confira o mecanismo antes de qualquer novo pedido.

Não existe controle confiável de estoque nesta versão: conferir que há bloco no compartimento antes de solicitar. Pedidos antigos com `AGUARDANDO_SENSOR` pertencem ao fluxo legado e não são enviados automaticamente. A API antiga de eventos de triagem continua apenas para compatibilidade; não use seus eventos para confirmar a dispensa.

Em bancos onde a antiga migration RGB foi executada, ela pode ter desativado categorias e produtos alimentícios existentes. A migration atual não restaura esses estados automaticamente porque os valores anteriores não foram preservados; revise um backup ou os estados no painel antes de reativá-los.

A ponte, o Firebase real, a rede e a montagem precisam ser testados em conjunto após a configuração. A ausência de credenciais ou a parada do processo deixa os pedidos aguardando no MySQL.
