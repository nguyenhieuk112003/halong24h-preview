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
            // ── 1. Ambassador Cruise I ──
            [
                'slug'           => 'ambassador-cruise-i',
                'name'           => 'Ambassador Cruise I',
                'star_class'     => 5,
                'desc_vi'        => 'Ambassador Cruise I la mot trong nhung du thuyen ngu dem rong va cao cap nhat vinh Ha Long, ra mat nam 2021. Tau so huu 46 cabin deu co ban cong hoac san ban cong rieng, twin panoramic sundecks, nha hang cao cap, Piano Lounge, bar, Jacuzzi ngoai troi, Atelier de Beaute Spa va dich vu butler/concierge. Hanh trinh kinh dien qua Luon Cave, Titov Island, Sung Sot Cave.',
                'desc_en'        => 'Ambassador Cruise I is one of the largest and most luxurious overnight cruises in Ha Long Bay, launched in 2021. The vessel features 46 cabins all with private balcony or terrace, twin panoramic sundecks, fine dining restaurant, Piano Lounge, bar, outdoor Jacuzzi, Atelier de Beaute Spa and butler/concierge service. Classic itinerary through Luon Cave, Titov Island, Sung Sot Cave.',
                'long_desc_vi'   => "Ambassador Cruise I la du thuyen ngu dem tuyen Vinh Ha Long, khai thac hanh trinh 2 ngay 1 dem va 3 ngay 2 dem. Day la mot trong nhung du thuyen ngu dem rong va cao cap cua Ha Long, co cabin voi ban cong hoac san ban cong rieng, cung twin panoramic sundecks, nha hang cao cap, Piano Lounge, bar, Jacuzzi ngoai troi, spa va dich vu butler/concierge. Tau ra mat nam 2021, suc chua khoang 120 khach.\n\nPhu hop nhom khach thich tuyen Ha Long kinh dien, muon di cac diem noi tieng nhu Luon Cave, Titov Island, Sung Sot Cave, dong thoi van muon trai nghiem du thuyen theo phong cach luxury. USP ro nhat la khong gian rong, cabin deu co balcony/terrace rieng, co Piano Lounge, spa, Jacuzzi, bua toi phong cach premium va chuong trinh toi nhu live music, happy hour, cau muc dem.\n\nChuong trinh 3N2D co them trai nghiem dac biet: chuyen sang Lavoya Boutique Cruise, tham Tung Sau Pearl Farm, kayaking va tham lang chai Cua Van — mot lang chai noi truyen thong cua Ha Long.",
                'long_desc_en'   => "Ambassador Cruise I is an overnight cruise on Ha Long Bay, operating 2-day-1-night and 3-day-2-night itineraries. One of the largest and most luxurious overnight cruises on Ha Long Bay, featuring cabins with private balcony or terrace, twin panoramic sundecks, fine dining restaurant, Piano Lounge, bar, outdoor Jacuzzi, spa and butler/concierge service. Launched in 2021, capacity approximately 120 guests.\n\nPerfect for guests who enjoy the classic Ha Long route, wanting to visit famous spots like Luon Cave, Titov Island, Sung Sot Cave while experiencing a luxury cruise style. The clearest USP is spacious layout, all cabins with private balcony/terrace, Piano Lounge, spa, Jacuzzi, premium dinner and evening programs like live music, happy hour, night squid fishing.\n\nThe 3D2N program adds a special experience: transfer to Lavoya Boutique Cruise, visit Tung Sau Pearl Farm, kayaking and Cua Van Fishing Village — a traditional floating village of Ha Long.",
                'price_from'     => '8.375.000',
                'price_2d1n'     => '8.375.000',
                'price_3d2n'     => '12.500.000',
                'cabin_count'    => 46,
                'guest_capacity' => 120,
                'year_launched'  => 2021,
                'route_vi'       => 'Vinh Ha Long',
                'route_en'       => 'Ha Long Bay',
                'theme_color'    => '#C8A951',
                'image'          => 'https://ambassadorcruise.com/wp-content/uploads/2025/10/AC1362.webp',
                'gallery'        => json_encode([
                    'https://ambassadorcruise.com/wp-content/uploads/2025/10/AC1362.webp',
                    'https://ambassadorcruise.com/wp-content/uploads/2025/10/ASC362.webp',
                ]),
                'highlights_vi'  => json_encode(['Cabin deu co balcony/terrace rieng', 'Jacuzzi ngoai troi', 'Piano Lounge & live music', 'Atelier de Beaute Spa (6 phong)', 'Premium dinner & cooking class', 'Twin panoramic sundecks 360°', 'Glass Bridge diem check-in', 'Cau muc dem']),
                'highlights_en'  => json_encode(['All cabins with private balcony/terrace', 'Outdoor Jacuzzi', 'Piano Lounge & live music', 'Atelier de Beaute Spa (6 rooms)', 'Premium dinner & cooking class', 'Twin 360° panoramic sundecks', 'Glass Bridge photo spot', 'Night squid fishing']),
                'amenities_vi'   => json_encode(['Luxury Restaurant', 'Piano Lounge', '2 Bars', 'Twin panoramic sundecks', 'Jacuzzi ngoai troi', 'Atelier de Beaute Spa (6 phong)', 'Glass Bridge', 'Wi-Fi', 'Butler/Concierge']),
                'amenities_en'   => json_encode(['Luxury Restaurant', 'Piano Lounge', '2 Bars', 'Twin panoramic sundecks', 'Outdoor Jacuzzi', 'Atelier de Beaute Spa (6 rooms)', 'Glass Bridge', 'Wi-Fi', 'Butler/Concierge']),
                'includes_vi'    => json_encode(['1 dem cabin/suite (2N1D) hoac 2 dem (3N2D)', 'Bua an day du: breakfast, lunch, dinner, light breakfast', '2 chai nuoc khoang/ngay trong cabin', 'Canapes', 'Tai Chi buoi sang', 'Cooking demonstration', 'Bamboo boat rowing', 'Ambassador Concierge service', 'Bao hiem', 'Thue, phi dich vu', 'Phi tham quan']),
                'includes_en'    => json_encode(['1 night cabin/suite (2D1N) or 2 nights (3D2N)', 'Full meals: breakfast, lunch, dinner, light breakfast', '2 mineral water bottles/day in cabin', 'Canapes', 'Morning Tai Chi', 'Cooking demonstration', 'Bamboo boat rowing', 'Ambassador Concierge service', 'Insurance', 'Tax & service fees', 'Entrance fees']),
                'excludes_vi'    => json_encode(['Ve may bay', 'Visa', 'Luu tru dat lien', 'Di chuyen den/tu Ha Long', 'Do uong', 'Kayaking (+15 USD)', 'Spa/massage (tu 35 USD)', 'Tip']),
                'excludes_en'    => json_encode(['Airfare', 'Visa', 'Onshore accommodation', 'Transfer to/from Ha Long', 'Beverages', 'Kayaking (+15 USD)', 'Spa/massage (from 35 USD)', 'Tips']),
                'sort_order'     => 1,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],

            // ── 2. Orchid Premium Cruise ──
            [
                'slug'           => 'orchid-premium',
                'name'           => 'Orchid Premium Cruise',
                'star_class'     => 5,
                'desc_vi'        => 'Du thuyen cao cap tuyen Lan Ha, rat hop phan khuc cap doi va honeymoon. Cabin lon voi ban cong rieng, goi 2N1D bao gom toan bo bua an, kayak, cooking demo, tai chi, cau muc dem, phi tham quan va bao hiem.',
                'desc_en'        => 'Premium cruise on Lan Ha Bay route, perfect for couples and honeymoon. Large cabins with private balcony, 2D1N package includes all meals, kayaking, cooking demo, tai chi, night squid fishing, sightseeing fees and insurance.',
                'long_desc_vi'   => 'Orchid Premium Cruise khai thac tuyen Lan Ha, pho bien voi chuong trinh 2 ngay 1 dem. Goi 2N1D bao gom toan bo bua an tren tau, kayak, cooking demonstration, tai chi, boi neu thoi tiet cho phep, cau muc dem, phi tham quan va bao hiem. Day la dong kha hop phan khuc cap doi/honeymoon voi cabin lon, ban cong rieng va cam giac sang trong.',
                'long_desc_en'   => 'Orchid Premium Cruise operates on the Lan Ha Bay route, popular with 2-day-1-night program. The 2D1N package includes all onboard meals, kayaking, cooking demonstration, tai chi, swimming (weather permitting), night squid fishing, entrance fees and insurance. An excellent choice for couples and honeymooners with large cabins, private balconies and a luxurious atmosphere.',
                'price_from'     => '6.370.000',
                'price_2d1n'     => '6.370.000',
                'price_3d2n'     => null,
                'cabin_count'    => 24,
                'guest_capacity' => 48,
                'year_launched'  => 2019,
                'route_vi'       => 'Vinh Lan Ha',
                'route_en'       => 'Lan Ha Bay',
                'theme_color'    => '#D946EF',
                'image'          => 'https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?w=800&q=80',
                'gallery'        => json_encode([
                    'https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?w=800&q=80',
                ]),
                'highlights_vi'  => json_encode(['Tuyen Lan Ha', 'Honeymoon', 'Ban cong rieng', 'Kayak', 'Cooking demo']),
                'highlights_en'  => json_encode(['Lan Ha route', 'Honeymoon', 'Private balcony', 'Kayaking', 'Cooking demo']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Spa', 'Nha hang', 'Bar', 'Sundeck', 'Kayak', 'Ban cong rieng']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Spa', 'Restaurant', 'Bar', 'Sundeck', 'Kayaking', 'Private Balcony']),
                'sort_order'     => 2,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],

            // ── 3. Paradise Elegance ──
            [
                'slug'           => 'paradise-elegance',
                'name'           => 'Paradise Elegance',
                'star_class'     => 5,
                'desc_vi'        => 'Niem tu hao cua doi tau Paradise Vietnam voi hon 15 nam kinh nghiem. Thiet ke hai hoa phong cach hien dai va truyen thong Viet Nam, noi bat voi piano bar, trung tam spa & wellness va dich vu Butler rieng cho tung cabin.',
                'desc_en'        => 'The pride of Paradise Vietnam fleet with over 15 years of experience. Harmonious design blending modern and traditional Vietnamese style, featuring piano bar, spa & wellness center and private Butler service for each cabin.',
                'long_desc_vi'   => 'Paradise Elegance la niem tu hao cua doi tau Paradise Vietnam — thuong hieu du thuyen lon nhat va uy tin nhat vinh Ha Long voi hon 15 nam hoat dong. Thiet ke tan co dien voi 31 cabin sang trong, tau so huu Piano Bar, trung tam Spa & Wellness dang cap, va dich vu Butler rieng biet. Goi uu dai cong khai tu 182 USD/nguoi cho 2 ngay 1 dem full board kem limousine Ha Noi — Ha Long khu hoi. Nhan dien thuong hieu manh va gia hien thi ro rang.',
                'long_desc_en'   => 'Paradise Elegance is the pride of the Paradise Vietnam fleet — the largest and most reputable cruise brand in Ha Long Bay with over 15 years of operation. Featuring neoclassical design with 31 luxury cabins, the vessel has a Piano Bar, premium Spa & Wellness center, and exclusive Butler service. Special package from 182 USD per person for 2D1N full board including Hanoi — Ha Long round-trip limousine. Strong brand recognition with transparent pricing.',
                'price_from'     => '4.550.000',
                'price_2d1n'     => '4.550.000',
                'price_3d2n'     => null,
                'cabin_count'    => 31,
                'guest_capacity' => 62,
                'year_launched'  => 2017,
                'route_vi'       => 'Vinh Ha Long',
                'route_en'       => 'Ha Long Bay',
                'theme_color'    => '#8B5CF6',
                'image'          => 'https://www.paradisevietnam.com/public/backend/uploads/Cabins/Elegance/Paradise_Elegance_-_Deluxe_Balcony_Double_2.jpg',
                'gallery'        => json_encode([
                    'https://www.paradisevietnam.com/public/backend/uploads/Cabins/Elegance/Paradise_Elegance_-_Deluxe_Balcony_Double_2.jpg',
                    'https://www.paradisevietnam.com/public/backend/uploads/Cabins/Elegance/Paradise_Elegance_-_Elegance_Balcony_Suite_2.jpg',
                ]),
                'highlights_vi'  => json_encode(['Piano Bar', 'Spa & Wellness', 'Butler rieng', 'Tai Chi sang', 'Lang noi Cua Van']),
                'highlights_en'  => json_encode(['Piano Bar', 'Spa & Wellness', 'Private Butler', 'Morning Tai Chi', 'Cua Van village']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Spa & Wellness', 'Piano Bar', 'Butler', 'Nha hang', 'Sundeck', 'Thu vien']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Spa & Wellness', 'Piano Bar', 'Butler', 'Restaurant', 'Sundeck', 'Library']),
                'sort_order'     => 3,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],

            // ── 4. Catherine Cruise ──
            [
                'slug'           => 'catherine-cruise',
                'name'           => 'Catherine Cruise',
                'star_class'     => 5,
                'desc_vi'        => 'Du thuyen sang trong vinh Ha Long voi hanh trinh 2N1D va 3N2D. Goi bao gom limousine 2 chieu Ha Noi — Ha Long, suite cao cap co bathroom rieng, toan bo bua an, kayak, sampan, cau muc, cooking demo, tai chi. Tien ich noi bat: swimming pool, gym, mini-golf, kids corner, spa, sauna, karaoke.',
                'desc_en'        => 'Luxury cruise on Ha Long Bay with 2D1N and 3D2N itineraries. Package includes round-trip Hanoi — Ha Long limousine, premium suite with private bathroom, all meals, kayak, sampan, squid fishing, cooking demo, tai chi. Facilities: swimming pool, gym, mini-golf, kids corner, spa, sauna, karaoke.',
                'long_desc_vi'   => 'Catherine Cruise khai thac tuyen Ha Long voi chuong trinh 2 ngay 1 dem va 3 ngay 2 dem. Hanh trinh 2N1D di Luon Cave, Titop Island, Sung Sot Cave. Goi bao gom limousine 2 chieu Ha Noi — Ha Long — Ha Noi, welcome drink, suite cao cap co bathroom rieng, toan bo bua an, kayak/sampan/cau muc, cooking demo, tai chi, va nhieu tien ich onboard nhu swimming pool, gym, mini-golf, kids corner, spa, sauna, karaoke, pool, bar, lounge. Tat ca phong deu co private balcony/terrace.',
                'long_desc_en'   => 'Catherine Cruise operates on Ha Long Bay with 2D1N and 3D2N programs. The 2D1N itinerary visits Luon Cave, Titop Island, Sung Sot Cave. Package includes round-trip Hanoi — Ha Long — Hanoi limousine, welcome drink, premium suite with private bathroom, all meals, kayak/sampan/squid fishing, cooking demo, tai chi, and numerous onboard facilities including swimming pool, gym, mini-golf, kids corner, spa, sauna, karaoke, bar and lounge. All rooms feature private balcony/terrace.',
                'price_from'     => null,
                'price_2d1n'     => null,
                'price_3d2n'     => null,
                'cabin_count'    => 30,
                'guest_capacity' => 60,
                'year_launched'  => 2020,
                'route_vi'       => 'Vinh Ha Long',
                'route_en'       => 'Ha Long Bay',
                'theme_color'    => '#F59E0B',
                'image'          => 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=800&q=80',
                'gallery'        => json_encode([
                    'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=800&q=80',
                ]),
                'highlights_vi'  => json_encode(['Limousine khu hoi', 'Swimming pool', 'Mini-golf', 'Spa & Sauna', 'Karaoke']),
                'highlights_en'  => json_encode(['Round-trip limousine', 'Swimming pool', 'Mini-golf', 'Spa & Sauna', 'Karaoke']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Ho boi', 'Gym', 'Mini-golf', 'Kids corner', 'Spa', 'Sauna', 'Karaoke', 'Bar', 'Lounge']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Pool', 'Gym', 'Mini-golf', 'Kids corner', 'Spa', 'Sauna', 'Karaoke', 'Bar', 'Lounge']),
                'sort_order'     => 4,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],

            // ── 5. Heritage Cruises Binh Chuan ──
            [
                'slug'           => 'heritage-cruises',
                'name'           => 'Heritage Cruises Binh Chuan',
                'star_class'     => 5,
                'desc_vi'        => 'Du thuyen boutique dau tien cua Viet Nam, lay cam hung tu con tau lich su Binh Chuan thap nien 1920. Chi 20 suite sang trong phong cach Dong Duong co dien, phuc vu 40-60 khach. Khai thac cac hai trinh 1-3 dem tren vinh Lan Ha va Cat Ba.',
                'desc_en'        => 'Vietnam\'s first boutique cruise, inspired by the historic 1920s Binh Chuan vessel. Only 20 elegant suites in refined Indochina classic style, serving 40-60 guests. Operates 1-3 night itineraries on Lan Ha Bay and Cat Ba.',
                'long_desc_vi'   => 'Heritage Cruises Binh Chuan la du thuyen boutique dau tien cua Viet Nam, lay cam hung tu con tau lich su Binh Chuan cua doanh nhan Bach Thai Buoi thap nien 1920. Chi 20 suite sang trong (gom Delta, Ocean, Captain va Regal Suite) deu co ban cong rieng va phong tam Jacuzzi. Tau so huu nha hang Le Tonkin, nha hang L\'Indochine, ham ruou Bach Dang, spa White Lotus, ho boi La Piscine, phong tranh L\'Art de l\'Annam va thu vien Bach Thai Buoi. Hanh trinh kham pha quan dao Cat Ba, vinh Lan Ha. San pham dep cho nhom "premium boutique cruise".',
                'long_desc_en'   => 'Heritage Cruises Binh Chuan is Vietnam\'s first boutique cruise, inspired by the historic Binh Chuan vessel of entrepreneur Bach Thai Buoi from the 1920s. Only 20 elegant suites (Delta, Ocean, Captain and Regal) all with private balconies and Jacuzzi bathrooms. Features Le Tonkin Restaurant, L\'Indochine Restaurant, Bach Dang Wine Cellar, White Lotus Spa, La Piscine pool, L\'Art de l\'Annam art gallery, and Bach Thai Buoi Library. Itineraries explore Cat Ba Archipelago and Lan Ha Bay.',
                'price_from'     => null,
                'price_2d1n'     => null,
                'price_3d2n'     => null,
                'cabin_count'    => 20,
                'guest_capacity' => 50,
                'year_launched'  => 2019,
                'route_vi'       => 'Vinh Lan Ha — Cat Ba',
                'route_en'       => 'Lan Ha Bay — Cat Ba',
                'theme_color'    => '#B45309',
                'image'          => 'https://heritage-line.com/wp-content/uploads/2020/07/heritage-line-detailed-itinerary-halong-bay-bai-tu-long-available-ships-ship-violet.jpg',
                'gallery'        => json_encode([
                    'https://heritage-line.com/wp-content/uploads/2020/07/heritage-line-detailed-itinerary-halong-bay-bai-tu-long-available-ships-ship-violet.jpg',
                    'https://heritage-line.com/wp-content/uploads/2020/07/heritage-line-vietnam-bai-tu-long-halong-bay-ship-violet-journey5.jpg',
                ]),
                'highlights_vi'  => json_encode(['Boutique dau tien VN', 'Phong cach Dong Duong 1920s', 'Spa White Lotus', 'Kayak', 'Ho boi La Piscine']),
                'highlights_en'  => json_encode(['Vietnam\'s first boutique', '1920s Indochina style', 'White Lotus Spa', 'Kayaking', 'La Piscine Pool']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Spa White Lotus', 'Ho boi', 'Ham ruou', '2 Nha hang', 'Phong tranh', 'Thu vien', 'Jacuzzi trong phong']),
                'amenities_en'   => json_encode(['Wi-Fi', 'White Lotus Spa', 'Swimming Pool', 'Wine Cellar', '2 Restaurants', 'Art Gallery', 'Library', 'In-room Jacuzzi']),
                'sort_order'     => 5,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],

            // ── 6. Mila / MilaLux Cruise ──
            [
                'slug'           => 'mila-cruise',
                'name'           => 'Mila Cruise',
                'star_class'     => 5,
                'desc_vi'        => 'Du thuyen tam trung — kha tuyen Ha Long, co ca 2 ngay 1 dem va 3 ngay 2 dem. Hanh trinh 2N1D di Tuan Chau, Titov, Luon Cave, Sung Sot Cave. Hoat dong: kayaking, swimming, bamboo boat, cave exploring, happy hour, romantic dining, cooking class.',
                'desc_en'        => 'Mid-range to upper cruise on Ha Long Bay with 2D1N and 3D2N programs. Itinerary visits Tuan Chau, Titov, Luon Cave, Sung Sot Cave. Activities: kayaking, swimming, bamboo boat, cave exploring, happy hour, romantic dining, cooking class.',
                'long_desc_vi'   => 'Mila Cruise (con goi la MilaLux Cruise) khai thac tuyen Ha Long voi chuong trinh 2 ngay 1 dem va 3 ngay 2 dem. Hanh trinh 2N1D di Tuan Chau, Titov, Luon Cave, Sung Sot Cave. Hoat dong gom kayaking, swimming, bamboo boat, cave exploring, happy hour, romantic dining, cooking class. Tien ich: sundeck, restaurant, cuisine area, spa service, transportation. Lua chon de dat vao phan khuc tam trung–kha tren web.',
                'long_desc_en'   => 'Mila Cruise (also known as MilaLux Cruise) operates on Ha Long Bay with 2D1N and 3D2N programs. The 2D1N itinerary visits Tuan Chau, Titov Island, Luon Cave and Sung Sot Cave. Activities include kayaking, swimming, bamboo boat rides, cave exploring, happy hour, romantic dining and cooking class. Facilities: sundeck, restaurant, cuisine area, spa service and transportation.',
                'price_from'     => '4.650.000',
                'price_2d1n'     => '4.650.000',
                'price_3d2n'     => '7.500.000',
                'cabin_count'    => 20,
                'guest_capacity' => 40,
                'year_launched'  => 2020,
                'route_vi'       => 'Vinh Ha Long',
                'route_en'       => 'Ha Long Bay',
                'theme_color'    => '#0EA5E9',
                'image'          => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
                'gallery'        => json_encode([
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
                ]),
                'highlights_vi'  => json_encode(['Sundeck', 'Spa', 'Romantic dining', 'Kayak', 'Cooking class']),
                'highlights_en'  => json_encode(['Sundeck', 'Spa', 'Romantic dining', 'Kayaking', 'Cooking class']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Sundeck', 'Nha hang', 'Spa', 'Bar', 'Khu am thuc']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Sundeck', 'Restaurant', 'Spa', 'Bar', 'Cuisine Area']),
                'sort_order'     => 6,
                'is_active'      => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],

            // ── 7. Indochina Sails ──
            [
                'slug'           => 'indochina-sails',
                'name'           => 'Indochina Sails',
                'star_class'     => 4,
                'desc_vi'        => 'Du thuyen phong cach tau truyen thong Ha Long, co 2 ngay 1 dem va 3 ngay 2 dem. Goi 2N1D bao gom 1 dem phong luxury co bathroom rieng va dieu hoa, cac bua an day du, tai chi, cooking demo, huong dan vien tieng Anh, internet, bao hiem va phi dich vu.',
                'desc_en'        => 'Traditional-style Ha Long Bay cruise with 2D1N and 3D2N programs. 2D1N package includes 1 night luxury room with private bathroom and AC, all meals, tai chi, cooking demo, English guide, internet, insurance and service fees.',
                'long_desc_vi'   => 'Indochina Sails khai thac tuyen Ha Long voi chuong trinh 2 ngay 1 dem va 3 ngay 2 dem. Goi 2N1D gom 1 dem phong luxury co bathroom rieng va dieu hoa, 1 lunch + 1 dinner + 1 light breakfast + 1 brunch, tai chi, cooking demonstration, guide tieng Anh, internet tren tau, dung cac tien ich tau, bao hiem va phi dich vu. Lua chon kha on cho nhom khach thich phong cach tau truyen thong Ha Long, thuoc nhom "classic luxury cruise".',
                'long_desc_en'   => 'Indochina Sails operates on Ha Long Bay with 2D1N and 3D2N itineraries. The 2D1N package includes 1 night in a luxury cabin with private bathroom and AC, 1 lunch + 1 dinner + 1 light breakfast + 1 brunch, tai chi, cooking demonstration, English-speaking guide, onboard internet, use of all ship facilities, insurance and service fees. A solid choice for guests who enjoy the traditional Ha Long junk-style cruise experience — a "classic luxury cruise".',
                'price_from'     => '5.500.000',
                'price_2d1n'     => '5.500.000',
                'price_3d2n'     => '9.000.000',
                'cabin_count'    => 24,
                'guest_capacity' => 48,
                'year_launched'  => 2010,
                'route_vi'       => 'Vinh Ha Long',
                'route_en'       => 'Ha Long Bay',
                'theme_color'    => '#2D6A4F',
                'image'          => 'https://images.unsplash.com/photo-1528127269322-539801943592?w=800&q=80',
                'gallery'        => json_encode([
                    'https://images.unsplash.com/photo-1528127269322-539801943592?w=800&q=80',
                ]),
                'highlights_vi'  => json_encode(['Phong cach tau truyen thong', 'Tai Chi sang', 'Cooking demo', 'Kayak', 'Guide tieng Anh']),
                'highlights_en'  => json_encode(['Traditional junk style', 'Morning Tai Chi', 'Cooking demo', 'Kayaking', 'English guide']),
                'amenities_vi'   => json_encode(['Wi-Fi', 'Nha hang', 'Bar', 'Sundeck', 'Kayak']),
                'amenities_en'   => json_encode(['Wi-Fi', 'Restaurant', 'Bar', 'Sundeck', 'Kayaking']),
                'sort_order'     => 7,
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
            // Ambassador Cruise I (cruise_id = 1) — 46 cabins total
            ['cruise_id' => 1, 'name_vi' => 'Ambassador Deluxe',   'name_en' => 'Ambassador Deluxe',   'size' => '30', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '8.375.000',  'desc_vi' => '18 cabin, main deck, ban cong rieng, satellite TV, bathroom rieng, walk-in closet, amenities & 2 chai nuoc khoang. Hang hop ly nhat cho khach muon toi uu ngan sach ma van co ban cong rieng.',                                                                 'desc_en' => '18 cabins, main deck, private balcony, satellite TV, en-suite bathroom, walk-in closet, amenities & 2 mineral water bottles. Best value option while still having a private balcony.',    'image' => 'https://ambassadorcruise.com/wp-content/uploads/2024/05/Ambassador-Deluxe-Cabin.jpg', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'name_vi' => 'Ambassador Premium',  'name_en' => 'Ambassador Premium',  'size' => '30', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '8.825.000',  'desc_vi' => '23 cabin, second & fourth deck, ban cong rieng, satellite TV, bathroom rieng, walk-in closet. Cung dien tich nhu Deluxe nhung vi tri tang cao hon, tam nhin thoang dang hon.',                                                                                    'desc_en' => '23 cabins, second & fourth deck, private balcony, satellite TV, en-suite bathroom, walk-in closet. Same size as Deluxe but higher deck position with better panoramic views.',            'image' => 'https://ambassadorcruise.com/wp-content/uploads/2024/05/Ambassador-Premium-Cabin.jpg', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'name_vi' => 'Ambassador Suite',    'name_en' => 'Ambassador Suite',    'size' => '42', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '9.500.000',  'desc_vi' => '2 cabin, upper deck, private terrace (thay vi balcony), bathroom rieng co bathtub, walk-in closet. Buoc sang nhom suite that su, hop cap doi, honeymoon.',                                                                                                         'desc_en' => '2 cabins, upper deck, private terrace (instead of balcony), en-suite bathroom with bathtub, walk-in closet. Truly a suite experience, perfect for couples and honeymooners.',             'image' => 'https://ambassadorcruise.com/wp-content/uploads/2024/05/Ambassador-Suite.jpg', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'name_vi' => 'Ambassador Captain Suite', 'name_en' => 'Ambassador Captain Suite', 'size' => '45', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '0', 'desc_vi' => '2 cabin, upper deck, private terrace, bathtub, satellite TV, walk-in closet. Rong hon Suite, tam nhin tuyet dep. Gia theo ngay — lien he de kiem tra.',                                                                                                  'desc_en' => '2 cabins, upper deck, private terrace, bathtub, satellite TV, walk-in closet. Larger than Suite with stunning views. Price varies by date — contact to check.',                           'image' => 'https://ambassadorcruise.com/wp-content/uploads/2024/05/Ambassador-Captain-Suite.jpg', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'name_vi' => 'Presidential Suite',  'name_en' => 'Presidential Suite',  'size' => '90', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '34.725.000', 'desc_vi' => '1 cabin duy nhat, fourth deck, 1 phong ngu + living room lon + working area + dining area + bathtub + furnished private terrace nhin toan canh vinh. Co goi Presidential Suite Package rieng voi dining service, room setup, qua tang, ruou, spa 60 phut va express check-in.', 'desc_en' => 'Only 1 cabin, fourth deck, 1 bedroom + large living room + working area + dining area + bathtub + furnished private terrace with full bay views. Exclusive Presidential Suite Package with dining service, room setup, gifts, wine, 60-min spa and express check-in.', 'image' => 'https://ambassadorcruise.com/wp-content/uploads/2024/05/Presidential-Suite.jpg', 'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],

            // Orchid Premium (cruise_id = 2)
            ['cruise_id' => 2, 'name_vi' => 'Suite Balcony',       'name_en' => 'Suite Balcony',       'size' => '28', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '6.370.000',  'desc_vi' => 'Suite ban cong rieng, hop cap doi',                                           'desc_en' => 'Balcony suite, perfect for couples',                               'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 2, 'name_vi' => 'Premium Suite Balcony', 'name_en' => 'Premium Suite Balcony', 'size' => '35', 'bed_vi' => 'Giuong King',         'bed_en' => 'King bed',           'price' => '7.020.000',  'desc_vi' => 'Suite cao cap voi khong gian rong rai va ban cong',                            'desc_en' => 'Premium suite with spacious layout and balcony',                   'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 2, 'name_vi' => 'Exclusive Suite',     'name_en' => 'Exclusive Suite',     'size' => '42', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '7.800.000',  'desc_vi' => 'Suite doc quyen, phong khach rieng va Jacuzzi',                                'desc_en' => 'Exclusive suite with private living room and Jacuzzi',             'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],

            // Paradise Elegance (cruise_id = 3)
            ['cruise_id' => 3, 'name_vi' => 'Deluxe Balcony',      'name_en' => 'Deluxe Balcony',      'size' => '25', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '4.550.000',  'desc_vi' => 'Cabin tieu chuan ban cong rieng, view vinh',                                   'desc_en' => 'Standard cabin with private balcony and bay view',                 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 3, 'name_vi' => 'Elegance Suite',      'name_en' => 'Elegance Suite',      'size' => '35', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '6.500.000',  'desc_vi' => 'Suite rong rai voi phong khach va bon tam view bien',                          'desc_en' => 'Spacious suite with living area and sea-view bathtub',             'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 3, 'name_vi' => "Captain's View Terrace", 'name_en' => "Captain's View Terrace", 'size' => '35', 'bed_vi' => 'Giuong King',       'bed_en' => 'King bed',           'price' => '7.800.000',  'desc_vi' => 'Suite dinh cao voi san thuong rieng, tam nhin 180',                            'desc_en' => 'Top-tier suite with private terrace and 180 views',                'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],

            // Catherine Cruise (cruise_id = 4)
            ['cruise_id' => 4, 'name_vi' => 'Deluxe Suite',        'name_en' => 'Deluxe Suite',        'size' => '28', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '0',          'desc_vi' => 'Suite tieu chuan voi ban cong rieng',                                          'desc_en' => 'Standard suite with private balcony',                              'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 4, 'name_vi' => 'Premium Suite',       'name_en' => 'Premium Suite',       'size' => '38', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '0',          'desc_vi' => 'Suite cao cap voi terrace rieng',                                              'desc_en' => 'Premium suite with private terrace',                               'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 4, 'name_vi' => 'Royal Suite',         'name_en' => 'Royal Suite',         'size' => '50', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '0',          'desc_vi' => 'Suite hoang gia voi phong khach rieng va jacuzzi',                              'desc_en' => 'Royal suite with private living room and jacuzzi',                 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],

            // Heritage Cruises (cruise_id = 5)
            ['cruise_id' => 5, 'name_vi' => 'Delta Suite',         'name_en' => 'Delta Suite',         'size' => '32', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '0',          'desc_vi' => 'Suite phong cach Dong Duong, ban cong rieng, phong tam Jacuzzi',               'desc_en' => 'Indochina-style suite with private balcony and Jacuzzi bathroom',  'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 5, 'name_vi' => 'Ocean Suite',         'name_en' => 'Ocean Suite',         'size' => '40', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '0',          'desc_vi' => 'Suite huong bien rong rai, noi that go quy co dien',                           'desc_en' => 'Spacious sea-facing suite with classic precious wood decor',       'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 5, 'name_vi' => 'Captain Suite',       'name_en' => 'Captain Suite',       'size' => '50', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '0',          'desc_vi' => 'Suite thuyen truong, phong khach rieng, Jacuzzi view bien',                     'desc_en' => 'Captain suite with private living area and sea-view Jacuzzi',      'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 5, 'name_vi' => 'Regal Suite',         'name_en' => 'Regal Suite',         'size' => '60', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '0',          'desc_vi' => 'Suite hoang gia, san thuong rieng, dich vu butler',                             'desc_en' => 'Regal suite with private terrace and butler service',              'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],

            // Mila Cruise (cruise_id = 6)
            ['cruise_id' => 6, 'name_vi' => 'Junior Suite Balcony', 'name_en' => 'Junior Suite Balcony', 'size' => '24', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '4.650.000', 'desc_vi' => 'Suite tieu chuan voi ban cong rieng',                                         'desc_en' => 'Standard suite with private balcony',                              'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 6, 'name_vi' => 'Senior Suite Balcony', 'name_en' => 'Senior Suite Balcony', 'size' => '32', 'bed_vi' => 'Giuong King',            'bed_en' => 'King bed',           'price' => '5.800.000', 'desc_vi' => 'Suite cao cap voi khong gian rong rai',                                        'desc_en' => 'Premium suite with spacious layout',                               'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Indochina Sails (cruise_id = 7)
            ['cruise_id' => 7, 'name_vi' => 'Luxury Cabin',        'name_en' => 'Luxury Cabin',        'size' => '22', 'bed_vi' => 'Giuong doi / 2 giuong don', 'bed_en' => 'Double / Twin beds', 'price' => '5.500.000', 'desc_vi' => 'Phong luxury co bathroom rieng va dieu hoa',                                   'desc_en' => 'Luxury cabin with private bathroom and AC',                        'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 7, 'name_vi' => 'Premium Cabin',       'name_en' => 'Premium Cabin',       'size' => '28', 'bed_vi' => 'Giuong King',              'bed_en' => 'King bed',           'price' => '7.200.000', 'desc_vi' => 'Phong premium voi khong gian rong rai hon',                                    'desc_en' => 'Premium cabin with more spacious layout',                          'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedItineraries(): void
    {
        DB::table('cruise_itineraries')->insert([
            // Ambassador Cruise I (cruise_id = 1) — 2D1N itinerary
            ['cruise_id' => 1, 'day_number' => 1, 'title_vi' => 'Ngay 1: Check-in — Luon Cave — Titov Island — Neo dem', 'title_en' => 'Day 1: Check-in — Luon Cave — Titov Island — Overnight', 'items_vi' => json_encode(['Check-in tai Ambassador\'s Lounge, Halong International Cruise Port', 'Len tau, welcome briefing tai Piano Lounge', 'An trua trong khi tau chay qua khu vuc nui da voi Ha Long', 'Tham quan Luon Cave — lua chon bamboo boat hoac kayaking', 'Dao Titov Island — tam bien hoac leo len dinh dao ngam toan canh vinh', 'Tau neo dem — cooking class, happy hour', 'Thu gian tai Jacuzzi ngoai troi hoac Atelier de Beaute Spa', 'Premium dinner tren sundeck (tuy thoi tiet), live band', 'Cau muc dem, uong do uong hoac xem phim trong cabin']), 'items_en' => json_encode(['Check-in at Ambassador\'s Lounge, Halong International Cruise Port', 'Board the cruise, welcome briefing at Piano Lounge', 'Lunch while cruising through Ha Long\'s limestone karst area', 'Visit Luon Cave — choose bamboo boat or kayaking', 'Titov Island — swim or hike to the summit for panoramic bay views', 'Cruise anchors overnight — cooking class, happy hour', 'Relax at outdoor Jacuzzi or Atelier de Beaute Spa', 'Premium dinner on sundeck (weather permitting), live band', 'Night squid fishing, drinks or movie in cabin']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'day_number' => 2, 'title_vi' => 'Ngay 2: Tai Chi — Sung Sot Cave — Tro ve', 'title_en' => 'Day 2: Tai Chi — Sung Sot Cave — Return', 'items_vi' => json_encode(['Tai Chi buoi sang som tren sundeck', 'An sang nhe (light breakfast)', 'Tham quan Sung Sot Cave — hang lon va noi bat nhat vinh', 'An sang day du tai nha hang', 'Lam thu tuc check-out', 'Tau tro ve, cap ben tai cang quoc te Ha Long']), 'items_en' => json_encode(['Early morning Tai Chi on sundeck', 'Light breakfast', 'Visit Sung Sot Cave — the largest and most spectacular cave in the bay', 'Full breakfast at the restaurant', 'Check-out procedures', 'Cruise returns, disembark at Ha Long International Port']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            // Ambassador Cruise I (cruise_id = 1) — 3D2N extra days
            ['cruise_id' => 1, 'day_number' => 12, 'title_vi' => '[3N2D] Ngay 2: Lavoya Cruise — Tung Sau Pearl Farm — Cua Van', 'title_en' => '[3D2N] Day 2: Lavoya Cruise — Tung Sau Pearl Farm — Cua Van', 'items_vi' => json_encode(['Chuyen sang Lavoya Boutique Cruise', 'Tham Tung Sau Pearl Farm — khu nuoi cay va che tac ngoc trai', 'Thoi gian kayaking tu do', 'An trua set menu Viet Nam tren tau ngay', 'Tham lang chai Cua Van — lang chai noi truyen thong cua Ha Long', 'Quay lai Ambassador Cruise I', 'Premium Gala Dinner tren sundeck', 'Nhac song, cau muc dem']), 'items_en' => json_encode(['Transfer to Lavoya Boutique Cruise', 'Visit Tung Sau Pearl Farm — pearl cultivation and crafting', 'Free kayaking time', 'Vietnamese set menu lunch on day cruise', 'Visit Cua Van Fishing Village — traditional floating village of Ha Long', 'Return to Ambassador Cruise I', 'Premium Gala Dinner on sundeck', 'Live music, night squid fishing']), 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 1, 'day_number' => 13, 'title_vi' => '[3N2D] Ngay 3: Tai Chi — Sung Sot Cave — Tro ve', 'title_en' => '[3D2N] Day 3: Tai Chi — Sung Sot Cave — Return', 'items_vi' => json_encode(['Tai Chi buoi sang tren sundeck', 'An sang nhe (light breakfast)', 'Tham quan Sung Sot Cave', 'An sang day du tren tau trong luc tro ve cang', 'Check-out va roi tau']), 'items_en' => json_encode(['Morning Tai Chi on sundeck', 'Light breakfast', 'Visit Sung Sot Cave', 'Full breakfast onboard while returning to port', 'Check-out and disembark']), 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],

            // Orchid Premium (cruise_id = 2)
            ['cruise_id' => 2, 'day_number' => 1, 'title_vi' => 'Ngay 1: Vinh Lan Ha — Kayak — Cau muc dem', 'title_en' => 'Day 1: Lan Ha Bay — Kayak — Night squid fishing', 'items_vi' => json_encode(['11:30 — Nhan phong, welcome drink', '12:30 — An trua tren tau', '14:30 — Cheo kayak kham pha vinh Lan Ha', '16:00 — Boi loi (neu thoi tiet cho phep)', '17:30 — Cooking demonstration', '19:00 — An toi sang trong tren tau', '21:00 — Cau muc dem']), 'items_en' => json_encode(['11:30 AM — Check-in, welcome drink', '12:30 PM — Lunch onboard', '2:30 PM — Kayaking to explore Lan Ha Bay', '4:00 PM — Swimming (weather permitting)', '5:30 PM — Cooking demonstration', '7:00 PM — Luxury dinner onboard', '9:00 PM — Night squid fishing']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 2, 'day_number' => 2, 'title_vi' => 'Ngay 2: Tai Chi — Tro ve', 'title_en' => 'Day 2: Tai Chi — Return', 'items_vi' => json_encode(['06:30 — Tai Chi buoi sang', '07:00 — An sang buffet', '08:30 — Ngam canh vinh Lan Ha', '09:30 — Tra phong', '10:30 — Brunch nhe', '11:30 — Cap ben']), 'items_en' => json_encode(['6:30 AM — Morning Tai Chi', '7:00 AM — Breakfast buffet', '8:30 AM — Scenic Lan Ha Bay cruising', '9:30 AM — Check out', '10:30 AM — Light brunch', '11:30 AM — Disembark']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Paradise Elegance (cruise_id = 3)
            ['cruise_id' => 3, 'day_number' => 1, 'title_vi' => 'Ngay 1: Ha Long — Sung Sot Cave — Piano Bar', 'title_en' => 'Day 1: Ha Long — Sung Sot Cave — Piano Bar', 'items_vi' => json_encode(['12:00 — Nhan phong, cocktail chao mung', '12:30 — An trua set menu Viet — A — Au', '14:30 — Cheo kayak tai trai ngoc trai', '16:00 — Tham quan hang Sung Sot', '17:30 — Thu gian tai spa', '18:30 — Lop nau an tren sundeck', '19:30 — Dinner dac biet, piano live music', '21:00 — Cau muc dem']), 'items_en' => json_encode(['12:00 PM — Check-in, welcome cocktail', '12:30 PM — Vietnamese-Asian-European set lunch', '2:30 PM — Kayaking at pearl farm', '4:00 PM — Visit Sung Sot Cave', '5:30 PM — Relax at spa', '6:30 PM — Cooking class on sundeck', '7:30 PM — Special dinner with live piano', '9:00 PM — Night squid fishing']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 3, 'day_number' => 2, 'title_vi' => 'Ngay 2: Tai Chi — Ti Top — Tro ve', 'title_en' => 'Day 2: Tai Chi — Ti Top — Return', 'items_vi' => json_encode(['06:00 — Tai Chi buoi sang', '07:00 — An sang buffet', '08:00 — Tam bien & trekking dao Ti Top', '09:30 — Tra phong', '10:00 — Brunch, ngam canh', '11:30 — Cap ben']), 'items_en' => json_encode(['6:00 AM — Morning Tai Chi', '7:00 AM — Breakfast buffet', '8:00 AM — Swimming & trekking at Ti Top Island', '9:30 AM — Check out', '10:00 AM — Brunch, scenic cruising', '11:30 AM — Disembark']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Catherine Cruise (cruise_id = 4)
            ['cruise_id' => 4, 'day_number' => 1, 'title_vi' => 'Ngay 1: Luon Cave — Titop Island — Sung Sot Cave', 'title_en' => 'Day 1: Luon Cave — Titop Island — Sung Sot Cave', 'items_vi' => json_encode(['08:00 — Limousine don tai Ha Noi', '11:30 — Nhan phong, welcome drink', '12:30 — An trua tren tau', '14:00 — Tham quan Luon Cave, cheo kayak/sampan', '15:30 — Dao Titop — tam bien & leo nui', '17:00 — Tham quan hang Sung Sot', '18:00 — Cooking demonstration, tai chi', '19:30 — An toi sang trong', '21:00 — Cau muc dem, karaoke']), 'items_en' => json_encode(['8:00 AM — Limousine pickup from Hanoi', '11:30 AM — Check-in, welcome drink', '12:30 PM — Lunch onboard', '2:00 PM — Visit Luon Cave, kayak/sampan', '3:30 PM — Titop Island — swimming & hiking', '5:00 PM — Explore Sung Sot Cave', '6:00 PM — Cooking demo, tai chi', '7:30 PM — Luxury dinner', '9:00 PM — Night squid fishing, karaoke']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 4, 'day_number' => 2, 'title_vi' => 'Ngay 2: Pool — Gym — Tro ve', 'title_en' => 'Day 2: Pool — Gym — Return', 'items_vi' => json_encode(['06:30 — Tai Chi buoi sang', '07:00 — An sang buffet', '08:00 — Boi tai swimming pool, gym, mini-golf', '09:30 — Tra phong', '10:30 — Brunch nhe', '11:30 — Cap ben', '14:00 — Limousine ve Ha Noi']), 'items_en' => json_encode(['6:30 AM — Morning Tai Chi', '7:00 AM — Breakfast buffet', '8:00 AM — Swimming pool, gym, mini-golf', '9:30 AM — Check out', '10:30 AM — Light brunch', '11:30 AM — Disembark', '2:00 PM — Limousine return to Hanoi']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Heritage Cruises (cruise_id = 5)
            ['cruise_id' => 5, 'day_number' => 1, 'title_vi' => 'Ngay 1: Vinh Lan Ha — Cat Ba — Hang dong', 'title_en' => 'Day 1: Lan Ha Bay — Cat Ba — Cave tour', 'items_vi' => json_encode(['11:00 — Nhan phong, welcome drink tai nha hang Le Tonkin', '12:00 — An trua phong cach Dong Duong tai L\'Indochine', '14:00 — Thuyen tre kham pha hang dong vinh Lan Ha', '15:30 — Cheo kayak giua cac hon dao', '16:30 — Tam bien bai hoang so', '17:30 — Thu gian tai spa White Lotus', '18:30 — Thuong thuc ruou tai ham Bach Dang', '19:30 — Dinner phong cach Dong Duong', '21:00 — Cau muc dem, doc sach tai thu vien']), 'items_en' => json_encode(['11:00 AM — Check-in, welcome drink at Le Tonkin', '12:00 PM — Indochina-style lunch at L\'Indochine', '2:00 PM — Bamboo boat cave exploration in Lan Ha Bay', '3:30 PM — Kayaking among islands', '4:30 PM — Swimming at pristine beach', '5:30 PM — Relax at White Lotus Spa', '6:30 PM — Wine tasting at Bach Dang Cellar', '7:30 PM — Indochina-style dinner', '9:00 PM — Night squid fishing, library']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 5, 'day_number' => 2, 'title_vi' => 'Ngay 2: Ho boi — Phong tranh — Tro ve', 'title_en' => 'Day 2: Pool — Art gallery — Return', 'items_vi' => json_encode(['06:00 — Tai Chi buoi sang ben ho boi La Piscine', '07:00 — An sang buffet tai Le Tonkin', '08:00 — Boi tai ho boi La Piscine', '09:30 — Tham quan phong tranh L\'Art de l\'Annam', '10:00 — Tra phong', '10:30 — Brunch nhe', '11:30 — Cap ben']), 'items_en' => json_encode(['6:00 AM — Morning Tai Chi by La Piscine pool', '7:00 AM — Breakfast at Le Tonkin', '8:00 AM — Swimming at La Piscine pool', '9:30 AM — Visit L\'Art de l\'Annam art gallery', '10:00 AM — Check out', '10:30 AM — Light brunch', '11:30 AM — Disembark']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Mila Cruise (cruise_id = 6)
            ['cruise_id' => 6, 'day_number' => 1, 'title_vi' => 'Ngay 1: Tuan Chau — Titov — Luon Cave — Sung Sot', 'title_en' => 'Day 1: Tuan Chau — Titov — Luon Cave — Sung Sot', 'items_vi' => json_encode(['11:30 — Nhan phong tai Tuan Chau, welcome drink', '12:30 — An trua tren tau', '14:00 — Dao Titov — tam bien, ngam canh', '15:30 — Tham quan Luon Cave bang bamboo boat', '16:30 — Kham pha hang Sung Sot', '18:00 — Happy hour, cooking class', '19:30 — Romantic dinner', '21:00 — Cau muc dem']), 'items_en' => json_encode(['11:30 AM — Check-in at Tuan Chau, welcome drink', '12:30 PM — Lunch onboard', '2:00 PM — Titov Island — swimming, sightseeing', '3:30 PM — Luon Cave by bamboo boat', '4:30 PM — Explore Sung Sot Cave', '6:00 PM — Happy hour, cooking class', '7:30 PM — Romantic dinner', '9:00 PM — Night squid fishing']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 6, 'day_number' => 2, 'title_vi' => 'Ngay 2: Kayak — Tro ve', 'title_en' => 'Day 2: Kayaking — Return', 'items_vi' => json_encode(['06:30 — Tai Chi buoi sang tren sundeck', '07:00 — An sang buffet', '08:00 — Cheo kayak kham pha vinh', '09:30 — Tra phong', '10:30 — Brunch nhe', '11:30 — Cap ben']), 'items_en' => json_encode(['6:30 AM — Morning Tai Chi on sundeck', '7:00 AM — Breakfast buffet', '8:00 AM — Kayaking to explore the bay', '9:30 AM — Check out', '10:30 AM — Light brunch', '11:30 AM — Disembark']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Indochina Sails (cruise_id = 7)
            ['cruise_id' => 7, 'day_number' => 1, 'title_vi' => 'Ngay 1: Ha Long — Hang dong — Kayak', 'title_en' => 'Day 1: Ha Long — Cave — Kayaking', 'items_vi' => json_encode(['12:00 — Nhan phong, welcome drink', '12:30 — An trua tren tau', '14:30 — Tham quan hang dong', '16:00 — Cheo kayak', '17:30 — Cooking demonstration', '19:00 — An toi', '21:00 — Cau muc dem']), 'items_en' => json_encode(['12:00 PM — Check-in, welcome drink', '12:30 PM — Lunch onboard', '2:30 PM — Cave exploration', '4:00 PM — Kayaking', '5:30 PM — Cooking demonstration', '7:00 PM — Dinner', '9:00 PM — Night squid fishing']), 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['cruise_id' => 7, 'day_number' => 2, 'title_vi' => 'Ngay 2: Tai Chi — Brunch — Tro ve', 'title_en' => 'Day 2: Tai Chi — Brunch — Return', 'items_vi' => json_encode(['06:30 — Tai Chi buoi sang', '07:00 — An sang nhe', '08:30 — Ngam canh vinh Ha Long', '09:30 — Tra phong', '10:00 — Brunch', '11:00 — Cap ben']), 'items_en' => json_encode(['6:30 AM — Morning Tai Chi', '7:00 AM — Light breakfast', '8:30 AM — Ha Long Bay scenic cruising', '9:30 AM — Check out', '10:00 AM — Brunch', '11:00 AM — Disembark']), 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function seedTouristServices(): void
    {
        DB::table('tourist_services')->insert([
            [
                'slug' => 'queen-cable-car',
                'name_vi' => 'Cap Treo Nu Hoang',
                'name_en' => 'Queen Cable Car',
                'desc_vi' => 'He thong cap treo 2 tang dau tien tai Viet Nam voi 99 cabin hien dai, dua du khach bay tren Vinh Ha Long o do cao gan 200m. Trai nghiem ngam toan canh vinh tu tren cao tuyet dep.',
                'desc_en' => 'Vietnam\'s first dual-story cable car system with 99 modern cabins, taking visitors across Ha Long Bay at nearly 200m height. Experience stunning panoramic views of the bay from above.',
                'price_adult' => 380000, 'price_child' => 280000,
                'image' => '/storage/services/queen-cable-car.jpg',
                'icon' => 'bi-wind',
                'highlights_vi' => json_encode(['Cap treo 2 tang dau tien Viet Nam', 'Ngam toan canh Vinh Ha Long', '99 cabin hien dai', 'Do cao gan 200m']),
                'highlights_en' => json_encode(['First dual-story cable car in VN', 'Panoramic Ha Long Bay views', '99 modern cabins', 'Nearly 200m height']),
                'category_vi' => 'Ngam canh', 'category_en' => 'Sightseeing',
                'rating' => 4.8, 'review_count' => 2450,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'dragon-park',
                'name_vi' => 'Cong Vien Rong (Dragon Park)',
                'name_en' => 'Dragon Park',
                'desc_vi' => 'Cong vien giai tri hang dau voi hon 30 tro choi cam giac manh dang cap quoc te. Trai nghiem Phi Long Than Toc — tau luon sieu toc dai nhat Dong Nam A 1,1km, toc do toi da 105km/h.',
                'desc_en' => 'A leading amusement park with over 30 world-class thrilling rides. Experience Dragon\'s Run — Southeast Asia\'s longest roller coaster at 1.1km, reaching 105km/h.',
                'price_adult' => 300000, 'price_child' => 200000,
                'image' => '/storage/services/dragon-park.jpg',
                'icon' => 'bi-hurricane',
                'highlights_vi' => json_encode(['30+ tro choi cam giac manh', 'Phi Long Than Toc dai 1,1km', 'Toc do toi da 105km/h', 'Dang cap quoc te']),
                'highlights_en' => json_encode(['30+ thrilling rides', '1.1km Dragon\'s Run coaster', 'Max speed 105km/h', 'World-class standard']),
                'category_vi' => 'Giai tri', 'category_en' => 'Entertainment',
                'rating' => 4.7, 'review_count' => 3120,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'typhoon-water-park',
                'name_vi' => 'Cong Vien Nuoc Typhoon',
                'name_en' => 'Typhoon Water Park',
                'desc_vi' => 'Thien duong nuoc nhiet doi voi 12 tro choi nuoc doc dao. Truot nuoc Thunder Falls, ho tao song Tsunami Spillway, Sun Pool va Magical Cove mang den trai nghiem mat lanh sang khoai.',
                'desc_en' => 'A tropical water paradise with 12 unique water attractions. Thunder Falls water slides, Tsunami Spillway wave pool, Sun Pool and Magical Cove deliver refreshing cool experiences.',
                'price_adult' => 350000, 'price_child' => 250000,
                'image' => '/storage/services/typhoon-water-park.jpg',
                'icon' => 'bi-water',
                'highlights_vi' => json_encode(['12 tro choi nuoc doc dao', 'Ho tao song nhan tao', 'Truot nuoc xoan oc', 'Khu vui choi tre em']),
                'highlights_en' => json_encode(['12 unique water rides', 'Artificial wave pool', 'Spiral water slides', 'Kids play area']),
                'category_vi' => 'Cong vien nuoc', 'category_en' => 'Water Park',
                'rating' => 4.6, 'review_count' => 1890,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 3,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'mystic-hill',
                'name_vi' => 'Doi Bi An & Sun Wheel',
                'name_en' => 'Mystic Hill & Sun Wheel',
                'desc_vi' => 'Kham pha Doi Bi An voi vong quay Sun Wheel cao 215m — bieu tuong cua Sun World Ha Long. Bao gom Game World, khu vui choi tre em Kidoland va Vuon Nhat Ban yen binh.',
                'desc_en' => 'Explore Mystic Hill with the 215m Sun Wheel — the iconic symbol of Sun World Ha Long. Includes Game World, Kidoland children\'s area and the serene Japanese Garden.',
                'price_adult' => 380000, 'price_child' => 280000,
                'image' => '/storage/services/sun-wheel.jpg',
                'icon' => 'bi-ferris-wheel',
                'highlights_vi' => json_encode(['Sun Wheel cao 215m', 'Vuon Nhat Ban', 'Game World & Kidoland', 'View toan canh Ha Long']),
                'highlights_en' => json_encode(['215m Sun Wheel', 'Japanese Garden', 'Game World & Kidoland', 'Panoramic Ha Long view']),
                'category_vi' => 'Kham pha', 'category_en' => 'Explore',
                'rating' => 4.7, 'review_count' => 2100,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 4,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'combo-2-parks',
                'name_vi' => 'Combo 2 Cong Vien',
                'name_en' => 'Combo 2 Parks',
                'desc_vi' => 'Tiet kiem hon khi ket hop 2 cong vien trong cung mot ngay. Tu do lua chon giua Cap Treo Nu Hoang, Dragon Park hoac Typhoon Water Park theo so thich.',
                'desc_en' => 'Save more by combining 2 parks in one day. Freely choose between Queen Cable Car, Dragon Park or Typhoon Water Park based on your preference.',
                'price_adult' => 500000, 'price_child' => 380000,
                'image' => '/storage/services/sun-world-overview.jpg',
                'icon' => 'bi-ticket-perforated',
                'highlights_vi' => json_encode(['Tu chon 2 cong vien', 'Tiet kiem den 30%', 'Su dung trong ngay', 'Linh hoat lua chon']),
                'highlights_en' => json_encode(['Choose any 2 parks', 'Save up to 30%', 'Valid for 1 day', 'Flexible choices']),
                'category_vi' => 'Combo tiet kiem', 'category_en' => 'Value Combo',
                'rating' => 4.9, 'review_count' => 4200,
                'is_combo' => true, 'is_active' => true, 'sort_order' => 5,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'combo-3-parks',
                'name_vi' => 'Combo 3 Cong Vien',
                'name_en' => 'Combo 3 Parks',
                'desc_vi' => 'Tron bo trai nghiem Sun World Ha Long! Combo bao gom ca 3 cong vien: Cap Treo Nu Hoang, Dragon Park va Typhoon Water Park, su dung trong 2 ngay lien tiep.',
                'desc_en' => 'The complete Sun World Ha Long experience! Combo includes all 3 parks: Queen Cable Car, Dragon Park and Typhoon Water Park, valid for 2 consecutive days.',
                'price_adult' => 600000, 'price_child' => 450000,
                'image' => '/storage/services/sun-world-combo3.jpg',
                'icon' => 'bi-stars',
                'highlights_vi' => json_encode(['Tron bo 3 cong vien', 'Su dung 2 ngay lien tiep', 'Tiet kiem den 40%', 'Trai nghiem day du nhat']),
                'highlights_en' => json_encode(['All 3 parks included', 'Valid for 2 consecutive days', 'Save up to 40%', 'Most complete experience']),
                'category_vi' => 'Combo VIP', 'category_en' => 'VIP Combo',
                'rating' => 4.9, 'review_count' => 3650,
                'is_combo' => true, 'is_active' => true, 'sort_order' => 6,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'bai-chay-beach',
                'name_vi' => 'Bai Tam Bai Chay',
                'name_en' => 'Bai Chay Beach',
                'desc_vi' => 'Bai tam nhan tao dai hon 1.000m voi cat trang min va nuoc bien trong xanh, nam giua dao Tuan Chau va Hon Gai. La trung tam du lich cua thanh pho Ha Long voi nhieu hoat dong giai tri, cho dem va am thuc hai san phong phu.',
                'desc_en' => 'An artificial beach stretching over 1,000m with fine white sand and clear blue water, situated between Tuan Chau Island and Hon Gai. The tourism hub of Ha Long City with entertainment, a vibrant night market, and abundant seafood dining.',
                'price_adult' => 0, 'price_child' => 0,
                'image' => '/storage/services/bai-chay-beach.jpg',
                'icon' => 'bi-umbrella',
                'highlights_vi' => json_encode(['Bai cat trang dai hon 1.000m', 'Cho dem Bai Chay 335 gian hang', 'Cau Bai Chay dai 1.106m', 'Am thuc hai san tuoi song', 'Mien phi ve vao']),
                'highlights_en' => json_encode(['White sand beach over 1,000m', 'Bai Chay Night Market — 335 stalls', '1,106m Bai Chay Bridge', 'Fresh seafood dining', 'Free admission']),
                'category_vi' => 'Bai bien', 'category_en' => 'Beach',
                'rating' => 4.3, 'review_count' => 5200,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 7,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'sung-sot-cave',
                'name_vi' => 'Hang Sung Sot',
                'name_en' => 'Sung Sot Cave (Surprise Cave)',
                'desc_vi' => 'Hang dong lon nhat Vinh Ha Long voi dien tich len den 10.000 m2, nam tren dao Bo Hon. Duoc nguoi Phap kham pha nam 1901. Gom 2 khoang lon: khoang ngoai rong nhu nha hat Opera, khoang trong du cho hang nghin nguoi voi tran cao 30m.',
                'desc_en' => 'The largest cave in Ha Long Bay spanning up to 10,000 m2, located on Bo Hon Island. Discovered by French explorers in 1901.',
                'price_adult' => 250000, 'price_child' => 125000,
                'image' => '/storage/services/sung-sot-cave.jpg',
                'icon' => 'bi-geo-alt',
                'highlights_vi' => json_encode(['Hang dong lon nhat Vinh Ha Long', '100 bac da dan len cua hang', '2 khoang rong lon — tran cao 30m', 'Nhu da hinh ngua, kiem, khung long']),
                'highlights_en' => json_encode(['Largest cave in Ha Long Bay', '100 stone steps to entrance', '2 massive chambers — 30m ceiling', 'Stalactites shaped like horses, swords']),
                'category_vi' => 'Hang dong', 'category_en' => 'Cave',
                'rating' => 4.6, 'review_count' => 8750,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 8,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'ti-top-island',
                'name_vi' => 'Dao Ti Top',
                'name_en' => 'Ti Top Island',
                'desc_vi' => 'Hon dao noi tieng nhat Vinh Ha Long, cach ben tau Bai Chay 7-8km ve phia dong nam. Noi bat voi bai cat trang hinh luoi liem va dinh nui co 400 bac thang.',
                'desc_en' => 'The most famous island in Ha Long Bay, located 7-8km southeast of Bai Chay wharf. Features a beautiful crescent-shaped white sand beach and a mountain peak with 400 steps.',
                'price_adult' => 250000, 'price_child' => 125000,
                'image' => '/storage/services/ti-top-island.jpg',
                'icon' => 'bi-sun',
                'highlights_vi' => json_encode(['Bai cat trang hinh luoi liem', 'Nuoc bien xanh ngoc', '400 bac thang len dinh', 'Boi loi, cheo kayak']),
                'highlights_en' => json_encode(['Crescent-shaped white sand beach', 'Crystal-clear emerald water', '400 steps to summit', 'Swimming, kayaking']),
                'category_vi' => 'Dao & Bai bien', 'category_en' => 'Island & Beach',
                'rating' => 4.5, 'review_count' => 7600,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 9,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'kayaking-halong',
                'name_vi' => 'Cheo Kayak Vinh Ha Long',
                'name_en' => 'Kayaking in Ha Long Bay',
                'desc_vi' => 'Trai nghiem cheo kayak xuyen qua cac hem da voi hung vi, kham pha cac hang dong, ho nuoc an, va lang chai noi tren Vinh Ha Long.',
                'desc_en' => 'Experience kayaking through majestic limestone gorges, exploring caves, hidden lagoons, and floating villages across Ha Long Bay.',
                'price_adult' => 200000, 'price_child' => 150000,
                'image' => '/storage/services/kayaking-halong.jpg',
                'icon' => 'bi-tsunami',
                'highlights_vi' => json_encode(['Xuyen qua hem da voi', 'Kham pha hang dong & ho nuoc an', 'Nhieu tuyen: Hang Luon, Ba Hang, Ao Ech', 'Phu hop moi trinh do']),
                'highlights_en' => json_encode(['Through limestone gorges', 'Explore caves & hidden lagoons', 'Routes: Luon Cave, Ba Hang, Frog Lagoon', 'Suitable for all levels']),
                'category_vi' => 'The thao nuoc', 'category_en' => 'Water Sports',
                'rating' => 4.7, 'review_count' => 6300,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 10,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'squid-fishing-night',
                'name_vi' => 'Cau Muc Dem Vinh Ha Long',
                'name_en' => 'Squid Fishing Night Tour',
                'desc_vi' => 'Trai nghiem doc dao cau muc vao ban dem ngay tren Vinh Ha Long. Duoi anh den cua tau, muc se bi thu hut va noi len mat nuoc.',
                'desc_en' => 'A unique experience of squid fishing at night right on Ha Long Bay. Under the boat lights, squid are attracted to the water surface.',
                'price_adult' => 150000, 'price_child' => 100000,
                'image' => '/storage/services/squid-fishing.jpg',
                'icon' => 'bi-moon-stars',
                'highlights_vi' => json_encode(['Cau muc duoi anh den tau', 'Thuong thuc muc tuoi che bien ngay', 'Khong gian lang man', 'Phu hop gia dinh va cap doi']),
                'highlights_en' => json_encode(['Fish squid under boat lights', 'Taste fresh squid prepared onboard', 'Romantic atmosphere', 'Great for families and couples']),
                'category_vi' => 'Tour dem', 'category_en' => 'Night Tour',
                'rating' => 4.4, 'review_count' => 3800,
                'is_combo' => false, 'is_active' => true, 'sort_order' => 11,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'slug' => 'seaplane-tour',
                'name_vi' => 'Thuy Phi Co Ngam Vinh Ha Long',
                'name_en' => 'Ha Long Bay Seaplane Tour',
                'desc_vi' => 'Bay ngam Vinh Ha Long bang thuy phi co cua Hai Au Aviation — hang hang khong thuy phi co duy nhat tai Viet Nam. Luu y: Dich vu du kien ngung khai thac tu 01/04/2026.',
                'desc_en' => 'Soar above Ha Long Bay on a seaplane by Hai Au Aviation — Vietnam\'s only seaplane airline. Note: Service expected to cease operations from April 1, 2026.',
                'price_adult' => 2990000, 'price_child' => 2490000,
                'image' => '/storage/services/seaplane-tour.jpg',
                'icon' => 'bi-airplane',
                'highlights_vi' => json_encode(['Hai Au Aviation — hang thuy phi co duy nhat VN', 'Bay 25 phut tu Ha Noi', 'Ngam toan canh 1.969 hon dao da voi', 'Du kien ngung tu 01/04/2026']),
                'highlights_en' => json_encode(['Hai Au Aviation — Vietnam\'s only seaplane', '25-min flight from Hanoi', 'Aerial view of 1,969 limestone karsts', 'Ceasing operations April 2026']),
                'category_vi' => 'Tour bay ngam', 'category_en' => 'Scenic Flight',
                'rating' => 4.9, 'review_count' => 1250,
                'is_combo' => false, 'is_active' => false, 'sort_order' => 12,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
