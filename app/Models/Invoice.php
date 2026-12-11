<?php

namespace App\Models;

use Database\Factories\InvoiceFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    /** @use HasFactory<InvoiceFactory> */
    use HasFactory;

    protected $fillable = [
        'rental_contract_id',
        'invoice_number',
        'reference_month',
        'due_date',
        'rent_amount',
        'condo_amount',
        'iptu_amount',
        'other_fees',
        'discount',
        'late_fee',
        'total_amount',
        'paid_amount',
        'payment_date',
        'payment_method',
        'status',
        'owner_payout_amount',
        'owner_payout_status',
        'owner_payout_date',
        'notes',
        'asaas_payment_id',
        'bank_slip_url',
        'asaas_billed_amount',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'payment_date' => 'date',
            'owner_payout_date' => 'date',
            'rent_amount' => 'decimal:2',
            'condo_amount' => 'decimal:2',
            'iptu_amount' => 'decimal:2',
            'other_fees' => 'decimal:2',
            'discount' => 'decimal:2',
            'late_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'owner_payout_amount' => 'decimal:2',
            'asaas_billed_amount' => 'decimal:2',
        ];
    }

    public function rentalContract(): BelongsTo
    {
        return $this->belongsTo(RentalContract::class);
    }

    public function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status) {
                'paid' => 'Pago',
                'pending' => 'Pendente',
                'overdue' => 'Em Atraso',
                'cancelled' => 'Cancelado',
                default => ucfirst($this->status),
            }
        );
    }

    public function paymentMethodLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->payment_method) {
                'pix' => 'PIX',
                'bank_slip' => 'Boleto Bancário',
                'transfer' => 'Transferência / TED',
                'credit_card' => 'Cartão de Crédito',
                'cash' => 'Dinheiro',
                default => $this->payment_method ? ucfirst($this->payment_method) : '-',
            }
        );
    }

    public function ownerPayoutStatusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->owner_payout_status) {
                'paid' => 'Repassado',
                'pending' => 'Aguardando Repasse',
                default => ucfirst($this->owner_payout_status),
            }
        );
    }

    public function formattedReferenceMonth(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (! $this->reference_month) {
                    return '';
                }
                $parts = explode('-', $this->reference_month);
                if (count($parts) === 2) {
                    $months = [
                        '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março',
                        '04' => 'Abril', '05' => 'Maio', '06' => 'Junho',
                        '07' => 'Julho', '08' => 'Agosto', '09' => 'Setembro',
                        '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro',
                    ];
                    $monthName = $months[$parts[1]] ?? $parts[1];

                    return "{$monthName}/{$parts[0]}";
                }

                return $this->reference_month;
            }
        );
    }

    public function markAsPaid(float $amount, string $method, ?string $date = null, float $lateFee = 0, ?string $notes = null): void
    {
        $this->update([
            'status' => 'paid',
            'paid_amount' => $amount,
            'payment_method' => $method,
            'payment_date' => $date ?: now()->format('Y-m-d'),
            'late_fee' => $lateFee,
            'notes' => $notes ?: $this->notes,
        ]);
    }

    public function markPayoutAsPaid(?string $date = null): void
    {
        $this->update([
            'owner_payout_status' => 'paid',
            'owner_payout_date' => $date ?: now()->format('Y-m-d'),
        ]);
    }
}
