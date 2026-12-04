# Divisão entre dois ESP32

- **ESP32 da triagem:** sensor HC-SR04, TCS3200, motor DC com L298N, três servos de 270° e garra de 180°. [Ligações e calibração](../../firmware/esp32-triagem/README.md).
- **ESP32 da dispensa:** três SG90, um por compartimento, comandados pela fila Firebase. [Configuração e calibração](../../firmware/esp32-dispensa/README.md).

Os pinos iguais nas duas placas são independentes. Os servos e o motor precisam de alimentação externa adequada, GND comum onde há sinais compartilhados e proteção apropriada. A fonte de 12 V não deve ser ligada diretamente a servos de baixa tensão: usar conversores regulados conforme os modelos reais. Não utilizar GPIO do ESP32 para fornecer potência a motor ou servo.

Os dois programas começam bloqueados para calibração. A ponte do site e as credenciais do Firebase precisam ser configuradas. Antes de operar, conferir pinos, tensão, sentidos de movimento, distâncias e leitura de cores, e testar cada mecanismo com segurança.
