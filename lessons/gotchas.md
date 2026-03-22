# Lessons Learned & Gotchas

> File nay ghi lai cac loi, edge case, va bai hoc rut ra trong qua trinh phat trien.
> Khi gap loi moi hoac edge case moi, THEM VAO DAY de cac dev sau khong lap lai.

---

## Database & Migration

### 1. Song ngu bat buoc co 2 cot
- **Van de:** Tao cot `name` thay vi `name_vi` + `name_en`
- **Hau qua:** Phai tao migration moi de rename/them cot
- **Quy tac:** MOI truong text deu phai co hau to `_vi` va `_en`

### 2. SQLite khong ho tro ALTER TABLE day du
- **Van de:** SQLite khong cho phep DROP COLUMN, RENAME COLUMN trong mot so truong hop
- **Hau qua:** Phai recreate table
- **Quy tac:** Khi can alter table phuc tap, tao table moi + migrate data + drop table cu

### 3. JSON columns can cast trong Model
- **Van de:** JSON data tra ve dang string thay vi array
- **Hau qua:** Frontend khong parse duoc
- **Quy tac:** Luon them vao `$casts`: `'gallery' => 'array'`

---

## Controller & Routing

### 4. Slug routing can override getRouteKeyName
- **Van de:** Route model binding tim theo id thay vi slug
- **Hau qua:** 404 khi truy cap /rooms/deluxe-room
- **Quy tac:** Model phai co `getRouteKeyName()` return `'slug'`

### 5. Eager loading tranh N+1
- **Van de:** Trang index load cham khi co nhieu records
- **Hau qua:** Hang tram queries thay vi 1-2 queries
- **Quy tac:** LUON dung `with()` trong controller, dac biet cho index pages

### 6. Pagination withQueryString()
- **Van de:** Filter/search bi mat khi chuyen trang
- **Hau qua:** User mat search state khi click page 2
- **Quy tac:** Luon dung `->paginate(5)->withQueryString()`

---

## Frontend & Vue

### 7. Composition API only — khong mix Options API
- **Van de:** Mix `<script setup>` voi `export default { methods: {} }`
- **Hau qua:** Code khong nhat quan, kho maintain
- **Quy tac:** LUON dung `<script setup>` + Composition API

### 8. Inertia router thay vi vue-router
- **Van de:** Dung `<router-link>` thay vi `<Link>` cua Inertia
- **Hau qua:** Full page reload thay vi SPA navigation
- **Quy tac:** Import `{ Link }` tu `@inertiajs/vue3`

### 9. Debounce search trong admin
- **Van de:** Moi keystroke gui 1 request
- **Hau qua:** Qua nhieu requests, server cham
- **Quy tac:** Dung `watch()` voi delay hoac debounce library

---

## Security

### 10. Khong dung $request->all() truc tiep
- **Van de:** Mass assignment voi data khong mong muon
- **Hau qua:** User co the inject fields nhu is_admin
- **Quy tac:** Dung FormRequest `$request->validated()`

### 11. Rate limiting cho cac endpoint nhay cam
- **Van de:** Brute force login, spam booking
- **Hau qua:** Server overload, du lieu rac
- **Quy tac:** Dung throttle middleware (da config: login 5/min, booking 10/min, contact 3/min)

---

## Deployment

### 12. IIS + Laravel config
- **Van de:** web.config can cau hinh URL rewrite dung
- **Hau qua:** Routes khong hoat dong
- **Quy tac:** Dam bao web.config co rewrite rules cho Laravel

### 13. Clear cache sau deploy
- **Van de:** Config/route cache cu van duoc dung
- **Hau qua:** Code moi khong co effect
- **Quy tac:** Chay `php artisan optimize:clear` sau moi lan deploy

### 14. FormRequest bat buoc cho moi endpoint co input
- **Van de:** Inline validation (`$request->validate()`) trong controller
- **Hau qua:** Validation logic nam trong controller, kho reuse va test
- **Quy tac:** LUON tao FormRequest class rieng. Da refactor: AuthController, BookingController, RoomImageController, CarouselController, SettingController

### 15. SoftDeletes cho model quan trong
- **Van de:** Booking model thieu SoftDeletes, xoa la mat vinh vien
- **Hau qua:** Khong the khoi phuc booking da xoa, mat du lieu quan trong
- **Quy tac:** Room va Booking PHAI co SoftDeletes. Chay migration them deleted_at neu thieu

### 16. Composables folder phai PascalCase
- **Van de:** Folder `composables/` (lowercase) khong dung convention
- **Hau qua:** Khong nhat quan voi Components/, Layouts/, Pages/
- **Quy tac:** Folder trong resources/js/ phai PascalCase: `Composables/`

### 17. Da ngon ngu dung Spatie Translatable — KHONG dung cot _vi/_en nua
- **Van de:** Truoc day moi truong text co 2 cot rieng (name_vi, name_en). Them ngon ngu moi phai them cot + sua code khap noi
- **Hau qua:** Khong mo rong duoc, code bi lap lai
- **Quy tac:** Dung `spatie/laravel-translatable` voi JSON column. Model khai bao `public array $translatable = ['name', 'desc']`. Form gui data dang `name: { vi: '...', en: '...' }`. Validation dung `'name.vi' => 'required'`. Vue truy cap `item.name?.vi`. Them ngon ngu moi chi can them key trong JSON, khong can migration

### 18. Spatie Translatable + Spatie Sluggable
- **Van de:** `generateSlugsFrom('name_vi')` khong con hop le khi cot name_vi da xoa
- **Hau qua:** Slug khong duoc tao tu dong
- **Quy tac:** Dung `generateSlugsFrom(fn($model) => $model->getTranslation('name', 'vi'))` de luon tao slug tu ban dich tieng Viet

---

## Template them gotcha moi

```markdown
### [So thu tu]. [Tieu de ngan gon]
- **Van de:** [Mo ta van de gap phai]
- **Hau qua:** [Chuyen gi xay ra neu khong xu ly]
- **Quy tac:** [Cach lam dung de tranh]
```
