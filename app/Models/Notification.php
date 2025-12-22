<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Translatable\HasTranslations;

class Notification extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = [];
    public $translatable = ['message'];
    public $timestamps = false; // created_at

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
