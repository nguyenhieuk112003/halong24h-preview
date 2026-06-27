<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\Guest\RoomController;
use App\Http\Controllers\Guest\CruiseController;
use App\Http\Controllers\Guest\BookingController;
use App\Http\Controllers\Guest\BlogController;
use App\Http\Controllers\Guest\ContactController;
use Illuminate\Support\Facades\Route;

// App Webview: Hiển thị giao diện xem phòng tĩnh từ app trên Subdomain riêng biệt
$miniwebDomain = env('MINIWEB_DOMAIN');
$previewRoomHandler = function (\Illuminate\Http\Request $request, $id = 'demo-123') {
    // Thử gọi API thật để lấy dữ liệu thuộc tính bằng slug ($id)
    $apiData = null;
    if ($id && $id !== 'demo-123' && $id !== 'error' && $id !== 'notfound') {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(8)->get("https://api.halong24h.com/properties/public/{$id}");
            if ($response->successful()) {
                $resBody = $response->json();
                if (isset($resBody['success']) && $resBody['success'] && isset($resBody['data'])) {
                    $apiData = $resBody['data'];
                }
            }
        } catch (\Exception $e) {
            // Không thành công thì bỏ qua để sử dụng Mock data làm fallback
        }
    }

    // Tạo danh sách ngày lịch trống ngẫu nhiên (60 ngày từ hôm nay)
    $calendars = [];
    $today = new \DateTime();
    for ($i = -15; $i < 45; $i++) {
        $date = (clone $today)->modify("+$i days");
        $rand = rand(0, 100);
        if ($rand < 60) {
            $status = 'available';
        } elseif ($rand < 85) {
            $status = 'booked';
        } else {
            $status = 'pending'; // Blocked/Held
        }
        $calendars[] = [
            'date' => $date->format('Y-m-d'),
            'status' => $status
        ];
    }

    if ($apiData) {
        $data = $apiData;
    } else {
        $data = [
            "id" => $id,
        "name" => "Villa Vịnh Xanh",
        "type" => 0,
        "code" => "VL001",
        "price" => 1500000,
        "view" => "sea",
        "address" => "Bãi Cháy, Quảng Ninh",
        "isActive" => true,
        "bedrooms" => 2,
        "bathrooms" => 1,
        "standardGuests" => 2,
        "maxGuests" => 4,
        "adults" => 2,
        "children" => 2,
        "weekdayPrice" => 1500000,
        "weekendPrice" => 2000000,
        "holidayPrice" => 2500000,
        "adultSurcharge" => 200000,
        "childSurcharge" => 100000,
        "latitude" => 20.9511,
        "longitude" => 107.0748,
        "mapLink" => "https://maps.google.com/?q=Bãi+Cháy+Hạ+Long",
        "description" => "Biệt thự Villa Vịnh Xanh mang đến không gian nghỉ dưỡng lý tưởng với tầm nhìn hướng biển tuyệt đẹp. Tọa lạc tại Bãi Cháy với đầy đủ tiện ích hiện đại đẳng cấp.",
        "rules" => "Không hút thuốc trong phòng, giữ trật tự sau 22h00.",
        "cancellationPolicy" => 0,
        "checkInTime" => "14:00",
        "checkOutTime" => "12:00",
        "amenities" => [
            "Wifi",
            "Điều hòa",
            "Bể bơi"
        ],
        "services" => [
            "BBQ",
            "Thuê xe máy"
        ],
        "images" => [
            [
                "id" => "uuid-img-1",
                "imageUrl" => "https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&q=80&w=1200",
                "isCover" => true,
                "order" => 0
            ],
            [
                "id" => "uuid-img-2",
                "imageUrl" => "https://images.unsplash.com/photo-1582719478250-c89402bb17cb?auto=format&fit=crop&q=80&w=1200",
                "isCover" => false,
                "order" => 1
            ],
            [
                "id" => "uuid-img-3",
                "imageUrl" => "https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&q=80&w=1200",
                "isCover" => false,
                "order" => 2
            ],
            [
                "id" => "uuid-img-4",
                "imageUrl" => "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&q=80&w=1200",
                "isCover" => false,
                "order" => 3
            ],
            [
                "id" => "uuid-img-5",
                "imageUrl" => "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&q=80&w=1200",
                "isCover" => false,
                "order" => 4
            ],
            [
                "id" => "uuid-img-6",
                "imageUrl" => "https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&q=80&w=1200",
                "isCover" => false,
                "order" => 5
            ]
        ],
        "calendars" => $calendars
    ];
    }

    if ($request->wantsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Operation successful',
            'data' => $data
        ]);
    }

    return view('room-preview', ['roomData' => $data]);
};

// Public routes (Mặc định vào thẳng trang preview)
Route::get('/', function (\Illuminate\Http\Request $request) use ($previewRoomHandler) {
    return $previewRoomHandler($request, 'demo-123');
})->name('home');

if ($miniwebDomain) {
    Route::domain($miniwebDomain)->group(function () use ($previewRoomHandler) {
        Route::get('/preview-room/{id?}', $previewRoomHandler)->name('miniweb.room.preview');
    });
} else {
    // Nếu chưa cấu hình domain riêng thì vẫn chạy trên domain chính
    Route::get('/preview-room/{id?}', $previewRoomHandler)->name('room.preview');
}

// // Rooms
// Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
// Route::get('/rooms/{room:slug}', [RoomController::class, 'show'])->name('rooms.show');

// // Cruises
// Route::get('/cruises', [CruiseController::class, 'index'])->name('cruises.index');
// Route::get('/cruises/{cruise:slug}', [CruiseController::class, 'show'])->name('cruises.show');

// // Booking
// Route::get('/booking/confirm/{room}', [BookingController::class, 'confirm'])->name('booking.confirm');
// Route::post('/booking/check-availability', [BookingController::class, 'checkAvailability'])->name('booking.check')->middleware('throttle:booking');
// Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store')->middleware('throttle:booking');
// Route::get('/booking/success', [BookingController::class, 'success'])->name('booking.success');

// // Auth routes
// Route::middleware('guest')->group(function () {
//     Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
//     Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
//     Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
//     Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:login');
// });
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// // Blog
// Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
// Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blog.show');

// // Static pages
// Route::get('/contact', fn() => \Inertia\Inertia::render('Contact'))->name('contact');
// Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:contact');
// Route::get('/services', function () {
//     $services = \App\Models\TouristService::where('is_active', true)->orderBy('sort_order')->get();
//     return \Inertia\Inertia::render('Services/Index', ['services' => $services]);
// })->name('services.index');

// Fallback: Khi không khớp với bất kỳ endpoint nào thì mặc định vào trang preview
Route::fallback(function (\Illuminate\Http\Request $request) use ($previewRoomHandler) {
    return $previewRoomHandler($request, 'demo-123');
});
