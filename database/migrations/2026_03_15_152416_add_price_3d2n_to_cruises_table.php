<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cruises', function (Blueprint $table) {
            $table->string('price_2d1n', 50)->nullable()->after('price_from');
            $table->string('price_3d2n', 50)->nullable()->after('price_2d1n');
        });

        // Fix cabin size field - remove duplicate "m2" suffix
        DB::table('cruise_cabins')->get()->each(function ($cabin) {
            $size = str_replace('m2', '', $cabin->size);
            DB::table('cruise_cabins')->where('id', $cabin->id)->update(['size' => $size]);
        });
    }

    public function down(): void
    {
        Schema::table('cruises', function (Blueprint $table) {
            $table->dropColumn(['price_2d1n', 'price_3d2n']);
        });
    }
};
