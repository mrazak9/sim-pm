# Modern Role & Module Selection System

## Overview

Sistem manajemen akses berbasis modul dan role yang modern untuk aplikasi Laravel. Sistem ini memungkinkan user memiliki multiple roles di berbagai modul dan unit kerja.

## Features

✅ **Multi-Role Support** - User dapat memiliki banyak role di berbagai modul dan unit  
✅ **Module-Based Access** - Akses dikontrol per modul aplikasi  
✅ **Unit Kerja Integration** - Role dapat dibatasi per unit kerja  
✅ **Session Management** - Tracking sesi user per modul  
✅ **Modern UI** - Interface Vue.js yang responsif dan user-friendly  
✅ **RESTful API** - API endpoints yang clean dan well-documented  
✅ **Security** - JWT tokens, session validation, dan access control

## Database Structure

### Tables

1. **modules** - Daftar modul aplikasi

   - `id`, `code`, `name`, `url`, `icon`, `description`, `sort_order`, `is_active`

2. **user_module_roles** - Assignment role ke user per modul

   - `id`, `user_id`, `module_id`, `role_id`, `unit_kerja_id`, `granted_at`, `granted_by`

3. **user_sessions** - Tracking sesi aktif user
   - `id`, `user_id`, `module_id`, `role_id`, `unit_kerja_id`, `session_token`, `ip_address`, `user_agent`, `started_at`, `last_activity`

## Installation

### 1. Run Migrations

```bash
php artisan migrate
```

### 2. Seed Modules

```bash
php artisan db:seed --class=ModuleSeeder
```

### 3. Register Middleware

Add to `app/Http/Kernel.php`:

```php
protected $middlewareAliases = [
    // ... existing middleware
    'module.session' => \App\Http\Middleware\ValidateModuleSession::class,
];
```

### 4. Configure Routes

Routes are already configured in `routes/api.php`:

```php
// Module Access Routes
Route::prefix('module-access')->group(function () {
    Route::get('menu', [ModuleAccessController::class, 'getMenu']);
    Route::post('access', [ModuleAccessController::class, 'accessModule']);
    Route::get('current-session', [ModuleAccessController::class, 'getCurrentSession']);
    Route::post('switch', [ModuleAccessController::class, 'switchContext']);
    Route::post('end-session', [ModuleAccessController::class, 'endSession']);
});
```

## Usage

### Frontend - Module Selection Page

```vue
<template>
  <ModuleSelection />
</template>

<script setup>
import ModuleSelection from "@/views/auth/ModuleSelection.vue";
</script>
```

### API Endpoints

#### 1. Get Menu (List Accessible Modules)

```http
GET /api/module-access/menu
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    },
    "modules": [
      {
        "code": "MUTU",
        "name": "Sistem Mutu",
        "url": "/mutu",
        "icon": "quality",
        "description": "Sistem Penjaminan Mutu Internal",
        "roles": [
          {
            "role_code": "admin",
            "role_name": "Administrator",
            "unit_code": "REKTORAT",
            "unit_name": "Rektorat",
            "unit_kerja_id": 1
          }
        ]
      }
    ]
  }
}
```

#### 2. Access Module

```http
POST /api/module-access/access
Authorization: Bearer {token}
Content-Type: application/json

{
  "module_code": "MUTU",
  "role_code": "admin",
  "unit_kerja_id": 1
}
```

**Response:**

```json
{
  "success": true,
  "message": "Akses modul berhasil",
  "data": {
    "redirect_url": "/mutu",
    "session_token": "abc123...",
    "module": {
      "code": "MUTU",
      "name": "Sistem Mutu"
    },
    "role": {
      "code": "admin",
      "name": "Administrator"
    },
    "unit_kerja_id": 1
  }
}
```

#### 3. Get Current Session

```http
GET /api/module-access/current-session
Authorization: Bearer {token}
X-Session-Token: {session_token}
```

#### 4. Switch Context (Change Module/Role)

```http
POST /api/module-access/switch
Authorization: Bearer {token}
Content-Type: application/json

{
  "module_code": "AUDIT",
  "role_code": "auditor",
  "unit_kerja_id": 2
}
```

#### 5. End Session

```http
POST /api/module-access/end-session
Authorization: Bearer {token}
X-Session-Token: {session_token}
```

### Admin - Assign Roles to Users

#### Get User's Roles

```http
GET /api/user-module-roles/user/{userId}
Authorization: Bearer {token}
```

#### Assign Role

```http
POST /api/user-module-roles/assign
Authorization: Bearer {token}
Content-Type: application/json

{
  "user_id": 1,
  "module_id": 1,
  "role_id": 2,
  "unit_kerja_id": 3
}
```

#### Bulk Assign

```http
POST /api/user-module-roles/bulk-assign
Authorization: Bearer {token}
Content-Type: application/json

{
  "user_id": 1,
  "assignments": [
    {
      "module_id": 1,
      "role_id": 2,
      "unit_kerja_id": 3
    },
    {
      "module_id": 2,
      "role_id": 3,
      "unit_kerja_id": null
    }
  ]
}
```

#### Revoke Role

```http
DELETE /api/user-module-roles/{id}
Authorization: Bearer {token}
```

### Protecting Routes with Module Session

Use the `module.session` middleware to protect routes:

```php
// Require any active module session
Route::middleware(['auth:sanctum', 'module.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

// Require specific module access
Route::middleware(['auth:sanctum', 'module.session:MUTU,AUDIT'])->group(function () {
    Route::get('/audit-plans', [AuditPlanController::class, 'index']);
});
```

### Accessing Session Data in Controllers

```php
public function index(Request $request)
{
    $currentModule = $request->input('current_module');
    $currentRole = $request->input('current_role');
    $currentUnitKerjaId = $request->input('current_unit_kerja_id');

    // Use session data for filtering, authorization, etc.
    $data = Model::where('unit_kerja_id', $currentUnitKerjaId)->get();

    return response()->json(['data' => $data]);
}
```

## Frontend Integration

### Store Session Token

After successful module access:

```javascript
const response = await axios.post("/api/module-access/access", {
  module_code: "MUTU",
  role_code: "admin",
  unit_kerja_id: 1,
});

// Store token
localStorage.setItem("session_token", response.data.data.session_token);

// Add to axios defaults
axios.defaults.headers.common["X-Session-Token"] =
  response.data.data.session_token;
```

### Axios Interceptor

```javascript
// Add session token to all requests
axios.interceptors.request.use((config) => {
  const sessionToken = localStorage.getItem("session_token");
  if (sessionToken) {
    config.headers["X-Session-Token"] = sessionToken;
  }
  return config;
});

// Handle session expiration
axios.interceptors.response.use(
  (response) => response,
  (error) => {
    if (
      error.response?.status === 403 &&
      error.response?.data?.message?.includes("session")
    ) {
      // Redirect to module selection
      router.push("/module-selection");
    }
    return Promise.reject(error);
  }
);
```

## Module Management

### Add New Module

```php
Module::create([
    'code' => 'KEUANGAN',
    'name' => 'Sistem Keuangan',
    'url' => '/keuangan',
    'icon' => 'money',
    'description' => 'Manajemen Keuangan',
    'sort_order' => 10,
    'is_active' => true,
]);
```

### Assign Module Access to User

```php
UserModuleRole::create([
    'user_id' => 1,
    'module_id' => 1,
    'role_id' => 2,
    'unit_kerja_id' => 3,
    'granted_at' => now(),
    'granted_by' => auth()->id(),
]);
```

## Security Best Practices

1. **Always validate session** - Use `module.session` middleware on protected routes
2. **Session timeout** - Sessions expire after 8 hours of inactivity
3. **Token rotation** - Generate new session token on each module access
4. **Audit logging** - Track all module access and role changes
5. **Permission checks** - Validate user has required permissions for actions

## Troubleshooting

### Session Not Found

- Check if session token is being sent in headers
- Verify token hasn't expired (8 hour timeout)
- Ensure user has been assigned access to the module

### Access Denied

- Verify user has UserModuleRole record for the module
- Check if module is active (`is_active = true`)
- Confirm role exists and is assigned correctly

### Module Not Showing in Menu

- Ensure user has at least one role assigned for that module
- Check if module is active
- Verify UserModuleRole records exist

## Migration from Legacy System

If migrating from the legacy `ms_user`, `ms_userrole`, `ms_role`, `ms_module` system:

```php
// Migration script example
$legacyRoles = DB::connection('legacy')
    ->table('gate.ms_userrole')
    ->get();

foreach ($legacyRoles as $legacyRole) {
    $user = User::where('legacy_userid', $legacyRole->userid)->first();
    $module = Module::where('code', $legacyRole->kodemodule)->first();
    $role = Role::where('name', $legacyRole->koderole)->first();
    $unitKerja = UnitKerja::where('kode', $legacyRole->kodeunit)->first();

    if ($user && $module && $role) {
        UserModuleRole::create([
            'user_id' => $user->id,
            'module_id' => $module->id,
            'role_id' => $role->id,
            'unit_kerja_id' => $unitKerja?->id,
            'granted_at' => now(),
        ]);
    }
}
```

## Support

For issues or questions, contact the development team or create an issue in the project repository.
