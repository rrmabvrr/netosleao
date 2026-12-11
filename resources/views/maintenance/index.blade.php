@extends('layouts.app')

@section('title', 'Manutenção & Vistorias')
@section('page_title', 'Manutenções e Vistorias')
@section('page_subtitle', 'Controle de reparos prediais, vistorias de entrada/saída e despesas de conservação')

@section('content')
<div class="space-y-6">

    <!-- Filters & Action Header -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row gap-4 justify-between items-center">
        
        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('maintenance.index') }}" class="w-full md:w-auto flex-1 flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[220px]">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar por chamado, imóvel ou descrição..." 
                       class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <select name="status" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700">
                <option value="">Todos os Status</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Aberto</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Em Andamento</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Concluído</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
            </select>

            <select name="type" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700">
                <option value="">Todos os Tipos</option>
                <option value="repair" {{ request('type') === 'repair' ? 'selected' : '' }}>Reparo / Conserto</option>
                <option value="inspection_entry" {{ request('type') === 'inspection_entry' ? 'selected' : '' }}>Vistoria Entrada</option>
                <option value="inspection_exit" {{ request('type') === 'inspection_exit' ? 'selected' : '' }}>Vistoria Saída</option>
                <option value="routine" {{ request('type') === 'routine' ? 'selected' : '' }}>Preventiva</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition-colors">
                Filtrar
            </button>

            @if(request()->hasAny(['search', 'status', 'type']))
                <a href="{{ route('maintenance.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                    Limpar
                </a>
            @endif
        </form>

        <!-- New Ticket Button -->
        <a href="{{ route('maintenance.create') }}" 
           class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-xs transition-colors whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
            </svg>
            Abrir Chamado / Vistoria
        </a>
    </div>

    <!-- Maintenance Table -->
    @if($maintenances->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200/80">
            <p class="text-sm font-semibold text-slate-700">Nenhum chamado de manutenção ou vistoria encontrado.</p>
            <div class="mt-4">
                <a href="{{ route('maintenance.create') }}" class="text-xs font-semibold text-brand-600 hover:underline">+ Abrir nova solicitação</a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                        <tr>
                            <th class="px-6 py-4">Título / Ocorrência</th>
                            <th class="px-6 py-4">Imóvel</th>
                            <th class="px-6 py-4">Data Agendada</th>
                            <th class="px-6 py-4">Custos (Est. / Real)</th>
                            <th class="px-6 py-4">Responsável Custo</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($maintenances as $mnt)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-900 block">{{ $mnt->title }}</span>
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                                        {{ $mnt->type_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('properties.show', $mnt->property) }}" class="font-semibold text-brand-600 hover:underline block">
                                        {{ $mnt->property->code }} - {{ $mnt->property->title }}
                                    </a>
                                    <span class="text-slate-400 text-[11px]">Prop: {{ $mnt->property->owner->name ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    {{ $mnt->scheduled_date ? $mnt->scheduled_date->format('d/m/Y') : 'Não agendado' }}
                                    @if($mnt->completed_date)
                                        <span class="block text-[11px] text-emerald-600">Concluído em {{ $mnt->completed_date->format('d/m/Y') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-800 block">
                                        {{ $mnt->actual_cost ? 'R$ ' . number_format($mnt->actual_cost, 2, ',', '.') : ($mnt->estimated_cost ? 'Est: R$ ' . number_format($mnt->estimated_cost, 2, ',', '.') : 'Gratuito / A avaliar') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-medium text-slate-700">
                                        {{ $mnt->paid_by_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($mnt->status === 'completed')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                            Concluído
                                        </span>
                                    @elseif($mnt->status === 'in_progress')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                            Em Andamento
                                        </span>
                                    @elseif($mnt->status === 'open')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200/60">
                                            Aberto
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                            Cancelado
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('maintenance.edit', $mnt) }}" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] rounded-lg transition-colors">
                                            Editar / Atualizar
                                        </a>

                                        <form method="POST" action="{{ route('maintenance.destroy', $mnt) }}" onsubmit="return confirm('Deseja excluir este chamado?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-rose-400 hover:text-rose-600">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pt-4">
            {{ $maintenances->links() }}
        </div>
    @endif

</div>
@endsection

