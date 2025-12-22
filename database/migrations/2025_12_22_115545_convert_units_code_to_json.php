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
        // 1. Migrate existing data to {"en": "value"} while column is still a string
        DB::table('units')->get()->each(function ($row) {
            if ($row->code && !is_array(json_decode($row->code, true))) {
                DB::table('units')
                    ->where('id', $row->id)
                    ->update(['code' => json_encode(['en' => $row->code])]);
            }
        });

        // 2. Change column type to JSON
        Schema::table('units', function (Blueprint $table) {
            $table->json('code')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->string('code')->change();
        });
    }
};
