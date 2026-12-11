@extends('layouts.app')

@section('title', 'Inquilinos')
@section('page_title', 'Inquilinos / Locatários')
@section('page_subtitle', 'Cadastro de locatários e histórico financeiro')

@section('content')
<div class="space-y-6">

    <!-- Filters & Action Header -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row gap-4 justify-between items-center">
        
        <!-- Search Form -->
        <form method="GET" action="{{ route('tenants.index') }}" class="w-full md:w-auto flex-1 flex items-center gap-3">
            <div class="relative flex-1 max-w-md">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar por nome, CPF/CNPJ, e-mail, telefone..." 
                       class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition-colors">
                Buscar
            </button>

            @if(request('search'))
                <a href="{{ route('tenants.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                    Limpar
                </a>
            @endif
        </form>

        <!-- New Tenant Button -->
        <a href="{{ route('tenants.create') }}" 
           class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-xs transition-colors whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            Novo Inquilino
        </a>
    </div>

    <!-- Tenants Table -->
    @if($tenants->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200/80">
            <p class="text-sm font-semibold text-slate-700">Nenhum inquilino encontrado.</p>
            <div class="mt-4">
                <a href="{{ route('tenants.create') }}" class="text-xs font-semibold text-brand-600 hover:underline">+ Cadastrar novo inquilino</a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                        <tr>
                            <th class="px-6 py-4">Inquilino</th>
                            <th class="px-6 py-4">Documento / Profissão</th>
                            <th class="px-6 py-4">Contatos</th>
                            <th class="px-6 py-4">Imóvel Alugado Atual</th>
                            <th class="px-6 py-4">Renda Mensal</th>
                            <th class="px-6 py-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($tenants as $tenant)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('tenants.show', $tenant) }}" class="font-bold text-slate-900 hover:text-brand-600">
                                        {{ $tenant->name }}
                                    </a>
                                    <p class="text-xs text-slate-400">{{ $tenant->email }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="font-mono text-slate-700 block">{{ $tenant->document }}</span>
                                    <span class="text-slate-400">{{ $tenant->profession ?: '-' }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="font-medium text-slate-800 block">{{ $tenant->phone }}</span>
                                    @if($tenant->emergency_contact)
                                        <span class="text-slate-400 text-[11px]">Emergência: {{ $tenant->emergency_contact }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    @if($tenant->activeContract)
                                        <a href="{{ route('properties.show', $tenant->activeContract->property) }}" class="font-semibold text-brand-600 hover:underline">
                                            {{ $tenant->activeContract->property->code }} - {{ $tenant->activeContract->property->title }}
                                        </a>
                                        <span class="block text-slate-400 text-[11px]">Venc. dia {{ $tenant->activeContract->due_day }}</span>
                                    @else
                                        <span class="text-slate-400 italic">Sem contrato ativo</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-slate-800">
                                    {{ $tenant->monthly_income ? 'R$ ' . number_format($tenant->monthly_income, 2, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('tenants.show', $tenant) }}" class="p-1.5 text-slate-500 hover:text-brand-600 rounded-lg hover:bg-slate-100" title="Ver Detalhes">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('tenants.edit', $tenant) }}" class="p-1.5 text-slate-500 hover:text-brand-600 rounded-lg hover:bg-slate-100" title="Editar">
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
            {{ $tenants->links() }}
        </div>
    @endif

</div>
@endsection

