# 📋 USER LOGIN HISTORY FEATURE

> **Feature:** Monitoring Riwayat Login User  
> **URL:** `/admin/manage-user/user-login`  
> **Status:** ✅ COMPLETED  
> **Created:** 2025-12-15

---

## 🎯 OVERVIEW

Fitur untuk monitoring dan melihat riwayat login user dengan kemampuan filtering berdasarkan role dan pagination.

---

## 📊 DATA SOURCE

### Tabel Utama:

- **gate.sc_usersession** - Tabel utama user session
- **gate.sc_user** - Join untuk data user
- **gate.sc_userrole** - Join untuk filter role
- **gate.sc_role** - Untuk combo filter role

### Query Logic:

Menggunakan `ROW_NUMBER()` untuk mendapatkan role pertama dari setiap user (karena user bisa memiliki multiple roles).

---

## 🔧 IMPLEMENTATION

### Backend Files:

1. **Controller:** `app/Http/Controllers/Api/UserLoginHistoryController.php`

   - `index()` - Get login history dengan filter & pagination
   - `getRoles()` - Get available roles untuk dropdown filter
   - `statistics()` - Get login statistics (optional)

2. **Routes:** `routes/api.php`
   ```php
   Route::prefix('admin/user-login-history')->group(function () {
       Route::get('/', [UserLoginHistoryController::class, 'index']);
       Route::get('/roles', [UserLoginHistoryController::class, 'getRoles']);
       Route::get('/statistics', [UserLoginHistoryController::class, 'statistics']);
   });
   ```

### Frontend Files:

1. **Component:** `resources/js/views/admin/UserLoginHistory.vue`

   - Vue 3 Composition API
   - Responsive design
   - Sortable columns
   - Pagination controls
   - Role filter dropdown

2. **Router:** `resources/js/router/index.js`
   ```javascript
   {
     path: 'manage-user/user-login',
     name: 'admin-manage-user-login',
     component: () => import('@/views/admin/UserLoginHistory.vue'),
   }
   ```

---

## 📋 FEATURES

### 1. Kolom yang Ditampilkan:

- **User** - `t_userid` (username/NIP)
- **Nama** - `t_username` (nama lengkap)
- **Login** - `t_logintime` (format: dd/MM/yyyy HH:mm:ss)
- **Logout** - `t_logouttime` (format: dd/MM/yyyy HH:mm:ss)
- **IP Address** - `t_ipaddress`
- **Keterangan** - `t_osname` (browser/OS info)

### 2. Filter:

- **Dropdown Role** - Filter berdasarkan role dari tabel `sc_role`
- Opsi "Semua Role" untuk menampilkan semua data

### 3. Pagination:

- Navigasi halaman (First, Previous, Page Numbers, Next, Last)
- Pilihan jumlah baris per halaman: 10, 15, 20, 25, 30
- Default: 15 baris per halaman
- Info: "Menampilkan X - Y dari Z data"

### 4. Sorting:

- Klik header kolom untuk sort
- Toggle ascending/descending
- Default: `t_logintime DESC` (login terbaru di atas)
- Icon indicator: ↑ (asc), ↓ (desc), ⇅ (no sort)

### 5. Tampilan:

- Header dengan icon aktivitas "USER" (history icon)
- Tabel grid dengan lebar maksimal 1200px
- Warna row bergantian (alternate background)
- Hover effect pada row
- Responsive design untuk mobile

---

## 🎨 UI/UX DESIGN

### Color Scheme:

- **Primary:** Purple gradient (#667eea → #764ba2)
- **Background:** White (#ffffff)
- **Alternate Row:** Light gray (#fafafa)
- **Hover:** Lighter gray (#f9fafb)
- **Border:** Light gray (#e5e7eb, #d1d5db)

### Typography:

- **Header:** 24px, bold
- **Table Header:** 13px, semi-bold
- **Table Data:** 14px, regular
- **Filter Label:** 14px, medium

### Spacing:

- Container padding: 20px
- Card padding: 16-24px
- Table cell padding: 12px 16px
- Gap between elements: 8-20px

---

## 🔌 API ENDPOINTS

### 1. Get Login History

```
GET /api/admin/user-login-history
```

**Query Parameters:**

- `page` (int) - Current page number (default: 1)
- `per_page` (int) - Items per page (default: 15)
- `role` (string) - Filter by role code (optional)
- `sort_by` (string) - Sort field (default: t_logintime)
- `sort_order` (string) - Sort order: asc/desc (default: desc)

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "sessionid": 12345,
      "user_id": "219080811",
      "username": "PUTERI FANNYA, S.KM., M.Kes.",
      "login_time": "2025-12-15 10:30:00",
      "logout_time": "2025-12-15 12:45:00",
      "ip_address": "192.168.1.100",
      "os_info": "Chrome 120.0 / Windows 10",
      "role_code": "PP",
      "role_name": "Pimpinan"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 10005,
    "last_page": 667,
    "from": 1,
    "to": 15
  }
}
```

### 2. Get Available Roles

```
GET /api/admin/user-login-history/roles
```

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "value": "A",
      "label": "Admin (A)"
    },
    {
      "value": "PP",
      "label": "Pimpinan (PP)"
    }
  ]
}
```

### 3. Get Statistics (Optional)

```
GET /api/admin/user-login-history/statistics
```

**Response:**

```json
{
  "success": true,
  "data": {
    "total_sessions": 10005,
    "active_sessions": 45,
    "today_logins": 123,
    "unique_users_today": 89
  }
}
```

---

## 🧪 TESTING

### Manual Testing Steps:

1. **Access Page:**

   - Navigate to `/admin/manage-user/user-login`
   - Verify page loads without errors

2. **Test Filter:**

   - Select different roles from dropdown
   - Verify data filters correctly
   - Select "Semua Role" to show all data

3. **Test Pagination:**

   - Click page numbers
   - Click First/Previous/Next/Last buttons
   - Change items per page (10/15/20/25/30)
   - Verify pagination info updates correctly

4. **Test Sorting:**

   - Click each column header
   - Verify sort order changes (asc/desc)
   - Verify sort icon updates

5. **Test Responsive:**
   - Resize browser window
   - Verify mobile layout works
   - Verify horizontal scroll on small screens

### Expected Data:

- Total records: ~10,005 sessions
- Date range: Historical login data
- Users: 202 unique users
- Roles: 37 different roles

---

## 🐛 KNOWN ISSUES

None at the moment.

---

## 🚀 FUTURE ENHANCEMENTS

1. **Export to Excel/PDF**

   - Add export button
   - Generate report with filters applied

2. **Date Range Filter**

   - Add date picker for login date range
   - Filter by specific date periods

3. **Search Functionality**

   - Search by username
   - Search by IP address

4. **Session Duration**

   - Calculate and display session duration
   - Show average session time

5. **Real-time Updates**
   - Auto-refresh for active sessions
   - WebSocket for live updates

---

## 📝 NOTES

- Query menggunakan `ROW_NUMBER()` untuk handle multiple roles per user
- Default sort: Login terbaru di atas (`t_logintime DESC`)
- Pagination server-side untuk performa optimal
- Responsive design dengan horizontal scroll untuk tabel di mobile
- Alternate row colors untuk readability

---

**Status:** ✅ READY FOR TESTING  
**Last Updated:** 2025-12-15
