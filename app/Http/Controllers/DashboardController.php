<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\RentalContract;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // 1. Estatísticas de Imóveis
        $rentableProperties = Property::where('type', '!=', 'condominium');
        $totalProperties = (clone $rentableProperties)->count();
        $rentedProperties = (clone $rentableProperties)->where('status', 'rented')->count();
        $availableProperties = (clone $rentableProperties)->where('status', 'available')->count();
        $maintenanceProperties = (clone $rentableProperties)->where('status', 'maintenance')->count();
        $occupancyRate = $totalProperties > 0 ? round(($rentedProperties / $totalProperties) * 100, 1) : 0;

        // 2. Contratos Ativos
        $activeContractsCount = RentalContract::where('status', 'active')->count();

        // 3. Financeiro do Mês Atual
        $monthInvoices = Invoice::whereBetween('due_date', [$startOfMonth, $endOfMonth])->get();
        $expectedRevenue = $monthInvoices->sum('total_amount');
        $receivedRevenue = $monthInvoices->where('status', 'paid')->sum('paid_amount');

        // Taxa de administração prevista da imobiliária no mês
        $agencyCommissions = $monthInvoices->sum(function ($invoice) {
            $adminFeePct = $invoice->rentalContract->admin_fee_percentage ?? 10;

            return round($invoice->rent_amount * ($adminFeePct / 100), 2);
        });

        // 4. Inadimplência Geral (Faturas vencidas não pagas)
        $overdueInvoices = Invoice::with(['rentalContract.tenant', 'rentalContract.property'])
            ->where(function ($query) use ($today) {
                $query->where('status', 'overdue')
                    ->orWhere(function ($q) use ($today) {
                        $q->where('status', 'pending')->where('due_date', '<', $today);
                    });
            })
            ->orderBy('due_date', 'asc')
            ->get();
        $totalOverdueAmount = $overdueInvoices->sum('total_amount');

        // 5. Próximos Vencimentos (Próximos 15 dias)
        $upcomingInvoices = Invoice::with(['rentalContract.tenant', 'rentalContract.property'])
            ->where('status', 'pending')
            ->whereBetween('due_date', [$today, $today->copy()->addDays(15)])
            ->orderBy('due_date', 'asc')
            ->limit(6)
            ->get();

        // 6. Repasses Pendentes aos Proprietários (onde inquilino já pagou mas repasse ainda não foi feito)
        $pendingPayouts = Invoice::with(['rentalContract.property.owner'])
            ->where('status', 'paid')
            ->where('owner_payout_status', 'pending')
            ->orderBy('payment_date', 'asc')
            ->get();
        $totalPendingPayoutAmount = $pendingPayouts->sum('owner_payout_amount');

        // 7. Contratos Expirando nos Próximos 60 dias
        $expiringContracts = RentalContract::with(['property', 'tenant'])
            ->where('status', 'active')
            ->whereBetween('end_date', [$today, $today->copy()->addDays(60)])
            ->orderBy('end_date', 'asc')
            ->get();

        // 8. Últimos Chamados de Manutenção
        $recentMaintenance = MaintenanceRequest::with('property')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 9. Visão gerencial por Residencial/Condomínio
        $condominiums = Property::with(['owner', 'units.activeContract'])
            ->where('type', 'condominium')
            ->orderBy('title')
            ->get()
            ->map(function (Property $condominium): array {
                $units = $condominium->units;
                $totalUnits = $units->count();
                $rentedUnits = $units->filter(function (Property $unit): bool {
                    return $unit->activeContract !== null || $unit->status === 'rented';
                })->count();
                $availableUnits = $units->where('status', 'available')->count();
                $maintenanceUnits = $units->where('status', 'maintenance')->count();
                $occupancyRate = $totalUnits > 0
                    ? round(($rentedUnits / $totalUnits) * 100, 1)
                    : 0;
                $contractedRent = $units->sum(function (Property $unit): float {
                    return (float) ($unit->activeContract->rent_amount ?? 0);
                });
                $potentialRent = $units->sum(fn (Property $unit): float => (float) $unit->suggested_rent);

                return [
                    'property' => $condominium,
                    'total_units' => $totalUnits,
                    'rented_units' => $rentedUnits,
                    'available_units' => $availableUnits,
                    'maintenance_units' => $maintenanceUnits,
                    'occupancy_rate' => $occupancyRate,
                    'contracted_rent' => $contractedRent,
                    'potential_rent' => $potentialRent,
                    'vacancy_loss' => max($potentialRent - $contractedRent, 0),
                ];
            })
            ->values();

        $condominiumPortfolio = [
            'total' => $condominiums->sum('total_units'),
            'rented' => $condominiums->sum('rented_units'),
            'available' => $condominiums->sum('available_units'),
            'maintenance' => $condominiums->sum('maintenance_units'),
            'occupancy_rate' => $condominiums->sum('total_units') > 0
                ? round(($condominiums->sum('rented_units') / $condominiums->sum('total_units')) * 100, 1)
                : 0,
            'contracted_rent' => $condominiums->sum('contracted_rent'),
            'potential_rent' => $condominiums->sum('potential_rent'),
            'vacancy_loss' => $condominiums->sum('vacancy_loss'),
        ];

        return view('dashboard', compact(
            'totalProperties',
            'rentedProperties',
            'availableProperties',
            'maintenanceProperties',
            'occupancyRate',
            'activeContractsCount',
            'expectedRevenue',
            'receivedRevenue',
            'agencyCommissions',
            'overdueInvoices',
            'totalOverdueAmount',
            'upcomingInvoices',
            'pendingPayouts',
            'totalPendingPayoutAmount',
            'expiringContracts',
            'recentMaintenance',
            'condominiums',
            'condominiumPortfolio'
        ));
    }
}
