@extends('layouts.app')

@section('title', 'Financeiro & Faturas')
@section('page_title', 'Faturas e Cobranças')
@section('page_subtitle', 'Fluxo de caixa, recebimentos de aluguéis e repasses a proprietários')

@section('content')
<div class="space-y-6" x-data="{
    paymentModalOpen: false,
    payoutModalOpen: false,
    selectedInvoice: null,

    openPayment(inv) {
        this.selectedInvoice = inv;
        this.paymentModalOpen = true;
    },

    openPayout(inv) {
        this.selectedInvoice = inv;
        this.payoutModalOpen = true;
    }
}">

    <!-- Top Summary KPI Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Recebido (Total)</span>
                <span class="text-2xl font-black text-emerald-600 mt-1 block">R$ {{ number_format($totalPaid, 2, ',', '.') }}</span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Aluguéis quitados</span>
            </div>
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">A Receber (Pendente)</span>
                <span class="text-2xl font-black text-brand-600 mt-1 block">R$ {{ number_format($totalPending, 2, ',', '.') }}</span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Aguardando vencimento</span>
            </div>
            <div class="p-3 bg-brand-50 text-brand-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Inadimplência (Vencido)</span>
                <span class="text-2xl font-black text-rose-600 mt-1 block">R$ {{ number_format($totalOverdue, 2, ',', '.') }}</span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Faturas em atraso</span>
            </div>
            <div class="p-3 bg-rose-50 text-rose-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Repasses Pendentes</span>
                <span class="text-2xl font-black text-amber-600 mt-1 block">R$ {{ number_format($pendingPayouts, 2, ',', '.') }}</span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">A transferir aos donos</span>
            </div>
            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
            </div>
        </div>

    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row gap-4 justify-between items-center">
        
        <form method="GET" action="{{ route('invoices.index') }}" class="w-full flex-1 flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar por fatura, inquilino ou imóvel..." 
                       class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <select name="status" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700">
                <option value="">Status da Fatura</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendente</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Pago</option>
                <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Em Atraso</option>
            </select>

            <select name="payout_status" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700">
                <option value="">Repasse Proprietário</option>
                <option value="pending" {{ request('payout_status') === 'pending' ? 'selected' : '' }}>Repasse Pendente</option>
                <option value="paid" {{ request('payout_status') === 'paid' ? 'selected' : '' }}>Repasse Efetuado</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition-colors">
                Filtrar
            </button>

            @if(request()->hasAny(['search', 'status', 'payout_status']))
                <a href="{{ route('invoices.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                    Limpar
                </a>
            @endif
        </form>

    </div>

    <!-- Invoices Table -->
    @if($invoices->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200/80">
            <p class="text-sm font-semibold text-slate-700">Nenhuma fatura encontrada com os filtros selecionados.</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                        <tr>
                            <th class="px-6 py-4">Fatura</th>
                            <th class="px-6 py-4">Inquilino</th>
                            <th class="px-6 py-4">Imóvel</th>
                            <th class="px-6 py-4">Vencimento</th>
                            <th class="px-6 py-4">Valor Total</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4">Repasse Proprietário</th>
                            <th class="px-6 py-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($invoices as $inv)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('invoices.show', $inv) }}" class="font-bold font-mono text-slate-900 hover:text-brand-600">
                                        {{ $inv->invoice_number }}
                                    </a>
                                    <span class="block text-[11px] text-slate-400">Ref: {{ $inv->formatted_reference_month }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-900 block">{{ $inv->rentalContract->tenant->name ?? 'Inquilino' }}</span>
                                    <span class="text-slate-400 text-[11px]">{{ $inv->rentalContract->tenant->phone ?? '' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-slate-800 font-medium block">{{ $inv->rentalContract->property->code ?? '' }}</span>
                                    <span class="text-slate-400 text-[11px]">{{ Str::limit($inv->rentalContract->property->title ?? '', 28) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="{{ $inv->status === 'overdue' ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                        {{ $inv->due_date->format('d/m/Y') }}
                                    </span>
                                    @if($inv->status === 'overdue')
                                        <span class="block text-[10px] text-rose-500 font-semibold">{{ $inv->due_date->diffForHumans() }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-900 text-sm">
                                    R$ {{ number_format($inv->total_amount, 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($inv->status === 'paid')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                            Pago ({{ $inv->payment_method_label }})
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
                                <td class="px-6 py-4">
                                    @if($inv->owner_payout_status === 'paid')
                                        <span class="text-emerald-700 font-bold block">Repassado</span>
                                        <span class="text-[10px] text-slate-400">{{ $inv->owner_payout_date ? $inv->owner_payout_date->format('d/m/Y') : '' }}</span>
                                    @else
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-amber-700 font-medium">Pendente: R$ {{ number_format($inv->owner_payout_amount, 2, ',', '.') }}</span>
                                            @if($inv->status === 'paid')
                                                <button @click="openPayout({
                                                    id: {{ $inv->id }},
                                                    number: '{{ $inv->invoice_number }}',
                                                    ownerName: '{{ $inv->rentalContract->property->owner->name ?? 'Proprietário' }}',
                                                    payoutAmount: '{{ number_format($inv->owner_payout_amount, 2, ',', '.') }}',
                                                    pix: '{{ $inv->rentalContract->property->owner->pix_key ?? '' }}'
                                                })" class="px-1.5 py-0.5 rounded bg-amber-100 hover:bg-amber-200 text-amber-800 text-[10px] font-bold">
                                                    Pagar &rarr;
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($inv->status !== 'paid')
                                            @if($inv->bank_slip_url)
                                                <a href="{{ $inv->bank_slip_url }}" target="_blank" rel="noopener noreferrer"
                                                   class="px-2.5 py-1 rounded-lg bg-brand-50 hover:bg-brand-100 text-brand-700 font-bold text-[11px] transition-colors">
                                                    Boleto
                                                </a>
                                            @elseif(!$inv->asaas_payment_id)
                                                <form method="POST" action="{{ route('invoices.bank-slip', $inv) }}">
                                                    @csrf
                                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-bold text-[11px] transition-colors">
                                                        Gerar boleto
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-[10px] text-slate-400">Boleto sem link</span>
                                            @endif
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

                                        <a href="{{ route('invoices.show', $inv) }}" class="p-1 text-slate-400 hover:text-slate-600" title="Ver Detalhes">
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
        </div>

        <div class="pt-4">
            {{ $invoices->links() }}
        </div>
    @endif

    <!-- Modal Registrar Pagamento -->
    <div x-show="paymentModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="paymentModalOpen" @click="paymentModalOpen = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="paymentModalOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-6">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Registrar Pagamento de Aluguel</h3>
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

    <!-- Modal Registrar Repasse ao Proprietário -->
    <div x-show="payoutModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="payoutModalOpen" @click="payoutModalOpen = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div x-show="payoutModalOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full p-6">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Efetuar Repasse ao Proprietário</h3>
                        <p class="text-xs text-slate-500" x-text="'Fatura: ' + (selectedInvoice ? selectedInvoice.number : '')"></p>
                    </div>
                    <button @click="payoutModalOpen = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
                </div>

                <form :action="'/invoices/' + (selectedInvoice ? selectedInvoice.id : '') + '/payout'" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="p-3 bg-amber-50 rounded-xl border border-amber-200/60 text-xs text-amber-900 space-y-1">
                        <p><strong>Proprietário:</strong> <span x-text="selectedInvoice ? selectedInvoice.ownerName : ''"></span></p>
                        <p><strong>Valor Líquido do Repasse:</strong> R$ <span class="text-sm font-bold" x-text="selectedInvoice ? selectedInvoice.payoutAmount : ''"></span></p>
                        <p><strong>Chave PIX:</strong> <span class="font-mono font-semibold" x-text="selectedInvoice ? (selectedInvoice.pix || 'Não cadastrada') : ''"></span></p>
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

