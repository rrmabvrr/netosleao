@extends('layouts.app')

@section('title', 'Editar ' . $tenant->name)
@section('page_title', 'Editar Inquilino')
@section('page_subtitle', 'Atualize as informações do locatário')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('tenants.update', $tenant) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. Identificação -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Dados Pessoais do Inquilino
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nome Completo *</label>
                        <input type="text" name="name" value="{{ old('name', $tenant->name) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">CPF ou CNPJ *</label>
                        <input type="text" name="document" value="{{ old('document', $tenant->document) }}" required data-mask="document" inputmode="numeric"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telefone Celular *</label>
                        <input type="text" name="phone" value="{{ old('phone', $tenant->phone) }}" required data-mask="phone" inputmode="tel"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">E-mail Principal *</label>
                        <input type="email" name="email" value="{{ old('email', $tenant->email) }}" required 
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
                        <input type="text" name="profession" value="{{ old('profession', $tenant->profession) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Renda Mensal Comprovada (R$)</label>
                        <input type="number" step="0.01" name="monthly_income" value="{{ old('monthly_income', $tenant->monthly_income) }}" 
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
                        <input type="text" name="emergency_contact" value="{{ old('emergency_contact', $tenant->emergency_contact) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telefone de Emergência</label>
                        <input type="text" name="emergency_phone" value="{{ old('emergency_phone', $tenant->emergency_phone) }}" data-mask="phone" inputmode="tel"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Observações Internas</label>
                    <textarea name="notes" rows="2" 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('notes', $tenant->notes) }}</textarea>
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('tenants.show', $tenant) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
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

