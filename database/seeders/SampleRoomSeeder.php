<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Facility;
use App\Models\Feature;
use App\Models\PaidService;
use Illuminate\Database\Seeder;

class SampleRoomSeeder extends Seeder
{
    public function run(): void
    {
        // Unsplash images - luxury hotel/villa/apartment rooms
        $images = [
            // Living rooms / Interiors
            'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&q=80', // modern apartment
            'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&q=80', // luxury living room
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80', // hotel room
            'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80', // bedroom
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80', // luxury bedroom
            // Villas / Exterior
            'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=800&q=80', // luxury villa pool
            'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80', // villa exterior
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&q=80', // modern house
            'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800&q=80', // pool villa
            'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800&q=80', // villa garden
            // Sea / Bay views
            'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800&q=80', // resort pool sea
            'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800&q=80', // hotel room sea view
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80', // hotel balcony
            'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80', // luxury hotel
            'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80', // resort bedroom
            // Bathrooms / Kitchen
            'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=800&q=80', // luxury bathroom
            'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800&q=80', // kitchen modern
            // Ha Long Bay scenery
            'https://images.unsplash.com/photo-1573790387438-4da905039392?w=800&q=80', // Ha Long Bay
            'https://images.unsplash.com/photo-1528127269322-539801943592?w=800&q=80', // Vietnam coast
        ];

        $rooms = [
            [
                'name_vi' => 'Villa Biển Xanh 3 Phòng Ngủ',
                'name_en' => 'Blue Sea Villa 3 Bedrooms',
                'slug' => 'villa-bien-xanh-3-phong-ngu',
                'property_type_id' => 1, 'room_type_id' => 10, 'view_type_id' => 1, 'building_id' => 1,
                'floor' => '15-18', 'area' => 120, 'bedroom_count' => 3, 'bathroom_count' => 2,
                'adult' => 6, 'children' => 3,
                'price' => 3500000, 'price_weekend' => 4200000, 'price_holiday' => 5500000,
                'surcharge_adult_price' => 300000, 'surcharge_child_price' => 150000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Villa sang trọng 3 phòng ngủ với tầm nhìn biển tuyệt đẹp tại Sun Grand City Feria. Nội thất cao cấp phong cách Địa Trung Hải, phòng khách rộng rãi với sofa lớn, bếp đầy đủ tiện nghi. Phù hợp cho gia đình hoặc nhóm bạn muốn tận hưởng kỳ nghỉ đẳng cấp tại Hạ Long.',
                'description_en' => 'Luxurious 3-bedroom villa with stunning sea view at Sun Grand City Feria. Mediterranean-style premium furniture, spacious living room with large sofa, fully equipped kitchen. Perfect for families or groups seeking a premium Ha Long getaway.',
                'status' => true,
                'images' => [$images[5], $images[0], $images[3], $images[15], $images[10]],
                'bedrooms' => [
                    ['label_vi' => 'Phòng ngủ chính', 'label_en' => 'Master Bedroom', 'bed_config_vi' => '1 Giường King', 'bed_config_en' => '1 King Bed', 'area' => 25],
                    ['label_vi' => 'Phòng ngủ 2', 'label_en' => 'Bedroom 2', 'bed_config_vi' => '1 Giường Queen', 'bed_config_en' => '1 Queen Bed', 'area' => 18],
                    ['label_vi' => 'Phòng ngủ 3', 'label_en' => 'Bedroom 3', 'bed_config_vi' => '2 Giường đơn', 'bed_config_en' => '2 Single Bed', 'area' => 16],
                ],
            ],
            [
                'name_vi' => 'Penthouse Panorama Vịnh Hạ Long',
                'name_en' => 'Ha Long Bay Panorama Penthouse',
                'slug' => 'penthouse-panorama-vinh-ha-long',
                'property_type_id' => 1, 'room_type_id' => 7, 'view_type_id' => 2, 'building_id' => 2,
                'floor' => '28-30', 'area' => 180, 'bedroom_count' => 4, 'bathroom_count' => 3,
                'adult' => 8, 'children' => 4,
                'price' => 6500000, 'price_weekend' => 7800000, 'price_holiday' => 9500000,
                'surcharge_adult_price' => 400000, 'surcharge_child_price' => 200000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Penthouse đẳng cấp tầng cao nhất Newlife Tower với tầm nhìn 360° toàn cảnh Vịnh Hạ Long. Sân thượng riêng, bể sục jacuzzi, phòng khách sang trọng phong cách hoàng gia. Trải nghiệm nghỉ dưỡng thượng lưu nhất Hạ Long.',
                'description_en' => 'Premium penthouse on the top floor of Newlife Tower with 360° panoramic Ha Long Bay view. Private terrace, jacuzzi, royal-style luxurious living room. The most exclusive resort experience in Ha Long.',
                'status' => true,
                'images' => [$images[1], $images[11], $images[4], $images[12], $images[15]],
                'bedrooms' => [
                    ['label_vi' => 'Master Suite', 'label_en' => 'Master Suite', 'bed_config_vi' => '1 Giường King Size', 'bed_config_en' => '1 King Size Bed', 'area' => 35],
                    ['label_vi' => 'Phòng ngủ VIP', 'label_en' => 'VIP Bedroom', 'bed_config_vi' => '1 Giường Queen', 'bed_config_en' => '1 Queen Bed', 'area' => 22],
                    ['label_vi' => 'Phòng ngủ 3', 'label_en' => 'Bedroom 3', 'bed_config_vi' => '1 Giường đôi', 'bed_config_en' => '1 Double Bed', 'area' => 20],
                    ['label_vi' => 'Phòng ngủ 4', 'label_en' => 'Bedroom 4', 'bed_config_vi' => '2 Giường đơn', 'bed_config_en' => '2 Single Bed', 'area' => 18],
                ],
            ],
            [
                'name_vi' => 'Studio Hướng Biển',
                'name_en' => 'Sea View Studio',
                'slug' => 'studio-huong-bien',
                'property_type_id' => 2, 'room_type_id' => 1, 'view_type_id' => 1, 'building_id' => 3,
                'floor' => '8-12', 'area' => 45, 'bedroom_count' => 1, 'bathroom_count' => 1,
                'adult' => 2, 'children' => 1,
                'price' => 1200000, 'price_weekend' => 1500000, 'price_holiday' => 1800000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Studio hiện đại hướng biển tại A La Carte, thiết kế tối giản sang trọng. Ban công riêng ngắm hoàng hôn trên vịnh. Phù hợp cho cặp đôi muốn tận hưởng không gian lãng mạn.',
                'description_en' => 'Modern sea-facing studio at A La Carte with minimalist luxury design. Private balcony for sunset views over the bay. Perfect for couples seeking a romantic retreat.',
                'status' => true,
                'images' => [$images[2], $images[12], $images[16]],
                'bedrooms' => [
                    ['label_vi' => 'Phòng ngủ', 'label_en' => 'Bedroom', 'bed_config_vi' => '1 Giường Queen', 'bed_config_en' => '1 Queen Bed', 'area' => 45],
                ],
            ],
            [
                'name_vi' => 'Căn hộ 2PN View Vịnh',
                'name_en' => '2BR Bay View Apartment',
                'slug' => 'can-ho-2pn-view-vinh',
                'property_type_id' => 2, 'room_type_id' => 3, 'view_type_id' => 2, 'building_id' => 1,
                'floor' => '10-15', 'area' => 85, 'bedroom_count' => 2, 'bathroom_count' => 2,
                'adult' => 4, 'children' => 2,
                'price' => 2500000, 'price_weekend' => 3000000, 'price_holiday' => 3800000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Căn hộ 2 phòng ngủ rộng rãi tại Sun Grand City Feria với tầm nhìn trực diện vịnh Hạ Long. Nội thất hiện đại, phòng khách liền bếp tiện nghi. Vị trí đắc địa ngay trung tâm Bãi Cháy.',
                'description_en' => 'Spacious 2-bedroom apartment at Sun Grand City Feria with direct Ha Long Bay view. Modern furniture, convenient open-plan living and kitchen. Prime location in the heart of Bai Chay.',
                'status' => true,
                'images' => [$images[0], $images[3], $images[16], $images[15]],
                'bedrooms' => [
                    ['label_vi' => 'Phòng ngủ chính', 'label_en' => 'Master Bedroom', 'bed_config_vi' => '1 Giường King', 'bed_config_en' => '1 King Bed', 'area' => 20],
                    ['label_vi' => 'Phòng ngủ 2', 'label_en' => 'Bedroom 2', 'bed_config_vi' => '2 Giường đơn', 'bed_config_en' => '2 Single Bed', 'area' => 15],
                ],
            ],
            [
                'name_vi' => 'Villa Pool 5 Phòng Ngủ',
                'name_en' => 'Pool Villa 5 Bedrooms',
                'slug' => 'villa-pool-5-phong-ngu',
                'property_type_id' => 1, 'room_type_id' => 12, 'view_type_id' => 5, 'building_id' => 4,
                'floor' => 'Ground', 'area' => 250, 'bedroom_count' => 5, 'bathroom_count' => 4,
                'adult' => 10, 'children' => 5,
                'price' => 9800000, 'price_weekend' => 11500000, 'price_holiday' => 14000000,
                'surcharge_adult_price' => 500000, 'surcharge_child_price' => 250000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Villa riêng biệt 5 phòng ngủ với hồ bơi riêng tại Citadines. Sân vườn rộng 200m², khu BBQ ngoài trời, phòng karaoke riêng. Lý tưởng cho đoàn lớn, sự kiện gia đình hoặc team building.',
                'description_en' => 'Detached 5-bedroom villa with private pool at Citadines. 200m² garden, outdoor BBQ area, private karaoke room. Ideal for large groups, family events or team building.',
                'status' => true,
                'images' => [$images[8], $images[6], $images[9], $images[7], $images[5]],
                'bedrooms' => [
                    ['label_vi' => 'Master Suite', 'label_en' => 'Master Suite', 'bed_config_vi' => '1 Giường King', 'bed_config_en' => '1 King Bed', 'area' => 30],
                    ['label_vi' => 'Phòng VIP 1', 'label_en' => 'VIP Room 1', 'bed_config_vi' => '1 Giường Queen', 'bed_config_en' => '1 Queen Bed', 'area' => 22],
                    ['label_vi' => 'Phòng VIP 2', 'label_en' => 'VIP Room 2', 'bed_config_vi' => '1 Giường Queen', 'bed_config_en' => '1 Queen Bed', 'area' => 22],
                    ['label_vi' => 'Phòng đôi', 'label_en' => 'Twin Room', 'bed_config_vi' => '2 Giường đơn', 'bed_config_en' => '2 Single Bed', 'area' => 18],
                    ['label_vi' => 'Phòng trẻ em', 'label_en' => 'Kids Room', 'bed_config_vi' => '2 Giường tầng', 'bed_config_en' => '2 Bunk Bed', 'area' => 16],
                ],
            ],
            [
                'name_vi' => 'Homestay Garden View',
                'name_en' => 'Garden View Homestay',
                'slug' => 'homestay-garden-view',
                'property_type_id' => 2, 'room_type_id' => 2, 'view_type_id' => 4, 'building_id' => 4,
                'floor' => '3-5', 'area' => 55, 'bedroom_count' => 1, 'bathroom_count' => 1,
                'adult' => 2, 'children' => 1,
                'price' => 800000, 'price_weekend' => 1000000, 'price_holiday' => 1200000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Homestay ấm cúng tại Citadines với tầm nhìn vườn xanh yên tĩnh. Nội thất gỗ tự nhiên, không gian sống gần gũi thiên nhiên. Giá cả phải chăng, phù hợp cho du khách tiết kiệm.',
                'description_en' => 'Cozy homestay at Citadines with quiet green garden view. Natural wood furniture, nature-inspired living space. Affordable yet fully equipped for budget-conscious travelers.',
                'status' => true,
                'images' => [$images[7], $images[9], $images[2]],
                'bedrooms' => [
                    ['label_vi' => 'Phòng ngủ', 'label_en' => 'Bedroom', 'bed_config_vi' => '1 Giường đôi', 'bed_config_en' => '1 Double Bed', 'area' => 20],
                ],
            ],
            [
                'name_vi' => 'Căn hộ Luxury 1PN Hướng Biển',
                'name_en' => 'Luxury 1BR Sea View Apartment',
                'slug' => 'can-ho-luxury-1pn-huong-bien',
                'property_type_id' => 2, 'room_type_id' => 2, 'view_type_id' => 1, 'building_id' => 2,
                'floor' => '18-22', 'area' => 65, 'bedroom_count' => 1, 'bathroom_count' => 1,
                'adult' => 2, 'children' => 1,
                'price' => 1800000, 'price_weekend' => 2200000, 'price_holiday' => 2800000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Căn hộ 1 phòng ngủ tầng cao Newlife Tower với nội thất 5 sao. Ban công rộng ngắm biển, bồn tắm jacuzzi trong phòng tắm. Trải nghiệm resort ngay giữa lòng thành phố.',
                'description_en' => 'High-floor 1-bedroom apartment at Newlife Tower with 5-star furnishings. Spacious sea-view balcony, jacuzzi in bathroom. Resort experience in the heart of the city.',
                'status' => true,
                'images' => [$images[4], $images[11], $images[15], $images[12]],
                'bedrooms' => [
                    ['label_vi' => 'Phòng ngủ', 'label_en' => 'Bedroom', 'bed_config_vi' => '1 Giường King', 'bed_config_en' => '1 King Bed', 'area' => 25],
                ],
            ],
            [
                'name_vi' => 'Villa Hoàng Gia 4PN',
                'name_en' => 'Royal Villa 4 Bedrooms',
                'slug' => 'villa-hoang-gia-4pn',
                'property_type_id' => 1, 'room_type_id' => 7, 'view_type_id' => 2, 'building_id' => 1,
                'floor' => '20-25', 'area' => 160, 'bedroom_count' => 4, 'bathroom_count' => 3,
                'adult' => 8, 'children' => 4,
                'price' => 5500000, 'price_weekend' => 6800000, 'price_holiday' => 8500000,
                'surcharge_adult_price' => 400000, 'surcharge_child_price' => 200000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Villa 4 phòng ngủ phong cách hoàng gia tại Sun Grand City. Phòng khách đôi, bếp mở cao cấp, tầm nhìn toàn cảnh vịnh. Nội thất nhập khẩu châu Âu, hệ thống âm thanh Bose.',
                'description_en' => 'Royal-style 4-bedroom villa at Sun Grand City. Double living room, premium open kitchen, panoramic bay view. European imported furniture, Bose sound system.',
                'status' => true,
                'images' => [$images[6], $images[1], $images[4], $images[3], $images[16]],
                'bedrooms' => [
                    ['label_vi' => 'Royal Master', 'label_en' => 'Royal Master', 'bed_config_vi' => '1 Giường King Size', 'bed_config_en' => '1 King Size Bed', 'area' => 30],
                    ['label_vi' => 'Phòng ngủ 2', 'label_en' => 'Bedroom 2', 'bed_config_vi' => '1 Giường Queen', 'bed_config_en' => '1 Queen Bed', 'area' => 20],
                    ['label_vi' => 'Phòng ngủ 3', 'label_en' => 'Bedroom 3', 'bed_config_vi' => '1 Giường đôi', 'bed_config_en' => '1 Double Bed', 'area' => 18],
                    ['label_vi' => 'Phòng trẻ em', 'label_en' => 'Kids Room', 'bed_config_vi' => '2 Giường tầng', 'bed_config_en' => '2 Bunk Bed', 'area' => 15],
                ],
            ],
            [
                'name_vi' => 'Studio Premium A La Carte',
                'name_en' => 'A La Carte Premium Studio',
                'slug' => 'studio-premium-a-la-carte',
                'property_type_id' => 2, 'room_type_id' => 1, 'view_type_id' => 3, 'building_id' => 3,
                'floor' => '15-20', 'area' => 50, 'bedroom_count' => 1, 'bathroom_count' => 1,
                'adult' => 2, 'children' => 1,
                'price' => 1500000, 'price_weekend' => 1800000, 'price_holiday' => 2200000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Studio cao cấp tại A La Carte Halong Bay. Tầm nhìn thành phố lung linh về đêm, bể bơi vô cực trên tầng thượng. Dịch vụ khách sạn 5 sao đi kèm.',
                'description_en' => 'Premium studio at A La Carte Halong Bay. Sparkling city view at night, infinity pool on the rooftop. 5-star hotel services included.',
                'status' => true,
                'images' => [$images[13], $images[2], $images[10]],
                'bedrooms' => [
                    ['label_vi' => 'Phòng ngủ', 'label_en' => 'Bedroom', 'bed_config_vi' => '1 Giường Queen', 'bed_config_en' => '1 Queen Bed', 'area' => 50],
                ],
            ],
            [
                'name_vi' => 'Căn hộ 3PN Gia Đình',
                'name_en' => 'Family 3BR Apartment',
                'slug' => 'can-ho-3pn-gia-dinh',
                'property_type_id' => 2, 'room_type_id' => 10, 'view_type_id' => 2, 'building_id' => 2,
                'floor' => '12-18', 'area' => 110, 'bedroom_count' => 3, 'bathroom_count' => 2,
                'adult' => 6, 'children' => 3,
                'price' => 3200000, 'price_weekend' => 3800000, 'price_holiday' => 4800000,
                'surcharge_adult_price' => 300000, 'surcharge_child_price' => 150000,
                'checkin_time' => '14:00', 'checkout_time' => '12:00',
                'description_vi' => 'Căn hộ 3 phòng ngủ rộng rãi tại Newlife, thiết kế tối ưu cho gia đình. Phòng khách lớn, bếp đầy đủ, máy giặt riêng. Gần trung tâm thương mại và chợ đêm Hạ Long.',
                'description_en' => 'Spacious 3-bedroom apartment at Newlife, optimized for families. Large living room, fully equipped kitchen, private washing machine. Near shopping mall and Ha Long night market.',
                'status' => true,
                'images' => [$images[0], $images[1], $images[3], $images[16], $images[15]],
                'bedrooms' => [
                    ['label_vi' => 'Phòng ngủ chính', 'label_en' => 'Master Bedroom', 'bed_config_vi' => '1 Giường King', 'bed_config_en' => '1 King Bed', 'area' => 22],
                    ['label_vi' => 'Phòng ngủ 2', 'label_en' => 'Bedroom 2', 'bed_config_vi' => '1 Giường Queen', 'bed_config_en' => '1 Queen Bed', 'area' => 18],
                    ['label_vi' => 'Phòng ngủ 3', 'label_en' => 'Bedroom 3', 'bed_config_vi' => '2 Giường đơn', 'bed_config_en' => '2 Single Bed', 'area' => 16],
                ],
            ],
        ];

        $facilityIds = Facility::pluck('id')->toArray();
        $featureIds = Feature::pluck('id')->toArray();
        $paidServiceIds = PaidService::pluck('id')->toArray();

        foreach ($rooms as $data) {
            $roomImages = $data['images'] ?? [];
            $bedrooms = $data['bedrooms'] ?? [];
            unset($data['images'], $data['bedrooms']);

            $room = Room::create($data);

            // Add images
            foreach ($roomImages as $index => $imageUrl) {
                $room->images()->create([
                    'image' => $imageUrl,
                    'is_thumb' => $index === 0,
                    'sort_order' => $index,
                ]);
            }

            // Add bedroom layouts
            foreach ($bedrooms as $index => $bedroom) {
                $room->bedroomLayouts()->create(array_merge($bedroom, ['sort_order' => $index]));
            }

            // Attach random facilities (10-20)
            $fCount = min(rand(12, 22), count($facilityIds));
            $shuffled = $facilityIds;
            shuffle($shuffled);
            $selectedFacilities = array_slice($shuffled, 0, $fCount);
            $pivotData = [];
            foreach ($selectedFacilities as $fId) {
                $pivotData[$fId] = ['is_free' => rand(0, 1), 'note' => null];
            }
            $room->facilities()->sync($pivotData);

            // Attach random features (3-6)
            $ftCount = min(rand(3, 6), count($featureIds));
            $shuffled2 = $featureIds;
            shuffle($shuffled2);
            $room->features()->sync(array_slice($shuffled2, 0, $ftCount));

            // Attach paid services (2-5)
            if (!empty($paidServiceIds)) {
                $psCount = min(rand(2, 5), count($paidServiceIds));
                $shuffled3 = $paidServiceIds;
                shuffle($shuffled3);
                $selectedServices = array_slice($shuffled3, 0, $psCount);
                $psPivot = [];
                foreach ($selectedServices as $psId) {
                    $psPivot[$psId] = [
                        'price_override_min' => rand(1, 5) * 100000,
                        'price_override_max' => rand(3, 10) * 100000,
                        'note' => null,
                    ];
                }
                $room->paidServices()->sync($psPivot);
            }
        }
    }
}
