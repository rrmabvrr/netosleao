@extends('layouts.app')

@section('title', 'Novo Chamado / Vistoria')
@section('page_title', 'Abrir Chamado ou Vistoria')
@section('page_subtitle', 'Registro de vistoria de entrada/saída ou solicitação de reparo predial')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('maintenance.store') }}" class="space-y-6">
            @csrf

            <!-- 1. Imóvel e Tipo -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Imóvel e Classificação da Ocorrência
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Imóvel *</label>
                        <select name="property_id" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="">Selecione o imóvel...</option>
                            @foreach($properties as $prop)
                                <option value="{{ $prop->id }}" {{ (old('property_id', $preselectedPropertyId ?? '') == $prop->id) ? 'selected' : '' }}>
                                    {{ $prop->code }} - {{ $prop->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo de Chamado *</label>
                        <select name="type" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="repair" {{ old('type') == 'repair' ? 'selected' : '' }}>Reparo / Manutenção Corretiva</option>
                            <option value="inspection_entry" {{ old('type') == 'inspection_entry' ? 'selected' : '' }}>Vistoria de Entrada (Início de Locação)</option>
                            <option value="inspection_exit" {{ old('type') == 'inspection_exit' ? 'selected' : '' }}>Vistoria de Saída (Encerramento de Locação)</option>
                            <option value="routine" {{ old('type') == 'routine' ? 'selected' : '' }}>Manutenção Preventiva / Rotina</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Título do Chamado *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Ex: Conserto do vazamento no sifão da cozinha" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>

            <!-- 2. Descrição e Custos -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    2. Detalhamento & Custos
                </h3>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Descrição Detalhada do Problema / Vistoria *</label>
                    <textarea name="description" rows="3" required placeholder="Relate as avarias encontradas, materiais necessários ou observações do vistoriador..." 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Custo Estimado (R$)</label>
                        <input type="number" step="0.01" name="estimated_cost" value="{{ old('estimated_cost', '0.00') }}" placeholder="0.00" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Responsável pelo Custo *</label>
                        <select name="paid_by" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="owner" {{ old('paid_by') == 'owner' ? 'selected' : '' }}>Proprietário</option>
                            <option value="tenant" {{ old('paid_by') == 'tenant' ? 'selected' : '' }}>Inquilino</option>
                            <option value="agency" {{ old('paid_by') == 'agency' ? 'selected' : '' }}>Imobiliária / Cortesia</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status Inicial *</label>
                        <select name="status" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>Aberto</option>
                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>Em Andamento</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Concluído</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Data Agendada da Execução / Vistoria</label>
                    <input type="date" name="scheduled_date" value="{{ old('scheduled_date', now()->format('Y-m-d')) }}" 
                           class="w-full sm:w-1/2 rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('maintenance.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-xs hover:shadow transition-all">
                    Registrar Chamado
                </button>
            </div>

        </form>

    </div>
</div>
@endsection

