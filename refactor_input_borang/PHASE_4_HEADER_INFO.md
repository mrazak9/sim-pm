# PHASE 4: HEADER & INFO BORANG

**Status:** Ready for Implementation  
**Durasi:** 2-3 hari  
**Prerequisite:** Phase 1-3 completed

---

## 📋 OVERVIEW

Phase 4 fokus pada implementasi header info borang dan fitur copy/delete. Kita akan membuat:

1. Component BorangHeader.vue
2. Fitur copy borang dari periode sebelumnya
3. Fitur delete semua data borang
4. Konfirmasi dialog
5. Loading state

---

## 🎯 TUJUAN

- ✅ Header menampilkan info borang
- ✅ Tombol copy/delete working
- ✅ Konfirmasi dialog working
- ✅ Loading state visible
- ✅ Success/error message shown

---

## 📝 TASKS

### Task 4.1: Buat Component BorangHeader.vue

**File:** `resources/js/components/borang/BorangHeader.vue`

**Props:**

```javascript
{
  periode: Object,        // {periodebanpt, namaperiodebanpt, tglawal, tglakhir}
  edisi: Object,          // {kodebanpt, namabanpt}
  unit: Object,           // {kodeunit, namaunit, program}
  loading: Boolean
}
```

**Events:**

```javascript
emit("copy"); // Emit saat tombol copy diklik
emit("delete-all"); // Emit saat tombol delete all diklik
```

**Display:**

```
Periode Akreditasi: [namaperiodebanpt]
Edisi Akreditasi: [namabanpt]
Periode Pengisian: [tglawal] s/d [tglakhir]
Unit Kerja: [namaunit] ([program])
```

**Buttons:**

- Copy Borang
- Delete All
- Back

**Acceptance Criteria:**

- ✅ Component render dengan benar
- ✅ Info displayed correctly
- ✅ Buttons working
- ✅ Loading state visible

---

### Task 4.2: Fetch Info Borang

**Deskripsi:** Fetch info periode, edisi, dan unit

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const periode = ref(null);
const edisi = ref(null);
const unit = ref(null);

const fetchBorangInfo = async () => {
  try {
    // Fetch periode
    const periodeResponse = await get(`/api/periode-banpt/${periodebanpt}`);
    periode.value = periodeResponse.data;

    // Fetch edisi
    const edisiResponse = await get(`/api/borang-mapping/edition/${kodebanpt}`);
    edisi.value = edisiResponse.data;

    // Fetch unit
    const unitResponse = await get(`/api/ms-unit/${kodeunit}`);
    unit.value = unitResponse.data;
  } catch (error) {
    console.error("Error fetching borang info:", error);
  }
};

onMounted(async () => {
  await fetchBorangInfo();
  await fetchStructure();
  await fetchStatus();
});
```

**Acceptance Criteria:**

- ✅ Info fetched dengan benar
- ✅ Info displayed correctly

---

### Task 4.3: Implement Copy Borang

**Deskripsi:** Implement fitur copy borang dari periode sebelumnya

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const previousPeriodes = ref([]);
const showCopyDialog = ref(false);
const selectedPeriode = ref(null);

const fetchPreviousPeriodes = async () => {
  try {
    const response = await get(`/api/periode-banpt/${periodebanpt}/previous`);
    previousPeriodes.value = response.data;
  } catch (error) {
    console.error("Error fetching previous periodes:", error);
  }
};

const copyBorang = async () => {
  if (!selectedPeriode.value) {
    showNotification("Pilih periode terlebih dahulu", "warning");
    return;
  }

  try {
    loading.value = true;
    await post("/api/borang/copy-from-previous-periode", {
      from_periode: selectedPeriode.value,
      to_periode: periodebanpt,
      kodeunit,
      kodebanpt,
    });

    // Refresh data
    await fetchStatus();
    showCopyDialog.value = false;
    showNotification("Data berhasil dicopy", "success");
  } catch (error) {
    console.error("Error copying borang:", error);
    showNotification("Gagal mengcopy data", "error");
  } finally {
    loading.value = false;
  }
};
```

**Dialog Template:**

```vue
<div v-if="showCopyDialog" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
  <div class="bg-white rounded-lg p-6 max-w-md">
    <h3 class="text-lg font-bold mb-4">Copy Borang dari Periode Sebelumnya</h3>

    <select v-model="selectedPeriode" class="w-full px-3 py-2 border rounded-lg mb-4">
      <option value="">Pilih Periode</option>
      <option v-for="p in previousPeriodes" :key="p.periodebanpt" :value="p.periodebanpt">
        {{ p.namaperiodebanpt }}
      </option>
    </select>

    <div class="flex gap-2">
      <button @click="copyBorang" :disabled="loading" class="btn btn-primary flex-1">
        {{ loading ? 'Copying...' : 'Copy' }}
      </button>
      <button @click="showCopyDialog = false" class="btn btn-secondary flex-1">
        Cancel
      </button>
    </div>
  </div>
</div>
```

**Acceptance Criteria:**

- ✅ Dialog shown
- ✅ Periode list displayed
- ✅ Copy working
- ✅ Data refreshed
- ✅ Success message shown

---

### Task 4.4: Implement Delete All

**Deskripsi:** Implement fitur delete semua data borang

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const showDeleteDialog = ref(false);

const deleteAll = async () => {
  // Confirm
  if (
    !confirm(
      "Apakah Anda yakin ingin menghapus SEMUA data borang? Tindakan ini tidak dapat dibatalkan."
    )
  ) {
    return;
  }

  try {
    loading.value = true;
    await post("/api/borang/delete-all", {
      periodebanpt,
      kodeunit,
      kodebanpt,
    });

    // Clear form
    formData.value = {};

    // Refresh status
    await fetchStatus();

    showDeleteDialog.value = false;
    showNotification("Semua data berhasil dihapus", "success");
  } catch (error) {
    console.error("Error deleting all:", error);
    showNotification("Gagal menghapus data", "error");
  } finally {
    loading.value = false;
  }
};
```

**Confirmation Dialog:**

```vue
<div v-if="showDeleteDialog" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
  <div class="bg-white rounded-lg p-6 max-w-md">
    <h3 class="text-lg font-bold mb-4 text-red-600">Hapus Semua Data</h3>

    <p class="mb-4 text-gray-700">
      Apakah Anda yakin ingin menghapus SEMUA data borang untuk unit ini?
      Tindakan ini tidak dapat dibatalkan.
    </p>

    <div class="flex gap-2">
      <button @click="deleteAll" :disabled="loading" class="btn btn-danger flex-1">
        {{ loading ? 'Deleting...' : 'Hapus' }}
      </button>
      <button @click="showDeleteDialog = false" class="btn btn-secondary flex-1">
        Cancel
      </button>
    </div>
  </div>
</div>
```

**Acceptance Criteria:**

- ✅ Dialog shown
- ✅ Confirmation required
- ✅ Delete working
- ✅ Data cleared
- ✅ Status refreshed
- ✅ Success message shown

---

### Task 4.5: Implement Konfirmasi Dialog

**Deskripsi:** Implement reusable konfirmasi dialog component

**File:** `resources/js/components/ConfirmDialog.vue`

**Props:**

```javascript
{
  title: String,
  message: String,
  confirmText: String,
  cancelText: String,
  isDanger: Boolean,
  loading: Boolean
}
```

**Events:**

```javascript
emit("confirm");
emit("cancel");
```

**Usage:**

```vue
<ConfirmDialog
  v-if="showDeleteDialog"
  title="Hapus Semua Data"
  message="Apakah Anda yakin ingin menghapus SEMUA data borang?"
  confirm-text="Hapus"
  cancel-text="Cancel"
  :is-danger="true"
  :loading="loading"
  @confirm="deleteAll"
  @cancel="showDeleteDialog = false"
/>
```

**Acceptance Criteria:**

- ✅ Component render dengan benar
- ✅ Events working
- ✅ Reusable

---

### Task 4.6: Implement Loading State

**Deskripsi:** Implement loading state untuk header

**File:** `resources/js/components/borang/BorangHeader.vue`

**Features:**

- Disable buttons saat loading
- Show loading spinner
- Show loading text

**Template:**

```vue
<button @click="$emit('copy')" :disabled="loading" class="btn btn-primary">
  <span v-if="loading" class="inline-block animate-spin mr-2">⟳</span>
  {{ loading ? 'Loading...' : 'Copy Borang' }}
</button>
```

**Acceptance Criteria:**

- ✅ Buttons disabled saat loading
- ✅ Loading spinner visible
- ✅ Loading text shown

---

### Task 4.7: Integrate Header Component

**Deskripsi:** Integrate BorangHeader ke BorangOldForm

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Template:**

```vue
<template>
  <MainLayout>
    <!-- Header -->
    <BorangHeader
      :periode="periode"
      :edisi="edisi"
      :unit="unit"
      :loading="loading"
      @copy="showCopyDialog = true"
      @delete-all="showDeleteDialog = true"
    />

    <!-- Copy Dialog -->
    <CopyBorangDialog
      v-if="showCopyDialog"
      :previous-periodes="previousPeriodes"
      :loading="loading"
      @copy="copyBorang"
      @cancel="showCopyDialog = false"
    />

    <!-- Delete Dialog -->
    <ConfirmDialog
      v-if="showDeleteDialog"
      title="Hapus Semua Data"
      message="Apakah Anda yakin ingin menghapus SEMUA data borang?"
      confirm-text="Hapus"
      cancel-text="Cancel"
      :is-danger="true"
      :loading="loading"
      @confirm="deleteAll"
      @cancel="showDeleteDialog = false"
    />

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <!-- Accordion & Form -->
    </div>
  </MainLayout>
</template>
```

**Acceptance Criteria:**

- ✅ Header integrated
- ✅ Dialogs working
- ✅ Events working

---

### Task 4.8: Testing Phase 4

**Test Cases:**

#### Header Test

```
1. Render header
   - Info displayed
   - Buttons visible

2. Copy borang
   - Dialog shown
   - Periode list displayed
   - Copy working
   - Data refreshed

3. Delete all
   - Dialog shown
   - Confirmation required
   - Delete working
   - Data cleared
```

#### Dialog Test

```
1. Copy dialog
   - Dialog shown
   - Periode selected
   - Copy button working

2. Delete dialog
   - Dialog shown
   - Confirmation required
   - Delete button working
   - Cancel button working
```

**Acceptance Criteria:**

- ✅ Semua test passed
- ✅ No console error

---

## 📊 DELIVERABLE

### Components

- ✅ `BorangHeader.vue`
- ✅ `ConfirmDialog.vue`
- ✅ `CopyBorangDialog.vue`

### Logic

- ✅ Fetch borang info
- ✅ Copy borang logic
- ✅ Delete all logic
- ✅ Dialog logic

### Testing

- ✅ Header test
- ✅ Dialog test
- ✅ Copy/delete test

---

## 🔍 ACCEPTANCE CRITERIA

- ✅ Header menampilkan info borang
- ✅ Tombol copy/delete working
- ✅ Konfirmasi dialog working
- ✅ Loading state visible
- ✅ Success/error message shown
- ✅ Semua test passed

---

## 📋 CHECKLIST

- [ ] Buat BorangHeader.vue
- [ ] Fetch borang info
- [ ] Implement copy borang
- [ ] Implement delete all
- [ ] Buat ConfirmDialog.vue
- [ ] Buat CopyBorangDialog.vue
- [ ] Implement loading state
- [ ] Integrate header component
- [ ] Test header
- [ ] Test dialogs
- [ ] Test copy/delete
- [ ] Update documentation

---

## 🚀 NEXT PHASE

Setelah Phase 4 selesai, lanjut ke **Phase 5: Integration & Testing**

---

**Last Updated:** December 2025  
**Status:** Ready for Implementation
