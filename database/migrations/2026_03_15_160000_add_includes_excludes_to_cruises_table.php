<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cruises', function (Blueprint $table) {
            $table->integer('guest_capacity')->nullable()->after('cabin_count');
            $table->json('includes_vi')->nullable()->after('amenities_en');
            $table->json('includes_en')->nullable()->after('includes_vi');
            $table->json('excludes_vi')->nullable()->after('includes_en');
            $table->json('excludes_en')->nullable()->after('excludes_vi');
        });
    }

    public function down(): void
    {
        Schema::table('cruises', function (Blueprint $table) {
            $table->dropColumn(['guest_capacity', 'includes_vi', 'includes_en', 'excludes_vi', 'excludes_en']);
        });
    }
};
