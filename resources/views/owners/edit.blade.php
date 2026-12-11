@extends('layouts.app')

@section('title', 'Editar ' . $owner->name)
@section('page_title', 'Editar Proprietário')
@section('page_subtitle', 'Atualize os dados cadastrais e de repasse financeiro')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('owners.update', $owner) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. Dados Pessoais -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Identificação do Proprietário
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nome Completo / Razão Social *</label>
                        <input type="text" name="name" value="{{ old('name', $owner->name) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">CPF ou CNPJ *</label>
                        <input type="text" name="document" value="{{ old('document', $owner->document) }}" required data-mask="document" inputmode="numeric"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Telefone / Celular *</label>
                        <input type="text" name="phone" value="{{ old('phone', $owner->phone) }}" required data-mask="phone" inputmode="tel"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">E-mail Principal *</label>
                        <input type="email" name="email" value="{{ old('email', $owner->email) }}" required 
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
                        <input type="text" name="address" value="{{ old('address', $owner->address) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">CEP</label>
                        <input type="text" name="zip_code" value="{{ old('zip_code', $owner->zip_code) }}" data-mask="cep" inputmode="numeric"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cidade</label>
                        <input type="text" name="city" value="{{ old('city', $owner->city) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">UF</label>
                        <input type="text" name="state" value="{{ old('state', $owner->state) }}" maxlength="2" 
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
                        <input type="text" name="pix_key" value="{{ old('pix_key', $owner->pix_key) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Banco</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $owner->bank_name) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Agência</label>
                            <input type="text" name="bank_agency" value="{{ old('bank_agency', $owner->bank_agency) }}" 
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Conta Corrente</label>
                            <input type="text" name="bank_account" value="{{ old('bank_account', $owner->bank_account) }}" 
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-mono">
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Observações Internas</label>
                    <textarea name="notes" rows="2" 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('notes', $owner->notes) }}</textarea>
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('owners.show', $owner) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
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

