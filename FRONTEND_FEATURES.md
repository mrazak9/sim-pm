# Frontend Features - Admin Dashboard

## Overview

Halaman Admin Dashboard (`/admin`) menampilkan visualisasi data aktivitas pengguna sistem dengan 3 grafik interaktif dan fitur ganti role.

## URL

```
http://127.0.0.1:8000/admin
```

## Komponen

File: `resources/js/views/admin/AdminHome.vue`

## Fitur-Fitur

### 1. Summary Statistics Cards

Menampilkan 3 kartu statistik ringkasan di bagian atas:

#### Total Login (14 Hari)

- Icon: Users
- Warna: Blue
- Data: Total jumlah login dalam 14 hari terakhir
- Dihitung dari: Sum semua data login statistics

#### Waktu Login Terbanyak

- Icon: Clock
- Warna: Green
- Data: Rentang waktu dengan login terbanyak
- Dihitung dari: Data time distribution dengan count tertinggi
- Format: "06:00 - 10:00", "10:00 - 14:00", dll

#### Browser Terpopuler

- Icon: Globe
- Warna: Purple
- Data: Browser yang paling banyak digunakan
- Dihitung dari: Data browser statistics dengan count tertinggi
- Format: "Chrome (60.5%)"

### 2. Refresh Button

- Lokasi: Header kanan atas
- Fungsi: Refresh semua data grafik sekaligus
- State:
  - Normal: Icon refresh + text "Refresh"
  - Loading: Spinning icon + text "Memuat..."
  - Disabled saat loading
- Notifikasi: Toast success setelah refresh berhasil

### 3. Role Switcher

- Hanya muncul jika user memiliki role
- Dropdown menampilkan semua role user
- Badge menampilkan role aktif saat ini
- Notifikasi success/error setelah ganti role
- Responsive: Stack vertical di mobile

### 4. Grafik Login Statistics

**Tipe:** Line Chart (Area)
**Data:** Jumlah login per hari (14 hari terakhir)
**Fitur:**

- Loading spinner saat fetch data
- Empty state jika tidak ada data
- Tooltip menampilkan tanggal dan jumlah
- Responsive canvas
- Auto-fill missing dates dengan count 0

**Konfigurasi Chart:**

```javascript
{
  type: 'line',
  fill: true,
  tension: 0.4,
  borderColor: 'rgb(59, 130, 246)',
  backgroundColor: 'rgba(59, 130, 246, 0.1)'
}
```

### 5. Grafik Time Distribution

**Tipe:** Pie Chart
**Data:** Distribusi waktu login (5 rentang waktu)
**Fitur:**

- Loading spinner saat fetch data
- Empty state jika tidak ada data
- Tooltip menampilkan label, count, dan persentase
- Legend di bawah chart
- 5 warna berbeda untuk setiap rentang

**Rentang Waktu:**

1. 06:00 - 10:00 (Blue)
2. 10:00 - 14:00 (Green)
3. 14:00 - 18:00 (Orange)
4. 18:00 - 22:00 (Red)
5. Lainnya (Gray)

### 6. Grafik Browser Statistics

**Tipe:** Donut Chart (2 layer)
**Data:** Penggunaan browser dan versi
**Fitur:**

- Loading spinner saat fetch data
- Empty state jika tidak ada data
- 2 chart side-by-side (responsive)
- Tooltip dengan persentase

**Chart 1 - Browser (Inner):**

- Menampilkan brand browser
- Warna konsisten per browser
- Legend di bawah

**Chart 2 - Versi Browser (Outer):**

- Menampilkan detail versi
- Warna sesuai parent browser
- Font size legend lebih kecil (10px)
- Format: "Chrome 120.0.0"

## State Management

### Reactive Variables

```javascript
// Loading states
const loadingLoginStats = ref(true);
const loadingTimeDistribution = ref(true);
const loadingBrowserStats = ref(true);
const isRefreshing = ref(false);

// Data
const userRoles = ref([]);
const selectedRole = ref("");
const currentRole = ref("");

// Summary statistics
const totalLogins = ref(0);
const peakLoginTime = ref("-");
const mostUsedBrowser = ref("-");

// Chart instances
let loginChartInstance = null;
let timeChartInstance = null;
let browserChartInstance = null;
let browserVersionChartInstance = null;
```

## API Integration

### Endpoints Used

1. `GET /api/admin/login-statistics`
2. `GET /api/admin/login-time-distribution`
3. `GET /api/admin/browser-statistics`
4. `GET /api/admin/user-roles`
5. `POST /api/admin/change-role`

### Error Handling

- Try-catch untuk setiap API call
- Console.error untuk debugging
- Toast notification untuk user feedback
- Graceful degradation (empty state)

### Loading States

- Individual loading per chart
- Global loading untuk refresh
- Spinner animation
- Disabled state untuk buttons

## Lifecycle

### onMounted

```javascript
onMounted(async () => {
  await fetchUserRoles();
  await fetchLoginStatistics();
  await fetchLoginTimeDistribution();
  await fetchBrowserStatistics();
});
```

### Chart Cleanup

- Destroy chart instance sebelum re-render
- Prevent memory leaks
- Handle multiple renders

## Responsive Design

### Breakpoints

- Mobile: 1 column
- Tablet: 2 columns untuk charts
- Desktop: 2 columns + full width untuk browser chart

### Grid Layout

```css
grid-cols-1 lg:grid-cols-2
lg:col-span-2 /* untuk browser chart */
```

### Flex Wrapping

- Header: Stack button di mobile
- Role switcher: Stack vertical di mobile
- Summary cards: 1-3 columns responsive

## Styling

### Color Palette

- Primary: Blue (#3B82F6)
- Success: Green (#10B981)
- Warning: Orange (#F59E0B)
- Danger: Red (#EF4444)
- Gray: (#9CA3AF)
- Purple: (#8B5CF6)

### Shadows

- Cards: `shadow` (Tailwind default)
- Hover: `hover:shadow-lg`

### Spacing

- Container: `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`
- Vertical: `py-8`
- Gap: `gap-6` untuk grid

## Accessibility

### ARIA Labels

- Loading spinners: Implicit via animation
- Buttons: Text labels provided
- Charts: Canvas with fallback

### Keyboard Navigation

- Tab through interactive elements
- Enter/Space untuk buttons
- Arrow keys untuk select dropdown

### Screen Readers

- Semantic HTML
- Descriptive text
- Empty state messages

## Performance Optimization

### Chart.js Configuration

```javascript
{
  responsive: true,
  maintainAspectRatio: false,
  // ... other options
}
```

### Async Loading

- Parallel API calls dengan Promise.all
- Individual loading states
- Non-blocking UI updates

### Memory Management

- Destroy chart instances
- Clear refs on unmount
- Prevent memory leaks

## Browser Compatibility

### Supported Browsers

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

### Polyfills

- Chart.js handles canvas compatibility
- Vue 3 requires modern browsers
- No IE11 support

## Testing Checklist

### Visual Testing

- [ ] All charts render correctly
- [ ] Loading states show properly
- [ ] Empty states display when no data
- [ ] Colors match design
- [ ] Responsive on all screen sizes

### Functional Testing

- [ ] Data loads from API
- [ ] Refresh button works
- [ ] Role switcher works
- [ ] Charts update on data change
- [ ] Error handling works

### Performance Testing

- [ ] Page loads in < 3 seconds
- [ ] Charts render smoothly
- [ ] No memory leaks
- [ ] Smooth animations

### Accessibility Testing

- [ ] Keyboard navigation works
- [ ] Screen reader compatible
- [ ] Color contrast sufficient
- [ ] Focus indicators visible

## Common Issues & Solutions

### Charts Not Rendering

**Problem:** Canvas element not found
**Solution:** Use `nextTick()` before rendering

### Data Not Updating

**Problem:** Chart instance not destroyed
**Solution:** Call `destroy()` before re-render

### Memory Leaks

**Problem:** Chart instances not cleaned up
**Solution:** Store instances and destroy on unmount

### API Errors

**Problem:** 401 Unauthorized
**Solution:** Check authentication token

### Empty Charts

**Problem:** No data in database
**Solution:** Run seeder or show empty state

## Future Enhancements

### Planned Features

1. Date range picker untuk custom period
2. Export charts sebagai image/PDF
3. Real-time updates dengan WebSocket
4. Drill-down untuk detail data
5. Comparison dengan periode sebelumnya
6. Filter by unit kerja
7. Dark mode support
8. Chart animation options

### Performance Improvements

1. Lazy loading untuk charts
2. Virtual scrolling untuk large datasets
3. Caching API responses
4. Progressive loading
5. Service Worker untuk offline support

## Dependencies

### Required Packages

```json
{
  "chart.js": "^4.5.1",
  "axios": "^1.13.2",
  "sweetalert2": "^11.26.3",
  "vue": "^3.5.24"
}
```

### Chart.js Plugins

- All registerables (scales, elements, plugins)
- No additional plugins required

## Code Quality

### ESLint Rules

- Vue 3 composition API
- No unused variables
- Consistent naming

### Best Practices

- Composition API over Options API
- Async/await over promises
- Destructuring for cleaner code
- Single responsibility functions

## Documentation

### Inline Comments

- Complex logic explained
- API response structure documented
- Chart configuration explained

### JSDoc

- Function parameters documented
- Return types specified
- Examples provided

## Deployment

### Build Command

```bash
npm run build
```

### Production Optimizations

- Minification enabled
- Tree shaking
- Code splitting
- Asset optimization

### Environment Variables

- API base URL configurable
- Debug mode toggle
- Feature flags

## Support

### Debug Mode

Enable in browser console:

```javascript
localStorage.setItem("debug", "true");
```

### Logging

- Console.log for development
- Console.error for errors
- Network tab for API calls

### Troubleshooting

1. Check browser console
2. Verify API responses
3. Check network tab
4. Clear cache and reload
5. Check authentication
