<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $guarded = [];
    public $timestamps = false; // Schema created_at only

    protected $casts = [
        'created_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function billingRun()
    {
        return $this->belongsTo(BillingRun::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function charges()
    {
        return $this->hasMany(Charge::class);
    }
}
