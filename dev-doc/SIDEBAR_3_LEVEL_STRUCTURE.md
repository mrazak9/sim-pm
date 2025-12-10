# Sidebar 3 Level Structure

## Struktur yang Diinginkan

### Level 1: Menu Utama (Group)

- AUDIT
- REFERENSI
- AKREDITASI
- dll

### Level 2: Sub Menu

- AUDIT
  - Audit Internal
  - Audit ISO
- REFERENSI
  - Dokumen
  - Audit Internal
  - Audit ISO
  - Akreditasi

### Level 3: Menu Item

- AUDIT > Audit Internal
  - SK Auditor Internal
  - Periode Audit Internal
  - Surat Tugas Audit Internal
  - Form Audit Internal
- AUDIT > Audit ISO
  - SK Auditor ISO
  - Periode Audit ISO
  - Surat Tugas Audit ISO
  - Form Audit ISO
- REFERENSI > Dokumen
  - Jenis Dokumen
- REFERENSI > Audit Internal
  - Badan Audit Internal
  - Periode Audit Internal
  - SK Auditor Internal
- REFERENSI > Audit ISO
  - Badan Audit ISO
  - Periode Audit ISO
  - SK Auditor ISO
- REFERENSI > Akreditasi
  - (menu akreditasi)

## Implementasi

Untuk mengimplementasikan struktur 3 tingkat, kita perlu:

1. Menambahkan state untuk submenu level 2
2. Membuat komponen reusable untuk nested menu
3. Mengupdate struktur menu di Sidebar.vue

## State Management yang Diperlukan

```javascript
// Level 1 states (sudah ada)
const auditOpen = ref(true);
const referensiOpen = ref(true);
const akreditasiOpen = ref(true);

// Level 2 states (perlu ditambahkan)
const auditInternalOpen = ref(true);
const auditIsoOpen = ref(true);
const referensiDokumenOpen = ref(true);
const referensiAuditInternalOpen = ref(true);
const referensiAuditIsoOpen = ref(true);
const referensiAkreditasiOpen = ref(true);
```

## Struktur HTML yang Diperlukan

```vue
<!-- Level 1: AUDIT -->
<div class="mb-6">
  <button @click="toggleAudit">AUDIT</button>
  
  <transition>
    <ul v-show="auditOpen">
      
      <!-- Level 2: Audit Internal -->
      <li>
        <button @click="toggleAuditInternal">
          Audit Internal
        </button>
        
        <!-- Level 3: Menu items -->
        <transition>
          <ul v-show="auditInternalOpen">
            <li><router-link to="/audit/internal/sk-auditor">SK Auditor Internal</router-link></li>
            <li><router-link to="/audit/internal/periode">Periode Audit Internal</router-link></li>
            <li><router-link to="/audit/internal/surat-tugas">Surat Tugas</router-link></li>
            <li><router-link to="/audit/internal/form">Form Audit</router-link></li>
          </ul>
        </transition>
      </li>
      
      <!-- Level 2: Audit ISO -->
      <li>
        <button @click="toggleAuditIso">
          Audit ISO
        </button>
        
        <!-- Level 3: Menu items -->
        <transition>
          <ul v-show="auditIsoOpen">
            <li><router-link to="/audit/iso/sk-auditor">SK Auditor ISO</router-link></li>
            <li><router-link to="/audit/iso/periode">Periode Audit ISO</router-link></li>
            <li><router-link to="/audit/iso/surat-tugas">Surat Tugas</router-link></li>
            <li><router-link to="/audit/iso/form">Form Audit</router-link></li>
          </ul>
        </transition>
      </li>
      
    </ul>
  </transition>
</div>
```

## Perubahan Route yang Diperlukan

Untuk konsistensi, route perlu disesuaikan:

### Audit Routes (Baru)

```
/audit/internal/sk-auditor
/audit/internal/periode
/audit/internal/surat-tugas
/audit/internal/form

/audit/iso/sk-auditor
/audit/iso/periode
/audit/iso/surat-tugas
/audit/iso/form
```

### Referensi Routes (Baru)

```
/referensi/dokumen/jenis-dokumen

/referensi/audit-internal/badan-sertifikasi
/referensi/audit-internal/periode
/referensi/audit-internal/sk-auditor

/referensi/audit-iso/badan-sertifikasi
/referensi/audit-iso/periode
/referensi/audit-iso/sk-auditor

/referensi/akreditasi/...
```

## Migrasi dari Struktur Lama

### Route Mapping

```
OLD -> NEW

/referensi/audit/badan-sertifikasi -> /referensi/audit-internal/badan-sertifikasi
/referensi/audit/badan-sertifikasi-iso -> /referensi/audit-iso/badan-sertifikasi
/referensi/audit/periode-audit -> /referensi/audit-internal/periode
/referensi/audit/periode-audit-iso -> /referensi/audit-iso/periode
/referensi/audit/sk-auditor-internal -> /referensi/audit-internal/sk-auditor
/referensi/audit/sk-auditor-iso -> /referensi/audit-iso/sk-auditor
```

## Styling untuk Level 3

Level 3 menu items harus memiliki:

- Indentasi lebih dalam (ml-8 atau pl-8)
- Font size lebih kecil (text-sm)
- Border kiri untuk visual hierarchy
- Warna lebih soft

```vue
<ul
  class="ml-8 mt-2 space-y-2 border-l-2 border-gray-200 dark:border-gray-700 pl-4"
>
  <li>
    <router-link
      :class="[
        'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
        isActive ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100'
      ]"
    >
      <svg class="w-4 h-4">...</svg>
      <span>Menu Item</span>
    </router-link>
  </li>
</ul>
```

## Komponen Reusable

Buat komponen `NestedMenuItem.vue` untuk mengurangi duplikasi kode.

Sudah dibuat di: `resources/js/components/layout/NestedMenuItem.vue`

## Next Steps

1. Backup file Sidebar.vue yang ada
2. Tambahkan state management untuk level 2
3. Refactor struktur menu AUDIT
4. Refactor struktur menu REFERENSI
5. Update routes di router/index.js
6. Test navigasi dan active states
7. Update dokumentasi
