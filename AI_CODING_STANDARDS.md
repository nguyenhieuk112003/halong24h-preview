# AI Coding Standards — HaLong24h

> File này định nghĩa convention cho toàn bộ dự án. AI assistant **phải** tuân thủ khi sinh code.

---

## 📋 Mục Lục

1. [Kiến Trúc Tổng Quan](#-kiến-trúc-tổng-quan)
2. [Cấu Trúc Project](#-cấu-trúc-project)
3. [Naming Conventions](#-naming-conventions)
4. [Model Layer](#-model-layer)
5. [Controller Layer](#-controller-layer)
6. [Service Layer](#-service-layer)
7. [Event-Driven Architecture](#-event-driven-architecture)
8. [Validation](#-validation)
9. [Middleware & Authorization](#-middleware--authorization)
10. [Routing](#-routing)
11. [Database & Migrations](#-database--migrations)
12. [Seeder & Factory](#-seeder--factory)
13. [Frontend — Vue 3 + Inertia.js](#-frontend--vue-3--inertiajs)
14. [Localization (i18n)](#-localization-i18n)
15. [Tailwind CSS](#-tailwind-css)
16. [Error Handling](#-error-handling)
17. [Testing](#-testing)
18. [Security](#-security)
19. [Code Review Checklist](#-code-review-checklist)
20. [Image Handling](#-image-handling)
21. [Git Convention](#-git-convention)
22. [Best Practices](#-best-practices)
23. [Những Điều KHÔNG Làm](#-những-điều-không-làm)

---

## 🏗️ Kiến Trúc Tổng Quan

Dự án sử dụng **Laravel MVC + Service Layer + Event-Driven** kết hợp **Inertia.js SPA** pattern:

```
┌─────────────────────────────────────────────────┐
│                   Vue 3 SPA                     │
│        (Pages / Layouts / Composables)          │
├─────────────────────────────────────────────────┤
│                 Inertia.js v2                   │
│          (Bridge: Server ↔ Client)              │
├─────────────────────────────────────────────────┤
│          Controllers (Admin / Guest / Auth)      │
│             ↕              ↕                    │
│         Services       Events → Listeners       │
│             ↕                                   │
│          Models (Eloquent ORM)                   │
│             ↕                                   │
│        MySQL Database                           │
└─────────────────────────────────────────────────┘
```

**Design Patterns áp dụng:**
- **MVC Pattern**: Controller nhận request → xử lý logic → trả Inertia response
- **Service Layer Pattern**: Business logic phức tạp tách ra Service classes
- **Repository Pattern (via Eloquent)**: Model đóng vai trò Repository + Entity
- **Observer/Event-Driven Pattern**: Events + Listeners cho side effects (notifications)
- **Composition Pattern (Vue)**: Composables cho reusable frontend logic
- **Presenter Pattern**: Accessors trong Model để format/localize data

**Nguyên tắc:**
- Controller chỉ làm orchestration — không chứa business logic phức tạp
- Service chứa business logic, gọi external APIs, xử lý phức tạp
- Model chứa relationships, accessors, scopes, domain rules đơn giản
- Events để decouple side effects (notification, logging) khỏi main flow
- Vue composables để tái sử dụng logic giữa các components

---

## 📁 Cấu Trúc Project

### Backend (Laravel 12)
```
app/
├── Console/
│   └── Commands/              # Artisan commands
│       ├── TelegramTest.php
│       └── ZaloTest.php
├── Events/                    # Domain events
│   ├── BookingCreated.php
│   ├── BookingConfirmed.php
│   └── BookingCancelled.php
├── Http/
│   ├── Controllers/
│   │   ├── Controller.php     # Base controller
│   │   ├── Admin/             # Admin domain controllers (CRUD + custom actions)
│   │   │   ├── BookingController.php
│   │   │   ├── RoomController.php
│   │   │   ├── CruiseController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ServiceController.php
│   │   │   ├── CarouselController.php
│   │   │   ├── UserController.php
│   │   │   ├── ReviewController.php
│   │   │   ├── MessageController.php
│   │   │   └── SettingController.php
│   │   ├── Guest/             # Public domain controllers
│   │   │   ├── HomeController.php
│   │   │   ├── RoomController.php
│   │   │   ├── CruiseController.php
│   │   │   └── BookingController.php
│   │   └── Auth/              # Authentication
│   │       └── AuthController.php
│   ├── Requests/
│   │   └── Admin/             # Form Request validation classes
│   │       ├── StoreRoomRequest.php
│   │       ├── UpdateRoomRequest.php
│   │       ├── StoreCruiseRequest.php
│   │       ├── UpdateCruiseRequest.php
│   │       ├── StoreServiceRequest.php
│   │       └── UpdateServiceRequest.php
│   └── Middleware/
│       ├── AdminMiddleware.php
│       ├── HandleInertiaRequests.php
│       └── SetLocale.php
├── Listeners/                 # Event listeners
│   └── SendBookingNotification.php
├── Models/                    # Eloquent models
│   ├── User.php
│   ├── Room.php
│   ├── Booking.php
│   ├── BookingDetail.php
│   ├── Cruise.php
│   └── ...
├── Providers/
│   └── AppServiceProvider.php
└── Services/                  # Business logic services
    ├── TelegramService.php
    └── ZaloService.php
```

### Frontend (Vue 3 + Inertia.js)
```
resources/
├── css/
│   └── app.css                # Tailwind + custom styles
├── js/
│   ├── app.js                 # Vue app entry point
│   ├── bootstrap.js           # Axios + global config
│   ├── Layouts/
│   │   ├── AdminLayout.vue    # Layout cho admin pages
│   │   └── GuestLayout.vue    # Layout cho public pages
│   ├── Pages/
│   │   ├── Admin/             # Admin pages
│   │   │   ├── Bookings/
│   │   │   │   ├── Index.vue
│   │   │   │   ├── New.vue
│   │   │   │   ├── Show.vue
│   │   │   │   └── Refunds.vue
│   │   │   ├── Rooms/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── Cruises/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── Services/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── Dashboard.vue
│   │   │   ├── Carousel.vue
│   │   │   ├── Users.vue
│   │   │   ├── Reviews.vue
│   │   │   ├── Messages.vue
│   │   │   └── Settings.vue
│   │   ├── Auth/
│   │   │   ├── Login.vue
│   │   │   └── Register.vue
│   │   ├── Booking/
│   │   │   ├── Confirm.vue
│   │   │   └── Success.vue
│   │   ├── Cruises/
│   │   │   ├── Index.vue
│   │   │   └── Show.vue
│   │   ├── Rooms/
│   │   │   ├── Index.vue
│   │   │   └── Show.vue
│   │   ├── Services/
│   │   │   └── Index.vue
│   │   ├── Home.vue
│   │   ├── About.vue
│   │   └── Contact.vue
│   └── composables/           # Reusable Vue logic
│       ├── useLocale.js
│       └── usePrice.js
├── views/
│   ├── app.blade.php          # Inertia root template
│   └── welcome.blade.php
└── ...
```

### Routing & Config
```
routes/
├── web.php                    # Guest/public routes
├── admin.php                  # Admin routes (protected)
└── console.php                # Console commands

config/
├── app.php
├── auth.php
├── database.php
├── services.php               # Third-party service configs
└── ...

database/
├── factories/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2024_01_01_000001_create_property_tables.php
│   ├── 2024_01_01_000002_create_room_tables.php
│   ├── 2024_01_01_000003_create_booking_tables.php
│   ├── 2024_01_01_000004_create_cruise_tables.php
│   └── 2024_01_01_000005_create_content_tables.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── AdminUserSeeder.php
    ├── LookupDataSeeder.php
    ├── BuildingSeeder.php
    ├── SampleRoomSeeder.php
    ├── CruiseAndTourSeeder.php
    └── SettingsSeeder.php

lang/
├── en.json                    # English translations
└── vi.json                    # Vietnamese translations
```

---

## 🏷️ Naming Conventions

### PHP — Classes & Interfaces

| Thành phần       | Convention                    | Ví dụ                                    |
|------------------|-------------------------------|------------------------------------------|
| Controller       | PascalCase + `Controller`     | `BookingController`, `RoomController`    |
| Model            | PascalCase, số ít             | `Room`, `Booking`, `CruiseCabin`         |
| Service          | PascalCase + `Service`        | `TelegramService`, `ZaloService`         |
| Event            | PascalCase, past participle   | `BookingCreated`, `BookingConfirmed`     |
| Listener         | PascalCase, verb phrase       | `SendBookingNotification`                |
| Middleware       | PascalCase                    | `AdminMiddleware`, `SetLocale`           |
| Form Request     | `Store/Update` + Entity + `Request` | `StoreRoomRequest`, `UpdateCruiseRequest` |
| Seeder           | PascalCase + `Seeder`         | `AdminUserSeeder`, `LookupDataSeeder`    |
| Command          | PascalCase                    | `TelegramTest`                           |

### PHP — Methods & Properties

| Thành phần       | Convention          | Ví dụ                                        |
|------------------|---------------------|----------------------------------------------|
| Public method    | camelCase            | `index()`, `store()`, `toggleStatus()`       |
| Private method   | camelCase            | `buildBookingData()`, `getTranslations()`    |
| Property         | camelCase            | `$guarded`, `$botToken`                      |
| Protected field  | camelCase            | `protected string $botToken`                 |
| Relationship     | camelCase, mô tả    | `propertyType()`, `bedroomLayouts()`         |
| Accessor         | `getXxxAttribute`    | `getLocalizedNameAttribute()`                |
| Scope            | `scopeXxx`           | `scopeActive()`, `scopePublished()`          |

### PHP — Files & Folders

- **Files**: Tên file = Tên class (ví dụ: `Room.php` chứa class `Room`)
- **Folders**: PascalCase (ví dụ: `Controllers`, `Models`, `Services`)
- **Controllers domain**: Group trong subfolder `Admin/`, `Guest/`, `Auth/`

### Database

| Thành phần       | Convention                   | Ví dụ                                   |
|------------------|------------------------------|------------------------------------------|
| Table            | snake_case, số nhiều         | `bookings`, `room_images`               |
| Column           | snake_case                   | `check_in`, `booking_status`            |
| Column i18n      | `{col}_vi`, `{col}_en`      | `name_vi`, `name_en`, `description_vi`  |
| Foreign key      | `{table_singular}_id`        | `room_id`, `user_id`, `building_id`     |
| Boolean          | `is_` prefix hoặc tên trực tiếp | `is_active`, `is_thumb`, `status`    |
| Pivot table      | `{table1}_{table2}`         | `room_amenities`, `room_features`       |
| Ordering         | `sort_order`                 | `sort_order` (integer, default 0)       |
| Timestamps       | Auto                         | `created_at`, `updated_at`              |
| Soft delete      | Auto                         | `deleted_at`                            |

### Vue.js / JavaScript

| Thành phần    | Convention          | Ví dụ                                 |
|---------------|---------------------|----------------------------------------|
| Page file     | PascalCase `.vue`   | `Index.vue`, `Show.vue`, `Form.vue`   |
| Layout file   | PascalCase `.vue`   | `AdminLayout.vue`, `GuestLayout.vue`  |
| Composable    | `use` + PascalCase  | `useLocale.js`, `usePrice.js`         |
| Variable      | camelCase            | `isLoading`, `selectedRoom`           |
| Function      | camelCase            | `handleSubmit()`, `toggleMenu()`      |
| Constant      | camelCase hoặc UPPER | `maxGuests`, `API_TIMEOUT`            |
| Props         | camelCase            | `roomData`, `isActive`                |
| Event emit    | kebab-case           | `@update:modelValue`                  |
| Route names   | dot notation         | `route('rooms.show', room.slug)`      |

---

## 🎯 Model Layer

### Entity Pattern (Eloquent Model)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

// Ví dụ: Room, Cruise, TouristService, etc.
class Room extends Model
{
    use SoftDeletes, HasSlug;

    protected $guarded = [];

    // ── Slug Configuration ──

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name_vi')
            ->saveSlugsTo('slug');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Casts ──

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'status' => 'boolean',
        ];
    }

    // ── BelongsTo ──

    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    // ── HasMany ──

    public function images(): HasMany
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // ── HasOne ──

    public function detail(): HasOne
    {
        return $this->hasOne(BookingDetail::class);
    }

    // ── BelongsToMany ──

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'room_amenities')
            ->withPivot('is_free', 'note');
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'room_features');
    }

    // ── Accessors ──

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_vi;
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_vi;
    }
}
```

**Quy tắc:**
- Dùng `$guarded = []` — **KHÔNG dùng `$fillable`**
- Khai báo **return type** cho tất cả relationships: `BelongsTo`, `HasMany`, `HasOne`, `BelongsToMany`
- Tổ chức relationships bằng **comment separator**: `// ── BelongsTo ──`, `// ── HasMany ──`, etc.
- **Thứ tự trong Model:**
  1. `use` traits (`SoftDeletes`, `HasSlug`)
  2. Properties (`$guarded`, `$table`, etc.)
  3. Slug/Route configuration
  4. `casts()` method
  5. Relationships (BelongsTo → HasOne → HasMany → BelongsToMany)
  6. Accessors / Mutators
  7. Scopes
  8. Custom methods
- Dùng `SoftDeletes` khi entity cần soft delete
- Dùng `HasSlug` (Spatie) khi cần slug URL
- Override `getRouteKeyName()` trả về `'slug'` cho route model binding
- Accessor cho i18n: `getLocalized{Field}Attribute()`
- HasMany với ordering: `->orderBy('sort_order')`
- BelongsToMany với pivot data: `->withPivot('column1', 'column2')`

### Lookup Model (bảng tham chiếu)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Ví dụ: PropertyType, RoomType, ViewType, AmenityCategory, etc.
class PropertyType extends Model
{
    protected $guarded = [];

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
```

**Quy tắc cho lookup models:**
- Không cần `SoftDeletes` (dữ liệu tham chiếu ít khi xóa)
- Đơn giản, chỉ có relationships ngược

---

## 📦 Controller Layer

### Admin Controller Pattern

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

// Ví dụ: RoomController, CruiseController, ServiceController, etc.
class RoomController extends Controller
{
    /**
     * Danh sách với filtering + pagination
     */
    public function index(Request $request)
    {
        $rooms = Room::with(['building', 'propertyType', 'images'])
            ->when($request->search, function ($q, $s) {
                $q->where('name_vi', 'like', "%{$s}%")
                  ->orWhere('name_en', 'like', "%{$s}%");
            })
            ->when($request->status !== null, fn($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Rooms/Index', [
            'rooms' => $rooms,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    /**
     * Form tạo mới
     */
    public function create()
    {
        return Inertia::render('Admin/Rooms/Form', [
            'buildings' => Building::all(),
            'roomTypes' => RoomType::all(),
            // ... lookup data
        ]);
    }

    /**
     * Lưu mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_vi' => 'required|string|max:150',
            'name_en' => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            // ... other rules
        ]);

        $room = Room::create($request->all());

        // Handle relationships (images, features, etc.)
        // ...

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Tạo phòng thành công!');
    }

    /**
     * Form chỉnh sửa
     */
    public function edit(Room $room)
    {
        $room->load(['images', 'facilities', 'features']);

        return Inertia::render('Admin/Rooms/Form', [
            'room' => $room,
            'buildings' => Building::all(),
            // ... lookup data
        ]);
    }

    /**
     * Cập nhật
     */
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'name_vi' => 'required|string|max:150',
            'name_en' => 'required|string|max:150',
            // ...
        ]);

        $room->update($request->all());

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Cập nhật thành công!');
    }

    /**
     * Xóa (soft delete)
     */
    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Đã xóa phòng!');
    }

    /**
     * Toggle trạng thái active/inactive
     */
    public function toggleStatus(Room $room)
    {
        $room->update(['status' => !$room->status]);

        return back()->with('success', 'Đã cập nhật trạng thái!');
    }
}
```

**Quy tắc:**
- Kế thừa từ `Controller` (base controller)
- Namespace theo domain: `App\Http\Controllers\Admin\`, `App\Http\Controllers\Guest\`
- **RESTful methods chuẩn**: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`
- **Custom action methods**: `toggleStatus()`, `confirm()`, `cancel()`, `approve()`
- Trả về `Inertia::render('Page/Path', [...])` cho SPA pages
- Trả về `redirect()->route()` với `->with('success', ...)` cho form submissions
- Trả về `back()->with()` cho inline actions (toggle, confirm, cancel)
- **Eager loading**: Luôn dùng `with()` hoặc `load()` để tránh N+1 queries
- **Conditional filtering**: Dùng `when()` method chain
- **Pagination**: `paginate(15)->withQueryString()`
- **Validation**: Dùng `$request->validate()` trực tiếp trong controller

### Guest Controller Pattern

```php
<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

// Ví dụ: RoomController, CruiseController, HomeController, etc.
class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::with(['images', 'building', 'propertyType', 'roomType'])
            ->where('status', true)
            ->when($request->type, fn($q, $v) => $q->where('property_type_id', $v))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Rooms/Index', [
            'rooms' => $rooms,
            'filters' => $request->only(['type', 'price_range']),
        ]);
    }

    public function show(Room $room)
    {
        $room->load(['images', 'building', 'propertyType', 'roomType',
                      'viewType', 'facilities', 'features', 'bedroomLayouts',
                      'paidServices', 'reviews']);

        return Inertia::render('Rooms/Show', [
            'room' => $room,
            'relatedRooms' => Room::with(['images'])
                ->where('property_type_id', $room->property_type_id)
                ->where('id', '!=', $room->id)
                ->where('status', true)
                ->limit(3)
                ->get(),
        ]);
    }
}
```

**Quy tắc Guest controllers:**
- Luôn filter `where('status', true)` cho public data
- Route model binding qua slug: `Room $room` (vì `getRouteKeyName()` returns `'slug'`)
- Eager load đầy đủ relationships cần hiển thị
- Truyền related/lookup data kèm theo khi cần

---

## 🔧 Service Layer

### Service Pattern

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// Ví dụ: TelegramService, ZaloService, PaymentService, etc.
class TelegramService
{
    protected string $botToken;
    protected string $chatId;
    protected string $apiUrl = 'https://api.telegram.org/bot';

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token', '');
        $this->chatId = config('services.telegram.chat_id', '');
    }

    /**
     * Kiểm tra service đã được cấu hình chưa
     */
    public function isConfigured(): bool
    {
        return !empty($this->botToken) && !empty($this->chatId);
    }

    /**
     * Gửi message cơ bản
     */
    public function sendMessage(string $message, ?string $chatId = null): bool
    {
        if (!$this->isConfigured()) {
            Log::warning('Telegram bot chưa được cấu hình.');
            return false;
        }

        try {
            $response = Http::post("{$this->apiUrl}{$this->botToken}/sendMessage", [
                'chat_id' => $chatId ?? $this->chatId,
                'text' => $message,
                'parse_mode' => 'HTML',
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Telegram API error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram notification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Gửi thông báo đặt phòng mới
     */
    public function sendBookingCreated(array $data): bool
    {
        $message = "🏨 <b>ĐƠN HÀNG MỚI #{$data['booking_code']}</b>\n"
            . "👤 Khách: <b>{$data['guest_name']}</b>\n"
            . "📱 SĐT: {$data['guest_phone']}\n"
            . "🏠 Phòng: {$data['room_name']}\n"
            . "📅 {$data['check_in']} → {$data['check_out']} ({$data['nights']} đêm)\n"
            . "💰 Tổng: <b>" . number_format($data['total_pay']) . "đ</b>";

        return $this->sendMessage($message);
    }
}
```

**Quy tắc:**
- Services đặt trong `app/Services/`
- Naming: `{Domain}Service` (ví dụ: `TelegramService`, `ZaloService`)
- **Constructor**: Load config từ `config()` helper — **KHÔNG hardcode credentials**
- **Config reference**: Đặt trong `config/services.php`, giá trị từ `.env`
- **Error handling**: Try-catch + `Log::error()` cho mọi external API calls
- **Return type**: `bool` cho actions (success/failure), data type cho queries
- **Method `isConfigured()`**: Kiểm tra config trước khi gọi API
- Dùng Laravel `Http` facade cho HTTP requests
- Dùng `Log` facade cho logging

---

## 📡 Event-Driven Architecture

### Event Pattern

```php
<?php

namespace App\Events;

use App\Models\Booking;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Ví dụ: BookingCreated, BookingConfirmed, BookingCancelled, etc.
class BookingCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(public Booking $booking) {}
}
```

**Quy tắc:**
- Events đặt trong `app/Events/`
- Naming: PascalCase, past participle — `{Entity}{Action}` (ví dụ: `BookingCreated`)
- Dùng traits: `Dispatchable`, `SerializesModels`
- Constructor với **promoted properties**: `public function __construct(public Booking $booking) {}`
- Event chỉ chứa data, **không chứa logic**

### Listener Pattern

```php
<?php

namespace App\Listeners;

use App\Events\BookingCancelled;
use App\Events\BookingConfirmed;
use App\Events\BookingCreated;
use App\Services\TelegramService;
use App\Services\ZaloService;

// Ví dụ: SendBookingNotification, UpdateInventory, etc.
class SendBookingNotification
{
    public function __construct(
        protected TelegramService $telegram,
        protected ZaloService $zalo,
    ) {}

    /**
     * Build common booking data array
     */
    protected function buildBookingData($booking): array
    {
        return [
            'booking_code' => $booking->booking_code,
            'guest_name' => $booking->guest_name,
            'guest_phone' => $booking->guest_phone ?? '',
            'room_name' => $booking->room->localized_name ?? $booking->room->name_vi,
            'check_in' => date('d/m/Y', strtotime($booking->check_in)),
            'check_out' => date('d/m/Y', strtotime($booking->check_out)),
            'nights' => $booking->detail->nights ?? 0,
            'total_pay' => $booking->detail->total_pay ?? 0,
            'admin_url' => url("/admin/bookings/{$booking->id}"),
        ];
    }

    public function handleBookingCreated(BookingCreated $event): void
    {
        $booking = $event->booking->load(['room', 'detail']);
        $data = $this->buildBookingData($booking);

        $this->telegram->sendBookingCreated($data);
        $this->zalo->sendBookingCreated($data);
    }

    public function handleBookingConfirmed(BookingConfirmed $event): void
    {
        $booking = $event->booking->load(['room', 'detail']);
        $data = $this->buildBookingData($booking);
        $data['confirmed_by'] = auth()->user()->name ?? 'Admin';

        $this->telegram->sendBookingConfirmed($data);
        $this->zalo->sendBookingConfirmed($data);
    }

    public function handleBookingCancelled(BookingCancelled $event): void
    {
        $booking = $event->booking->load(['room', 'detail']);
        $data = $this->buildBookingData($booking);
        $data['cancelled_by'] = auth()->user()->name ?? 'Admin';

        $this->telegram->sendBookingCancelled($data);
        $this->zalo->sendBookingCancelled($data);
    }
}
```

**Quy tắc:**
- Listeners đặt trong `app/Listeners/`
- Naming: Verb phrase — `Send{What}`, `Update{What}`
- **Constructor injection** cho Services: `protected TelegramService $telegram`
- **Promoted properties** trong constructor
- Method naming: `handle{EventName}` (ví dụ: `handleBookingCreated`)
- Return type: `void`
- Helper methods: `protected` scope, prefix `build` cho data preparation
- Eager load relationships trong listener: `$event->booking->load(['room', 'detail'])`

### Event Registration

```php
// app/Providers/AppServiceProvider.php

use App\Events\BookingCreated;
use App\Events\BookingConfirmed;
use App\Events\BookingCancelled;
use App\Listeners\SendBookingNotification;
use Illuminate\Support\Facades\Event;

public function boot(): void
{
    Event::listen(BookingCreated::class, [SendBookingNotification::class, 'handleBookingCreated']);
    Event::listen(BookingConfirmed::class, [SendBookingNotification::class, 'handleBookingConfirmed']);
    Event::listen(BookingCancelled::class, [SendBookingNotification::class, 'handleBookingCancelled']);
}
```

### Dispatching Events

```php
// Trong Controller
BookingCreated::dispatch($booking);
BookingConfirmed::dispatch($booking);
BookingCancelled::dispatch($booking);
```

**Quy tắc:**
- Đăng ký events trong `AppServiceProvider::boot()`
- Sử dụng `Event::listen()` với array syntax cho method mapping
- Dispatch events bằng static method `::dispatch()` — **không dùng `event()` helper**

---

## ✅ Validation

### Request Validation Pattern

```php
// Trong Controller — inline validation
public function store(Request $request)
{
    $request->validate([
        // Required fields
        'name_vi' => 'required|string|max:150',
        'name_en' => 'required|string|max:150',

        // Foreign keys
        'room_id' => 'required|exists:rooms,id',
        'building_id' => 'nullable|exists:buildings,id',

        // Dates
        'check_in' => 'required|date|after_or_equal:today',
        'check_out' => 'required|date|after:check_in',

        // Numbers
        'price' => 'required|integer|min:0',
        'adult' => 'required|integer|min:1|max:20',

        // Contact
        'guest_name' => 'required|string|max:100',
        'guest_phone' => 'required|string|max:20',
        'guest_email' => 'nullable|email|max:100',

        // Boolean
        'is_active' => 'boolean',

        // Arrays & JSON
        'images' => 'array',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

        // Optional text
        'description_vi' => 'nullable|string|max:5000',
        'note' => 'nullable|string|max:500',
    ]);

    // ... process data
}
```

**Quy tắc:**
- Dùng `$request->validate()` trực tiếp trong controller cho CRUD đơn giản
- **Tạo Form Request** riêng khi validation phức tạp (>10 rules hoặc reusable)
- **Group validation rules** bằng comment: Required, Foreign keys, Dates, Numbers, etc.
- **Validation rules thường dùng:**
  - `required|string|max:{n}` cho text
  - `required|exists:{table},{column}` cho foreign keys
  - `required|date|after_or_equal:today` cho dates
  - `required|integer|min:0` cho numbers
  - `nullable|email` cho optional email
  - `boolean` cho toggle fields
  - `array` + `{field}.*` cho array items

### Form Request Pattern (khi cần)

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Ví dụ: StoreRoomRequest, UpdateBookingRequest, etc.
class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    public function rules(): array
    {
        return [
            'name_vi' => 'required|string|max:150',
            'name_en' => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            // ...
        ];
    }

    public function messages(): array
    {
        return [
            'name_vi.required' => 'Tên phòng (tiếng Việt) là bắt buộc.',
            // ... custom messages khi cần
        ];
    }
}
```

**Quy tắc:**
- Form Request đặt trong `app/Http/Requests/`
- Naming: `Store{Entity}Request`, `Update{Entity}Request`
- `authorize()` return `true` nếu authorization xử lý bằng middleware
- Custom messages chỉ khi cần, mặc định dùng Laravel messages

---

## 🔒 Middleware & Authorization

### Middleware Pattern

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Ví dụ: AdminMiddleware, SetLocale, etc.
class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403);
        }

        return $next($request);
    }
}
```

### Inertia Middleware (Shared Data)

```php
<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'locale' => app()->getLocale(),
            'translations' => fn () => $this->getTranslations(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }

    private function getTranslations(): array
    {
        $locale = app()->getLocale();
        $path = lang_path("{$locale}.json");

        if (!file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true) ?? [];
    }
}
```

**Quy tắc:**
- Middleware đặt trong `app/Http/Middleware/`
- **Shared data qua Inertia**: `auth`, `locale`, `translations`, `flash`
- Dùng **lazy evaluation** với `fn ()` cho heavy data (translations)
- Flash messages: `success` và `error` keys

---

## 🌐 Routing

### Guest Routes (routes/web.php)

```php
<?php

use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\Guest\RoomController;
use App\Http\Controllers\Guest\BookingController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Resource listing + detail (slug-based)
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room:slug}', [RoomController::class, 'show'])->name('rooms.show');

// Booking flow
Route::get('/booking/confirm/{room}', [BookingController::class, 'confirm'])->name('booking.confirm');
Route::post('/booking/check-availability', [BookingController::class, 'checkAvailability'])->name('booking.check');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/success', [BookingController::class, 'success'])->name('booking.success');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Static pages (inline rendering)
Route::get('/about', fn() => Inertia::render('About'))->name('about');
Route::get('/contact', fn() => Inertia::render('Contact'))->name('contact');
```

### Admin Routes (routes/admin.php)

```php
<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['web', 'auth', 'admin'])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD resources
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::resource('cruises', CruiseController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);

    // Custom actions (toggle, confirm, cancel, approve)
    Route::patch('rooms/{room}/toggle-status', [RoomController::class, 'toggleStatus'])->name('rooms.toggle-status');
    Route::patch('bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::patch('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');

    // Read-only resources
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/new', [BookingController::class, 'newBookings'])->name('bookings.new');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');

    // Settings (single resource)
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});
```

**Quy tắc:**
- **Guest routes**: `routes/web.php` — public, no middleware
- **Admin routes**: `routes/admin.php` — prefix `admin`, middleware `['web', 'auth', 'admin']`
- **Route naming**: dot notation `{domain}.{resource}.{action}`
  - Guest: `rooms.index`, `rooms.show`, `booking.store`
  - Admin: `admin.rooms.index`, `admin.bookings.confirm`
- **Route model binding** qua slug: `{room:slug}` cho public URLs
- **Route model binding** qua ID: `{booking}` cho admin URLs
- **Resource routes**: `Route::resource()` với `->except(['show'])` (admin không cần public show)
- **Custom actions**: dùng `Route::patch()` cho state changes (toggle, confirm, cancel)
- **HTTP methods:**
  - `GET` — đọc/hiển thị
  - `POST` — tạo mới
  - `PUT` — cập nhật toàn bộ
  - `PATCH` — cập nhật một phần / toggle / action
  - `DELETE` — xóa
- **Static pages**: Inline closure `fn() => Inertia::render('Page')`

---

## 🗄️ Database & Migrations

### Migration Pattern

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Main table
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('property_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('building_id')->nullable()->constrained()->nullOnDelete();

            // Bilingual fields
            $table->string('name_vi', 150);
            $table->string('name_en', 150);
            $table->string('slug', 200)->unique();
            $table->text('description_vi')->nullable();
            $table->text('description_en')->nullable();

            // Specs
            $table->integer('bedroom_count')->nullable();
            $table->integer('area')->nullable();
            $table->integer('adult')->default(2);

            // Pricing
            $table->integer('price')->default(0);
            $table->integer('price_weekend')->nullable();
            $table->integer('deposit_amount')->default(0);

            // Status & ordering
            $table->boolean('status')->default(true);
            $table->integer('sort_order')->default(0);

            // Timestamps
            $table->softDeletes();
            $table->timestamps();
        });

        // Child table (1-N)
        Schema::create('room_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('image', 150);
            $table->boolean('is_thumb')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Pivot table (N-N)
        Schema::create('room_amenities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();
            $table->boolean('is_free')->default(true);
            $table->string('note', 200)->nullable();
            $table->unique(['room_id', 'facility_id']);
        });
    }

    public function down(): void
    {
        // Drop in reverse order (child → pivot → parent)
        Schema::dropIfExists('room_amenities');
        Schema::dropIfExists('room_images');
        Schema::dropIfExists('rooms');
    }
};
```

**Quy tắc:**
- Migration dùng **anonymous class**: `return new class extends Migration`
- **Migration naming**: `{timestamp}_create_{domain}_tables.php` — gom theo domain
- **Thứ tự columns trong table:**
  1. `$table->id()`
  2. Foreign keys
  3. Bilingual fields (`name_vi`, `name_en`)
  4. Slug
  5. Other data fields
  6. Pricing fields
  7. Status & ordering (`status`, `sort_order`)
  8. `$table->softDeletes()` (nếu cần)
  9. `$table->timestamps()`
- **Foreign keys:**
  - `foreignId('xxx_id')->constrained()->cascadeOnDelete()` — xóa parent → xóa children
  - `foreignId('xxx_id')->nullable()->constrained()->nullOnDelete()` — xóa parent → set null
- **Bilingual columns**: `{column}_vi`, `{column}_en` — Vietnamese trước
- **String lengths**: Chỉ định explicit length `string('name', 150)` thay vì default 255
- **Defaults**: `->default(0)`, `->default(true)`, `->default('available')`
- **Pivot tables:**
  - Không cần `timestamps()` (trừ khi track khi nào add)
  - Luôn có `unique()` constraint cho cặp FK
  - Thêm extra pivot columns khi cần (`is_free`, `note`, `price_override`)
- **`down()` method**: Drop theo thứ tự ngược (children → parent)
- **Indexes**: `$table->index('column')` cho frequently queried columns
  - `$table->unique(['col1', 'col2'])` cho composite uniqueness

### Migration Commands

```bash
# Tạo migration
php artisan make:migration create_room_tables

# Chạy migration
php artisan migrate

# Rollback
php artisan migrate:rollback

# Fresh (drop all + re-migrate + seed)
php artisan migrate:fresh --seed
```

---

## 🌱 Seeder & Factory

### Seeder Pattern

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// Ví dụ: AdminUserSeeder, LookupDataSeeder, BuildingSeeder, etc.
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@halong24h.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);
    }
}
```

### DatabaseSeeder

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            LookupDataSeeder::class,
            BuildingSeeder::class,
            SampleRoomSeeder::class,
            CruiseAndTourSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
```

**Quy tắc:**
- Seeders đặt trong `database/seeders/`
- Naming: `{Entity}Seeder` hoặc `{Purpose}Seeder`
- Thứ tự call: Lookup data → Parent entities → Child entities
- Dùng `Model::create()` — **KHÔNG dùng raw DB insert** trừ khi performance critical
- Seed command: `php artisan db:seed` hoặc `php artisan migrate:fresh --seed`

---

## 🖥️ Frontend — Vue 3 + Inertia.js

### Quy Tắc Bắt Buộc

- **CHỈ dùng `<script setup>`** (Composition API) — **KHÔNG BAO GIỜ** dùng Options API
- **KHÔNG dùng TypeScript** — dự án dùng JavaScript thuần (`.js`, `.vue`)
- **Thứ tự block trong `.vue`**: `<script setup>` → `<template>` → `<style>` (nếu có)

### Vue Page Pattern

```vue
<script setup>
// 1. Vue imports
import { ref, computed, watch, onMounted } from 'vue';

// 2. Inertia imports
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';

// 3. Layout imports
import GuestLayout from '@/Layouts/GuestLayout.vue';
// hoặc: import AdminLayout from '@/Layouts/AdminLayout.vue';

// 4. Component imports
import RoomCard from '@/Components/RoomCard.vue';

// 5. Composable imports
import { useLocale } from '@/composables/useLocale';
import { usePrice } from '@/composables/usePrice';

// 6. Initialize composables
const { t, isVi, switchLocale } = useLocale();
const { formatPrice, formatPriceShort } = usePrice();

// 7. Props definition
const props = defineProps({
    rooms: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    relatedRooms: { type: Array, default: () => [] },
});

// 8. Reactive state
const search = ref('');
const isLoading = ref(false);
const selectedTab = ref('details');

// 9. Computed properties
const filteredRooms = computed(() => {
    if (!search.value) return props.rooms;
    return props.rooms.filter(r =>
        r.name_vi.toLowerCase().includes(search.value.toLowerCase())
    );
});

const roomName = computed(() => {
    return isVi.value ? props.room?.name_vi : props.room?.name_en;
});

// 10. Methods
function handleSearch() {
    router.get(route('rooms.index'), { search: search.value }, {
        preserveState: true,
        preserveScroll: true,
    });
}

function getRoomName(room) {
    return isVi.value ? room.name_vi : room.name_en;
}

function getThumb(room) {
    const thumb = room.images?.find(img => img.is_thumb);
    if (thumb) return `/storage/rooms/${thumb.image}`;
    if (room.images?.length) return `/storage/rooms/${room.images[0].image}`;
    return '/images/placeholder.jpg';
}

// 11. Watchers (nếu cần)
watch(search, (val) => {
    // debounce search...
});

// 12. Lifecycle hooks (nếu cần)
onMounted(() => {
    // ...
});
</script>

<template>
    <Head :title="t('Rooms')" />

    <GuestLayout>
        <!-- Page content -->
        <div class="max-w-7xl mx-auto px-4 py-8">
            <h1 class="text-3xl font-bold text-navy-900">
                {{ t('Our Rooms') }}
            </h1>

            <!-- Room cards grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
                <div v-for="room in filteredRooms" :key="room.id"
                     class="bg-white rounded-xl shadow-luxury overflow-hidden">
                    <img :src="getThumb(room)" :alt="getRoomName(room)"
                         class="w-full h-48 object-cover" />
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-navy-800">
                            {{ getRoomName(room) }}
                        </h3>
                        <p class="text-gold-600 font-bold mt-2">
                            {{ formatPrice(room.price) }}
                            <span class="text-sm text-gray-500 font-normal">/ {{ t('night') }}</span>
                        </p>
                        <Link :href="route('rooms.show', room.slug)"
                              class="btn-gold mt-4 block text-center">
                            {{ t('View Details') }}
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
```

**Quy tắc cấu trúc `<script setup>`:**

| Thứ tự | Block                  | Nội dung                                      |
|--------|------------------------|-----------------------------------------------|
| 1      | Vue imports            | `ref`, `computed`, `watch`, `onMounted`        |
| 2      | Inertia imports        | `Head`, `Link`, `router`, `useForm`, `usePage` |
| 3      | Layout imports         | `GuestLayout`, `AdminLayout`                   |
| 4      | Component imports      | Custom components                              |
| 5      | Composable imports     | `useLocale`, `usePrice`                        |
| 6      | Initialize composables | `const { t, isVi } = useLocale()`              |
| 7      | Props                  | `defineProps({ ... })`                          |
| 8      | Reactive state         | `ref()`, `reactive()`                          |
| 9      | Computed               | `computed(() => ...)`                           |
| 10     | Methods                | Regular functions                              |
| 11     | Watchers               | `watch()`, `watchEffect()`                     |
| 12     | Lifecycle hooks        | `onMounted()`, `onUnmounted()`                 |

### Inertia Form Handling Pattern

```vue
<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    name_vi: '',
    name_en: '',
    price: 0,
    guest_name: '',
    guest_phone: '',
    check_in: '',
    check_out: '',
});

function handleSubmit() {
    form.post(route('booking.store'), {
        onSuccess: () => {
            form.reset();
        },
        onError: (errors) => {
            // Errors auto-mapped to form.errors
        },
        preserveScroll: true,
    });
}
</script>

<template>
    <form @submit.prevent="handleSubmit">
        <div>
            <label>{{ t('Name') }}</label>
            <input v-model="form.name_vi" type="text"
                   class="w-full border rounded-lg px-3 py-2" />
            <p v-if="form.errors.name_vi" class="text-red-500 text-sm mt-1">
                {{ form.errors.name_vi }}
            </p>
        </div>

        <button type="submit" :disabled="form.processing"
                class="btn-gold" :class="{ 'opacity-50': form.processing }">
            {{ form.processing ? t('Saving...') : t('Save') }}
        </button>
    </form>
</template>
```

**Quy tắc:**
- Dùng `useForm()` cho form submissions — auto handles errors, processing state
- `form.post()`, `form.put()`, `form.patch()`, `form.delete()` tương ứng HTTP methods
- `form.processing` để disable button khi đang submit
- `form.errors.{field}` để hiển thị validation errors
- `form.reset()` sau khi submit thành công
- `preserveScroll: true` để giữ scroll position

### Inertia Navigation Pattern

```js
// Programmatic navigation
router.get(route('rooms.index'), { search: query });
router.get(route('rooms.index'), params, { preserveState: true, preserveScroll: true });

// In template — Link component
<Link :href="route('rooms.show', room.slug)">{{ roomName }}</Link>
<Link :href="route('admin.rooms.edit', room.id)" class="btn-navy">Edit</Link>

// Redirect with flash (from controller)
return redirect()->route('admin.rooms.index')->with('success', 'Saved!');
return back()->with('success', 'Updated!');
```

### Composable Pattern

```js
// resources/js/composables/useLocale.js
import { usePage, router } from '@inertiajs/vue3';
import { computed } from 'vue';

export function useLocale() {
    const page = usePage();

    const locale = computed(() => page.props.locale);
    const translations = computed(() => page.props.translations || {});

    function t(key, replacements = {}) {
        let translation = translations.value[key] || key;

        Object.keys(replacements).forEach((k) => {
            translation = translation.replace(`:${k}`, replacements[k]);
        });

        return translation;
    }

    function switchLocale(newLocale) {
        const url = new URL(window.location.href);
        url.searchParams.set('lang', newLocale);
        router.get(url.pathname + url.search, {}, { preserveState: true });
    }

    const isVi = computed(() => locale.value === 'vi');

    return { locale, t, switchLocale, isVi };
}
```

```js
// resources/js/composables/usePrice.js
import { useLocale } from './useLocale';

export function usePrice() {
    const { isVi } = useLocale();

    function formatPrice(amount) {
        if (!amount && amount !== 0) return '';
        const num = Number(amount);
        if (isVi.value) {
            return new Intl.NumberFormat('vi-VN').format(num) + 'đ';
        }
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'VND',
            maximumFractionDigits: 0,
        }).format(num);
    }

    function formatPriceShort(amount) {
        const num = Number(amount);
        if (num >= 1000000) return (num / 1000000).toFixed(1).replace('.0', '') + 'tr';
        if (num >= 1000) return (num / 1000).toFixed(0) + 'k';
        return formatPrice(num);
    }

    return { formatPrice, formatPriceShort };
}
```

**Quy tắc Composables:**
- Đặt trong `resources/js/composables/`
- Naming: `use{Name}.js` — file name = function name
- **Named export**: `export function useLocale()` — **KHÔNG dùng default export**
- Return **object** chứa reactive values và methods: `return { locale, t, isVi }`
- Composables có thể gọi lẫn nhau: `usePrice` dùng `useLocale`
- Dùng `computed()` cho reactive derived state
- Dùng `usePage()` để truy cập Inertia shared data

---

## 🌍 Localization (i18n)

### Translation Files

```json
// lang/en.json (English — key file, key = English text)
{
    "Home": "Home",
    "Rooms": "Rooms",
    "Check Availability": "Check Availability",
    "Book Now": "Book Now",
    "night": "night",
    "View Details": "View Details",
    "Our Rooms": "Our Rooms",
    "Saving...": "Saving..."
}

// lang/vi.json (Vietnamese — translations)
{
    "Home": "Trang Chủ",
    "Rooms": "Phòng Nghỉ",
    "Check Availability": "Kiểm Tra Phòng Trống",
    "Book Now": "Đặt Phòng Ngay",
    "night": "đêm",
    "View Details": "Xem Chi Tiết",
    "Our Rooms": "Phòng Của Chúng Tôi",
    "Saving...": "Đang lưu..."
}
```

### Sử Dụng Trong Vue

```vue
<script setup>
import { useLocale } from '@/composables/useLocale';
const { t, isVi } = useLocale();
</script>

<template>
    <!-- Static text: dùng t() -->
    <h1>{{ t('Our Rooms') }}</h1>
    <button>{{ t('Book Now') }}</button>

    <!-- Dynamic text với replacements -->
    {{ t(':count rooms available', { count: rooms.length }) }}

    <!-- Bilingual database fields: dùng isVi -->
    <h2>{{ isVi ? room.name_vi : room.name_en }}</h2>
    <p>{{ isVi ? room.description_vi : room.description_en }}</p>

    <!-- Helper function cho repeated pattern -->
    <span>{{ getRoomName(room) }}</span>
</template>

<script setup>
// Helper cho bilingual fields
function getRoomName(room) {
    return isVi.value ? room.name_vi : room.name_en;
}
</script>
```

**Quy tắc:**
- **Translation key = chuỗi tiếng Anh gốc** (ví dụ: `t('Book Now')`)
- **JSON translation files**: `lang/en.json`, `lang/vi.json`
- **Static UI text**: Luôn dùng `t()` — **KHÔNG hardcode**
- **Bilingual database fields**: Dùng `isVi.value ? field_vi : field_en`
- **Replacements**: `t(':count items', { count: 5 })` — prefix `:` cho placeholders
- Translation được share qua Inertia middleware (`HandleInertiaRequests`)

---

## 🎨 Tailwind CSS

### Custom Color Palette

```html
<!-- Primary: Navy (dark blue — headers, text, buttons) -->
<div class="bg-navy-900 text-navy-50">
<div class="text-navy-800">
<button class="bg-navy-700 hover:bg-navy-800">

<!-- Accent: Gold (CTA buttons, highlights, prices) -->
<div class="text-gold-600">
<button class="bg-gold-500 hover:bg-gold-600">
<div class="border-gold-300">

<!-- Nature: Sea (links, secondary actions) -->
<div class="text-sea-600">
<div class="bg-sea-50">

<!-- Background: Cream (page backgrounds, cards) -->
<div class="bg-cream-50">
<div class="bg-cream-100">

<!-- Status: Green (success, available) -->
<div class="text-green-600 bg-green-50">
```

### Custom Utilities

```html
<!-- Shadow -->
<div class="shadow-luxury">              <!-- Default luxury shadow -->
<div class="shadow-luxury-hover">        <!-- Hover state shadow -->
<div class="hover:shadow-luxury-hover">  <!-- Transition on hover -->

<!-- Buttons -->
<button class="btn-gold">Book Now</button>      <!-- Primary CTA -->
<button class="btn-navy">Learn More</button>    <!-- Secondary action -->

<!-- Responsive grid (mobile-first) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

<!-- Container -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
```

### UI Component Patterns

```html
<!-- Card pattern -->
<div class="bg-white rounded-xl shadow-luxury overflow-hidden hover:shadow-luxury-hover transition-shadow">
    <img class="w-full h-48 object-cover" />
    <div class="p-4 lg:p-6">
        <!-- content -->
    </div>
</div>

<!-- Badge pattern -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
    Active
</span>

<!-- Form input pattern -->
<input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2
       focus:ring-2 focus:ring-gold-500 focus:border-gold-500" />

<!-- Section spacing -->
<section class="py-12 lg:py-16">
<section class="py-8 bg-cream-50">
```

**Quy tắc:**
- **Mobile-first**: Viết base styles trước, thêm responsive prefixes (`md:`, `lg:`, `xl:`)
- **Không viết custom CSS** khi Tailwind utility đã đủ
- **Custom colors**: Dùng semantic names (`navy`, `gold`, `sea`, `cream`) — không dùng `blue-900`
- **Custom buttons**: `btn-gold` (primary CTA), `btn-navy` (secondary)
- **Custom shadows**: `shadow-luxury`, `shadow-luxury-hover`
- **Consistent spacing**: `gap-6`, `p-4 lg:p-6`, `py-8`, `py-12 lg:py-16`
- **Max width**: `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`

---

## ⚠️ Error Handling

### Controller Error Handling

```php
// Validation errors — tự động bởi Laravel
$request->validate([...]);
// → Inertia auto-redirects back with errors → form.errors.{field}

// Flash messages cho user feedback
return redirect()->route('admin.rooms.index')->with('success', 'Tạo phòng thành công!');
return back()->with('error', 'Có lỗi xảy ra!');

// Not found — Laravel auto 404
$room = Room::findOrFail($id);

// JSON responses (API-style endpoints)
return response()->json(['status' => 'unavailable'], 200);
return response()->json(['error' => 'Room not found'], 404);
```

### Service Error Handling

```php
try {
    $response = Http::post($url, $data);

    if ($response->successful()) {
        return true;
    }

    Log::error('API error: ' . $response->body());
    return false;
} catch (\Exception $e) {
    Log::error('Service failed: ' . $e->getMessage());
    return false;
}
```

### Frontend Error Handling

```vue
<template>
    <!-- Flash messages -->
    <div v-if="$page.props.flash.success"
         class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
        {{ $page.props.flash.success }}
    </div>

    <div v-if="$page.props.flash.error"
         class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
        {{ $page.props.flash.error }}
    </div>

    <!-- Form validation errors -->
    <p v-if="form.errors.name_vi" class="text-red-500 text-sm mt-1">
        {{ form.errors.name_vi }}
    </p>
</template>
```

**Quy tắc:**
- **Validation**: Dùng Laravel validation → auto redirect với errors
- **Flash messages**: `->with('success', ...)` / `->with('error', ...)`
- **Service layer**: Try-catch + `Log::error()` — **KHÔNG throw lên controller**
- **findOrFail**: Dùng khi record phải tồn tại (auto 404)
- **Frontend**: Hiển thị flash messages và `form.errors` từ Inertia

---

## 🧪 Testing

### Test Structure

```
tests/
├── Feature/
│   └── ExampleTest.php
├── Unit/
│   └── ExampleTest.php
└── TestCase.php
```

### Test Pattern

```php
<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_rooms_index(): void
    {
        $room = Room::factory()->create(['status' => true]);

        $response = $this->get(route('rooms.index'));

        $response->assertStatus(200)
                 ->assertInertia(fn ($page) => $page
                     ->component('Rooms/Index')
                     ->has('rooms')
                 );
    }

    public function test_admin_can_create_room(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'name_vi' => 'Phòng Test',
            'name_en' => 'Test Room',
            'price' => 500000,
        ]);

        $response->assertRedirect(route('admin.rooms.index'));
        $this->assertDatabaseHas('rooms', ['name_vi' => 'Phòng Test']);
    }
}
```

**Quy tắc:**
- Sử dụng PHPUnit + Laravel test helpers
- Test methods: `test_{scenario}_description()` (snake_case)
- `RefreshDatabase` trait cho database tests
- `actingAs($user)` cho authenticated tests
- Assert methods: `assertStatus()`, `assertInertia()`, `assertRedirect()`, `assertDatabaseHas()`
- Test command: `php artisan test`

### Edge Case Testing

```php
// Kiểm tra boundary values
public function test_booking_rejects_past_dates(): void
{
    $response = $this->post(route('booking.store'), [
        'check_in' => now()->subDay()->toDateString(), // Ngày quá khứ
        'check_out' => now()->toDateString(),
    ]);
    $response->assertSessionHasErrors('check_in');
}

public function test_booking_rejects_checkout_before_checkin(): void
{
    $response = $this->post(route('booking.store'), [
        'check_in' => '2026-04-10',
        'check_out' => '2026-04-09', // Trước check_in
    ]);
    $response->assertSessionHasErrors('check_out');
}

// Kiểm tra concurrent booking (double booking)
public function test_room_cannot_be_double_booked(): void
{
    // Create existing booking
    Booking::factory()->create([
        'room_id' => $this->room->id,
        'check_in' => '2026-04-10',
        'check_out' => '2026-04-12',
        'booking_status' => 'confirmed',
    ]);

    // Try overlapping booking
    $response = $this->postJson(route('booking.check'), [
        'room_id' => $this->room->id,
        'check_in' => '2026-04-11',
        'check_out' => '2026-04-13',
    ]);
    $response->assertJson(['status' => 'unavailable']);
}
```

**Quy tắc Edge Cases cần test:**
- **Dates**: quá khứ, check_out <= check_in, cùng ngày, khoảng cách quá dài
- **Numbers**: 0, âm, quá lớn, decimal cho integer field
- **Strings**: empty, quá dài, chứa HTML/script tags, Unicode
- **Auth**: guest truy cập admin, user truy cập booking người khác
- **Concurrent**: double booking, race conditions
- **Empty data**: room không có ảnh, cruise không có cabin

---

## 🔒 Security

### OWASP Top 10 Checklist

#### 1. SQL Injection Prevention

```php
// ✅ ĐÚNG — Eloquent tự escape
Room::where('name_vi', 'like', "%{$search}%")->get();
Room::findOrFail($id);

// ❌ SAI — raw query không escape
DB::select("SELECT * FROM rooms WHERE name = '$input'");
```

**Quy tắc:**
- **LUÔN** dùng Eloquent ORM hoặc Query Builder — tự động parameterized
- **KHÔNG BAO GIỜ** nối string trực tiếp vào raw SQL
- Nếu bắt buộc dùng `DB::raw()`, **phải** dùng bindings: `DB::select('... WHERE id = ?', [$id])`

#### 2. XSS Prevention

```vue
<!-- ✅ ĐÚNG — Vue auto-escapes -->
<p>{{ room.name_vi }}</p>
<p>{{ t('message') }}</p>

<!-- ❌ SAI — v-html cho phép inject script -->
<p v-html="userInput"></p>
```

**Quy tắc:**
- **KHÔNG dùng `v-html`** với dữ liệu từ user input
- Vue `{{ }}` tự động escape HTML — an toàn mặc định
- Nếu cần render HTML (từ admin CMS), phải sanitize bằng DOMPurify trước

#### 3. CSRF Protection

```php
// Laravel Inertia tự động gửi CSRF token qua cookie
// Không cần thêm @csrf trong form — Inertia xử lý

// Với JSON API riêng, đảm bảo middleware 'web' có VerifyCsrfToken
```

**Quy tắc:**
- Inertia.js tự xử lý CSRF — không cần config thêm
- Tất cả POST/PUT/PATCH/DELETE routes phải qua middleware `web`
- API routes (nếu có) dùng token-based auth thay vì session

#### 4. Mass Assignment Protection

```php
// Model dùng $guarded = [] — phụ thuộc hoàn toàn vào validation
// ⚠️ Form Request / $request->validate() PHẢI cover tất cả fields

// ✅ ĐÚNG — chỉ lưu validated data
$room = Room::create($request->validated());

// ❌ SAI — lưu toàn bộ request (có thể chứa is_admin, etc.)
$room = Room::create($request->all());
```

**Quy tắc:**
- **LUÔN** dùng `$request->validated()` — không dùng `$request->all()`
- Form Request phải khai báo **tất cả fields được phép**
- Các field nhạy cảm (`is_admin`, `role`, `password`) không được có trong DTO/Form Request trừ khi cố ý

#### 5. Authentication & Authorization (IDOR Prevention)

```php
// ✅ ĐÚNG — Kiểm tra quyền sở hữu
public function show(Booking $booking)
{
    // Admin xem tất cả, user chỉ xem booking của mình
    if (!auth()->user()->is_admin && $booking->user_id !== auth()->id()) {
        abort(403);
    }
    // ...
}

// ✅ ĐÚNG — Scope query theo user
$bookings = Booking::where('user_id', auth()->id())->get();
```

**Quy tắc:**
- Admin routes **phải** có middleware `['auth', 'admin']`
- User resources **phải** kiểm tra ownership: `$model->user_id === auth()->id()`
- Không tin tưởng user ID từ request — luôn dùng `auth()->id()`
- Route model binding tự tìm theo ID — phải thêm ownership check

#### 6. Rate Limiting

```php
// bootstrap/app.php hoặc RouteServiceProvider
RateLimiter::for('login', function (Request $request) {
    return Limit::perMinute(5)->by($request->ip());
});

RateLimiter::for('booking', function (Request $request) {
    return Limit::perMinute(10)->by(optional($request->user())->id ?: $request->ip());
});

RateLimiter::for('contact', function (Request $request) {
    return Limit::perMinute(3)->by($request->ip());
});

// Áp dụng trong routes
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/booking/store', [BookingController::class, 'store'])->middleware('throttle:booking');
```

**Quy tắc cần Rate Limit:**
- Login: **5 requests/phút** per IP
- Booking: **10 requests/phút** per user
- Contact form: **3 requests/phút** per IP
- API endpoints: **60 requests/phút** per user

#### 7. Input Sanitization

```php
// Trong Form Request hoặc Controller
$validated = $request->validate([
    'guest_name' => 'required|string|max:100',      // max length luôn có
    'guest_phone' => 'required|string|max:20',       // giới hạn ký tự
    'guest_email' => 'nullable|email|max:100',       // email format
    'note' => 'nullable|string|max:500',             // giới hạn text
]);

// Strip HTML tags cho text fields nếu cần
$name = strip_tags($request->guest_name);
```

**Quy tắc:**
- **LUÔN** có `max:` cho string fields
- Email fields dùng `email` rule
- URL fields dùng `url` rule
- Integer fields dùng `integer|min:0|max:X`
- File uploads: kiểm tra `mimes:`, `max:` (KB)

#### 8. Sensitive Data

```php
// .env — KHÔNG commit
TELEGRAM_BOT_TOKEN=xxx
ZALO_OA_ACCESS_TOKEN=xxx
DB_PASSWORD=xxx

// config/services.php — Đọc từ .env
'telegram' => [
    'bot_token' => env('TELEGRAM_BOT_TOKEN'),
    'chat_id' => env('TELEGRAM_CHAT_ID'),
],
```

**Quy tắc:**
- `.env` trong `.gitignore` — **KHÔNG BAO GIỜ commit**
- `.env.example` chỉ chứa key names, không có values
- Passwords phải hash bằng `Hash::make()` — **KHÔNG lưu plain text**
- API tokens trong `config/services.php` reference `env()`
- Logging: **KHÔNG** log passwords, tokens, hoặc PII

#### 9. HTTP Security Headers

```php
// Trong middleware hoặc web server config
// Content-Security-Policy, X-Frame-Options, X-Content-Type-Options
// Laravel tự set nhiều headers, nhưng nên verify:

// config/session.php
'secure' => env('SESSION_SECURE_COOKIE', true),  // HTTPS only
'http_only' => true,                               // Không cho JS access
'same_site' => 'lax',                              // CSRF protection
```

---

## 📝 Code Review Checklist

Mỗi PR / code change **phải** được review theo checklist sau:

### Functional Review

| # | Check | Mô tả |
|---|-------|-------|
| 1 | ✅ Logic đúng | Code thực hiện đúng yêu cầu business |
| 2 | ✅ Edge cases | Xử lý null, empty, boundary values |
| 3 | ✅ Error handling | Try-catch cho external calls, validation cho user input |
| 4 | ✅ N+1 queries | Dùng `with()` / `load()` cho relationships |
| 5 | ✅ Pagination | List endpoints phải paginate, không `->get()` all |

### Security Review

| # | Check | Mô tả |
|---|-------|-------|
| 1 | 🔒 Validation | Tất cả input được validate (Form Request hoặc inline) |
| 2 | 🔒 Authorization | Admin routes có middleware, ownership check cho user data |
| 3 | 🔒 Mass assignment | Dùng `$request->validated()`, không `$request->all()` |
| 4 | 🔒 No v-html | Không dùng `v-html` với user data |
| 5 | 🔒 Rate limiting | Login, booking, contact có throttle |
| 6 | 🔒 No secrets | Không hardcode credentials, tokens, passwords |

### Convention Review

| # | Check | Mô tả |
|---|-------|-------|
| 1 | 📏 Naming | Đúng convention (PascalCase, camelCase, snake_case) |
| 2 | 📏 File location | File đúng folder theo architecture |
| 3 | 📏 i18n | UI text dùng `t()` hoặc `isVi`, không hardcode |
| 4 | 📏 Tailwind | Dùng utility classes, custom color palette |
| 5 | 📏 Composition API | `<script setup>` only, đúng import order |

### Performance Review

| # | Check | Mô tả |
|---|-------|-------|
| 1 | ⚡ Eager loading | Không có N+1, dùng `with()` |
| 2 | ⚡ Pagination | `paginate()` cho list, không `get()` all |
| 3 | ⚡ Indexes | Columns trong `where()` có DB index |
| 4 | ⚡ Lazy props | Inertia dùng `fn()` cho heavy data |
| 5 | ⚡ Image lazy load | `loading="lazy"` cho images dưới fold |

---

## 🖼️ Image Handling

### Image Path Resolution

Dự án hỗ trợ cả **external URLs** và **local storage paths**.

#### Composable `useImage`

```js
// resources/js/composables/useImage.js
import { useImage } from '@/composables/useImage';

const { resolveImage, getRoomThumb, placeholder } = useImage();

// Tự detect URL vs local path
resolveImage('https://images.unsplash.com/...', 'rooms'); // → returns URL as-is
resolveImage('photo.jpg', 'rooms');                         // → /storage/rooms/photo.jpg
resolveImage(null);                                          // → placeholder image
```

#### Sử dụng trong Vue

```vue
<!-- Room images (từ images relationship) -->
<img :src="getRoomThumb(room)" />
<img :src="resolveImage(img.image, 'rooms')" />

<!-- Cruise/Service images (field trực tiếp) -->
<img :src="cruise.image || placeholder" />
<img :src="service.image || placeholder" />
```

**Quy tắc:**
- **Room images**: Luôn dùng `getRoomThumb()` hoặc `resolveImage(img.image, 'rooms')` — **KHÔNG** hardcode `/storage/rooms/`
- **Cruise/Service images**: Dùng trực tiếp `model.image` vì lưu full URL
- **Fallback**: Luôn có `|| placeholder` cho trường hợp image null
- **Lazy loading**: Thêm `loading="lazy"` cho images ngoài viewport
- **Alt text**: Luôn có `:alt` attribute với tên entity

### Storage Setup

```bash
# Tạo symlink (chỉ cần chạy 1 lần)
php artisan storage:link

# Structure
storage/app/public/
├── rooms/          # Room images
├── cruises/        # Cruise images
└── services/       # Service images
```

### Unsplash Guidelines (cho seed data)

Khi dùng Unsplash images cho seed/demo data:
- Format URL: `https://images.unsplash.com/photo-{ID}?w=800&q=80`
- Params: `w=800` (width), `q=80` (quality) — tối ưu cho web
- Mỗi entity dùng **ảnh khác nhau** — không trùng lặp
- Chọn ảnh **đúng chủ đề**: cruise → boat/bay, service → matching activity

---

## 📋 Git Convention

### Branch Naming

```
feature/booking-calendar
feature/cruise-detail-page
fix/price-calculation-weekend
fix/room-availability-check
hotfix/payment-gateway-timeout
refactor/notification-service
```

- Format: `{type}/{short-description-kebab-case}`
- Types: `feature`, `fix`, `hotfix`, `refactor`, `chore`

### Commit Message

```
feat: add room booking calendar with availability check
feat: implement cruise detail page with itinerary tabs
fix: correct price calculation for weekend surcharge
fix: resolve room availability conflict check
refactor: extract notification logic to TelegramService
style: format admin dashboard layout with consistent spacing
chore: update Laravel to v12.1 and dependencies
docs: add API documentation for booking endpoints
test: add unit tests for booking price calculation
```

**Quy tắc:**
- Format: `{type}: {description}`
- Types: `feat`, `fix`, `refactor`, `style`, `chore`, `docs`, `test`, `perf`
- Viết bằng **tiếng Anh**, lowercase, **không dấu chấm cuối**
- Description ngắn gọn, mô tả **what** không phải **how**

---

## 🎨 Best Practices

### PHP / Laravel

1. **Eager Loading**: Luôn dùng `with()` / `load()` — tuyệt đối tránh N+1 queries
2. **Mass Assignment**: Dùng `$guarded = []` + validate input — không dùng `$fillable`
3. **Query Filtering**: Dùng `when()` cho conditional queries — không dùng if/else
4. **Pagination**: Luôn paginate cho list endpoints — `paginate(15)->withQueryString()`
5. **Route Model Binding**: Dùng type-hint trong controller methods
6. **Config**: Credentials trong `.env`, truy cập qua `config()` helper
7. **Events**: Decouple side effects (notifications) bằng Events + Listeners
8. **Soft Deletes**: Dùng cho entities quan trọng (Room, Booking, Cruise)

### Vue.js / Frontend

1. **Composition API Only**: `<script setup>` — không bao giờ Options API
2. **Composables**: Tách reusable logic ra `composables/` — `useXxx` pattern
3. **Inertia Forms**: Dùng `useForm()` cho form handling — auto errors, processing
4. **Localization**: `t()` cho static text, `isVi` cho bilingual DB fields
5. **Responsive**: Mobile-first approach — base → `md:` → `lg:` → `xl:`
6. **Images**: Fallback cho missing images — placeholder pattern
7. **Layout Wrapper**: Mọi page phải wrap trong `GuestLayout` hoặc `AdminLayout`
8. **Route Helper**: Dùng `route()` (Ziggy) — không hardcode URLs

### General

1. **Ngôn ngữ code**: Tiếng Anh (variables, functions, comments)
2. **Ngôn ngữ UI**: Song ngữ Việt + Anh (qua i18n system)
3. **Indent**: 4 spaces (PHP, JS, Vue) — 2 spaces (YAML)
4. **Line endings**: LF — không dùng CRLF
5. **Charset**: UTF-8
6. **Final newline**: Luôn có newline cuối file
7. **Trailing whitespace**: Trim (trừ Markdown)

---

## 🚫 Những Điều KHÔNG Làm

| # | Rule                                                                     |
|---|--------------------------------------------------------------------------|
| 1 | ❌ **KHÔNG** dùng Options API trong Vue — chỉ `<script setup>`          |
| 2 | ❌ **KHÔNG** dùng `$fillable` trong Model — dùng `$guarded = []`        |
| 3 | ❌ **KHÔNG** hardcode text giao diện — luôn dùng `t()` hoặc `isVi`     |
| 4 | ❌ **KHÔNG** tạo file TypeScript (`.ts`, `.tsx`)                        |
| 5 | ❌ **KHÔNG** thêm package mới mà chưa được cho phép                    |
| 6 | ❌ **KHÔNG** viết CSS custom khi Tailwind utility đã đủ                 |
| 7 | ❌ **KHÔNG** dùng `var` — chỉ `const` và `let`                         |
| 8 | ❌ **KHÔNG** dùng anonymous default export trong Vue component          |
| 9 | ❌ **KHÔNG** bỏ qua eager loading — tránh N+1 query                    |
| 10| ❌ **KHÔNG** catch exception chung chung trong controller                |
| 11| ❌ **KHÔNG** hardcode credentials — dùng `.env` + `config()`           |
| 12| ❌ **KHÔNG** dùng `DB::` raw queries trừ khi thực sự cần               |
| 13| ❌ **KHÔNG** commit file `.env`, `node_modules/`, `vendor/`             |
| 14| ❌ **KHÔNG** dùng `DateTime::now()` — dùng `now()` hoặc `Carbon`      |
| 15| ❌ **KHÔNG** tạo business logic trong Blade views                      |
| 16| ❌ **KHÔNG** skip validation cho form submissions                       |
| 17| ❌ **KHÔNG** dùng `window.location` cho navigation — dùng Inertia `router` |

---

## 📚 Tech Stack Reference

| Category        | Technology                                      | Version  |
|-----------------|--------------------------------------------------|----------|
| Framework       | Laravel                                          | 12.x     |
| PHP             | PHP                                              | 8.2+     |
| Frontend        | Vue.js (Composition API)                         | 3.5.x    |
| SPA Bridge      | Inertia.js                                       | 2.x      |
| CSS Framework   | Tailwind CSS                                     | 4.x      |
| Build Tool      | Vite                                             | 7.x      |
| Database        | MySQL                                            |          |
| ORM             | Eloquent (Laravel)                               |          |
| Auth            | Laravel built-in + Session                       |          |
| Permissions     | Spatie Laravel Permission                        | 6.x      |
| Media           | Spatie Laravel MediaLibrary                      | 11.x     |
| Slugs           | Spatie Laravel Sluggable                         | 3.x      |
| Route JS Helper | Ziggy                                            | 2.x      |
| UI Components   | Headless UI (Vue)                                | 1.7.x    |
| Vue Utilities   | VueUse                                           | 14.x     |
| Charts          | Chart.js                                         | 4.x      |
| Slider          | Swiper                                           | 12.x     |
| Date Picker     | Flatpickr                                        | 4.6.x    |
| Code Format     | Laravel Pint (PSR-12)                            | 1.x      |
| Testing         | PHPUnit                                          | 11.x     |
