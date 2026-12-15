<?php

namespace App\Http\Controllers;

use App\Models\MercadoPagoPayment;
use App\Models\Service;
use App\Models\ServiceContract;
use App\Services\MercadoPagoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use \Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Gestiona la contratación pagada mediante Mercado Pago Sandbox. */
class MercadoPagoController extends Controller
{
    public function __construct(private readonly MercadoPagoService $payments)
    {
    }

    /** Crea una contratación pendiente y redirige al checkout. */
    public function checkout(Request $request, Service $service): RedirectResponse
    {
        if (! $service->is_active || (float) $service->base_price <= 0) {
            return redirect()
                ->route('services.show', $service)
                ->with('error', 'Este servicio no está disponible para contratación.');
        }

        $activeContract = $request->user()
            ->serviceContracts()
            ->where('status', ServiceContract::ACTIVE)
            ->where('service_id', $service->id)
            ->exists();

        if ($activeContract) {
            return redirect()
                ->route('account.contracts.index')
                ->with('error', 'Ya tienes una contratación activa de este servicio.');
        }

        try {
            $payment = DB::transaction(function () use ($request, $service): MercadoPagoPayment {
                $contract = $request->user()
                    ->serviceContracts()
                    ->where('service_id', $service->id)
                    ->where('status', ServiceContract::PENDING)
                    ->latest('contracted_at')
                    ->first();

                if (! $contract) {
                    $contract = ServiceContract::create([
                        'user_id' => $request->user()->id,
                        'service_id' => $service->id,
                        'contracted_at' => now(),
                        'status' => ServiceContract::PENDING,
                    ]);
                }

                $existingPayment = $contract->mercadoPagoPayment;
                if ($existingPayment && $existingPayment->status === MercadoPagoPayment::PENDING) {
                    return $existingPayment;
                }

                $externalReference = 'OLDINK-' . $contract->id . '-' . Str::upper(Str::random(12));

                return MercadoPagoPayment::create([
                    'user_id' => $request->user()->id,
                    'service_contract_id' => $contract->id,
                    'external_reference' => $externalReference,
                    'amount' => $service->base_price,
                    'currency' => 'ARS',
                    'status' => MercadoPagoPayment::PENDING,
                ]);
            });

            $publicUrl = rtrim((string) config('mercadopago.public_url'), '/');

            if ($publicUrl === '') {
                throw new \RuntimeException('MERCADO_PAGO_PUBLIC_URL no está configurado.');
            }

            $payload = [
                'external_reference' => $payment->external_reference,
                'items' => [[
                    'title' => $service->name,
                    'description' => 'Contratación de servicio - Old Ink School',
                    'quantity' => 1,
                    'unit_price' => (float) $payment->amount,
                    'currency_id' => 'ARS',
                ]],
                'payer' => [
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                ],
                'back_urls' => [
                    'success' => $publicUrl . route('mp.success', ['payment' => $payment->id], false),
                    'pending' => $publicUrl . route('mp.pending', ['payment' => $payment->id], false),
                    'failure' => $publicUrl . route('mp.failure', ['payment' => $payment->id], false),
                ],
                'notification_url' => $publicUrl . '/mp/webhook',
                'auto_return' => 'approved',
            ];

            $preference = $this->payments->createPreference($payload);
            $payment->update([
                'preference_id' => $preference['id'] ?? null,
            ]);

            $checkoutUrl = $preference['sandbox_init_point']
                ?? $preference['init_point']
                ?? null;

            if (! $checkoutUrl) {
                throw new \RuntimeException('Mercado Pago no devolvió una URL de checkout.');
            }

            return redirect()->away($checkoutUrl);
        } catch (\Throwable $exception) {
            Log::error('Mercado Pago: no se pudo iniciar el checkout', [
                'message' => $exception->getMessage(),
                'service_id' => $service->id,
                'user_id' => $request->user()->id,
            ]);

            return redirect()
                ->route('services.show', $service)
                ->with('error', 'No se pudo iniciar el pago. Intentá nuevamente.');
        }
    }

    /** Reconciliación tras el retorno aprobado. */
    public function success(Request $request, MercadoPagoPayment $payment): RedirectResponse
    {
        $paymentId = $this->extractPaymentId($request);
        $this->reconcilePayment($payment, $paymentId);

        return redirect()->away(rtrim((string) config('app.url'), '/') . '/cuenta/contratos');
    }

    /** Reconciliación tras el retorno pendiente. */
    public function pending(Request $request, MercadoPagoPayment $payment): RedirectResponse
    {
        $paymentId = $this->extractPaymentId($request);
        if ($paymentId) {
            $this->reconcilePayment($payment, $paymentId);
        }

        return redirect()->away(rtrim((string) config('app.url'), '/') . '/cuenta/contratos');
    }

    /** Reconciliación tras el retorno rechazado. */
    public function failure(Request $request, MercadoPagoPayment $payment): RedirectResponse
    {
        $paymentId = $this->extractPaymentId($request);
        if ($paymentId) {
            $this->reconcilePayment($payment, $paymentId);
        }

        return redirect()->away(rtrim((string) config('app.url'), '/') . '/cuenta/contratos');
    }

    /** Recibe y verifica notificaciones enviadas por Mercado Pago. */
    public function webhook(Request $request)
    {
        if (! $this->signatureIsValid($request)) {
            Log::warning('Mercado Pago: webhook con firma inválida.', [
                'ip' => $request->ip(),
                'has_secret' => (bool) config('mercadopago.notification-secret-key'),
                'has_signature' => (bool) $request->header('x-signature'),
                'has_request_id' => (bool) $request->header('x-request-id'),
                'payment_id' => $this->extractPaymentId($request),
            ]);

            return response()->json(['message' => 'Firma inválida'], 401);
        }

        $paymentId = $this->extractPaymentId($request);

        if (! $paymentId) {
            return response()->json(['message' => 'Sin identificador de pago'], 400);
        }

        try {
            $remotePayment = $this->payments->getPayment((string) $paymentId);
            $externalReference = $remotePayment['external_reference'] ?? null;

            $payment = MercadoPagoPayment::where('external_reference', $externalReference)->first();

            if (! $payment) {
                Log::warning('Mercado Pago: pago sin registro local.', [
                    'payment_id' => $paymentId,
                    'external_reference' => $externalReference,
                ]);

                return response()->json(['message' => 'Pago no encontrado'], 404);
            }

            $this->applyRemotePayment($payment, $remotePayment);

            return response()->json(['message' => 'Notificación procesada']);
        } catch (\Throwable $exception) {
            Log::error('Mercado Pago: error procesando webhook', [
                'message' => $exception->getMessage(),
                'payment_id' => $paymentId,
            ]);

            return response()->json(['message' => 'No se pudo procesar', 422]);
        }
    }

    /** Consulta el pago remoto y aplica el estado en forma idempotente. */
    private function reconcilePayment(MercadoPagoPayment $payment, string|int|null $paymentId = null): void
    {
        $paymentId ??= $payment->mercado_pago_payment_id;

        if (! $paymentId) {
            $paymentId = $this->findPaymentIdByExternalReference($payment);
        }

        if (! $paymentId) {
            return;
        }

        try {
            $remotePayment = $this->payments->getPayment((string) $paymentId);
            $this->applyRemotePayment($payment, $remotePayment);
        } catch (\Throwable $exception) {
            Log::warning('Mercado Pago: no se pudo reconciliar el pago', [
                'payment_id' => $payment->id,
                'message' => $exception->getMessage(),
            ]);
        }
    }

    /** Intenta localizar el pago a partir de su referencia cuando el checkout no la devuelve. */
    private function findPaymentIdByExternalReference(MercadoPagoPayment $payment): ?string
    {
        $accessToken = config('mercadopago.access_token');

        if (! $accessToken) {
            return null;
        }

        $response = Http::baseUrl('https://api.mercadopago.com')
            ->withToken((string) $accessToken)
            ->acceptJson()
            ->timeout(15)
            ->get('/v1/payments/search', [
                'external_reference' => $payment->external_reference,
                'sort' => 'date_created',
                'criteria' => 'desc',
            ]);

        if (! $response->successful()) {
            return null;
        }

        $results = $response->json('results');

        if (! is_array($results) || ! isset($results[0]['id'])) {
            return null;
        }

        return (string) $results[0]['id'];
    }

    /** Aplica el estado aprobado, pendiente o fallido del pago remoto. */
    private function applyRemotePayment(MercadoPagoPayment $payment, array $remotePayment): void
    {
        $externalReference = $remotePayment['external_reference'] ?? null;
        if ($externalReference !== $payment->external_reference) {
            throw new \RuntimeException('La referencia externa del pago no coincide.');
        }

        $remoteAmount = (float) ($remotePayment['transaction_amount'] ?? 0);
        if (abs($remoteAmount - (float) $payment->amount) > 0.01) {
            throw new \RuntimeException('El importe del pago no coincide con la contratación.');
        }

        $status = (string) ($remotePayment['status'] ?? 'pending');
        $paymentId = (string) ($remotePayment['id'] ?? $payment->mercado_pago_payment_id ?? '');

        if ($status === 'approved') {
            $payment->update([
                'mercado_pago_payment_id' => $paymentId ?: null,
                'status' => MercadoPagoPayment::APPROVED,
                'paid_at' => now(),
            ]);
            $payment->serviceContract()->update([
                'status' => ServiceContract::ACTIVE,
                'contracted_at' => now(),
            ]);
        } elseif (in_array($status, ['rejected', 'cancelled', 'refunded', 'charged_back'], true)) {
            $payment->update([
                'mercado_pago_payment_id' => $paymentId ?: null,
                'status' => MercadoPagoPayment::FAILED,
            ]);
            $payment->serviceContract()->update(['status' => ServiceContract::FAILED]);
        } else {
            $payment->update([
                'mercado_pago_payment_id' => $paymentId ?: null,
                'status' => MercadoPagoPayment::PENDING,
            ]);
        }
    }

    /** Comprueba que el pago pertenece al usuario autenticado que recibe el redirect. */
    private function authorizeOwnership(Request $request, MercadoPagoPayment $payment): void
    {
        abort_unless($payment->user_id === $request->user()->id, 403);
    }

    /** Valida la firma HMAC enviada por Mercado Pago. */
    private function signatureIsValid(Request $request): bool
    {
        $secret = config('mercadopago.notification-secret-key');
        $signature = $request->header('x-signature');
        $requestId = $request->header('x-request-id');

        if (! is_string($secret) || $secret === '' || ! $signature || ! $requestId) {
            return false;
        }

        $parts = [];
        foreach (explode(',', $signature) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);
            $parts[$key] = $value;
        }

        $timestamp = $parts['ts'] ?? null;
        $receivedHash = $parts['v1'] ?? null;

        if (! $timestamp || ! $receivedHash) {
            return false;
        }

        $dataId = $this->extractPaymentId($request);

        if (! $dataId) {
            return false;
        }

        $manifest = "id:$dataId;request-id:$requestId;ts:$timestamp;";
        $computedHash = hash_hmac('sha256', $manifest, $secret);

        return hash_equals($computedHash, $receivedHash);
    }

    /** Inicia el pago de una contratación pendiente que pertenece al usuario. */
    public function payContract(Request $request, ServiceContract $serviceContract): RedirectResponse
    {
        if ($serviceContract->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($serviceContract->status !== ServiceContract::PENDING) {
            return redirect()
                ->route('account.contracts.index')
                ->with('error', 'Solo se pueden pagar contrataciones pendientes.');
        }

        $service = $serviceContract->service;

        if (! $service || ! $service->is_active || (float) $service->base_price <= 0) {
            return redirect()
                ->route('account.contracts.index')
                ->with('error', 'El servicio ya no está disponible para contratar.');
        }

        return $this->checkoutFromContract($request, $service, $serviceContract);
    }

    /** Inicia el checkout reutilizando una contratación pendiente concreta. */
    private function checkoutFromContract(Request $request, Service $service, ServiceContract $contract): RedirectResponse
    {
        try {
            $payment = DB::transaction(function () use ($request, $service, $contract): MercadoPagoPayment {
                $existingPayment = $contract->mercadoPagoPayment;

                if ($existingPayment && $existingPayment->status === MercadoPagoPayment::PENDING) {
                    return $existingPayment;
                }

                $externalReference = 'OLDINK-' . $contract->id . '-' . Str::upper(Str::random(12));

                return MercadoPagoPayment::create([
                    'user_id' => $request->user()->id,
                    'service_contract_id' => $contract->id,
                    'external_reference' => $externalReference,
                    'amount' => $service->base_price,
                    'currency' => 'ARS',
                    'status' => MercadoPagoPayment::PENDING,
                ]);
            });

            $publicUrl = rtrim((string) config('mercadopago.public_url'), '/');

            if ($publicUrl === '') {
                throw new \RuntimeException('MERCADO_PAGO_PUBLIC_URL no está configurado.');
            }

            $payload = [
                'external_reference' => $payment->external_reference,
                'items' => [[
                    'title' => $service->name,
                    'description' => 'Contratación de servicio - Old Ink School',
                    'quantity' => 1,
                    'unit_price' => (float) $payment->amount,
                    'currency_id' => 'ARS',
                ]],
                'payer' => [
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                ],
                'back_urls' => [
                    'success' => $publicUrl . route('mp.success', ['payment' => $payment->id], false),
                    'pending' => $publicUrl . route('mp.pending', ['payment' => $payment->id], false),
                    'failure' => $publicUrl . route('mp.failure', ['payment' => $payment->id], false),
                ],
                'notification_url' => $publicUrl . '/mp/webhook',
                'auto_return' => 'approved',
            ];

            $preference = $this->payments->createPreference($payload);
            $payment->update(['preference_id' => $preference['id'] ?? null]);

            $checkoutUrl = $preference['sandbox_init_point']
                ?? $preference['init_point']
                ?? null;

            if (! $checkoutUrl) {
                throw new \RuntimeException('Mercado Pago no devolvió una URL de checkout.');
            }

            return redirect()->away($checkoutUrl);
        } catch (\Throwable $exception) {
            Log::error('Mercado Pago: no se pudo iniciar el checkout desde la cuenta', [
                'message' => $exception->getMessage(),
                'contract_id' => $contract->id,
                'user_id' => $request->user()->id,
            ]);

            return redirect()
                ->route('account.contracts.index')
                ->with('error', 'No se pudo iniciar el pago. Intentá nuevamente.');
        }
    }

    /** Extrae el ID de pago desde los formatos de query y body aceptados por Mercado Pago. */
    private function extractPaymentId(Request $request): ?string
    {
        parse_str((string) $request->getQueryString(), $queryParameters);

        $candidates = [
            $queryParameters['data.id'] ?? null,
            $queryParameters['data_id'] ?? null,
            $queryParameters['payment_id'] ?? null,
            $queryParameters['id'] ?? null,
            $request->input('data.id'),
            $request->input('data_id'),
            $request->input('payment_id'),
            $request->input('id'),
        ];

        $bodyData = $request->json('data');
        if (is_array($bodyData) && isset($bodyData['id'])) {
            array_unshift($candidates, $bodyData['id']);
        }

        foreach ($candidates as $candidate) {
            if (is_scalar($candidate) && (string) $candidate !== '') {
                return (string) $candidate;
            }
        }

        return null;
    }
}
