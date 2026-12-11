@extends('layouts.app')

@section('title', 'Fatura ' . $invoice->invoice_number)
@section('page_title', 'Fatura ' . $invoice->invoice_number)
@section('page_subtitle', 'Demonstrativo de cobrança de aluguel e encargos')

@section('content')
<div class="max-w-4xl mx-auto space-y-8" x-data="{
    paymentModalOpen: false,
    payoutModalOpen: false
}">

    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-lg font-mono text-sm font-bold bg-slate-100 text-slate-800">
                {{ $invoice->invoice_number }}
            </span>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full 
                {{ $invoice->status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : ($invoice->status === 'overdue' ? 'bg-rose-50 text-rose-700 border border-rose-200/60' : 'bg-amber-50 text-amber-700 border border-amber-200/60') }}">
                {{ $invoice->status_label }}
            </span>
            <span class="text-xs text-slate-500 font-medium">Ref: {{ $invoice->formatted_reference_month }}</span>
        </div>

        <div class="flex items-center gap-2">
            @if($invoice->status !== 'paid')
                <button @click="paymentModalOpen = true" 
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                    Dar Baixa no Pagamento
                </button>
            @else
                <a href="{{ route('invoices.receipt', $invoice) }}" target="_blank" 
                   class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow-xs transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Imprimir Recibo Oficial
                </a>

                @if($invoice->owner_payout_status !== 'paid')
                    <button @click="payoutModalOpen = true" 
                            class="px-3.5 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                        Efetuar Repasse
                    </button>
                @endif
            @endif

            <a href="{{ route('contracts.show', $invoice->rentalContract) }}" 
               class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                Ver Contrato
            </a>
        </div>
    </div>

    @if($invoice->status !== 'paid')
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Pagamento por boleto</h3>
                <p class="text-xs text-slate-500 mt-1">A baixa e a liberação do recibo acontecem após a confirmação do Asaas.</p>
            </div>
            @if($invoice->bank_slip_url)
                <a href="{{ $invoice->bank_slip_url }}" target="_blank" rel="noopener noreferrer"
                   class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl transition-colors">
                    Abrir / imprimir boleto
                </a>
            @elseif(!$invoice->asaas_payment_id)
                <form method="POST" action="{{ route('invoices.bank-slip', $invoice) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl transition-colors">
                        Gerar boleto
                    </button>
                </form>
            @else
                <span class="text-xs text-amber-700">Cobrança registrada; link do boleto indisponível.</span>
            @endif
        </div>
    @endif

    <!-- Details Breakdown Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Demonstrativo de Valores -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                Detalhamento dos Encargos
            </h3>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-slate-600">Aluguel do Mês:</span>
                    <span class="font-bold text-slate-900">R$ {{ number_format($invoice->rent_amount, 2, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Taxa Condominial:</span>
                    <span class="font-medium text-slate-700">R$ {{ number_format($invoice->condo_amount, 2, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500">Parcela de IPTU:</span>
                    <span class="font-medium text-slate-700">R$ {{ number_format($invoice->iptu_amount, 2, ',', '.') }}</span>
                </div>
                @if($invoice->other_fees > 0)
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500">Outros Encargos / Consumos:</span>
                        <span class="font-medium text-slate-700">R$ {{ number_format($invoice->other_fees, 2, ',', '.') }}</span>
                    </div>
                @endif
                @if($invoice->late_fee > 0)
                    <div class="flex justify-between items-center text-xs text-rose-600">
                        <span>Multa / Juros por Atraso:</span>
                        <span class="font-bold">+ R$ {{ number_format($invoice->late_fee, 2, ',', '.') }}</span>
                    </div>
                @endif
                @if($invoice->discount > 0)
                    <div class="flex justify-between items-center text-xs text-emerald-600">
                        <span>Desconto Pontualidade:</span>
                        <span class="font-bold">- R$ {{ number_format($invoice->discount, 2, ',', '.') }}</span>
                    </div>
                @endif

                <div class="pt-4 border-t border-slate-200 flex justify-between items-center">
                    <span class="text-base font-bold text-slate-900">Total a Pagar:</span>
                    <span class="text-2xl font-black text-brand-700">
                        R$ {{ number_format($invoice->total_amount + $invoice->late_fee - $invoice->discount, 2, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 grid grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 block">Data de Vencimento</span>
                    <span class="text-sm font-bold text-slate-800">{{ $invoice->due_date->format('d/m/Y') }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Referência Contratual</span>
                    <span class="text-sm font-mono font-bold text-slate-800">{{ $invoice->rentalContract->contract_number }}</span>
                </div>
            </div>
        </div>

        <!-- Dados de Pagamento & Repasse -->
        <div class="space-y-6">
            
            <!-- Situação do Pagamento -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                    Situação do Pagamento do Inquilino
                </h3>

                @if($invoice->status === 'paid')
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200/60 space-y-2 text-xs text-emerald-900">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm">Fatura Paga e Liquidada</span>
                            <span class="text-[10px] uppercase font-mono px-2 py-0.5 rounded bg-emerald-200/60 font-bold">
                                {{ $invoice->payment_method_label }}
                            </span>
                        </div>
                        <p><strong>Data da Liquidação:</strong> {{ $invoice->payment_date ? $invoice->payment_date->format('d/m/Y') : '-' }}</p>
                        <p><strong>Valor Pago:</strong> R$ {{ number_format($invoice->paid_amount, 2, ',', '.') }}</p>
                        @if($invoice->notes)
                            <p class="text-slate-600 italic border-t border-emerald-200/40 pt-1">{{ $invoice->notes }}</p>
                        @endif
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200/60 text-xs text-amber-900 space-y-2">
                        <p class="font-bold text-sm">Aguardando Pagamento</p>
                        <p>Esta fatura ainda não foi liquidada pelo inquilino {{ $invoice->rentalContract->tenant->name }}.</p>
                        <button @click="paymentModalOpen = true" class="mt-2 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-xs">
                            Registrar Baixa &rarr;
                        </button>
                    </div>
                @endif
            </div>

            <!-- Situação do Repasse ao Proprietário -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                    <span>Repasse ao Proprietário</span>
                    <span class="text-xs font-bold font-mono text-brand-700">Comissão Adm: {{ $invoice->rentalContract->admin_fee_percentage }}%</span>
                </h3>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Proprietário Beneficiário:</span>
                        <span class="font-bold text-slate-900">{{ $invoice->rentalContract->property->owner->name }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Valor Líquido do Repasse:</span>
                        <span class="text-sm font-extrabold text-emerald-700">R$ {{ number_format($invoice->owner_payout_amount, 2, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Chave PIX:</span>
                        <span class="font-mono text-slate-800">{{ $invoice->rentalContract->property->owner->pix_key ?: 'Não informada' }}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-slate-500">Situação do Repasse:</span>
                        @if($invoice->owner_payout_status === 'paid')
                            <span class="text-emerald-700 font-bold">Transferido em {{ $invoice->owner_payout_date ? $invoice->owner_payout_date->format('d/m/Y') : '' }}</span>
                        @else
                            <span class="text-amber-700 font-semibold">Pendente de Transferência</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Modal Registrar Pagamento -->
    <div x-show="paymentModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="paymentModalOpen" @click="paymentModalOpen = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="paymentModalOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-6">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Registrar Pagamento de Aluguel</h3>
                    <button @click="paymentModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <form action="{{ route('invoices.pay', $invoice) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Valor Efetivamente Pago (R$) *</label>
                        <input type="number" step="0.01" name="paid_amount" value="{{ $invoice->total_amount }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm font-bold text-slate-900 focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Data do Pagamento *</label>
                            <input type="date" name="payment_date" value="{{ now()->format('Y-m-d') }}" required 
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Forma de Pagamento *</label>
                            <select name="payment_method" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                <option value="pix" selected>PIX</option>
                                <option value="bank_slip">Boleto Bancário</option>
                                <option value="transfer">Transferência / TED</option>
                                <option value="credit_card">Cartão de Crédito</option>
                                <option value="cash">Dinheiro em Espécie</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Juros / Multa por Atraso (R$)</label>
                        <input type="number" step="0.01" name="late_fee" value="0.00" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Observações do Recebimento</label>
                        <textarea name="notes" rows="2" placeholder="Autenticação bancária, comprovante..." 
                                  class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500"></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" @click="paymentModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs">
                            Confirmar Pagamento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Registrar Repasse -->
    <div x-show="payoutModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="payoutModalOpen" @click="payoutModalOpen = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="payoutModalOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full p-6">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Efetuar Repasse ao Proprietário</h3>
                    <button @click="payoutModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <form action="{{ route('invoices.payout', $invoice) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="p-3 bg-amber-50 rounded-xl border border-amber-200/60 text-xs text-amber-900 space-y-1">
                        <p><strong>Proprietário:</strong> {{ $invoice->rentalContract->property->owner->name }}</p>
                        <p><strong>Valor Líquido:</strong> R$ {{ number_format($invoice->owner_payout_amount, 2, ',', '.') }}</p>
                        <p><strong>Chave PIX:</strong> <span class="font-mono font-semibold">{{ $invoice->rentalContract->property->owner->pix_key ?: 'Não cadastrada' }}</span></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Data da Transferência / Repasse *</label>
                        <input type="date" name="payout_date" value="{{ now()->format('Y-m-d') }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" @click="payoutModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-xs">
                            Confirmar Repasse
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

