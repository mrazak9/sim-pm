# 📋 USER & AUTH - LEGACY DATABASE MAPPING

> **Database Legacy:** `simmutunewver`  
> **Schema:** `gate`  
> **Tables:** `sc_user`, `sc_role`, `sc_userrole`, `sc_usersession`  
> **Target Model:** `User`, `LegacyRole`  
> **Status:** 🔄 IN PROGRESS
> **Created:** 2025-12-01

---

## 🗄️ STRUKTUR TABEL LEGACY

### 1. gate.sc_user (202 records)

| Field           | Type     | Keterangan                   |
| --------------- | -------- | ---------------------------- |
| `userid`        | INT      | **Primary Key**              |
| `username`      | VARCHAR  | NIP/NIK (untuk login)        |
| `userdesc`      | VARCHAR  | Nama lengkap                 |
| `password`      | VARCHAR  | **MD5 hash** (bukan bcrypt!) |
| `email`         | VARCHAR  | Email                        |
| `hints`         | VARCHAR  | Password hint                |
| `isactive`      | INT      | 1=active, 0=inactive         |
| `lastlogintime` | DATETIME | Last login                   |
| `lastloginip`   | VARCHAR  | Last login IP                |
| `idpegawai`     | INT      | FK ke pegawai                |
| `isuseldap`     | VARCHAR  | Y/N - use LDAP               |

### 2. gate.sc_role (37 records)

| Field      | Type    | Keterangan                         |
| ---------- | ------- | ---------------------------------- |
| `koderole` | VARCHAR | **Primary Key** (e.g., 'KU', 'PP') |
| `namarole` | VARCHAR | Nama role                          |

### 3. gate.sc_userrole (243 records)

| Field      | Type    | Keterangan       |
| ---------- | ------- | ---------------- |
| `kodeunit` | VARCHAR | FK ke unit kerja |
| `koderole` | VARCHAR | FK ke sc_role    |
| `userid`   | INT     | FK ke sc_user    |

**Note:** Composite key (kodeunit, koderole, userid)

### 4. gate.sc_usersession (10005 records)

| Field          | Type     | Keterangan  |
| -------------- | -------- | ----------- |
| `sessionid`    | INT      | Primary Key |
| `t_userid`     | VARCHAR  | Username    |
| `t_username`   | VARCHAR  | Nama user   |
| `t_logintime`  | DATETIME | Login time  |
| `t_logouttime` | DATETIME | Logout time |
| `t_ipaddress`  | VARCHAR  | IP address  |

---

## ⚠️ CRITICAL DIFFERENCES

### 1. Password Hashing

- **Legacy:** MD5 hash (32 char hex)
- **Laravel:** Bcrypt hash (60 char)
- **Solution:** Custom password verification

### 2. Role System

- **Legacy:** Simple role code (KU, PP, TU, etc.)
- **Laravel:** Spatie Permission (role + permission)
- **Solution:** Map legacy roles to Spatie roles

### 3. User-Role Relationship

- **Legacy:** Many-to-many with unit context
- **Laravel:** Many-to-many without unit context
- **Solution:** Custom relationship handling

### 4. Primary Key

- **Legacy:** `userid` (INT)
- **Laravel:** `id` (INT auto-increment)
- **Solution:** Use `userid` as primary key

---

## 🔄 FIELD MAPPING

### User Model:

| Field Legacy    | Field Laravel   | Accessor                    |
| --------------- | --------------- | --------------------------- |
| `userid`        | `id`            | `getIdAttribute()`          |
| `username`      | `nip`           | `getNipAttribute()`         |
| `userdesc`      | `name`          | `getNameAttribute()`        |
| `password`      | `password`      | - (MD5)                     |
| `email`         | `email`         | -                           |
| `isactive`      | `is_active`     | `getIsActiveAttribute()`    |
| `lastlogintime` | `last_login_at` | `getLastLoginAtAttribute()` |
| `lastloginip`   | `last_login_ip` | `getLastLoginIpAttribute()` |
| `idpegawai`     | `pegawai_id`    | `getPegawaiIdAttribute()`   |

### Role Model:

| Field Legacy | Field Laravel  | Accessor                    |
| ------------ | -------------- | --------------------------- |
| `koderole`   | `id`, `name`   | `getIdAttribute()`          |
| `namarole`   | `display_name` | `getDisplayNameAttribute()` |

---

## 🔧 IMPLEMENTATION PLAN

### Phase 1: Model Integration

1. ✅ Create LegacyUser model (read from gate.sc_user)
2. ✅ Create LegacyRole model (read from gate.sc_role)
3. ✅ Create LegacyUserRole model (read from gate.sc_userrole)

### Phase 2: Auth Integration

1. ✅ Custom UserProvider for legacy auth
2. ✅ MD5 password verification
3. ✅ Token generation with Sanctum

### Phase 3: Role Mapping

1. ✅ Map legacy roles to Spatie roles
2. ✅ Handle user-role relationship

---

## 📊 SAMPLE DATA

### Legacy User:

```json
{
  "userid": 18,
  "username": "219080811",
  "userdesc": "PUTERI FANNYA, S.KM., M.Kes.",
  "password": "cc4187e8edf3b95b215e5562a311d108",
  "email": "puteri.fannya@esaunggul.ac.id",
  "isactive": 1,
  "lastlogintime": "2025-03-14 21:18:09",
  "idpegawai": 3673
}
```

### Legacy Role:

```json
{
  "koderole": "PP",
  "namarole": "Pimpinan"
}
```

### Legacy UserRole:

```json
{
  "kodeunit": "10110000",
  "koderole": "A",
  "userid": 1
}
```

---

## 🎯 ROLE MAPPING

### Legacy → Spatie:

| Legacy Code | Legacy Name | Spatie Role |
| ----------- | ----------- | ----------- |
| `A`         | Admin       | `admin`     |
| `PP`        | Pimpinan    | `unit-head` |
| `KPR`       | Ketua Prodi | `unit-head` |
| `TU`        | TU Prodi    | `staff`     |
| `AUS`       | Admin User  | `admin`     |
| `*`         | Others      | `user`      |

---

## ✅ IMPLEMENTATION COMPLETED

### Files Created/Modified:

1. **app/Models/LegacyUser.php** - User model untuk legacy database
2. **app/Models/LegacyRole.php** - Role model untuk legacy database
3. **app/Models/LegacyUserRole.php** - User-Role pivot model
4. **app/Auth/LegacyUserProvider.php** - Custom auth provider
5. **app/Providers/AuthServiceProvider.php** - Register legacy provider
6. **config/auth.php** - Configure legacy guards
7. **app/Http/Controllers/Api/AuthController.php** - Updated login logic

### Key Features:

- ✅ MD5 password verification
- ✅ Token generation dengan Sanctum (stored di PostgreSQL)
- ✅ Legacy role mapping ke Spatie roles
- ✅ User data dari SQL Server legacy
- ✅ Login via email atau username (NIP)

### Testing:

```bash
# Test user dengan password 123456
Username: hasyimachmad
Name: HASYIM ACHMAD, Dr, SE, M.Ed.
Legacy Roles: KUN
Mapped Roles: user
```

---

**Status:** ✅ COMPLETED  
**Next:** Frontend Testing
