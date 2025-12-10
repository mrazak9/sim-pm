# Settings Image Upload Feature

## Overview

Fitur upload gambar untuk logo, logo dark mode, dan favicon di halaman Settings.

## Features

### 1. Logo Upload

- **Field**: Logo Aplikasi
- **Format**: PNG, JPG, SVG
- **Max Size**: 2MB
- **Recommended**: 200x200px
- **Preview**: Menampilkan preview sebelum upload
- **Actions**: Pilih File, Hapus

### 2. Logo Dark Mode Upload

- **Field**: Logo Dark Mode (Opsional)
- **Format**: PNG, JPG, SVG
- **Max Size**: 2MB
- **Recommended**: 200x200px
- **Preview**: Menampilkan preview dengan background dark
- **Actions**: Pilih File, Hapus

### 3. Favicon Upload

- **Field**: Favicon
- **Format**: ICO, PNG
- **Max Size**: 2MB
- **Recommended**: 32x32px atau 64x64px
- **Preview**: Menampilkan preview ukuran kecil
- **Actions**: Pilih File, Hapus

## Technical Implementation

### Frontend (Vue)

**File**: `resources/js/views/settings/SettingsList.vue`

**Features**:

- File input dengan ref untuk trigger click
- Preview image sebelum upload
- Validasi ukuran file (max 2MB)
- Upload ke server saat save
- Remove image functionality

**Key Functions**:

```javascript
handleLogoUpload(event); // Handle logo file selection
handleLogoDarkUpload(event); // Handle logo dark file selection
handleFaviconUpload(event); // Handle favicon file selection
removeLogo(); // Remove logo
removeLogoDark(); // Remove logo dark
removeFavicon(); // Remove favicon
uploadImage(file, key); // Upload image to server
```

### Backend (Laravel)

**Controller**: `app/Http/Controllers/Api/SettingController.php`

**New Method**: `uploadImage(Request $request)`

**Validation**:

- File required
- Must be image
- Allowed types: jpeg, png, jpg, gif, svg, ico
- Max size: 2048KB (2MB)
- Key must be: logo, logo_dark, or favicon

**Process**:

1. Validate request
2. Create directory if not exists (`storage/app/public/settings`)
3. Generate unique filename with timestamp
4. Store file
5. Delete old file if exists
6. Return public path

**Storage Path**:

- Physical: `storage/app/public/settings/`
- Public URL: `/storage/settings/`

### API Endpoint

**POST** `/api/settings/upload-image`

**Headers**:

```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body**:

```
file: (binary)
key: "logo" | "logo_dark" | "favicon"
```

**Response Success** (200):

```json
{
  "success": true,
  "path": "/storage/settings/logo_1234567890.png",
  "message": "Image uploaded successfully"
}
```

**Response Error** (422):

```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "file": ["The file must be an image."]
  }
}
```

## Usage Flow

1. **User selects image**

   - Click "Pilih File" button
   - Select image from file system
   - Preview appears immediately

2. **User saves settings**

   - Click "Simpan Perubahan"
   - Images uploaded first (if any)
   - Settings saved with image paths
   - Page reloads to show updated images

3. **User removes image**
   - Click "Hapus" button
   - Preview removed
   - Setting value set to null
   - On save, old file deleted from server

## File Structure

```
storage/
  app/
    public/
      settings/
        logo_1234567890.png
        logo_dark_1234567890.png
        favicon_1234567890.ico

public/
  storage/ -> ../storage/app/public (symlink)
```

## Security Considerations

1. **File Validation**

   - Type checking (image only)
   - Size limit (2MB)
   - Extension whitelist

2. **Authentication**

   - Requires auth:sanctum middleware
   - Only authenticated users can upload

3. **File Storage**
   - Stored outside public root
   - Accessed via symlink
   - Old files automatically deleted

## Troubleshooting

### Upload fails with 500 error

- Check storage permissions: `chmod -R 775 storage`
- Ensure storage link exists: `php artisan storage:link`
- Check disk space

### Image not displaying

- Verify storage link: `ls -la public/storage`
- Check file exists: `ls storage/app/public/settings/`
- Check file permissions

### File too large error

- Check php.ini settings:
  - `upload_max_filesize = 2M`
  - `post_max_size = 2M`
- Restart web server after changes

## Future Enhancements

1. Image cropping/resizing
2. Multiple image formats support
3. CDN integration
4. Image optimization
5. Drag & drop upload
6. Bulk upload
7. Image gallery/library
