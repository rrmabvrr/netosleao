<?php

namespace App\Models;

use App\Services\NumberToWords;
use Carbon\Carbon;
use Database\Factories\RentalContractFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalContract extends Model
{
    /** @use HasFactory<RentalContractFactory> */
    use HasFactory;

    protected $fillable = [
        'contract_number',
        'property_id',
        'tenant_id',
        'start_date',
        'end_date',
        'due_day',
        'rent_amount',
        'condo_amount',
        'iptu_amount',
        'admin_fee_percentage',
        'guarantee_type',
        'guarantee_details',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'due_day' => 'integer',
            'rent_amount' => 'decimal:2',
            'condo_amount' => 'decimal:2',
            'iptu_amount' => 'decimal:2',
            'admin_fee_percentage' => 'decimal:2',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function totalMonthlyAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->rent_amount + $this->condo_amount + $this->iptu_amount
        );
    }

    public function adminFeeAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => round(($this->rent_amount * ($this->admin_fee_percentage / 100)), 2)
        );
    }

    public function ownerPayoutAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => round(($this->rent_amount - ($this->rent_amount * ($this->admin_fee_percentage / 100))), 2)
        );
    }

    public function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status) {
                'active' => 'Ativo',
                'pending' => 'Pendente',
                'finished' => 'Finalizado',
                'cancelled' => 'Cancelado',
                default => ucfirst($this->status),
            }
        );
    }

    public function guaranteeTypeLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->guarantee_type) {
                'deposit' => 'Caução',
                'guarantor' => 'Fiador',
                'insurance' => 'Seguro Fiança',
                'none' => 'Sem Garantia',
                default => ucfirst($this->guarantee_type),
            }
        );
    }

    public function durationInMonths(): Attribute
    {
        return Attribute::make(
            get: function () {
                $months = $this->start_date->diffInMonths($this->end_date);

                return max((int) round($months), 1);
            }
        );
    }

    public function rentAmountInWords(): Attribute
    {
        return Attribute::make(
            get: fn () => NumberToWords::toCurrency((float) $this->rent_amount)
        );
    }

    public function totalAmountInWords(): Attribute
    {
        return Attribute::make(
            get: fn () => NumberToWords::toCurrency((float) $this->total_monthly_amount)
        );
    }

    /**
     * Gera as faturas mensais do contrato se ainda não existirem
     */
    public function generateInvoices(int $months = 12): int
    {
        $createdCount = 0;
        $currentMonth = Carbon::parse($this->start_date)->startOfMonth();
        $contractEnd = Carbon::parse($this->end_date)->endOfMonth();

        for ($i = 0; $i < $months; $i++) {
            $refMonth = $currentMonth->copy()->addMonths($i);

            // Não gera além do término do contrato
            if ($refMonth->isAfter($contractEnd)) {
                break;
            }

            $refMonthStr = $refMonth->format('Y-m');

            // Verifica se já existe fatura para o mês de referência
            $exists = $this->invoices()->where('reference_month', $refMonthStr)->exists();
            if ($exists) {
                continue;
            }

            // Calcula o vencimento
            $daysInMonth = $refMonth->daysInMonth;
            $dueDay = min($this->due_day, $daysInMonth);
            $dueDate = $refMonth->copy()->day($dueDay);

            $invoiceNumber = sprintf(
                'FAT-%s-%s-%02d',
                $this->contract_number,
                $refMonth->format('Ym'),
                $this->id
            );

            $totalAmount = $this->rent_amount + $this->condo_amount + $this->iptu_amount;
            $ownerPayout = $this->rent_amount - ($this->rent_amount * ($this->admin_fee_percentage / 100));

            $status = 'pending';
            if ($dueDate->isPast()) {
                $status = 'overdue';
            }

            $this->invoices()->create([
                'invoice_number' => $invoiceNumber,
                'reference_month' => $refMonthStr,
                'due_date' => $dueDate->format('Y-m-d'),
                'rent_amount' => $this->rent_amount,
                'condo_amount' => $this->condo_amount,
                'iptu_amount' => $this->iptu_amount,
                'other_fees' => 0,
                'discount' => 0,
                'late_fee' => 0,
                'total_amount' => $totalAmount,
                'status' => $status,
                'owner_payout_amount' => $ownerPayout,
                'owner_payout_status' => 'pending',
            ]);

            $createdCount++;
        }

        return $createdCount;
    }
}
