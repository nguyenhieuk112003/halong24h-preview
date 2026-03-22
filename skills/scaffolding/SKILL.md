# Skill: Scaffolding — Tao cau truc module moi

## Muc dich
Tao day du cac file can thiet cho 1 module/feature moi trong du an HaLong24h, dam bao dung convention va pattern da co.

---

## Thu tu tao file (BAT BUOC theo trinh tu)

### Buoc 1: Migration
- File: `database/migrations/{timestamp}_create_{table_name}_table.php`
- Song ngu: them cot `_vi` va `_en` cho moi truong text
- Foreign keys: `constrained()->cascadeOnDelete()` hoac `->nullOnDelete()`
- Nho them: `$table->softDeletes()` neu model quan trong
- Boolean dung prefix `is_` hoac `has_`
- JSON columns cho data linh hoat (gallery, highlights)

```php
// Mau migration
Schema::create('example_items', function (Blueprint $table) {
    $table->id();
    $table->string('name_vi');
    $table->string('name_en');
    $table->string('slug')->unique();
    $table->text('description_vi')->nullable();
    $table->text('description_en')->nullable();
    $table->foreignId('category_id')->constrained()->cascadeOnDelete();
    $table->boolean('is_active')->default(true);
    $table->integer('sort_order')->default(0);
    $table->softDeletes();
    $table->timestamps();
});
```

### Buoc 2: Model
- File: `app/Models/{ModelName}.php`
- Pattern bat buoc:
  - `protected $guarded = []`
  - `use SoftDeletes` (neu can)
  - `use HasSlug` + `getSlugOptions()` (neu co slug)
  - Override `getRouteKeyName()` return `'slug'`
  - Tao localized accessor: `getLocalizedNameAttribute()`
  - Define tat ca relationships
  - Cast JSON columns: `protected $casts = ['gallery' => 'array']`

```php
// Mau model
class ExampleItem extends Model
{
    use HasSlug, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'gallery' => 'array',
    ];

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

    public function getLocalizedNameAttribute(): string
    {
        return app()->getLocale() === 'vi' ? $this->name_vi : $this->name_en;
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
```

### Buoc 3: FormRequest
- File: `app/Http/Requests/{StoreModelName}Request.php` va `{UpdateModelName}Request.php`
- KHONG validate trong controller — luon dung FormRequest
- authorize() return true (hoac check permission)

```php
class StoreExampleItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name_vi' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_vi' => 'nullable|string',
            'description_en' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
        ];
    }
}
```

### Buoc 4: Controller
- **Admin:** `app/Http/Controllers/Admin/{ModelName}Controller.php`
- **Guest:** `app/Http/Controllers/Guest/{ModelName}Controller.php`
- Pattern:
  - RESTful resource methods (index, create, store, show, edit, update, destroy)
  - Eager loading voi `with()`
  - Pagination 5 items/page trong admin
  - Private helper `lookupData()` cho form data dung chung
  - Inertia::render() tra ve Vue page

```php
// Mau Admin Controller
class ExampleItemController extends Controller
{
    public function index(Request $request)
    {
        $items = ExampleItem::with('category')
            ->when($request->search, fn($q, $s) => $q->where('name_vi', 'like', "%{$s}%"))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/ExampleItems/Index', [
            'items' => $items,
            'filters' => $request->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/ExampleItems/Form', $this->lookupData());
    }

    public function store(StoreExampleItemRequest $request)
    {
        ExampleItem::create($request->validated());
        return redirect()->route('admin.example-items.index')
            ->with('success', 'Tao thanh cong!');
    }

    public function edit(ExampleItem $exampleItem)
    {
        return Inertia::render('Admin/ExampleItems/Form', array_merge(
            ['item' => $exampleItem->load('category')],
            $this->lookupData()
        ));
    }

    public function update(UpdateExampleItemRequest $request, ExampleItem $exampleItem)
    {
        $exampleItem->update($request->validated());
        return redirect()->route('admin.example-items.index')
            ->with('success', 'Cap nhat thanh cong!');
    }

    public function destroy(ExampleItem $exampleItem)
    {
        $exampleItem->delete();
        return redirect()->route('admin.example-items.index')
            ->with('success', 'Xoa thanh cong!');
    }

    private function lookupData(): array
    {
        return [
            'categories' => Category::all(),
        ];
    }
}
```

### Buoc 5: Routes
- **Admin routes:** Them vao `routes/admin.php`
- **Guest routes:** Them vao `routes/web.php`
- Dung resource route khi co the
- Route name theo pattern: `admin.{module}.{action}` hoac `guest.{module}.{action}`

```php
// routes/admin.php
Route::resource('example-items', ExampleItemController::class);

// routes/web.php (guest)
Route::get('/example-items', [GuestExampleItemController::class, 'index'])->name('example-items.index');
Route::get('/example-items/{exampleItem}', [GuestExampleItemController::class, 'show'])->name('example-items.show');
```

### Buoc 6: Vue Pages
- **Admin:** `resources/js/Pages/Admin/{Module}/Index.vue` va `Form.vue`
- **Guest:** `resources/js/Pages/Guest/{Module}/Index.vue` va `Show.vue`
- Pattern:
  - Composition API + `<script setup>`
  - defineProps voi type validation
  - Dung `usePrice()`, `useLocale()` composables
  - Tailwind styling voi theme colors (navy, gold)
  - Responsive mobile-first

```vue
<!-- Mau Admin Index Page -->
<script setup>
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

defineOptions({ layout: AdminLayout })

const props = defineProps({
    items: Object,
    filters: Object,
})

const search = ref(props.filters?.search || '')

watch(search, (value) => {
    router.get(route('admin.example-items.index'), { search: value }, {
        preserveState: true,
        replace: true,
    })
})
</script>

<template>
    <div>
        <h1 class="text-2xl font-bold text-navy mb-6">Quan ly Example Items</h1>
        <!-- Search, table, pagination -->
    </div>
</template>
```

---

## Checklist sau khi scaffolding

- [ ] Migration tao dung, chay duoc (`php artisan migrate`)
- [ ] Model co day du relationships, casts, accessors
- [ ] FormRequest validate day du cac truong
- [ ] Controller dung eager loading, pagination, Inertia::render
- [ ] Routes dang ky dung, khong conflict
- [ ] Vue pages render duoc, form submit duoc
- [ ] Admin sidebar da them menu item moi (trong AdminLayout.vue)
- [ ] Song ngu: co ca _vi va _en

---

## Luu y quan trong
- LUON doc code existing tuong tu truoc khi tao moi (VD: xem RoomController truoc khi tao module moi)
- KHONG copy-paste ma khong hieu — hieu pattern roi moi ap dung
- Neu module co image upload, tham khao RoomImageController
- Neu module co toggle status, tham khao pattern `toggleStatus` trong CruiseController
