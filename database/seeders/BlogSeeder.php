<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogPostTag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // ==============================
        // CATEGORIES
        // ==============================
        $categories = [
            ['name' => ['vi' => 'Kinh nghiệm du lịch', 'en' => 'Travel Tips'], 'slug' => 'kinh-nghiem-du-lich', 'description' => ['vi' => 'Chia sẻ kinh nghiệm du lịch Hạ Long từ A-Z', 'en' => 'Ha Long travel tips from A to Z'], 'sort_order' => 1],
            ['name' => ['vi' => 'Địa điểm tham quan', 'en' => 'Attractions'], 'slug' => 'dia-diem-tham-quan', 'description' => ['vi' => 'Khám phá các địa điểm du lịch nổi tiếng tại Hạ Long', 'en' => 'Discover famous tourist attractions in Ha Long'], 'sort_order' => 2],
            ['name' => ['vi' => 'Ẩm thực Hạ Long', 'en' => 'Ha Long Cuisine'], 'slug' => 'am-thuc-ha-long', 'description' => ['vi' => 'Những món ăn đặc sản không thể bỏ qua khi đến Hạ Long', 'en' => 'Must-try local dishes when visiting Ha Long'], 'sort_order' => 3],
            ['name' => ['vi' => 'Du thuyền & Trải nghiệm', 'en' => 'Cruises & Experiences'], 'slug' => 'du-thuyen-trai-nghiem', 'description' => ['vi' => 'Review và trải nghiệm các du thuyền trên Vịnh Hạ Long', 'en' => 'Reviews and experiences on Ha Long Bay cruises'], 'sort_order' => 4],
            ['name' => ['vi' => 'Lưu trú', 'en' => 'Accommodation'], 'slug' => 'luu-tru', 'description' => ['vi' => 'Gợi ý khách sạn, villa, homestay tại Hạ Long', 'en' => 'Hotel, villa, homestay recommendations in Ha Long'], 'sort_order' => 5],
        ];

        foreach ($categories as $cat) {
            BlogCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // ==============================
        // TAGS
        // ==============================
        $tagNames = [
            'Hạ Long', 'Vịnh Hạ Long', 'du thuyền', 'khách sạn', 'villa', 'homestay',
            'ẩm thực', 'hải sản', 'hang động', 'đảo', 'Quảng Ninh', 'Bãi Cháy',
            'Tuần Châu', 'chèo kayak', 'leo núi', 'check-in', 'phượt', 'gia đình',
            'cặp đôi', 'tiết kiệm', 'sang trọng', 'mùa hè', 'mùa đông', 'weekend',
        ];

        $tags = [];
        foreach ($tagNames as $name) {
            $tags[$name] = BlogPostTag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => ['vi' => $name, 'en' => $name]]
            );
        }

        // ==============================
        // POSTS
        // ==============================
        $posts = [
            // === POST 1: Kinh nghiệm tổng hợp ===
            [
                'category' => 'kinh-nghiem-du-lich',
                'title' => [
                    'vi' => 'Kinh Nghiệm Du Lịch Hạ Long 2025: Cẩm Nang Từ A-Z Cho Người Mới',
                    'en' => 'Ha Long Bay Travel Guide 2025: Complete A-Z Guide for First-Timers',
                ],
                'slug' => 'kinh-nghiem-du-lich-ha-long-2025',
                'excerpt' => [
                    'vi' => 'Tổng hợp kinh nghiệm du lịch Hạ Long mới nhất 2025: thời điểm đẹp nhất, cách di chuyển, lưu trú, ăn uống, tham quan và chi phí chi tiết cho chuyến đi hoàn hảo.',
                    'en' => 'Complete Ha Long Bay travel guide 2025: best time to visit, transportation, accommodation, dining, sightseeing and detailed costs for a perfect trip.',
                ],
                'content' => [
                    'vi' => '<h2>1. Thời Điểm Đẹp Nhất Để Đi Hạ Long</h2>
<p>Hạ Long đẹp quanh năm nhưng mỗi mùa mang một vẻ đẹp riêng. <strong>Từ tháng 4 đến tháng 6</strong> là thời điểm lý tưởng nhất — thời tiết ấm áp, ít mưa, biển xanh trong và tầm nhìn xa. Mùa hè (tháng 7-8) nóng hơn nhưng lại là mùa cao điểm với nhiều hoạt động vui chơi.</p>
<p>Nếu muốn tránh đông đúc và có giá tốt, hãy đi vào <strong>tháng 10-11</strong> — mùa thu Hạ Long se se lạnh, sương mù bao phủ tạo nên khung cảnh huyền ảo như tranh vẽ.</p>

<h2>2. Cách Di Chuyển Đến Hạ Long</h2>
<h3>Từ Hà Nội</h3>
<ul>
<li><strong>Xe limousine:</strong> Phổ biến nhất, giá 200.000-350.000đ/lượt, thời gian 2.5-3 giờ. Các hãng uy tín: Kumho Việt Thanh, Phúc Xuyên, Đông Hưng.</li>
<li><strong>Xe tự lái:</strong> Đi cao tốc Hà Nội - Hải Phòng - Hạ Long, khoảng 160km, mất 2-2.5 giờ.</li>
<li><strong>Thuỷ phi cơ:</strong> Trải nghiệm cao cấp, bay từ Nội Bài đến Tuần Châu chỉ 45 phút, giá từ 3 triệu/người.</li>
</ul>

<h3>Từ Sài Gòn / Đà Nẵng</h3>
<p>Bay đến sân bay Vân Đồn (cách Hạ Long 50km) hoặc Nội Bài rồi di chuyển bằng xe.</p>

<h2>3. Ở Đâu Tại Hạ Long?</h2>
<p>Khu vực lưu trú tốt nhất tại Hạ Long:</p>
<ul>
<li><strong>Bãi Cháy:</strong> Khu vực sầm uất nhất, nhiều khách sạn, nhà hàng, gần chợ đêm và bến tàu du lịch.</li>
<li><strong>Tuần Châu:</strong> Khu resort cao cấp, yên tĩnh hơn, có bãi biển riêng.</li>
<li><strong>Hòn Gai:</strong> Giá phòng rẻ hơn, view nhìn ra vịnh cực đẹp, phù hợp nhóm bạn.</li>
</ul>

<blockquote>💡 Mẹo: Đặt phòng qua HaLong24h để được giá tốt nhất cùng nhiều ưu đãi hấp dẫn!</blockquote>

<h2>4. Ăn Gì Ở Hạ Long?</h2>
<p>Hạ Long nổi tiếng với hải sản tươi sống và các món đặc sản:</p>
<ul>
<li><strong>Chả mực Hạ Long:</strong> Món ăn "quốc hồn quốc tuý" — mực tươi giã tay, chiên giòn bên ngoài, dai mềm bên trong.</li>
<li><strong>Sam biển:</strong> Đặc sản quý hiếm, nướng mỡ hành hoặc làm gỏi.</li>
<li><strong>Hàu nướng phô mai:</strong> Món fusion độc đáo chỉ có ở Hạ Long.</li>
<li><strong>Bánh gật gù:</strong> Bánh cuốn đặc trưng Quảng Ninh, ăn kèm nước mắm chua ngọt.</li>
</ul>

<h2>5. Tham Quan Những Đâu?</h2>
<p>Những điểm tham quan không thể bỏ qua:</p>
<ol>
<li><strong>Vịnh Hạ Long:</strong> Di sản thiên nhiên thế giới UNESCO, hơn 1.600 hòn đảo đá vôi.</li>
<li><strong>Hang Sửng Sốt:</strong> Hang động đẹp nhất vịnh với thạch nhũ triệu năm tuổi.</li>
<li><strong>Đảo Ti Tốp:</strong> Bãi tắm đẹp và đỉnh đảo ngắm toàn cảnh vịnh.</li>
<li><strong>Làng chài Cửa Vạn:</strong> Làng chài cổ nổi trên mặt nước, một trong những làng đẹp nhất thế giới.</li>
<li><strong>Sun World Hạ Long:</strong> Công viên giải trí lớn nhất Đông Nam Á với cáp treo, vòng quay khổng lồ.</li>
</ol>

<h2>6. Chi Phí Ước Tính</h2>
<p>Chi phí cho chuyến đi 2 ngày 1 đêm (2 người):</p>
<ul>
<li>Di chuyển: 400.000-700.000đ</li>
<li>Khách sạn: 500.000-2.000.000đ/đêm</li>
<li>Ăn uống: 500.000-1.000.000đ</li>
<li>Tham quan: 300.000-800.000đ</li>
<li><strong>Tổng: khoảng 1.700.000 - 4.500.000đ/2 người</strong></li>
</ul>',
                    'en' => '<h2>1. Best Time to Visit Ha Long Bay</h2>
<p>Ha Long Bay is beautiful year-round, but each season offers a unique charm. <strong>April to June</strong> is the ideal time — warm weather, less rain, clear blue sea and good visibility. Summer (July-August) is hotter but is peak season with many activities.</p>
<p>To avoid crowds and get better prices, visit in <strong>October-November</strong> — autumn in Ha Long brings cool weather and mystical morning fog creating a dreamlike landscape.</p>

<h2>2. How to Get to Ha Long Bay</h2>
<h3>From Hanoi</h3>
<ul>
<li><strong>Limousine bus:</strong> Most popular option, 200,000-350,000 VND/way, 2.5-3 hours. Reputable brands: Kumho Viet Thanh, Phuc Xuyen.</li>
<li><strong>Self-drive:</strong> Via Hanoi-Hai Phong-Ha Long expressway, about 160km, 2-2.5 hours.</li>
<li><strong>Seaplane:</strong> Premium experience, fly from Noi Bai to Tuan Chau in just 45 minutes, from 3 million VND/person.</li>
</ul>

<h2>3. Where to Stay in Ha Long?</h2>
<ul>
<li><strong>Bai Chay:</strong> Most vibrant area, plenty of hotels, restaurants, near night market and tourist pier.</li>
<li><strong>Tuan Chau:</strong> Premium resort area, quieter, with private beaches.</li>
<li><strong>Hon Gai:</strong> More affordable, stunning bay views, great for groups.</li>
</ul>

<h2>4. What to Eat?</h2>
<ul>
<li><strong>Ha Long Squid Cake:</strong> Iconic local dish — fresh squid hand-pounded, crispy outside, chewy inside.</li>
<li><strong>Grilled Oysters with Cheese:</strong> Unique fusion dish only in Ha Long.</li>
<li><strong>Gat Gu Cake:</strong> Traditional Quang Ninh rice roll with sweet-sour dipping sauce.</li>
</ul>

<h2>5. Must-Visit Attractions</h2>
<ol>
<li><strong>Ha Long Bay:</strong> UNESCO World Heritage Site with over 1,600 limestone islands.</li>
<li><strong>Sung Sot Cave:</strong> The most beautiful cave with million-year-old stalactites.</li>
<li><strong>Ti Top Island:</strong> Beautiful beach and panoramic bay view from the summit.</li>
<li><strong>Cua Van Floating Village:</strong> One of the most beautiful fishing villages in the world.</li>
<li><strong>Sun World Ha Long:</strong> Largest amusement park in Southeast Asia.</li>
</ol>',
                ],
                'featured_image' => 'https://images.unsplash.com/photo-1528127269322-539801943592?w=1200&q=80',
                'seo_title' => ['vi' => 'Kinh Nghiệm Du Lịch Hạ Long 2025 | Cẩm Nang A-Z Chi Tiết Nhất', 'en' => 'Ha Long Bay Travel Guide 2025 | Complete A-Z Tips'],
                'seo_description' => ['vi' => 'Kinh nghiệm du lịch Hạ Long 2025 đầy đủ nhất: thời điểm đẹp, di chuyển, lưu trú, ăn uống, tham quan, chi phí. Cập nhật mới nhất từ HaLong24h.', 'en' => 'Complete Ha Long Bay travel guide 2025: best time, transport, accommodation, dining, attractions, costs.'],
                'seo_keywords' => ['vi' => 'kinh nghiệm du lịch hạ long, du lịch hạ long 2025, cẩm nang hạ long, hạ long tự túc', 'en' => 'ha long bay travel guide, ha long bay tips 2025, ha long bay itinerary'],
                'is_featured' => true,
                'views' => 15420,
                'author_name' => 'HaLong24h',
                'tags' => ['Hạ Long', 'Vịnh Hạ Long', 'Quảng Ninh', 'tiết kiệm', 'gia đình'],
            ],

            // === POST 2: Top du thuyền ===
            [
                'category' => 'du-thuyen-trai-nghiem',
                'title' => [
                    'vi' => 'Top 10 Du Thuyền Hạ Long Đẹp Nhất 2025: So Sánh Giá & Chất Lượng',
                    'en' => 'Top 10 Best Ha Long Bay Cruises 2025: Price & Quality Comparison',
                ],
                'slug' => 'top-10-du-thuyen-ha-long-dep-nhat-2025',
                'excerpt' => [
                    'vi' => 'Đánh giá chi tiết top 10 du thuyền Hạ Long đáng trải nghiệm nhất 2025. So sánh giá, tiện nghi, lịch trình và review thực tế từ du khách.',
                    'en' => 'Detailed review of top 10 most worthwhile Ha Long Bay cruises in 2025. Compare prices, amenities, itineraries and real traveler reviews.',
                ],
                'content' => [
                    'vi' => '<h2>Tại Sao Nên Đi Du Thuyền Hạ Long?</h2>
<p>Du thuyền là cách trải nghiệm Vịnh Hạ Long trọn vẹn nhất. Thay vì chỉ ngắm vịnh từ xa, bạn được <strong>ngủ đêm giữa vịnh</strong>, thức dậy với bình minh tuyệt đẹp, khám phá hang động, chèo kayak và thưởng thức hải sản tươi ngay trên thuyền.</p>

<h2>Tiêu Chí Đánh Giá</h2>
<ul>
<li><strong>Chất lượng cabin:</strong> Rộng rãi, sạch sẽ, view ban công</li>
<li><strong>Ẩm thực:</strong> Buffet phong phú, hải sản tươi</li>
<li><strong>Lịch trình:</strong> Đa dạng hoạt động, không bị gấp gáp</li>
<li><strong>Dịch vụ:</strong> Nhân viên chuyên nghiệp, nhiệt tình</li>
<li><strong>Giá trị:</strong> Xứng đáng với chi phí bỏ ra</li>
</ul>

<h2>Top 10 Du Thuyền Được Yêu Thích Nhất</h2>

<h3>1. Paradise Elegance — Du thuyền 5 sao hàng đầu</h3>
<p>Paradise Elegance là lựa chọn số 1 cho ai muốn trải nghiệm đẳng cấp. Cabin rộng từ 28m² với ban công riêng, nhà hàng phục vụ set menu 6 món hải sản cao cấp.</p>
<p><strong>Giá:</strong> Từ 4.500.000đ/người (2N1Đ) | <strong>Phù hợp:</strong> Cặp đôi, gia đình</p>

<h3>2. Ambassador Day Cruise — Trải nghiệm một ngày</h3>
<p>Nếu không có nhiều thời gian, Ambassador Day Cruise là lựa chọn hoàn hảo. Hành trình 6 tiếng khám phá vịnh với buffet trưa hải sản.</p>
<p><strong>Giá:</strong> Từ 1.800.000đ/người | <strong>Phù hợp:</strong> Nhóm bạn, đi ngày</p>

<h3>3. Heritage Cruises — Phong cách Đông Dương cổ điển</h3>
<p>Thiết kế theo phong cách tàu hơi nước thế kỷ 19, Heritage Cruises mang đến trải nghiệm hoài cổ độc đáo với nội thất gỗ quý và dịch vụ butler riêng.</p>
<p><strong>Giá:</strong> Từ 6.000.000đ/người (2N1Đ) | <strong>Phù hợp:</strong> Honeymoon, kỷ niệm</p>

<h3>4. Stellar of the Seas — Hiện đại và sang trọng</h3>
<p>Du thuyền mới nhất với thiết kế hiện đại, hồ bơi vô cực trên tầng thượng và bar cocktail. Cabin từ 32m² với bồn tắm riêng.</p>
<p><strong>Giá:</strong> Từ 5.200.000đ/người (2N1Đ) | <strong>Phù hợp:</strong> Mọi đối tượng</p>

<h3>5. Scarlet Pearl — Ẩm thực xuất sắc</h3>
<p>Nổi tiếng với ẩm thực tuyệt vời, Scarlet Pearl có đầu bếp riêng chuyên hải sản Hạ Long. Cooking class và wine tasting là điểm nhấn.</p>
<p><strong>Giá:</strong> Từ 3.800.000đ/người (2N1Đ) | <strong>Phù hợp:</strong> Foodies</p>

<blockquote>📌 Đặt du thuyền qua HaLong24h để được tư vấn lịch trình phù hợp và giá ưu đãi nhất!</blockquote>

<h2>Lưu Ý Khi Đặt Du Thuyền</h2>
<ul>
<li>Đặt trước ít nhất 1 tuần, đặc biệt mùa cao điểm (6-8)</li>
<li>Check chính sách huỷ/đổi lịch trước khi đặt</li>
<li>Mang theo thuốc say sóng nếu bạn dễ say tàu</li>
<li>Các du thuyền đều có WiFi nhưng tín hiệu có thể yếu giữa vịnh</li>
</ul>',
                    'en' => '<h2>Why Take a Ha Long Bay Cruise?</h2>
<p>A cruise is the most complete way to experience Ha Long Bay. Instead of just viewing the bay from afar, you get to <strong>spend a night on the bay</strong>, wake up to stunning sunrises, explore caves, kayak and enjoy fresh seafood onboard.</p>

<h2>Top 10 Most Popular Cruises</h2>

<h3>1. Paradise Elegance — Top 5-star cruise</h3>
<p>Paradise Elegance is the #1 choice for luxury experiences. Cabins from 28m² with private balconies, 6-course premium seafood set menu.</p>
<p><strong>Price:</strong> From 4,500,000 VND/person (2D1N) | <strong>Best for:</strong> Couples, families</p>

<h3>2. Ambassador Day Cruise — One-day experience</h3>
<p>Perfect for limited time. 6-hour bay exploration with seafood buffet lunch.</p>
<p><strong>Price:</strong> From 1,800,000 VND/person | <strong>Best for:</strong> Groups, day trips</p>

<h3>3. Heritage Cruises — Classic Indochina style</h3>
<p>Designed in 19th-century steamship style with precious wood interiors and private butler service.</p>
<p><strong>Price:</strong> From 6,000,000 VND/person (2D1N) | <strong>Best for:</strong> Honeymoon, anniversaries</p>',
                ],
                'featured_image' => 'https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?w=1200&q=80',
                'seo_title' => ['vi' => 'Top 10 Du Thuyền Hạ Long 2025 | So Sánh Giá & Review Chi Tiết', 'en' => 'Top 10 Ha Long Bay Cruises 2025 | Price Comparison & Reviews'],
                'seo_description' => ['vi' => 'So sánh top 10 du thuyền Hạ Long đẹp nhất 2025: giá cả, tiện nghi, lịch trình, review. Tư vấn chọn du thuyền phù hợp ngân sách.', 'en' => 'Compare top 10 best Ha Long Bay cruises 2025: prices, amenities, itineraries, reviews.'],
                'seo_keywords' => ['vi' => 'du thuyền hạ long, du thuyền hạ long 2025, cruise hạ long giá rẻ, du thuyền 5 sao hạ long', 'en' => 'ha long bay cruise, best cruises ha long 2025, luxury cruise ha long'],
                'is_featured' => true,
                'views' => 12350,
                'author_name' => 'HaLong24h',
                'tags' => ['du thuyền', 'Vịnh Hạ Long', 'sang trọng', 'cặp đôi'],
            ],

            // === POST 3: Ẩm thực ===
            [
                'category' => 'am-thuc-ha-long',
                'title' => [
                    'vi' => '15 Món Ăn Đặc Sản Hạ Long Không Thể Bỏ Qua — Ở Đâu Ngon Nhất?',
                    'en' => '15 Must-Try Ha Long Dishes — Where to Find the Best Ones?',
                ],
                'slug' => '15-mon-an-dac-san-ha-long',
                'excerpt' => [
                    'vi' => 'Khám phá 15 món ăn đặc sản nổi tiếng nhất Hạ Long: chả mực, sam biển, hàu nướng phô mai, bánh gật gù... kèm địa chỉ quán ngon và giá tham khảo.',
                    'en' => 'Discover 15 most famous Ha Long specialties: squid cake, horseshoe crab, grilled cheese oysters... with restaurant addresses and reference prices.',
                ],
                'content' => [
                    'vi' => '<h2>Hạ Long — Thiên Đường Ẩm Thực Biển</h2>
<p>Với vị trí giáp biển và nguồn hải sản phong phú, Hạ Long được mệnh danh là <strong>thiên đường ẩm thực biển miền Bắc</strong>. Từ những món ăn đường phố bình dân đến các nhà hàng hải sản cao cấp, mỗi món đều mang hương vị đặc trưng không nơi nào có được.</p>

<h2>Top 15 Món Đặc Sản Phải Thử</h2>

<h3>1. Chả Mực Hạ Long 🦑</h3>
<p>Đây là món ăn "linh hồn" của Hạ Long. Mực tươi được <strong>giã bằng tay</strong> (không xay máy), tạo nên kết cấu dai giòn đặc trưng. Chiên vàng bên ngoài, bên trong vẫn giữ được vị ngọt tự nhiên của mực.</p>
<p><strong>Ở đâu ngon?</strong> Chả mực Bà Kiều (Bãi Cháy), Chả mực Hùng (Hạ Long)</p>
<p><strong>Giá:</strong> 100.000-200.000đ/phần</p>

<h3>2. Sam Biển 🦀</h3>
<p>Sam biển là đặc sản quý hiếm, chỉ có vào mùa (tháng 3-7). Món phổ biến nhất là <strong>sam nướng mỡ hành</strong> — trứng sam béo ngậy hoà quyện với mỡ hành thơm phức.</p>
<p><strong>Lưu ý:</strong> Chỉ ăn sam cái (có trứng), tuyệt đối không ăn so biển (có độc)!</p>
<p><strong>Giá:</strong> 300.000-600.000đ/cặp</p>

<h3>3. Hàu Nướng Phô Mai 🧀</h3>
<p>Món fusion sáng tạo: hàu tươi nướng với phô mai mozzarella, rắc hành phi và tiêu. Vỏ hàu giữ nước ngọt tự nhiên, phô mai tan chảy béo ngậy.</p>
<p><strong>Giá:</strong> 10.000-15.000đ/con</p>

<h3>4. Bánh Gật Gù 🍜</h3>
<p>Tên gọi độc đáo vì khi cầm bánh, phần đầu bánh gật gù như đang gật đầu. Bánh làm từ bột gạo, mềm mịn, chấm với nước mắm pha chua ngọt và thịt băm.</p>
<p><strong>Giá:</strong> 30.000-50.000đ/phần</p>

<h3>5. Ngán — "Viagra" Của Biển 🐚</h3>
<p>Ngán là loại sò đặc biệt chỉ có ở Quảng Ninh, được ví như "viagra của biển" vì giá trị dinh dưỡng cao. Món phổ biến: ngán nướng, ngán hấp, cháo ngán.</p>
<p><strong>Giá:</strong> 200.000-400.000đ/kg</p>

<h3>6. Tôm Hùm Hạ Long 🦞</h3>
<p>Tôm hùm đánh bắt trực tiếp tại vịnh, tươi rói. Các cách chế biến phổ biến: hấp bia, nướng phô mai, sashimi.</p>

<h3>7. Mực Ống Nhồi Thịt</h3>
<p>Mực ống tươi nhồi thịt lợn băm, hấp hoặc nướng than. Vị ngọt của mực hoà với thịt tạo nên hương vị độc đáo.</p>

<h3>8-15. Và Nhiều Hơn Nữa...</h3>
<ul>
<li>Ghẹ hấp bia</li>
<li>Bún bề bề (tôm tít)</li>
<li>Cá thu nướng</li>
<li>Sứa đỏ Hạ Long</li>
<li>Tu hài nướng mỡ hành</li>
<li>Mực một nắng</li>
<li>Ốc đá nướng tỏi</li>
<li>Cơm niêu hải sản</li>
</ul>

<blockquote>🍽 Mẹo: Để ăn hải sản tươi và giá hợp lý, hãy đến chợ Hạ Long (Hòn Gai) mua rồi nhờ nhà hàng gần đó chế biến!</blockquote>',
                    'en' => '<h2>Ha Long — A Seafood Paradise</h2>
<p>With its coastal location and abundant seafood, Ha Long is known as <strong>the seafood paradise of Northern Vietnam</strong>.</p>

<h2>Top 15 Must-Try Specialties</h2>

<h3>1. Ha Long Squid Cake 🦑</h3>
<p>The "soul food" of Ha Long. Fresh squid is <strong>hand-pounded</strong> (not machine-ground), creating a uniquely chewy-crispy texture.</p>

<h3>2. Horseshoe Crab 🦀</h3>
<p>A rare delicacy, available only in season (March-July). The most popular dish is grilled with scallion oil.</p>

<h3>3. Cheese-Grilled Oysters 🧀</h3>
<p>Creative fusion: fresh oysters grilled with mozzarella cheese, topped with fried shallots and pepper.</p>',
                ],
                'featured_image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&q=80',
                'seo_title' => ['vi' => '15 Đặc Sản Hạ Long Ngon Nhất 2025 | Ăn Gì Ở Đâu?', 'en' => '15 Best Ha Long Dishes 2025 | What & Where to Eat'],
                'seo_description' => ['vi' => 'Top 15 món ăn đặc sản Hạ Long ngon nhất: chả mực, sam biển, hàu phô mai, bánh gật gù. Kèm địa chỉ quán ngon và giá.', 'en' => 'Top 15 must-try Ha Long specialties with restaurant recommendations and prices.'],
                'seo_keywords' => ['vi' => 'đặc sản hạ long, ăn gì hạ long, chả mực hạ long, hải sản hạ long', 'en' => 'ha long food, ha long dishes, ha long seafood, what to eat ha long'],
                'is_featured' => true,
                'views' => 9870,
                'author_name' => 'HaLong24h',
                'tags' => ['ẩm thực', 'hải sản', 'Hạ Long', 'Bãi Cháy'],
            ],

            // === POST 4: Hang động ===
            [
                'category' => 'dia-diem-tham-quan',
                'title' => [
                    'vi' => 'Top 7 Hang Động Đẹp Nhất Vịnh Hạ Long Nhất Định Phải Ghé',
                    'en' => 'Top 7 Most Beautiful Caves in Ha Long Bay You Must Visit',
                ],
                'slug' => 'top-7-hang-dong-dep-nhat-vinh-ha-long',
                'excerpt' => [
                    'vi' => 'Khám phá 7 hang động đẹp nhất Vịnh Hạ Long: Hang Sửng Sốt, Hang Thiên Cung, Hang Đầu Gỗ... với hệ thống thạch nhũ triệu năm tuổi.',
                    'en' => 'Explore 7 most beautiful caves in Ha Long Bay: Sung Sot, Thien Cung, Dau Go caves... with million-year-old stalactite systems.',
                ],
                'content' => [
                    'vi' => '<h2>Hệ Thống Hang Động — Báu Vật Của Vịnh Hạ Long</h2>
<p>Vịnh Hạ Long sở hữu hệ thống hang động kỳ vĩ được hình thành qua hàng triệu năm. Mỗi hang mang một câu chuyện riêng, từ truyền thuyết rồng phun ngọc đến lịch sử kháng chiến.</p>

<h3>1. Hang Sửng Sốt (Surprising Cave) ⭐</h3>
<p>Nằm trên đảo Bồ Hòn, Hang Sửng Sốt là <strong>hang động lớn và đẹp nhất</strong> Vịnh Hạ Long. Gồm 2 khoang chính rộng hàng nghìn mét vuông với thạch nhũ đủ hình dáng: rùa, phượng hoàng, tượng Phật...</p>
<p>Hệ thống đèn LED chiếu sáng tạo hiệu ứng ánh sáng huyền ảo, biến hang thành "cung điện dưới lòng đất".</p>

<h3>2. Hang Thiên Cung (Heavenly Palace Cave)</h3>
<p>Được ví như "cung điện trên trời" với trần hang cao vút, thạch nhũ rủ xuống như rèm lụa. Ánh sáng tự nhiên lọt qua khe đá tạo nên khung cảnh siêu thực.</p>

<h3>3. Hang Đầu Gỗ (Wooden Stakes Cave)</h3>
<p>Hang gắn liền với lịch sử — nơi Trần Hưng Đạo giấu cọc gỗ chuẩn bị cho trận Bạch Đằng. Hang rộng, thoáng với 3 khoang lớn.</p>

<h3>4. Hang Luồn (Tunnel Cave)</h3>
<p>Hang xuyên qua lõi đảo, chỉ có thể khám phá bằng thuyền kayak hoặc thuyền nhỏ. Bên trong là hồ nước xanh ngọc bích yên bình.</p>

<h3>5. Động Thiên Cung</h3>
<p>Hang động mới được khai phá, còn nguyên vẹn với thạch nhũ ánh bạc lấp lánh. Nhiệt độ bên trong luôn mát mẻ, khoảng 18-20°C.</p>

<h3>6. Hang Trống (Drum Cave)</h3>
<p>Khi gió thổi qua, thạch nhũ va vào nhau tạo âm thanh như tiếng trống — từ đó có tên Hang Trống.</p>

<h3>7. Hang Trinh Nữ (Virgin Cave)</h3>
<p>Hang gắn với truyền thuyết tình yêu bi thương. Thạch nhũ trong hang có hình dáng cô gái đang đứng nhìn ra biển chờ đợi.</p>

<blockquote>🚢 Phần lớn hang động chỉ tiếp cận được bằng du thuyền. Đặt tour du thuyền để khám phá trọn vẹn!</blockquote>',
                    'en' => '<h2>Cave Systems — Treasures of Ha Long Bay</h2>
<p>Ha Long Bay possesses a magnificent cave system formed over millions of years. Each cave carries its own story.</p>

<h3>1. Sung Sot Cave (Surprising Cave) ⭐</h3>
<p>Located on Bo Hon Island, Sung Sot is the <strong>largest and most beautiful cave</strong> in Ha Long Bay. It consists of 2 main chambers spanning thousands of square meters with stalactites in shapes of turtles, phoenixes, and Buddha statues.</p>

<h3>2. Thien Cung Cave (Heavenly Palace Cave)</h3>
<p>Called "the heavenly palace" with soaring ceilings and stalactites hanging like silk curtains.</p>',
                ],
                'featured_image' => 'https://images.unsplash.com/photo-1552733407-5d5c46c3bb3b?w=1200&q=80',
                'seo_title' => ['vi' => 'Top 7 Hang Động Đẹp Nhất Vịnh Hạ Long 2025', 'en' => 'Top 7 Most Beautiful Caves in Ha Long Bay 2025'],
                'seo_description' => ['vi' => 'Khám phá 7 hang động đẹp nhất Vịnh Hạ Long: Sửng Sốt, Thiên Cung, Đầu Gỗ, Luồn... Hướng dẫn tham quan chi tiết.', 'en' => 'Explore 7 most beautiful caves in Ha Long Bay with detailed visiting guide.'],
                'seo_keywords' => ['vi' => 'hang động hạ long, hang sửng sốt, hang thiên cung, tham quan hạ long', 'en' => 'ha long bay caves, sung sot cave, thien cung cave'],
                'is_featured' => false,
                'views' => 7630,
                'author_name' => 'HaLong24h',
                'tags' => ['hang động', 'Vịnh Hạ Long', 'đảo', 'check-in'],
            ],

            // === POST 5: Lưu trú ===
            [
                'category' => 'luu-tru',
                'title' => [
                    'vi' => 'Ở Đâu Khi Đến Hạ Long? So Sánh Khách Sạn, Villa, Homestay 2025',
                    'en' => 'Where to Stay in Ha Long? Hotels, Villas, Homestays Comparison 2025',
                ],
                'slug' => 'o-dau-khi-den-ha-long-2025',
                'excerpt' => [
                    'vi' => 'So sánh chi tiết các loại hình lưu trú tại Hạ Long: khách sạn, villa view biển, homestay giá rẻ. Gợi ý theo ngân sách và nhu cầu.',
                    'en' => 'Detailed comparison of accommodation types in Ha Long: hotels, sea-view villas, budget homestays. Recommendations by budget and needs.',
                ],
                'content' => [
                    'vi' => '<h2>Lựa Chọn Lưu Trú Phù Hợp Tại Hạ Long</h2>
<p>Hạ Long có đa dạng loại hình lưu trú từ bình dân đến cao cấp. Việc chọn đúng nơi ở sẽ ảnh hưởng lớn đến trải nghiệm chuyến đi của bạn.</p>

<h2>1. Khách Sạn (Hotel)</h2>
<h3>Ưu điểm</h3>
<ul>
<li>Tiện nghi đầy đủ: hồ bơi, gym, spa, nhà hàng</li>
<li>Dịch vụ chuyên nghiệp, có lễ tân 24/7</li>
<li>Vị trí trung tâm, dễ di chuyển</li>
</ul>
<h3>Nhược điểm</h3>
<ul>
<li>Giá cao hơn homestay</li>
<li>Ít không gian riêng tư cho nhóm lớn</li>
</ul>
<p><strong>Phù hợp:</strong> Cặp đôi, gia đình nhỏ, khách công tác</p>
<p><strong>Giá tham khảo:</strong> 500.000 - 3.000.000đ/đêm</p>

<h2>2. Villa View Biển</h2>
<h3>Ưu điểm</h3>
<ul>
<li>Không gian riêng tư, rộng rãi</li>
<li>View biển tuyệt đẹp, có bể bơi riêng</li>
<li>Phù hợp nhóm lớn, tiệc nhóm</li>
<li>Có bếp nấu ăn, BBQ sân vườn</li>
</ul>
<p><strong>Phù hợp:</strong> Nhóm bạn 10-20 người, gia đình lớn, team building</p>
<p><strong>Giá tham khảo:</strong> 3.000.000 - 15.000.000đ/đêm (nguyên căn)</p>

<h2>3. Homestay</h2>
<h3>Ưu điểm</h3>
<ul>
<li>Giá rẻ, tiết kiệm</li>
<li>Trải nghiệm văn hoá địa phương</li>
<li>Chủ nhà nhiệt tình, tư vấn địa điểm</li>
</ul>
<p><strong>Phù hợp:</strong> Phượt, backpacker, du lịch tiết kiệm</p>
<p><strong>Giá tham khảo:</strong> 200.000 - 500.000đ/đêm</p>

<h2>Khu Vực Nên Ở</h2>
<p>Bản đồ phân bố khu vực lưu trú:</p>
<ul>
<li><strong>Bãi Cháy:</strong> ⭐ Phổ biến nhất — gần bến tàu, chợ đêm, Sun World</li>
<li><strong>Tuần Châu:</strong> Resort cao cấp, yên tĩnh, bãi biển riêng</li>
<li><strong>Hòn Gai:</strong> Giá tốt, view đẹp, gần chợ Hạ Long</li>
<li><strong>Vân Đồn:</strong> Xa trung tâm nhưng hoang sơ, bình yên</li>
</ul>

<blockquote>🏨 Đặt phòng qua HaLong24h để được giá ưu đãi và tư vấn miễn phí!</blockquote>',
                    'en' => '<h2>Choosing the Right Accommodation in Ha Long</h2>
<p>Ha Long offers diverse accommodation from budget to luxury options.</p>

<h2>1. Hotels</h2>
<p>Full amenities, professional service, central locations. Best for couples and small families.</p>
<p><strong>Price range:</strong> 500,000 - 3,000,000 VND/night</p>

<h2>2. Sea-View Villas</h2>
<p>Private space, stunning sea views, private pools. Best for groups of 10-20 people.</p>
<p><strong>Price range:</strong> 3,000,000 - 15,000,000 VND/night (entire villa)</p>

<h2>3. Homestays</h2>
<p>Budget-friendly, local cultural experience. Best for backpackers.</p>
<p><strong>Price range:</strong> 200,000 - 500,000 VND/night</p>',
                ],
                'featured_image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1200&q=80',
                'seo_title' => ['vi' => 'Ở Đâu Hạ Long 2025? So Sánh Khách Sạn, Villa, Homestay', 'en' => 'Where to Stay Ha Long 2025? Hotels vs Villas vs Homestays'],
                'seo_description' => ['vi' => 'So sánh lưu trú Hạ Long 2025: khách sạn, villa view biển, homestay giá rẻ. Gợi ý khu vực tốt nhất và giá tham khảo.', 'en' => 'Ha Long accommodation comparison 2025: hotels, villas, homestays with area guides and prices.'],
                'seo_keywords' => ['vi' => 'khách sạn hạ long, villa hạ long, homestay hạ long, ở đâu hạ long', 'en' => 'ha long hotel, ha long villa, ha long homestay, where to stay ha long'],
                'is_featured' => false,
                'views' => 6540,
                'author_name' => 'HaLong24h',
                'tags' => ['khách sạn', 'villa', 'homestay', 'Bãi Cháy', 'Tuần Châu', 'tiết kiệm'],
            ],

            // === POST 6: Kayak ===
            [
                'category' => 'du-thuyen-trai-nghiem',
                'title' => [
                    'vi' => 'Chèo Kayak Hạ Long: Hướng Dẫn Chi Tiết & 5 Tuyến Đẹp Nhất',
                    'en' => 'Kayaking in Ha Long Bay: Complete Guide & 5 Best Routes',
                ],
                'slug' => 'cheo-kayak-ha-long-huong-dan-chi-tiet',
                'excerpt' => [
                    'vi' => 'Hướng dẫn chèo kayak Hạ Long từ A-Z: chuẩn bị gì, đi đâu, giá bao nhiêu, lưu ý an toàn. Kèm 5 tuyến kayak đẹp nhất Vịnh Hạ Long.',
                    'en' => 'Complete kayaking guide in Ha Long Bay: what to prepare, where to go, prices, safety tips. Plus 5 most beautiful kayak routes.',
                ],
                'content' => [
                    'vi' => '<h2>Tại Sao Nên Chèo Kayak Ở Hạ Long?</h2>
<p>Chèo kayak là một trong những trải nghiệm <strong>được yêu thích nhất</strong> tại Vịnh Hạ Long. Bạn được tự do khám phá những vách đá, hang luồn, và góc khuất mà tàu lớn không thể đến được.</p>

<h2>Chuẩn Bị Gì?</h2>
<ul>
<li><strong>Trang phục:</strong> Quần áo nhanh khô, dép sandal, áo phao (được cung cấp)</li>
<li><strong>Đồ bảo vệ:</strong> Kem chống nắng SPF50+, mũ, kính râm có dây</li>
<li><strong>Đồ chống nước:</strong> Túi zip-lock cho điện thoại, túi dry bag cho đồ giá trị</li>
<li><strong>Nước uống:</strong> Mang theo ít nhất 500ml nước</li>
</ul>

<h2>5 Tuyến Kayak Đẹp Nhất</h2>

<h3>1. Hang Luồn — Tuyến kinh điển ⭐</h3>
<p>Chèo xuyên qua hang đá, phía bên kia là hồ nước xanh ngọc bích được bao quanh bởi vách đá dựng đứng. Khoảng 45 phút, phù hợp mọi trình độ.</p>

<h3>2. Làng Chài Cửa Vạn</h3>
<p>Chèo kayak đến làng chài nổi cổ kính, gặp gỡ ngư dân và tìm hiểu cuộc sống trên mặt nước. Khoảng 1 tiếng.</p>

<h3>3. Đảo Ba Hầm (Three Tunnel Island)</h3>
<p>Ba hang liên tiếp xuyên qua đảo, mỗi hang có độ rộng và ánh sáng khác nhau. Tuyến dành cho người có kinh nghiệm.</p>

<h3>4. Vịnh Lan Hạ</h3>
<p>Vùng vịnh yên bình hơn, nước trong vắt thấy đáy. Chèo quanh các đảo nhỏ, ghé bãi tắm hoang sơ.</p>

<h3>5. Hồ Ba Hầm</h3>
<p>Hồ nước ngọt bên trong đảo đá vôi, chỉ tiếp cận được bằng kayak qua hang hẹp. Cảm giác như khám phá thế giới bí ẩn.</p>

<h2>Giá & Cách Đặt</h2>
<ul>
<li><strong>Kayak tự chèo:</strong> 100.000-200.000đ/người/lượt (45 phút)</li>
<li><strong>Kayak có hướng dẫn:</strong> 300.000-500.000đ/người (2 tiếng)</li>
<li><strong>Kayak trong tour du thuyền:</strong> Thường miễn phí, đã bao gồm trong giá tour</li>
</ul>

<blockquote>🛶 Đặt tour du thuyền qua HaLong24h để được trải nghiệm kayak miễn phí!</blockquote>',
                    'en' => '<h2>Why Kayak in Ha Long Bay?</h2>
<p>Kayaking is one of the <strong>most beloved experiences</strong> in Ha Long Bay. You get to freely explore rock faces, tunnel caves, and hidden corners that large boats cannot reach.</p>

<h2>5 Best Kayak Routes</h2>
<h3>1. Luon Cave — The classic route ⭐</h3>
<p>Paddle through a rock tunnel to discover an emerald lagoon surrounded by towering cliffs. About 45 minutes, suitable for all levels.</p>',
                ],
                'featured_image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1200&q=80',
                'seo_title' => ['vi' => 'Chèo Kayak Hạ Long 2025 | 5 Tuyến Đẹp Nhất & Giá Chi Tiết', 'en' => 'Kayaking Ha Long Bay 2025 | 5 Best Routes & Prices'],
                'seo_description' => ['vi' => 'Hướng dẫn chèo kayak Hạ Long: 5 tuyến đẹp nhất, giá dịch vụ, chuẩn bị gì, lưu ý an toàn. Trải nghiệm không thể bỏ qua!', 'en' => 'Ha Long kayaking guide: 5 best routes, prices, preparation tips, safety notes.'],
                'seo_keywords' => ['vi' => 'chèo kayak hạ long, kayak vịnh hạ long, trải nghiệm hạ long, hang luồn', 'en' => 'kayaking ha long bay, ha long kayak, luon cave kayak'],
                'is_featured' => false,
                'views' => 5280,
                'author_name' => 'HaLong24h',
                'tags' => ['chèo kayak', 'Vịnh Hạ Long', 'du thuyền', 'phượt'],
            ],
        ];

        foreach ($posts as $i => $postData) {
            $category = BlogCategory::where('slug', $postData['category'])->first();
            $tagNames = $postData['tags'];
            unset($postData['category'], $postData['tags']);

            $postData['blog_category_id'] = $category?->id;
            $postData['is_published'] = true;
            $postData['published_at'] = now()->subDays(count($posts) - $i);

            $post = BlogPost::firstOrCreate(['slug' => $postData['slug']], $postData);

            // Sync tags
            $tagIds = [];
            foreach ($tagNames as $name) {
                if (isset($tags[$name])) {
                    $tagIds[] = $tags[$name]->id;
                }
            }
            $post->tags()->syncWithoutDetaching($tagIds);
        }
    }
}
