<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LookupDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPropertyTypes();
        $this->seedRoomTypes();
        $this->seedViewTypes();
        $this->seedAmenityCategories();
        $this->seedFacilities();
        $this->seedFeatures();
        $this->seedPaidServices();
    }

    private function seedPropertyTypes(): void
    {
        DB::table('property_types')->insert([
            ['id' => 1, 'slug' => 'villa',    'name_vi' => 'Villa',    'name_en' => 'Villa',    'icon' => 'fa-house-chimney', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'slug' => 'homestay', 'name_vi' => 'Homestay', 'name_en' => 'Homestay', 'icon' => 'fa-building',      'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedRoomTypes(): void
    {
        DB::table('room_types')->insert([
            ['id' => 1,  'property_type_id' => 2, 'slug' => 'studio',    'name_vi' => 'Studio',              'name_en' => 'Studio',              'bedroom_count' => 0,    'sort_order' => 1,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 2,  'property_type_id' => 2, 'slug' => '1pn',       'name_vi' => '1 Phong ngu',         'name_en' => '1 Bedroom',           'bedroom_count' => 1,    'sort_order' => 2,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 3,  'property_type_id' => 2, 'slug' => '2pn',       'name_vi' => '2 Phong ngu',         'name_en' => '2 Bedrooms',          'bedroom_count' => 2,    'sort_order' => 3,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 4,  'property_type_id' => 2, 'slug' => '3pn',       'name_vi' => '3 Phong ngu',         'name_en' => '3 Bedrooms',          'bedroom_count' => 3,    'sort_order' => 4,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 5,  'property_type_id' => 2, 'slug' => 'penthouse', 'name_vi' => 'Penthouse',           'name_en' => 'Penthouse',           'bedroom_count' => null, 'sort_order' => 5,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 6,  'property_type_id' => 1, 'slug' => '4pn',       'name_vi' => 'Villa 4 Phong ngu',   'name_en' => 'Villa 4 Bedrooms',    'bedroom_count' => 4,    'sort_order' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7,  'property_type_id' => 1, 'slug' => '5pn',       'name_vi' => 'Villa 5 Phong ngu',   'name_en' => 'Villa 5 Bedrooms',    'bedroom_count' => 5,    'sort_order' => 11, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8,  'property_type_id' => 1, 'slug' => '6pn',       'name_vi' => 'Villa 6 Phong ngu',   'name_en' => 'Villa 6 Bedrooms',    'bedroom_count' => 6,    'sort_order' => 12, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 9,  'property_type_id' => 1, 'slug' => '7pn',       'name_vi' => 'Villa 7 Phong ngu',   'name_en' => 'Villa 7 Bedrooms',    'bedroom_count' => 7,    'sort_order' => 13, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'property_type_id' => 1, 'slug' => '8pn',       'name_vi' => 'Villa 8 Phong ngu',   'name_en' => 'Villa 8 Bedrooms',    'bedroom_count' => 8,    'sort_order' => 14, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'property_type_id' => 1, 'slug' => '9pn',       'name_vi' => 'Villa 9 Phong ngu',   'name_en' => 'Villa 9 Bedrooms',    'bedroom_count' => 9,    'sort_order' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'property_type_id' => 1, 'slug' => '10pn',      'name_vi' => 'Villa 10 Phong ngu',  'name_en' => 'Villa 10 Bedrooms',   'bedroom_count' => 10,   'sort_order' => 16, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'property_type_id' => 1, 'slug' => '11pn',      'name_vi' => 'Villa 11 Phong ngu',  'name_en' => 'Villa 11 Bedrooms',   'bedroom_count' => 11,   'sort_order' => 17, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 14, 'property_type_id' => 1, 'slug' => '12pn',      'name_vi' => 'Villa 12 Phong ngu',  'name_en' => 'Villa 12 Bedrooms',   'bedroom_count' => 12,   'sort_order' => 18, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedViewTypes(): void
    {
        DB::table('view_types')->insert([
            ['slug' => 'sea',    'name_vi' => 'Bien',       'name_en' => 'Sea',     'icon' => 'fa-water',           'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'bay',    'name_vi' => 'Vinh',       'name_en' => 'Bay',     'icon' => 'fa-ship',            'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'city',   'name_vi' => 'Thanh pho',  'name_en' => 'City',    'icon' => 'fa-city',            'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'garden', 'name_vi' => 'Vuon',       'name_en' => 'Garden',  'icon' => 'fa-tree',            'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'pool',   'name_vi' => 'Ho boi',     'name_en' => 'Pool',    'icon' => 'fa-person-swimming', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedAmenityCategories(): void
    {
        DB::table('amenity_categories')->insert([
            ['id' => 1, 'slug' => 'general',       'name_vi' => 'Tong quat',   'name_en' => 'General',       'icon' => 'fa-house',          'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'slug' => 'bedroom',        'name_vi' => 'Phong ngu',   'name_en' => 'Bedroom',       'icon' => 'fa-bed',            'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'slug' => 'bathroom',       'name_vi' => 'Phong tam',   'name_en' => 'Bathroom',      'icon' => 'fa-bath',           'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'slug' => 'kitchen',        'name_vi' => 'Bep',         'name_en' => 'Kitchen',       'icon' => 'fa-utensils',       'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'slug' => 'entertainment',  'name_vi' => 'Giai tri',    'name_en' => 'Entertainment', 'icon' => 'fa-tv',             'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'slug' => 'outdoor',        'name_vi' => 'Ngoai troi',  'name_en' => 'Outdoor',       'icon' => 'fa-umbrella-beach', 'sort_order' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'slug' => 'transport',      'name_vi' => 'Di chuyen',   'name_en' => 'Transport',     'icon' => 'fa-car',            'sort_order' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'slug' => 'safety',         'name_vi' => 'An ninh',     'name_en' => 'Safety',        'icon' => 'fa-shield-halved',  'sort_order' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedFacilities(): void
    {
        DB::table('facilities')->insert([
            // General
            ['id' => 1,  'category_id' => 1, 'icon' => 'fa-wifi',          'name_vi' => 'Wi-Fi mien phi',           'name_en' => 'Free Wi-Fi',               'description_vi' => 'Ket noi Internet toc do cao, mien phi toan khu vuc.',              'description_en' => 'High-speed free Internet throughout the property.',          'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 2,  'category_id' => 1, 'icon' => 'fa-snowflake',     'name_vi' => 'Dieu hoa',                 'name_en' => 'Air conditioning',          'description_vi' => 'He thong dieu hoa nhiet do hien dai.',                             'description_en' => 'Modern air conditioning system.',                            'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 3,  'category_id' => 1, 'icon' => 'fa-fire',          'name_vi' => 'Lo suoi',                  'name_en' => 'Fireplace',                 'description_vi' => 'Lo suoi dien cho nhung ngay troi lanh.',                           'description_en' => 'Electric fireplace for cold days.',                           'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4,  'category_id' => 1, 'icon' => 'fa-bottle-water',  'name_vi' => 'Nuoc suoi mien phi',       'name_en' => 'Free bottled water',        'description_vi' => 'Nuoc suoi, tra va ca phe mien phi.',                               'description_en' => 'Free bottled water, tea and coffee.',                         'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5,  'category_id' => 1, 'icon' => 'fa-mug-hot',       'name_vi' => 'Tra & Ca phe',             'name_en' => 'Tea & Coffee',              'description_vi' => 'Tra va ca phe mien phi tai phong.',                                'description_en' => 'Complimentary tea and coffee in room.',                       'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            // Bedroom
            ['id' => 6,  'category_id' => 2, 'icon' => 'fa-bed',           'name_vi' => 'Giuong Kingsize (2m)',     'name_en' => 'King bed (2m)',             'description_vi' => 'Giuong kingsize 2m sang trong, dem cao cap.',                      'description_en' => 'Luxury 2m king bed with premium mattress.',                   'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7,  'category_id' => 2, 'icon' => 'fa-bed',           'name_vi' => 'Giuong Queen (1m8)',       'name_en' => 'Queen bed (1.8m)',          'description_vi' => 'Giuong 1m8, nem thoai mai.',                                      'description_en' => '1.8m bed with comfortable mattress.',                         'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8,  'category_id' => 2, 'icon' => 'fa-bed',           'name_vi' => 'Giuong doi (1m6)',         'name_en' => 'Double bed (1.6m)',         'description_vi' => 'Giuong doi 1m6.',                                                  'description_en' => '1.6m double bed.',                                            'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 9,  'category_id' => 2, 'icon' => 'fa-lock',          'name_vi' => 'Ket an toan',              'name_en' => 'Safe box',                  'description_vi' => 'Ket an toan trong phong.',                                        'description_en' => 'In-room safety deposit box.',                                 'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            // Bathroom
            ['id' => 10, 'category_id' => 3, 'icon' => 'fa-bath',          'name_vi' => 'Bon tam',                  'name_en' => 'Bathtub',                   'description_vi' => 'Bon tam thu gian day du tien nghi.',                              'description_en' => 'Relaxing bathtub with full amenities.',                       'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'category_id' => 3, 'icon' => 'fa-shower',        'name_vi' => 'Voi sen',                  'name_en' => 'Shower',                    'description_vi' => 'Voi sen nuoc nong lanh.',                                         'description_en' => 'Hot and cold water shower.',                                  'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'category_id' => 3, 'icon' => 'fa-pump-soap',     'name_vi' => 'Do dung phong tam',        'name_en' => 'Toiletries',                'description_vi' => 'Dau goi, sua tam, khan tam, khan mat, ban chai, kem danh rang.',   'description_en' => 'Shampoo, body wash, towels, toothbrush, toothpaste.',         'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'category_id' => 3, 'icon' => 'fa-wind',          'name_vi' => 'May say toc',              'name_en' => 'Hair dryer',                'description_vi' => 'May say toc chuyen dung.',                                        'description_en' => 'Professional hair dryer.',                                    'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 14, 'category_id' => 3, 'icon' => 'fa-sun',           'name_vi' => 'Den suoi phong tam',       'name_en' => 'Bathroom heater lamp',      'description_vi' => 'Den suoi hong ngoai trong phong tam.',                             'description_en' => 'Infrared heater lamp in bathroom.',                           'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            // Kitchen
            ['id' => 15, 'category_id' => 4, 'icon' => 'fa-fire-burner',   'name_vi' => 'Bep tu',                   'name_en' => 'Induction cooktop',         'description_vi' => 'Bep tu doi, co du noi nieu.',                                     'description_en' => 'Double induction cooktop with pots and pans.',                'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 16, 'category_id' => 4, 'icon' => 'fa-box-archive',   'name_vi' => 'Tu lanh',                  'name_en' => 'Refrigerator',              'description_vi' => 'Tu lanh lon (>=200L).',                                            'description_en' => 'Large refrigerator (>=200L).',                                'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 17, 'category_id' => 4, 'icon' => 'fa-bullseye',      'name_vi' => 'Lo vi song',               'name_en' => 'Microwave',                 'description_vi' => 'Lo vi song da nang.',                                              'description_en' => 'Multi-function microwave.',                                   'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 18, 'category_id' => 4, 'icon' => 'fa-mug-hot',       'name_vi' => 'Am sieu toc',              'name_en' => 'Electric kettle',           'description_vi' => 'Am dien sieu toc.',                                                'description_en' => 'Electric kettle.',                                            'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 19, 'category_id' => 4, 'icon' => 'fa-bowl-rice',     'name_vi' => 'Noi com dien',             'name_en' => 'Rice cooker',               'description_vi' => 'Noi com dien.',                                                    'description_en' => 'Electric rice cooker.',                                       'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 20, 'category_id' => 4, 'icon' => 'fa-utensils',      'name_vi' => 'Bat dua & dung cu',        'name_en' => 'Dishes & utensils',         'description_vi' => 'Day du bat dua, dao, thot, noi cho nhieu nguoi.',                  'description_en' => 'Full set of dishes, knives, cutting board, pots.',            'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 21, 'category_id' => 4, 'icon' => 'fa-fire',          'name_vi' => 'Bep nuong BBQ',            'name_en' => 'BBQ grill',                 'description_vi' => 'Bep nuong BBQ ngoai troi.',                                       'description_en' => 'Outdoor BBQ grill.',                                          'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 22, 'category_id' => 4, 'icon' => 'fa-pot-food',      'name_vi' => 'Noi lau',                  'name_en' => 'Hot pot',                   'description_vi' => 'Noi lau dien.',                                                    'description_en' => 'Electric hot pot.',                                           'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 23, 'category_id' => 4, 'icon' => 'fa-fan',           'name_vi' => 'Hut mui',                  'name_en' => 'Range hood',                'description_vi' => 'May hut mui bep.',                                                 'description_en' => 'Kitchen range hood.',                                         'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            // Entertainment
            ['id' => 24, 'category_id' => 5, 'icon' => 'fa-tv',            'name_vi' => 'Smart TV',                 'name_en' => 'Smart TV',                  'description_vi' => 'Smart TV man hinh lon (>=50 inch).',                              'description_en' => 'Large screen Smart TV (>=50 inch).',                          'is_common' => true,  'created_at' => now(), 'updated_at' => now()],
            ['id' => 25, 'category_id' => 5, 'icon' => 'fa-music',         'name_vi' => 'Loa keo Karaoke',          'name_en' => 'Karaoke speaker',           'description_vi' => 'Loa keo karaoke giai tri.',                                       'description_en' => 'Karaoke speaker for entertainment.',                          'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 26, 'category_id' => 5, 'icon' => 'fa-gamepad',       'name_vi' => 'May choi game',            'name_en' => 'Game console',              'description_vi' => 'May choi game console.',                                           'description_en' => 'Video game console.',                                         'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            // Outdoor
            ['id' => 27, 'category_id' => 6, 'icon' => 'fa-person-swimming', 'name_vi' => 'Be boi rieng',           'name_en' => 'Private pool',              'description_vi' => 'Be boi rieng tu trong khuon vien villa/can ho.',                  'description_en' => 'Private pool within the villa/apartment grounds.',            'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 28, 'category_id' => 6, 'icon' => 'fa-water',         'name_vi' => 'Be tao song',              'name_en' => 'Wave pool',                 'description_vi' => 'Be boi tao song dac biet.',                                       'description_en' => 'Special wave pool.',                                          'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 29, 'category_id' => 6, 'icon' => 'fa-umbrella',      'name_vi' => 'Mai che be boi',           'name_en' => 'Pool cover',                'description_vi' => 'Be boi co mai che, dung duoc ca khi troi mua.',                   'description_en' => 'Covered pool, usable in rain.',                               'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 30, 'category_id' => 6, 'icon' => 'fa-tree',          'name_vi' => 'San vuon',                 'name_en' => 'Garden',                    'description_vi' => 'Khong gian san vuon xanh mat, thoang dang.',                      'description_en' => 'Green and airy garden space.',                                'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 31, 'category_id' => 6, 'icon' => 'fa-chair',         'name_vi' => 'Ban ghe ngoai troi',       'name_en' => 'Outdoor furniture',         'description_vi' => 'Bo ban ghe an/nghi ngoai troi.',                                  'description_en' => 'Outdoor dining/lounge furniture set.',                        'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 32, 'category_id' => 6, 'icon' => 'fa-umbrella-beach','name_vi' => 'Ban cong/San thuong',      'name_en' => 'Balcony/Terrace',           'description_vi' => 'Ban cong hoac san thuong rieng.',                                 'description_en' => 'Private balcony or terrace.',                                 'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            // Transport
            ['id' => 33, 'category_id' => 7, 'icon' => 'fa-square-parking','name_vi' => 'Do xe mien phi',           'name_en' => 'Free parking',              'description_vi' => 'Bai do xe o to mien phi trong khuon vien.',                       'description_en' => 'Free car parking on premises.',                               'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            // Safety
            ['id' => 34, 'category_id' => 8, 'icon' => 'fa-camera',        'name_vi' => 'Camera an ninh',           'name_en' => 'Security camera',           'description_vi' => 'He thong camera an ninh 24/7.',                                   'description_en' => '24/7 security camera system.',                                'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 35, 'category_id' => 8, 'icon' => 'fa-door-closed',   'name_vi' => 'Khoa the dien tu',         'name_en' => 'Electronic lock',           'description_vi' => 'He thong khoa cua the tu hoac ma so.',                            'description_en' => 'Electronic card or PIN code door lock.',                      'is_common' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedFeatures(): void
    {
        DB::table('features')->insert([
            ['name_vi' => 'Phong ngu',       'name_en' => 'Bedroom',      'icon' => 'fa-bed',             'created_at' => now(), 'updated_at' => now()],
            ['name_vi' => 'Ban cong',        'name_en' => 'Balcony',      'icon' => 'fa-door-open',       'created_at' => now(), 'updated_at' => now()],
            ['name_vi' => 'Bep',             'name_en' => 'Kitchen',      'icon' => 'fa-utensils',        'created_at' => now(), 'updated_at' => now()],
            ['name_vi' => 'Sofa',            'name_en' => 'Sofa',         'icon' => 'fa-couch',           'created_at' => now(), 'updated_at' => now()],
            ['name_vi' => 'View bien',       'name_en' => 'Sea view',     'icon' => 'fa-water',           'created_at' => now(), 'updated_at' => now()],
            ['name_vi' => 'View thanh pho',  'name_en' => 'City view',    'icon' => 'fa-city',            'created_at' => now(), 'updated_at' => now()],
            ['name_vi' => 'San vuon',        'name_en' => 'Garden',       'icon' => 'fa-tree',            'created_at' => now(), 'updated_at' => now()],
            ['name_vi' => 'Ho boi',          'name_en' => 'Pool',         'icon' => 'fa-person-swimming', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedPaidServices(): void
    {
        DB::table('paid_services')->insert([
            ['slug' => 'private-chef',       'name_vi' => 'Dau bep rieng',        'name_en' => 'Private Chef',        'description_vi' => 'Dau bep chuyen nghiep nau tai nha, thuc don tu chon.',           'description_en' => 'Professional chef cooks at your place with a custom menu.', 'price_min' => 500000,  'price_max' => 1500000, 'price_unit' => 'bua/meal',     'icon' => 'fa-hat-chef',          'sort_order' => 1, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'bbq-setup',          'name_vi' => 'BBQ Setup',            'name_en' => 'BBQ Setup',           'description_vi' => 'Chuan bi dung cu, than, gia vi va thuc pham BBQ.',               'description_en' => 'Preparation of BBQ equipment, charcoal, seasoning and food.', 'price_min' => 300000, 'price_max' => 800000,  'price_unit' => 'lan/session',  'icon' => 'fa-fire',              'sort_order' => 2, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'birthday-decoration','name_vi' => 'Trang tri sinh nhat',  'name_en' => 'Birthday Decoration', 'description_vi' => 'Trang tri phong sinh nhat voi bong bay, banh kem.',              'description_en' => 'Birthday room decoration with balloons and cake.',          'price_min' => 500000,  'price_max' => 2000000, 'price_unit' => 'goi/package',  'icon' => 'fa-cake-candles',      'sort_order' => 3, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'cleaning',           'name_vi' => 'Don phong',            'name_en' => 'Room Cleaning',       'description_vi' => 'Dich vu don dep ve sinh phong hang ngay.',                       'description_en' => 'Daily room cleaning service.',                              'price_min' => 100000,  'price_max' => 300000,  'price_unit' => 'lan/session',  'icon' => 'fa-broom',             'sort_order' => 4, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'grocery-shopping',   'name_vi' => 'Di cho',               'name_en' => 'Grocery Shopping',    'description_vi' => 'Dich vu di cho mua thuc pham, hai san tuoi song.',               'description_en' => 'Grocery and fresh seafood shopping service.',               'price_min' => 100000,  'price_max' => 200000,  'price_unit' => 'lan/trip',     'icon' => 'fa-basket-shopping',   'sort_order' => 5, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'early-checkin',      'name_vi' => 'Check-in som',         'name_en' => 'Early Check-in',      'description_vi' => 'Nhan phong som truoc gio quy dinh.',                             'description_en' => 'Early check-in before the standard time.',                  'price_min' => 200000,  'price_max' => 500000,  'price_unit' => 'gio/hour',     'icon' => 'fa-clock',             'sort_order' => 6, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'late-checkout',      'name_vi' => 'Check-out muon',       'name_en' => 'Late Check-out',      'description_vi' => 'Tra phong muon hon gio quy dinh.',                               'description_en' => 'Late check-out after the standard time.',                   'price_min' => 200000,  'price_max' => 500000,  'price_unit' => 'gio/hour',     'icon' => 'fa-clock-rotate-left', 'sort_order' => 7, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'airport-transfer',   'name_vi' => 'Xe dua don',           'name_en' => 'Airport Transfer',    'description_vi' => 'Dich vu xe dua don san bay, nha ga.',                            'description_en' => 'Airport and station transfer service.',                     'price_min' => 500000,  'price_max' => 2000000, 'price_unit' => 'chuyen/trip',  'icon' => 'fa-van-shuttle',       'sort_order' => 8, 'status' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
