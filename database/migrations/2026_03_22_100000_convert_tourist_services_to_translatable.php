<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Add new JSON columns
        Schema::table('tourist_services', function (Blueprint $table) {
            $table->json('name')->nullable()->after('slug');
            $table->json('desc')->nullable()->after('name');
            $table->json('highlights')->nullable()->after('desc');
            $table->json('category')->nullable()->after('highlights');
        });

        // Step 2: Migrate data from old columns to JSON
        $services = DB::table('tourist_services')->get();
        foreach ($services as $service) {
            $highlights = [];
            $hiVi = json_decode($service->highlights_vi, true);
            $hiEn = json_decode($service->highlights_en, true);
            if ($hiVi || $hiEn) {
                $highlights = ['vi' => $hiVi ?? [], 'en' => $hiEn ?? []];
            }

            DB::table('tourist_services')
                ->where('id', $service->id)
                ->update([
                    'name' => json_encode([
                        'vi' => $service->name_vi,
                        'en' => $service->name_en,
                    ]),
                    'desc' => json_encode([
                        'vi' => $service->desc_vi,
                        'en' => $service->desc_en,
                    ]),
                    'highlights' => json_encode($highlights),
                    'category' => json_encode([
                        'vi' => $service->category_vi,
                        'en' => $service->category_en,
                    ]),
                ]);
        }

        // Step 3: Drop old columns
        Schema::table('tourist_services', function (Blueprint $table) {
            $table->dropColumn([
                'name_vi', 'name_en',
                'desc_vi', 'desc_en',
                'highlights_vi', 'highlights_en',
                'category_vi', 'category_en',
            ]);
        });
    }

    public function down(): void
    {
        // Step 1: Re-add old columns
        Schema::table('tourist_services', function (Blueprint $table) {
            $table->string('name_vi', 150)->nullable()->after('slug');
            $table->string('name_en', 150)->nullable()->after('name_vi');
            $table->text('desc_vi')->nullable()->after('name_en');
            $table->text('desc_en')->nullable()->after('desc_vi');
            $table->json('highlights_vi')->nullable()->after('desc_en');
            $table->json('highlights_en')->nullable()->after('highlights_vi');
            $table->string('category_vi', 100)->nullable()->after('highlights_en');
            $table->string('category_en', 100)->nullable()->after('category_vi');
        });

        // Step 2: Migrate data back
        $services = DB::table('tourist_services')->get();
        foreach ($services as $service) {
            $name = json_decode($service->name, true) ?? [];
            $desc = json_decode($service->desc, true) ?? [];
            $highlights = json_decode($service->highlights, true) ?? [];
            $category = json_decode($service->category, true) ?? [];

            DB::table('tourist_services')
                ->where('id', $service->id)
                ->update([
                    'name_vi' => $name['vi'] ?? null,
                    'name_en' => $name['en'] ?? null,
                    'desc_vi' => $desc['vi'] ?? null,
                    'desc_en' => $desc['en'] ?? null,
                    'highlights_vi' => isset($highlights['vi']) ? json_encode($highlights['vi']) : null,
                    'highlights_en' => isset($highlights['en']) ? json_encode($highlights['en']) : null,
                    'category_vi' => $category['vi'] ?? null,
                    'category_en' => $category['en'] ?? null,
                ]);
        }

        // Step 3: Drop JSON columns
        Schema::table('tourist_services', function (Blueprint $table) {
            $table->dropColumn(['name', 'desc', 'highlights', 'category']);
        });
    }
};
