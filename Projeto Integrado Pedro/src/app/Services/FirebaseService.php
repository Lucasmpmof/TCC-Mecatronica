<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    private string $baseUrl;
    private ?string $secret;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.firebase.url'), '/');
        $this->secret = config('services.firebase.secret');
    }

    public function publicarPedido(array $dados): ?string
    {
        if ($this->baseUrl === '' || empty($this->secret)) {
            Log::warning('[Firebase] FIREBASE_DATABASE_URL ou FIREBASE_SECRET nao configurado.');
            return null;
        }

        $payload = [
            'produto' => $dados['produto_slug'],
            'quantidade' => $dados['quantidade'],
            'servo' => $dados['servo_num'],
            'pedido_id' => $dados['pedido_id'],
            'status' => 'aguardando',
            'timestamp' => now()->timestamp * 1000,
        ];

        try {
            $response = Http::post(
                "{$this->baseUrl}/fila.json?auth={$this->secret}",
                $payload
            );

            if ($response->successful()) {
                return $response->json('name');
            }

            Log::error('[Firebase] Falha ao publicar pedido', [
                'status' => $response->status(),
                'body' => $response->body(),
                'payload' => $payload,
            ]);
        } catch (\Throwable $e) {
            Log::error('[Firebase] Excecao ao publicar pedido', ['msg' => $e->getMessage()]);
        }

        return null;
    }

    public function atualizarStatus(string $firebaseKey, string $status): bool
    {
        if ($this->baseUrl === '' || empty($this->secret)) {
            return false;
        }

        try {
            $response = Http::patch(
                "{$this->baseUrl}/fila/{$firebaseKey}.json?auth={$this->secret}",
                ['status' => $status]
            );

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('[Firebase] Falha ao atualizar status', [
                'key' => $firebaseKey,
                'msg' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function listarFila(): array
    {
        if ($this->baseUrl === '' || empty($this->secret)) {
            return [];
        }

        try {
            $response = Http::get("{$this->baseUrl}/fila.json?auth={$this->secret}");

            if ($response->successful()) {
                return $response->json() ?? [];
            }

            Log::warning('[Firebase] Falha ao listar fila', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('[Firebase] Excecao ao listar fila', ['msg' => $e->getMessage()]);
        }

        return [];
    }

    public function removerDaFila(string $firebaseKey): void
    {
        if ($this->baseUrl === '' || empty($this->secret)) {
            return;
        }

        try {
            Http::delete("{$this->baseUrl}/fila/{$firebaseKey}.json?auth={$this->secret}");
        } catch (\Throwable $e) {
            Log::warning('[Firebase] Falha ao remover da fila', ['key' => $firebaseKey]);
        }
    }
}
