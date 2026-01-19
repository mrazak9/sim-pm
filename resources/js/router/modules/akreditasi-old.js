/**
 * Borang Akreditasi Old - Router Module
 * 
 * Routes untuk Borang Akreditasi Old (sistem akreditasi lama)
 * Termasuk dashboard, list data, form, dan mapping management
 */

export default [
  {
    path: '/mutu/akreditasi-old',
    meta: {
      title: 'Akreditasi Old',
      requiresAuth: true,
    },
    children: [
      // Dashboard
      {
        path: '',
        name: 'akreditasi-old-dashboard',
        component: () => import('@/views/akreditasi_old/BorangOldDashboard.vue'),
        meta: {
          title: 'Dashboard - Akreditasi Old',
          breadcrumb: 'Dashboard',
        },
      },
      // Periode Management
      {
        path: 'periode',
        name: 'akreditasi-old-periode',
        component: () => import('@/views/akreditasi_old/PeriodeBANPTList.vue'),
        meta: {
          title: 'Periode BANPT - Akreditasi Old',
          breadcrumb: 'Periode BANPT',
        },
      },
      // Periode Form (Create/Edit)
      {
        path: 'periode/form',
        name: 'akreditasi-old-periode-create',
        component: () => import('@/views/akreditasi_old/PeriodeBANPTForm.vue'),
        meta: {
          title: 'Create Periode - Akreditasi Old',
          breadcrumb: 'Create Periode',
        },
      },
      {
        path: 'periode/form/:periodebanpt',
        name: 'akreditasi-old-periode-edit',
        component: () => import('@/views/akreditasi_old/PeriodeBANPTForm.vue'),
        meta: {
          title: 'Edit Periode - Akreditasi Old',
          breadcrumb: 'Edit Periode',
        },
      },
      // Periode Settings (Unit & Borang Configuration)
      {
        path: 'periode/:periodebanpt/settings',
        name: 'akreditasi-old-periode-settings',
        component: () => import('@/views/akreditasi_old/PeriodeBANPTSettings.vue'),
        meta: {
          title: 'Periode Settings - Akreditasi Old',
          breadcrumb: 'Settings',
        },
      },

      // List Data
      {
        path: 'list',
        name: 'akreditasi-old-list',
        component: () => import('@/views/akreditasi_old/BorangOldList.vue'),
        meta: {
          title: 'Data - Akreditasi Old',
          breadcrumb: 'Data',
        },
      },
      // List Error
      {
        path: 'listerror',
        name: 'akreditasi-old-listerror',
        component: () => import('@/views/akreditasi_old/BorangOldList.vue'),
        meta: {
          title: 'Daftar Error - Akreditasi Old',
          breadcrumb: 'Daftar Error',
        },
      },
      // Create Data
      {
        path: 'form',
        name: 'akreditasi-old-form-create',
        component: () => import('@/views/akreditasi_old/BorangOldForm.vue'),
        meta: {
          title: 'Create Data - Akreditasi Old',
          breadcrumb: 'Create Data',
        },
      },
      // Edit Data (by ID - legacy)
      {
        path: 'form/:id',
        name: 'akreditasi-old-form-edit',
        component: () => import('@/views/akreditasi_old/BorangOldForm.vue'),
        meta: {
          title: 'Edit Data - Akreditasi Old',
          breadcrumb: 'Edit Data',
        },
      },
      // Form with periode, unit, edition, and butir (from list)
      {
        path: 'form/:periodebanpt/:kodeunit/:kodebanpt/:nobutir',
        name: 'BorangOldForm',
        component: () => import('@/views/akreditasi_old/BorangOldForm.vue'),
        meta: {
          title: 'Pengisian Butir - Akreditasi Old',
          breadcrumb: 'Pengisian Butir',
        },
      },
      // Form with structure (NEW - Phase 1)
      {
        path: 'borang/:periodebanpt/:kodeunit/:kodebanpt',
        name: 'BorangFormWithStructure',
        component: () => import('@/views/akreditasi_old/BorangFormWithStructure.vue'),
        meta: {
          title: 'Pengisian Borang - Akreditasi Old',
          breadcrumb: 'Pengisian Borang',
        },
      },
      // Mapping Management
      {
        path: 'mapping',
        name: 'akreditasi-old-mapping',
        component: () => import('@/views/akreditasi_old/BorangOldMapping.vue'),
        meta: {
          title: 'Mapping - Akreditasi Old',
          breadcrumb: 'Mapping',
        },
      },
      // Mapping Detail
      {
        path: 'mapping/:kodebanpt/detail',
        name: 'akreditasi-old-mapping-detail',
        component: () => import('@/views/akreditasi_old/BorangOldMappingDetail.vue'),
        meta: {
          title: 'Detail Mapping - Akreditasi Old',
          breadcrumb: 'Detail Mapping',
        },
      },
      // Mapping by edition (per butir)
      {
        path: 'mapping/:kodebanpt/butir',
        name: 'akreditasi-old-mapping-edition',
        component: () => import('@/views/akreditasi_old/BorangOldMappingEdition.vue'),
        meta: {
          title: 'Mapping Per Butir - Akreditasi Old',
          breadcrumb: 'Mapping Per Butir',
        },
      },
      // Mapping Form (Create)
      {
        path: 'mapping/create',
        name: 'akreditasi-old-mapping-create',
        component: () => import('@/views/akreditasi_old/BorangMappingForm.vue'),
        meta: {
          title: 'Create Mapping - Akreditasi Old',
          breadcrumb: 'Create Mapping',
        },
      },
      // Mapping Form (Edit)
      {
        path: 'mapping/:kodebanpt/:nobutir/edit',
        name: 'akreditasi-old-mapping-edit',
        component: () => import('@/views/akreditasi_old/BorangMappingForm.vue'),
        meta: {
          title: 'Edit Mapping - Akreditasi Old',
          breadcrumb: 'Edit Mapping',
        },
      },
      // Mapping Column Labels (deprecated - kept for reference)
      {
        path: 'mapping/:kodebanpt/:nobutir/columns',
        name: 'akreditasi-old-mapping-columns',
        component: () => import('@/views/akreditasi_old/BorangMappingColumns.vue'),
        meta: {
          title: 'Edit Column Labels - Akreditasi Old',
          breadcrumb: 'Edit Column Labels',
        },
      },
      // Penilaian Borang
      {
        path: 'penilaian',
        name: 'akreditasi-old-penilaian',
        component: () => import('@/views/akreditasi_old/PenilaianBorangList.vue'),
        meta: {
          title: 'Penilaian Borang - Akreditasi Old',
          breadcrumb: 'Penilaian Borang',
        },
      },
      {
        path: 'penilaian/:periodebanpt/:kodeunit/:idpegawai/:kodebanpt',
        name: 'akreditasi-old-penilaian-detail',
        component: () => import('@/views/akreditasi_old/PenilaianBorangDetail.vue'),
        meta: {
          title: 'Penilaian Detail - Akreditasi Old',
          breadcrumb: 'Penilaian Detail',
        },
      },
    ],
  },
];
