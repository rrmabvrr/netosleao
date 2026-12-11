<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Property;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = MaintenanceRequest::with(['property', 'rentalContract.tenant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('property', fn ($p) => $p->where('title', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
            });
        }

        $maintenances = $query->latest()->paginate(12)->withQueryString();

        return view('maintenance.index', compact('maintenances'));
    }

    public function create(Request $request): View
    {
        $preselectedPropertyId = $request->get('property_id');
        $properties = Property::with('activeContract')->orderBy('title')->get();

        return view('maintenance.create', compact('properties', 'preselectedPropertyId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:repair,inspection_entry,inspection_exit,routine',
            'description' => 'required|string',
            'estimated_cost' => 'nullable|numeric|min:0',
            'paid_by' => 'required|in:owner,tenant,agency',
            'status' => 'required|in:open,in_progress,completed,cancelled',
            'scheduled_date' => 'nullable|date',
        ]);

        $property = Property::findOrFail($validated['property_id']);
        $validated['rental_contract_id'] = $property->activeContract?->id;

        $maintenance = MaintenanceRequest::create($validated);

        return redirect()->route('maintenance.index')
            ->with('success', 'Chamado de manutenção/vistoria cadastrado com sucesso!');
    }

    public function edit(MaintenanceRequest $maintenance): View
    {
        $properties = Property::orderBy('title')->get();

        return view('maintenance.edit', compact('maintenance', 'properties'));
    }

    public function update(Request $request, MaintenanceRequest $maintenance): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:repair,inspection_entry,inspection_exit,routine',
            'description' => 'required|string',
            'estimated_cost' => 'nullable|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'paid_by' => 'required|in:owner,tenant,agency',
            'status' => 'required|in:open,in_progress,completed,cancelled',
            'scheduled_date' => 'nullable|date',
            'completed_date' => 'nullable|date',
        ]);

        // Se marcado como concluído e não informou data de conclusão, preencher com hoje
        if ($validated['status'] === 'completed' && empty($validated['completed_date'])) {
            $validated['completed_date'] = now()->format('Y-m-d');
        }

        $maintenance->update($validated);

        return redirect()->route('maintenance.index')
            ->with('success', 'Chamado de manutenção atualizado com sucesso!');
    }

    public function destroy(MaintenanceRequest $maintenance): RedirectResponse
    {
        $maintenance->delete();

        return redirect()->route('maintenance.index')
            ->with('success', 'Chamado removido com sucesso.');
    }
}
