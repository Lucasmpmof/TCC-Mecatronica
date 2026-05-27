<?php
// app/Services/FirebaseService.php
//
// Responsabilidade ÚNICA: comunicar com o Firebase RTDB.
// O resto do sistema não sabe que o Firebase existe.

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    private string $baseUrl;
    private string $secret;

    public function __construct()
    {
        // Coloque no .env:
        //   FIREBASE_DATABASE_URL=https://tcc-teste2-ddf7b-default-rtdb.firebaseio.com
        //   FIREBASE_SECRET=SEU_DATABASE_SECRET
        $this->baseUrl = rtrim(config('services.firebase.url'), '/');
        $this->secret  = config('services.firebase.secret');
    }

    // --------------------------------------------------------
    // Publica um pedido na fila do Firebase para o ESP32 ler
    // Retorna a chave gerada pelo Firebase (ex: "-OAbc123")
    // --------------------------------------------------------
    public function publicarPedido(array $dados): ?string
    {
        // Estrutura que o ESP32 vai ler
        $payload = [
            'produto'    => $dados['produto_slug'],
            'quantidade' => $dados['quantidade'],
            'servo'      => $dados['servo_num'],
            'pedido_id'  => $dados['pedido_id'],
            'status'     => 'aguardando',
            'timestamp'  => now()->timestamp * 1000,
        ];

        try {
            $response = Http::post(
                "{$this->baseUrl}/fila.json?auth={$this->secret}",
                $payload
            );

            if ($response->successful()) {
                return $response->json('name'); // Firebase retorna { "name": "-OAbc123" }
            }

            Log::error('[Firebase] Falha ao publicar pedido', [
                'status'  => $response->status(),
                'body'    => $response->body(),
                'payload' => $payload,
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('[Firebase] Exceção ao publicar pedido', ['msg' => $e->getMessage()]);
            return null;
        }
    }

    // --------------------------------------------------------
    // Atualiza o status de um pedido já publicado no Firebase
    // Chamado após ESP32 confirmar ou após timeout
    // --------------------------------------------------------
    public function atualizarStatus(string $firebaseKey, string $status): bool
    {
        try {
            $response = Http::patch(
                "{$this->baseUrl}/fila/{$firebaseKey}.json?auth={$this->secret}",
                ['status' => $status]
            );

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('[Firebase] Falha ao atualizar status', ['key' => $firebaseKey, 'msg' => $e->getMessage()]);
            return false;
        }
    }

    // --------------------------------------------------------
    // Remove pedido da fila após conclusão
    // Mantém o Firebase enxuto — histórico fica no MySQL
    // --------------------------------------------------------
    public function removerDaFila(string $firebaseKey): void
    {
        try {
            Http::delete("{$this->baseUrl}/fila/{$firebaseKey}.json?auth={$this->secret}");
        } catch (\Exception $e) {
            Log::warning('[Firebase] Falha ao remover da fila', ['key' => $firebaseKey]);
        }
    }
}
