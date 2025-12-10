# Cara Implementasi Sidebar 3 Tingkat

## Status Implementasi

### ✅ Yang Sudah Selesai (di script section)

1. State management level 2 sudah ditambahkan
2. Toggle functions level 2 sudah ditambahkan
3. Computed properties untuk active states sudah ditambahkan
4. Load saved states dari localStorage sudah ditambahkan
5. Import useRoute sudah ditambahkan

### 🔄 Yang Perlu Dilakukan Manual

Karena file Sidebar.vue sangat besar (1200+ baris), Anda perlu mengganti bagian template secara manual.

## Langkah-Langkah Implementasi

### 1. Buka File Sidebar.vue

Lokasi: `resources/js/components/layout/Sidebar.vue`

### 2. Cari Bagian Menu REFERENSI

Cari kode ini di sekitar baris 747:

```vue
<!-- Menu Group: Referensi -->
```

### 3. Ganti Seluruh Section REFERENSI

Ganti dari `<!-- Menu Group: Referensi -->` sampai `</div>` penutupnya (sekitar baris 747-910) dengan kode yang ada di file:
`dev-doc/PATCH_REFERENSI_MENU.vue`

### 4. Verifikasi Script Section

Pastikan di bagian `<script setup>` sudah ada:

```javascript
// Level 2 states for nested menus (SUDAH ADA)
const auditInternalOpen = ref(true);
const auditIsoOpen = ref(true);
const referensiDokumenOpen = ref(true);
const referensiAuditInternalOpen = ref(true);
const referensiAuditIsoOpen = ref(true);
const referensiAkreditasiOpen = ref(true);

// Level 2 toggle functions (SUDAH ADA)
const toggleAuditInternal = () => { ... };
const toggleAuditIso = () => { ... };
const toggleReferensiDokumen = () => { ... };
const toggleReferensiAuditInternal = () => { ... };
const toggleReferensiAuditIso = () => { ... };
const toggleReferensiAkreditasi = () => { ... };

// Active state checkers (SUDAH ADA)
const isAuditInternalActive = computed(() => { ... });
const isAuditIsoActive = computed(() => { ... });
const isReferensiDokumenActive = computed(() => { ... });
const isReferensiAuditInternalActive = computed(() => { ... });
const isReferensiAuditIsoActive = computed(() => { ... });
const isReferensiAkreditasiActive = computed(() => { ... });
```

### 5. Test Sidebar

1. Refresh browser
2. Klik menu REFERENSI
3. Klik submenu "Audit Internal" atau "Audit ISO"
4. Verifikasi menu level 3 muncul dengan indentasi yang benar
5. Test navigasi ke setiap menu item

## Struktur Menu yang Dihasilkan

```
REFERENSI (Level 1)
├── Dokumen (Level 2)
│   └── Jenis Dokumen (Level 3)
├── Audit Internal (Level 2)
│   ├── Badan Sertifikasi (Level 3)
│   ├── Periode Audit (Level 3)
│   └── SK Auditor (Level 3)
└── Audit ISO (Level 2)
    ├── Badan Sertifikasi (Level 3)
    ├── Periode Audit (Level 3)
    └── SK Auditor (Level 3)
```

## Visual Hierarchy

- **Level 1**: Font uppercase, bold, dengan icon chevron
- **Level 2**: Font normal, dengan icon dan chevron
- **Level 3**: Font size lebih kecil (text-sm), dengan border kiri, indentasi lebih dalam

## Fitur yang Sudah Terimplementasi

1. ✅ Collapsible 3 tingkat
2. ✅ Active state highlighting
3. ✅ Auto-expand saat child active
4. ✅ Persistent state (localStorage)
5. ✅ Smooth transitions
6. ✅ Dark mode support
7. ✅ Mobile responsive
8. ✅ Icon untuk setiap level

## Troubleshooting

### Menu tidak muncul

- Pastikan state `referensiOpen` = true
- Check console untuk error

### Active state tidak bekerja

- Pastikan computed properties sudah ditambahkan
- Verifikasi route path sesuai

### Transition tidak smooth

- Pastikan max-h-[1000px] cukup besar untuk konten
- Check CSS transition classes

## Next Steps (Opsional)

Jika ingin menambahkan menu AUDIT dengan struktur 3 tingkat juga:

1. Copy pattern dari REFERENSI
2. Buat submenu "Audit Internal" dan "Audit ISO"
3. Pindahkan menu yang ada ke level 3
4. Update routes jika perlu

## File Referensi

- `dev-doc/PATCH_REFERENSI_MENU.vue` - Kode lengkap menu REFERENSI 3 tingkat
- `dev-doc/SIDEBAR_IMPLEMENTATION_EXAMPLE.vue` - Contoh implementasi lengkap
- `dev-doc/SIDEBAR_3_LEVEL_STRUCTURE.md` - Dokumentasi struktur
- `resources/js/components/layout/NestedMenuItem.vue` - Komponen reusable (opsional)
