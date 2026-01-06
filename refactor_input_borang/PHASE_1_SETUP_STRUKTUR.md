# PHASE 1: SETUP & STRUKTUR

**Status:** Ready for Implementation  
**Durasi:** 2-3 hari  
**Tanggal Mulai:** -  
**Tanggal Selesai:** -

---

## 📋 OVERVIEW

Phase 1 fokus pada setup foundation untuk form component. Kita akan membuat:

1. Endpoint API untuk struktur butir
2. Service untuk build struktur hierarki
3. Vue component skeleton
4. Routing ke form

---

## 🎯 TUJUAN

- ✅ Endpoint API `/api/borang/{kodebanpt}/structure` working
- ✅ Vue component BorangOldForm.vue dengan layout dasar
- ✅ Route ke form working
- ✅ API return struktur butir dengan format yang benar
- ✅ Component bisa di-render tanpa error

---

## 📝 TASKS

### Task 1.1: Analisis Struktur Butir di Database

**Deskripsi:** Analisis struktur data di tabel `bp_butirbanpt` untuk memahami hierarki butir

**Acceptance Criteria:**

- ✅ Pahami struktur level 1-4
- ✅ Pahami parent-child relationship
- ✅ Pahami sorting (nourut, nobutir)
- ✅ Pahami filter per role

**Catatan:**

```sql
-- Query untuk lihat struktur butir
SELECT
  nobutir,
  parentnobutir,
  level,
  butirbanpt,
  nourut
FROM mutu.bp_butirbanpt
WHERE kodebanpt = '3A'
ORDER BY nourut, nobutir
```

**Output:**

- Dokumentasi struktur butir
- Query untuk fetch struktur

---

### Task 1.2: Buat Service BorangStructureService

**Deskripsi:** Buat service untuk build struktur hierarki dari data flat

**File:** `app/Services/BorangStructureService.php`

**Fungsi:**

```php
class BorangStructureService {
    // Build struktur hierarki dari data flat
    public function buildHierarchy($flatData): array

    // Get butir by level
    public function getByLevel($data, $level): array

    // Get children of parent
    public function getChildren($data, $parentNobutir): array

    // Filter butir by role (optional)
    public function filterByRole($data, $role): array
}
```

**Acceptance Criteria:**

- ✅ Service bisa build hierarki dengan benar
- ✅ Service bisa get butir by level
- ✅ Service bisa get children of parent
- ✅ Service tested dengan unit test

**Catatan:**

- Gunakan recursive function untuk build hierarki
- Handle edge case (no parent, orphan butir)
- Optimize untuk performance

---

### Task 1.3: Buat Endpoint API `/api/borang/{kodebanpt}/structure`

**Deskripsi:** Buat endpoint API untuk get struktur butir

**File:** `app/Http/Controllers/Api/BorangController.php`

**Endpoint:**

```
GET /api/borang/{kodebanpt}/structure
```

**Response:**

```json
{
  "success": true,
  "data": {
    "kodebanpt": "3A",
    "structure": [
      {
        "nobutir": "1",
        "level": 1,
        "butirbanpt": "Visi, Misi, Tujuan, dan Sasaran",
        "children": [
          {
            "nobutir": "1.a",
            "level": 2,
            "butirbanpt": "Visi",
            "children": [
              {
                "nobutir": "1.a.1",
                "level": 3,
                "butirbanpt": "Visi Program Studi",
                "children": []
              }
            ]
          }
        ]
      }
    ]
  }
}
```

**Acceptance Criteria:**

- ✅ Endpoint return struktur dengan format yang benar
- ✅ Endpoint handle error dengan baik
- ✅ Endpoint tested dengan API test

**Catatan:**

- Gunakan BorangStructureService
- Add caching untuk performance
- Add error handling

---

### Task 1.4: Buat Vue Component BorangOldForm.vue

**Deskripsi:** Buat main form component dengan layout dasar

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Structure:**

```vue
<template>
  <MainLayout>
    <!-- Header -->
    <div class="mb-6">
      <h1>Pengisian Borang Akreditasi</h1>
      <p>Loading...</p>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <!-- Sidebar: Accordion -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow p-4">
          <p>Accordion akan di-render di sini</p>
        </div>
      </div>

      <!-- Main: Form Detail -->
      <div class="lg:col-span-3">
        <div class="bg-white rounded-lg shadow p-6">
          <p>Form detail akan di-render di sini</p>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRoute } from "vue-router";
import MainLayout from "@/layouts/MainLayout.vue";
import { useApi } from "@/composables/useApi";

const route = useRoute();
const { get } = useApi();

const loading = ref(false);
const structure = ref(null);
const selectedButir = ref(null);

const { periodebanpt, kodebanpt, kodeunit } = route.params;

onMounted(async () => {
  await fetchStructure();
});

const fetchStructure = async () => {
  try {
    loading.value = true;
    const response = await get(`/api/borang/${kodebanpt}/structure`);
    structure.value = response.data.structure;
  } catch (error) {
    console.error("Error fetching structure:", error);
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
/* Styles akan ditambahkan di phase berikutnya */
</style>
```

**Acceptance Criteria:**

- ✅ Component bisa di-render tanpa error
- ✅ Component fetch struktur dari API
- ✅ Component display loading state
- ✅ Component handle error

**Catatan:**

- Gunakan skeleton loading untuk UX
- Add error boundary
- Add responsive design

---

### Task 1.5: Setup Routing ke Form

**Deskripsi:** Setup route ke form component

**File:** `resources/js/router/index.js` atau `routes/web.php`

**Route:**

```javascript
{
  path: '/akreditasi-old/borang/:periodebanpt/:kodebanpt/:kodeunit',
  name: 'BorangOldForm',
  component: BorangOldForm,
  meta: {
    requiresAuth: true,
    title: 'Pengisian Borang Akreditasi'
  }
}
```

**Update BorangOldList.vue:**

```javascript
const goToForm = (unit) => {
  router.push({
    name: "BorangOldForm",
    params: {
      periodebanpt: filters.value.periodebanpt,
      kodeunit: unit.kodeunit,
      kodebanpt: filters.value.kodebanpt,
    },
  });
};
```

**Acceptance Criteria:**

- ✅ Route bisa diakses dari list
- ✅ Route pass parameter dengan benar
- ✅ Component receive parameter dengan benar

---

### Task 1.6: Testing Phase 1

**Deskripsi:** Test semua komponen Phase 1

**Test Cases:**

#### API Test

```
1. GET /api/borang/3A/structure
   - Status: 200
   - Response: struktur dengan format benar
   - Performance: < 500ms

2. GET /api/borang/invalid/structure
   - Status: 404
   - Response: error message
```

#### Component Test

```
1. BorangOldForm render
   - Component mounted
   - No console error
   - Loading state visible

2. Fetch struktur
   - API called
   - Data received
   - Structure displayed

3. Error handling
   - Error caught
   - Error message displayed
   - User can retry
```

#### Route Test

```
1. Navigate from list to form
   - Route changed
   - Parameter passed
   - Component rendered

2. Direct URL access
   - Route accessible
   - Component rendered
   - Data loaded
```

**Acceptance Criteria:**

- ✅ Semua test passed
- ✅ No console error
- ✅ Performance acceptable

---

## 📊 DELIVERABLE

### 1. Backend

- ✅ `app/Services/BorangStructureService.php`
- ✅ Endpoint API `/api/borang/{kodebanpt}/structure`
- ✅ Unit test untuk service
- ✅ API test untuk endpoint

### 2. Frontend

- ✅ `resources/js/views/akreditasi_old/BorangOldForm.vue`
- ✅ Route ke form
- ✅ Update BorangOldList.vue untuk navigate ke form

### 3. Documentation

- ✅ API documentation
- ✅ Component documentation
- ✅ Setup guide

---

## 🔍 ACCEPTANCE CRITERIA

- ✅ Endpoint API `/api/borang/{kodebanpt}/structure` working
- ✅ API return struktur butir dengan format yang benar
- ✅ Vue component BorangOldForm.vue dengan layout dasar
- ✅ Route ke form working
- ✅ Component bisa di-render tanpa error
- ✅ Semua test passed
- ✅ No console error
- ✅ Performance acceptable (< 500ms)

---

## 📋 CHECKLIST

### Backend

- [ ] Analisis struktur butir di database
- [ ] Buat BorangStructureService
- [ ] Buat endpoint API `/api/borang/{kodebanpt}/structure`
- [ ] Add caching untuk performance
- [ ] Add error handling
- [ ] Write unit test
- [ ] Write API test
- [ ] Update API documentation

### Frontend

- [ ] Buat BorangOldForm.vue
- [ ] Setup routing
- [ ] Update BorangOldList.vue
- [ ] Test component rendering
- [ ] Test API integration
- [ ] Test error handling
- [ ] Test responsive design

### Testing

- [ ] API test
- [ ] Component test
- [ ] Route test
- [ ] Integration test
- [ ] Performance test

### Documentation

- [ ] API documentation
- [ ] Component documentation
- [ ] Setup guide
- [ ] Troubleshooting guide

---

## 🚀 NEXT PHASE

Setelah Phase 1 selesai, lanjut ke **Phase 2: Accordion & Navigation**

---

## 📞 NOTES

- Gunakan existing API endpoints jika memungkinkan
- Reuse existing components (MainLayout, useApi)
- Follow existing code style & conventions
- Add error handling & validation
- Add loading state & skeleton
- Test di berbagai browser
- Test responsive design

---

**Last Updated:** December 2025  
**Status:** Ready for Implementation
