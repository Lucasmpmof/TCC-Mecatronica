# Levar o S.A.R.A. para a escola

O GitHub leva o código, não leva automaticamente o banco desta máquina, bibliotecas instaladas, credenciais, nem as posições calibradas. Esta página prepara o site e os dois ESP32 em um computador Windows novo. Use uma cópia local das configurações; nunca publique senhas ou tokens no Git.

## Antes de sair

- Leve o endereço do seu GitHub e, se necessário, baixe a pasta do repositório em um pendrive. Para instalar as dependências pela primeira vez é necessária internet; prepare o computador de destino antes da apresentação se possível.
- Leve dois cabos USB que transmitam dados, a fonte e os conversores ajustáveis, multímetro, servos, motor DC e L298N, HC-SR04, TCS3200, conexões, blocos e uma forma de cortar a alimentação dos atuadores.
- Para pedidos com dispensa, obtenha localmente a URL HTTPS e uma credencial válida do mesmo Firebase Realtime Database, além do Wi-Fi que o ESP32 conseguirá acessar. A escola precisa permitir acesso à internet ao Firebase; uma rede que exige login em página pode não funcionar com o ESP32. Mantenha as credenciais fora de repositórios e conversas públicas.
- Anote e leve separadamente os valores reais das poses, pulsos seguros, referências de cor, distâncias e ângulos dos servos, depois de medidos. Os valores de exemplo não são calibração.

## 1. Site em computador novo

Instale e inicie Docker Desktop com suporte a contêineres Linux. Para o site, abra PowerShell na pasta do repositório que contém `docker-compose.yml`. Baixe o ZIP do GitHub ou extraia a cópia no pendrive; Git é opcional.

Na primeira vez, apenas se `src\.env` ainda não existir:

```powershell
Copy-Item src\.env.example src\.env
```

Execute em sequência, aguardando cada comando terminar:

```powershell
docker compose up -d --build nginx php mysql
docker compose run --rm composer install
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate --force
docker compose run --rm --no-deps node npm ci --ignore-scripts
docker compose run --rm --no-deps node npm run build
```

Em uma base totalmente vazia, preencha o cardápio de referência:

```powershell
docker compose exec php php artisan db:seed --class=CatalogoInicialSeeder
```

O seeder só importa quando categorias, produtos e banners estão vazios. Os preços são históricos: confira-os. Abra `http://localhost:8081`. Nessa opção o banco MySQL está no volume local do Docker do computador da escola, separado do computador de casa. Não execute `key:generate` novamente depois de instalar a aplicação, pois muda a chave da aplicação.

Para criar um login de administrador local e configurar produtos, siga o trecho de `php artisan tinker` no [README principal](../../README.md), definindo as credenciais em privado. No painel `/admin`, confirme em Produtos a associação entre alimento e compartimento. Inicialmente o catálogo de referência associa brownie ao vermelho, bolo banana ao verde e torta limão ao azul; essa escolha precisa coincidir com a montagem real.

Na próxima utilização, com Docker Desktop aberto, basta abrir PowerShell na mesma pasta e executar:

```powershell
docker compose up -d nginx php mysql
```

Não apague o volume do MySQL: ele guarda os dados locais do projeto. Se a porta 8081 estiver em uso, pare somente o serviço que você identificou como o seu servidor anterior ou altere a porta publicada no Compose.

## 2. Gravar os ESP32

Na Arduino IDE, instale o suporte ESP32 da Espressif se ainda não estiver presente: em **Arquivo > Preferências**, adicione em URLs adicionais de gerenciadores de placas `https://espressif.github.io/arduino-esp32/package_esp32_index.json`; em **Ferramentas > Placa > Gerenciador de Placas**, procure `esp32` e instale o pacote da Espressif. Veja o [guia oficial](https://docs.espressif.com/projects/arduino-esp32/en/latest/installing.html). Selecione **ESP32 Dev Module** para a placa ESP32 clássica, depois confirme a porta em **Ferramentas > Porta**.

No Gerenciador de Bibliotecas da Arduino IDE, instale **ESP32Servo** e **ArduinoJson** versão 7. As bibliotecas WiFi, HTTPClient e Preferences são fornecidas pelo pacote ESP32. Identifique a porta USB no Gerenciador de Dispositivos do Windows; conecte apenas a placa escolhida se necessário. Abra cada sketch abaixo, clique em **Verificar**, depois em **Carregar** e abra o monitor serial em 115200.

1. **Triagem:** abra `firmware/esp32-triagem/esp32-triagem.ino`. Na mesma pasta, abra `config.h` e confira os pinos, pulsos, posições e referências RGB medidas. `COMISSIONADO` é `false` no início: a saída de motor fica parada e os servos não são acionados; o serial permite ler distância e RGB. Só altere para `true` depois de conferir a calibração e o mecanismo. O percurso inicial está configurado de 40 a 8 cm. O jumper ENA deve estar removido para o GPIO controlar a velocidade.
2. **Dispensa:** abra `firmware/esp32-dispensa/esp32-dispensa.ino`. Na mesma pasta, copie `config.example.h` como `config.local.h`, preencha Wi-Fi e Firebase na cópia e ajuste `CONFIG_SERVOS` no sketch. Confira servo 1 vermelho, servo 2 verde e servo 3 azul na instalação. Após calibrar e conferir os mecanismos, altere `DISPENSA_COMISSIONADA` para `true` na cópia local e grave a placa. O arquivo local é ignorado pelo Git, mas ainda contém informações privadas: não o compartilhe publicamente.

Cada pasta deve permanecer completa, incluindo seus arquivos `.h`; não copie apenas o `.ino`. No PlatformIO os mesmos sketches também são usados, através dos pequenos arquivos `src/main.cpp` condicionais, sem uma segunda versão da lógica.

Consulte as ligações completas e os cuidados de calibração nos READMEs de [triagem](../../firmware/esp32-triagem/README.md) e [dispensa](../../firmware/esp32-dispensa/README.md). O HC-SR04 em 5 V exige divisor no ECHO para o ESP32 e a saída TCS3200 também deve respeitar 3,3 V. Os servos precisam de tensão regulada adequada ao modelo e alimentação externa com GND comum aos sinais: não ligue os 12 V diretamente aos servos. Ajuste e meça a saída de cada conversor antes de conectar as cargas. Não há motor de passo neste projeto.

## 3. Conectar pedidos à dispensa

No `src\.env` do computador da escola, defina `SARA_FIREBASE_URL` e `SARA_FIREBASE_TOKEN` para o mesmo banco e regras usados pelo ESP32 da dispensa. Não coloque essas informações no Git. A ponte é executada em uma janela PowerShell separada, na pasta raiz do projeto:

```powershell
docker compose exec php php artisan config:clear
docker compose exec php php artisan sara:sincronizar-dispensa
```

Mantenha essa janela aberta enquanto fizer pedidos. Use uma instância da ponte e um ESP32 consumidor. Se a internet, as credenciais ou a ponte falharem, o site pode aparecer, mas a dispensa não recebe o pedido. A sequência completa e os limites constam em [integração Firebase](../sara-firebase-integration.md).

## 4. Conferência prática

Com a área livre e supervisão, primeiro confira leitura de distância, referências de cor, sentidos e limites, e cada servo separadamente sem carga. Depois faça o ciclo da esteira e braço com um único objeto e, em seguida, um pedido por vez com o bloco correto no compartimento. Sem sensor de saída, o estado de comando concluído não confirma que o bloco caiu. Se algo travar ou ocorrer reinício, corte a energia dos atuadores e confira a posição e a entrega antes de repetir. A montagem e a integração ainda não foram verificadas fisicamente neste repositório.
