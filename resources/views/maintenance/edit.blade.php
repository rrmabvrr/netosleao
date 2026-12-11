@extends('layouts.app')

@section('title', 'Atualizar Chamado')
@section('page_title', 'Atualizar Chamado / Vistoria')
@section('page_subtitle', 'Atualize o andamento, custos reais e conclusão do chamado')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('maintenance.update', $maintenance) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Imóvel (Informativo) -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/60 text-xs">
                <span class="text-slate-400 block">Imóvel Vinculado</span>
                <span class="text-sm font-bold text-slate-900">{{ $maintenance->property->code }} - {{ $maintenance->property->title }}</span>
                <p class="text-slate-500 mt-0.5">{{ $maintenance->property->full_address }}</p>
            </div>

            <!-- Dados do Chamado -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Informações da Ocorrência
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo de Ocorrência *</label>
                        <select name="type" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="repair" {{ old('type', $maintenance->type) == 'repair' ? 'selected' : '' }}>Reparo / Manutenção Corretiva</option>
                            <option value="inspection_entry" {{ old('type', $maintenance->type) == 'inspection_entry' ? 'selected' : '' }}>Vistoria de Entrada</option>
                            <option value="inspection_exit" {{ old('type', $maintenance->type) == 'inspection_exit' ? 'selected' : '' }}>Vistoria de Saída</option>
                            <option value="routine" {{ old('type', $maintenance->type) == 'routine' ? 'selected' : '' }}>Manutenção Preventiva</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Responsável pelo Custo *</label>
                        <select name="paid_by" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="owner" {{ old('paid_by', $maintenance->paid_by) == 'owner' ? 'selected' : '' }}>Proprietário</option>
                            <option value="tenant" {{ old('paid_by', $maintenance->paid_by) == 'tenant' ? 'selected' : '' }}>Inquilino</option>
                            <option value="agency" {{ old('paid_by', $maintenance->paid_by) == 'agency' ? 'selected' : '' }}>Imobiliária / Cortesia</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Título do Chamado *</label>
                        <input type="text" name="title" value="{{ old('title', $maintenance->title) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Descrição e Relatório Técnico *</label>
                        <textarea name="description" rows="3" required 
                                  class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('description', $maintenance->description) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Custos e Datas -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    2. Custos e Encerramento
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Custo Estimado (R$)</label>
                        <input type="number" step="0.01" name="estimated_cost" value="{{ old('estimated_cost', $maintenance->estimated_cost) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Custo Real Efetivado (R$)</label>
                        <input type="number" step="0.01" name="actual_cost" value="{{ old('actual_cost', $maintenance->actual_cost) }}" placeholder="Ex: 220.00" 
                               class="w-full rounded-xl border-slate-200 text-sm font-bold text-slate-900 focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status Atual *</label>
                        <select name="status" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 font-bold">
                            <option value="open" {{ old('status', $maintenance->status) == 'open' ? 'selected' : '' }}>Aberto</option>
                            <option value="in_progress" {{ old('status', $maintenance->status) == 'in_progress' ? 'selected' : '' }}>Em Andamento</option>
                            <option value="completed" {{ old('status', $maintenance->status) == 'completed' ? 'selected' : '' }}>Concluído</option>
                            <option value="cancelled" {{ old('status', $maintenance->status) == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Data Agendada</label>
                        <input type="date" name="scheduled_date" value="{{ old('scheduled_date', $maintenance->scheduled_date?->format('Y-m-d')) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Data de Conclusão</label>
                        <input type="date" name="completed_date" value="{{ old('completed_date', $maintenance->completed_date?->format('Y-m-d')) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('maintenance.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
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

