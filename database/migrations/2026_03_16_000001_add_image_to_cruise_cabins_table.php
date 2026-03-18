<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cruise_cabins', function (Blueprint $table) {
            $table->string('image', 500)->nullable()->after('desc_en');
        });
    }

    public function down(): void
    {
        Schema::table('cruise_cabins', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
