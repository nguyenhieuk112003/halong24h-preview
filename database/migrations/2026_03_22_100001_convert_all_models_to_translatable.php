<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Map of tables → field conversions.
     * 'field' => 'text' means old columns are plain strings.
     * 'field' => 'json' means old columns contain JSON arrays.
     */
    private array $tables = [
        'rooms' => [
            'name' => 'text',
            'description' => 'text',
        ],
        'cruises' => [
            'desc' => 'text',
            'long_desc' => 'text',
            'route' => 'text',
            'highlights' => 'json',
            'amenities' => 'json',
            'includes' => 'json',
            'excludes' => 'json',
        ],
        'cruise_cabins' => [
            'name' => 'text',
            'bed' => 'text',
            'desc' => 'text',
        ],
        'cruise_itineraries' => [
            'title' => 'text',
            'items' => 'json',
        ],
        'carousels' => [
            'title' => 'text',
            'subtitle' => 'text',
        ],
        'buildings' => [
            'name' => 'text',
            'description' => 'text',
        ],
        'property_types' => [
            'name' => 'text',
        ],
        'room_types' => [
            'name' => 'text',
        ],
        'view_types' => [
            'name' => 'text',
        ],
        'facilities' => [
            'name' => 'text',
            'description' => 'text',
        ],
        'features' => [
            'name' => 'text',
        ],
        'paid_services' => [
            'name' => 'text',
            'description' => 'text',
        ],
        'amenity_categories' => [
            'name' => 'text',
        ],
        'bedroom_layouts' => [
            'label' => 'text',
            'bed_config' => 'text',
        ],
        'pages' => [
            'title' => 'text',
            'content' => 'text',
            'meta_title' => 'text',
            'meta_description' => 'text',
        ],
        'team_members' => [
            'role' => 'text',
        ],
    ];

    public function up(): void
    {
        foreach ($this->tables as $table => $fields) {
            // Step 1: Add new JSON columns
            Schema::table($table, function (Blueprint $blueprint) use ($fields) {
                foreach ($fields as $field => $type) {
                    $blueprint->json($field)->nullable();
                }
            });

            // Step 2: Migrate data
            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $updates = [];
                foreach ($fields as $field => $type) {
                    $viCol = "{$field}_vi";
                    $enCol = "{$field}_en";
                    $viVal = $row->$viCol ?? null;
                    $enVal = $row->$enCol ?? null;

                    if ($type === 'json') {
                        $viData = is_string($viVal) ? json_decode($viVal, true) : $viVal;
                        $enData = is_string($enVal) ? json_decode($enVal, true) : $enVal;
                        $updates[$field] = json_encode([
                            'vi' => $viData ?? [],
                            'en' => $enData ?? [],
                        ]);
                    } else {
                        $updates[$field] = json_encode([
                            'vi' => $viVal,
                            'en' => $enVal,
                        ]);
                    }
                }
                DB::table($table)->where('id', $row->id)->update($updates);
            }

            // Step 3: Drop old columns
            Schema::table($table, function (Blueprint $blueprint) use ($fields) {
                $dropCols = [];
                foreach ($fields as $field => $type) {
                    $dropCols[] = "{$field}_vi";
                    $dropCols[] = "{$field}_en";
                }
                $blueprint->dropColumn($dropCols);
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table => $fields) {
            // Step 1: Re-add old columns
            Schema::table($table, function (Blueprint $blueprint) use ($fields) {
                foreach ($fields as $field => $type) {
                    if ($type === 'json') {
                        $blueprint->json("{$field}_vi")->nullable();
                        $blueprint->json("{$field}_en")->nullable();
                    } else {
                        $blueprint->text("{$field}_vi")->nullable();
                        $blueprint->text("{$field}_en")->nullable();
                    }
                }
            });

            // Step 2: Migrate data back
            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $updates = [];
                foreach ($fields as $field => $type) {
                    $data = is_string($row->$field) ? json_decode($row->$field, true) : ($row->$field ?? []);
                    if ($type === 'json') {
                        $updates["{$field}_vi"] = isset($data['vi']) ? json_encode($data['vi']) : null;
                        $updates["{$field}_en"] = isset($data['en']) ? json_encode($data['en']) : null;
                    } else {
                        $updates["{$field}_vi"] = $data['vi'] ?? null;
                        $updates["{$field}_en"] = $data['en'] ?? null;
                    }
                }
                DB::table($table)->where('id', $row->id)->update($updates);
            }

            // Step 3: Drop JSON columns
            Schema::table($table, function (Blueprint $blueprint) use ($fields) {
                $blueprint->dropColumn(array_keys($fields));
            });
        }
    }
};
