@extends('layouts.app')

@section('title', 'Editar Contrato ' . $contract->contract_number)
@section('page_title', 'Editar Contrato de Locação')
@section('page_subtitle', 'Atualização dos termos do contrato ' . $contract->contract_number)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('contracts.update', $contract) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Imóvel e Inquilino (Informativo, somente leitura na edição de contrato) -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/60 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 block">Imóvel Locado</span>
                    <span class="text-sm font-bold text-slate-800">{{ $contract->property->code }} - {{ $contract->property->title }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Locatário / Inquilino</span>
                    <span class="text-sm font-bold text-slate-800">{{ $contract->tenant->name }} ({{ $contract->tenant->document }})</span>
                </div>
            </div>

            <!-- Vigência e Vencimento -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Vigência e Vencimento
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Data de Início</label>
                        <input type="date" value="{{ $contract->start_date->format('Y-m-d') }}" disabled 
                               class="w-full rounded-xl border-slate-200 bg-slate-100 text-slate-500 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Data de Término *</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $contract->end_date->format('Y-m-d')) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Dia do Vencimento Mensal *</label>
                        <select name="due_day" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            @foreach([1, 5, 10, 15, 20, 25, 28] as $day)
                                <option value="{{ $day }}" {{ old('due_day', $contract->due_day) == $day ? 'selected' : '' }}>
                                    Todo dia {{ $day }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Valores Financeiros -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    2. Valores e Taxa de Administração
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Aluguel (R$) *</label>
                        <input type="number" step="0.01" name="rent_amount" value="{{ old('rent_amount', $contract->rent_amount) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm font-bold text-slate-900 focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Condomínio (R$)</label>
                        <input type="number" step="0.01" name="condo_amount" value="{{ old('condo_amount', $contract->condo_amount) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">IPTU (R$)</label>
                        <input type="number" step="0.01" name="iptu_amount" value="{{ old('iptu_amount', $contract->iptu_amount) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Taxa de Administração (%) *</label>
                        <input type="number" step="0.01" name="admin_fee_percentage" value="{{ old('admin_fee_percentage', $contract->admin_fee_percentage) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm font-bold text-brand-700 focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>

            <!-- Garantia e Status -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    3. Garantia & Situação do Contrato
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Modalidade de Garantia *</label>
                        <select name="guarantee_type" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="deposit" {{ old('guarantee_type', $contract->guarantee_type) == 'deposit' ? 'selected' : '' }}>Caução</option>
                            <option value="insurance" {{ old('guarantee_type', $contract->guarantee_type) == 'insurance' ? 'selected' : '' }}>Seguro Fiança</option>
                            <option value="guarantor" {{ old('guarantee_type', $contract->guarantee_type) == 'guarantor' ? 'selected' : '' }}>Fiador</option>
                            <option value="none" {{ old('guarantee_type', $contract->guarantee_type) == 'none' ? 'selected' : '' }}>Sem Garantia</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status do Contrato *</label>
                        <select name="status" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-bold">
                            <option value="active" {{ old('status', $contract->status) == 'active' ? 'selected' : '' }}>Ativo</option>
                            <option value="pending" {{ old('status', $contract->status) == 'pending' ? 'selected' : '' }}>Pendente</option>
                            <option value="finished" {{ old('status', $contract->status) == 'finished' ? 'selected' : '' }}>Finalizado</option>
                            <option value="cancelled" {{ old('status', $contract->status) == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Detalhes da Garantia</label>
                        <input type="text" name="guarantee_details" value="{{ old('guarantee_details', $contract->guarantee_details) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Observações e Termos</label>
                    <textarea name="notes" rows="2" 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('notes', $contract->notes) }}</textarea>
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('contracts.show', $contract) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-xs hover:shadow transition-all">
                    Salvar Alterações
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

