@extends('layouts.app')

@section('title', 'Contratos de Locação')
@section('page_title', 'Contratos de Locação')
@section('page_subtitle', 'Gestão jurídica e financeira de contratos firmados')

@section('content')
<div class="space-y-6">

    <!-- Filters & Action Header -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row gap-4 justify-between items-center">
        
        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('contracts.index') }}" class="w-full md:w-auto flex-1 flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[220px]">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar por número, inquilino ou imóvel..." 
                       class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <select name="status" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700">
                <option value="">Todos os Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Ativo</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pendente</option>
                <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Finalizado</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition-colors">
                Filtrar
            </button>

            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('contracts.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                    Limpar
                </a>
            @endif
        </form>

        <!-- New Contract Button -->
        <a href="{{ route('contracts.create') }}" 
           class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-xs transition-colors whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
            </svg>
            Novo Contrato
        </a>
    </div>

    <!-- Contracts Table -->
    @if($contracts->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200/80">
            <p class="text-sm font-semibold text-slate-700">Nenhum contrato de locação encontrado.</p>
            <div class="mt-4">
                <a href="{{ route('contracts.create') }}" class="text-xs font-semibold text-brand-600 hover:underline">+ Criar novo contrato</a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                        <tr>
                            <th class="px-6 py-4">Contrato</th>
                            <th class="px-6 py-4">Imóvel</th>
                            <th class="px-6 py-4">Inquilino</th>
                            <th class="px-6 py-4">Vigência</th>
                            <th class="px-6 py-4">Valor Mensal</th>
                            <th class="px-6 py-4">Garantia</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($contracts as $contract)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('contracts.show', $contract) }}" class="font-bold font-mono text-slate-900 hover:text-brand-600">
                                        {{ $contract->contract_number }}
                                    </a>
                                    <span class="block text-[11px] text-slate-400">Venc. dia {{ $contract->due_day }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <a href="{{ route('properties.show', $contract->property) }}" class="font-semibold text-slate-800 hover:text-brand-600">
                                        {{ $contract->property->code }} &bull; {{ $contract->property->contract_property_name }}
                                    </a>
                                    <p class="text-slate-400 text-[11px]">Prop: {{ $contract->property->owner->name ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <a href="{{ route('tenants.show', $contract->tenant) }}" class="font-semibold text-slate-900 hover:underline">
                                        {{ $contract->tenant->name }}
                                    </a>
                                    <span class="block text-slate-400 text-[11px]">{{ $contract->tenant->phone }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="text-slate-800 font-medium">{{ $contract->start_date->format('d/m/Y') }}</span>
                                    <span class="text-slate-400 block text-[11px]">até {{ $contract->end_date->format('d/m/Y') }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="font-bold text-slate-900 text-sm">
                                        R$ {{ number_format($contract->total_monthly_amount, 2, ',', '.') }}
                                    </span>
                                    <span class="block text-slate-400 text-[11px]">Aluguel: R$ {{ number_format($contract->rent_amount, 2, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">
                                        {{ $contract->guarantee_type_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold 
                                        {{ $contract->status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : ($contract->status === 'finished' ? 'bg-slate-100 text-slate-600' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $contract->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('contracts.show', $contract) }}" class="px-3 py-1 bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold rounded-lg transition-colors">
                                            Gerenciar
                                        </a>
                                        <a href="{{ route('contracts.edit', $contract) }}" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100" title="Editar Termos">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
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
            {{ $contracts->links() }}
        </div>
    @endif

</div>
@endsection
