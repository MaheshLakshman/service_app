<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceRule;
use App\Models\Service;
use Carbon\Carbon;

class ServiceRuleSeeder extends Seeder
{
    public function run()
    {
        $service = Service::first();
        
        if (!$service) {
            return;
        }

        // Create some holidays for the current year
        $holidays = [
            'New Year' => Carbon::parse('first day of January'),
            'Independence Day' => Carbon::parse('first day of July'), // Hypothetical
            'Christmas' => Carbon::parse('25th December'),
        ];

        foreach ($holidays as $name => $date) {
            ServiceRule::create([
                'service_id' => $service->id,
                'rule_type' => 'skip', // Holiday
                'scope_type' => 'global',
                'rule_date' => $date,
                'reason' => $name . ' Holiday',
            ]);
        }
    }
}
