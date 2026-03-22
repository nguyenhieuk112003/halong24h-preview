# Skill: Review — Phan bien logic & chat luong code

## Muc dich
Review code theo phuong phap 4C de dam bao chat luong truoc khi merge/deploy. Dung khi tu review hoac review code cua nguoi khac.

---

## Phuong phap 4C

### C1: Correctness — Code co dung khong?

**Logic Check:**
- [ ] Function lam dung nhung gi ten no noi?
- [ ] Dieu kien if/else/switch cover het cac case?
- [ ] Loop co dung ki (khong infinite, khong off-by-one)?
- [ ] Return value dung type va dung gia tri?

**Data Flow Check:**
- [ ] Input da validate truoc khi xu ly?
- [ ] Database query tra ve ket qua dung?
- [ ] Relationship direction dung (belongsTo vs hasMany)?
- [ ] Null/undefined da handle?

**Security Check:**
- [ ] SQL injection: dung Eloquent/Query Builder, khong raw query voi user input
- [ ] XSS: Vue auto-escape, nhung check v-html neu co
- [ ] CSRF: Inertia tu handle, nhung check API routes
- [ ] Authorization: middleware dung, policy dung
- [ ] Mass assignment: FormRequest validated() thay vi $request->all()

**Cau hoi tu hoi:**
> "Neu toi la hacker, toi co the exploit cho nao?"
> "Neu data rong/null/sai format, chuyen gi xay ra?"
> "Neu 2 user thao tac cung luc, co race condition khong?"

---

### C2: Completeness — Code co day du khong?

**Feature Completeness:**
- [ ] Tat ca acceptance criteria cua task da implement?
- [ ] Happy path VA error path deu xu ly?
- [ ] Edge cases da cover? (empty list, single item, max items)
- [ ] Loading/error/empty states trong UI?

**File Completeness (cho feature moi):**
| Layer | File | Bat buoc? |
|-------|------|-----------|
| DB | Migration | Co neu co DB change |
| Backend | Model | Co neu co entity moi |
| Backend | FormRequest | Co neu co form input |
| Backend | Controller | Luon co |
| Backend | Event/Listener | Neu co side effect (email, notification) |
| Routing | Route definition | Luon co |
| Frontend | Vue Page | Luon co |
| Frontend | Component | Neu logic dung lai |
| i18n | Translation keys | Neu co text moi |

**Song ngu Completeness:**
- [ ] Dung Spatie Translatable voi JSON column?
- [ ] Model co `public array $translatable = [...]`?
- [ ] Vue dung t() cho static text?
- [ ] Form gui data dang `{ vi: '...', en: '...' }` cho ca 2 ngon ngu?

---

### C3: Context-fit — Code co phu hop voi du an khong?

**Architecture Fit:**
- [ ] Theo dung pattern cua du an (khong tu sang tao pattern moi)?
- [ ] Controller nam dung namespace (Admin/, Guest/, Auth/)?
- [ ] Vue page nam dung folder (Admin/, Guest/)?
- [ ] Route nam dung file (admin.php vs web.php)?

**Convention Fit:**
- [ ] Naming dung convention (PascalCase model, snake_case table, camelCase JS)?
- [ ] Code style nhat quan voi code xung quanh?
- [ ] Import paths dung (@/ prefix cho resources/js)?
- [ ] Tailwind classes dung theme (navy, gold)?

**Pattern Fit — Doi chieu voi code existing:**

```
Truoc khi viet Controller moi → Doc 1 Controller existing tuong tu
Truoc khi viet Model moi      → Doc 1 Model existing tuong tu
Truoc khi viet Vue page moi   → Doc 1 Vue page existing tuong tu
```

**Cau hoi tu hoi:**
> "Neu mot dev moi doc code nay, ho co hieu pattern khong?"
> "Code nay co giong phong cach cua phan con lai trong du an khong?"

---

### C4: Consequence — Hau qua khi deploy la gi?

**Impact Assessment:**

| Muc do | Mo ta | Vi du |
|--------|-------|-------|
| LOW | Khong anh huong data/user existing | Them page moi, them field optional |
| MEDIUM | Co the anh huong UX nhung khong mat data | Doi layout, doi validation rules |
| HIGH | Anh huong data hoac business logic | Sua migration, doi booking flow, doi price logic |
| CRITICAL | Co the mat data hoac downtime | Drop table, doi auth, doi payment |

**Checklist theo muc do:**

**LOW risk:**
- [ ] Code review xong la merge duoc

**MEDIUM risk:**
- [ ] Test thu tren local
- [ ] Check responsive
- [ ] Bao user truoc khi deploy

**HIGH risk:**
- [ ] Test ky tren local
- [ ] Co migration rollback plan
- [ ] Backup data truoc khi deploy
- [ ] Bao user + doi xac nhan

**CRITICAL risk:**
- [ ] KHONG tu y lam — hoi user truoc
- [ ] Tao branch rieng
- [ ] Full backup
- [ ] Deploy plan chi tiet

---

## Template Review Report

```markdown
## Code Review: [ten task/PR]

### Summary
[1-2 cau tom tat thay doi]

### 4C Assessment

| Tieu chi | Ket qua | Ghi chu |
|----------|---------|---------|
| Correctness | PASS/FAIL | [chi tiet] |
| Completeness | PASS/FAIL | [chi tiet] |
| Context-fit | PASS/FAIL | [chi tiet] |
| Consequence | LOW/MED/HIGH | [chi tiet] |

### Issues Found
1. [Severity] [Mo ta] — [File:line]
2. ...

### Suggestions (khong bat buoc)
1. [Mo ta]
2. ...

### Verdict: APPROVE / REQUEST CHANGES / BLOCK
```

---

## Review nhanh (khi khong co nhieu thoi gian)

Neu chi co 5 phut, check 5 dieu nay:
1. **N+1 query?** → Controller co with() khong?
2. **Validation?** → Co FormRequest khong? Cover het input?
3. **Authorization?** → Route co middleware dung?
4. **Null safety?** → Optional relationship co check null?
5. **Song ngu?** → Dung Spatie Translatable? Model co $translatable?
