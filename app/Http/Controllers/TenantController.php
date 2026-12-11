<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request): View
    {
        $query = Tenant::with(['activeContract.property']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('document', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('profession', 'like', "%{$search}%");
            });
        }

        $tenants = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('tenants.index', compact('tenants'));
    }

    public function create(): View
    {
        return view('tenants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:tenants,email',
            'phone' => 'required|string|max:25',
            'document' => 'required|string|max:20',
            'profession' => 'nullable|string|max:100',
            'monthly_income' => 'nullable|numeric|min:0',
            'emergency_contact' => 'nullable|string|max:100',
            'emergency_phone' => 'nullable|string|max:25',
            'notes' => 'nullable|string',
        ]);

        $tenant = Tenant::create($validated);

        return redirect()->route('tenants.show', $tenant)
            ->with('success', 'Inquilino cadastrado com sucesso!');
    }

    public function show(Tenant $tenant): View
    {
        $tenant->load([
            'rentalContracts.property',
            'rentalContracts.invoices' => fn ($q) => $q->latest()->limit(12),
        ]);

        return view('tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant): View
    {
        return view('tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:tenants,email,'.$tenant->id,
            'phone' => 'required|string|max:25',
            'document' => 'required|string|max:20',
            'profession' => 'nullable|string|max:100',
            'monthly_income' => 'nullable|numeric|min:0',
            'emergency_contact' => 'nullable|string|max:100',
            'emergency_phone' => 'nullable|string|max:25',
            'notes' => 'nullable|string',
        ]);

        $tenant->update($validated);

        return redirect()->route('tenants.show', $tenant)
            ->with('success', 'Dados do inquilino atualizados com sucesso!');
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        if ($tenant->rentalContracts()->where('status', 'active')->exists()) {
            return back()->with('error', 'Não é possível remover o inquilino pois ele possui contrato de locação ativo.');
        }

        $tenant->delete();

        return redirect()->route('tenants.index')
            ->with('success', 'Inquilino excluído com sucesso.');
    }
}
