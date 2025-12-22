<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['code' => 'minute', 'category' => 'time'],
            ['code' => 'hour', 'category' => 'time'],
            ['code' => 'day', 'category' => 'time'],
            ['code' => 'month', 'category' => 'time'],
            ['code' => 'gb', 'category' => 'data'],
            ['code' => 'visit', 'category' => 'quantity'],
            ['code' => 'item', 'category' => 'quantity'],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }
    }
}
