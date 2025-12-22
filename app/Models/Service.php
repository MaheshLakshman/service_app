<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = [];

    public $translatable = ['name'];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function defaultUnit()
    {
        return $this->belongsTo(Unit::class, 'default_unit_id');
    }

    public function plans()
    {
        return $this->hasMany(Plan::class);
    }

    public function usages()
    {
        return $this->hasMany(Usage::class);
    }

    public function rules()
    {
        return $this->hasMany(ServiceRule::class);
    }
}
