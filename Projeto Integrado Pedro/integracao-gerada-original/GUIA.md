# ============================================================
# GUIA DE IMPLANTAÇÃO — TCC Sistema de Pedidos
# ============================================================

## Estrutura de arquivos gerados
```
tcc-arquitetura/
├── laravel/
│   ├── migrations/schema.sql       ← rode no MySQL
│   ├── models/Pedido.php           ← copie para app/Models/
│   ├── models/Produto.php          ← copie para app/Models/
│   ├── services/FirebaseService.php← copie para app/Services/
│   ├── controllers/PedidoController.php ← copie para app/Http/Controllers/
│   └── routes/api.php              ← substitui routes/api.php
├── esp32/
│   └── firmware.ino                ← abra no Arduino IDE
├── firebase-rules/
│   └── rules.json                  ← cole no Firebase Console > Regras
└── firebase-data-novo.js           ← substitui firebase-data.js do dashboard
```

## Passo a passo

### 1. MySQL (via Docker)
```bash
# Entre no container MySQL
docker exec -it nome_do_container_mysql mysql -u root -p

# Execute o schema
source /caminho/para/schema.sql;
```

### 2. Laravel — arquivo .env
Adicione estas linhas ao seu .env:
```
FIREBASE_URL=https://tcc-teste2-ddf7b-default-rtdb.firebaseio.com
FIREBASE_SECRET=SEU_DATABASE_SECRET
```

### 3. Laravel — config/services.php
Adicione dentro do array `return [...]`:
```php
'firebase' => [
    'url'    => env('FIREBASE_URL'),
    'secret' => env('FIREBASE_SECRET'),
],
```

### 4. Laravel — copie os arquivos
- app/Models/Pedido.php
- app/Models/Produto.php
- app/Services/FirebaseService.php (crie a pasta Services se não existir)
- app/Http/Controllers/PedidoController.php
- routes/api.php (substitua o existente)

### 5. Firebase Console
- Acesse console.firebase.google.com → projeto → Realtime Database → Regras
- Cole o conteúdo de firebase-rules/rules.json
- Clique em Publicar

### 6. ESP32 — Arduino IDE
Abra firmware.ino e preencha:
- WIFI_SSID e WIFI_PASS
- FIREBASE_SECRET (mesmo do .env)
- LARAVEL_URL (IP local ou domínio do Laravel)

Bibliotecas necessárias (Gerenciador de Bibliotecas):
- Firebase ESP32 Client (mobizt)
- ESP32Servo
- ArduinoJson

### 7. Dashboard
- Substitua o firebase-data.js atual pelo firebase-data-novo.js
- Preencha LARAVEL_API com o IP/domínio do seu servidor Laravel

## Fluxo de dados completo
```
Site de pedidos
  └─ POST /api/pedidos → PedidoController@criar
       ├─ Salva no MySQL (status: novo → enviado_firebase)
       └─ FirebaseService::publicarPedido() → /fila/<key>
            └─ ESP32 lê /fila (status: aguardando)
                 ├─ POST /api/pedidos/{id}/status (status: executando)
                 ├─ Aciona servo N vezes
                 └─ POST /api/pedidos/{id}/status (status: concluido)
                      └─ Laravel remove /fila/<key> do Firebase

Dashboard
  ├─ Métricas históricas → GET /api/dashboard (MySQL, via Laravel)
  └─ Fila ao vivo        → Firebase RTDB /fila (tempo real)
```

## Status de pedidos
| Status           | Onde              | Significado                          |
|------------------|-------------------|--------------------------------------|
| novo             | MySQL             | Pedido criado, ainda não publicado   |
| enviado_firebase | MySQL             | Publicado no Firebase, ESP32 vai ler |
| executando       | MySQL + Firebase  | ESP32 acionando servos               |
| concluido        | MySQL             | Servos executaram com sucesso        |
| erro             | MySQL             | Algo deu errado (ver erro_msg)       |

## Dicas para o TCC
- O Firebase fica sempre enxuto — só pedidos da fila ativa
- Todo histórico e métricas vêm do MySQL via Laravel
- Para reprocessar um pedido com erro: chame FirebaseService::publicarPedido() novamente
- CORS: adicione ao Laravel o pacote fruitcake/laravel-cors se o dashboard
  estiver em domínio diferente
