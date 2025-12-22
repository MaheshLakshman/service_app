<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'organizations' => ['name'],
            'accounts' => ['name'],
            'locations' => ['name'],
            'services' => ['name'],
            'plans' => ['name'],
            'taxes' => ['name'],
            'charges' => ['description'],
            'adjustments' => ['reason'],
            'notifications' => ['message'],
            'service_rules' => ['reason'],
        ];

        foreach ($tables as $table => $columns) {
            // 1. Migrate existing data to {"en": "value"} while column is still a string
            DB::table($table)->get()->each(function ($row) use ($table, $columns) {
                $updates = [];
                foreach ($columns as $column) {
                    if ($row->{$column} && !is_array(json_decode($row->{$column}, true))) {
                        $updates[$column] = json_encode(['en' => $row->{$column}]);
                    }
                }
                if (!empty($updates)) {
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            });

            // 2. Change column type to JSON
            Schema::table($table, function (Blueprint $tableGroup) use ($columns) {
                foreach ($columns as $column) {
                    $tableGroup->json($column)->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'organizations' => ['name'],
            'accounts' => ['name'],
            'locations' => ['name'],
            'services' => ['name'],
            'plans' => ['name'],
            'taxes' => ['name'],
            'charges' => ['description'],
            'adjustments' => ['reason'],
            'notifications' => ['message'],
            'service_rules' => ['reason'],
        ];

        foreach ($tables as $table => $columns) {
            Schema::table($table, function (Blueprint $tableGroup) use ($columns) {
                foreach ($columns as $column) {
                    $tableGroup->string($column)->change();
                }
            });
        }
    }
};
