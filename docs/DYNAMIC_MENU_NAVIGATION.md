# Dynamic Menu Navigation

## Deskripsi

Top bar navigation di modul Admin sekarang menggunakan menu dinamis dari database (tabel `gate.sc_menu`). Menu akan otomatis dimuat dari database saat halaman admin dibuka.

## Perubahan

### Backend

#### 1. AdminMenuController.php

Ditambahkan method baru:

```php
public function getNavigationMenu(Request $request)
```

Method ini:

- Mengambil menu dari database berdasarkan `kodemodul` (default: 'ADMIN')
- Membangun struktur tree menu
- Mengembalikan menu dalam format hierarki (parent-child)

#### 2. Routes API

Ditambahkan endpoint baru:

```
GET /api/admin/menu/navigation?kodemodul=ADMIN
```

Response:

```json
{
  "success": true,
  "data": [
    {
      "idmenu": 1,
      "namamenu": "Home",
      "namafile": "/admin",
      "children": []
    },
    {
      "idmenu": 2,
      "namamenu": "Manage User",
      "namafile": "/admin/manage-user",
      "children": [
        {
          "idmenu": 3,
          "namamenu": "Role",
          "namafile": "/admin/manage-user/role",
          "children": []
        }
      ]
    }
  ]
}
```

### Frontend

#### 1. AdminLayout.vue

Perubahan:

- Menambahkan `menuItems` state untuk menyimpan menu dari database
- Menambahkan `loadNavigationMenu()` method untuk load menu dari API
- Mengganti hardcoded menu dengan dynamic menu rendering
- Menambahkan `getMenuIcon()` helper untuk mapping icon berdasarkan nama menu

#### 2. Menu Rendering Logic

- Menu tanpa children → Render sebagai direct link
- Menu dengan children → Render sebagai dropdown
- Icon dipilih berdasarkan nama menu (dengan fallback default)

## Cara Kerja

### 1. Load Menu

Saat AdminLayout.vue di-mount:

```javascript
onMounted(() => {
  loadNavigationMenu();
  // ... other initialization
});
```

### 2. Fetch dari API

```javascript
const loadNavigationMenu = async () => {
  const response = await axios.get("/api/admin/menu/navigation", {
    params: { kodemodul: "ADMIN" },
  });
  menuItems.value = response.data.data;
};
```

### 3. Render Menu

```vue
<template v-for="menu in menuItems" :key="menu.idmenu">
  <!-- Direct link if no children -->
  <router-link
    v-if="!menu.children || menu.children.length === 0"
    :to="menu.namafile"
  >
    {{ menu.namamenu }}
  </router-link>

  <!-- Dropdown if has children -->
  <div v-else class="nav-item-dropdown">
    <button>{{ menu.namamenu }}</button>
    <div class="dropdown-menu">
      <router-link v-for="child in menu.children" :to="child.namafile">
        {{ child.namamenu }}
      </router-link>
    </div>
  </div>
</template>
```

## Icon Mapping

Icon dipilih berdasarkan nama menu:

| Nama Menu    | Icon Path     |
| ------------ | ------------- |
| Home         | Home icon     |
| Manage User  | Users icon    |
| Referensi    | Book icon     |
| Akses Menu   | Document icon |
| Administrasi | Switch icon   |
| Default      | Menu icon     |

## Manajemen Menu

### Menambah Menu Baru

1. Buka halaman: `/admin/akses-menu/menu`
2. Pilih modul: `ADMIN`
3. Tambah menu baru dengan:
   - Nama Menu: Nama yang akan ditampilkan
   - File/Route: Path Vue Router (contoh: `/admin/new-feature`)
   - Parent Menu: Pilih parent jika ingin submenu

### Mengubah Urutan Menu

Menu diurutkan berdasarkan kolom `infoleft` (nested set model).
Gunakan tombol "Pindah Ke Atas" / "Pindah Ke Bawah" di halaman manage menu.

### Menghapus Menu

1. Buka halaman manage menu
2. Klik tombol hapus pada menu yang ingin dihapus
3. Menu dan submenu-nya akan terhapus

## Fallback

Jika API gagal load menu (error atau timeout):

- Menu akan kosong
- User masih bisa akses halaman via direct URL
- Error akan di-log ke console

## Testing

### 1. Test Load Menu

```bash
curl http://127.0.0.1:8000/api/admin/menu/navigation?kodemodul=ADMIN
```

### 2. Test di Browser

1. Login ke sistem
2. Akses modul Admin
3. Periksa top bar navigation
4. Menu harus muncul sesuai database
5. Dropdown harus berfungsi untuk menu dengan children

### 3. Test Perubahan Menu

1. Tambah menu baru di manage menu
2. Refresh halaman admin
3. Menu baru harus muncul di top bar

## Catatan

- Menu hanya dimuat sekali saat component mount
- Untuk refresh menu, user perlu reload halaman
- Icon mapping bersifat hardcoded (bisa dikembangkan untuk simpan di database)
- Modul saat ini hardcoded ke 'ADMIN' (bisa dikembangkan untuk multi-modul)

## Future Enhancement

1. **Real-time Menu Update**: Gunakan WebSocket atau polling untuk auto-refresh menu
2. **Icon dari Database**: Simpan icon path di database
3. **Multi-level Dropdown**: Support untuk submenu lebih dari 2 level
4. **Menu Caching**: Cache menu di localStorage untuk performa
5. **Permission-based Menu**: Filter menu berdasarkan hak akses user
