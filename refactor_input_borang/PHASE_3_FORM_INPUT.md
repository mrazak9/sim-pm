# PHASE 3: FORM INPUT

**Status:** Ready for Implementation  
**Durasi:** 4-5 hari  
**Prerequisite:** Phase 1-2 completed

---

## 📋 OVERVIEW

Phase 3 fokus pada implementasi form input dinamis. Kita akan membuat:

1. Component BorangFormDetail.vue
2. Form rendering per tipejwbn (TB, RB, IT, NA)
3. Data pulling dari source_query
4. Form validation
5. Save/delete logic
6. Error handling

---

## 🎯 TUJUAN

- ✅ Form input bisa render sesuai tipejwbn
- ✅ Form bisa save data
- ✅ Form bisa delete data
- ✅ Error handling working
- ✅ Data validation working

---

## 📝 TASKS

### Task 3.1: Analisis Tipe Jawaban (tipejwbn)

**Deskripsi:** Analisis 4 tipe jawaban yang ada

**Tipe Jawaban:**

#### 1. TB (Text Box / Text Area)

- Input: Text field atau textarea
- Data: String (c1-c20)
- Contoh: Visi, Misi, Tujuan

#### 2. RB (Radio Button)

- Input: Radio button dengan pilihan
- Data: String (c1)
- Source: Query dari source_query
- Contoh: Jenis Program (D3/S1/S2/S3)

#### 3. IT (Input Table)

- Input: Table dengan input field per row
- Data: Multiple rows (c1-c20 per row)
- Source: Query dari source_query
- Contoh: Daftar Dosen, Daftar Mata Kuliah

#### 4. NA (No Answer)

- Input: Read-only (no input)
- Data: Display only
- Contoh: Informasi yang sudah di-pull

**Acceptance Criteria:**

- ✅ Pahami setiap tipe jawaban
- ✅ Pahami data structure
- ✅ Pahami source query

---

### Task 3.2: Buat Component BorangFormDetail.vue

**File:** `resources/js/components/borang/BorangFormDetail.vue`

**Props:**

```javascript
{
  butir: Object,           // {nobutir, butirbanpt, level, ...}
  mapping: Object,         // {tipejwbn, c1_label, ..., source_query}
  data: Object,            // {c1, c2, ..., c20}
  pulledData: Array        // Data dari source_query (untuk RB, IT)
}
```

**Events:**

```javascript
emit("save", data); // Emit saat save
emit("delete"); // Emit saat delete
```

**Features:**

- Render form sesuai tipejwbn
- Display butir info (nobutir, butirbanpt)
- Display column labels
- Form validation
- Save/delete buttons
- Loading state
- Error message

**Acceptance Criteria:**

- ✅ Component render dengan benar
- ✅ Form render sesuai tipejwbn
- ✅ Data displayed correctly
- ✅ Save/delete working

---

### Task 3.3: Implement Form Rendering per tipejwbn

**Deskripsi:** Implement form rendering untuk setiap tipe jawaban

#### 3.3.1: TB (Text Box / Text Area)

**Template:**

```vue
<div v-if="mapping.tipejwbn === 'TB'" class="space-y-4">
  <div v-for="i in 20" :key="`c${i}`">
    <label v-if="mapping[`c${i}_label`]" class="block text-sm font-medium">
      {{ mapping[`c${i}_label`] }}
    </label>
    <textarea
      v-model="formData[`c${i}`]"
      class="w-full px-3 py-2 border rounded-lg"
      rows="4"
    />
  </div>
</div>
```

#### 3.3.2: RB (Radio Button)

**Template:**

```vue
<div v-if="mapping.tipejwbn === 'RB'" class="space-y-4">
  <label class="block text-sm font-medium">{{ mapping.c1_label }}</label>
  <div class="space-y-2">
    <div v-for="item in pulledData" :key="item.id" class="flex items-center">
      <input
        type="radio"
        :value="item.value"
        v-model="formData.c1"
        class="h-4 w-4"
      />
      <label class="ml-2 text-sm">{{ item.label }}</label>
    </div>
  </div>
</div>
```

#### 3.3.3: IT (Input Table)

**Template:**

```vue
<div v-if="mapping.tipejwbn === 'IT'" class="space-y-4">
  <table class="w-full border">
    <thead>
      <tr>
        <th v-for="i in 20" :key="`c${i}`" v-if="mapping[`c${i}_label`]">
          {{ mapping[`c${i}_label`] }}
        </th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="(row, idx) in tableRows" :key="idx">
        <td v-for="i in 20" :key="`c${i}`" v-if="mapping[`c${i}_label`]">
          <input
            v-model="row[`c${i}`]"
            class="w-full px-2 py-1 border"
          />
        </td>
      </tr>
    </tbody>
  </table>
  <button @click="addRow" class="btn btn-sm">Tambah Baris</button>
</div>
```

#### 3.3.4: NA (No Answer)

**Template:**

```vue
<div v-if="mapping.tipejwbn === 'NA'" class="bg-gray-100 p-4 rounded">
  <p class="text-gray-600">Data ini bersifat read-only</p>
  <div v-for="i in 20" :key="`c${i}`" v-if="mapping[`c${i}_label`]">
    <label class="block text-sm font-medium">{{ mapping[`c${i}_label`] }}</label>
    <p class="text-gray-700">{{ data[`c${i}`] }}</p>
  </div>
</div>
```

**Acceptance Criteria:**

- ✅ Form render dengan benar untuk setiap tipe
- ✅ Data displayed correctly
- ✅ Input working

---

### Task 3.4: Implement Data Pulling

**Deskripsi:** Implement logic untuk tarik data dari source_query

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const pulledData = ref([]);

const fetchFormData = async (nobutir) => {
  try {
    loading.value = true;

    // Get mapping
    const mappingResponse = await get(`/api/borang/${kodebanpt}/${nobutir}`);
    mapping.value = mappingResponse.data.mapping;
    formData.value = mappingResponse.data.data || {};

    // Pull data jika diperlukan
    if (mappingResponse.data.pulled_data) {
      pulledData.value = mappingResponse.data.pulled_data;
    }
  } catch (error) {
    console.error("Error fetching form:", error);
  } finally {
    loading.value = false;
  }
};
```

**Acceptance Criteria:**

- ✅ Data pulled dengan benar
- ✅ Data displayed correctly
- ✅ Error handling working

---

### Task 3.5: Implement Form Validation

**Deskripsi:** Implement form validation

**Validation Rules:**

```javascript
const validateForm = () => {
  const errors = {};

  // Check required fields
  for (let i = 1; i <= 20; i++) {
    const key = `c${i}`;
    if (mapping.value[`${key}_required`] && !formData.value[key]) {
      errors[key] = `${mapping.value[`${key}_label`]} harus diisi`;
    }
  }

  // Check data type
  for (let i = 1; i <= 20; i++) {
    const key = `c${i}`;
    const type = mapping.value[`${key}_type`];
    const value = formData.value[key];

    if (value && type === "number" && isNaN(value)) {
      errors[key] = `${mapping.value[`${key}_label`]} harus berupa angka`;
    }
  }

  return errors;
};
```

**Acceptance Criteria:**

- ✅ Validation working
- ✅ Error message displayed
- ✅ Form not saved if invalid

---

### Task 3.6: Implement Save Logic

**Deskripsi:** Implement logic untuk save form data

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const saveForm = async () => {
  try {
    // Validate
    const errors = validateForm();
    if (Object.keys(errors).length > 0) {
      validationErrors.value = errors;
      return;
    }

    // Save
    loading.value = true;
    const response = await post("/api/borang/store", {
      periodebanpt,
      kodeunit,
      kodebanpt,
      nobutir: selectedButir.value,
      data: formData.value,
    });

    // Update status
    statusMap.value[selectedButir.value] = "filled";

    // Show success message
    showNotification("Data berhasil disimpan", "success");
  } catch (error) {
    console.error("Error saving form:", error);
    showNotification("Gagal menyimpan data", "error");
  } finally {
    loading.value = false;
  }
};
```

**Acceptance Criteria:**

- ✅ Data saved dengan benar
- ✅ Status updated
- ✅ Success message shown
- ✅ Error handling working

---

### Task 3.7: Implement Delete Logic

**Deskripsi:** Implement logic untuk delete form data

**File:** `resources/js/views/akreditasi_old/BorangOldForm.vue`

**Logic:**

```javascript
const deleteForm = async () => {
  // Confirm
  if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
    return;
  }

  try {
    loading.value = true;
    await delete `/api/borang/${periodebanpt}/${kodebanpt}/${kodeunit}/${selectedButir.value}`;

    // Clear form
    formData.value = {};

    // Update status
    statusMap.value[selectedButir.value] = "empty";

    // Show success message
    showNotification("Data berhasil dihapus", "success");
  } catch (error) {
    console.error("Error deleting form:", error);
    showNotification("Gagal menghapus data", "error");
  } finally {
    loading.value = false;
  }
};
```

**Acceptance Criteria:**

- ✅ Data deleted dengan benar
- ✅ Form cleared
- ✅ Status updated
- ✅ Confirmation dialog shown

---

### Task 3.8: Implement Error Handling

**Deskripsi:** Implement error handling untuk form

**Error Types:**

```javascript
const handleError = (error) => {
  if (error.response?.status === 404) {
    showNotification("Data tidak ditemukan", "error");
  } else if (error.response?.status === 422) {
    // Validation error
    validationErrors.value = error.response.data.errors;
  } else if (error.response?.status === 500) {
    showNotification("Terjadi kesalahan server", "error");
  } else {
    showNotification("Terjadi kesalahan", "error");
  }
};
```

**Acceptance Criteria:**

- ✅ Error caught
- ✅ Error message displayed
- ✅ User can retry

---

### Task 3.9: Testing Phase 3

**Test Cases:**

#### Form Rendering Test

```
1. TB (Text Box)
   - Textarea rendered
   - Data displayed
   - Input working

2. RB (Radio Button)
   - Radio buttons rendered
   - Options displayed
   - Selection working

3. IT (Input Table)
   - Table rendered
   - Rows displayed
   - Input working
   - Add row working

4. NA (No Answer)
   - Read-only displayed
   - No input field
```

#### Save/Delete Test

```
1. Save form
   - Data saved
   - Status updated
   - Success message shown

2. Delete form
   - Confirmation shown
   - Data deleted
   - Form cleared
   - Status updated

3. Validation
   - Invalid data rejected
   - Error message shown
   - Form not saved
```

#### Error Handling Test

```
1. Network error
   - Error caught
   - Error message shown
   - User can retry

2. Validation error
   - Error message shown
   - Form not saved

3. Server error
   - Error caught
   - Error message shown
```

**Acceptance Criteria:**

- ✅ Semua test passed
- ✅ No console error
- ✅ Performance acceptable

---

## 📊 DELIVERABLE

### Components

- ✅ `BorangFormDetail.vue`

### Logic

- ✅ Form rendering per tipejwbn
- ✅ Data pulling
- ✅ Form validation
- ✅ Save logic
- ✅ Delete logic
- ✅ Error handling

### Testing

- ✅ Form rendering test
- ✅ Save/delete test
- ✅ Validation test
- ✅ Error handling test

---

## 🔍 ACCEPTANCE CRITERIA

- ✅ Form input bisa render sesuai tipejwbn
- ✅ Form bisa save data
- ✅ Form bisa delete data
- ✅ Error handling working
- ✅ Data validation working
- ✅ Semua test passed
- ✅ No console error

---

## 📋 CHECKLIST

- [ ] Analisis tipe jawaban
- [ ] Buat BorangFormDetail.vue
- [ ] Implement TB form rendering
- [ ] Implement RB form rendering
- [ ] Implement IT form rendering
- [ ] Implement NA form rendering
- [ ] Implement data pulling
- [ ] Implement form validation
- [ ] Implement save logic
- [ ] Implement delete logic
- [ ] Implement error handling
- [ ] Test form rendering
- [ ] Test save/delete
- [ ] Test validation
- [ ] Test error handling
- [ ] Update documentation

---

## 🚀 NEXT PHASE

Setelah Phase 3 selesai, lanjut ke **Phase 4: Header & Info Borang**

---

**Last Updated:** December 2025  
**Status:** Ready for Implementation
