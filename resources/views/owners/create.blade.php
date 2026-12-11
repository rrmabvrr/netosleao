@extends('layouts.app')

@section('title', 'Cadastrar Proprietário')
@section('page_title', 'Cadastrar Novo Proprietário')
@section('page_subtitle', 'Adicione um locador e configure seus dados de repasse financeiro')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('owners.store') }}" class="space-y-6">
            @csrf

            <!-- 1. Dados Pessoais -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Identificação do Proprietário
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nome Completo / Razão Social *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ex: Carlos Eduardo Santos" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">CPF ou CNPJ *</label>
                        <input type="text" name="document" value="{{ old('document') }}" required placeholder="000.000.000-00" data-mask="document" inputmode="numeric"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telefone / Celular (WhatsApp) *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="(11) 98765-4321" data-mask="phone" inputmode="tel"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">E-mail Principal *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="carlos@exemplo.com.br" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>

            <!-- 2. Endereço -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    2. Endereço Residencial / Comercial
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Endereço / Logradouro</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Ex: Av. Ville Roy, 1000"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">CEP</label>
                        <input type="text" name="zip_code" value="{{ old('zip_code') }}" placeholder="69301-000" data-mask="cep" inputmode="numeric"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cidade</label>
                        <input type="text" name="city" value="{{ old('city', 'Boa Vista') }}" placeholder="Boa Vista"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">UF</label>
                        <input type="text" name="state" value="{{ old('state', 'RR') }}" maxlength="2" placeholder="RR"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 uppercase">
                    </div>
                </div>
            </div>

            <!-- 3. Dados Bancários & Repasse -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    3. Dados Bancários para Repasse de Aluguéis
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Chave PIX Preferencial</label>
                        <input type="text" name="pix_key" value="{{ old('pix_key') }}" placeholder="E-mail, CPF, Telefone ou Chave Aleatória" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Banco</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="Ex: Itaú, Nubank, Bradesco" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Agência</label>
                            <input type="text" name="bank_agency" value="{{ old('bank_agency') }}" placeholder="1234" 
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Conta Corrente</label>
                            <input type="text" name="bank_account" value="{{ old('bank_account') }}" placeholder="12345-6" 
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Observações Internas</label>
                    <textarea name="notes" rows="2" placeholder="Preferências de repasse, orientações contratuais..." 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('owners.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-xs hover:shadow transition-all">
                    Salvar Proprietário
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

