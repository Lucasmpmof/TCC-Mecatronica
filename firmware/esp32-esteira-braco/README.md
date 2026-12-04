# ESP32 1 — simulacao da esteira e do braco

Este projeto oferece uma **simulacao por Monitor Serial** para combinar eventos
da esteira e do braco, e um diagnostico opcional dos sensores. Por padrao nao
configura pinos e nao le sensores. Nenhum modo envia comandos a servos ou motor.
Nao e a automacao fisica pronta.

O usuario informou um HC-SR04 fixo apontando para o objeto em aproximacao, um
TCS3200 e uma ponte H. A ideia e ligar a esteira ao detectar o objeto e reduzir
a velocidade ate a posicao do sensor de cor. Os valores de distancia e o modelo
da ponte H ainda nao sao conhecidos: a simulacao usa o evento manual `CHEGOU`.

## Testar no ESP32

1. Abra esta pasta no PlatformIO, compile e grave na placa ESP32 Dev Module.
2. Abra o Monitor Serial em 115200 baud, com final de linha `Newline`.
3. Envie estes comandos, um por vez:

```text
OBJETO
CHEGOU
COR VERMELHO
FIM
```

O programa mostra as etapas que seriam executadas. As cores aceitas na simulacao
sao `VERMELHO`, `VERDE` e `AZUL`. Seus destinos nao estao configurados.
Use `ESTADO` para consultar, `AJUDA` para ver os comandos, `PARAR` para
interromper o fluxo simulado e `RESET` para voltar ao inicio. Esses comandos
nao cortam energia nem controlam equipamentos fisicos.

## Diagnostico dos sensores (opcional)

Desligue toda alimentacao para montar. Confira a placa fisica antes de usar os
pinos propostos em `src/main.cpp`; eles nao sao uma fiacao ja verificada. Com
ESP32 Dev Module classico, foram propostos:

- HC-SR04: TRIG no GPIO 25, ECHO no GPIO 34 **atraves de adaptacao de nivel**.
- TCS3200: S0 no GPIO 18, S1 no 19, S2 no 21, S3 no 22 e OUT no 35, se
  eletricamente compativeis; OE deve estar habilitado conforme o modulo.
- GNDs dos sensores e do ESP32 em comum. Os quatro sinais de servo do projeto
  de teste usam outros pinos (13, 27, 14 e 32).

O ECHO do HC-SR04 alimentado em 5 V pode enviar 5 V: nao conecte diretamente a
um GPIO. Use divisor ou conversor de nivel adequado e confira a tensao. Verifique
a alimentacao, o nivel de OUT e os limiares de entrada do modulo TCS3200 real;
adapte niveis se necessario. O CI TCS3200 admite 2,7–5,5 V, mas isso nao
garante que toda placa comercial funcione corretamente em qualquer tensao.
Confirme tambem que o HC-SR04 reconhece o sinal TRIG de 3,3 V na montagem.
O GPIO do ESP32 nao deve receber 5 V.

Depois de conferir as conexoes, altere `HABILITAR_DIAGNOSTICO_SENSORES` para
`true`, recompile e grave. `DISTANCIA` mede uma vez; `CORES` mostra pulsos brutos
dos filtros vermelho, verde e azul em escala de 20%. A ausencia de sinal e
informada apos tempo limite. Esses valores nao sao classificacao automatica:
precisam de calibracao para iluminacao, distancia e objetos reais. A leitura
nao altera o estado da simulacao e nao controla a ponte H.

Referencias: [TCS3200, folha de dados do fabricante](https://look.ams-osram.com/m/664723bdb31f55db/original/TCS3200-DS000107.pdf)
e [HC-SR04 para ESP32, incluindo adaptacao do ECHO](https://components.espressif.com/components/phlangone/hc_sr04/versions/2.0.0/readme).

## Falta para conectar ao projeto real

- Confirmar ligacoes e niveis eletricos reais dos sensores.
- Medir limiares de distancia de deteccao, desaceleracao e parada, e confirmar
  que a geometria do sensor distingue a chegada na posicao do sensor de cor.
- Identificar o modelo da ponte H e do motor, alimentacao e pinos de comando.
- Definir destino de cada cor e sequencias de posicoes das quatro juntas.
- Calibrar servos, limites mecanicos, deteccao e fonte antes de acionar o braco.
- Implementar e validar leitura dos sensores e controle real da esteira e do
  braco; incluir estrategia de parada e falhas adequada a montagem real.

Este firmware ainda nao executa a separacao física nem recebe pedidos do site.
A divisão das placas e o estado da integração estão em
[`../../docs/tcc/GUIA_DOIS_ESP32.md`](../../docs/tcc/GUIA_DOIS_ESP32.md). Os
sketches avulsos de bancada não fazem parte deste repositório.
