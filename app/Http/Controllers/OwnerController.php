<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Owner::withCount([
            'properties' => fn ($properties) => $properties->whereNull('parent_property_id'),
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('document', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $owners = $query->orderBy('name')->paginate(12)->withQueryString();
        $hasOwner = Owner::query()->exists();

        return view('owners.index', compact('owners', 'hasOwner'));
    }

    public function create(): View|RedirectResponse
    {
        $owner = Owner::query()->first();

        if ($owner) {
            return redirect()->route('owners.edit', $owner);
        }

        return view('owners.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (Owner::query()->exists()) {
            return redirect()->route('owners.index')
                ->with('error', 'O sistema permite apenas um proprietário.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:owners,email',
            'phone' => 'required|string|max:25',
            'document' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|size:2',
            'zip_code' => 'nullable|string|max:15',
            'bank_name' => 'nullable|string|max:100',
            'bank_agency' => 'nullable|string|max:20',
            'bank_account' => 'nullable|string|max:30',
            'pix_key' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $owner = Owner::create($validated);

        return redirect()->route('owners.show', $owner)
            ->with('success', 'Proprietário cadastrado com sucesso!');
    }

    public function show(Owner $owner): View
    {
        $owner->load([
            'properties' => fn ($properties) => $properties
                ->whereNull('parent_property_id')
                ->with(['units', 'activeContract.tenant']),
        ]);

        return view('owners.show', compact('owner'));
    }

    public function edit(Owner $owner): View
    {
        return view('owners.edit', compact('owner'));
    }

    public function update(Request $request, Owner $owner): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:owners,email,'.$owner->id,
            'phone' => 'required|string|max:25',
            'document' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|size:2',
            'zip_code' => 'nullable|string|max:15',
            'bank_name' => 'nullable|string|max:100',
            'bank_agency' => 'nullable|string|max:20',
            'bank_account' => 'nullable|string|max:30',
            'pix_key' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $owner->update($validated);

        return redirect()->route('owners.show', $owner)
            ->with('success', 'Dados do proprietário atualizados com sucesso!');
    }

    public function destroy(Owner $owner): RedirectResponse
    {
        if ($owner->properties()->whereHas('rentalContracts', fn ($q) => $q->where('status', 'active'))->exists()) {
            return back()->with('error', 'Não é possível remover o proprietário pois existem contratos de locação ativos vinculados aos seus imóveis.');
        }

        $owner->delete();

        return redirect()->route('owners.index')
            ->with('success', 'Proprietário excluído com sucesso.');
    }
}
