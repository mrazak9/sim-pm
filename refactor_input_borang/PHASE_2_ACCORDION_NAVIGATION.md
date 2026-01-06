# PHASE 2: ACCORDION & NAVIGATION

**Status:** Ready for Implementation  
**Durasi:** 3-4 hari  
**Prerequisite:** Phase 1 completed

---

## 📋 OVERVIEW

Phase 2 fokus pada implementasi accordion menu dan navigasi butir. Kita akan membuat:

1. Component BorangAccordion.vue
2. Component BorangStatusBadge.vue
3. Component BorangNavigation.vue
4. Logic untuk expand/collapse
5. Logic untuk prev/next navigation
6. Keyboard shortcut support

---

## 🎯 TUJUAN

- ✅ Accordion menu bisa expand/collapse
- ✅ Status badge menampilkan status pengisian
- ✅ Navigation buttons working
- ✅ Keyboard shortcut working (arrow keys)
- ✅ Selected butir highlighted

---

## 📝 TASKS

### Task 2.1: Buat Component BorangAccordion.vue

**File:** `resources/js/components/borang/BorangAccordion.vue`

**Props:**

```javascript
{
  structure: Array,      // Struktur butir dari API
  status: Object,        // Status map {nobutir: 'empty'|'partial'|'filled'}
  selectedButir: String  // Butir yang sedang dipilih
}
```

**Events:**

```javascript
emit("select", nobutir); // Emit saat butir diklik
```

**Features:**

- Render struktur hierarki 4 level
- Expand/collapse per level
- Highlight selected butir
- Show status badge
- Smooth animation

**Acceptance Criteria:**

- ✅ Component render dengan benar
- ✅ Expand/collapse working
- ✅ Selected butir highlighted
- ✅ Animation smooth

---

### Task 2.2: Buat Component BorangStatusBadge.vue

**File:** `resources/js/components/borang/BorangStatusBadge.vue`

**Props:**

```javascript
{
  status: String; // 'empty' | 'partial' | 'filled'
}
```

**Display:**

```
empty   → Gray badge "Kosong"
partial → Yellow badge "Sebagian"
filled  → Green badge "Lengkap"
```

**Acceptance Criteria:**

- ✅ Badge render dengan benar
- ✅ Color sesuai status
- ✅ Text sesuai status

---

### Task 2.3: Buat Component BorangNavigation.vue

**File:** `resources/js/components/borang/BorangNavigation.vue`

**Props:**

```javascript
{
  currentButir: String,
  totalButir: Number,
  currentIndex: Number,
  canPrev: Boolean,
  canNext: Boolean
}
```

**Events:**

```javascript
emit("prev"); // Emit saat tombol prev diklik
emit("next"); // Emit saat tombol next diklik
emit("back"); // Emit saat tombol back diklik
```

**Features:**

- Tombol Previous (disabled jika di awal)
- Tombol Next (disabled jika di akhir)
- Tombol Back
- Progress indicator (e.g., "1 / 10")
- Keyboard shortcut (arrow left/right)

**Acceptance Criteria:**

- ✅ Buttons render dengan benar
- ✅ Buttons disabled/enabled sesuai kondisi
- ✅ Progress indicator correct
- ✅ Keyboard shortcut working

---

### Task 2.4: Implement Expand/Collapse Logic

**Deskripsi:** Implement logic untuk expand/collapse accordion

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const expandedItems = ref(new Set());

const toggleExpand = (nobutir) => {
  if (expandedItems.value.has(nobutir)) {
    expandedItems.value.delete(nobutir);
  } else {
    expandedItems.value.add(nobutir);
  }
};

const isExpanded = (nobutir) => {
  return expandedItems.value.has(nobutir);
};

// Auto expand parent saat select child
const selectButir = (nobutir) => {
  selectedButir.value = nobutir;
  expandParents(nobutir);
};

const expandParents = (nobutir) => {
  // Find parent dan expand
  const parent = findParent(structure.value, nobutir);
  if (parent) {
    expandedItems.value.add(parent.nobutir);
    expandParents(parent.nobutir);
  }
};
```

**Acceptance Criteria:**

- ✅ Expand/collapse working
- ✅ Parent auto expand saat select child
- ✅ State persisted (optional)

---

### Task 2.5: Implement Navigation Logic

**Deskripsi:** Implement logic untuk prev/next navigation

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const allButir = ref([]); // Flat list of all butir

const getCurrentIndex = () => {
  return allButir.value.findIndex((b) => b.nobutir === selectedButir.value);
};

const prevButir = () => {
  const currentIndex = getCurrentIndex();
  if (currentIndex > 0) {
    selectButir(allButir.value[currentIndex - 1].nobutir);
  }
};

const nextButir = () => {
  const currentIndex = getCurrentIndex();
  if (currentIndex < allButir.value.length - 1) {
    selectButir(allButir.value[currentIndex + 1].nobutir);
  }
};

// Keyboard shortcut
const handleKeydown = (e) => {
  if (e.key === "ArrowLeft") prevButir();
  if (e.key === "ArrowRight") nextButir();
};

onMounted(() => {
  window.addEventListener("keydown", handleKeydown);
});

onUnmounted(() => {
  window.removeEventListener("keydown", handleKeydown);
});
```

**Acceptance Criteria:**

- ✅ Prev/next working
- ✅ Keyboard shortcut working
- ✅ Boundary check (first/last)

---

### Task 2.6: Fetch Status Pengisian

**Deskripsi:** Fetch status pengisian untuk setiap butir

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const statusMap = ref({});

const fetchStatus = async () => {
  try {
    const response = await get(
      `/api/borang/status/${periodebanpt}/${kodeunit}/${kodebanpt}`
    );
    statusMap.value = response.data;
  } catch (error) {
    console.error("Error fetching status:", error);
  }
};

onMounted(async () => {
  await fetchStructure();
  await fetchStatus();
});
```

**Acceptance Criteria:**

- ✅ Status fetched dengan benar
- ✅ Status map correct
- ✅ Badge display correct status

---

### Task 2.7: Integrate Components

**Deskripsi:** Integrate semua component ke BorangOldForm.vue

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Template:**

```vue
<template>
  <MainLayout>
    <!-- Header -->
    <div class="mb-6">
      <h1>Pengisian Borang Akreditasi</h1>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <!-- Sidebar: Accordion -->
      <div class="lg:col-span-1">
        <BorangAccordion
          :structure="structure"
          :status="statusMap"
          :selected-butir="selectedButir"
          :expanded-items="expandedItems"
          @select="selectButir"
          @toggle-expand="toggleExpand"
        />
      </div>

      <!-- Main: Form Detail -->
      <div class="lg:col-span-3">
        <div v-if="selectedButir" class="space-y-6">
          <!-- Form Detail akan di-render di Phase 3 -->
          <div class="bg-white rounded-lg shadow p-6">
            <p>Form untuk {{ selectedButir }}</p>
          </div>

          <!-- Navigation -->
          <BorangNavigation
            :current-butir="selectedButir"
            :total-butir="allButir.length"
            :current-index="getCurrentIndex()"
            :can-prev="getCurrentIndex() > 0"
            :can-next="getCurrentIndex() < allButir.length - 1"
            @prev="prevButir"
            @next="nextButir"
            @back="goBack"
          />
        </div>
      </div>
    </div>
  </MainLayout>
</template>
```

**Acceptance Criteria:**

- ✅ Components integrated
- ✅ Data flow correct
- ✅ Events working

---

### Task 2.8: Testing Phase 2

**Test Cases:**

#### Accordion Test

```
1. Render accordion
   - Structure displayed
   - All items visible

2. Expand/collapse
   - Click item → expand
   - Click again → collapse
   - Animation smooth

3. Select butir
   - Click butir → selected
   - Parent auto expand
   - Highlight visible

4. Status badge
   - Badge displayed
   - Color correct
   - Text correct
```

#### Navigation Test

```
1. Prev/next buttons
   - Click prev → previous butir
   - Click next → next butir
   - Disabled at boundary

2. Keyboard shortcut
   - Arrow left → prev
   - Arrow right → next
   - Works in form

3. Progress indicator
   - Display correct
   - Update on navigate
```

**Acceptance Criteria:**

- ✅ Semua test passed
- ✅ No console error
- ✅ Performance acceptable

---

## 📊 DELIVERABLE

### Components

- ✅ `BorangAccordion.vue`
- ✅ `BorangStatusBadge.vue`
- ✅ `BorangNavigation.vue`

### Logic

- ✅ Expand/collapse logic
- ✅ Navigation logic
- ✅ Status fetching
- ✅ Keyboard shortcut

### Testing

- ✅ Component test
- ✅ Integration test
- ✅ Keyboard test

---

## 🔍 ACCEPTANCE CRITERIA

- ✅ Accordion menu bisa expand/collapse
- ✅ Status badge menampilkan status pengisian
- ✅ Navigation buttons working
- ✅ Keyboard shortcut working (arrow keys)
- ✅ Selected butir highlighted
- ✅ Semua test passed
- ✅ No console error

---

## 📋 CHECKLIST

- [ ] Buat BorangAccordion.vue
- [ ] Buat BorangStatusBadge.vue
- [ ] Buat BorangNavigation.vue
- [ ] Implement expand/collapse logic
- [ ] Implement navigation logic
- [ ] Fetch status pengisian
- [ ] Integrate components
- [ ] Test accordion
- [ ] Test navigation
- [ ] Test keyboard shortcut
- [ ] Update documentation

---

## 🚀 NEXT PHASE

Setelah Phase 2 selesai, lanjut ke **Phase 3: Form Input**

---

**Last Updated:** December 2025  
**Status:** Ready for Implementation
