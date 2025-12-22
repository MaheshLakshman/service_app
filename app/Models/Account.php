<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Translatable\HasTranslations;

class Account extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = [];

    public $translatable = ['name'];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'account_locations');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function usages()
    {
        return $this->hasMany(Usage::class);
    }
}
