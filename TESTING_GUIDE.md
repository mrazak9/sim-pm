# Testing Guide - Borang Akreditasi Refactor

**Version:** 1.0  
**Date:** December 29, 2025  
**Status:** Ready for Testing

---

## 📋 Overview

Panduan lengkap untuk testing aplikasi Borang Akreditasi setelah refactor.

---

## 🎯 Testing Objectives

- ✅ Verify all features working correctly
- ✅ Ensure data integrity
- ✅ Validate user experience
- ✅ Check performance
- ✅ Confirm browser compatibility
- ✅ Test mobile responsiveness
- ✅ Verify accessibility

---

## 🧪 Test Scenarios

### 1. End-to-End: Pengisian Borang Lengkap

**Objective:** Test complete workflow from opening form to saving data

**Steps:**

1. Navigate to `/mutu/akreditasi-old/list`
2. Click "Isi Borang" for a unit
3. Verify redirect to `/mutu/akreditasi-old/borang/{periodebanpt}/{kodeunit}/{kodebanpt}`
4. Verify header displays correct info (periode, edisi, unit)
5. Verify accordion displays structure
6. Click on a butir in accordion
7. Verify form loads for selected butir
8. Fill form based on tipejwbn:
   - **TB:** Enter text in textareas
   - **RB:** Select radio option
   - **IT:** Add rows and fill table
   - **NA:** Verify read-only display
9. Click "Simpan" button
10. Verify success message
11. Verify status badge updates (empty → partial/filled)
12. Click "Next" button
13. Verify navigation to next butir
14. Repeat steps 8-12 for multiple butir

**Expected Results:**

- ✅ All navigation works smoothly
- ✅ Forms render correctly
- ✅ Data saves successfully
- ✅ Status updates correctly
- ✅ No console errors

---

### 2. End-to-End: Copy Borang

**Objective:** Test copying data from previous periode

**Steps:**

1. Open borang form
2. Click "Copy Borang" button in header
3. Verify CopyBorangDialog opens
4. Verify previous periodes list displays
5. Select a periode from dropdown
6. Click "Copy Data" button
7. Verify loading state shows
8. Wait for operation to complete
9. Verify success message
10. Verify status badges update
11. Click on a butir
12. Verify data is copied

**Expected Results:**

- ✅ Dialog opens correctly
- ✅ Periode list displays
- ✅ Copy operation works
- ✅ Data copied successfully
- ✅ Status updates correctly
- ✅ No data loss

---

### 3. End-to-End: Delete Data

**Objective:** Test deleting individual butir data

**Steps:**

1. Open borang form
2. Select a butir with data
3. Verify form displays existing data
4. Click "Hapus" button
5. Verify confirmation dialog appears
6. Click "Hapus" in dialog
7. Verify loading state shows
8. Wait for operation to complete
9. Verify success message
10. Verify form clears
11. Verify status badge updates (filled → empty)

**Expected Results:**

- ✅ Confirmation required
- ✅ Delete operation works
- ✅ Data deleted successfully
- ✅ Form clears
- ✅ Status updates correctly

---

### 4. End-to-End: Delete All

**Objective:** Test deleting all borang data

**Steps:**

1. Open borang form with existing data
2. Click "Hapus Semua" button in header
3. Verify ConfirmDialog opens
4. Verify warning message displays
5. Click "Hapus Semua" button
6. Verify loading state shows
7. Wait for operation to complete
8. Verify success message
9. Verify all status badges update to empty
10. Click on various butir
11. Verify all forms are empty

**Expected Results:**

- ✅ Confirmation required
- ✅ Delete all operation works
- ✅ All data deleted
- ✅ All status badges empty
- ✅ No data remains

---

### 5. Form Type Testing

#### 5.1 TB (Text Box) Testing

**Steps:**

1. Select butir with tipejwbn = 'TB'
2. Verify textareas render for all active columns
3. Verify labels display correctly
4. Enter text in textareas
5. Click "Simpan"
6. Verify data saves
7. Refresh page
8. Verify data persists

**Expected Results:**

- ✅ Textareas render correctly
- ✅ Labels display
- ✅ Input works
- ✅ Data saves
- ✅ Data persists

#### 5.2 RB (Radio Button) Testing

**Steps:**

1. Select butir with tipejwbn = 'RB'
2. Verify radio options render
3. Verify options from pulled data display
4. Click on a radio option
5. Verify selection works
6. Click "Simpan"
7. Verify data saves
8. Refresh page
9. Verify selection persists

**Expected Results:**

- ✅ Radio options render
- ✅ Options display correctly
- ✅ Selection works
- ✅ Only one can be selected
- ✅ Data saves
- ✅ Selection persists

#### 5.3 IT (Input Table) Testing

**Steps:**

1. Select butir with tipejwbn = 'IT'
2. Verify table renders with correct columns
3. Click "Tambah Baris"
4. Verify new row added
5. Enter data in table cells
6. Add multiple rows
7. Click delete button on a row
8. Verify row removed
9. Click "Simpan"
10. Verify data saves
11. Refresh page
12. Verify table data persists

**Expected Results:**

- ✅ Table renders correctly
- ✅ Add row works
- ✅ Remove row works
- ✅ Input in cells works
- ✅ Data saves as JSON
- ✅ Data persists

#### 5.4 NA (No Answer) Testing

**Steps:**

1. Select butir with tipejwbn = 'NA'
2. Verify read-only message displays
3. Verify data displays (if any)
4. Verify no input fields
5. Verify no save/delete buttons

**Expected Results:**

- ✅ Read-only message shows
- ✅ Data displays correctly
- ✅ No input fields
- ✅ No action buttons

---

### 6. Navigation Testing

**Steps:**

1. Open borang form
2. Select first butir
3. Click "Next" button
4. Verify navigation to next butir
5. Click "Previous" button
6. Verify navigation to previous butir
7. Press Arrow Right key
8. Verify navigation to next butir
9. Press Arrow Left key
10. Verify navigation to previous butir
11. Navigate to last butir
12. Verify "Next" button disabled
13. Navigate to first butir
14. Verify "Previous" button disabled

**Expected Results:**

- ✅ Next/Previous buttons work
- ✅ Keyboard shortcuts work
- ✅ Buttons disabled at boundaries
- ✅ Progress indicator updates
- ✅ Progress bar updates

---

### 7. Accordion Testing

**Steps:**

1. Open borang form
2. Verify accordion displays structure
3. Click on level 1 item
4. Verify children expand
5. Click again
6. Verify children collapse
7. Click on level 2 item
8. Verify level 3 children expand
9. Verify parent auto-expands
10. Click on a butir
11. Verify butir selected
12. Verify form loads
13. Verify selected butir highlighted

**Expected Results:**

- ✅ Accordion renders structure
- ✅ Expand/collapse works
- ✅ Auto-expand parents works
- ✅ Selection works
- ✅ Highlighting works
- ✅ Smooth animations

---

### 8. Status Badge Testing

**Steps:**

1. Open borang form
2. Verify status badges display
3. Select empty butir
4. Verify badge shows "Kosong" (gray)
5. Fill and save form
6. Verify badge updates to "Lengkap" (green)
7. Delete some data
8. Save form
9. Verify badge shows "Sebagian" (yellow)

**Expected Results:**

- ✅ Badges display correctly
- ✅ Colors correct (gray/yellow/green)
- ✅ Text correct (Kosong/Sebagian/Lengkap)
- ✅ Updates after save/delete

---

### 9. Validation Testing

**Steps:**

1. Select butir with required fields
2. Leave required field empty
3. Click "Simpan"
4. Verify validation error displays
5. Verify form not saved
6. Fill required field
7. Click "Simpan"
8. Verify data saves successfully

**Expected Results:**

- ✅ Validation works
- ✅ Error messages display
- ✅ Form not saved when invalid
- ✅ Form saves when valid

---

### 10. Error Handling Testing

**Steps:**

1. Disconnect network
2. Try to save form
3. Verify error message displays
4. Reconnect network
5. Try again
6. Verify operation succeeds
7. Test with invalid data
8. Verify error handling
9. Test with server error (500)
10. Verify error message displays

**Expected Results:**

- ✅ Network errors caught
- ✅ Error messages display
- ✅ User can retry
- ✅ No app crash

---

## 🚀 Performance Testing

### Metrics to Measure

1. **API Response Time**

   - Structure endpoint: < 500ms
   - Form data endpoint: < 300ms
   - Save endpoint: < 2s
   - Delete endpoint: < 1s

2. **Component Render Time**

   - Initial load: < 3s
   - Accordion render: < 1s
   - Form render: < 500ms
   - Navigation: < 200ms

3. **Memory Usage**
   - No memory leaks
   - Stable memory usage
   - Proper cleanup on unmount

### Performance Testing Steps

1. Open browser DevTools
2. Go to Performance tab
3. Start recording
4. Perform user actions
5. Stop recording
6. Analyze results
7. Check for bottlenecks
8. Optimize if needed

---

## 🌐 Browser Compatibility Testing

### Browsers to Test

- ✅ Chrome (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ✅ Mobile Chrome
- ✅ Mobile Safari

### Test Cases per Browser

1. Form rendering
2. Input functionality
3. Navigation
4. Dialogs
5. Animations
6. Responsive design

---

## 📱 Mobile Responsiveness Testing

### Devices to Test

- iPhone 12/13/14 (iOS)
- iPad (iOS)
- Samsung Galaxy (Android)
- Android tablets

### Test Cases

1. **Layout**

   - Accordion stacks on mobile
   - Form full width
   - Buttons accessible
   - Text readable

2. **Touch Interactions**

   - Tap to select butir
   - Tap to expand/collapse
   - Swipe to navigate (optional)
   - Touch input works

3. **Orientation**
   - Portrait mode works
   - Landscape mode works
   - Layout adjusts

---

## ♿ Accessibility Testing

### WCAG 2.1 Level AA Compliance

1. **Keyboard Navigation**

   - Tab through all interactive elements
   - Enter to activate buttons
   - Arrow keys for navigation
   - Escape to close dialogs

2. **Screen Reader**

   - Test with NVDA (Windows)
   - Test with VoiceOver (Mac/iOS)
   - Verify labels read correctly
   - Verify form fields announced

3. **Color Contrast**

   - Text contrast ratio ≥ 4.5:1
   - UI elements contrast ratio ≥ 3:1
   - Status badges readable

4. **Form Accessibility**
   - Labels associated with inputs
   - Error messages announced
   - Required fields indicated
   - Help text available

---

## 📊 Test Results Template

```markdown
## Test Session

**Date:** [Date]
**Tester:** [Name]
**Browser:** [Browser + Version]
**Device:** [Device]

### Test Results

| Test Case             | Status  | Notes |
| --------------------- | ------- | ----- |
| E2E: Pengisian Borang | ✅ Pass | -     |
| E2E: Copy Borang      | ✅ Pass | -     |
| E2E: Delete Data      | ✅ Pass | -     |
| E2E: Delete All       | ✅ Pass | -     |
| Form Type: TB         | ✅ Pass | -     |
| Form Type: RB         | ✅ Pass | -     |
| Form Type: IT         | ✅ Pass | -     |
| Form Type: NA         | ✅ Pass | -     |
| Navigation            | ✅ Pass | -     |
| Accordion             | ✅ Pass | -     |
| Status Badge          | ✅ Pass | -     |
| Validation            | ✅ Pass | -     |
| Error Handling        | ✅ Pass | -     |

### Issues Found

1. [Issue description]
2. [Issue description]

### Performance Metrics

- API Response: [time]
- Component Render: [time]
- Memory Usage: [MB]

### Recommendations

1. [Recommendation]
2. [Recommendation]
```

---

## 🐛 Bug Report Template

```markdown
## Bug Report

**Title:** [Short description]
**Severity:** Critical / High / Medium / Low
**Date:** [Date]
**Reporter:** [Name]

### Environment

- Browser: [Browser + Version]
- Device: [Device]
- OS: [Operating System]

### Steps to Reproduce

1. [Step 1]
2. [Step 2]
3. [Step 3]

### Expected Behavior

[What should happen]

### Actual Behavior

[What actually happens]

### Screenshots

[Attach screenshots if applicable]

### Console Errors
```

[Paste console errors]

```

### Additional Notes

[Any additional information]
```

---

## ✅ Testing Checklist

### Pre-Testing

- [ ] Development environment setup
- [ ] Test data prepared
- [ ] Browser DevTools ready
- [ ] Screen recording tool ready (optional)

### Functional Testing

- [ ] All E2E scenarios tested
- [ ] All form types tested
- [ ] Navigation tested
- [ ] Accordion tested
- [ ] Status badges tested
- [ ] Validation tested
- [ ] Error handling tested

### Performance Testing

- [ ] API response times measured
- [ ] Component render times measured
- [ ] Memory usage checked
- [ ] No memory leaks found

### Compatibility Testing

- [ ] Chrome tested
- [ ] Firefox tested
- [ ] Safari tested
- [ ] Edge tested
- [ ] Mobile browsers tested

### Responsiveness Testing

- [ ] iPhone tested
- [ ] iPad tested
- [ ] Android phone tested
- [ ] Android tablet tested
- [ ] Portrait mode tested
- [ ] Landscape mode tested

### Accessibility Testing

- [ ] Keyboard navigation tested
- [ ] Screen reader tested
- [ ] Color contrast checked
- [ ] Form accessibility verified

### Documentation

- [ ] Test results documented
- [ ] Bugs reported
- [ ] Recommendations provided

---

## 📞 Support

For questions or issues during testing:

- Check documentation in `refactor_input_borang/` folder
- Review implementation summaries
- Contact development team

---

**Last Updated:** December 29, 2025  
**Version:** 1.0
