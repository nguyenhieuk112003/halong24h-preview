<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CruiseAndTourSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCruises();
        $this->seedCabins();
        $this->seedItineraries();
        $this->seedTouristServices();
    }

    private function seedCruises(): void
    {
        $cruises = [
            [
                'slug'           => 'ambassador',
                'name'           => 'Ambassador Cruise',
                'star_class'     => 5,
                'desc_vi'        => 'Du thuyen sang trong bac nhat vinh Ha Long voi 46 cabin, am thuc Michelin Star do bep truong John Burton-Race thiet ke. Hanh trinh qua hang Sung Sot, dao Ti Top va lang chai Cua Van.',
                'desc_en'        => 'The most luxurious cruise on Ha Long Bay with 46 cabins and Michelin Star cuisine by Chef John Burton-Race. Itinerary includes Sung Sot Cave, Ti Top Island and Cua Van fishing village.',
                'long_desc_vi'   => 'Ambassador Cruise la du thuyen 5 sao hang dau tai vinh Ha Long, noi tieng voi trai nghiem am thuc dang cap quoc te duoc thiet ke boi bep truong Michelin Star — John Burton-Race. Voi 46 cabin sang trong, tau so huu be Jacuzzi ngoai troi duy nhat tren vinh, san thuong 360 do panorama, phong Piano Lounge va cau kinh Sky Walk doc dao. Hanh trinh 2 ngay 1 dem dua du khach kham pha hang Sung Sot — hang dong lon nhat vinh Ha Long, chinh phuc dao Ti Top voi tam nhin toan canh vinh, va trai nghiem thuyen tre xuyen qua lang chai Cua Van.',
                'long_desc_en'   => 'Ambassador Cruise is a leading 5-star cruise in Ha Long Bay, renowned for its world-class culinary experience designed by Michelin Star Chef John Burton-Race. With 46 luxury cabins, the vessel features the only outdoor Jacuzzi on the bay, a 360-degree panoramic sundeck, Piano Lounge, and the unique Sky Walk glass bridge. The 2-day-1-night itinerary takes guests to explore Sung Sot Cave — the largest cave in Ha Long Bay, conquer Ti Top Island for panoramic bay views, and experience bamboo boats through Cua Van Fishing Village — a cultural heritage site.',
                'price_from'     => '3.800.000',
                'cabin_count'    => 46,
                'year_launched'  => 2019,
                'route_vi'       => 'Vinh Ha Long',
                'route_en'       => 'Ha Long Bay',
                'rating'         => 4.7,
                'review_count'   => 2850,
                'theme_color'    => '#C8A951',
                'image'          => 'images/cruises/ambassador.jpg',
                'gallery'        => json_encode(['images/cruises/ambassador.jpg']),
                'highlights_vi'  => json_encode(['Am thuc Michelin', 'Hang Sung Sot', 'Jacuzzi ngoai troi', 'Kayak', 'Cau muc dem', 'Cau kinh Sky Walk', 'Piano Lounge']),
                'highlights_en'  => json_encode(['Michelin cuisine', 'Sung Sot Cave', 'Outdoor Jacuzzi', 'Kayaking', 'Night squid fishing', 'Sky Walk glass bridge', 'Piano Lounge']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Jacuzzi', 'Spa', 'Piano Lounge', 'Sky Walk', 'Nha hang', 'Bar', 'Sundeck 360°', 'Phong Gym']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Jacuzzi', 'Spa', 'Piano Lounge', 'Sky Walk', 'Restaurant', 'Bar', '360° Sundeck', 'Gym']),
                'sort_order'     => 1,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'slug'           => 'paradise',
                'name'           => 'Paradise Elegance',
                'star_class'     => 5,
                'desc_vi'        => 'Kiet tac du thuyen ket hop phong cach hien dai va truyen thong Viet Nam. Noi bat voi piano bar, trung tam spa & wellness va dich vu butler rieng cho tung cabin.',
                'desc_en'        => 'A masterpiece cruise blending modern and traditional Vietnamese style. Features a piano bar, spa & wellness center and private butler service for each cabin.',
                'long_desc_vi'   => 'Paradise Elegance la niem tu hao cua doi tau Paradise Vietnam — du thuyen lon nhat, thoai mai nhat va sang trong nhat vinh Ha Long voi 31 cabin. Duoc thiet ke hai hoa giua phong cach hien dai va net truyen thong Viet Nam, tau so huu quay Piano Bar sang trong, trung tam Spa & Wellness dang cap, va dich vu Butler rieng biet. Du khach se duoc thuong thuc am thuc Viet — A — Au tinh te, tham gia lop nau an tren sundeck, tap Tai Chi buoi sang giua vinh, va kham pha hang Sung Sot, dao Ti Top, trai nuoi ngoc trai Tung Sau.',
                'long_desc_en'   => 'Paradise Elegance is the pride of the Paradise Vietnam fleet — the largest, most comfortable and luxurious cruise in Ha Long Bay with 31 cabins. Harmoniously designed between modern style and Vietnamese tradition, the vessel features an elegant Piano Bar, premium Spa & Wellness center, and exclusive Butler service. Guests enjoy refined Vietnamese-Asian-European cuisine, cooking classes on the sundeck, morning Tai Chi in the bay, and explore Sung Sot Cave, Ti Top Island, and Tung Sau Pearl Farm.',
                'price_from'     => '3.600.000',
                'cabin_count'    => 31,
                'year_launched'  => 2017,
                'route_vi'       => 'Vinh Ha Long',
                'route_en'       => 'Ha Long Bay',
                'rating'         => 4.8,
                'review_count'   => 3500,
                'theme_color'    => '#8B5CF6',
                'image'          => 'images/cruises/paradise.jpg',
                'gallery'        => json_encode(['images/cruises/paradise.jpg']),
                'highlights_vi'  => json_encode(['Piano bar', 'Spa & Wellness', 'Butler rieng', 'Tai Chi sang', 'Lang noi Cua Van', 'Trai ngoc trai', 'Lop nau an']),
                'highlights_en'  => json_encode(['Piano bar', 'Spa & Wellness', 'Private butler', 'Morning Tai Chi', 'Cua Van floating village', 'Pearl farm', 'Cooking class']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Spa & Wellness', 'Piano Bar', 'Butler', 'Nha hang', 'Sundeck', 'Thu vien']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Spa & Wellness', 'Piano Bar', 'Butler', 'Restaurant', 'Sundeck', 'Library']),
                'sort_order'     => 2,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'slug'           => 'stellar',
                'name'           => 'Stellar of the Seas',
                'star_class'     => 6,
                'desc_vi'        => 'Du thuyen 6 sao dang cap voi ho boi ngoai troi lon nhat vinh Ha Long (50m2), san mini golf, ham ruou vang va phong xi ga — trai nghiem nghi duong dinh cao tren mat nuoc.',
                'desc_en'        => 'A 6-star cruise featuring the largest outdoor pool in Ha Long Bay (50m2), mini golf, wine cellar and cigar lounge — the ultimate luxury experience on water.',
                'long_desc_vi'   => 'Stellar of the Seas thuoc Aclass Cruise Group la du thuyen 6 sao dau tien va duy nhat tai vinh Ha Long, dinh nghia lai tieu chuan nghi duong tren mat nuoc. Voi 22 cabin sieu sang, tau so huu ho boi ngoai troi lon nhat vinh (50m2), san mini golf, ham ruou vang Phap, phong xi ga Cuba, bar 360° va nha hang fine-dining 60 cho. Hanh trinh kham pha vinh Lan Ha — phien ban hoang so va yen binh hon cua vinh Ha Long.',
                'long_desc_en'   => 'Stellar of the Seas by Aclass Cruise Group is the first and only 6-star cruise in Ha Long Bay, redefining the standard of luxury on water. With 22 premium cabins, the vessel features the largest outdoor pool in the bay (50m2), mini golf course, French wine cellar, Cuban cigar lounge, 360° bar, and a 60-seat fine-dining restaurant. The itinerary explores Lan Ha Bay — a more pristine and peaceful version of Ha Long Bay.',
                'price_from'     => '4.500.000',
                'cabin_count'    => 22,
                'year_launched'  => 2018,
                'route_vi'       => 'Vinh Lan Ha',
                'route_en'       => 'Lan Ha Bay',
                'rating'         => 4.9,
                'review_count'   => 742,
                'theme_color'    => '#D4AF37',
                'image'          => 'images/cruises/stellar.jpg',
                'gallery'        => json_encode(['images/cruises/stellar.jpg']),
                'highlights_vi'  => json_encode(['Ho boi 50m2', 'Mini golf', 'Ham ruou vang', 'Phong xi ga', 'Spa cao cap', 'Bar 360°', 'Fine dining']),
                'highlights_en'  => json_encode(['50m2 pool', 'Mini golf', 'Wine cellar', 'Cigar lounge', 'Premium spa', '360° bar', 'Fine dining']),
                'amenities_vi'   => json_encode(['Ho boi 50m2', 'Mini Golf', 'Ham ruou', 'Phong xi ga', 'Spa', 'Gym', 'Bar 360°', 'Wi-Fi']),
                'amenities_en'   => json_encode(['50m2 Pool', 'Mini Golf', 'Wine Cellar', 'Cigar Lounge', 'Spa', 'Gym', '360° Bar', 'Wi-Fi']),
                'sort_order'     => 3,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'slug'           => 'athena',
                'name'           => 'Athena Luxury',
                'star_class'     => 5,
                'desc_vi'        => 'Du thuyen 5 sao thiet ke hien dai 3 tang voi 21 cabin, sundeck mo cung open bar va lounge ca phe. Lua chon hoan hao cho nhung ai yeu thich su tinh te va rieng tu.',
                'desc_en'        => 'A modern 3-deck 5-star cruise with 21 cabins, open sundeck bar and coffee lounge. Perfect for those seeking elegance and privacy.',
                'long_desc_vi'   => 'Athena Luxury la du thuyen 5 sao voi thiet ke hien dai 3 tang, mang den 21 cabin tien nghi sang trong. Diem nhan cua tau la sundeck mo thoang dang voi open bar va cafe lounge — noi hoan hao de ngam canh vinh Ha Long bat ky luc nao. Voi phong cach phuc vu tinh te va khong gian rieng tu, Athena Luxury la lua chon ly tuong cho cac cap doi, gia dinh nho va du khach yeu thich su yen tinh.',
                'long_desc_en'   => 'Athena Luxury is a 5-star cruise with a modern 3-deck design, offering 21 well-appointed luxury cabins. The highlight is the open sundeck with an open bar and cafe lounge — the perfect spot to enjoy Ha Long Bay views anytime. With refined service and private spaces, Athena Luxury is ideal for couples, small families, and travelers seeking tranquility.',
                'price_from'     => '2.800.000',
                'cabin_count'    => 21,
                'year_launched'  => 2018,
                'route_vi'       => 'Vinh Ha Long',
                'route_en'       => 'Ha Long Bay',
                'rating'         => 4.6,
                'review_count'   => 1280,
                'theme_color'    => '#2D6A4F',
                'image'          => 'images/cruises/athena.jpg',
                'gallery'        => json_encode(['images/cruises/athena.jpg']),
                'highlights_vi'  => json_encode(['Sundeck open bar', 'Cafe lounge', 'Sauna & Spa', 'Hang dong', 'Kayak', 'Cau muc dem', 'Nau an']),
                'highlights_en'  => json_encode(['Sundeck open bar', 'Cafe lounge', 'Sauna & Spa', 'Cave tour', 'Kayaking', 'Night squid fishing', 'Cooking class']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Spa & Sauna', 'Open Bar', 'Cafe Lounge', 'Nha hang', 'Sundeck', 'Karaoke']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Spa & Sauna', 'Open Bar', 'Cafe Lounge', 'Restaurant', 'Sundeck', 'Karaoke']),
                'sort_order'     => 4,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'slug'           => 'dragon-legend',
                'name'           => 'Dragon Legend',
                'star_class'     => 4,
                'desc_vi'        => 'Du thuyen chuyen khai thac tuyen Vinh Bai Tu Long yen tinh, it dong duc. Khong gian gan gui thien nhien, dich vu than thien va phong canh hoang so chua bi thuong mai hoa.',
                'desc_en'        => 'A cruise exploring the tranquil Bai Tu Long Bay, less crowded and commercialized. Intimate atmosphere, friendly service and pristine natural scenery.',
                'long_desc_vi'   => 'Dragon Legend thuoc Indochina Junk, chuyen khai thac tuyen Vinh Bai Tu Long — vung bien yen tinh va hoang so hon so voi vinh Ha Long chinh. Voi 24 cabin phong cach Dong Duong co dien, tau mang den khong gian gan gui va am cung. Hanh trinh dua du khach den hang Thien Canh Son voi nhung nhu da trieu nam, lang chai Vung Vieng noi tren mat nuoc, bai tam Ban Chan hoang so, va trai nghiem cheo kayak qua nhung hem da voi ky vi.',
                'long_desc_en'   => 'Dragon Legend by Indochina Junk specializes in Bai Tu Long Bay — a quieter and more pristine area compared to the main Ha Long Bay. With 24 Indochina-style cabins, the vessel offers an intimate and cozy atmosphere. The itinerary takes guests to Thien Canh Son Cave with million-year-old stalactites, Vung Vieng floating fishing village, pristine Ban Chan beach, and kayaking through majestic limestone gorges.',
                'price_from'     => '1.800.000',
                'cabin_count'    => 24,
                'year_launched'  => 2014,
                'route_vi'       => 'Vinh Bai Tu Long',
                'route_en'       => 'Bai Tu Long Bay',
                'rating'         => 4.5,
                'review_count'   => 980,
                'theme_color'    => '#0D9488',
                'image'          => 'images/cruises/dragon-legend.jpg',
                'gallery'        => json_encode(['images/cruises/dragon-legend.jpg']),
                'highlights_vi'  => json_encode(['Vinh Bai Tu Long', 'Hang Thien Canh Son', 'Lang chai Vung Vieng', 'Thuyen tre', 'Nau an', 'Bai tam hoang so', 'Kayak']),
                'highlights_en'  => json_encode(['Bai Tu Long Bay', 'Thien Canh Son Cave', 'Vung Vieng village', 'Bamboo boat', 'Cooking class', 'Pristine beach', 'Kayaking']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Sundeck', 'Nha hang', 'Bar', 'Thuyen tre', 'Kayak']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Sundeck', 'Restaurant', 'Bar', 'Bamboo boat', 'Kayak']),
                'sort_order'     => 5,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'slug'           => 'la-regina',
                'name'           => 'La Regina Legend',
                'star_class'     => 5,
                'desc_vi'        => 'Du thuyen 5 sao phong cach co dien voi tong go am ap va chi tiet dong thau tinh xao. So huu cabin sieu rong tu 45m2, hanh trinh kham pha vinh Lan Ha tuyet dep.',
                'desc_en'        => 'A classic-style 5-star cruise with warm wood tones and refined brass details. Features spacious cabins from 45m2, exploring the stunning Lan Ha Bay.',
                'long_desc_vi'   => 'La Regina Legend la du thuyen 5 sao ra mat nam 2018, gay an tuong boi phong cach thiet ke co dien sang trong voi tong go am ap va chi tiet dong thau tinh xao. Diem noi bat nhat la cac cabin sieu rong tu 45m2. Hanh trinh dua du khach kham pha vinh Lan Ha voi hang Sang Toi, hang Trung Trang, lang chai Viet Hai, va bai bien Ba Trai Dao tuyet dep.',
                'long_desc_en'   => 'La Regina Legend is a 5-star cruise launched in 2018, impressing with its classic luxury design featuring warm wood tones and refined brass details. The standout feature is the super-spacious cabins from 45m2. The itinerary takes guests through Lan Ha Bay with Dark & Bright Cave, Trung Trang Cave, Viet Hai fishing village, and the beautiful Ba Trai Dao beach.',
                'price_from'     => '3.200.000',
                'cabin_count'    => 20,
                'year_launched'  => 2018,
                'route_vi'       => 'Vinh Lan Ha',
                'route_en'       => 'Lan Ha Bay',
                'rating'         => 4.7,
                'review_count'   => 650,
                'theme_color'    => '#B45309',
                'image'          => 'images/cruises/la-regina.jpg',
                'gallery'        => json_encode(['images/cruises/la-regina.jpg']),
                'highlights_vi'  => json_encode(['Cabin 45m2', 'Vinh Lan Ha', 'Lop nau an', 'Jacuzzi & Spa', 'Bai Ba Trai Dao', 'Hang Trung Trang', 'Lang Viet Hai']),
                'highlights_en'  => json_encode(['45m2 cabin', 'Lan Ha Bay', 'Cooking class', 'Jacuzzi & Spa', 'Ba Trai Dao beach', 'Trung Trang Cave', 'Viet Hai village']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Jacuzzi', 'Spa', 'Nha hang', 'Bar', 'Sundeck', 'Phong Gym', 'Thu vien']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Jacuzzi', 'Spa', 'Restaurant', 'Bar', 'Sundeck', 'Gym', 'Library']),
                'sort_order'     => 6,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        foreach ($cruises as $cruise) {
            DB::table('cruises')->insert($cruise);
        }
    }

    private function seedCabins(): void
    {
        DB::table('cruise_cabins')->insert([
            // Ambassador (cruise_id = 1)
            ['cruise_id' => 1, 'name_vi' => 'Deluxe Balcony',    'name_en' => 'Deluxe Balcony',    'size' => '25m2', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '3.800.000', 'desc_vi' => 'Cabin tieu chuan voi ban cong rieng, cua kinh toan canh vinh',                  'desc_en' => 'Standard cabin with private balcony and panoramic bay windows',    'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'name_vi' => 'Executive Suite',    'name_en' => 'Executive Suite',    'size' => '38m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '5.200.000', 'desc_vi' => 'Suite cao cap voi phong khach rieng, bon tam view bien',                        'desc_en' => 'Premium suite with separate living area and sea-view bathtub',     'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'name_vi' => 'Ambassador Suite',   'name_en' => 'Ambassador Suite',   'size' => '52m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '7.500.000', 'desc_vi' => 'Suite dang cap nhat, ban cong rong, dich vu butler rieng',                      'desc_en' => 'Top-tier suite with spacious balcony and private butler',          'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            // Paradise (cruise_id = 2)
            ['cruise_id' => 2, 'name_vi' => 'Deluxe Balcony',      'name_en' => 'Deluxe Balcony',      'size' => '25m2', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '3.600.000', 'desc_vi' => 'Cabin tieu chuan ban cong rieng, view vinh',                                  'desc_en' => 'Standard cabin with private balcony and bay view',                 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 2, 'name_vi' => 'Executive Balcony',   'name_en' => 'Executive Balcony',   'size' => '25m2', 'bed_vi' => 'Giuong doi',               'bed_en' => 'Double bed',         'price' => '4.200.000', 'desc_vi' => 'Tang tren, tam nhin thoang dang hon',                                         'desc_en' => 'Upper deck with wider panoramic views',                            'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 2, 'name_vi' => 'Elegance Suite',      'name_en' => 'Elegance Suite',      'size' => '35m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '5.800.000', 'desc_vi' => 'Suite rong rai voi phong khach va bon tam view bien',                          'desc_en' => 'Spacious suite with living area and sea-view bathtub',             'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 2, 'name_vi' => "Captain's View Terrace", 'name_en' => "Captain's View Terrace", 'size' => '35m2', 'bed_vi' => 'Giuong King',       'bed_en' => 'King bed',           'price' => '6.500.000', 'desc_vi' => 'Suite dinh cao voi san thuong rieng, tam nhin 180°',                           'desc_en' => 'Top-tier suite with private terrace and 180° views',               'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            // Stellar (cruise_id = 3)
            ['cruise_id' => 3, 'name_vi' => 'Stellar Suite',       'name_en' => 'Stellar Suite',       'size' => '36m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '4.500.000', 'desc_vi' => 'Suite sang trong voi ban cong rieng view vinh Lan Ha',                         'desc_en' => 'Luxury suite with private balcony and Lan Ha Bay view',            'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 3, 'name_vi' => 'Captain Suite',       'name_en' => 'Captain Suite',       'size' => '46m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '6.800.000', 'desc_vi' => 'Suite cao cap voi phong khach, bon tam jacuzzi rieng',                         'desc_en' => 'Premium suite with living room and private jacuzzi bathtub',       'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 3, 'name_vi' => 'Presidential Suite',  'name_en' => 'Presidential Suite',  'size' => '60m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '9.500.000', 'desc_vi' => 'Suite tong thong, san thuong rieng, dich vu VIP',                              'desc_en' => 'Presidential suite with private terrace and VIP service',          'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            // Athena (cruise_id = 4)
            ['cruise_id' => 4, 'name_vi' => 'Deluxe Ocean View',   'name_en' => 'Deluxe Ocean View',   'size' => '22m2', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '2.800.000', 'desc_vi' => 'Cabin cua so lon, view bien',                                                'desc_en' => 'Large window cabin with sea view',                                 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 4, 'name_vi' => 'Premium Balcony',     'name_en' => 'Premium Balcony',     'size' => '28m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '3.800.000', 'desc_vi' => 'Cabin ban cong rieng, khong gian rong rai',                                    'desc_en' => 'Private balcony cabin with spacious layout',                       'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 4, 'name_vi' => 'Athena Suite',        'name_en' => 'Athena Suite',        'size' => '40m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '5.200.000', 'desc_vi' => 'Suite cao cap voi phong khach rieng biet',                                     'desc_en' => 'Premium suite with separate living area',                          'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            // Dragon Legend (cruise_id = 5)
            ['cruise_id' => 5, 'name_vi' => 'Deluxe Cabin',        'name_en' => 'Deluxe Cabin',        'size' => '18m2', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '1.800.000', 'desc_vi' => 'Cabin am cung phong cach Dong Duong',                                        'desc_en' => 'Cozy Indochina-style cabin',                                       'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 5, 'name_vi' => 'Premium Cabin',       'name_en' => 'Premium Cabin',       'size' => '22m2', 'bed_vi' => 'Giuong doi',               'bed_en' => 'Double bed',         'price' => '2.500.000', 'desc_vi' => 'Cabin rong hon, cua so lon view bien',                                        'desc_en' => 'Larger cabin with big windows and sea view',                       'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 5, 'name_vi' => 'Dragon Suite',        'name_en' => 'Dragon Suite',        'size' => '32m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '3.500.000', 'desc_vi' => 'Suite ban cong rieng, trang tri Dong Duong tinh te',                           'desc_en' => 'Suite with private balcony and refined Indochina decor',           'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            // La Regina (cruise_id = 6)
            ['cruise_id' => 6, 'name_vi' => 'Junior Suite',        'name_en' => 'Junior Suite',        'size' => '45m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '3.200.000', 'desc_vi' => 'Suite rong rai phong cach co dien, ban cong rieng',                            'desc_en' => 'Spacious classic-style suite with private balcony',                'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 6, 'name_vi' => 'Senior Suite',        'name_en' => 'Senior Suite',        'size' => '50m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '4.500.000', 'desc_vi' => 'Suite cao cap, bon tam view bien, noi that go quy',                            'desc_en' => 'Premium suite with sea-view bathtub and precious wood decor',      'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 6, 'name_vi' => 'Royal Suite',         'name_en' => 'Royal Suite',         'size' => '60m2', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '6.200.000', 'desc_vi' => 'Suite hoang gia, san thuong rieng, butler ca nhan',                            'desc_en' => 'Royal suite with private terrace and personal butler',             'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedItineraries(): void
    {
        DB::table('cruise_itineraries')->insert([
            // Ambassador
            ['cruise_id' => 1, 'day_number' => 1, 'title_vi' => 'Ngay 1: Ha Long — Hang Sung Sot — Dao Ti Top', 'title_en' => 'Day 1: Ha Long — Sung Sot Cave — Ti Top Island', 'items_vi' => json_encode(['11:30 — Nhan phong tai ben tau, welcome drink & gioi thieu an toan', '12:30 — An trua buffet hai san tuoi song tren tau', '14:00 — Tham quan hang Sung Sot — hang dong lon nhat vinh', '15:30 — Tam bien & leo nui dao Ti Top, ngam toan canh vinh', '17:00 — Tro ve tau, thu gian tai Jacuzzi ngoai troi', '18:00 — Lop nau an Viet Nam tren sundeck', '19:30 — Gala dinner voi thuc don Michelin Star', '21:00 — Cau muc dem, thuong thuc nhac song Piano Lounge']), 'items_en' => json_encode(['11:30 AM — Check-in at the pier, welcome drink & safety briefing', '12:30 PM — Fresh seafood buffet lunch onboard', '2:00 PM — Visit Sung Sot Cave — the largest cave in the bay', '3:30 PM — Swimming & hiking at Ti Top Island, panoramic bay views', '5:00 PM — Return to cruise, relax at outdoor Jacuzzi', '6:00 PM — Vietnamese cooking class on the sundeck', '7:30 PM — Gala dinner with Michelin Star menu', '9:00 PM — Night squid fishing, live music at Piano Lounge']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'day_number' => 2, 'title_vi' => 'Ngay 2: Lang chai Cua Van — Tro ve', 'title_en' => 'Day 2: Cua Van Fishing Village — Return', 'items_vi' => json_encode(['06:30 — Tai Chi buoi sang tren sundeck', '07:00 — An sang buffet phong cach quoc te', '08:00 — Thuyen tre kham pha lang chai Cua Van', '09:30 — Tra phong, thanh toan dich vu', '10:00 — Brunch nhe, ngam canh vinh Ha Long', '11:00 — Cap ben, ket thuc hanh trinh']), 'items_en' => json_encode(['6:30 AM — Morning Tai Chi on the sundeck', '7:00 AM — International-style breakfast buffet', '8:00 AM — Bamboo boat ride through Cua Van Fishing Village', '9:30 AM — Check out and settle bills', '10:00 AM — Light brunch while cruising Ha Long Bay', '11:00 AM — Disembark, end of journey']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            // Paradise
            ['cruise_id' => 2, 'day_number' => 1, 'title_vi' => 'Ngay 1: Ha Long — Trai ngoc trai — Hang Sung Sot', 'title_en' => 'Day 1: Ha Long — Pearl Farm — Sung Sot Cave', 'items_vi' => json_encode(['12:00 — Nhan phong, cocktail chao mung', '12:30 — An trua set menu Viet — A — Au', '14:30 — Cheo kayak tai trai ngoc trai Tung Sau', '16:00 — Tham quan hang Sung Sot', '17:30 — Tro ve tau, thu gian tai spa', '18:30 — Lop nau an tren sundeck voi bep truong', '19:30 — Dinner dac biet, piano live music', '21:00 — Cau muc dem hoac xem phim tren tau']), 'items_en' => json_encode(['12:00 PM — Check-in, welcome cocktail', '12:30 PM — Vietnamese-Asian-European set lunch', '2:30 PM — Kayaking at Tung Sau Pearl Farm', '4:00 PM — Visit Sung Sot Cave', '5:30 PM — Return to cruise, relax at spa', '6:30 PM — Cooking class on sundeck with the chef', '7:30 PM — Special dinner with live piano music', '9:00 PM — Night squid fishing or movie night']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 2, 'day_number' => 2, 'title_vi' => 'Ngay 2: Dao Ti Top — Tro ve', 'title_en' => 'Day 2: Ti Top Island — Return', 'items_vi' => json_encode(['06:00 — Tai Chi buoi sang giua vinh', '07:00 — An sang buffet', '08:00 — Tam bien & trekking dao Ti Top', '09:30 — Tra phong', '10:00 — Brunch, ngam canh khi tau ve ben', '11:30 — Cap ben, ket thuc hanh trinh']), 'items_en' => json_encode(['6:00 AM — Morning Tai Chi on the bay', '7:00 AM — Breakfast buffet', '8:00 AM — Swimming & trekking at Ti Top Island', '9:30 AM — Check out', '10:00 AM — Brunch, scenic cruising back', '11:30 AM — Disembark, end of journey']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            // Stellar
            ['cruise_id' => 3, 'day_number' => 1, 'title_vi' => 'Ngay 1: Vinh Lan Ha — Hang Sang Toi — Ao Ech', 'title_en' => 'Day 1: Lan Ha Bay — Dark & Bright Cave — Ao Ech', 'items_vi' => json_encode(['11:30 — Nhan phong tai Tuan Chau Marina, welcome champagne', '12:30 — Fine dining lunch tren tau', '14:30 — Thuyen tre kham pha hang Sang Toi', '16:00 — Cheo kayak khu vuc Ao Ech', '17:00 — Tam bien tai bai rieng', '18:00 — Cocktail tren bar 360°, ngam hoang hon', '19:30 — BBQ dinner tren sundeck', '21:00 — Cau muc, thuong thuc ruou vang tai ham ruou']), 'items_en' => json_encode(['11:30 AM — Check-in at Tuan Chau Marina, welcome champagne', '12:30 PM — Fine dining lunch onboard', '2:30 PM — Bamboo boat through Dark & Bright Cave', '4:00 PM — Kayaking in Ao Ech area', '5:00 PM — Swimming at private beach', '6:00 PM — Cocktails at 360° bar, sunset viewing', '7:30 PM — BBQ dinner on sundeck', '9:00 PM — Squid fishing, wine tasting at the cellar']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 3, 'day_number' => 2, 'title_vi' => 'Ngay 2: Boi sang — Tro ve', 'title_en' => 'Day 2: Morning Swim — Return', 'items_vi' => json_encode(['06:00 — Tai Chi buoi sang ben ho boi', '07:00 — An sang buffet cao cap', '08:00 — Boi tai ho boi ngoai troi 50m2', '09:00 — Mini golf tren sundeck', '09:30 — Tra phong', '10:30 — Brunch nhe khi tau ve ben', '11:30 — Cap ben Tuan Chau']), 'items_en' => json_encode(['6:00 AM — Morning Tai Chi by the pool', '7:00 AM — Premium breakfast buffet', '8:00 AM — Swimming in the 50m2 outdoor pool', '9:00 AM — Mini golf on the sundeck', '9:30 AM — Check out', '10:30 AM — Light brunch while cruising back', '11:30 AM — Disembark at Tuan Chau']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            // Athena
            ['cruise_id' => 4, 'day_number' => 1, 'title_vi' => 'Ngay 1: Ha Long — Hang Luon — Bai tam', 'title_en' => 'Day 1: Ha Long — Luon Cave — Beach', 'items_vi' => json_encode(['12:00 — Nhan phong, welcome drink tai cafe lounge', '12:30 — An trua set menu tren tau', '14:30 — Tham quan hang Luon bang thuyen tre', '16:00 — Tam bien tai bai rieng', '17:00 — Thu gian tai spa & sauna', '18:00 — Happy hour tai sundeck open bar', '19:30 — Dinner, thuong thuc do uong', '21:00 — Cau muc dem, karaoke']), 'items_en' => json_encode(['12:00 PM — Check-in, welcome drink at cafe lounge', '12:30 PM — Set lunch onboard', '2:30 PM — Visit Luon Cave by bamboo boat', '4:00 PM — Swimming at private beach', '5:00 PM — Relax at spa & sauna', '6:00 PM — Happy hour at sundeck open bar', '7:30 PM — Dinner with drinks', '9:00 PM — Night squid fishing, karaoke']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 4, 'day_number' => 2, 'title_vi' => 'Ngay 2: Kayak — Tro ve', 'title_en' => 'Day 2: Kayaking — Return', 'items_vi' => json_encode(['06:30 — Tai Chi buoi sang', '07:00 — An sang buffet', '08:00 — Cheo kayak kham pha vinh', '09:30 — Tra phong', '10:30 — Brunch, ngam canh', '11:00 — Cap ben']), 'items_en' => json_encode(['6:30 AM — Morning Tai Chi', '7:00 AM — Breakfast buffet', '8:00 AM — Kayaking to explore the bay', '9:30 AM — Check out', '10:30 AM — Brunch, scenic views', '11:00 AM — Disembark']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            // Dragon Legend
            ['cruise_id' => 5, 'day_number' => 1, 'title_vi' => 'Ngay 1: Bai Tu Long — Hang Thien Canh Son', 'title_en' => 'Day 1: Bai Tu Long — Thien Canh Son Cave', 'items_vi' => json_encode(['12:00 — Nhan phong tai Hon Gai, welcome drink', '12:30 — An trua hai san tuoi', '14:30 — Tham quan hang Thien Canh Son', '16:00 — Cheo kayak qua hem da voi', '17:00 — Tam bien bai Ban Chan', '18:00 — Trinh dien nau an tren sundeck', '19:30 — Dinner hai san BBQ', '21:00 — Cau muc dem, tro chuyen quanh tau']), 'items_en' => json_encode(['12:00 PM — Check-in at Hon Gai, welcome drink', '12:30 PM — Fresh seafood lunch', '2:30 PM — Visit Thien Canh Son Cave', '4:00 PM — Kayaking through limestone gorges', '5:00 PM — Swimming at Ban Chan beach', '6:00 PM — Cooking demonstration on sundeck', '7:30 PM — Seafood BBQ dinner', '9:00 PM — Night squid fishing, socializing onboard']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 5, 'day_number' => 2, 'title_vi' => 'Ngay 2: Lang chai Vung Vieng — Tro ve', 'title_en' => 'Day 2: Vung Vieng Village — Return', 'items_vi' => json_encode(['06:30 — Tai Chi buoi sang', '07:00 — An sang', '08:00 — Thuyen tre tham lang chai Vung Vieng', '09:30 — Tra phong', '10:00 — Brunch nhe', '11:00 — Cap ben Hon Gai']), 'items_en' => json_encode(['6:30 AM — Morning Tai Chi', '7:00 AM — Breakfast', '8:00 AM — Bamboo boat to Vung Vieng fishing village', '9:30 AM — Check out', '10:00 AM — Light brunch', '11:00 AM — Disembark at Hon Gai']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            // La Regina
            ['cruise_id' => 6, 'day_number' => 1, 'title_vi' => 'Ngay 1: Vinh Lan Ha — Hang Sang Toi — Bai Ba Trai Dao', 'title_en' => 'Day 1: Lan Ha Bay — Dark & Bright Cave — Ba Trai Dao', 'items_vi' => json_encode(['11:30 — Nhan phong tai ben Got, welcome drink', '12:00 — An trua tren tau khi ngam canh Lan Ha', '14:00 — Thuyen tre kham pha hang Sang Toi', '15:30 — Tam bien bai Ba Trai Dao', '16:30 — Cheo kayak quanh cac hon dao da voi', '17:30 — Lop nau an tren sundeck', '19:00 — Dinner co dien phong cach Phap — Viet', '21:00 — Cau muc dem, thu gian jacuzzi']), 'items_en' => json_encode(['11:30 AM — Check-in at Got pier, welcome drink', '12:00 PM — Lunch onboard while cruising Lan Ha Bay', '2:00 PM — Bamboo boat through Dark & Bright Cave', '3:30 PM — Swimming at Ba Trai Dao beach', '4:30 PM — Kayaking around limestone islands', '5:30 PM — Cooking class on the sundeck', '7:00 PM — Classic French-Vietnamese dinner', '9:00 PM — Night squid fishing, jacuzzi relaxation']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 6, 'day_number' => 2, 'title_vi' => 'Ngay 2: Hang Trung Trang — Tro ve', 'title_en' => 'Day 2: Trung Trang Cave — Return', 'items_vi' => json_encode(['06:30 — Tai Chi buoi sang', '07:00 — An sang buffet', '08:00 — Tham quan hang Trung Trang tren dao Cat Ba', '09:30 — Tra phong', '10:00 — Brunch, ngam vinh Lan Ha', '11:30 — Cap ben']), 'items_en' => json_encode(['6:30 AM — Morning Tai Chi', '7:00 AM — Breakfast buffet', '8:00 AM — Visit Trung Trang Cave on Cat Ba Island', '9:30 AM — Check out', '10:00 AM — Brunch, Lan Ha Bay views', '11:30 AM — Disembark']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedTouristServices(): void
    {
        DB::table('tourist_services')->insert([
            ['slug' => 'queen-cable-car',    'name_vi' => 'Cap Treo Nu Hoang',           'name_en' => 'Queen Cable Car',       'desc_vi' => 'He thong cap treo 2 tang dau tien tai Viet Nam voi 99 cabin hien dai, dua du khach bay tren Vinh Ha Long o do cao gan 200m. Trai nghiem ngam toan canh vinh tu tren cao tuyet dep.',                                              'desc_en' => 'Vietnam\'s first dual-story cable car system with 99 modern cabins, taking visitors across Ha Long Bay at nearly 200m height. Experience stunning panoramic views of the bay from above.',                                    'price_adult' => 380000, 'price_child' => 280000, 'image' => 'images/services/queen-cable-car.jpg',    'icon' => 'bi-wind',              'highlights_vi' => json_encode(['Cap treo 2 tang dau tien VN', 'Ngam toan canh Vinh Ha Long', '99 cabin hien dai', 'Do cao gan 200m']),                         'highlights_en' => json_encode(['First dual-story cable car in VN', 'Panoramic Ha Long Bay views', '99 modern cabins', 'Nearly 200m height']),                         'category_vi' => 'Ngam canh',       'category_en' => 'Sightseeing',    'rating' => 4.8, 'review_count' => 2450, 'is_combo' => false, 'is_active' => true, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'dragon-park',        'name_vi' => 'Cong Vien Rong Dragon Park',  'name_en' => 'Dragon Park',           'desc_vi' => 'Cong vien giai tri hang dau voi hon 20 tro choi cam giac manh dang cap quoc te. Trai nghiem Dragon\'s Run, Rhino Sling, Monster Spin va nhieu tro choi dinh cao khac.',                                                       'desc_en' => 'A leading amusement park with over 20 world-class thrilling rides. Experience Dragon\'s Run, Rhino Sling, Monster Spin and many more top-tier attractions.',                                                                   'price_adult' => 300000, 'price_child' => 200000, 'image' => 'images/services/dragon-park.png',        'icon' => 'bi-hurricane',         'highlights_vi' => json_encode(['20+ tro choi cam giac manh', 'Dragon\'s Run toc do cao', 'Phu hop moi lua tuoi', 'Dang cap quoc te']),                         'highlights_en' => json_encode(['20+ thrilling rides', 'High-speed Dragon\'s Run', 'Suitable for all ages', 'World-class standard']),                              'category_vi' => 'Giai tri',        'category_en' => 'Entertainment',  'rating' => 4.7, 'review_count' => 3120, 'is_combo' => false, 'is_active' => true, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'typhoon-water-park',  'name_vi' => 'Cong Vien Nuoc Typhoon',      'name_en' => 'Typhoon Water Park',    'desc_vi' => 'Thien duong nuoc nhiet doi voi 12 tro choi nuoc doc dao. Truot nuoc Thunder Falls, ho boi tao song Tsunami Spillway, Sun Pool va Magical Cove mang den trai nghiem mat lanh sang khoai.',                                        'desc_en' => 'A tropical water paradise with 12 unique water attractions. Thunder Falls water slides, Tsunami Spillway wave pool, Sun Pool and Magical Cove deliver refreshing cool experiences.',                                           'price_adult' => 350000, 'price_child' => 250000, 'image' => 'images/services/typhoon-water-park.jpg', 'icon' => 'bi-water',             'highlights_vi' => json_encode(['12 tro choi nuoc doc dao', 'Ho tao song nhan tao', 'Truot nuoc xoan oc', 'Khu vui choi tre em']),                             'highlights_en' => json_encode(['12 unique water rides', 'Artificial wave pool', 'Spiral water slides', 'Kids play area']),                                        'category_vi' => 'Cong vien nuoc',  'category_en' => 'Water Park',     'rating' => 4.6, 'review_count' => 1890, 'is_combo' => false, 'is_active' => true, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'mystic-hill',        'name_vi' => 'Doi Bi An & Sun Wheel',       'name_en' => 'Mystic Hill & Sun Wheel','desc_vi' => 'Kham pha Doi Bi An voi vong quay Sun Wheel cao 215m - bieu tuong cua Sun World Ha Long. Bao gom Game World, khu vui choi tre em Kidoland va Vuon Nhat Ban yen binh.',                                                    'desc_en' => 'Explore Mystic Hill with the 215m Sun Wheel - the iconic symbol of Sun World Ha Long. Includes Game World, Kidoland children\'s area and the serene Japanese Garden.',                                                        'price_adult' => 380000, 'price_child' => 280000, 'image' => 'images/services/sun-wheel.jpg',          'icon' => 'bi-ferris-wheel',      'highlights_vi' => json_encode(['Sun Wheel cao 215m', 'Vuon Nhat Ban', 'Game World & Kidoland', 'View toan canh Ha Long']),                                     'highlights_en' => json_encode(['215m Sun Wheel', 'Japanese Garden', 'Game World & Kidoland', 'Panoramic Ha Long view']),                                          'category_vi' => 'Kham pha',        'category_en' => 'Explore',        'rating' => 4.7, 'review_count' => 2100, 'is_combo' => false, 'is_active' => true, 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'combo-2-parks',      'name_vi' => 'Combo 2 Cong Vien',           'name_en' => '2-Park Combo',          'desc_vi' => 'Tiet kiem hon khi ket hop 2 cong vien trong cung mot ngay. Tu do lua chon giua Cap treo Nu Hoang, Dragon Park hoac Typhoon Water Park theo so thich.',                                                                      'desc_en' => 'Save more by combining 2 parks in one day. Freely choose between Queen Cable Car, Dragon Park or Typhoon Water Park based on your preference.',                                                                              'price_adult' => 500000, 'price_child' => 380000, 'image' => 'images/services/cable-car-overview.jpg', 'icon' => 'bi-ticket-perforated', 'highlights_vi' => json_encode(['Tu chon 2 cong vien', 'Tiet kiem den 30%', 'Su dung trong ngay', 'Linh hoat lua chon']),                                        'highlights_en' => json_encode(['Choose any 2 parks', 'Save up to 30%', 'Valid for 1 day', 'Flexible choices']),                                                   'category_vi' => 'Combo tiet kiem', 'category_en' => 'Value Combo',    'rating' => 4.9, 'review_count' => 4200, 'is_combo' => true,  'is_active' => true, 'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'combo-3-parks',      'name_vi' => 'Combo 3 Cong Vien',           'name_en' => '3-Park Combo',          'desc_vi' => 'Tron bo trai nghiem Sun World Ha Long! Combo bao gom ca 3 cong vien: Cap treo Nu Hoang, Dragon Park va Typhoon Water Park, su dung trong 2 ngay lien tiep.',                                                                  'desc_en' => 'The complete Sun World Ha Long experience! Combo includes all 3 parks: Queen Cable Car, Dragon Park and Typhoon Water Park, valid for 2 consecutive days.',                                                                   'price_adult' => 600000, 'price_child' => 450000, 'image' => 'images/services/typhoon-water-park.jpg', 'icon' => 'bi-stars',             'highlights_vi' => json_encode(['Tron bo 3 cong vien', 'Su dung 2 ngay lien tiep', 'Tiet kiem den 40%', 'Trai nghiem day du nhat']),                            'highlights_en' => json_encode(['All 3 parks included', 'Valid for 2 consecutive days', 'Save up to 40%', 'Most complete experience']),                            'category_vi' => 'Combo VIP',       'category_en' => 'VIP Combo',      'rating' => 4.9, 'review_count' => 3650, 'is_combo' => true,  'is_active' => true, 'sort_order' => 6, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
