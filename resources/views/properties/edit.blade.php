@extends('layouts.app')

@section('title', 'Editar Imóvel ' . $property->code)
@section('page_title', 'Editar Imóvel')
@section('page_subtitle', 'Atualize os dados e valores do imóvel')

@section('content')
@if($property->isCondominium())
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        <form method="POST" action="{{ route('properties.update', $property) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                    Dados do Residencial/Condomínio
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Proprietário *</label>
                        <select name="owner_id" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}" {{ old('owner_id', $property->owner_id) == $owner->id ? 'selected' : '' }}>
                                    {{ $owner->name }} ({{ $owner->document }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Código *</label>
                        <input type="text" name="code" value="{{ old('code', $property->code) }}" required
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nome do Residencial/Condomínio *</label>
                        <input type="text" name="title" value="{{ old('title', $property->title) }}" required
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100">
                    Endereço compartilhado pelas unidades
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Logradouro / Rua *</label>
                        <input type="text" name="address" value="{{ old('address', $property->address) }}" required
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Número *</label>
                        <input type="text" name="number" value="{{ old('number', $property->number) }}" required
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Complemento</label>
                        <input type="text" name="complement" value="{{ old('complement', $property->complement) }}"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bairro *</label>
                        <input type="text" name="neighborhood" value="{{ old('neighborhood', $property->neighborhood) }}" required
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cidade *</label>
                        <input type="text" name="city" value="{{ old('city', $property->city) }}" required
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">UF *</label>
                            <input type="text" name="state" value="{{ old('state', $property->state) }}" required maxlength="2"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 uppercase">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">CEP *</label>
                            <input type="text" name="zip_code" value="{{ old('zip_code', $property->zip_code) }}" required data-mask="cep" inputmode="numeric"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-800">{{ $property->units->count() }} unidade(s) vinculada(s)</p>
                <p class="text-xs text-slate-500 mt-1">Edite quartos, vagas, valores e situação em cada unidade individualmente.</p>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('properties.show', $property) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-xs">
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</div>
@else
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('properties.update', $property) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Seção 1: Proprietário e Identificação -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    1. Informações Básicas & Proprietário
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Proprietário do Imóvel *</label>
                        <select name="owner_id" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}" {{ old('owner_id', $property->owner_id) == $owner->id ? 'selected' : '' }}>
                                    {{ $owner->name }} ({{ $owner->document }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Código do Imóvel *</label>
                        <input type="text" name="code" value="{{ old('code', $property->code) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="md:col-span-2">
                        @if($property->condominium)
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Identificação da unidade *</label>
                            <input type="text" name="unit_label" value="{{ old('unit_label', $property->unit_label) }}" required maxlength="100"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <input type="hidden" name="title" value="{{ old('title', $property->title) }}">
                        @else
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Título de Apresentação *</label>
                            <input type="text" name="title" value="{{ old('title', $property->title) }}" required
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo de Imóvel *</label>
                        <select name="type" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="apartment" {{ old('type', $property->type) == 'apartment' ? 'selected' : '' }}>Apartamento</option>
                            <option value="house" {{ old('type', $property->type) == 'house' ? 'selected' : '' }}>Casa</option>
                            <option value="commercial" {{ old('type', $property->type) == 'commercial' ? 'selected' : '' }}>Comercial / Sala</option>
                            <option value="studio" {{ old('type', $property->type) == 'studio' ? 'selected' : '' }}>Kitnet / Studio</option>
                            <option value="land" {{ old('type', $property->type) == 'land' ? 'selected' : '' }}>Terreno</option>
                        </select>
                    </div>

                </div>
            </div>

            <!-- Seção 2: Localização -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    2. Endereço e Localização
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Logradouro / Rua *</label>
                        <input type="text" name="address" value="{{ old('address', $property->address) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Número *</label>
                        <input type="text" name="number" value="{{ old('number', $property->number) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Complemento</label>
                        <input type="text" name="complement" value="{{ old('complement', $property->complement) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bairro *</label>
                        <input type="text" name="neighborhood" value="{{ old('neighborhood', $property->neighborhood) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cidade *</label>
                        <input type="text" name="city" value="{{ old('city', $property->city) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">UF *</label>
                            <input type="text" name="state" value="{{ old('state', $property->state) }}" required maxlength="2" 
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 uppercase">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">CEP *</label>
                            <input type="text" name="zip_code" value="{{ old('zip_code', $property->zip_code) }}" required data-mask="cep" inputmode="numeric"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção 3: Dimensões -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    3. Dimensões & Características
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Quartos *</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" min="0" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Banheiros *</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" min="0" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Vagas Garagem *</label>
                        <input type="number" name="parking_spaces" value="{{ old('parking_spaces', $property->parking_spaces) }}" min="0" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Área Útil (m²) *</label>
                        <input type="number" step="0.01" name="area_sqm" value="{{ old('area_sqm', $property->area_sqm) }}" min="0" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>

            <!-- Seção 4: Valores & Status -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    4. Valores Financeiros & Status
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Aluguel Sugerido (R$) *</label>
                        <input type="number" step="0.01" name="suggested_rent" value="{{ old('suggested_rent', $property->suggested_rent) }}" required 
                               class="w-full rounded-xl border-slate-200 text-sm font-bold text-slate-900 focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Condomínio (R$)</label>
                        <input type="number" step="0.01" name="condo_fee" value="{{ old('condo_fee', $property->condo_fee) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">IPTU Mensal (R$)</label>
                        <input type="number" step="0.01" name="iptu_fee" value="{{ old('iptu_fee', $property->iptu_fee) }}" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status do Imóvel *</label>
                        <select name="status" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Disponível</option>
                            <option value="rented" {{ old('status', $property->status) == 'rented' ? 'selected' : '' }}>Alugado</option>
                            <option value="maintenance" {{ old('status', $property->status) == 'maintenance' ? 'selected' : '' }}>Em Manutenção</option>
                            <option value="inactive" {{ old('status', $property->status) == 'inactive' ? 'selected' : '' }}>Inativo</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Descrição e Observações</label>
                    <textarea name="description" rows="3" 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('description', $property->description) }}</textarea>
                </div>
            </div>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('properties.show', $property) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-xs hover:shadow transition-all">
                    Salvar Alterações
                </button>
            </div>

        </form>

    </div>
</div>
@endif
@endsection
