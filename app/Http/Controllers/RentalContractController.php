<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\RentalContract;
use App\Models\Tenant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class RentalContractController extends Controller
{
    public function index(Request $request): View
    {
        $query = RentalContract::with(['property.owner', 'property.condominium', 'tenant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('contract_number', 'like', "%{$search}%")
                    ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('property', fn ($p) => $p->where('title', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhereHas('condominium', fn ($condominium) => $condominium->where('title', 'like', "%{$search}%")));
            });
        }

        $contracts = $query->latest()->paginate(12)->withQueryString();

        return view('contracts.index', compact('contracts'));
    }

    public function create(Request $request): View
    {
        // Imóveis disponíveis ou o imóvel pré-selecionado na query string
        $preselectedPropertyId = $request->get('property_id');
        $availableProperties = Property::with('condominium')
            ->where('type', '!=', 'condominium')
            ->where(function ($query) use ($preselectedPropertyId) {
                $query->where('status', 'available')
                    ->when($preselectedPropertyId, fn ($query) => $query->orWhere('id', $preselectedPropertyId));
            })
            ->orderBy('code')
            ->get();

        $tenants = Tenant::orderBy('name')->get();

        return view('contracts.create', compact('availableProperties', 'tenants', 'preselectedPropertyId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'property_id' => [
                'required',
                Rule::exists('properties', 'id')->where(fn ($query) => $query->where('type', '!=', 'condominium')),
            ],
            'tenant_id' => 'required|exists:tenants,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'due_day' => 'required|integer|min:1|max:31',
            'rent_amount' => 'required|numeric|min:0',
            'condo_amount' => 'nullable|numeric|min:0',
            'iptu_amount' => 'nullable|numeric|min:0',
            'admin_fee_percentage' => 'required|numeric|min:0|max:100',
            'guarantee_type' => 'required|in:deposit,guarantor,insurance,none',
            'guarantee_details' => 'nullable|string',
            'notes' => 'nullable|string',
            'generate_invoices' => 'nullable|boolean',
        ]);

        // Gerar número de contrato sequencial se não existir
        $nextId = (RentalContract::max('id') ?? 0) + 1;
        $validated['contract_number'] = sprintf('CTR-%s-%03d', date('Y'), $nextId);
        $validated['status'] = 'active';

        $contract = RentalContract::create($validated);

        // Atualizar status do imóvel para alugado
        $property = Property::findOrFail($validated['property_id']);
        $property->update(['status' => 'rented']);

        // Gerar faturas iniciais (padrão: 12 meses)
        if ($request->boolean('generate_invoices', true)) {
            $contract->generateInvoices(12);
        }

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'Contrato de locação firmado com sucesso! O imóvel foi marcado como alugado.');
    }

    public function show(RentalContract $contract): View
    {
        $contract->load([
            'property.owner',
            'property.condominium',
            'tenant',
            'invoices' => fn ($q) => $q->orderBy('due_date', 'asc'),
            'maintenanceRequests' => fn ($q) => $q->latest(),
        ]);

        return view('contracts.show', compact('contract'));
    }

    public function document(RentalContract $contract): View
    {
        $contract->load([
            'property.owner',
            'property.condominium',
            'tenant',
        ]);

        return view('contracts.document', compact('contract'));
    }

    public function edit(RentalContract $contract): View
    {
        return view('contracts.edit', compact('contract'));
    }

    public function update(Request $request, RentalContract $contract): RedirectResponse
    {
        $validated = $request->validate([
            'due_day' => 'required|integer|min:1|max:31',
            'rent_amount' => 'required|numeric|min:0',
            'condo_amount' => 'nullable|numeric|min:0',
            'iptu_amount' => 'nullable|numeric|min:0',
            'admin_fee_percentage' => 'required|numeric|min:0|max:100',
            'guarantee_type' => 'required|in:deposit,guarantor,insurance,none',
            'guarantee_details' => 'nullable|string',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,pending,finished,cancelled',
            'notes' => 'nullable|string',
        ]);

        $contract->update($validated);

        // Se finalizado ou cancelado, liberar o imóvel se não houver outro contrato ativo
        if (in_array($validated['status'], ['finished', 'cancelled'])) {
            $contract->property->update(['status' => 'available']);
        }

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'Contrato atualizado com sucesso!');
    }

    public function pdf(RentalContract $contract): Response
    {
        $contract->load([
            'property.owner',
            'property.condominium',
            'tenant',
        ]);

        $pdf = Pdf::loadView('contracts.pdf', compact('contract'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('contrato-'.$contract->contract_number.'.pdf');
    }

    public function generateInvoices(Request $request, RentalContract $contract): RedirectResponse
    {
        $request->validate([
            'months' => 'nullable|integer|min:1|max:36',
        ]);

        $months = (int) $request->input('months', 12);
        $generated = $contract->generateInvoices($months);

        return back()->with('success', "Foram geradas {$generated} novas parcelas/faturas para o contrato.");
    }

    public function terminate(RentalContract $contract): RedirectResponse
    {
        $contract->update(['status' => 'finished']);
        $contract->property->update(['status' => 'available']);

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'Contrato finalizado com sucesso. O imóvel foi liberado e marcado como disponível.');
    }
}
