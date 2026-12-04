# Integração de eventos do S.A.R.A.

O pedido criado pelo botão Adicionar à triagem é uma solicitação para o protótipo. Não representa venda, pagamento ou entrega. Cada pedido recebe um código UUID que deve acompanhar o objeto em todo o processo.

## Fluxo esperado

1. O site grava o pedido com status AGUARDANDO_SENSOR.
2. A ponte Firebase consulta a API e publica o próximo pedido para o ESP32, incluindo o código e a cor esperada.
3. O ESP32/TCS3200 informa OBJETO_DETECTADO.
4. O ESP32 informa COR_IDENTIFICADA com cor igual a AZUL, VERMELHO ou VERDE.
5. O mecanismo informa EM_DIRECIONAMENTO.
6. O sensor da caixa informa CAIU_NA_CAIXA.
7. A tela /admin/pedidos atualiza o status e mostra um aviso quando chega CAIU_NA_CAIXA. Ela consulta a API interna a cada cinco segundos enquanto está aberta.

Se a cor detectada não for a esperada, a API registra COR_DIVERGENTE, interrompe o avanço desse pedido e exibe um aviso no admin. Como a divergência foi registrada, a API responde HTTP 200 com status COR_DIVERGENTE; eventos fora da sequência continuam recebendo 409.

## Configuração do segredo

Defina SARA_DEVICE_TOKEN no .env do servidor Laravel e limpe o cache de configuração depois de alterar:

~~~bash
php artisan config:clear
~~~

Não coloque esse token no JavaScript do site nem em repositório público. A Cloud Function do Firebase deve guardar o segredo e chamar a API Laravel no servidor. O dispositivo pode conversar com o Firebase sem conhecer o token Laravel.

## Buscar a próxima solicitação

~~~http
GET /api/sara/pedidos/proximo
Authorization: Bearer <SARA_DEVICE_TOKEN>
Accept: application/json
~~~

Resposta quando há pedido:

~~~json
{
  "pedido": {
    "codigo_pedido": "UUID-DO-PEDIDO",
    "id_pedido_sara": 14,
    "id_produto": 2,
    "produto": "Caixa Azul",
    "cor": "AZUL",
    "status": "AGUARDANDO_SENSOR"
  }
}
~~~

Quando a fila está vazia, pedido vem como null. O mesmo pedido continua sendo retornado enquanto estiver em processamento, até CAIU_NA_CAIXA. Assim, a ponte pode consultar novamente sem perder o código nem iniciar outro objeto antes de terminar o atual.

## Enviar etapas do dispositivo

~~~http
POST /api/sara/pedidos/UUID-DO-PEDIDO/eventos
Authorization: Bearer <SARA_DEVICE_TOKEN>
Content-Type: application/json
Accept: application/json
~~~

Envie os eventos nesta ordem; cor é obrigatória em COR_IDENTIFICADA e CAIU_NA_CAIXA:

~~~json
{"evento":"OBJETO_DETECTADO","id_evento_externo":"firebase-event-001"}
{"evento":"COR_IDENTIFICADA","cor":"AZUL","id_evento_externo":"firebase-event-002"}
{"evento":"EM_DIRECIONAMENTO","id_evento_externo":"firebase-event-003"}
{"evento":"CAIU_NA_CAIXA","cor":"AZUL","id_evento_externo":"firebase-event-004"}
~~~

id_evento_externo deve ser estável nas tentativas repetidas do mesmo evento. Isso torna o recebimento idempotente. Eventos fora de ordem recebem 409; token ausente ou incorreto recebe 401. A API retorna 503 se SARA_DEVICE_TOKEN ainda não estiver configurado.

## O que falta conectar no Firebase

Criar a Cloud Function ou serviço que consulta a fila, publica o pedido no Realtime Database/Firestore usado pelo ESP32, recebe as etapas do dispositivo e encaminha cada etapa para os endpoints acima. O site já cria os pedidos, a API valida a sequência e o admin consulta os avisos; não há conexão Firebase ativa neste código.