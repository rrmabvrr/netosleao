@extends('layouts.app')

@section('title', 'Cadastrar Inquilino')
@section('page_title', 'Cadastrar Novo Inquilino')
@section('page_subtitle', 'Registro de informações cadastrais e comprovação de renda')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('tenants.store') }}" class="space-y-6">
            @csrf

            <!-- 1. Identificação -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Dados Pessoais do Inquilino
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nome Completo *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ex: Lucas Moreira Lima" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">CPF ou CNPJ *</label>
                        <input type="text" name="document" value="{{ old('document') }}" required placeholder="000.000.000-00" data-mask="document" inputmode="numeric"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telefone Celular (WhatsApp) *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="(11) 99876-1234" data-mask="phone" inputmode="tel"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">E-mail Principal *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="lucas@exemplo.com.br" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>

            <!-- 2. Perfil Profissional e Renda -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    2. Perfil Profissional & Renda
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Profissão / Ocupação</label>
                        <input type="text" name="profession" value="{{ old('profession') }}" placeholder="Ex: Engenheiro de Software" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Renda Mensal Comprovada (R$)</label>
                        <input type="number" step="0.01" name="monthly_income" value="{{ old('monthly_income') }}" placeholder="Ex: 8500.00" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>

            <!-- 3. Contato de Emergência -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    3. Contato de Emergência & Notas
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nome do Contato de Emergência</label>
                        <input type="text" name="emergency_contact" value="{{ old('emergency_contact') }}" placeholder="Ex: Maria Lima (Mãe)" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telefone de Emergência</label>
                        <input type="text" name="emergency_phone" value="{{ old('emergency_phone') }}" placeholder="(11) 98888-7777" data-mask="phone" inputmode="tel"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Observações Internas</label>
                    <textarea name="notes" rows="2" placeholder="Informações adicionais, animais de estimação, referências..." 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('tenants.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-xs hover:shadow transition-all">
                    Salvar Inquilino
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

