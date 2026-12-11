@extends('layouts.app')

@section('title', $owner->name)
@section('page_title', $owner->name)
@section('page_subtitle', 'Perfil do proprietário e carteira de imóveis')

@section('content')
<div class="space-y-8">

    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center font-bold text-sm">
                {{ substr($owner->name, 0, 2) }}
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">{{ $owner->name }}</h2>
                <p class="text-xs text-slate-500 font-mono">CPF/CNPJ: {{ $owner->document }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('properties.create') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                + Vincular Novo Imóvel
            </a>

            <a href="{{ route('owners.edit', $owner) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                Editar Cadastro
            </a>

            <form method="POST" action="{{ route('owners.destroy', $owner) }}" onsubmit="return confirm('Tem certeza que deseja excluir este proprietário?');">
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
        
        <!-- Coluna Esquerda: Imóveis do Proprietário -->
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="px-6 py-4.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Carteira de Imóveis</h3>
                        <p class="text-xs text-slate-500">Imóveis de propriedade de {{ $owner->name }}</p>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-brand-50 text-brand-700">
                        {{ $owner->properties->count() }} imóvel(is)
                    </span>
                </div>

                @if($owner->properties->isEmpty())
                    <div class="p-8 text-center text-slate-400 text-xs">
                        Este proprietário ainda não possui nenhum imóvel cadastrado.
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($owner->properties as $prop)
                            <div class="p-5 hover:bg-slate-50 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-slate-100 text-slate-800">
                                            {{ $prop->code }}
                                        </span>
                                        <a href="{{ route('properties.show', $prop) }}" class="font-bold text-sm text-slate-900 hover:text-brand-600">
                                            {{ $prop->title }}
                                        </a>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold 
                                            {{ $prop->isCondominium() ? 'bg-slate-100 text-slate-700' : ($prop->status === 'available' ? 'bg-emerald-50 text-emerald-700' : ($prop->status === 'rented' ? 'bg-brand-50 text-brand-700' : 'bg-amber-50 text-amber-700')) }}">
                                            {{ $prop->isCondominium() ? 'Grupo de unidades' : $prop->status_label }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $prop->neighborhood }}, {{ $prop->city }}/{{ $prop->state }}
                                        @if($prop->isCondominium())
                                            &bull; {{ $prop->units->count() }} unidade(s) vinculada(s)
                                        @else
                                            &bull; {{ $prop->bedrooms }} quartos &bull; {{ round($prop->area_sqm) }} m²
                                        @endif
                                    </p>
                                    @if($prop->activeContract)
                                        <p class="text-xs text-brand-700 font-medium mt-1">
                                            Alugado para: {{ $prop->activeContract->tenant->name ?? 'Inquilino' }} (R$ {{ number_format($prop->activeContract->rent_amount, 2, ',', '.') }}/mês)
                                        </p>
                                    @endif
                                </div>

                                <div class="text-right sm:self-center">
                                    <span class="text-xs text-slate-400 block">{{ $prop->isCondominium() ? 'Aluguel potencial das unidades' : 'Aluguel Base' }}</span>
                                    <span class="text-base font-black text-slate-900">
                                        R$ {{ number_format($prop->isCondominium() ? $prop->units->sum('suggested_rent') : $prop->suggested_rent, 2, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        <!-- Coluna Direita: Dados de Contato e Repasse -->
        <div class="space-y-6">
            
            <!-- Dados Bancários & PIX -->
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white rounded-2xl p-6 shadow-md">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-white/10">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Dados de Repasse (PIX / TED)</span>
                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 block">Chave PIX Cadastrada</span>
                        <span class="text-sm font-mono font-bold text-white">{{ $owner->pix_key ?: 'Não cadastrada' }}</span>
                    </div>

                    <div class="pt-2 border-t border-white/10 grid grid-cols-2 gap-2">
                        <div>
                            <span class="text-slate-400 block">Banco</span>
                            <span class="font-medium text-white">{{ $owner->bank_name ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Agência / Conta</span>
                            <span class="font-mono text-white">
                                {{ $owner->bank_agency ? "Ag: {$owner->bank_agency} / Cc: {$owner->bank_account}" : '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contatos e Endereço -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                    Contatos & Endereço
                </h3>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 block">E-mail</span>
                        <a href="mailto:{{ $owner->email }}" class="text-sm font-semibold text-brand-600 hover:underline">
                            {{ $owner->email }}
                        </a>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Telefone / WhatsApp</span>
                        <span class="text-sm font-semibold text-slate-800">{{ $owner->phone }}</span>
                    </div>
                    @if($owner->address)
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block">Endereço de Correspondência</span>
                            <span class="text-slate-700">
                                {{ $owner->address }}, {{ $owner->city }}/{{ $owner->state }} - CEP: {{ $owner->zip_code }}
                            </span>
                        </div>
                    @endif
                    @if($owner->notes)
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block">Observações</span>
                            <p class="text-slate-600 italic">{{ $owner->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
