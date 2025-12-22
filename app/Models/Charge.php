<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Translatable\HasTranslations;

class Charge extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = [];
    public $translatable = ['description'];
    public $timestamps = false;

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
