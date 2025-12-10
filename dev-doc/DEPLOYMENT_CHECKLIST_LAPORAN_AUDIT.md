# ✅ Deployment Checklist - Laporan Audit Internal

## 📋 Pre-Deployment Checklist

### Database

- [ ] Pastikan tabel `mutu.au_laporanaudit` sudah ada
- [ ] Pastikan tabel `mutu.au_pelaksanaan` sudah ada
- [ ] Pastikan tabel `mutu.au_jadwalaudit` sudah ada
- [ ] Pastikan tabel `mutu.au_checklist` sudah ada
- [ ] Pastikan tabel `mutu.au_saranaudit` sudah ada
- [ ] Pastikan tabel `mutu.au_temuanaudit` sudah ada
- [ ] Pastikan tabel detail temuan sudah ada (au_uraian, au_akarpenyebab, dll)
- [ ] Pastikan tabel `mutu.au_periodeaudit` sudah ada
- [ ] Pastikan tabel `mutu.ms_unit` sudah ada
- [ ] Pastikan ada data periode audit dengan `isaktif = 'Y'`
- [ ] Pastikan ada data unit kerja

### Backend Files

- [ ] All Models created (15 files)
- [ ] All Repositories created (6 files)
- [ ] All Services created (6 files)
- [ ] All Controllers created (6 files)
- [ ] All Requests created (12 files)
- [ ] All Resources created (6 files)
- [ ] Routes registered in `routes/api.php`

### Frontend Files

- [ ] List component created
- [ ] Form component created
- [ ] Detail component created
- [ ] All tab components created (5 files)
- [ ] Routes registered in `router/index.js`
- [ ] Menu added in `Sidebar.vue`

### Dependencies

- [ ] Laravel installed
- [ ] Vue 3 installed
- [ ] Axios installed
- [ ] SweetAlert2 installed
- [ ] Vue Router installed

## 🧪 Testing Checklist

### Unit Testing

- [ ] Test Repository methods
- [ ] Test Service methods
- [ ] Test Controller methods
- [ ] Test Request validation
- [ ] Test Resource transformation

### Integration Testing

- [ ] Test create laporan
- [ ] Test auto-generate kodelap
- [ ] Test auto-create record
- [ ] Test validasi periode aktif
- [ ] Test CRUD Tab 1 (Daftar Hadir)
- [ ] Test CRUD Tab 2 (Perencanaan)
- [ ] Test CRUD Tab 3 (Checklist)
- [ ] Test CRUD Tab 4 (Temuan Positif)
- [ ] Test CRUD Tab 5 (Temuan Audit)
- [ ] Test cascade delete
- [ ] Test audit trail

### Frontend Testing

- [ ] Test list dengan filter
- [ ] Test pagination
- [ ] Test create form
- [ ] Test tab switching
- [ ] Test inline editing
- [ ] Test delete confirmation
- [ ] Test error handling
- [ ] Test loading states
- [ ] Test responsive design

### API Testing

- [ ] Test all GET endpoints
- [ ] Test all POST endpoints
- [ ] Test all PUT endpoints
- [ ] Test all DELETE endpoints
- [ ] Test error responses
- [ ] Test validation errors

## 🔒 Security Checklist

- [ ] Authentication middleware applied
- [ ] Authorization checks implemented
- [ ] Input validation on all endpoints
- [ ] SQL injection prevention (using Eloquent)
- [ ] XSS prevention (Vue escaping)
- [ ] CSRF protection enabled
- [ ] Rate limiting configured
- [ ] Audit trail logging

## 🚀 Deployment Steps

### 1. Backend Deployment

```bash
# Pull latest code
git pull origin main

# Install dependencies
composer install --optimize-autoloader --no-dev

# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. Frontend Deployment

```bash
# Install dependencies
npm install

# Build for production
npm run build

# Or if using Vite
npm run build
```

### 3. Database Migration (if needed)

```bash
# Run migrations
php artisan migrate

# Seed data (if needed)
php artisan db:seed
```

### 4. Permissions

```bash
# Set proper permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
```

### 5. Web Server Configuration

- [ ] Configure Nginx/Apache
- [ ] Set document root to `public/`
- [ ] Enable HTTPS
- [ ] Configure PHP-FPM
- [ ] Set proper file permissions

## 📊 Post-Deployment Checklist

### Smoke Testing

- [ ] Can access login page
- [ ] Can login successfully
- [ ] Can access Laporan Audit menu
- [ ] Can view list laporan
- [ ] Can create new laporan
- [ ] Can input data in all tabs
- [ ] Can edit data
- [ ] Can delete data
- [ ] Can view detail
- [ ] No console errors
- [ ] No API errors

### Performance Testing

- [ ] Page load time < 3 seconds
- [ ] API response time < 1 second
- [ ] No memory leaks
- [ ] Database queries optimized
- [ ] Assets minified and compressed

### Monitoring

- [ ] Setup error logging
- [ ] Setup performance monitoring
- [ ] Setup uptime monitoring
- [ ] Setup database monitoring
- [ ] Setup backup schedule

## 🐛 Troubleshooting

### Common Issues

#### "Periode audit tidak aktif"

**Solution**:

```sql
UPDATE mutu.au_periodeaudit
SET isaktif = 'Y'
WHERE periodeaudit = '20241';
```

#### "Table not found"

**Solution**: Check database connection and schema name in `.env`

#### "Route not found"

**Solution**:

```bash
php artisan route:clear
php artisan route:cache
```

#### "Component not found"

**Solution**:

```bash
npm run build
```

#### "CORS Error"

**Solution**: Check `config/cors.php` configuration

## 📝 Rollback Plan

### If deployment fails:

1. **Revert Code**

```bash
git revert HEAD
git push origin main
```

2. **Restore Database** (if migration was run)

```bash
php artisan migrate:rollback
```

3. **Clear Cache**

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

4. **Rebuild Frontend**

```bash
npm run build
```

## 📞 Support Contacts

- **Developer**: [Your Name]
- **Database Admin**: [DBA Name]
- **System Admin**: [SysAdmin Name]
- **Project Manager**: [PM Name]

## 📚 Documentation Links

- [CRUD_LAPORAN_AUDIT_INTERNAL.md](./CRUD_LAPORAN_AUDIT_INTERNAL.md)
- [LAPORAN_AUDIT_FINAL_SUMMARY.md](./LAPORAN_AUDIT_FINAL_SUMMARY.md)
- [QUICK_REFERENCE_LAPORAN_AUDIT.md](./QUICK_REFERENCE_LAPORAN_AUDIT.md)

## ✅ Sign-Off

- [ ] Developer tested and approved
- [ ] QA tested and approved
- [ ] Project Manager approved
- [ ] Client/User approved
- [ ] Production deployment completed
- [ ] Post-deployment testing completed
- [ ] Documentation updated
- [ ] Team notified

---

**Deployment Date**: ********\_********

**Deployed By**: ********\_********

**Approved By**: ********\_********

**Notes**: ********\_********
