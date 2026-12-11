@extends('layouts.app')

@section('title', 'Novo Contrato de Locação')
@section('page_title', 'Criar Contrato de Locação')
@section('page_subtitle', 'Firmar locação vinculando imóvel, locatário e condições financeiras')

@section('content')
<div class="max-w-4xl mx-auto" x-data="{
    properties: {{ Js::from($availableProperties) }},
    selectedPropertyId: '{{ old('property_id', $preselectedPropertyId ?? '') }}',
    rentAmount: '{{ old('rent_amount', '') }}',
    condoAmount: '{{ old('condo_amount', '0.00') }}',
    iptuAmount: '{{ old('iptu_amount', '0.00') }}',
    adminFeePct: '{{ old('admin_fee_percentage', '10.00') }}',
    
    updatePropertyDefaults() {
        let prop = this.properties.find(p => p.id == this.selectedPropertyId);
        if (prop) {
            this.rentAmount = prop.suggested_rent;
            this.condoAmount = prop.condo_fee || 0;
            this.iptuAmount = prop.iptu_fee || 0;
        }
    },
    
    init() {
        if (this.selectedPropertyId && !this.rentAmount) {
            this.updatePropertyDefaults();
        }
    }
}">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('contracts.store') }}" class="space-y-6">
            @csrf

            <!-- 1. Partes do Contrato -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Imóvel e Locatário
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Imóvel a ser Locado *</label>
                        <select name="property_id" x-model="selectedPropertyId" @change="updatePropertyDefaults()" required 
                                class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="">Selecione o imóvel disponível...</option>
                            @foreach($availableProperties as $prop)
                                <option value="{{ $prop->id }}" {{ (old('property_id', $preselectedPropertyId ?? '') == $prop->id) ? 'selected' : '' }}>
                                    {{ $prop->code }} - {{ $prop->contract_property_name }} ({{ $prop->neighborhood }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">Apenas imóveis disponíveis ou selecionados.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Inquilino / Locatário *</label>
                        <select name="tenant_id" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="">Selecione o inquilino cadastrado...</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}" {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>
                                    {{ $tenant->name }} (CPF: {{ $tenant->document }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Novo inquilino? <a href="{{ route('tenants.create') }}" target="_blank" class="text-brand-600 underline">Cadastre aqui</a>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- 2. Prazos e Vigência -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    2. Vigência e Vencimento
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Data de Início do Contrato *</label>
                        <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Data de Término do Contrato *</label>
                        <input type="date" name="end_date" value="{{ old('end_date', now()->addYear()->format('Y-m-d')) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Dia do Vencimento Mensal *</label>
                        <select name="due_day" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-bold">
                            @foreach([1, 5, 10, 15, 20, 25, 28] as $day)
                                <option value="{{ $day }}" {{ old('due_day', 10) == $day ? 'selected' : '' }}>
                                    Todo dia {{ $day }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- 3. Valores Financeiros e Taxa de Administração -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    3. Condições Financeiras e Comissões
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Valor do Aluguel (R$) *</label>
                        <input type="number" step="0.01" name="rent_amount" x-model="rentAmount" required placeholder="0.00" 
                               class="w-full rounded-xl border-slate-200 text-sm font-bold text-slate-900 focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Condomínio (R$)</label>
                        <input type="number" step="0.01" name="condo_amount" x-model="condoAmount" placeholder="0.00" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">IPTU Mensal (R$)</label>
                        <input type="number" step="0.01" name="iptu_amount" x-model="iptuAmount" placeholder="0.00" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Taxa de Administração (%) *</label>
                        <input type="number" step="0.01" name="admin_fee_percentage" x-model="adminFeePct" required placeholder="10.00" 
                               class="w-full rounded-xl border-slate-200 text-sm font-bold text-brand-700 focus:ring-brand-500 focus:border-brand-500">
                        <p class="text-[10px] text-slate-400 mt-1">% retida pela imobiliária.</p>
                    </div>
                </div>

                <!-- Resumo Simulado em tempo real -->
                <div class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-4 text-xs">
                    <div>
                        <span class="text-slate-500 block">Total a pagar pelo Inquilino / mês</span>
                        <span class="text-base font-extrabold text-slate-900" 
                              x-text="'R$ ' + (parseFloat(rentAmount || 0) + parseFloat(condoAmount || 0) + parseFloat(iptuAmount || 0)).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})">
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Comissão da Imobiliária</span>
                        <span class="text-base font-bold text-brand-700" 
                              x-text="'R$ ' + (parseFloat(rentAmount || 0) * (parseFloat(adminFeePct || 0) / 100)).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})">
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Repasse Líquido ao Proprietário</span>
                        <span class="text-base font-bold text-emerald-700" 
                              x-text="'R$ ' + (parseFloat(rentAmount || 0) - (parseFloat(rentAmount || 0) * (parseFloat(adminFeePct || 0) / 100))).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})">
                        </span>
                    </div>
                </div>
            </div>

            <!-- 4. Garantia e Automação -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    4. Garantia Locatícia & Faturamento Automático
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Modalidade de Garantia *</label>
                        <select name="guarantee_type" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="deposit" {{ old('guarantee_type') == 'deposit' ? 'selected' : '' }}>Caução em Dinheiro</option>
                            <option value="insurance" {{ old('guarantee_type') == 'insurance' ? 'selected' : '' }}>Seguro Fiança</option>
                            <option value="guarantor" {{ old('guarantee_type') == 'guarantor' ? 'selected' : '' }}>Fiador</option>
                            <option value="none" {{ old('guarantee_type') == 'none' ? 'selected' : '' }}>Sem Garantia</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Detalhes da Garantia</label>
                        <input type="text" name="guarantee_details" value="{{ old('guarantee_details') }}" 
                               placeholder="Ex: Depósito de 3 aluguéis na conta caução / Apólice Porto Seguro Nº 12345" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Cláusulas Especiais e Observações</label>
                    <textarea name="notes" rows="2" placeholder="Regras de animais, reajuste IPCA, vistorias..." 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('notes') }}</textarea>
                </div>

                <!-- Checkbox Superpower -->
                <div class="mt-5 p-4 rounded-xl bg-brand-50/70 border border-brand-200 flex items-start gap-3">
                    <input type="checkbox" name="generate_invoices" id="generate_invoices" value="1" checked 
                           class="mt-1 rounded text-brand-600 focus:ring-brand-500 border-slate-300">
                    <div>
                        <label for="generate_invoices" class="text-xs font-bold text-brand-900 cursor-pointer">
                            Gerar automaticamente as primeiras 12 faturas mensais de aluguel
                        </label>
                        <p class="text-[11px] text-brand-700 mt-0.5">
                            O SIGA criará todo o cronograma de cobranças e faturas do contrato com as respectivas datas de vencimento e valores calculados.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('contracts.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-xs hover:shadow transition-all">
                    Firmar Contrato & Gerar Faturas
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
