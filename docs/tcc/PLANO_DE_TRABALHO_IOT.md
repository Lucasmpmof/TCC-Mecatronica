# Plano de Trabalho — TCC Mecatrônica e IoT

## Objetivo de entrega

Demonstrar um pedido feito no site sendo registrado de forma confiável, enviado ao ESP32 e executado pelo dispensador, com retorno de status e histórico no banco de dados.

## Regra de organização

Este repositório é a base versionada para documentação, planejamento, diagramas e entregáveis gerais do TCC.

Não copiar repositórios Git ou projetos KiCad para cá sem necessidade. Manter código-fonte nos repositórios próprios e registrar aqui o que foi decidido, testado e entregue.

## Atualização de componentes mecânicos e elétricos

### Base do braço: motor de passo

O servo da base foi substituído por um **NEMA 17**, controlado por um **DRV8825 com dissipador** e alimentado pela fonte chaveada **12 V / 10 A**.

Implicações para o projeto:

- A base deixa de ser controlada por ângulo de servo e passa a ser controlada por passos, direção e velocidade.
- O ESP32 precisará de sinais `STEP`, `DIR` e `ENABLE` para o DRV8825; não usar o sinal PWM comum de servo para a base.
- É necessário definir uma referência física de origem (*homing*), idealmente com fim de curso ou sensor óptico, porque NEMA 17 não informa sua posição real após reiniciar.
- Registrar no firmware a quantidade de passos por volta, microstepping, redução mecânica e limites de posição antes de escrever os movimentos finais.
- O NEMA 17 não tem uma corrente/tensão única: consultar a etiqueta ou datasheet do modelo comprado e ajustar o limite de corrente do DRV8825 para esse valor.

### Servos dos demais eixos

O servo de maior carga é um **digital de aproximadamente 20 kg·cm**, com engrenagens metálicas, alcance anunciado de 270° e operação na faixa de 6–8,4 V. Os outros servos são menos potentes.

Decisão mecânica recomendada:

- NEMA 17: rotação da base.
- Servo de 20 kg·cm: junta que carrega o maior braço/alavanca.
- Servos menores: garra e juntas leves, somente após teste de torque real.

### Distribuição de alimentação recomendada

```text
Rede AC
  -> fonte 12 V / 10 A
      -> DRV8825 + NEMA 17 (12 V, com capacitor próximo ao driver)
      -> conversor buck 12 V -> tensão dos servos (6,0 a 7,4 V conforme o modelo)
      -> conversor/regulador separado para ESP32 (5 V ou USB)

Todos os GNDs devem ser comuns: fonte, DRV8825, ESP32 e servos.
```

Cuidados obrigatórios:

- **Nunca alimentar servo de 6–8,4 V diretamente em 12 V.** Usar conversor buck dimensionado para a corrente de pico dos servos.
- Não alimentar servos pelo pino 5 V/3,3 V do ESP32.
- Colocar capacitor eletrolítico de reserva próximo ao VMOT/GND do DRV8825; picos do motor podem danificar o driver mesmo usando fonte de 12 V.
- Ajustar `Vref`/limite de corrente do DRV8825 antes de acoplar o NEMA 17 à mecânica; dissipador ajuda, mas não substitui a regulagem correta.
- Usar fusível, chave geral e desligamento de emergência no conjunto de potência.

## Frentes de trabalho

### 1. Comunicação IoT — prioridade principal

Responsável pelo contrato entre Laravel, Firebase e ESP32.

Entregas:

- Definir um único formato de mensagem para um pedido.
- Definir os estados oficiais: `aguardando`, `executando`, `concluido`, `erro`.
- Manter um firmware oficial para cada ESP32 e documentar a função de cada placa.
- Garantir que o ESP32 receba, confirme e conclua um pedido.
- Criar logs de comunicação e erros.
- Criar procedimento de teste ponta a ponta.

Decisão técnica inicial recomendada:

```text
Laravel -> MySQL (registro definitivo)
Laravel -> Firebase (fila temporária)
ESP32 -> Firebase (reserva e status)
ESP32 -> Laravel (resultado final)
```

### 2. Backend e banco de dados

Responsável por manter dados corretos, rastreáveis e seguros.

Entregas:

- Revisar e aplicar o schema de integração.
- Manter `tbl_produto` como fonte do produto e vínculo com `servo_num`.
- Manter `tbl_pedido_automacao` como histórico financeiro e operacional.
- Expor endpoints estáveis para criar, listar e atualizar pedidos.
- Proteger endpoints usados pelo ESP32.
- Criar dados de teste para os três servos.

### 3. Site e experiência do pedido

Responsável por tornar o pedido claro para quem demonstra o TCC.

Entregas:

- Exibir somente produtos disponíveis no dispensador.
- Informar número do pedido e status compreensível.
- Mostrar erro de forma amigável caso o hardware esteja indisponível.
- Manter o painel administrativo com histórico e indicadores.
- Comparar a cópia integrada local com o repositório do Pedro antes de juntar alterações.

### 4. Firmware e hardware

Responsável por executar o pedido físico de forma previsível.

Entregas:

- Mapear produto → servo → posição física.
- Mapear eixo → atuador → alimentação → pinos do ESP32.
- Validar NEMA 17/DRV8825 e cada servo isoladamente.
- Implementar homing da base e limites de software antes de movimentos automáticos.
- Implementar reconexão Wi‑Fi sem travar o dispositivo.
- Informar erro de servo inválido ou falha de comunicação.
- Separar claramente o firmware do dispensador do código do braço/esteira.

### 5. Integração, teste e apresentação

Responsável por provar que o sistema funciona e é reproduzível.

Entregas:

- Checklist de instalação local (Docker, banco, Firebase, ESP32).
- Casos de teste: sucesso, fila vazia, Wi‑Fi indisponível, Firebase indisponível e servo inválido.
- Vídeo ou roteiro de demonstração ponta a ponta.
- Diagrama final de arquitetura e fluxo de pedido.
- Registro de versões usadas no dia da apresentação.

## Ordem recomendada para começar

### Fase 1 — consolidar a base

1. Identificar qual repositório será a fonte oficial do site.
2. Manter separados os firmwares dos dois ESP32 e concluir primeiro o fluxo de cada placa.
3. Confirmar o banco e aplicar/revisar o schema de integração.
4. Documentar IP local, porta e credenciais somente em arquivo local não versionado.

### Fase 2 — fazer o menor fluxo funcionar

1. Cadastrar um produto com `automacao_ativo = true` e `servo_num = 1`.
2. Criar um pedido no endpoint Laravel.
3. Verificar registro no MySQL.
4. Verificar item na fila Firebase.
5. Fazer ESP32 executar somente um atuador seguro: primeiro a base em modo de teste com homing, ou um servo leve.
6. Verificar status final `concluido` no MySQL e Firebase.

### Fase 3 — robustez

1. Repetir para servos 2 e 3.
2. Adicionar reserva atômica do pedido na fila.
3. Adicionar autenticação da comunicação ESP32 → API.
4. Adicionar reconexão Wi‑Fi, timeout e log.
5. Testar erros sem deixar pedido preso em `executando`.

### Fase 4 — acabamento do TCC

1. Integrar melhorias do site do Pedro de forma controlada.
2. Melhorar painel e mensagens do usuário.
3. Produzir documentação e evidências.
4. Ensaiar a demonstração com plano B se a internet falhar.

## Melhorias prioritárias identificadas

### Críticas

- **Não deixar segredos no código:** credencial de Wi‑Fi e segredo Firebase devem ficar em configuração local ignorada pelo Git.
- **Proteger atualização de status:** `POST /api/pedidos/{id}/status` não deve aceitar alteração livre por qualquer cliente.
- **Evitar pedido duplicado:** o ESP32 hoje pode ler o mesmo pedido que outro dispositivo antes que o status mude; criar reserva atômica.
- **Definir uma única versão do firmware:** existem pelo menos duas abordagens no projeto.
- **Separar potência e lógica:** manter 12 V do motor, alimentação regulada dos servos e alimentação do ESP32 em ramos adequados, com GND comum.
- **Criar homing da base:** sem sensor de referência, a posição do NEMA 17 se perde após reinício ou passos perdidos.

### Importantes

- Fazer reconexão Wi‑Fi com limite de tentativas em vez de aguardar indefinidamente.
- Criar identificador do dispositivo e registrar qual ESP32 executou cada pedido.
- Incluir `tentativas`, data de início e data de fim no pedido.
- Criar mecanismo de recuperação para pedidos presos em `executando`.
- Validar se o produto e servo continuam ativos no momento da execução.

### Qualidade e apresentação

- Renomear/atualizar README público do site para explicar o TCC.
- Criar um diagrama oficial de arquitetura.
- Usar variáveis de ambiente e um `.env.example` completo.
- Criar testes de API e uma coleção Postman/Bruno.
- Criar checklist de pré-apresentação: rede, alimentação dos servos, banco, Firebase e logs.

## Próxima tarefa recomendada

Começar pela **Fase 2: fluxo mínimo com um servo**. Ela valida sua parte principal de IoT antes de investirmos tempo em layout, dashboard ou todos os mecanismos físicos.
