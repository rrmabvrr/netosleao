@extends('layouts.app')

@section('title', $tenant->name)
@section('page_title', $tenant->name)
@section('page_subtitle', 'Perfil do locatário e histórico de contratos e faturas')

@section('content')
<div class="space-y-8">

    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-sm">
                {{ substr($tenant->name, 0, 2) }}
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">{{ $tenant->name }}</h2>
                <p class="text-xs text-slate-500 font-mono">CPF/CNPJ: {{ $tenant->document }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('contracts.create') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                + Novo Contrato de Locação
            </a>

            <a href="{{ route('tenants.edit', $tenant) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                Editar Cadastro
            </a>

            <form method="POST" action="{{ route('tenants.destroy', $tenant) }}" onsubmit="return confirm('Tem certeza que deseja excluir este inquilino?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Coluna Esquerda: Contrato Ativo e Faturas -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Contrato Ativo Atual -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                    Locação Ativa Atual
                </h3>

                @if($tenant->activeContract)
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/60 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <span class="font-mono text-xs font-bold text-brand-700">{{ $tenant->activeContract->contract_number }}</span>
                            <h4 class="font-bold text-sm text-slate-900 mt-0.5">
                                <a href="{{ route('properties.show', $tenant->activeContract->property) }}" class="hover:underline">
                                    {{ $tenant->activeContract->property->title }} ({{ $tenant->activeContract->property->code }})
                                </a>
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $tenant->activeContract->start_date->format('d/m/Y') }} a {{ $tenant->activeContract->end_date->format('d/m/Y') }} &bull; Vencimento todo dia {{ $tenant->activeContract->due_day }}
                            </p>
                        </div>
                        <div class="text-right sm:self-center">
                            <span class="text-xs text-slate-400 block">Mensalidade</span>
                            <span class="text-lg font-black text-slate-900">
                                R$ {{ number_format($tenant->activeContract->total_monthly_amount, 2, ',', '.') }}
                            </span>
                            <a href="{{ route('contracts.show', $tenant->activeContract) }}" class="block text-xs font-bold text-brand-600 hover:underline mt-1">
                                Gerenciar Contrato &rarr;
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-6 text-center text-slate-400 text-xs">
                        Este inquilino não possui nenhum contrato ativo no momento.
                        <div class="mt-2">
                            <a href="{{ route('contracts.create') }}" class="font-bold text-brand-600 hover:underline">+ Iniciar Contrato</a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Histórico de Contratos Anteriores -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">Todos os Contratos Registrados</h3>
                    <span class="text-xs text-slate-500">{{ $tenant->rentalContracts->count() }} contrato(s)</span>
                </div>

                @if($tenant->rentalContracts->isEmpty())
                    <div class="p-6 text-center text-slate-400 text-xs">
                        Nenhum contrato no histórico.
                    </div>
                @else
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($tenant->rentalContracts as $ctr)
                            <div class="p-4 flex items-center justify-between hover:bg-slate-50">
                                <div>
                                    <span class="font-bold font-mono text-slate-800">{{ $ctr->contract_number }}</span>
                                    <span class="text-slate-600 ml-2">{{ $ctr->property->title ?? 'Imóvel' }}</span>
                                    <p class="text-slate-400 mt-0.5">
                                        {{ $ctr->start_date->format('d/m/Y') }} a {{ $ctr->end_date->format('d/m/Y') }} &bull; R$ {{ number_format($ctr->total_monthly_amount, 2, ',', '.') }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                        {{ $ctr->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $ctr->status_label }}
                                    </span>
                                    <a href="{{ route('contracts.show', $ctr) }}" class="font-semibold text-brand-600 hover:text-brand-800">Ver &rarr;</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        <!-- Coluna Direita: Dados Pessoais e Renda -->
        <div class="space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                    Dados Cadastrais & Contato
                </h3>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 block">E-mail</span>
                        <a href="mailto:{{ $tenant->email }}" class="text-sm font-semibold text-brand-600 hover:underline">
                            {{ $tenant->email }}
                        </a>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Telefone / WhatsApp</span>
                        <span class="text-sm font-semibold text-slate-800">{{ $tenant->phone }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Profissão / Ocupação</span>
                        <span class="text-slate-800 font-medium">{{ $tenant->profession ?: 'Não informada' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Renda Mensal Comprovada</span>
                        <span class="text-sm font-bold text-emerald-700">
                            {{ $tenant->monthly_income ? 'R$ ' . number_format($tenant->monthly_income, 2, ',', '.') : 'Não informada' }}
                        </span>
                    </div>
                    @if($tenant->emergency_contact)
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block">Contato de Emergência</span>
                            <span class="text-slate-800 font-medium">{{ $tenant->emergency_contact }}</span>
                            <span class="text-slate-500 block">{{ $tenant->emergency_phone }}</span>
                        </div>
                    @endif
                    @if($tenant->notes)
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block">Observações</span>
                            <p class="text-slate-600 italic">{{ $tenant->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

