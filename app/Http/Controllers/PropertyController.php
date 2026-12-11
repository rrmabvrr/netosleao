<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\Property;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $query = Property::query()
            ->whereNull('parent_property_id')
            ->with(['owner', 'units']);

        if ($request->filled('status')) {
            $query->where(function (Builder $query) use ($request) {
                $query->where(function (Builder $query) use ($request) {
                    $query->where('type', '!=', 'condominium')
                        ->where('status', $request->status);
                })->orWhere(function (Builder $query) use ($request) {
                    $query->where('type', 'condominium')
                        ->whereHas('units', fn (Builder $units) => $units->where('status', $request->status));
                });
            });
        }

        if ($request->filled('type')) {
            if ($request->type === 'condominium') {
                $query->where('type', 'condominium');
            } else {
                $query->where(function (Builder $query) use ($request) {
                    $query->where(function (Builder $query) use ($request) {
                        $query->where('type', '!=', 'condominium')
                            ->where('type', $request->type);
                    })->orWhere(function (Builder $query) use ($request) {
                        $query->where('type', 'condominium')
                            ->whereHas('units', fn (Builder $units) => $units->where('type', $request->type));
                    });
                });
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function (Builder $query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('neighborhood', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhereHas('units', function (Builder $units) use ($search) {
                        $units->where('title', 'like', "%{$search}%")
                            ->orWhere('unit_label', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        $properties = $query->latest()->paginate(12)->withQueryString();

        return view('properties.index', compact('properties'));
    }

    public function create(): View
    {
        $owners = Owner::orderBy('name')->get();
        $units = old('units', [[
            'label' => 'Apartamento 01',
            'type' => 'apartment',
            'bedrooms' => 1,
            'bathrooms' => 1,
            'parking_spaces' => 0,
            'area_sqm' => 50,
            'suggested_rent' => '0.00',
            'condo_fee' => '0.00',
            'iptu_fee' => '0.00',
        ]]);

        return view('properties.create', compact('owners', 'units'));
    }

    public function store(Request $request): RedirectResponse
    {
        $isCondominium = $request->input('type') === 'condominium';
        $rules = [
            'owner_id' => 'required|exists:owners,id',
            'code' => 'nullable|string|max:50|unique:properties,code',
            'title' => 'required|string|max:255',
            'type' => 'required|in:apartment,house,commercial,studio,land,condominium',
            'address' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'complement' => 'nullable|string|max:100',
            'neighborhood' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'state' => 'required|string|size:2',
            'zip_code' => 'required|string|max:15',
        ];

        if ($isCondominium) {
            $rules += [
                'unit_count' => 'required|integer|min:1|max:100',
                'units' => 'required|array|min:1|max:100',
                'units.*.label' => 'required|string|max:100',
                'units.*.type' => 'required|in:apartment,house',
                'units.*.bedrooms' => 'required|integer|min:0',
                'units.*.bathrooms' => 'required|integer|min:0',
                'units.*.parking_spaces' => 'required|integer|min:0',
                'units.*.area_sqm' => 'required|numeric|min:0',
                'units.*.suggested_rent' => 'required|numeric|min:0',
                'units.*.condo_fee' => 'nullable|numeric|min:0',
                'units.*.iptu_fee' => 'nullable|numeric|min:0',
            ];
        } else {
            $rules += [
                'bedrooms' => 'required|integer|min:0',
                'bathrooms' => 'required|integer|min:0',
                'parking_spaces' => 'required|integer|min:0',
                'area_sqm' => 'required|numeric|min:0',
                'suggested_rent' => 'required|numeric|min:0',
                'condo_fee' => 'nullable|numeric|min:0',
                'iptu_fee' => 'nullable|numeric|min:0',
                'status' => 'required|in:available,rented,maintenance,inactive',
                'description' => 'nullable|string',
            ];
        }

        $validated = $request->validate($rules);

        if ($isCondominium && count($validated['units']) !== (int) $validated['unit_count']) {
            throw ValidationException::withMessages([
                'unit_count' => 'A quantidade informada deve corresponder ao número de unidades preenchidas.',
            ]);
        }

        $property = DB::transaction(function () use ($validated, $isCondominium): Property {
            if (! $isCondominium) {
                if (empty($validated['code'])) {
                    $validated['code'] = $this->generatePropertyCode();
                }

                return Property::create($validated);
            }

            $condominiumData = Arr::only($validated, [
                'owner_id',
                'code',
                'title',
                'address',
                'number',
                'complement',
                'neighborhood',
                'city',
                'state',
                'zip_code',
            ]);
            $condominiumData['type'] = 'condominium';
            $condominiumData['bedrooms'] = 0;
            $condominiumData['bathrooms'] = 0;
            $condominiumData['parking_spaces'] = 0;
            $condominiumData['area_sqm'] = 0;
            $condominiumData['suggested_rent'] = 0;
            $condominiumData['condo_fee'] = 0;
            $condominiumData['iptu_fee'] = 0;
            $condominiumData['status'] = 'available';
            $condominiumData['code'] ??= $this->generatePropertyCode();

            $condominium = Property::create($condominiumData);

            foreach ($validated['units'] as $unit) {
                $condominium->units()->create([
                    'owner_id' => $condominium->owner_id,
                    'code' => $this->generatePropertyCode(),
                    'title' => $unit['label'],
                    'unit_label' => $unit['label'],
                    'type' => $unit['type'],
                    'address' => $condominium->address,
                    'number' => $condominium->number,
                    'complement' => $condominium->complement,
                    'neighborhood' => $condominium->neighborhood,
                    'city' => $condominium->city,
                    'state' => $condominium->state,
                    'zip_code' => $condominium->zip_code,
                    'bedrooms' => $unit['bedrooms'],
                    'bathrooms' => $unit['bathrooms'],
                    'parking_spaces' => $unit['parking_spaces'],
                    'area_sqm' => $unit['area_sqm'],
                    'suggested_rent' => $unit['suggested_rent'],
                    'condo_fee' => $unit['condo_fee'] ?? 0,
                    'iptu_fee' => $unit['iptu_fee'] ?? 0,
                    'status' => 'available',
                ]);
            }

            return $condominium;
        });

        return redirect()->route('properties.show', $property)
            ->with('success', $isCondominium
                ? 'Residencial/Condomínio e unidades cadastrados com sucesso!'
                : 'Imóvel cadastrado com sucesso!');
    }

    public function show(Property $property): View
    {
        $property->load([
            'owner',
            'condominium',
            'units',
            'activeContract.tenant',
            'rentalContracts.tenant',
            'maintenanceRequests' => fn ($q) => $q->latest(),
        ]);

        return view('properties.show', compact('property'));
    }

    public function edit(Property $property): View
    {
        $owners = Owner::orderBy('name')->get();
        $property->load('condominium');

        return view('properties.edit', compact('property', 'owners'));
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        if ($property->isCondominium()) {
            $validated = $request->validate([
                'owner_id' => 'required|exists:owners,id',
                'code' => 'required|string|max:50|unique:properties,code,'.$property->id,
                'title' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'number' => 'required|string|max:20',
                'complement' => 'nullable|string|max:100',
                'neighborhood' => 'required|string|max:100',
                'city' => 'required|string|max:100',
                'state' => 'required|string|size:2',
                'zip_code' => 'required|string|max:15',
            ]);

            DB::transaction(function () use ($property, $validated): void {
                $property->update($validated);
                $property->units()->update(Arr::only($validated, [
                    'owner_id',
                    'address',
                    'number',
                    'complement',
                    'neighborhood',
                    'city',
                    'state',
                    'zip_code',
                ]));
            });

            return redirect()->route('properties.show', $property)
                ->with('success', 'Dados do Residencial/Condomínio atualizados com sucesso!');
        }

        $validated = $request->validate([
            'owner_id' => 'required|exists:owners,id',
            'code' => 'required|string|max:50|unique:properties,code,'.$property->id,
            'title' => 'required|string|max:255',
            'type' => 'required|in:apartment,house,commercial,studio,land',
            'unit_label' => 'nullable|string|max:100',
            'address' => 'required|string|max:255',
            'number' => 'required|string|max:20',
            'complement' => 'nullable|string|max:100',
            'neighborhood' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'state' => 'required|string|size:2',
            'zip_code' => 'required|string|max:15',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'parking_spaces' => 'required|integer|min:0',
            'area_sqm' => 'required|numeric|min:0',
            'suggested_rent' => 'required|numeric|min:0',
            'condo_fee' => 'nullable|numeric|min:0',
            'iptu_fee' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance,inactive',
            'description' => 'nullable|string',
        ]);

        $property->loadMissing('condominium');
        if ($property->condominium && filled($validated['unit_label'] ?? null)) {
            $validated['title'] = $validated['unit_label'];
        }

        $property->update($validated);

        return redirect()->route('properties.show', $property)
            ->with('success', 'Imóvel atualizado com sucesso!');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $hasActiveContracts = $property->rentalContracts()->where('status', 'active')->exists()
            || ($property->isCondominium() && $property->units()
                ->whereHas('rentalContracts', fn (Builder $contracts) => $contracts->where('status', 'active'))
                ->exists());

        if ($hasActiveContracts) {
            return back()->with('error', 'Não é possível excluir um imóvel com contrato de locação ativo.');
        }

        $property->delete();

        return redirect()->route('properties.index')
            ->with('success', 'Imóvel excluído com sucesso.');
    }

    private function generatePropertyCode(): string
    {
        $nextId = (Property::max('id') ?? 0) + 1;
        $code = sprintf('IMO-%03d', $nextId);

        while (Property::where('code', $code)->exists()) {
            $code = sprintf('IMO-%03d', ++$nextId);
        }

        return $code;
    }
}
