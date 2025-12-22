<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usage extends Model
{
    use HasFactory;

    protected $guarded = [];

    public $timestamps = false; // Usage only has created_at per schema, but default is both. Schema says created_at only.
    // Migration has created_at useCurrent.
    
    // Schema: 
    // usage_start
    // usage_end
    // created_at

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
