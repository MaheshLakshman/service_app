<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Translatable\HasTranslations;

class ServiceRule extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = [];
    public $translatable = ['reason'];
    public $timestamps = false; // Schema only created_at

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
