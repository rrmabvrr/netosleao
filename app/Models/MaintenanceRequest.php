<?php

namespace App\Models;

use Database\Factories\MaintenanceRequestFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRequest extends Model
{
    /** @use HasFactory<MaintenanceRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'property_id',
        'rental_contract_id',
        'title',
        'type',
        'description',
        'estimated_cost',
        'actual_cost',
        'paid_by',
        'status',
        'scheduled_date',
        'completed_date',
    ];

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'decimal:2',
            'actual_cost' => 'decimal:2',
            'scheduled_date' => 'date',
            'completed_date' => 'date',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function rentalContract(): BelongsTo
    {
        return $this->belongsTo(RentalContract::class);
    }

    public function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status) {
                'open' => 'Aberto',
                'in_progress' => 'Em Andamento',
                'completed' => 'Concluído',
                'cancelled' => 'Cancelado',
                default => ucfirst($this->status),
            }
        );
    }

    public function typeLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->type) {
                'repair' => 'Reparo / Conserto',
                'inspection_entry' => 'Vistoria de Entrada',
                'inspection_exit' => 'Vistoria de Saída',
                'routine' => 'Manutenção Preventiva',
                default => ucfirst($this->type),
            }
        );
    }

    public function paidByLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->paid_by) {
                'owner' => 'Proprietário',
                'tenant' => 'Inquilino',
                'agency' => 'Imobiliária',
                default => ucfirst($this->paid_by),
            }
        );
    }
}
