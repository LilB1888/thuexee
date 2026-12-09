<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalContract extends Model
{
    use HasFactory;

    protected $table = 'rental_contracts';

    protected $fillable = [
        'user_id',
        'vehicle_id',
        'start_date',
        'end_date',
        'total_amount',
        'total_price',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_amount' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::saving(function ($contract) {
            if (isset($contract->total_amount) && ! isset($contract->total_price)) {
                $contract->total_price = $contract->total_amount;
            } elseif (isset($contract->total_price) && ! isset($contract->total_amount)) {
                $contract->total_amount = $contract->total_price;
            }
        });
    }

    public function getTotalAmountAttribute()
    {
        return $this->attributes['total_amount'] ?? $this->attributes['total_price'] ?? 0;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'rental_contract_id');
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class, 'rental_contract_id')->latestOfMany();
    }
}
