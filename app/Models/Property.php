<?php

namespace App\Models;

use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'parent_property_id',
        'code',
        'title',
        'unit_label',
        'type',
        'address',
        'number',
        'complement',
        'neighborhood',
        'city',
        'state',
        'zip_code',
        'bedrooms',
        'bathrooms',
        'parking_spaces',
        'area_sqm',
        'suggested_rent',
        'condo_fee',
        'iptu_fee',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'suggested_rent' => 'decimal:2',
            'condo_fee' => 'decimal:2',
            'iptu_fee' => 'decimal:2',
            'area_sqm' => 'decimal:2',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'parking_spaces' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function condominium(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_property_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(self::class, 'parent_property_id')->orderBy('id');
    }

    public function isCondominium(): bool
    {
        return $this->type === 'condominium';
    }

    public function rentalContracts(): HasMany
    {
        return $this->hasMany(RentalContract::class);
    }

    public function activeContract(): HasOne
    {
        return $this->hasOne(RentalContract::class)->where('status', 'active')->latestOfMany();
    }

    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function fullAddress(): Attribute
    {
        return Attribute::make(
            get: function () {
                $addressProperty = $this->condominium ?? $this;

                return sprintf(
                    '%s, %s%s - %s, %s/%s - CEP: %s',
                    $addressProperty->address,
                    $addressProperty->number,
                    $addressProperty->complement ? ' ('.$addressProperty->complement.')' : '',
                    $addressProperty->neighborhood,
                    $addressProperty->city,
                    $addressProperty->state,
                    $addressProperty->zip_code
                );
            }
        );
    }

    public function contractPropertyName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->condominium
                ? $this->condominium->title.' - '.$this->unit_label
                : $this->title
        );
    }

    public function typeLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->type) {
                'apartment' => 'Apartamento',
                'house' => 'Casa',
                'condominium' => 'Residencial/Condomínio',
                'commercial' => 'Comercial',
                'studio' => 'Kitnet / Studio',
                'land' => 'Terreno',
                default => ucfirst($this->type),
            }
        );
    }

    public function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status) {
                'available' => 'Disponível',
                'rented' => 'Alugado',
                'maintenance' => 'Em Manutenção',
                'inactive' => 'Inativo',
                default => ucfirst($this->status),
            }
        );
    }
}
