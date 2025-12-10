# Z-Index Hierarchy - SIM-PM

## Overview

Dokumentasi z-index untuk memastikan layering yang benar pada UI components.

## Z-Index Levels

### Level 1: Base Content (z-0 to z-10)

- Default content: `z-0` (no z-index)
- Dropdowns: `z-10`
- Tooltips: `z-10`

### Level 2: Sticky Elements (z-999)

- **Header/Topbar**: `z-999`
  - File: `resources/js/components/layout/Header.vue`
  - Sticky top navigation bar

### Level 3: Sidebar (z-9999)

- **Sidebar**: `z-9999`
  - File: `resources/js/components/layout/Sidebar.vue`
  - Fixed left sidebar navigation

### Level 4: Modals & Overlays (z-[9999])

- **Modal Overlays**: `z-[9999]`
  - Form modals
  - Detail modals
  - Confirmation dialogs
  - File: `resources/js/views/audit/AuPenugasanForm.vue`
  - File: `resources/js/views/audit/AuPenugasanDetail.vue`
  - File: `resources/js/views/settings/SettingsList.vue` (if has modals)

### Level 5: Notifications & Alerts (z-[10000])

- Toast notifications
- Alert messages
- Loading overlays

## Component Z-Index Reference

| Component     | Z-Index | File                   |
| ------------- | ------- | ---------------------- |
| Base Content  | 0       | -                      |
| Dropdowns     | 10      | Various                |
| Header/Topbar | 999     | Header.vue             |
| Sidebar       | 9999    | Sidebar.vue            |
| Modals        | 9999    | *Form.vue, *Detail.vue |
| Notifications | 10000   | (Future)               |

## Rules

1. **Never use z-index higher than 10000** unless absolutely necessary
2. **Modals must be >= Sidebar z-index** to appear on top
3. **Sticky headers inside modals** should use relative z-index (z-10)
4. **Use Tailwind arbitrary values** `z-[9999]` for custom z-index

## Common Issues

### Modal Hidden Behind Header

**Problem**: Modal z-index < Header z-index
**Solution**: Set modal z-index to `z-[9999]` or higher

### Dropdown Hidden Behind Modal

**Problem**: Dropdown inside modal has low z-index
**Solution**: Set dropdown z-index relative to modal (z-10 or higher)

### Sticky Header Not Working in Modal

**Problem**: Sticky header z-index too low
**Solution**: Use `sticky top-0 z-10` for sticky headers inside modals

## Testing Checklist

- [ ] Modal appears above header
- [ ] Modal appears above sidebar
- [ ] Sticky header in modal stays on top when scrolling
- [ ] Dropdowns in modal appear correctly
- [ ] Multiple modals stack correctly
- [ ] Mobile menu appears correctly

## Updates

When adding new components with z-index:

1. Check this document for appropriate level
2. Test with existing components
3. Update this document if adding new level
4. Ensure no conflicts with existing components
