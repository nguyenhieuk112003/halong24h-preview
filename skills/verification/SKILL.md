# Skill: Verification — Kiem tra code truoc khi bao xong

## Muc dich
Dam bao moi thay doi code deu dat chuan truoc khi bao hoan thanh. Chay checklist nay SAU KHI code xong, TRUOC KHI bao user.

---

## Quy trinh Verification

### Phase 1: Syntax & Runtime Check
```bash
# Kiem tra PHP syntax
php -l app/Http/Controllers/Admin/NewController.php
php -l app/Models/NewModel.php

# Kiem tra route co conflict khong
php artisan route:list --path=admin/new-module

# Kiem tra migration chay duoc
php artisan migrate --pretend

# Kiem tra Vue build khong loi
npm run build
```

### Phase 2: Correctness Checklist
- [ ] **Logic match yeu cau:** Output chinh xac nhu user yeu cau
- [ ] **Khong null pointer:** Tat ca relationship truy cap co null check hoac eager load
- [ ] **Khong N+1 query:** Controller dung `with()` cho tat ca relationship can thiet
- [ ] **Validation day du:** FormRequest cover tat ca input fields
- [ ] **Authorization:** Route co middleware auth/admin dung
- [ ] **Edge cases:**
  - Empty data (khong co record nao) → hien thi message phu hop
  - Input rong hoac sai format → validation bat duoc
  - Record da bi xoa (soft delete) → khong hien thi cho guest
  - Unauthorized access → redirect ve login

### Phase 3: Completeness Checklist
- [ ] **Files day du:**
  - Migration (neu co DB change)
  - Model (neu co entity moi)
  - FormRequest (neu co form input)
  - Controller (Admin va/hoac Guest)
  - Routes (admin.php va/hoac web.php)
  - Vue Page(s)
- [ ] **Song ngu:**
  - Dung Spatie Translatable voi JSON column (khong dung cot _vi/_en rieng)
  - Model co `public array $translatable = [...]`
  - Vue form gui data dang `{ vi: '...', en: '...' }`
  - Vue template dung `t()` cho static text
- [ ] **Error handling:**
  - try-catch cho DB operations phuc tap
  - Flash message cho success/error
  - 404 handling cho record khong ton tai
- [ ] **UI:**
  - Responsive (mobile + desktop)
  - Dung color theme (navy, gold)
  - Loading states cho async operations

### Phase 4: Context-fit Checklist
- [ ] **Dung pattern du an:**
  - Controller theo kieu Resource (index, create, store, edit, update, destroy)
  - Inertia::render() voi dung path
  - Pagination 5 items/page (admin)
  - Debounced search (admin index pages)
- [ ] **Khong break existing:**
  - Route names khong trung
  - Model relationships khong conflict
  - Middleware stack dung
  - Import paths dung
- [ ] **Performance:**
  - Eager loading cho relationships
  - Khong query trong loop
  - Pagination cho list data
  - Khong load toan bo records khi chi can 1

### Phase 5: Consequence Check
- [ ] **Risk assessment:**
  - Migration co phuc tap khong? (alter table vs create table)
  - Co anh huong den booking flow khong?
  - Co can seed data khong?
  - Deploy co can clear cache khong?
- [ ] **Rollback plan:**
  - Migration co `down()` method dung khong?
  - Co the revert code ma khong mat data khong?

---

## Template bao cao verification

Khi bao user xong, dinh kem ket qua ngan gon:

```
## Verification Result
- Correctness: PASS / co van de [chi tiet]
- Completeness: PASS / thieu [chi tiet]
- Context-fit: PASS / sai [chi tiet]
- Consequence: Low risk / Medium risk [chi tiet]

### Files da tao/sua:
- [list files]

### Can lam them:
- [list neu co]
```

---

## Cac loi thuong gap (quick check)

| Loi | Cach phat hien | Fix |
|-----|---------------|-----|
| N+1 query | Controller khong co with() | Them eager loading |
| Missing validation | Controller dung $request->all() | Tao FormRequest |
| Hardcoded text | Vue template co string tieng Viet raw | Dung t() composable |
| Broken route | Route name sai hoac thieu | Check php artisan route:list |
| Missing migration | Model co field nhung DB chua co | Tao migration |
| No soft delete check | Guest query khong filter soft deleted | Dung default scope |
| Missing translatable | Chi co 1 ngon ngu | Dung Spatie Translatable JSON column |
