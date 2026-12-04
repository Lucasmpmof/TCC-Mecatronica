<?php

namespace App\Console\Commands;

use App\Models\EventoSara;
use App\Models\PedidoSara;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

class SincronizarDispensa extends Command
{
    protected $signature = 'sara:sincronizar-dispensa {--uma-vez : Executa apenas uma sincronização}';
    protected $description = 'Sincroniza os pedidos do MySQL com a fila Firebase da dispensa';

    public function handle(): int
    {
        $url = rtrim((string) config('services.sara.firebase_url'), '/');
        $token = (string) config('services.sara.firebase_token');
        if (! str_starts_with($url, 'https://') || $token === '') {
            $this->error('Configure SARA_FIREBASE_URL (HTTPS) e SARA_FIREBASE_TOKEN no .env.');
            return self::FAILURE;
        }

        // Somente uma ponte deve operar: o lock precisa usar cache compartilhado entre processos.
        $lock = Cache::lock('sara-ponte-dispensa', 900);
        $falhou = false;
        do {
            if ($lock->get()) {
                try {
                    $this->sincronizar($url, $token);
                } catch (Throwable $e) {
                    $falhou = true;
                    $this->error('Falha na sincronização; pedidos preservados para nova tentativa.');
                    // Não registrar a URL: ela pode conter a credencial do Firebase.
                } finally {
                    $lock->release();
                }
            } elseif ($this->option('uma-vez')) {
                $this->error('Outra ponte está sincronizando.');
                $falhou = true;
            }
            if (! $this->option('uma-vez')) sleep(3);
        } while (! $this->option('uma-vez'));
        return $falhou ? self::FAILURE : self::SUCCESS;
    }

    private function sincronizar(string $url, string $token): void
    {
        $pedidos = PedidoSara::whereIn('status_pedido', ['AGUARDANDO_DISPENSA', 'ENVIADO_DISPENSA', 'EXECUTANDO_DISPENSA'])
            ->orderBy('id_pedido_sara')->limit(30)->get();
        foreach ($pedidos as $pedido) {
            $path = $url.'/fila/'.$pedido->codigo_pedido.'.json';
            $query = ['auth' => $token];
            $response = Http::timeout(8)->get($path, $query)->throw();
            $remoto = $response->json();
            if ($remoto === null && $pedido->status_pedido === 'AGUARDANDO_DISPENSA') {
                $servo = match ($pedido->cor_produto) {
                    'VERMELHO' => 1, 'VERDE' => 2, 'AZUL' => 3,
                    default => null,
                };
                if ($servo === null) {
                    $this->atualizar($pedido, 'ERRO_DISPENSA', 'Cor sem compartimento configurado.');
                    continue;
                }
                // Escreve somente se ainda não existir, usando o ETag para impedir repetição.
                $etags = Http::timeout(8)->withHeaders(['X-Firebase-ETag' => 'true'])->get($path, $query)->throw();
                if ($etags->json() === null) {
                    $etag = $etags->header('ETag');
                    if (! $etag) throw new \RuntimeException('Firebase não retornou ETag.');
                    $put = Http::timeout(8)->withHeaders(['if-match' => $etag])->put($path.'?'.http_build_query($query), [
                        'pedido_id' => $pedido->id_pedido_sara, 'servo' => $servo, 'quantidade' => 1,
                        'status' => 'aguardando', 'timestamp' => $pedido->created_at->getTimestampMs(),
                    ]);
                    if ($put->status() !== 412) $put->throw();
                }
                $this->atualizar($pedido, 'ENVIADO_DISPENSA', 'Pedido encaminhado ao compartimento.');
                continue;
            }
            if ($remoto === null) {
                $this->atualizar($pedido, 'ERRO_DISPENSA', 'Pedido ausente da fila remota; conferir manualmente.');
                continue;
            }
            if (! is_array($remoto)) continue;
            $status = $remoto['status'] ?? '';
            if ($status === 'executando') $this->atualizar($pedido, 'EXECUTANDO_DISPENSA', 'Servo do compartimento em acionamento.');
            if ($status === 'concluido') $this->atualizar($pedido, 'COMANDO_CONCLUIDO', 'Comando do servo concluído; retirada não confirmada por sensor.');
            if ($status === 'erro') $this->atualizar($pedido, 'ERRO_DISPENSA', 'Falha na dispensa; conferir o compartimento manualmente.');
        }
    }

    private function atualizar(PedidoSara $pedido, string $status, string $mensagem): void
    {
        DB::transaction(function () use ($pedido, $status, $mensagem): void {
            $pedido = PedidoSara::whereKey($pedido->getKey())->lockForUpdate()->firstOrFail();
            if ($pedido->status_pedido === $status || in_array($pedido->status_pedido, ['COMANDO_CONCLUIDO', 'ERRO_DISPENSA'], true)) return;
            $pedido->update(['status_pedido' => $status]);
            EventoSara::create(['id_pedido_sara' => $pedido->id_pedido_sara, 'evento' => $status,
                'mensagem' => $mensagem, 'recebido_em' => now()]);
        });
    }
}
