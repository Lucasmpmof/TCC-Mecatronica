# Curso prático: Firebase RTDB com ESP32

Este roteiro ensina Firebase Realtime Database (RTDB) e ESP32 usando o firmware
da dispensa, que consulta a fila `/fila` e aciona servos. O site S.A.R.A. atual
usa uma API Laravel separada; a ponte que publicaria os pedidos nessa fila
ainda não está implementada. O roteiro não representa uma integração de ponta
a ponta já funcional.

## Como usar este material

1. Abra o projeto no VS Code.
2. Copie o **prompt mestre** abaixo para iniciar uma conversa de estudo.
3. Faça uma aula por vez. Só avance depois de concluir o exercício e entender
   o resultado.
4. Para cada alteração, peça explicação do motivo, o diff dos arquivos e um
   teste de validação.
5. Nunca envie tokens, senhas, chaves privadas ou o conteúdo de `.env` para
   uma conversa.

## Prompt mestre

Copie este texto para começar uma sessão de aprendizagem:

```text
Atue como meu professor prático de Firebase Realtime Database e ESP32. Estou
aprendendo o firmware da dispensa, que lê uma fila Firebase e aciona o servo
correspondente. O site S.A.R.A. atual mantém um contrato de eventos Laravel
separado; a ponte entre os dois fluxos ainda está pendente.

Meu firmware da dispensa fica em `firmware/esp32-dispensa/src/main.cpp`. O site
Laravel fica em `src/`, e o contrato de eventos está em
`docs/sara-firebase-integration.md`. Quero entender os componentes e a
integração que ainda falta, não apenas receber código pronto.

Siga estas regras:
1. Ensine uma aula por vez, em português simples.
2. Comece explicando o conceito, depois mostre como ele aparece no meu projeto.
3. Dê um exercício pequeno e espere minha resposta antes de dar a solução.
4. Quando eu pedir uma mudança de código, explique o plano, altere apenas os
   arquivos necessários, mostre o que mudou e indique como testar.
5. Não exponha nem peça tokens, senhas ou segredos. Use variáveis de ambiente
   e valores fictícios nos exemplos.
6. Diferencie claramente: simulação Wokwi, Firebase de teste e hardware real.
7. Sempre trate falha de Wi-Fi, reinício do ESP32, pedido duplicado e segurança
   da fila como parte do problema.

Comece perguntando qual aula quero estudar e mostre o mapa resumido do curso.
```

## Mapa das aulas

1. O que é Firebase RTDB e por que usar uma fila.
2. Estrutura de dados JSON e modelagem de pedidos.
3. Primeira leitura e escrita no Firebase via ESP32.
4. Segurança: autenticação, regras e segredos.
5. Do pedido do site ao ESP32.
6. Estados do pedido e confirmação de entrega.
7. Confiabilidade: reinício, Wi-Fi e duplicidade.
8. Testes no Wokwi e observação pelo Serial Monitor.
9. Transição segura para hardware real.
10. Como adaptar a arquitetura para outro projeto.

---

## Aula 1 — Firebase RTDB e filas de mensagens

**Objetivo:** entender a fila Firebase consumida pelo firmware da dispensa e a ponte que ainda falta entre o site e essa fila.

**Estado atual:** o site grava pedidos no MySQL e oferece a API de eventos
S.A.R.A. separadamente. O firmware da dispensa consulta `/fila`, mas o site
ainda não publica os pedidos nessa fila.

```text
Site S.A.R.A. -> Laravel -> MySQL
                           (ponte Firebase pendente)
Firebase RTDB (/fila) -> ESP32 da dispensa -> SG90
```

**Exercício:** explique, com suas palavras, por que não é ideal o ESP32 acessar
diretamente o banco MySQL do site pela internet.

**Prompt da aula:**

```text
Quero fazer a Aula 1. Explique Firebase RTDB, banco histórico e fila de
mensagens usando o fluxo do meu TCC. Depois me faça três perguntas curtas para
verificar se entendi, sem mostrar as respostas imediatamente.
```

## Aula 2 — Estrutura JSON de um pedido

**Objetivo:** saber ler e criar os dados que circulam na fila.

No projeto, cada item de `/fila/<firebaseKey>` segue esta ideia:

```json
{
  "produto": "bolo-de-chocolate-fatia",
  "quantidade": 1,
  "servo": 1,
  "pedido_id": 42,
  "status": "aguardando",
  "timestamp": 1760000000000
}
```

**Conceitos:**

- `pedido_id`: liga o Firebase ao registro histórico do MySQL.
- `servo`: mapeia o produto para o atuador físico.
- `status`: informa a etapa atual.
- `timestamp`: permite selecionar o pedido mais antigo.
- `firebaseKey`: identificador criado pelo Firebase para aquele item.

**Exercício:** proponha um JSON para uma máquina de bebidas que entregue água,
café e chá por três saídas diferentes.

**Prompt da aula:**

```text
Quero fazer a Aula 2. Ensine como modelar os dados de uma fila Firebase RTDB.
Use o pedido do meu TCC como exemplo, depois peça para eu criar o JSON de outro
dispositivo e revise a minha resposta. Explique quais campos são obrigatórios,
quais são históricos e quais controlam o atuador.
```

## Aula 3 — ESP32, Wi-Fi e REST no Firebase

**Objetivo:** entender as chamadas HTTP do firmware sem depender de biblioteca
específica do Firebase.

Arquivos para estudar:

- `esp32/src/main.cpp`
- `esp32/platformio.ini`
- `esp32/diagram.json`

**Pontos para localizar no código:**

1. conexão Wi-Fi;
2. montagem da URL `/fila.json`;
3. `GET` da fila;
4. interpretação do JSON com `ArduinoJson`;
5. `PATCH` de status.

**Exercício:** identifique no código a diferença entre `GET`, `POST`, `PATCH`
e `DELETE` e diga qual deles o ESP32 usa para atualizar o estado de um pedido.

**Prompt da aula:**

```text
Quero fazer a Aula 3. Abra mentalmente o arquivo
`firmware/esp32-dispensa/src/main.cpp` e me explique cada etapa da comunicação HTTP
com Firebase RTDB. Não pule direto para o código: primeiro explique GET, POST,
PATCH e autenticação por token. Depois proponha uma pequena alteração segura
para eu implementar e testar no Serial Monitor.
```

## Aula 4 — Segurança e credenciais

**Objetivo:** impedir que outra pessoa envie comandos aos servos.

**Nunca faça:**

- publicar Firebase com `.read: true` e `.write: true` em uma rede real;
- enviar token real para GitHub;
- gravar token real diretamente em um repositório público;
- deixar o endpoint do ESP32 sem validar o dispositivo.

As regras Firebase do dispositivo não são versionadas neste repositório. O
contrato da API Laravel está em `docs/sara-firebase-integration.md`; não grave
tokens reais no código ou no histórico do Git.

**Exercício:** descreva o que poderia acontecer se qualquer pessoa pudesse
alterar `servo` ou `quantidade` na fila Firebase.

**Prompt da aula:**

```text
Quero fazer a Aula 4. Explique regras do Firebase RTDB, autenticação e tokens
para ESP32 sem revelar credenciais. Analise conceitualmente as regras da minha
fila e me ensine como verificar se uma regra protege leitura e escrita. Ao fim,
crie uma checklist de segurança para um protótipo e outra para hardware real.
```

## Aula 5 — Integração do site ao dispositivo

**Objetivo:** compreender o caminho completo de um pedido.

Arquivos principais:

- `src/app/Http/Controllers/Site/PedidosController.php`
- `src/app/Http/Controllers/Api/SaraDeviceController.php`
- `docs/sara-firebase-integration.md`
- `firmware/esp32-dispensa/src/main.cpp`

**Estado atual:** o site grava uma solicitação no MySQL e expõe eventos S.A.R.A.
por API Laravel. O firmware da dispensa espera outro formato na fila Firebase
`/fila`; a ponte entre esses contratos ainda não existe.

**Exercício:** desenhe esse fluxo em papel e indique quais dados não podem se
perder em uma queda de internet.

**Prompt da aula:**

```text
Quero fazer a Aula 5. Compare o fluxo S.A.R.A. da API Laravel com o formato
`/fila` que o firmware da dispensa consome. Mostre os arquivos envolvidos,
identifique os campos e eventos que precisam de uma ponte e peça para eu prever
falhas de Firebase, Wi-Fi e servo inválido.
```

## Aula 6 — Estados e máquina de estados

**Objetivo:** aprender a evitar pedidos presos ou repetidos.

Estados usados pelo firmware atual da dispensa (não são os estados do fluxo
S.A.R.A. do site; consulte `docs/sara-firebase-integration.md` para esse contrato):

```text
novo -> enviado_firebase/aguardando -> executando -> concluido
                                               └-> erro
```

Antes de movimentar o servo, o ESP32 confirma `executando`. Após movimentar,
confirma `concluido`. Se reiniciar durante o acionamento, marca erro para
conferência manual em vez de repetir automaticamente a entrega.

**Exercício:** proponha quais estados seriam necessários para uma porta
automática com sensores de abertura e fechamento.

**Prompt da aula:**

```text
Quero fazer a Aula 6. Ensine máquina de estados usando os status dos pedidos
do meu TCC. Mostre por que marcar "concluido" antes de mover o servo é errado.
Depois peça para eu desenhar a máquina de estados de outro atuador e revise os
casos de erro e reinício.
```

## Aula 7 — Confiabilidade e idempotência

**Objetivo:** projetar o comportamento quando algo falha no meio da entrega.

Estude no firmware:

- armazenamento local com `Preferences`;
- confirmação do `PATCH` antes do movimento;
- recuperação após reinício;
- seleção FIFO com timestamp de 64 bits.

**Pergunta-chave:** se o ESP32 reiniciar depois de mover o servo, mas antes de
enviar `concluido`, como evitar uma segunda entrega?

**Prompt da aula:**

```text
Quero fazer a Aula 7. Explique idempotência, confirmações, retries e memória
local no ESP32 usando o firmware do meu TCC. Simule comigo uma queda de energia
em cada etapa do pedido e me peça para decidir a ação segura. Depois mostre
como o Preferences protege contra entrega duplicada.
```

## Aula 8 — Wokwi, PlatformIO e testes

**Objetivo:** testar comportamento antes de conectar o mecanismo físico.

**Roteiro:**

1. Abra `firmware/esp32-dispensa/` no VS Code com PlatformIO.
2. Compile o firmware.
3. Rode o Wokwi pelo `wokwi.toml`.
4. Para testar movimentos sem Firebase, defina `USAR_FIREBASE = false`.
5. Confira no Serial Monitor cada pedido simulado e cada servo acionado.
6. Depois configure uma credencial de teste e valide a fila Firebase.

**Prompt da aula:**

```text
Quero fazer a Aula 8. Guie-me no VS Code para compilar e simular o projeto
PlatformIO/Wokwi. Faça uma etapa por vez e aguarde eu informar o resultado do
terminal ou Serial Monitor. Ajude a diagnosticar erros, mas não peça nem mostre
segredos do Firebase.
```

## Aula 9 — Hardware real

**Objetivo:** trocar a simulação por servos físicos com segurança.

Leia primeiro `firmware/esp32-dispensa/HARDWARE_REAL.md`. O foco é fonte externa de 5 V, GND
comum, calibração dos ângulos, testes de queda de tensão e supervisão humana.

**Prompt da aula:**

```text
Quero fazer a Aula 9. Vou migrar do Wokwi para servos físicos. Use o arquivo
`firmware/esp32-dispensa/HARDWARE_REAL.md` como checklist. Explique a ligação elétrica
de forma segura e faça perguntas sobre meu modelo de servo, fonte e quantidade
de atuadores antes de sugerir conexões ou alterar os pinos.
```

## Aula 10 — Reaplicando em outro contexto

**Objetivo:** aprender a reutilizar a arquitetura, não apenas o código.

Para adaptar o projeto, defina sempre:

1. qual evento gera uma tarefa;
2. qual JSON representa a tarefa;
3. qual dispositivo consome a fila;
4. qual atuador/sensor executa a ação;
5. quais estados confirmam sucesso e falha;
6. onde fica o histórico confiável;
7. como proteger a fila e recuperar falhas.

Exemplos: irrigação (válvula e duração), estacionamento (vaga e cancela),
laboratório (amostra e compartimento) ou estoque (item e motor).

**Prompt da aula:**

```text
Quero fazer a Aula 10. Ajude-me a adaptar a arquitetura Firebase RTDB + ESP32
para o seguinte contexto: [DESCREVA A IDEIA]. Primeiro faça perguntas sobre
evento, atuador, segurança e falhas. Depois proponha o modelo JSON, a máquina
de estados, as regras de Firebase e uma estrutura inicial de firmware. Ensine
o raciocínio antes de escrever código.
```

## Checklist de domínio

Você estará pronto para refazer o projeto em outro contexto quando conseguir:

- explicar por que MySQL e Firebase têm papéis diferentes;
- montar e validar um JSON de comando;
- identificar o pedido mais antigo da fila;
- atualizar estados sem entregar duas vezes;
- proteger Firebase e tokens;
- testar no Wokwi antes do hardware;
- planejar alimentação e segurança elétrica dos servos;
- desenhar uma máquina de estados para um novo dispositivo.
