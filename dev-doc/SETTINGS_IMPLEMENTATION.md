# Settings Implementation Guide

## Overview

Implementasi logo, favicon, dan settings lainnya ke dalam aplikasi secara dinamis.

## Features Implemented

### 1. Dynamic Favicon

- Favicon diambil dari settings database
- Fallback ke `favicon.ico` default jika tidak ada
- Auto-update saat settings disimpan

### 2. Dynamic Logo

- Logo ditampilkan di Sidebar
- Support logo berbeda untuk light/dark mode
- Auto-switch berdasarkan theme aktif
- Fallback ke text jika logo tidak ada

### 3. Dynamic App Name

- App name dari settings
- Ditampilkan di:
  - Browser title (`<title>`)
  - Sidebar header
  - Tooltip saat sidebar collapsed

### 4. Dynamic Primary Color

- Warna utama aplikasi dari settings
- Tersedia di `window.appSettings.primaryColor`

## Implementation Details

### Backend (Laravel)

**File**: `resources/views/app.blade.php`

```blade
<title>{{ setting('app_name', config('app.name')) }}</title>

<!-- Favicon -->
@if(setting('favicon'))
    <link rel="icon" type="image/x-icon" href="{{ asset(setting('favicon')) }}">
@else
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
@endif

<!-- App Settings -->
<script>
    window.appSettings = {
        name: @json(setting('app_name')),
        logo: @json(setting('logo')),
        logoDark: @json(setting('logo_dark')),
        favicon: @json(setting('favicon')),
        primaryColor: @json(setting('primary_color')),
    };
</script>
```

**Helper Function**: `setting($key, $default = null)`

- Mengambil setting dari database dengan caching
- Fallback ke default value jika tidak ada

### Frontend (Vue)

#### 1. Sidebar Component

**File**: `resources/js/components/layout/Sidebar.vue`

**Features**:

- Display logo image atau text
- Auto-switch logo berdasarkan dark mode
- Responsive sizing (full logo saat expanded, icon saat collapsed)
- Listen to settings-updated event

**Key Code**:

```vue
<script setup>
// App settings from window
const appName = computed(() => window.appSettings?.name || "SIM-PM");
const logo = computed(() => window.appSettings?.logo);
const logoDark = computed(() => window.appSettings?.logoDark);

// Detect dark mode
const isDarkMode = ref(false);
const checkDarkMode = () => {
  isDarkMode.value = document.documentElement.classList.contains("dark");
};

// Current logo based on theme
const currentLogo = computed(() => {
  if (isDarkMode.value && logoDark.value) {
    return logoDark.value;
  }
  return logo.value;
});

// Listen for settings updates
window.addEventListener("settings-updated", () => {
  checkDarkMode();
});
</script>

<template>
  <img v-if="currentLogo" :src="currentLogo" :alt="appName" />
  <div v-else>{{ appName }}</div>
</template>
```

#### 2. Settings Page

**File**: `resources/js/views/settings/SettingsList.vue`

**After Save**:

1. Upload images (if any)
2. Save all settings to database
3. Update `window.appSettings`
4. Update page title
5. Update favicon link
6. Dispatch `settings-updated` event

**Key Code**:

```javascript
// Update window.appSettings for immediate effect
window.appSettings = {
  name: settings.value.app_name,
  logo: settings.value.logo,
  logoDark: settings.value.logo_dark,
  favicon: settings.value.favicon,
  primaryColor: settings.value.primary_color,
};

// Update page title
document.title = settings.value.app_name || "SIM-PM";

// Update favicon
if (settings.value.favicon) {
  const link =
    document.querySelector("link[rel*='icon']") ||
    document.createElement("link");
  link.type = "image/x-icon";
  link.rel = "icon";
  link.href = settings.value.favicon;
  document.getElementsByTagName("head")[0].appendChild(link);
}

// Trigger event
window.dispatchEvent(
  new CustomEvent("settings-updated", {
    detail: window.appSettings,
  })
);
```

#### 3. Settings Composable

**File**: `resources/js/composables/useSettings.js`

**Purpose**: Centralized settings management

**Usage**:

```javascript
import { useSettings } from "@/composables/useSettings";

const { appName, logo, logoDark, favicon, primaryColor } = useSettings();
```

## Data Flow

```
1. Page Load
   ├─ Laravel loads settings from DB
   ├─ Injects into window.appSettings
   └─ Vue components read from window.appSettings

2. Settings Update
   ├─ User uploads images
   ├─ Images saved to storage
   ├─ Settings saved to database
   ├─ window.appSettings updated
   ├─ Page title updated
   ├─ Favicon updated
   └─ Event dispatched → Components re-render
```

## Settings Structure

```javascript
window.appSettings = {
  name: "SIM-PM", // App name
  logo: "/storage/settings/logo_xxx.png", // Logo path
  logoDark: "/storage/settings/logo_dark_xxx.png", // Dark logo path
  favicon: "/storage/settings/favicon_xxx.ico", // Favicon path
  primaryColor: "#3B82F6", // Primary color hex
};
```

## Usage Examples

### Get App Name

```javascript
// In component
const appName = computed(() => window.appSettings?.name || "SIM-PM");

// In template
<h1>{{ appName }}</h1>;
```

### Get Logo

```javascript
// In component
const logo = computed(() => window.appSettings?.logo);

// In template
<img v-if="logo" :src="logo" alt="Logo" />
```

### Get Logo Based on Theme

```javascript
const isDarkMode = ref(false);
const currentLogo = computed(() => {
  if (isDarkMode.value && window.appSettings?.logoDark) {
    return window.appSettings.logoDark;
  }
  return window.appSettings?.logo;
});
```

### Listen to Settings Changes

```javascript
onMounted(() => {
  window.addEventListener("settings-updated", (event) => {
    console.log("Settings updated:", event.detail);
    // Re-fetch or update component data
  });
});
```

## Fallback Strategy

### Logo

1. Try to load logo from settings
2. If dark mode, try logo_dark
3. If no logo, show app name text
4. If collapsed sidebar, show first letter

### Favicon

1. Try to load favicon from settings
2. If not found, use default `favicon.ico`

### App Name

1. Try to load from settings
2. Fallback to Laravel config `app.name`
3. Final fallback to 'SIM-PM'

## Browser Compatibility

- ✅ Chrome/Edge (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Mobile browsers

## Performance Considerations

1. **Caching**: Settings cached for 1 hour in Laravel
2. **Image Optimization**: Recommend optimized images
3. **Lazy Loading**: Images loaded on demand
4. **Event Debouncing**: Settings update event not debounced (instant)

## Testing Checklist

- [ ] Upload logo → Logo appears in sidebar
- [ ] Upload logo dark → Logo switches in dark mode
- [ ] Upload favicon → Favicon appears in browser tab
- [ ] Change app name → Title updates everywhere
- [ ] Save settings → Changes apply immediately
- [ ] Refresh page → Settings persist
- [ ] Collapse sidebar → Logo scales correctly
- [ ] Switch theme → Logo switches (if logo_dark exists)
- [ ] Remove logo → Fallback to text
- [ ] Large image → Validation error (max 2MB)

## Troubleshooting

### Logo not showing

1. Check if file uploaded successfully
2. Check storage link: `php artisan storage:link`
3. Check file permissions
4. Check browser console for errors
5. Verify path in database

### Favicon not updating

1. Clear browser cache (Ctrl+F5)
2. Check if file exists in storage
3. Verify path in settings
4. Try different browser

### Settings not persisting

1. Check database connection
2. Verify settings table exists
3. Check cache driver
4. Clear application cache: `php artisan cache:clear`

### Dark mode logo not switching

1. Verify logo_dark uploaded
2. Check dark mode detection
3. Verify computed property logic
4. Check browser console

## Future Enhancements

1. Logo animation on load
2. Multiple logo sizes (responsive)
3. Logo position customization
4. Animated favicon
5. Theme color customization
6. Font customization
7. Layout customization
