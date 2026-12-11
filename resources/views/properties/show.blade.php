@extends('layouts.app')

@section('title', $property->title)
@section('page_title', $property->title)
@section('page_subtitle', $property->full_address)

@section('content')
<div class="space-y-8">

    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-lg font-mono text-sm font-bold bg-slate-100 text-slate-800">
                {{ $property->code }}
            </span>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full 
                {{ $property->isCondominium() ? 'bg-slate-100 text-slate-700' : ($property->status === 'available' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : ($property->status === 'rented' ? 'bg-brand-50 text-brand-700 border border-brand-200/60' : 'bg-amber-50 text-amber-700 border border-amber-200/60')) }}">
                {{ $property->isCondominium() ? $property->units->count().' unidade(s)' : $property->status_label }}
            </span>
            <span class="text-xs text-slate-500 font-medium">&bull; {{ $property->type_label }}</span>
        </div>

        <div class="flex items-center gap-2">
            @if(!$property->isCondominium() && $property->status === 'available')
                <a href="{{ route('contracts.create', ['property_id' => $property->id]) }}" 
                   class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                    + Iniciar Locação
                </a>
            @endif

            @if(!$property->isCondominium())
                <a href="{{ route('maintenance.create', ['property_id' => $property->id]) }}"
                   class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                    + Vistoria / Reparo
                </a>
            @endif

            <a href="{{ route('properties.edit', $property) }}" 
               class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                Editar
            </a>

            <form method="POST" action="{{ route('properties.destroy', $property) }}" onsubmit="return confirm('Tem certeza que deseja remover este imóvel?');">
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

    @if($property->condominium)
        <p class="text-sm text-slate-600">
            Residencial/Condomínio:
            <a href="{{ route('properties.show', $property->condominium) }}" class="font-semibold text-brand-600 hover:underline">
                {{ $property->condominium->title }}
            </a>
        </p>
    @endif

    @if($property->isCondominium())
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500">Unidades vinculadas</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $property->neighborhood }}, {{ $property->city }}/{{ $property->state }}</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-600">{{ $property->units->count() }} apartamento(s) ou casa(s)</span>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach($property->units as $unit)
                        <div class="py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div>
                                <a href="{{ route('properties.show', $unit) }}" class="font-bold text-sm text-slate-900 hover:text-brand-600">
                                    {{ $unit->unit_label }}
                                </a>
                                <p class="text-xs text-slate-600 mt-1">
                                    {{ $unit->bedrooms }} {{ $unit->bedrooms === 1 ? 'Quarto' : 'Quartos' }} /
                                    {{ $unit->bathrooms }} {{ $unit->bathrooms === 1 ? 'Banheiro' : 'Banheiros' }} /
                                    {{ $unit->parking_spaces }} {{ $unit->parking_spaces === 1 ? 'Vaga' : 'Vagas' }} /
                                    {{ number_format($unit->area_sqm, 0, ',', '.') }} m² Área útil
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    Aluguel: R$ {{ number_format($unit->suggested_rent, 2, ',', '.') }}/mês
                                    &bull; Condomínio: R$ {{ number_format($unit->condo_fee, 2, ',', '.') }}
                                    &bull; IPTU: R$ {{ number_format($unit->iptu_fee, 2, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-semibold text-slate-600">{{ $unit->status_label }}</span>
                                @if($unit->status === 'available')
                                    <a href="{{ route('contracts.create', ['property_id' => $unit->id]) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                                        Criar contrato
                                    </a>
                                @endif
                                <a href="{{ route('properties.edit', $unit) }}" class="text-xs font-semibold text-slate-600 hover:text-brand-700">
                                    Editar unidade
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-3">Proprietário</h3>
                <a href="{{ route('owners.show', $property->owner) }}" class="text-sm font-bold text-brand-600 hover:underline">
                    {{ $property->owner->name }}
                </a>
            </div>
        </div>
    @else
    <!-- Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Coluna Esquerda: Especificações e Descrição -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Cards de Especificações -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                    Especificações do Imóvel
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-2xl font-black text-slate-900">{{ $property->bedrooms }}</span>
                        <span class="block text-xs font-medium text-slate-500 mt-1">Dormitórios</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-2xl font-black text-slate-900">{{ $property->bathrooms }}</span>
                        <span class="block text-xs font-medium text-slate-500 mt-1">Banheiros</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-2xl font-black text-slate-900">{{ $property->parking_spaces }}</span>
                        <span class="block text-xs font-medium text-slate-500 mt-1">Vagas Garagem</span>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl">
                        <span class="text-2xl font-black text-slate-900">{{ round($property->area_sqm) }} m²</span>
                        <span class="block text-xs font-medium text-slate-500 mt-1">Área Privativa</span>
                    </div>
                </div>

                @if($property->description)
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <h4 class="text-xs font-bold uppercase text-slate-400 mb-2">Descrição & Diferenciais</h4>
                        <p class="text-sm text-slate-700 leading-relaxed">{{ $property->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Contrato Ativo Atual (se houver) -->
            @if($property->activeContract)
                <div class="bg-gradient-to-r from-brand-900 to-slate-900 text-white rounded-2xl p-6 shadow-md">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-white/10">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-300">Contrato Vigente</span>
                        </div>
                        <span class="font-mono text-xs text-white/80">{{ $property->activeContract->contract_number }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <span class="text-xs text-slate-400 block">Locatário / Inquilino</span>
                            <a href="{{ route('tenants.show', $property->activeContract->tenant) }}" class="text-base font-bold text-white hover:underline">
                                {{ $property->activeContract->tenant->name ?? 'Inquilino' }}
                            </a>
                            <p class="text-xs text-slate-400">{{ $property->activeContract->tenant->phone ?? '' }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Vigência</span>
                            <span class="text-sm font-semibold text-white">
                                {{ $property->activeContract->start_date->format('d/m/Y') }} até {{ $property->activeContract->end_date->format('d/m/Y') }}
                            </span>
                            <p class="text-xs text-slate-400">Vencimento todo dia {{ $property->activeContract->due_day }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Aluguel Contratual</span>
                            <span class="text-lg font-black text-white">
                                R$ {{ number_format($property->activeContract->total_monthly_amount, 2, ',', '.') }}
                            </span>
                            <p class="text-xs text-slate-400">Pacote mensal total</p>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-white/10 flex justify-end">
                        <a href="{{ route('contracts.show', $property->activeContract) }}" class="px-4 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition-colors">
                            Abrir Gestão do Contrato &rarr;
                        </a>
                    </div>
                </div>
            @endif

            <!-- Histórico de Contratos -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">Histórico de Locações do Imóvel</h3>
                    <span class="text-xs text-slate-500">{{ $property->rentalContracts->count() }} contrato(s)</span>
                </div>

                @if($property->rentalContracts->isEmpty())
                    <div class="p-6 text-center text-slate-400 text-xs">
                        Nenhum contrato registrado para este imóvel até o momento.
                    </div>
                @else
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($property->rentalContracts as $ctr)
                            <div class="p-4 flex items-center justify-between hover:bg-slate-50">
                                <div>
                                    <span class="font-bold font-mono text-slate-800">{{ $ctr->contract_number }}</span>
                                    <span class="text-slate-500 ml-2">Locatário: {{ $ctr->tenant->name ?? 'N/D' }}</span>
                                    <p class="text-slate-400 mt-0.5">
                                        {{ $ctr->start_date->format('d/m/Y') }} a {{ $ctr->end_date->format('d/m/Y') }} &bull; R$ {{ number_format($ctr->rent_amount, 2, ',', '.') }}/mês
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

            <!-- Histórico de Manutenções e Vistorias -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">Vistorias & Ocorrências de Manutenção</h3>
                    <a href="{{ route('maintenance.create', ['property_id' => $property->id]) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                        + Nova Vistoria
                    </a>
                </div>

                @if($property->maintenanceRequests->isEmpty())
                    <div class="p-6 text-center text-slate-400 text-xs">
                        Nenhuma ocorrência ou vistoria registrada para este imóvel.
                    </div>
                @else
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($property->maintenanceRequests as $mnt)
                            <div class="p-4 flex items-center justify-between hover:bg-slate-50">
                                <div>
                                    <span class="font-bold text-slate-900">{{ $mnt->title }}</span>
                                    <span class="text-slate-500 ml-2">({{ $mnt->type_label }})</span>
                                    <p class="text-slate-500 mt-0.5">{{ Str::limit($mnt->description, 70) }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                        {{ $mnt->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $mnt->status_label }}
                                    </span>
                                    <p class="text-[11px] text-slate-500 mt-1">
                                        {{ $mnt->scheduled_date ? $mnt->scheduled_date->format('d/m/Y') : '' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Coluna Direita: Valores & Proprietário -->
        <div class="space-y-6">
            
            <!-- Card Financeiro -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                    Composição de Valores
                </h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Aluguel Sugerido:</span>
                        <span class="font-bold text-slate-900">R$ {{ number_format($property->suggested_rent, 2, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500">Taxa de Condomínio:</span>
                        <span class="font-medium text-slate-700">R$ {{ number_format($property->condo_fee, 2, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500">IPTU Mensal:</span>
                        <span class="font-medium text-slate-700">R$ {{ number_format($property->iptu_fee, 2, ',', '.') }}</span>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex justify-between items-center">
                        <span class="font-bold text-slate-800">Pacote Total Estimado:</span>
                        <span class="text-lg font-black text-brand-700">
                            R$ {{ number_format($property->suggested_rent + $property->condo_fee + $property->iptu_fee, 2, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card do Proprietário -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                    <span>Proprietário</span>
                    <a href="{{ route('owners.show', $property->owner) }}" class="text-xs font-semibold text-brand-600 hover:underline">Ver Perfil</a>
                </h3>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-slate-400 block">Nome Completo</span>
                        <span class="text-sm font-bold text-slate-900">{{ $property->owner->name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">CPF / CNPJ</span>
                        <span class="font-mono text-slate-700">{{ $property->owner->document }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Contatos</span>
                        <span class="text-slate-700 block">{{ $property->owner->email }}</span>
                        <span class="text-slate-700 block">{{ $property->owner->phone }}</span>
                    </div>
                    @if($property->owner->pix_key)
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block">Chave PIX Cadastrada</span>
                            <span class="font-mono text-slate-800 font-semibold">{{ $property->owner->pix_key }}</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

    @endif

</div>
@endsection
