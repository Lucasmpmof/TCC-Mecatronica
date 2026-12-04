# ESP32 da esteira e braço

O HC-SR04 inicia a esteira a 40 cm, a velocidade diminui por PWM no ENA da L298N e o motor para a 8 cm. O TCS3200 classifica vermelho, verde e azul; o braço pega e deposita no destino configurado. A triagem independe de pedidos do site.

## Ligações propostas — confirmar antes de energizar

| Dispositivo | GPIO |
|---|---|
| HC-SR04 TRIG / ECHO | 19 / 21 |
| L298N ENA / IN1 / IN2 | 26 / 23 / 22 |
| TCS3200 S0 / S1 / S2 / S3 / OUT | 13 / 27 / 14 / 32 / 35 |
| Servos braço 1 / 2 / 3 / garra | 18 / 5 / 4 / 15 |

Retire o jumper ENA ao ligar ENA ao GPIO 26. Verifique o sentido do motor. O ECHO do HC-SR04 em 5 V precisa de divisor de tensão para 3,3 V. Alimente o TCS3200 com tensão adequada ao módulo e garanta que OUT não exceda 3,3 V. Fonte dos atuadores externa e regulada, com GND comum aos sinais. GPIO 4, 5 e 15 são pinos de boot: confira se os dispositivos conectados não impedem a inicialização.

## Calibração antes de acionar

1. `COMISSIONADO` começa `false`: a esteira fica desligada e os servos não são conectados. O monitor serial em 115200 mostra distância e RGB normalizado a cada três segundos. Coloque cada bloco parado na posição de leitura, com a mesma luz, e registre vários valores RGB. Insira a média de cada cor, na ordem vermelho, verde e azul, em `REFERENCIA_COR`. Teste iluminação, distância e cores semelhantes; ajuste `ERRO_MAXIMO_COR`.
2. Confirme os modelos dos servos, sua alimentação, limites seguros de pulso e sentido. Ajuste `PULSO_MIN`, `PULSO_MAX` e as poses em microssegundos. As posições de exemplo NÃO foram medidas. Há uma pose de repouso, pegar com garra aberta, pegar fechada, levantar e uma pose de destino com garra fechada e outra aberta por cor. Calibre individualmente, com servo solto e sem carga. A primeira energização pode movimentar o servo para o repouso configurado.
3. Confirme que o ultrassom acompanha o mesmo objeto e que o percurso até o sensor de cor corresponde a 40–8 cm. Ajuste `PWM_MIN`, `PWM_MAX` e distância de liberação conforme a montagem. Ao terminar, o próximo ciclo só começa após três leituras acima de 45 cm; se a parede de fundo estiver mais perto que isso será preciso ajustar a distância ou a montagem.
4. Confirme a sequência, pesos, limites, alimentação e parada física. Só então altere `COMISSIONADO` para `true` e grave o firmware. A cor desconhecida, falha persistente de eco em movimento ou tempo excedido para a esteira. Reinício exige conferência manual da posição e do objeto.

O comando de PWM depende de ENA conectado ao ESP32. Nenhuma posição, cor ou corrente foi medida no equipamento; a compilação não é um teste físico.
