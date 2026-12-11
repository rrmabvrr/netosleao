@extends('layouts.app')

@section('title', 'Imóveis')
@section('page_title', 'Gestão de Imóveis')
@section('page_subtitle', 'Catálogo completo de imóveis cadastrados para locação')

@section('content')
<div class="space-y-6">

    <!-- Filters & Actions Header -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row gap-4 justify-between items-center">
        
        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('properties.index') }}" class="w-full md:w-auto flex-1 flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[220px]">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Buscar por código, título, bairro ou cidade..." 
                       class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 focus:bg-white transition-all">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <select name="status" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700">
                <option value="">Todos os Status</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Disponível</option>
                <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Alugado</option>
                <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Em Manutenção</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inativo</option>
            </select>

            <select name="type" class="py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700">
                <option value="">Todos os Tipos</option>
                <option value="apartment" {{ request('type') === 'apartment' ? 'selected' : '' }}>Apartamento</option>
                <option value="house" {{ request('type') === 'house' ? 'selected' : '' }}>Casa</option>
                <option value="commercial" {{ request('type') === 'commercial' ? 'selected' : '' }}>Comercial</option>
                <option value="studio" {{ request('type') === 'studio' ? 'selected' : '' }}>Kitnet / Studio</option>
                <option value="land" {{ request('type') === 'land' ? 'selected' : '' }}>Terreno</option>
                <option value="condominium" {{ request('type') === 'condominium' ? 'selected' : '' }}>Residencial/Condomínio</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition-colors">
                Filtrar
            </button>

            @if(request()->hasAny(['search', 'status', 'type']))
                <a href="{{ route('properties.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                    Limpar
                </a>
            @endif
        </form>

        <!-- New Property Button -->
        <a href="{{ route('properties.create') }}" 
           class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-xs transition-colors whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
            </svg>
            Cadastrar Imóvel
        </a>
    </div>

    <!-- Properties Grid -->
    @if($properties->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200/80">
            <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <h3 class="text-base font-bold text-slate-800">Nenhum imóvel encontrado</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Não encontramos nenhum imóvel correspondente aos filtros aplicados.</p>
            <div class="mt-4">
                <a href="{{ route('properties.create') }}" class="text-xs font-semibold text-brand-600 hover:underline">+ Cadastrar novo imóvel</a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $property)
                <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col">
                    
                    <!-- Top Card Header -->
                    <div class="p-5 border-b border-slate-100 flex items-start justify-between">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-bold font-mono tracking-wider bg-slate-100 text-slate-700 mb-1.5">
                                {{ $property->code }}
                            </span>
                            <h3 class="text-base font-bold text-slate-900 leading-snug hover:text-brand-600">
                                <a href="{{ route('properties.show', $property) }}">{{ $property->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $property->neighborhood }}, {{ $property->city }}/{{ $property->state }}
                            </p>
                        </div>
                        
                        <div>
                            @if($property->isCondominium())
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                    {{ $property->units->count() }} unidade(s)
                                </span>
                            @elseif($property->status === 'available')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    Disponível
                                </span>
                            @elseif($property->status === 'rented')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200/60">
                                    Alugado
                                </span>
                            @elseif($property->status === 'maintenance')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                    Manutenção
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                    Inativo
                                </span>
                            @endif
                        </div>
                    </div>

                    @if($property->isCondominium())
                    <div class="px-5 py-3 bg-slate-50/70 border-b border-slate-100 space-y-2 text-xs">
                        @foreach($property->units as $unit)
                            <p class="text-slate-700">
                                <strong>{{ $unit->unit_label }}:</strong>
                                {{ $unit->bedrooms }} {{ $unit->bedrooms === 1 ? 'Quarto' : 'Quartos' }} /
                                {{ $unit->bathrooms }} {{ $unit->bathrooms === 1 ? 'Banheiro' : 'Banheiros' }} /
                                {{ $unit->parking_spaces }} {{ $unit->parking_spaces === 1 ? 'Vaga' : 'Vagas' }} /
                                {{ number_format($unit->area_sqm, 0, ',', '.') }} m² Área útil
                            </p>
                        @endforeach
                    </div>
                    @else
                    <!-- Specs Bar -->
                    <div class="px-5 py-3 bg-slate-50/70 border-b border-slate-100 grid grid-cols-4 text-center divide-x divide-slate-200/60 text-xs">
                        <div>
                            <span class="block font-bold text-slate-800">{{ $property->bedrooms }}</span>
                            <span class="text-[10px] text-slate-500">Quartos</span>
                        </div>
                        <div>
                            <span class="block font-bold text-slate-800">{{ $property->bathrooms }}</span>
                            <span class="text-[10px] text-slate-500">Banheiros</span>
                        </div>
                        <div>
                            <span class="block font-bold text-slate-800">{{ $property->parking_spaces }}</span>
                            <span class="text-[10px] text-slate-500">Vagas</span>
                        </div>
                        <div>
                            <span class="block font-bold text-slate-800">{{ round($property->area_sqm) }} m²</span>
                            <span class="text-[10px] text-slate-500">Área útil</span>
                        </div>
                    </div>
                    @endif

                    <!-- Body & Price -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            @if($property->isCondominium())
                                <div class="space-y-2">
                                    @foreach($property->units as $unit)
                                        <div class="border-b border-dashed border-slate-200 pb-2 last:border-0">
                                            <div class="flex items-baseline justify-between gap-2">
                                                <span class="text-xs font-semibold text-slate-700">{{ $unit->unit_label }} — Aluguel:</span>
                                                <span class="text-sm font-black text-slate-900 whitespace-nowrap">
                                                    R$ {{ number_format($unit->suggested_rent, 2, ',', '.') }}<span class="text-xs font-normal text-slate-500">/mês</span>
                                                </span>
                                            </div>
                                            <div class="text-[11px] text-slate-500 flex flex-wrap justify-between gap-x-3">
                                                <span>Condomínio: R$ {{ number_format($unit->condo_fee, 2, ',', '.') }}</span>
                                                <span>IPTU: R$ {{ number_format($unit->iptu_fee, 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                            <div class="flex items-baseline justify-between mb-2">
                                <span class="text-xs text-slate-500">Aluguel:</span>
                                <span class="text-lg font-black text-slate-900">R$ {{ number_format($property->suggested_rent, 2, ',', '.') }}<span class="text-xs font-normal text-slate-500">/mês</span></span>
                            </div>
                            <div class="text-[11px] text-slate-500 flex justify-between border-t border-dashed border-slate-200 pt-2">
                                <span>Condomínio: R$ {{ number_format($property->condo_fee, 2, ',', '.') }}</span>
                                <span>IPTU: R$ {{ number_format($property->iptu_fee, 2, ',', '.') }}</span>
                            </div>
                            @endif
                        </div>

                        <!-- Current Inquilino or Owner -->
                        <div class="mt-4 pt-3 border-t border-slate-100 text-xs flex items-center justify-between text-slate-600">
                            <span class="truncate">
                                <strong>Proprietário:</strong> {{ $property->owner->name ?? 'Não definido' }}
                            </span>
                        </div>
                    </div>

                    <!-- Card Actions Footer -->
                    <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs font-semibold">
                        <a href="{{ route('properties.show', $property) }}" class="text-slate-700 hover:text-brand-600">
                            Ver Detalhes
                        </a>

                        <div class="flex items-center gap-2">
                            @if(!$property->isCondominium() && $property->status === 'available')
                                <a href="{{ route('contracts.create', ['property_id' => $property->id]) }}" 
                                   class="px-3 py-1 bg-brand-600 text-white rounded-lg hover:bg-brand-700 transition-colors shadow-xs">
                                    Alugar
                                </a>
                            @endif
                            <a href="{{ route('properties.edit', $property) }}" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-200/60">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-4">
            {{ $properties->links() }}
        </div>
    @endif

</div>
@endsection
