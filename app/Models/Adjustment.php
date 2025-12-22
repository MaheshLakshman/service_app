<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Translatable\HasTranslations;

class Adjustment extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = [];
    public $translatable = ['reason'];
    public $timestamps = false; // created_at

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
