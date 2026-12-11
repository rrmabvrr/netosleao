<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AsaasWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $webhookToken = config('services.asaas.webhook_token');
        if (
            ! is_string($webhookToken)
            || strlen($webhookToken) < 32
            || strlen($webhookToken) > 255
            || preg_match('/\s/', $webhookToken)
        ) {
            return response()->json(['message' => 'Webhook Asaas não configurado.'], 503);
        }

        $providedToken = $request->header('asaas-access-token', '');
        if (! is_string($providedToken) || ! hash_equals($webhookToken, $providedToken)) {
            return response()->json(['message' => 'Não autorizado.'], 401);
        }

        $event = $request->input('event');
        if ($event !== 'PAYMENT_RECEIVED') {
            Log::info('Evento Asaas recebido sem ação de baixa.', [
                'event_id' => $request->input('id'),
                'event' => $event,
            ]);

            return response()->json(['received' => true]);
        }

        $validated = $request->validate([
            'id' => 'required|string|max:255',
            'payment.id' => 'required|string|max:50',
            'payment.status' => 'required|in:RECEIVED',
            'payment.billingType' => 'required|in:BOLETO',
            'payment.externalReference' => 'required|string|max:50',
            'payment.value' => 'required|numeric|min:0.01',
            'payment.interestValue' => 'nullable|numeric|min:0',
            'payment.paymentDate' => 'required_without:payment.clientPaymentDate|date',
            'payment.clientPaymentDate' => 'nullable|date',
        ]);

        $payment = $validated['payment'];
        $invoice = Invoice::query()
            ->where('asaas_payment_id', $payment['id'])
            ->first();

        if (! $invoice || (string) $invoice->id !== $payment['externalReference']) {
            Log::warning('Webhook Asaas recebido para cobrança sem correspondência local.', [
                'event_id' => $validated['id'],
                'payment_id' => $payment['id'],
                'external_reference' => $payment['externalReference'],
            ]);

            return response()->json(['message' => 'Cobrança não encontrada.'], 404);
        }

        DB::transaction(function () use ($invoice, $payment, $validated): void {
            $lockedInvoice = Invoice::query()->lockForUpdate()->findOrFail($invoice->id);
            $receivedCents = (int) round(((float) $payment['value']) * 100);
            $billedCents = (int) round(((float) $lockedInvoice->asaas_billed_amount) * 100);

            if ($receivedCents !== $billedCents) {
                Log::warning('Valor recebido pelo Asaas diverge do valor do boleto local.', [
                    'event_id' => $validated['id'],
                    'invoice_id' => $lockedInvoice->id,
                ]);

                return;
            }

            if ($lockedInvoice->status === 'paid') {
                return;
            }

            if (! in_array($lockedInvoice->status, ['pending', 'overdue'], true)) {
                Log::warning('Pagamento Asaas recebido para fatura que não pode ser baixada.', [
                    'event_id' => $validated['id'],
                    'invoice_id' => $lockedInvoice->id,
                    'invoice_status' => $lockedInvoice->status,
                ]);

                return;
            }

            $interest = (float) ($payment['interestValue'] ?? 0);
            $lockedInvoice->markAsPaid(
                amount: ((float) $payment['value']) + $interest,
                method: 'bank_slip',
                date: $payment['clientPaymentDate'] ?? $payment['paymentDate'] ?? null,
                lateFee: $interest,
                notes: 'Pagamento confirmado automaticamente pelo Asaas.'
            );
        });

        return response()->json(['received' => true]);
    }
}
