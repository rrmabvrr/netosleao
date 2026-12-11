@extends('layouts.app')

@section('title', 'Painel Geral')
@section('page_title', 'Painel de Controle')
@section('page_subtitle', 'Visão em tempo real da carteira imobiliária e faturamento')

@section('content')
<div class="space-y-8">

    <!-- KPI Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Card 1: Imóveis & Ocupação -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Imóveis & Ocupação</span>
                <span class="p-2.5 rounded-xl bg-brand-50 text-brand-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalProperties }}</span>
                <span class="text-xs font-semibold text-slate-500">imóveis totais</span>
            </div>
            <div class="mt-3">
                <div class="flex justify-between text-xs font-medium text-slate-600 mb-1">
                    <span>Taxa de Ocupação</span>
                    <span class="font-bold text-brand-700">{{ $occupancyRate }}%</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2">
                    <div class="bg-brand-600 h-2 rounded-full" style="width: {{ min($occupancyRate, 100) }}%"></div>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>{{ $rentedProperties }} alugados</span>
                <span class="text-emerald-600 font-semibold">{{ $availableProperties }} disponíveis</span>
            </div>
        </div>

        <!-- Card 2: Contratos Ativos -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Locações Vigentes</span>
                <span class="p-2.5 rounded-xl bg-slate-100 text-slate-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $activeContractsCount }}</span>
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Contratos Ativos</span>
            </div>
            <p class="mt-3 text-xs text-slate-500">Gestão contínua com geração automatizada de faturas e controle de garantias.</p>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('contracts.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800 flex items-center gap-1">
                    Ver todos contratos &rarr;
                </a>
            </div>
        </div>

        <!-- Card 3: Receita Bruta do Mês Atual -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Receita do Mês</span>
                <span class="p-2.5 rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <span class="text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight">R$ {{ number_format($receivedRevenue, 2, ',', '.') }}</span>
                <p class="text-xs text-slate-500 mt-1">de R$ {{ number_format($expectedRevenue, 2, ',', '.') }} faturados</p>
            </div>
            <div class="mt-3">
                @php
                    $recPercent = $expectedRevenue > 0 ? round(($receivedRevenue / $expectedRevenue) * 100, 1) : 0;
                @endphp
                <div class="w-full bg-slate-100 rounded-full h-2">
                    <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ min($recPercent, 100) }}%"></div>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Recebido: {{ $recPercent }}%</span>
                <a href="{{ route('invoices.index') }}" class="font-semibold text-brand-600 hover:text-brand-800">Faturas</a>
            </div>
        </div>

        <!-- Card 4: Comissão da Administradora -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Comissão da Adm</span>
                <span class="p-2.5 rounded-xl bg-brand-50 text-brand-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <span class="text-2xl lg:text-3xl font-extrabold text-brand-900 tracking-tight">R$ {{ number_format($agencyCommissions, 2, ',', '.') }}</span>
                <p class="text-xs text-brand-600 font-medium mt-1">Receita da Imobiliária no Mês</p>
            </div>
            <p class="mt-3 text-xs text-slate-500">Média de 8% a 10% retida sobre aluguéis administrados.</p>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <span class="text-xs font-semibold text-brand-700">Taxa média retida: ~10%</span>
            </div>
        </div>

    </div>

    @if($condominiums->isNotEmpty())
        <!-- Visão gerencial por Residencial/Condomínio -->
        <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
            <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-500"></span>
                        <h2 class="font-bold text-slate-800 text-sm">Carteira por Residencial / Condomínio</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Visão gerencial de ocupação, disponibilidade e receita contratada.</p>
                </div>
                <a href="{{ route('properties.index', ['type' => 'condominium']) }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">
                    Ver condomínios &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-5 divide-x divide-y lg:divide-y-0 divide-slate-100">
                <div class="p-5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Unidades</span>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $condominiumPortfolio['total'] }}</p>
                </div>
                <div class="p-5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Locadas</span>
                    <p class="mt-2 text-2xl font-extrabold text-emerald-600">{{ $condominiumPortfolio['rented'] }}</p>
                    <p class="text-xs text-slate-500">{{ number_format($condominiumPortfolio['occupancy_rate'], 1, ',', '.') }}% de ocupação</p>
                </div>
                <div class="p-5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Disponíveis</span>
                    <p class="mt-2 text-2xl font-extrabold text-brand-700">{{ $condominiumPortfolio['available'] }}</p>
                </div>
                <div class="p-5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Receita contratada</span>
                    <p class="mt-2 text-lg font-extrabold text-slate-900">R$ {{ number_format($condominiumPortfolio['contracted_rent'], 2, ',', '.') }}</p>
                </div>
                <div class="p-5 col-span-2 lg:col-span-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Receita potencial perdida</span>
                    <p class="mt-2 text-lg font-extrabold text-rose-600">R$ {{ number_format($condominiumPortfolio['vacancy_loss'], 2, ',', '.') }}</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach($condominiums as $condominium)
                    <div class="p-5 sm:p-6">
                        <div class="flex flex-col xl:flex-row xl:items-center gap-5">
                            <div class="xl:w-[28%] min-w-0">
                                <div class="flex items-start gap-3">
                                    <span class="p-2.5 rounded-xl bg-brand-50 text-brand-600 shrink-0">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <a href="{{ route('properties.show', $condominium['property']) }}" class="font-bold text-sm text-slate-900 hover:text-brand-600">
                                            {{ $condominium['property']->title }}
                                        </a>
                                        <p class="text-xs text-slate-500 mt-1 truncate">
                                            {{ $condominium['property']->neighborhood }}, {{ $condominium['property']->city }}/{{ $condominium['property']->state }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-1 grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div class="rounded-xl bg-slate-50 px-3 py-3">
                                    <span class="block text-[10px] font-bold uppercase text-slate-500">Unidades</span>
                                    <span class="mt-1 block text-lg font-extrabold text-slate-900">{{ $condominium['total_units'] }}</span>
                                </div>
                                <div class="rounded-xl bg-emerald-50 px-3 py-3">
                                    <span class="block text-[10px] font-bold uppercase text-emerald-700">Locadas</span>
                                    <span class="mt-1 block text-lg font-extrabold text-emerald-700">{{ $condominium['rented_units'] }}</span>
                                </div>
                                <div class="rounded-xl bg-brand-50 px-3 py-3">
                                    <span class="block text-[10px] font-bold uppercase text-brand-700">Disponíveis</span>
                                    <span class="mt-1 block text-lg font-extrabold text-brand-700">{{ $condominium['available_units'] }}</span>
                                </div>
                                <div class="rounded-xl bg-slate-50 px-3 py-3">
                                    <span class="block text-[10px] font-bold uppercase text-slate-500">Manutenção</span>
                                    <span class="mt-1 block text-lg font-extrabold text-slate-900">{{ $condominium['maintenance_units'] }}</span>
                                </div>
                            </div>

                            <div class="xl:w-[22%]">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="font-semibold text-slate-600">Taxa de ocupação</span>
                                    <span class="font-extrabold {{ $condominium['occupancy_rate'] >= 80 ? 'text-emerald-600' : ($condominium['occupancy_rate'] >= 50 ? 'text-amber-600' : 'text-rose-600') }}">
                                        {{ number_format($condominium['occupancy_rate'], 1, ',', '.') }}%
                                    </span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2">
                                    <div class="{{ $condominium['occupancy_rate'] >= 80 ? 'bg-emerald-500' : ($condominium['occupancy_rate'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }} h-2 rounded-full" style="width: {{ min($condominium['occupancy_rate'], 100) }}%"></div>
                                </div>
                                <div class="mt-3 flex items-end justify-between gap-3">
                                    <div>
                                        <span class="block text-[10px] text-slate-500">Receita contratada</span>
                                        <span class="text-sm font-bold text-slate-900">R$ {{ number_format($condominium['contracted_rent'], 2, ',', '.') }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-[10px] text-slate-500">Potencial</span>
                                        <span class="text-xs font-semibold text-slate-700">R$ {{ number_format($condominium['potential_rent'], 2, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Banner Alertas: Inadimplência e Repasses Pendentes -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        
        <!-- Alerta de Inadimplência -->
        <div class="bg-gradient-to-r from-rose-50 to-orange-50 border border-rose-200/80 rounded-2xl p-5 flex items-center justify-between">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-rose-100 text-rose-700 rounded-xl mt-0.5">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-rose-950">Inadimplência sob Monitoramento</h3>
                    <p class="text-2xl font-extrabold text-rose-700 mt-1">R$ {{ number_format($totalOverdueAmount, 2, ',', '.') }}</p>
                    <p class="text-xs text-rose-800/80 mt-0.5">{{ $overdueInvoices->count() }} fatura(s) vencida(s) aguardando regularização.</p>
                </div>
            </div>
            <div>
                <a href="{{ route('invoices.index', ['status' => 'overdue']) }}" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap">
                    Cobrar / Dar Baixa
                </a>
            </div>
        </div>

        <!-- Alerta de Repasses Pendentes -->
        <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border border-amber-200/80 rounded-2xl p-5 flex items-center justify-between">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-amber-100 text-amber-700 rounded-xl mt-0.5">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-amber-950">Repasses aos Proprietários Pendentes</h3>
                    <p class="text-2xl font-extrabold text-amber-700 mt-1">R$ {{ number_format($totalPendingPayoutAmount, 2, ',', '.') }}</p>
                    <p class="text-xs text-amber-800/80 mt-0.5">{{ $pendingPayouts->count() }} repasse(s) de aluguéis já recebidos prontos para envio.</p>
                </div>
            </div>
            <div>
                <a href="{{ route('invoices.index', ['payout_status' => 'pending']) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap">
                    Fazer Repasses
                </a>
            </div>
        </div>

    </div>

    <!-- Main Two-Column Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Coluna Esquerda: Próximos Vencimentos e Faturas em Atraso -->
        <div class="space-y-8">
            
            <!-- Faturas em Atraso -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="px-6 py-4.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        <h2 class="font-bold text-slate-800 text-sm">Faturas Vencidas (Inadimplência)</h2>
                    </div>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-rose-100 text-rose-700">
                        {{ $overdueInvoices->count() }} pendente(s)
                    </span>
                </div>

                @if($overdueInvoices->isEmpty())
                    <div class="p-8 text-center text-slate-400">
                        <svg class="w-10 h-10 mx-auto text-emerald-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm font-semibold text-slate-700">Nenhuma fatura em atraso!</p>
                        <p class="text-xs text-slate-500">Todos os inquilinos estão com os pagamentos em dia.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($overdueInvoices->take(5) as $inv)
                            <div class="p-4 hover:bg-slate-50 transition-colors flex items-center justify-between">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-xs text-slate-900">{{ $inv->rentalContract->tenant->name ?? 'Inquilino' }}</span>
                                        <span class="text-[11px] font-mono text-slate-500">#{{ $inv->invoice_number }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $inv->rentalContract->property->title ?? 'Imóvel' }} &bull; Venceu em {{ $inv->due_date->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-rose-600">R$ {{ number_format($inv->total_amount, 2, ',', '.') }}</p>
                                    <a href="{{ route('invoices.show', $inv) }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-800">
                                        Dar Baixa &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Próximos Vencimentos (15 dias) -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="px-6 py-4.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-500"></span>
                        <h2 class="font-bold text-slate-800 text-sm">Próximos Vencimentos (15 dias)</h2>
                    </div>
                    <a href="{{ route('invoices.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">Ver todas</a>
                </div>

                @if($upcomingInvoices->isEmpty())
                    <div class="p-8 text-center text-slate-400">
                        <p class="text-xs">Não há faturas com vencimento para os próximos 15 dias.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($upcomingInvoices as $inv)
                            <div class="p-4 hover:bg-slate-50 transition-colors flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-xs text-slate-900">{{ $inv->rentalContract->tenant->name ?? 'Inquilino' }}</span>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $inv->rentalContract->property->code ?? '' }} &bull; Ref: {{ $inv->formatted_reference_month }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-50 text-amber-700 mb-1">
                                        Vence {{ $inv->due_date->format('d/m/Y') }}
                                    </span>
                                    <p class="text-xs font-bold text-slate-800">R$ {{ number_format($inv->total_amount, 2, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        <!-- Coluna Direita: Contratos a Vencer & Manutenções -->
        <div class="space-y-8">
            
            <!-- Contratos Expirando em Breve (60 dias) -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="px-6 py-4.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <h2 class="font-bold text-slate-800 text-sm">Contratos a Vencer (60 dias)</h2>
                    </div>
                    <span class="text-xs text-slate-500">Renovação</span>
                </div>

                @if($expiringContracts->isEmpty())
                    <div class="p-8 text-center text-slate-400">
                        <p class="text-xs">Nenhum contrato expirando nos próximos 60 dias.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($expiringContracts as $contract)
                            <div class="p-4 hover:bg-slate-50 transition-colors flex items-center justify-between">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-xs text-slate-900">{{ $contract->contract_number }}</span>
                                        <span class="text-xs text-slate-600">{{ $contract->tenant->name ?? 'Inquilino' }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $contract->property->title ?? 'Imóvel' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-semibold text-rose-600">Término: {{ $contract->end_date->format('d/m/Y') }}</span>
                                    <p class="text-xs text-slate-400">{{ $contract->end_date->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Chamados de Manutenção e Vistorias Recentes -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="px-6 py-4.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>
                        <h2 class="font-bold text-slate-800 text-sm">Vistorias & Manutenção Recentes</h2>
                    </div>
                    <a href="{{ route('maintenance.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">Ver todas</a>
                </div>

                @if($recentMaintenance->isEmpty())
                    <div class="p-8 text-center text-slate-400">
                        <p class="text-xs">Nenhuma solicitação de manutenção aberta.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($recentMaintenance as $req)
                            <div class="p-4 hover:bg-slate-50 transition-colors flex items-center justify-between">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-xs text-slate-900">{{ $req->title }}</span>
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full 
                                            {{ $req->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : ($req->status === 'in_progress' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                            {{ $req->status_label }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $req->property->code }} &bull; {{ $req->type_label }} &bull; Pago por: {{ $req->paid_by_label }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-bold text-slate-800">
                                        {{ $req->estimated_cost ? 'R$ '.number_format($req->estimated_cost, 2, ',', '.') : 'A avaliar' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Atalhos Rápidos -->
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white rounded-2xl p-6 shadow-sm">
                <h3 class="text-sm font-bold tracking-tight mb-1">Ações Rápidas do Administrador</h3>
                <p class="text-xs text-slate-400 mb-4">Acesse rapidamente as principais rotinas imobiliárias.</p>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <a href="{{ route('properties.create') }}" class="p-3 rounded-xl bg-slate-800/80 hover:bg-slate-700 border border-slate-700/80 flex items-center gap-2 font-medium transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        + Cadastrar Imóvel
                    </a>
                    <a href="{{ route('contracts.create') }}" class="p-3 rounded-xl bg-slate-800/80 hover:bg-slate-700 border border-slate-700/80 flex items-center gap-2 font-medium transition-colors">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        + Novo Contrato
                    </a>
                    <a href="{{ route('tenants.create') }}" class="p-3 rounded-xl bg-slate-800/80 hover:bg-slate-700 border border-slate-700/80 flex items-center gap-2 font-medium transition-colors">
                        <svg class="w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        + Novo Inquilino
                    </a>
                    <a href="{{ route('maintenance.create') }}" class="p-3 rounded-xl bg-slate-800/80 hover:bg-slate-700 border border-slate-700/80 flex items-center gap-2 font-medium transition-colors">
                        <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        + Nova Vistoria
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

