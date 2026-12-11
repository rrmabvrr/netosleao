<?php

namespace App\Http\Controllers;

use App\Exceptions\AsaasIntegrationException;
use App\Models\Invoice;
use App\Services\AsaasBillingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Invoice::with(['rentalContract.tenant', 'rentalContract.property.owner']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('reference_month')) {
            $query->where('reference_month', $request->reference_month);
        }

        if ($request->filled('payout_status')) {
            $query->where('owner_payout_status', $request->payout_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('rentalContract.tenant', fn ($t) => $t->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('rentalContract.property', fn ($p) => $p->where('title', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
            });
        }

        $invoices = $query->orderBy('due_date', 'desc')->paginate(15)->withQueryString();

        // Totais para barra resumo
        $totalPaid = Invoice::where('status', 'paid')->sum('paid_amount');
        $totalPending = Invoice::where('status', 'pending')->sum('total_amount');
        $totalOverdue = Invoice::where('status', 'overdue')->sum('total_amount');
        $pendingPayouts = Invoice::where('status', 'paid')->where('owner_payout_status', 'pending')->sum('owner_payout_amount');

        return view('invoices.index', compact(
            'invoices',
            'totalPaid',
            'totalPending',
            'totalOverdue',
            'pendingPayouts'
        ));
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['rentalContract.tenant', 'rentalContract.property.owner']);

        return view('invoices.show', compact('invoice'));
    }

    public function receipt(Invoice $invoice): View
    {
        abort_unless($invoice->status === 'paid', 404);

        $invoice->load(['rentalContract.tenant', 'rentalContract.property.owner']);

        return view('invoices.receipt', compact('invoice'));
    }

    public function generateBankSlip(Invoice $invoice, AsaasBillingService $asaas): RedirectResponse
    {
        try {
            $invoice = $asaas->generateBankSlip($invoice);
        } catch (AsaasIntegrationException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        if (! $invoice->bank_slip_url) {
            return back()->with('error', 'A cobrança foi registrada no Asaas, mas o link do boleto ainda não está disponível.');
        }

        return back()->with('success', 'Boleto gerado. O pagamento confirmado pelo Asaas dará baixa automaticamente e liberará o recibo.');
    }

    public function registerPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'paid_amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:pix,bank_slip,transfer,credit_card,cash',
            'payment_date' => 'required|date',
            'late_fee' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $invoice->markAsPaid(
            amount: (float) $validated['paid_amount'],
            method: $validated['payment_method'],
            date: $validated['payment_date'],
            lateFee: (float) ($validated['late_fee'] ?? 0),
            notes: $validated['notes'] ?? null
        );

        return back()->with('success', "Pagamento da fatura {$invoice->invoice_number} registrado com sucesso!");
    }

    public function markPayout(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'payout_date' => 'required|date',
        ]);

        $invoice->markPayoutAsPaid($validated['payout_date']);

        return back()->with('success', 'Repasse ao proprietário no valor de R$ '.number_format($invoice->owner_payout_amount, 2, ',', '.').' marcado como efetuado com sucesso!');
    }
}
