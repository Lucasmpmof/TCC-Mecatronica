# Arquitetura do TCC de Mecatrônica

## Decisão central

O sistema web deve ser um **monólito modular**, não um conjunto de microserviços. O hardware foi dividido em dois ESP32 especializados: um para esteira, sensores e braço; outro para a dispensa.

Laravel concentra regras de negócio, API, persistência e painel. Os ESP32 executam funções físicas separadas. MySQL é a fonte definitiva dos dados; Firebase é uma fila/telemetria auxiliar, nunca a única fonte de verdade. A integração atual do site com a fila do firmware da dispensa ainda está pendente.

Essa decisão reduz dependências, facilita a demonstração e deixa os erros rastreáveis.

## Visão do sistema

```text
Cliente
  -> Site Laravel
      -> Módulo de Pedidos
          -> MySQL (fonte de verdade)
          -> Serviço de Dispositivos
              -> API protegida para ESP32
              -> Firebase (espelho opcional)
                  -> ESP32 1: esteira, HC-SR04, TCS3200 e braço
                  -> ESP32 2: dispensa com três servos SG90
```

## Limites de responsabilidade

### Site

- Mostra produtos disponíveis.
- Cria pedido e mostra seu estado.
- Não controla motor, servo ou pino do ESP32.

### Backend Laravel

- Valida pedido e calcula valores financeiros.
- Decide se um produto pode ser automatizado.
- Converte pedido em trabalho físico.
- Reserva cada tarefa para apenas um controlador por vez.
- Armazena o histórico completo de execução.
- Expõe API autenticada ao ESP32.

### ESP32

- Conecta-se à rede.
- Pede o próximo comando ao Laravel.
- Executa somente movimentos permitidos.
- Lê sensores e fim de curso.
- Reporta sucesso, falha e diagnóstico.
- Não calcula preço, lucro ou regra de produto.

### Firebase

- Pode atualizar painel em tempo real e facilitar depuração.
- Não deve ser requisito para que o MySQL mantenha o histórico correto.
- Não deve receber segredos no firmware se houver alternativa de API autenticada.

## Organização atual do repositório

Este repositório é a base versionada do TCC e já usa esta organização:

```text
TCC-Mecatronica/
  src/                      # Laravel, site, API e migrations MySQL
  firmware/
    esp32-dispensa/         # consumidor Firebase para três SG90
  docker/                   # containers e configuração local
  docs/
    tcc/                    # arquitetura e divisão dos dois ESP32
    sara-firebase-integration.md
```

Testes, simulações de bancada, materiais de planejamento e dependências geradas não fazem parte da árvore versionada.

## Módulos de software no Laravel

Separar código por domínio, mesmo continuando em uma única aplicação:

```text
app/
  Domain/
    Catalog/                # Produto e disponibilidade
    Orders/                 # Pedido, preço, lucro e estados
    Devices/                # Dispositivo, credencial e reserva de trabalho
    Automation/             # Plano de movimento e execução física
  Application/
    CreateOrder.php
    ClaimNextJob.php
    CompleteJob.php
    FailJob.php
  Infrastructure/
    Persistence/            # Eloquent/MySQL
    Realtime/               # Firebase, se mantido
  Http/
    Controllers/
      Api/
      Site/
      Admin/
```

Primeira regra: controllers devem receber requisições e devolver respostas; regras como “reservar pedido”, “calcular lucro” e “montar comando” ficam em serviços de aplicação.

## Modelo de domínio recomendado

### Produto

É o item comercial. Possui nome, preço, custo, ativo e configuração de automação.

### Pedido

É o registro comercial e financeiro. Uma vez criado, preço e custo precisam permanecer congelados no histórico.

### Trabalho de automação

É a execução física derivada de um pedido. Separar este conceito evita misturar venda com movimento do robô.

Campos recomendados:

```text
job_id
pedido_id
dispositivo_id
estado
tentativas
reservado_em
iniciado_em
finalizado_em
erro_codigo
erro_detalhe
```

No início, `tbl_pedido_automacao` pode representar esse trabalho. Quando o projeto amadurecer, criar uma tabela explícita `tbl_trabalho_automacao` deixa a modelagem mais limpa.

### Dispositivo

Representa o ESP32 físico. Deve ter identificador, token/credencial, último contato, versão do firmware e estado de saúde.

## Máquina de estados obrigatória

```text
novo
  -> aguardando_dispositivo
  -> reservado
  -> executando
  -> concluido

novo/aguardando/reservado/executando
  -> erro

reservado/executando
  -> expirado              # dispositivo parou ou perdeu rede
```

Regras:

- Apenas Laravel muda de `aguardando_dispositivo` para `reservado`.
- Apenas o dispositivo que reservou o trabalho pode informar resultado.
- `concluido`, `erro` e `expirado` são estados finais.
- Um trabalho sem resposta após prazo definido deve ser marcado `expirado` ou voltar à fila com contador de tentativas.

## Contrato de comunicação IoT

O dispositivo faz *polling* curto; para um TCC isso é mais confiável e fácil de depurar que conexões persistentes.

```text
GET /api/iot/devices/{deviceId}/jobs/next
Headers: X-IoT-Token

POST /api/iot/jobs/{jobId}/events
Headers: X-IoT-Token
Body: estado, erro_codigo, erro_detalhe, telemetria
```

Resposta de comando deve carregar intenção de alto nível, e não detalhes elétricos do site:

```json
{
  "job_id": 42,
  "action": "dispensar_produto",
  "product_id": 3,
  "quantity": 1,
  "actuator": {
    "type": "servo",
    "id": 2
  }
}
```

Para braço com NEMA 17, o firmware recebe uma ação como `posicionar_base`, e internamente converte para passos, direção, aceleração e homing. O Laravel nunca deve mandar pulsos, passos brutos ou pinos GPIO.

## Arquitetura do firmware

Separar firmware em componentes pequenos:

```text
firmware/esp32/src/
  main.cpp                 # ciclo principal
  config.h                 # somente referências; segredos fora do Git
  network.cpp              # Wi-Fi e reconexão
  api_client.cpp           # Laravel + autenticação
  job_runner.cpp           # máquina de estados do trabalho
  motion/
    stepper_base.cpp       # NEMA 17 + DRV8825 + homing
    servo_arm.cpp          # juntas e garra
    safety.cpp             # fim de curso, timeout e parada
```

O firmware precisa usar uma máquina de estados não bloqueante. Evitar `delay()` longo em movimentos: ele impede leitura de sensores, reconexão Wi‑Fi e parada de emergência.

## Segurança e confiabilidade mínimas

- Token individual por ESP32, armazenado em configuração local e nunca no Git.
- HTTPS quando a API sair da rede local.
- Timeout de trabalho e *heartbeat* do dispositivo.
- Fim de curso na base com NEMA 17; limitar posição por software e hardware.
- Chave geral, fusível e parada de emergência para potência.
- Alimentação separada: 12 V para NEMA/DRV8825, buck próprio para servos, regulador próprio para ESP32 e GND comum.
- Log de cada transição de estado e erro, incluindo `device_id`.

## Ordem de implementação

1. Consolidar o contrato de trabalho e os estados no Laravel.
2. Implementar a ponte entre os pedidos do site e a fila Firebase da dispensa.
3. Concluir e versionar o firmware da esteira e do braço.
4. Manter um firmware por função: um para cada ESP32.
5. Implementar homing do NEMA 17 e integrar a sequência física do braço.
6. Sincronizar estados da dispensa com o MySQL por meio da API Laravel.
7. Adicionar dashboard de status e telemetria.
8. Definir o modo de demonstração sem internet, mantendo Laravel e MySQL locais.

## Critério de arquitetura aprovada

O sistema estará bem estruturado quando for possível responder, por um único `job_id`:

1. Quem fez o pedido?
2. Qual produto e qual quantidade foram solicitados?
3. Qual dispositivo reservou a execução?
4. Em que momento o trabalho começou e terminou?
5. Qual atuador foi acionado?
6. O que ocorreu em caso de falha?

Se o sistema responder essas perguntas sem depender de memória ou observação manual, ele estará sólido para apresentação e evolução.
