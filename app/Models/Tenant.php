<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'document',
        'profession',
        'monthly_income',
        'emergency_contact',
        'emergency_phone',
        'notes',
        'asaas_customer_id',
    ];

    protected function casts(): array
    {
        return [
            'monthly_income' => 'decimal:2',
        ];
    }

    public function rentalContracts(): HasMany
    {
        return $this->hasMany(RentalContract::class);
    }

    public function activeContract()
    {
        return $this->hasOne(RentalContract::class)->where('status', 'active')->latestOfMany();
    }

    public function invoices(): HasManyThrough
    {
        return $this->hasManyThrough(Invoice::class, RentalContract::class);
    }
}
