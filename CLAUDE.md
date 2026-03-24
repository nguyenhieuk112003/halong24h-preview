# CLAUDE.md — Project Operating System

## 1. PROJECT CONTEXT
- **Muc tieu:** Website dat phong khach san & du thuyen Ha Long (halong24h.com) — ho tro song ngu (VI/EN), quan ly phong, cruise, booking, review, dich vu du lich.
- **Tech stack:**
  - **Backend:** Laravel 12 + PHP 8.2+ | Eloquent ORM | Inertia.js v2
  - **Frontend:** Vue 3.5 (Composition API + `<script setup>`) | Tailwind CSS 4 | Vite 7
  - **Database:** SQLite (production) — co the chuyen MySQL
  - **Packages chinh:** Spatie MediaLibrary, Spatie Permission, Spatie Sluggable, Ziggy (route helper), Flatpickr, Swiper, Chart.js, CKEditor 5 Classic Build (npm, dynamic import)
- **Pham vi:**
  - DUOC LAM: CRUD phong/cruise/booking/service, admin panel, guest pages, API noi bo qua Inertia
  - KHONG DUOC LAM: Thay doi auth flow khong hoi truoc, xoa migration cu, sua .env production, push force len main

---

## 2. CODING RULES

### 2.1 Backend (PHP/Laravel)
- **Convention:** PSR-4, PSR-12
- **Naming:**
  - Model: PascalCase so it (Room, Booking, Cruise)
  - Table: snake_case so nhieu (rooms, bookings, cruises)
  - Controller: PascalCase + hau to `Controller` (RoomController)
  - FormRequest: PascalCase + hau to `Request` (StoreRoomRequest)
  - Migration: Laravel default (2026_03_18_000000_create_xxx_table.php)
- **Model pattern:**
  - Dung `protected $guarded = []` (mass assignment)
  - Song ngu: cot `_vi` va `_en` + accessor `getLocalized{Field}Attribute()`
  - Slug routing: override `getRouteKeyName()` tra ve `'slug'`
  - SoftDeletes cho cac model quan trong (Room, Booking)
  - Cast JSON cho cac cot mang (gallery, amenities, highlights)
- **Controller pattern:**
  - Nhom theo namespace: `Admin\`, `Guest\`, `Auth\`
  - RESTful resource (index, create, store, edit, update, destroy)
  - Dung `with()` eager loading de tranh N+1
  - Private helper methods cho logic dung chung (lookupData(), syncRelationships())
  - Pagination 5 items/page trong admin
- **Validation:** Luon dung FormRequest classes, KHONG validate trong controller
- **Events:** Dung Events & Listeners cho booking lifecycle (BookingCreated, BookingConfirmed, BookingCancelled)

### 2.2 Frontend (Vue 3)
- **Convention:**
  - Component: PascalCase (RoomCard.vue, BookingForm.vue)
  - Composable: camelCase voi prefix `use` (usePrice, useLocale, useImage)
  - Props: camelCase trong defineProps voi type validation
- **Pattern:**
  - Luon dung Composition API + `<script setup>`
  - Form state quan ly bang `ref()` va `reactive()`
  - Inertia router cho navigation (khong dung vue-router)
  - Flash messages tu backend qua Inertia shared data
  - Debounced search voi `watch()`
- **Styling:**
  - Tailwind CSS 4 voi custom theme
  - Color palette: Navy (#1B365D) + Gold (#C9A96E)
  - Custom utilities: `btn-gold`, `btn-navy`, `shadow-luxury`, `text-gold-gradient`
  - Mobile-first responsive design
- **Layout:**
  - `GuestLayout.vue` — cho trang public
  - `AdminLayout.vue` — cho trang admin (sidebar navigation)

### 2.3 Database
- **Song ngu:** Moi truong text co 2 cot: `name_vi`, `name_en`, `description_vi`, `description_en`
- **Foreign keys:** CASCADE cho delete, SET NULL cho optional relations
- **Pivot tables:** Cho many-to-many (room_amenities, room_features, room_paid_services) — co the co extra columns (is_free, custom_price)
- **Boolean fields:** Prefix `is_` hoac `has_` (is_active, is_featured, has_pool)
- **JSON columns:** Cho mang data linh hoat (gallery, highlights, amenities trong Cruise)

### 2.4 General Rules
- KHONG tu y them dependency/package moi neu chua hoi
- KHONG hardcode config/secret — dung .env va config()
- KHONG commit file .env, credentials, hoac storage/
- KHONG tao file moi khi chua check file existing co the sua duoc
- KHONG viet function > 50 dong khong co ly do chinh dang

---

## 3. FOLDER STRUCTURE

```
app/
  Http/
    Controllers/
      Admin/          # AdminDashboard, Room, Booking, Cruise, Service, Carousel, User, Review, Message, Setting Controllers
      Auth/            # AuthController (login, register, logout)
      Guest/           # Home, Room, Cruise, Booking Controllers
    Middleware/        # AdminMiddleware, SetLocale, HandleInertiaRequests, NoCacheForPages
    Requests/          # FormRequest validation classes
  Models/              # 26 Eloquent models
  Events/              # BookingCreated, BookingConfirmed, BookingCancelled
  Listeners/           # SendBookingNotification, etc.
  Services/            # TelegramService, ZaloService

config/                # Laravel config files

database/
  migrations/          # 30+ migration files

lang/
  en.json              # English translations
  vi.json              # Vietnamese translations

resources/
  js/
    Components/        # Shared Vue components (incl. Shared/CKEditor.vue — CDN-based rich text editor)
    Composables/       # usePrice.js, useLocale.js, useImage.js
    Layouts/           # GuestLayout.vue, AdminLayout.vue
    Pages/
      Admin/           # Dashboard, Rooms/, Bookings/, Cruises/, Services/, Carousel, Users, Reviews, Messages, Settings
      Guest/           # Home, Rooms/, Cruises/, Services/, Booking/, Contact, About
      Auth/            # Login, Register
  css/
    app.css            # Tailwind + custom theme

routes/
  web.php              # Guest routes + auth routes
  admin.php            # Admin routes (prefix /admin, middleware auth+admin)

skills/                # Skill templates (xem Section 6)
lessons/               # Lessons learned (xem Section 8)
```

---

## 4. SKILLS AVAILABLE
- `skills/scaffolding/`   → Tao cau truc module moi (controller, model, migration, vue pages, routes)
- `skills/verification/`  → Kiem tra code truoc khi bao xong
- `skills/review/`        → Phan bien logic & chat luong code

---

## 5. EXECUTION FLOW (moi task deu theo)

**SCOPE → SKILL → EXECUTE → VERIFY → EVOLVE**

1. **SCOPE**: Xac dinh ro yeu cau, dau ra mong muon, anh huong den file/module nao
2. **SKILL**: Chon skill phu hop trong /skills (scaffolding, verification, review)
3. **EXECUTE**: Viet code theo convention + pattern da co trong project
4. **VERIFY**: Chay verification checklist (Section 6) truoc khi bao xong
5. **EVOLVE**: Ghi lai loi/edge case moi vao lessons/gotchas.md

---

## 6. VERIFICATION CHECKLIST (bat buoc truoc khi done)

### Correctness
- [ ] Logic dung voi yeu cau?
- [ ] Khong co bug hien nhien (null check, type mismatch)?
- [ ] Edge case da xu ly (empty data, invalid input, unauthorized access)?

### Completeness
- [ ] Du cac file can thiet (Controller, Model, Migration, FormRequest, Vue Page, Route)?
- [ ] Co error handling (try-catch cho DB operations, validation cho form)?
- [ ] Song ngu: da co ca cot _vi va _en?
- [ ] Admin + Guest: da tao ca 2 phia neu can?

### Context-fit
- [ ] Dung tech stack du an (Laravel 12 + Vue 3 + Inertia + Tailwind)?
- [ ] Theo dung convention (naming, folder, pattern)?
- [ ] Khong break existing code (check routes, middleware, relationships)?
- [ ] Dung eager loading de tranh N+1?
- [ ] Dung FormRequest cho validation?

### Consequence
- [ ] Neu deploy that, rui ro lon nhat la gi?
- [ ] Co can chay migration khong? (nhac user)
- [ ] Co anh huong den booking/payment flow khong?

---

## 7. SKILL TEMPLATES

### Khi tao module moi
1. Doc `skills/scaffolding/SKILL.md`
2. Tao theo thu tu: Migration → Model → FormRequest → Controller → Routes → Vue Pages
3. Chay verification checklist

### Khi review code
1. Doc `skills/review/SKILL.md`
2. Kiem tra 4C: Correctness, Completeness, Context-fit, Consequence
3. Kiem tra N+1 queries, missing validation, hardcoded values

### Khi co loi/edge case moi
1. Ghi vao `lessons/gotchas.md`
2. Cap nhat skill lien quan
3. Them test case neu co

---

## 8. ANTI-PATTERNS (khong duoc lam)
- KHONG viet function > 50 lines khong co ly do
- KHONG hardcode config/secret
- KHONG bo qua error handling
- KHONG tao file moi khi chua check existing
- KHONG dung `$request->all()` truc tiep — dung FormRequest validated()
- KHONG query trong vong lap (N+1) — dung eager loading with()
- KHONG tao route ngoai web.php/admin.php ma khong bao
- KHONG mix Composition API va Options API trong cung component
- KHONG dung inline styles — dung Tailwind classes
- KHONG commit node_modules/, vendor/, storage/, .env

---

## 9. LESSONS LEARNED
→ Xem `lessons/gotchas.md`

---

## 10. QUICK REFERENCE

### Chay project
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev              # Dev mode
npm run build            # Production build
php artisan serve        # Start server
```

### Cau truc route
- Guest: `GET /rooms`, `GET /rooms/{slug}`, `GET /cruises`, `POST /booking`
- Admin: `GET /admin/rooms`, `POST /admin/rooms`, `PUT /admin/rooms/{room}`, `DELETE /admin/rooms/{room}`
- Auth: `GET /login`, `POST /login`, `POST /register`, `POST /logout`

### Rate Limiting
- Login: 5 requests/minute
- Booking: 10 requests/minute
- Contact: 3 requests/minute

### Model Relationships (core)
```
Room → belongsTo: PropertyType, RoomType, Building, ViewType
     → hasMany: RoomImages, BedroomLayouts, Calendars, Bookings, Reviews
     → belongsToMany: Facilities, Features, PaidServices (pivot data)

Booking → belongsTo: User, Room
        → hasOne: BookingDetail, Review

Cruise → hasMany: CruiseCabins, CruiseItineraries
```

### Composables (Frontend)
- `usePrice()` → formatPrice(), formatPriceShort() — dinh dang tien VND
- `useLocale()` → t(), switchLocale() — dich va chuyen ngon ngu
- `useImage()` → xu ly hinh anh
