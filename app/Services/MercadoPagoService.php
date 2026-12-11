<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/** Encapsula las llamadas autenticadas a la API de Mercado Pago. */
class MercadoPagoService
{
    private const API_URL = 'https://api.mercadopago.com';

    /** Crea una preferencia de Checkout Pro sandbox. */
    public function createPreference(array $payload): array
    {
        $response = $this->client()->post('/checkout/preferences', $payload);

        if (! $response->successful()) {
            throw new \RuntimeException(
                'Mercado Pago no pudo crear la preferencia: ' . ($response->json('message') ?: $response->body())
            );
        }

        return $response->json();
    }

    /** Obtiene y valida el estado de un pago por su identificador. */
    public function getPayment(string|int $paymentId): array
    {
        $response = $this->client()->get('/v1/payments/' . urlencode((string) $paymentId));

        if (! $response->successful()) {
            throw new \RuntimeException(
                'Mercado Pago no pudo consultar el pago: ' . ($response->json('message') ?: $response->body())
            );
        }

        return $response->json();
    }

    /** Configura el cliente HTTP con autenticación y límites de tiempo. */
    private function client(): PendingRequest
    {
        $accessToken = config('mercadopago.access_token');

        if (! is_string($accessToken) || $accessToken === '') {
            throw new \RuntimeException('MERCADO_PAGO_ACCESS_TOKEN no está configurado.');
        }

        return Http::baseUrl(self::API_URL)
            ->withToken($accessToken)
            ->acceptJson()
            ->timeout(15);
    }
}
