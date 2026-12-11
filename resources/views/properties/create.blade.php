@extends('layouts.app')

@section('title', 'Cadastrar Imóvel')
@section('page_title', 'Cadastrar Novo Imóvel')
@section('page_subtitle', 'Adicione um novo imóvel à carteira de locação')

@section('content')
<div class="max-w-4xl mx-auto"
     x-data="{
        type: {{ Js::from(old('type', 'apartment')) }},
        unitCount: {{ (int) old('unit_count', count($units)) }},
        units: {{ Js::from($units) }},
        syncUnits() {
            const count = Math.min(100, Math.max(1, Number(this.unitCount) || 1));
            this.unitCount = count;

            while (this.units.length < count) {
                const number = String(this.units.length + 1).padStart(2, '0');
                this.units.push({
                    label: `Apartamento ${number}`,
                    type: 'apartment',
                    bedrooms: 1,
                    bathrooms: 1,
                    parking_spaces: 0,
                    area_sqm: 50,
                    suggested_rent: '0.00',
                    condo_fee: '0.00',
                    iptu_fee: '0.00',
                });
            }

            this.units.splice(count);
        }
     }">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        
        <form method="POST" action="{{ route('properties.store') }}" class="space-y-6">
            @csrf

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
                            <option value="">Selecione o proprietário...</option>
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                    {{ $owner->name }} ({{ $owner->document }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Não encontrou? <a href="{{ route('owners.create') }}" target="_blank" class="text-brand-600 underline">Cadastre um proprietário aqui</a>.
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Código do Imóvel</label>
                        <input type="text" name="code" value="{{ old('code') }}" placeholder="Ex: IMO-101 (opcional)" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        <p class="text-[11px] text-slate-400 mt-1">Se vazio, gerado automaticamente.</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Título / Nome do Residencial/Condomínio *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Ex: Apartamento 3 Quartos ou Residencial Jardins"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo de Imóvel *</label>
                        <select name="type" x-model="type" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="apartment" {{ old('type') == 'apartment' ? 'selected' : '' }}>Apartamento</option>
                            <option value="house" {{ old('type') == 'house' ? 'selected' : '' }}>Casa</option>
                            <option value="commercial" {{ old('type') == 'commercial' ? 'selected' : '' }}>Comercial / Sala</option>
                            <option value="studio" {{ old('type') == 'studio' ? 'selected' : '' }}>Kitnet / Studio</option>
                            <option value="land" {{ old('type') == 'land' ? 'selected' : '' }}>Terreno</option>
                            <option value="condominium" {{ old('type') == 'condominium' ? 'selected' : '' }}>Residencial/Condomínio</option>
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
                        <input type="text" name="address" value="{{ old('address') }}" required placeholder="Ex: Av. Ville Roy"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Número *</label>
                        <input type="text" name="number" value="{{ old('number') }}" required placeholder="Ex: 1050" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Complemento</label>
                        <input type="text" name="complement" value="{{ old('complement') }}" placeholder="Ex: Apto 81, Bloco B" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bairro *</label>
                        <input type="text" name="neighborhood" value="{{ old('neighborhood') }}" required placeholder="Ex: Centro"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cidade *</label>
                        <input type="text" name="city" value="{{ old('city', 'Boa Vista') }}" required placeholder="Ex: Boa Vista"
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">UF *</label>
                            <input type="text" name="state" value="{{ old('state', 'RR') }}" required maxlength="2" placeholder="RR"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500 uppercase">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">CEP *</label>
                            <input type="text" name="zip_code" value="{{ old('zip_code') }}" required placeholder="69301-000" data-mask="cep" inputmode="numeric"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>
                </div>
            </div>

            <fieldset x-show="type !== 'condominium'" x-bind:disabled="type === 'condominium'" class="space-y-6">
            <!-- Seção 3: Características e Dimensões -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    3. Dimensões & Características
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Quartos *</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms', 1) }}" min="0" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Banheiros *</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms', 1) }}" min="0" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Vagas de Garagem *</label>
                        <input type="number" name="parking_spaces" value="{{ old('parking_spaces', 0) }}" min="0" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Área Útil (m²) *</label>
                        <input type="number" step="0.01" name="area_sqm" value="{{ old('area_sqm', 50) }}" min="0" required 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>
                </div>
            </div>
                </fieldset>

                <fieldset x-cloak x-show="type === 'condominium'" x-bind:disabled="type !== 'condominium'">
                <section class="space-y-6">
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                            Unidades do Residencial/Condomínio
                        </h3>

                        <div class="max-w-xs">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Quantidade de apartamentos ou casas *</label>
                            <input type="number" name="unit_count" x-model.number="unitCount" @input="syncUnits()" min="1" max="100" required
                                   class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                        </div>
                    </div>

                    <template x-for="(unit, index) in units" :key="index">
                        <div class="rounded-xl border border-slate-200 p-4 sm:p-5 space-y-4">
                            <h4 class="text-sm font-bold text-slate-800" x-text="`Unidade ${String(index + 1).padStart(2, '0')}`"></h4>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Identificação da unidade *</label>
                                    <input type="text" x-model="unit.label" :name="`units[${index}][label]`" required maxlength="100"
                                           class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tipo de unidade *</label>
                                    <select x-model="unit.type" :name="`units[${index}][type]`" required
                                            class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                        <option value="apartment">Apartamento</option>
                                        <option value="house">Casa</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Quartos *</label>
                                    <input type="number" x-model="unit.bedrooms" :name="`units[${index}][bedrooms]`" min="0" required
                                           class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Banheiros *</label>
                                    <input type="number" x-model="unit.bathrooms" :name="`units[${index}][bathrooms]`" min="0" required
                                           class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Vagas *</label>
                                    <input type="number" x-model="unit.parking_spaces" :name="`units[${index}][parking_spaces]`" min="0" required
                                           class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Área útil (m²) *</label>
                                    <input type="number" step="0.01" x-model="unit.area_sqm" :name="`units[${index}][area_sqm]`" min="0" required
                                           class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Aluguel sugerido (R$) *</label>
                                    <input type="number" step="0.01" x-model="unit.suggested_rent" :name="`units[${index}][suggested_rent]`" min="0" required
                                           class="w-full rounded-xl border-slate-200 text-sm font-bold text-slate-900 focus:ring-brand-500 focus:border-brand-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Condomínio (R$)</label>
                                    <input type="number" step="0.01" x-model="unit.condo_fee" :name="`units[${index}][condo_fee]`" min="0"
                                           class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">IPTU mensal (R$)</label>
                                    <input type="number" step="0.01" x-model="unit.iptu_fee" :name="`units[${index}][iptu_fee]`" min="0"
                                           class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                                </div>
                            </div>
                        </div>
                    </template>
                </section>
                </fieldset>

            <fieldset x-show="type !== 'condominium'" x-bind:disabled="type === 'condominium'">
            <!-- Seção 4: Valores e Status -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-500"></span>
                    4. Valores Financeiros & Status Inicial
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Aluguel Sugerido (R$) *</label>
                        <input type="number" step="0.01" name="suggested_rent" value="{{ old('suggested_rent') }}" required placeholder="2500.00" 
                               class="w-full rounded-xl border-slate-200 text-sm font-bold text-slate-900 focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Condomínio (R$)</label>
                        <input type="number" step="0.01" name="condo_fee" value="{{ old('condo_fee', '0.00') }}" placeholder="0.00" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">IPTU Mensal (R$)</label>
                        <input type="number" step="0.01" name="iptu_fee" value="{{ old('iptu_fee', '0.00') }}" placeholder="0.00" 
                               class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status do Imóvel *</label>
                        <select name="status" required class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Disponível</option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Em Manutenção</option>
                            <option value="rented" {{ old('status') == 'rented' ? 'selected' : '' }}>Alugado</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inativo</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Descrição e Observações</label>
                    <textarea name="description" rows="3" placeholder="Detalhes do imóvel, mobília inclusa, diferenciais..." 
                              class="w-full rounded-xl border-slate-200 text-sm focus:ring-brand-500 focus:border-brand-500">{{ old('description') }}</textarea>
                </div>
            </div>
            </fieldset>

            <!-- Botões -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('properties.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-xs hover:shadow transition-all">
                    Salvar Imóvel
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
