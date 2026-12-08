# ESP32 da esteira e braço

O HC-SR04 inicia a esteira a 40 cm, a velocidade diminui por PWM no ENA da L298N e o motor para a 8 cm. O TCS3200 classifica vermelho, verde e azul; o braço pega e deposita no destino configurado. A triagem independe de pedidos do site.

Abra `esp32-triagem.ino` na Arduino IDE. O `loop()` mostra o ciclo da esteira. Na aba `braco.ino`, `guardarBloco()` mostra a ordem dos movimentos. A aba `sensor_cor.ino` lê o TCS3200. Os valores que você ajusta ficam em `config.h`.

## Ligações para esta versão

| Dispositivo | GPIO |
|---|---|
| HC-SR04 TRIG / ECHO | 18 / 21 |
| L298N ENA / IN1 / IN2 | 26 / 23 / 22 |
| TCS3200 S0 / S1 / S2 / S3 / OUT | 13 / 27 / 14 / 32 / 35 |
| Servos base / extensão / altura / garra | 15 / 2 / 5 / 19 |

Com a alimentação desligada, confira a fiação. A garra usa o GPIO 19 do teste do braço. O TRIG, antes no 19, passa ao GPIO 18. Retire o jumper ENA ao ligar ENA ao GPIO 26. O ECHO do HC-SR04 em 5 V precisa de divisor de tensão para 3,3 V. Confira também se OUT do TCS3200 respeita 3,3 V. Use fonte regulada para os servos e GND comum ao ESP32. Os GPIO 2, 5 e 15 participam da inicialização do ESP32 clássico.

## Calibração antes de acionar

1. `COMISSIONADO` começa `false`: a esteira fica desligada e os servos não são conectados. O monitor serial em 115200 mostra distância e RGB normalizado a cada três segundos. Coloque cada bloco parado na posição de leitura, com a mesma luz, e registre vários valores RGB. Insira a média de cada cor, na ordem vermelho, verde e azul, em `REFERENCIA_COR`. Teste iluminação, distância e cores semelhantes; ajuste `ERRO_MAXIMO_COR`.
2. `REPOUSO`, `COLETA`, `ERGUIDO` e `DESTINOS` estão em graus na ordem base, extensão e altura. São as posições usadas no teste do braço. Confira sem carga se cada destino coincide com a boca do compartimento na montagem final. A garra abre em 85° e fecha em 15°, com comandos limitados a 90°. Só os limites de pulso de cada servo, `PULSO_MIN` e `PULSO_MAX`, estão em microssegundos. Ao ligar, o firmware comissionado comanda a posição de repouso.
3. Confirme que o ultrassom acompanha o mesmo objeto e que o percurso até o sensor de cor corresponde a 40–8 cm. Ajuste `PWM_MIN`, `PWM_MAX` e distância de liberação conforme a montagem. Ao terminar, o próximo ciclo só começa após três leituras acima de 45 cm; se a parede de fundo estiver mais perto que isso será preciso ajustar a distância ou a montagem.
4. Confirme a sequência, pesos, limites, alimentação e parada física. Só então altere `COMISSIONADO` para `true` e grave o firmware. A cor desconhecida, falha persistente de eco em movimento ou tempo excedido para a esteira. Reinício exige conferência manual da posição e do objeto.

Para conferir o ultrassom, coloque o bloco a uma distância conhecida. Na função `medirDistanciaCm()`, `pulseIn` mede quanto tempo o eco levou para voltar. Cada 58 µs de ida e volta correspondem a cerca de 1 cm entre o sensor e o bloco. Um valor de −1 no monitor indica ausência de eco.
