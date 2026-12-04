<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventoSara;
use App\Models\PedidoSara;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaraDeviceController extends Controller
{
    private const PROXIMOS_EVENTOS = [
        'AGUARDANDO_SENSOR' => 'OBJETO_DETECTADO',
        'OBJETO_DETECTADO' => 'COR_IDENTIFICADA',
        'COR_IDENTIFICADA' => 'EM_DIRECIONAMENTO',
        'EM_DIRECIONAMENTO' => 'CAIU_NA_CAIXA',
    ];

    public function proximo(Request $request): JsonResponse
    {
        if ($response = $this->autorizarDispositivo($request)) {
            return $response;
        }

        $pedido = PedidoSara::query()
            ->whereIn('status_pedido', ['OBJETO_DETECTADO', 'COR_IDENTIFICADA', 'EM_DIRECIONAMENTO'])
            ->orderBy('id_pedido_sara')
            ->first();

        if ($pedido === null) {
            $pedido = PedidoSara::query()
                ->where('status_pedido', 'AGUARDANDO_SENSOR')
                ->orderBy('id_pedido_sara')
                ->first();
        }

        if ($pedido === null) {
            return response()->json(['pedido' => null]);
        }

        return response()->json([
            'pedido' => [
                'codigo_pedido' => $pedido->codigo_pedido,
                'id_pedido_sara' => $pedido->id_pedido_sara,
                'id_produto' => $pedido->id_produto,
                'produto' => $pedido->nome_produto,
                'cor' => $pedido->cor_produto,
                'status' => $pedido->status_pedido,
            ],
        ]);
    }

    public function registrarEvento(Request $request, string $codigoPedido): JsonResponse
    {
        if ($response = $this->autorizarDispositivo($request)) {
            return $response;
        }

        $validated = $request->validate([
            'evento' => ['required', 'in:OBJETO_DETECTADO,COR_IDENTIFICADA,EM_DIRECIONAMENTO,CAIU_NA_CAIXA'],
            'cor' => ['nullable', 'in:AZUL,VERMELHO,VERDE'],
            'id_evento_externo' => ['nullable', 'string', 'max:100'],
        ]);

        if (in_array($validated['evento'], ['COR_IDENTIFICADA', 'CAIU_NA_CAIXA'], true)
            && empty($validated['cor'])) {
            return response()->json([
                'message' => 'Informe a cor identificada pelo sensor.',
            ], 422);
        }

        return DB::transaction(function () use ($validated, $codigoPedido): JsonResponse {
            $pedido = PedidoSara::query()
                ->where('codigo_pedido', $codigoPedido)
                ->lockForUpdate()
                ->firstOrFail();

            $eventName = $validated['evento'];
            $externalId = $validated['id_evento_externo'] ?? null;
            $detectedColor = $validated['cor'] ?? null;

            if ($externalId !== null) {
                $eventoExistente = EventoSara::where('id_evento_externo', $externalId)->first();

                if ($eventoExistente !== null) {
                    $samePedido = (int) $eventoExistente->id_pedido_sara === (int) $pedido->id_pedido_sara;
                    $sameEvent = $eventoExistente->evento === $eventName
                        && $eventoExistente->cor_detectada === $detectedColor;
                    $sameColorMismatch = $eventoExistente->evento === 'COR_DIVERGENTE'
                        && in_array($eventName, ['COR_IDENTIFICADA', 'CAIU_NA_CAIXA'], true)
                        && $eventoExistente->cor_detectada === $detectedColor;

                    if (! $samePedido || (! $sameEvent && ! $sameColorMismatch)) {
                        return response()->json([
                            'message' => 'Esse id_evento_externo já foi usado em outro evento.',
                        ], 409);
                    }

                    return response()->json([
                        'duplicado' => true,
                        'status_pedido' => $pedido->status_pedido,
                    ]);
                }
            }
            $eventoDoPedido = EventoSara::where('id_pedido_sara', $pedido->id_pedido_sara)
                ->where('evento', $eventName)
                ->first();

            if ($eventoDoPedido !== null) {
                return response()->json([
                    'duplicado' => true,
                    'status_pedido' => $pedido->status_pedido,
                ]);
            }

            $expectedEvent = self::PROXIMOS_EVENTOS[$pedido->status_pedido] ?? null;

            if ($eventName !== $expectedEvent) {
                return response()->json([
                    'message' => 'Evento fora da sequência esperada.',
                    'status_atual' => $pedido->status_pedido,
                    'evento_esperado' => $expectedEvent,
                ], 409);
            }

            if ($detectedColor !== null && $detectedColor !== $pedido->cor_produto) {
                $pedido->update(['status_pedido' => 'COR_DIVERGENTE']);

                EventoSara::create([
                    'id_pedido_sara' => $pedido->id_pedido_sara,
                    'evento' => 'COR_DIVERGENTE',
                    'cor_detectada' => $detectedColor,
                    'id_evento_externo' => $externalId,
                    'mensagem' => 'O sensor identificou ' . strtolower($detectedColor)
                        . ', mas o pedido aguardava ' . strtolower($pedido->cor_produto) . '.',
                    'recebido_em' => now(),
                ]);

                return response()->json([
                    'duplicado' => false,
                    'mensagem' => 'A cor detectada não corresponde ao pedido.',
                    'status_pedido' => 'COR_DIVERGENTE',
                ]);
            }

            $now = now();
            $status = $eventName;
            $updates = ['status_pedido' => $status];

            if ($eventName === 'OBJETO_DETECTADO') {
                $updates['objeto_detectado_em'] = $now;
            } elseif ($eventName === 'COR_IDENTIFICADA') {
                $updates['cor_identificada_em'] = $now;
            } elseif ($eventName === 'EM_DIRECIONAMENTO') {
                $updates['direcionamento_em'] = $now;
            } elseif ($eventName === 'CAIU_NA_CAIXA') {
                $updates['queda_confirmada_em'] = $now;
                $updates['notificacao_em'] = $now;
            }

            $pedido->update($updates);

            $mensagens = [
                'OBJETO_DETECTADO' => 'O sensor detectou um objeto para este pedido.',
                'COR_IDENTIFICADA' => 'O sensor identificou a cor ' . strtolower($pedido->cor_produto) . '.',
                'EM_DIRECIONAMENTO' => 'O mecanismo está direcionando o objeto para a caixa.',
                'CAIU_NA_CAIXA' => 'O objeto caiu na caixa ' . strtolower($pedido->cor_produto) . '.',
            ];

            EventoSara::create([
                'id_pedido_sara' => $pedido->id_pedido_sara,
                'evento' => $eventName,
                'cor_detectada' => $detectedColor,
                'id_evento_externo' => $externalId,
                'mensagem' => $mensagens[$eventName],
                'recebido_em' => $now,
            ]);

            return response()->json([
                'duplicado' => false,
                'status_pedido' => $pedido->status_pedido,
                'mensagem' => $mensagens[$eventName],
            ]);
        });
    }

    private function autorizarDispositivo(Request $request): ?JsonResponse
    {
        $expectedToken = config('services.sara.device_token');

        if (! is_string($expectedToken) || $expectedToken === '') {
            return response()->json([
                'message' => 'A integração S.A.R.A. ainda não foi configurada no servidor.',
            ], 503);
        }

        $providedToken = $request->bearerToken();

        if (! is_string($providedToken) || ! hash_equals($expectedToken, $providedToken)) {
            return response()->json(['message' => 'Não autorizado.'], 401);
        }

        return null;
    }
}