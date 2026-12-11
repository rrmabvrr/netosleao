@extends('layouts.app')

@section('title', 'Contrato ' . $contract->contract_number)
@section('page_title', 'Contrato ' . $contract->contract_number)
@section('page_subtitle', 'Gestão operacional, parcelas mensais e repasses vinculados')

@section('content')
<div class="space-y-8" x-data="{
    paymentModalOpen: false,
    generateInvoicesModalOpen: false,
    selectedInvoice: null,
    
    openPayment(inv) {
        this.selectedInvoice = inv;
        this.paymentModalOpen = true;
    }
}">

    <!-- Top Action Header -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-lg font-mono text-sm font-bold bg-brand-50 text-brand-700 border border-brand-200/60">
                {{ $contract->contract_number }}
            </span>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full 
                {{ $contract->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-slate-100 text-slate-600' }}">
                {{ $contract->status_label }}
            </span>
            <span class="text-xs text-slate-500 font-medium">
                Vencimento todo dia {{ $contract->due_day }}
            </span>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('contracts.document', $contract) }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-3.5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H9v4a2 2 0 002 2zm6-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Imprimir Contrato
            </a>

            <button @click="generateInvoicesModalOpen = true" 
                    class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                + Gerar Faturas Adicionais
            </button>

            <a href="{{ route('contracts.edit', $contract) }}" 
               class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                Editar Termos
            </a>

            @if($contract->status === 'active')
                <form method="POST" action="{{ route('contracts.terminate', $contract) }}" onsubmit="return confirm('Deseja realmente finalizar esta locação? O imóvel será liberado e voltará ao status disponível.');">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold rounded-xl transition-colors">
                        Finalizar Locação
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Financial Breakdown Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Pacote Mensal do Inquilino</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block">
                R$ {{ number_format($contract->total_monthly_amount, 2, ',', '.') }}
            </span>
            <div class="mt-2 text-[11px] text-slate-400 flex justify-between border-t border-slate-100 pt-2">
                <span>Aluguel: R$ {{ number_format($contract->rent_amount, 2, ',', '.') }}</span>
                <span>Cond+IPTU: R$ {{ number_format($contract->condo_amount + $contract->iptu_amount, 2, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Taxa de Administração ({{ $contract->admin_fee_percentage }}%)</span>
            <span class="text-2xl font-black text-brand-700 mt-1 block">
                R$ {{ number_format($contract->admin_fee_amount, 2, ',', '.') }}
            </span>
            <p class="mt-2 text-[11px] text-slate-400 border-t border-slate-100 pt-2">Retenção da imobiliária por mês</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Repasse Líquido ao Proprietário</span>
            <span class="text-2xl font-black text-emerald-700 mt-1 block">
                R$ {{ number_format($contract->owner_payout_amount, 2, ',', '.') }}
            </span>
            <p class="mt-2 text-[11px] text-slate-400 border-t border-slate-100 pt-2">Valor transferido após recebimento</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Vigência Contratual</span>
            <span class="text-sm font-bold text-slate-800 mt-1 block">
                {{ $contract->start_date->format('d/m/Y') }} a {{ $contract->end_date->format('d/m/Y') }}
            </span>
            <span class="inline-block mt-2 px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-600">
                Garantia: {{ $contract->guarantee_type_label }}
            </span>
        </div>

    </div>

    <!-- Imóvel e Inquilino Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Card Imóvel -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                    <span class="text-xs font-bold uppercase text-slate-400">Imóvel Objeto da Locação</span>
                    <a href="{{ route('properties.show', $contract->property) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                        Ver Imóvel &rarr;
                    </a>
                </div>
                <h4 class="text-base font-bold text-slate-900">{{ $contract->property->code }} - {{ $contract->property->contract_property_name }}</h4>
                <p class="text-xs text-slate-500 mt-1">{{ $contract->property->full_address }}</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 flex justify-between">
                <span><strong>Proprietário:</strong> {{ $contract->property->owner->name }}</span>
                <span>{{ $contract->property->owner->phone }}</span>
            </div>
        </div>

        <!-- Card Inquilino -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                    <span class="text-xs font-bold uppercase text-slate-400">Inquilino / Locatário</span>
                    <a href="{{ route('tenants.show', $contract->tenant) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                        Ver Perfil &rarr;
                    </a>
                </div>
                <h4 class="text-base font-bold text-slate-900">{{ $contract->tenant->name }}</h4>
                <p class="text-xs text-slate-500 mt-1">
                    CPF: {{ $contract->tenant->document }} &bull; {{ $contract->tenant->profession ?: 'Profissão não informada' }}
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 flex justify-between">
                <span><strong>Tel:</strong> {{ $contract->tenant->phone }}</span>
                <span><strong>Email:</strong> {{ $contract->tenant->email }}</span>
            </div>
        </div>

    </div>

    <!-- Tabela de Faturas / Mensalidades -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
        <div class="px-6 py-4.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Mensalidades e Cobranças Geradas</h3>
                <p class="text-xs text-slate-500">Cronograma financeiro de parcelas mensais do contrato</p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">
                {{ $contract->invoices->count() }} parcela(s)
            </span>
        </div>

        @if($contract->invoices->isEmpty())
            <div class="p-12 text-center text-slate-400">
                <p class="text-sm font-semibold text-slate-700">Nenhuma fatura gerada para este contrato ainda.</p>
                <button @click="generateInvoicesModalOpen = true" class="mt-3 px-4 py-2 bg-brand-600 text-white rounded-xl text-xs font-bold hover:bg-brand-700 transition-colors">
                    Gerar Faturas Agora
                </button>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                        <tr>
                            <th class="px-6 py-4">Fatura</th>
                            <th class="px-6 py-4">Mês de Ref.</th>
                            <th class="px-6 py-4">Vencimento</th>
                            <th class="px-6 py-4">Valor Total</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4">Pagamento Inquilino</th>
                            <th class="px-6 py-4">Repasse Proprietário</th>
                            <th class="px-6 py-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($contract->invoices as $inv)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                    <a href="{{ route('invoices.show', $inv) }}" class="hover:text-brand-600">
                                        {{ $inv->invoice_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $inv->formatted_reference_month }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="{{ $inv->status === 'overdue' ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                        {{ $inv->due_date->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    R$ {{ number_format($inv->total_amount, 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($inv->status === 'paid')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                            Pago
                                        </span>
                                    @elseif($inv->status === 'overdue')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/60">
                                            Atrasado
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                            Pendente
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    @if($inv->status === 'paid')
                                        <span class="text-emerald-700 font-medium block">{{ $inv->payment_date ? $inv->payment_date->format('d/m/Y') : '-' }}</span>
                                        <span class="text-[10px] text-slate-400 uppercase font-mono">{{ $inv->payment_method_label }}</span>
                                    @else
                                        <span class="text-slate-400 italic">Aguardando</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($inv->owner_payout_status === 'paid')
                                        <span class="text-emerald-700 font-semibold block">Repassado</span>
                                        <span class="text-[10px] text-slate-400">{{ $inv->owner_payout_date ? $inv->owner_payout_date->format('d/m/Y') : '' }}</span>
                                    @else
                                        <span class="text-amber-700 font-medium block">Pendente</span>
                                        <span class="text-[10px] text-slate-400">R$ {{ number_format($inv->owner_payout_amount, 2, ',', '.') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($inv->status !== 'paid')
                                            <button @click="openPayment({
                                                id: {{ $inv->id }},
                                                number: '{{ $inv->invoice_number }}',
                                                amount: '{{ $inv->total_amount }}',
                                                ref: '{{ $inv->formatted_reference_month }}'
                                            })" 
                                            class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] transition-colors">
                                                Dar Baixa
                                            </button>
                                        @else
                                            <a href="{{ route('invoices.receipt', $inv) }}" target="_blank" 
                                               class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] transition-colors flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                                Recibo
                                            </a>
                                        @endif

                                        <a href="{{ route('invoices.show', $inv) }}" class="p-1 text-slate-400 hover:text-slate-600">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Modal: Registrar Pagamento de Fatura -->
    <div x-show="paymentModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="paymentModalOpen" @click="paymentModalOpen = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="paymentModalOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-6">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Registrar Pagamento</h3>
                        <p class="text-xs text-slate-500" x-text="'Fatura: ' + (selectedInvoice ? selectedInvoice.number : '')"></p>
                    </div>
                    <button @click="paymentModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <form :action="'/invoices/' + (selectedInvoice ? selectedInvoice.id : '') + '/pay'" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Valor Efetivamente Pago (R$) *</label>
                        <input type="number" step="0.01" name="paid_amount" :value="selectedInvoice ? selectedInvoice.amount : ''" required 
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
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Multa / Juros por Atraso (R$)</label>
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
                            Confirmar Baixa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Gerar Novas Parcelas -->
    <div x-show="generateInvoicesModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="generateInvoicesModalOpen" @click="generateInvoicesModalOpen = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="generateInvoicesModalOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full p-6">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Gerar Novas Parcelas de Aluguel</h3>
                    <button @click="generateInvoicesModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <form action="{{ route('contracts.generate-invoices', $contract) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Quantidade de Meses a Gerar *</label>
                        <select name="months" class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="6">Próximos 6 meses</option>
                            <option value="12" selected>Próximos 12 meses</option>
                            <option value="24">Próximos 24 meses</option>
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">Parcelas que já existem no período não serão duplicadas.</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" @click="generateInvoicesModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-xs">
                            Gerar Faturas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
