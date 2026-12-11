<?php

namespace App\Services;

use App\Exceptions\AsaasIntegrationException;
use App\Models\Invoice;
use App\Models\Tenant;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class AsaasBillingService
{
    public function generateBankSlip(Invoice $invoice): Invoice
    {
        return DB::transaction(function () use ($invoice): Invoice {
            $invoice = Invoice::query()->lockForUpdate()->findOrFail($invoice->id);

            if (! in_array($invoice->status, ['pending', 'overdue'], true)) {
                throw new AsaasIntegrationException('Só é possível gerar boleto para faturas pendentes ou em atraso.');
            }

            if ($invoice->asaas_payment_id) {
                return $invoice;
            }

            $invoice->loadMissing('rentalContract');
            $amount = round((float) $invoice->total_amount + (float) $invoice->late_fee - (float) $invoice->discount, 2);
            if ($amount <= 0) {
                throw new AsaasIntegrationException('O valor do boleto deve ser maior que zero.');
            }

            $payment = $this->findExistingPayment((string) $invoice->id);
            if ($payment === null) {
                $tenant = Tenant::query()
                    ->lockForUpdate()
                    ->findOrFail($invoice->rentalContract->tenant_id);

                $customerId = $tenant->asaas_customer_id;
                if (! $customerId) {
                    $customer = $this->post('/customers', [
                        'name' => $tenant->name,
                        'cpfCnpj' => preg_replace('/\D+/', '', $tenant->document),
                        'email' => $tenant->email,
                        'mobilePhone' => preg_replace('/\D+/', '', $tenant->phone),
                        'externalReference' => 'tenant-'.$tenant->id,
                    ]);
                    $customerId = $customer['id'] ?? null;

                    if (! is_string($customerId) || $customerId === '') {
                        throw new AsaasIntegrationException('O Asaas não retornou o identificador do cliente.');
                    }

                    $tenant->forceFill(['asaas_customer_id' => $customerId])->save();
                }

                $payment = $this->post('/payments', [
                    'customer' => $customerId,
                    'billingType' => 'BOLETO',
                    'value' => $amount,
                    'dueDate' => $invoice->due_date->format('Y-m-d'),
                    'description' => 'Fatura '.$invoice->invoice_number.' - '.$invoice->formatted_reference_month,
                    'externalReference' => (string) $invoice->id,
                ]);
            }

            $paymentId = $payment['id'] ?? null;
            if (! is_string($paymentId) || $paymentId === '') {
                throw new AsaasIntegrationException('O Asaas não retornou o identificador da cobrança.');
            }

            if (($payment['externalReference'] ?? null) !== (string) $invoice->id) {
                throw new AsaasIntegrationException('A cobrança retornada pelo Asaas não corresponde a esta fatura.');
            }

            if (($payment['billingType'] ?? null) !== 'BOLETO') {
                throw new AsaasIntegrationException('O Asaas retornou uma cobrança que não é um boleto.');
            }

            $bankSlipUrl = $payment['bankSlipUrl'] ?? null;
            $paymentAmount = isset($payment['value']) ? (float) $payment['value'] : $amount;
            if ((int) round($paymentAmount * 100) !== (int) round($amount * 100)) {
                throw new AsaasIntegrationException('O valor da cobrança retornada pelo Asaas difere do valor da fatura.');
            }

            $invoice->forceFill([
                'asaas_payment_id' => $paymentId,
                'bank_slip_url' => is_string($bankSlipUrl) && str_starts_with($bankSlipUrl, 'https://')
                    ? $bankSlipUrl
                    : null,
                'asaas_billed_amount' => $paymentAmount,
            ])->save();

            if (($payment['status'] ?? null) === 'RECEIVED') {
                $invoice->markAsPaid(
                    amount: $paymentAmount + (float) ($payment['interestValue'] ?? 0),
                    method: 'bank_slip',
                    date: $payment['clientPaymentDate'] ?? $payment['paymentDate'] ?? now()->toDateString(),
                    lateFee: (float) ($payment['interestValue'] ?? 0)
                );
            }

            return $invoice->refresh();
        }, 3);
    }

    private function findExistingPayment(string $invoiceReference): ?array
    {
        $response = $this->get('/payments', [
            'externalReference' => $invoiceReference,
            'limit' => 100,
        ]);
        $payments = $response['data'] ?? [];
        if (! is_array($payments)) {
            throw new AsaasIntegrationException('O Asaas retornou uma lista de cobranças inválida.');
        }

        foreach ($payments as $payment) {
            if (
                is_array($payment)
                && ($payment['billingType'] ?? null) === 'BOLETO'
                && in_array($payment['status'] ?? null, ['PENDING', 'OVERDUE', 'CONFIRMED', 'RECEIVED'], true)
            ) {
                return $payment;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function post(string $path, array $data): array
    {
        return $this->send(fn (PendingRequest $request): Response => $request->post($path, $data));
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function get(string $path, array $query): array
    {
        return $this->send(fn (PendingRequest $request): Response => $request->get($path, $query));
    }

    /**
     * @param  callable(PendingRequest): Response  $callback
     * @return array<string, mixed>
     */
    private function send(callable $callback): array
    {
        try {
            $response = $callback($this->client());
        } catch (ConnectionException $exception) {
            throw new AsaasIntegrationException(
                'Não foi possível conectar ao Asaas. Tente novamente em instantes.',
                previous: $exception
            );
        }

        if (! $response->successful()) {
            $descriptions = collect($response->json('errors', []))
                ->pluck('description')
                ->filter(fn (mixed $description): bool => is_string($description) && $description !== '')
                ->implode(' ');

            throw new AsaasIntegrationException(
                $descriptions !== ''
                    ? 'O Asaas recusou a solicitação: '.$descriptions
                    : 'O Asaas recusou a solicitação. Confira a configuração e tente novamente.'
            );
        }

        $data = $response->json();
        if (! is_array($data)) {
            throw new AsaasIntegrationException('O Asaas retornou uma resposta inválida.');
        }

        return $data;
    }

    private function client(): PendingRequest
    {
        $apiKey = config('services.asaas.api_key');
        if (! is_string($apiKey) || $apiKey === '') {
            throw new AsaasIntegrationException('Configure ASAAS_API_KEY antes de gerar boletos.');
        }

        $baseUrl = config('services.asaas.base_url');
        if (! is_string($baseUrl) || $baseUrl === '') {
            throw new AsaasIntegrationException('Configure ASAAS_BASE_URL antes de gerar boletos.');
        }

        return Http::baseUrl(rtrim($baseUrl, '/'))
            ->withHeaders([
                'access_token' => $apiKey,
                'User-Agent' => 'SIGA/1.0',
            ])
            ->acceptJson()
            ->asJson()
            ->connectTimeout(3)
            ->timeout(15);
    }
}
