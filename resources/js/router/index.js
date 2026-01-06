import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import akreditasiOldRoutes from './modules/akreditasi-old.js';

const routes = [
  // Root redirect
  {
    path: '/',
    redirect: '/module-selection',
  },
  
  // Public routes (no prefix)
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/auth/Login.vue'),
    meta: { guest: true },
  },
  {
    path: '/module-selection',
    name: 'module-selection',
    component: () => import('@/views/auth/ModuleSelection.vue'),
    meta: { requiresAuth: true, skipModuleCheck: true },
  },
  
  // Dashboard Module Routes (with layout)
  {
    path: '/dashboard',
    component: () => import('@/layouts/DashboardLayout.vue'),
    meta: { requiresAuth: true, module: 'Dashboard' },
    children: [
      {
        path: '',
        name: 'dashboard-mahasiswa',
        component: () => import('@/views/dashboard/DashboardHome.vue'),
      },
      {
        path: 'dosen',
        name: 'dashboard-dosen',
        component: () => import('@/views/dashboard/DosenPage.vue'),
      },
      {
        path: 'tendik',
        name: 'dashboard-tendik',
        component: () => import('@/views/dashboard/TendikPage.vue'),
      },
      {
        path: 'kpi',
        name: 'dashboard-kpi',
        component: () => import('@/views/dashboard/KPIPage.vue'),
      },
      {
        path: 'audit',
        name: 'dashboard-audit',
        component: () => import('@/views/dashboard/AuditPage.vue'),
      },
      {
        path: 'akreditasi',
        name: 'dashboard-akreditasi',
        component: () => import('@/views/dashboard/AkreditasiPage.vue'),
      },
    ],
  },
  
  // Module routes (with /mutu prefix)
  {
    path: '/mutu',
    redirect: '/mutu/dashboard',
  },
  {
    path: '/mutu/dashboard',
    name: 'home',
    component: () => import('@/views/Home.vue'),
    meta: { requiresAuth: true },
  },
  // Admin Routes (with layout)
  {
    path: '/admin',
    component: () => import('@/layouts/AdminLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'admin-home',
        component: () => import('@/views/admin/AdminHome.vue'),
      },
      // Manage User routes
      {
        path: 'manage-user/role',
        name: 'admin-manage-user-role',
        component: () => import('@/views/admin/RoleManagement.vue'),
      },
      {
        path: 'manage-user/user',
        name: 'admin-manage-user-user',
        component: () => import('@/views/admin/UserManagement.vue'),
      },
      {
        path: 'manage-user/user-login',
        name: 'admin-manage-user-login',
        component: () => import('@/views/admin/UserLoginHistory.vue'),
      },
      // Referensi routes
      {
        path: 'referensi/unit-kerja',
        name: 'admin-referensi-unit-kerja',
        component: () => import('@/views/admin/AdminUnitKerja.vue'),
      },
      {
        path: 'referensi/modul',
        name: 'admin-referensi-modul',
        component: () => import('@/views/admin/AdminModul.vue'),
      },
      // Akses Menu routes
      {
        path: 'akses-menu/menu',
        name: 'admin-akses-menu-menu',
        component: () => import('@/views/admin/AdminMenu.vue'),
      },
      {
        path: 'akses-menu/hak-akses',
        name: 'admin-akses-menu-hak-akses',
        component: () => import('@/views/admin/AdminHakAkses.vue'),
      },
      // Administrasi routes (dummy)
      {
        path: 'administrasi/login-sebagai',
        name: 'admin-administrasi-login-sebagai',
        component: () => import('@/views/admin/DummyPage.vue'),
      },
    ],
  },
  {
    path: '/mutu/admin/user-module-roles',
    name: 'user-module-role-management',
    component: () => import('@/views/admin/UserModuleRoleManagement.vue'),
    meta: { requiresAuth: true },
  },
  // User Management Routes
  {
    path: '/mutu/users',
    name: 'user-list',
    component: () => import('@/views/users/UserList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/users/create',
    name: 'user-create',
    component: () => import('@/views/users/UserForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/users/:id/edit',
    name: 'user-edit',
    component: () => import('@/views/users/UserForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/users/roles',
    name: 'role-management',
    component: () => import('@/views/users/RoleManagement.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/users/permissions',
    name: 'permission-management',
    component: () => import('@/views/users/PermissionManagement.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/profile',
    name: 'user-profile',
    component: () => import('@/views/users/UserProfile.vue'),
    meta: { requiresAuth: true },
  },
  // IKU Routes
  {
    path: '/mutu/iku',
    name: 'iku-dashboard',
    component: () => import('@/views/iku/IKUDashboard.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/iku/list',
    name: 'iku-list',
    component: () => import('@/views/iku/IKUList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/iku/create',
    name: 'iku-create',
    component: () => import('@/views/iku/IKUForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/iku/edit/:id',
    name: 'iku-edit',
    component: () => import('@/views/iku/IKUForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/iku/detail/:id',
    name: 'iku-detail',
    component: () => import('@/views/iku/IKUList.vue'),
    meta: { requiresAuth: true },
  },
  // Master Data Routes
  // Unit Kerja
  {
    path: '/mutu/master-data/unit-kerja',
    name: 'unit-kerja-list',
    component: () => import('@/views/master-data/UnitKerjaList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/master-data/unit-kerja/create',
    name: 'unit-kerja-create',
    component: () => import('@/views/master-data/UnitKerjaForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/master-data/unit-kerja/:id/edit',
    name: 'unit-kerja-edit',
    component: () => import('@/views/master-data/UnitKerjaForm.vue'),
    meta: { requiresAuth: true },
  },
  // Program Studi
  {
    path: '/mutu/master-data/program-studi',
    name: 'program-studi-list',
    component: () => import('@/views/master-data/ProgramStudiList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/master-data/program-studi/create',
    name: 'program-studi-create',
    component: () => import('@/views/master-data/ProgramStudiForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/master-data/program-studi/:id/edit',
    name: 'program-studi-edit',
    component: () => import('@/views/master-data/ProgramStudiForm.vue'),
    meta: { requiresAuth: true },
  },
  // Jabatan
  {
    path: '/mutu/master-data/jabatan',
    name: 'jabatan-list',
    component: () => import('@/views/master-data/JabatanList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/master-data/jabatan/create',
    name: 'jabatan-create',
    component: () => import('@/views/master-data/JabatanForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/master-data/jabatan/:id/edit',
    name: 'jabatan-edit',
    component: () => import('@/views/master-data/JabatanForm.vue'),
    meta: { requiresAuth: true },
  },
  // Tahun Akademik
  {
    path: '/mutu/master-data/tahun-akademik',
    name: 'tahun-akademik-list',
    component: () => import('@/views/master-data/TahunAkademikList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/master-data/tahun-akademik/create',
    name: 'tahun-akademik-create',
    component: () => import('@/views/master-data/TahunAkademikForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/master-data/tahun-akademik/:id/edit',
    name: 'tahun-akademik-edit',
    component: () => import('@/views/master-data/TahunAkademikForm.vue'),
    meta: { requiresAuth: true },
  },
  // Manajemen Representatif
  {
    path: '/mutu/master-data/manajemen-representatif',
    name: 'manajemen-representatif-list',
    component: () => import('@/views/master-data/ManajemenRepresentatifList.vue'),
    meta: { requiresAuth: true },
  },
  // Akreditasi Routes
  {
    path: '/mutu/akreditasi',
    name: 'akreditasi-dashboard',
    component: () => import('@/views/akreditasi/AkreditasiDashboard.vue'),
    meta: { requiresAuth: true },
  },
  // Instrumen Akreditasi Routes
  {
    path: '/mutu/akreditasi/instrumen',
    name: 'instrumen-akreditasi-list',
    component: () => import('@/views/akreditasi/InstrumenAkreditasiList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/instrumen/create',
    name: 'instrumen-akreditasi-create',
    component: () => import('@/views/akreditasi/InstrumenAkreditasiForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/instrumen/:id/edit',
    name: 'instrumen-akreditasi-edit',
    component: () => import('@/views/akreditasi/InstrumenAkreditasiForm.vue'),
    meta: { requiresAuth: true },
  },

  // Periode Akreditasi Routes
  {
    path: '/mutu/akreditasi/periode',
    name: 'periode-akreditasi-list',
    component: () => import('@/views/akreditasi/PeriodeAkreditasiList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/periode/create',
    name: 'periode-akreditasi-create',
    component: () => import('@/views/akreditasi/PeriodeAkreditasiForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/periode/:id/edit',
    name: 'periode-akreditasi-edit',
    component: () => import('@/views/akreditasi/PeriodeAkreditasiForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/periode/:id',
    name: 'periode-akreditasi-detail',
    component: () => import('@/views/akreditasi/PeriodeAkreditasiDetail.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/periode/:periodeId/pengisian',
    name: 'pengisian-butir-list-by-periode',
    component: () => import('@/views/akreditasi/PengisianButirList.vue'),
    meta: { requiresAuth: true },
  },
  // Butir Akreditasi Routes
  {
    path: '/mutu/akreditasi/butir',
    name: 'butir-akreditasi-list',
    component: () => import('@/views/akreditasi/ButirAkreditasiList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/butir/create',
    name: 'butir-akreditasi-create',
    component: () => import('@/views/akreditasi/ButirAkreditasiForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/butir/:id/edit',
    name: 'butir-akreditasi-edit',
    component: () => import('@/views/akreditasi/ButirAkreditasiForm.vue'),
    meta: { requiresAuth: true },
  },
  // Butir Template Management Routes
  {
    path: '/mutu/akreditasi/butir-templates',
    name: 'butir-template-management',
    component: () => import('@/views/akreditasi/ButirTemplateManagement.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/butir-templates/:id',
    name: 'butir-template-builder',
    component: () => import('@/views/akreditasi/ButirTemplateBuilder.vue'),
    meta: { requiresAuth: true },
  },
  // Data Source Mapping Routes
  {
    path: '/mutu/akreditasi/data-source-mappings',
    name: 'data-source-mapping-list',
    component: () => import('@/views/akreditasi/DataSourceMappingList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/data-source-mappings/create',
    name: 'data-source-mapping-create',
    component: () => import('@/views/akreditasi/DataSourceMappingForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/data-source-mappings/:id/edit',
    name: 'data-source-mapping-edit',
    component: () => import('@/views/akreditasi/DataSourceMappingForm.vue'),
    meta: { requiresAuth: true },
  },
  // Pengisian Butir Routes
  {
    path: '/mutu/akreditasi/pengisian',
    name: 'pengisian-butir-list',
    component: () => import('@/views/akreditasi/PengisianButirForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/pengisian/create',
    name: 'pengisian-butir-create',
    component: () => import('@/views/akreditasi/PengisianButirForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/akreditasi/pengisian/:id/edit',
    name: 'pengisian-butir-edit',
    component: () => import('@/views/akreditasi/PengisianButirForm.vue'),
    meta: { requiresAuth: true },
  },
  // Dokumen Akreditasi Routes
  {
    path: '/mutu/akreditasi/dokumen',
    name: 'dokumen-akreditasi-list',
    component: () => import('@/views/akreditasi/DokumenAkreditasiList.vue'),
    meta: { requiresAuth: true },
  },
  // Scoring Simulation Route
  {
    path: '/mutu/akreditasi/scoring-simulation',
    name: 'scoring-simulation',
    component: () => import('@/views/akreditasi/ScoringSimulation.vue'),
    meta: { requiresAuth: true },
  },
  // Referensi Akreditasi - Level Akses Routes
  {
    path: '/mutu/referensi/akreditasi/level-akses',
    name: 'bp-levelakses-list',
    component: () => import('@/views/referensi/akreditasi/BpLevelaksesList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/jenis-buku',
    name: 'bp-jenisbuku-list',
    component: () => import('@/views/referensi/akreditasi/BpJenisbukuList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/edisi-akreditasi',
    name: 'bp-banpt-list',
    component: () => import('@/views/referensi/akreditasi/BpBanptList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/butir-akreditasi',
    name: 'bp-butirbanpt-list',
    component: () => import('@/views/referensi/akreditasi/BpButirbanptList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/butir-akreditasi/:nobutir/:kodebanpt/tabel',
    name: 'bp-butirbanpt-tabel',
    component: () => import('@/views/referensi/akreditasi/BpButirbanptTabel.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/dokumen-pendukung',
    name: 'ms-dokumenpend-list',
    component: () => import('@/views/referensi/akreditasi/MsDokumenpendList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/komponen-evaluasi-diri',
    name: 'ms-evaluasidiri-list',
    component: () => import('@/views/referensi/akreditasi/MsEvaluasidiriList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/edisi-penilaian-spmi',
    name: 'sm-spmi-list',
    component: () => import('@/views/referensi/akreditasi/SmSpmiList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/elemen-penilaian',
    name: 'sm-butirspmi-list',
    component: () => import('@/views/referensi/akreditasi/SmButirspmiList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/setting-hak-akses',
    name: 'bp-sethakakses-list',
    component: () => import('@/views/referensi/akreditasi/BpSethakaksesList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/jenis-validasi',
    name: 'lv-validasi-list',
    component: () => import('@/views/referensi/akreditasi/LvValidasiList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/akreditasi/setting-validasi',
    name: 'bp-setvalidasi-list',
    component: () => import('@/views/referensi/akreditasi/BpSetvalidasiList.vue'),
    meta: { requiresAuth: true },
  },
  // Document Management Routes
  {
    path: '/mutu/dokumen/dashboard',
    name: 'document-dashboard',
    component: () => import('@/views/dokumen/DocumentDashboard.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/dokumen',
    name: 'document-list',
    component: () => import('@/views/dokumen/DocumentList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/dokumen/categories',
    name: 'document-categories',
    component: () => import('@/views/dokumen/CategoryManagement.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/dokumen/:id',
    name: 'document-detail',
    component: () => import('@/views/dokumen/DocumentDetail.vue'),
    meta: { requiresAuth: true },
  },
  // Usulan Dokumen Internal Routes
  {
    path: '/mutu/dokumen/usulan-internal',
    name: 'usulan-dokumen-internal-list',
    component: () => import('@/views/dokumen/UsulanDokumenInternalList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/dokumen/usulan-internal/create',
    name: 'usulan-dokumen-internal-create',
    component: () => import('@/views/dokumen/UsulanDokumenInternalForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/dokumen/usulan-internal/:id/edit',
    name: 'usulan-dokumen-internal-edit',
    component: () => import('@/views/dokumen/UsulanDokumenInternalForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/dokumen/usulan-internal/:id',
    name: 'usulan-dokumen-internal-detail',
    component: () => import('@/views/dokumen/UsulanDokumenInternalForm.vue'),
    meta: { requiresAuth: true },
  },
  // Usulan Dokumen Eksternal Routes
  {
    path: '/mutu/dokumen/usulan-eksternal',
    name: 'usulan-dokumen-eksternal-list',
    component: () => import('@/views/dokumen/UsulanDokumenEksternalList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/dokumen/usulan-eksternal/create',
    name: 'usulan-dokumen-eksternal-create',
    component: () => import('@/views/dokumen/UsulanDokumenEksternalForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/dokumen/usulan-eksternal/:id/edit',
    name: 'usulan-dokumen-eksternal-edit',
    component: () => import('@/views/dokumen/UsulanDokumenEksternalForm.vue'),
    meta: { requiresAuth: true },
  },
  // User Activity Dashboard
  {
    path: '/mutu/activity',
    name: 'user-activity',
    component: () => import('@/views/UserActivityDashboard.vue'),
    meta: { requiresAuth: true },
  },
  // Audit Module Routes
  // Audit Plans
  {
    path: '/mutu/audit/plans',
    name: 'audit-plan-list',
    component: () => import('@/views/audit/AuditPlanList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/plans/create',
    name: 'audit-plan-create',
    component: () => import('@/views/audit/AuditPlanForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/plans/:id/edit',
    name: 'audit-plan-edit',
    component: () => import('@/views/audit/AuditPlanForm.vue'),
    meta: { requiresAuth: true },
  },
  // Audit Schedules
  {
    path: '/mutu/audit/schedules',
    name: 'audit-schedule-list',
    component: () => import('@/views/audit/AuditScheduleList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/schedules/create',
    name: 'audit-schedule-create',
    component: () => import('@/views/audit/AuditScheduleForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/schedules/:id/edit',
    name: 'audit-schedule-edit',
    component: () => import('@/views/audit/AuditScheduleForm.vue'),
    meta: { requiresAuth: true },
  },
  // Audit Findings
  {
    path: '/mutu/audit/findings',
    name: 'audit-finding-list',
    component: () => import('@/views/audit/AuditFindingList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/findings/create',
    name: 'audit-finding-create',
    component: () => import('@/views/audit/AuditFindingForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/findings/:id/edit',
    name: 'audit-finding-edit',
    component: () => import('@/views/audit/AuditFindingForm.vue'),
    meta: { requiresAuth: true },
  },
  // RTL (Rencana Tindak Lanjut)
  {
    path: '/mutu/audit/rtls',
    name: 'rtl-list',
    component: () => import('@/views/audit/RTLList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/rtls/create',
    name: 'rtl-create',
    component: () => import('@/views/audit/RTLForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/rtls/:id/edit',
    name: 'rtl-edit',
    component: () => import('@/views/audit/RTLForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/rtls/:id/progress',
    name: 'rtl-progress',
    component: () => import('@/views/audit/RTLProgressForm.vue'),
    meta: { requiresAuth: true },
  },
  // Audit External
  {
    path: '/mutu/audit/audit-external',
    name: 'au-auditext-list',
    component: () => import('@/views/audit/AuAuditextList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/audit-external/create',
    name: 'au-auditext-create',
    component: () => import('@/views/audit/AuAuditextForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/audit-external/:id/edit',
    name: 'au-auditext-edit',
    component: () => import('@/views/audit/AuAuditextForm.vue'),
    meta: { requiresAuth: true },
  },
  // SPMI Module Routes
  // SPMI Standards
  {
    path: '/mutu/spmi/standards',
    name: 'spmi-standard-list',
    component: () => import('@/views/spmi/SpmiStandardList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/standards/create',
    name: 'spmi-standard-create',
    component: () => import('@/views/spmi/SpmiStandardForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/standards/:id/edit',
    name: 'spmi-standard-edit',
    component: () => import('@/views/spmi/SpmiStandardForm.vue'),
    meta: { requiresAuth: true },
  },
  // SPMI Indicators
  {
    path: '/mutu/spmi/indicators',
    name: 'spmi-indicator-list',
    component: () => import('@/views/spmi/SpmiIndicatorList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/indicators/create',
    name: 'spmi-indicator-create',
    component: () => import('@/views/spmi/SpmiIndicatorForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/indicators/:id/edit',
    name: 'spmi-indicator-edit',
    component: () => import('@/views/spmi/SpmiIndicatorForm.vue'),
    meta: { requiresAuth: true },
  },
  // SPMI Monitoring
  {
    path: '/mutu/spmi/monitorings',
    name: 'spmi-monitoring-list',
    component: () => import('@/views/spmi/SpmiMonitoringList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/monitorings/create',
    name: 'spmi-monitoring-create',
    component: () => import('@/views/spmi/SpmiMonitoringForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/monitorings/:id/edit',
    name: 'spmi-monitoring-edit',
    component: () => import('@/views/spmi/SpmiMonitoringForm.vue'),
    meta: { requiresAuth: true },
  },
  // RTM (Rapat Tinjauan Manajemen)
  {
    path: '/mutu/spmi/rtm',
    name: 'rtm-list',
    component: () => import('@/views/spmi/RTMList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/rtm/create',
    name: 'rtm-create',
    component: () => import('@/views/spmi/RTMForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/rtm/:id/edit',
    name: 'rtm-edit',
    component: () => import('@/views/spmi/RTMForm.vue'),
    meta: { requiresAuth: true },
  },
  // RTM Action Items
  {
    path: '/mutu/spmi/rtm-actions',
    name: 'rtm-action-list',
    component: () => import('@/views/spmi/RTMActionItemList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/rtm-actions/create',
    name: 'rtm-action-create',
    component: () => import('@/views/spmi/RTMActionItemForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/spmi/rtm-actions/:id/edit',
    name: 'rtm-action-edit',
    component: () => import('@/views/spmi/RTMActionItemForm.vue'),
    meta: { requiresAuth: true },
  },
  // Survey (Kuesioner) Module Routes
  {
    path: '/mutu/surveys',
    name: 'survey-list',
    component: () => import('@/views/survey/SurveyList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/surveys/create',
    name: 'survey-create',
    component: () => import('@/views/survey/SurveyForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/surveys/:id/edit',
    name: 'survey-edit',
    component: () => import('@/views/survey/SurveyForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/surveys/:id/builder',
    name: 'survey-builder',
    component: () => import('@/views/survey/SurveyBuilder.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/surveys/:id/analytics',
    name: 'survey-analytics',
    component: () => import('@/views/survey/SurveyAnalytics.vue'),
    meta: { requiresAuth: true },
  },
  // Referensi Routes
  {
    path: '/mutu/referensi/jenis-dokumen',
    name: 'jenis-dokumen-list',
    component: () => import('@/views/referensi/JenisDokumenList.vue'),
    meta: { requiresAuth: true },
  },
  // Referensi Audit Routes
  {
    path: '/mutu/referensi/audit/badan-sertifikasi',
    name: 'badan-sertifikasi-list',
    component: () => import('@/views/referensi/audit/BadanSertifikasiList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/audit/badan-sertifikasi-iso',
    name: 'badan-sertifikasi-iso-list',
    component: () => import('@/views/referensi/audit/BadanSertifikasiIsoList.vue'),
    meta: { requiresAuth: true },
  },
  // Periode Audit Routes
  {
    path: '/mutu/referensi/audit/periode-audit',
    name: 'periode-audit-list',
    component: () => import('@/views/referensi/audit/PeriodeAuditList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/audit/periode-audit-iso',
    name: 'periode-audit-iso-list',
    component: () => import('@/views/referensi/audit/PeriodeAuditIsoList.vue'),
    meta: { requiresAuth: true },
  },
  // SK Auditor Routes
  {
    path: '/mutu/referensi/audit/sk-auditor-internal',
    name: 'sk-auditor-internal-list',
    component: () => import('@/views/referensi/audit/SkAuditorInternalList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/audit/sk-auditor-iso',
    name: 'sk-auditor-iso-list',
    component: () => import('@/views/referensi/audit/SkAuditorIsoList.vue'),
    meta: { requiresAuth: true },
  },
  // Checklist Audit Routes
  {
    path: '/mutu/referensi/audit/checklist-mutu',
    name: 'au-checklist-list',
    component: () => import('@/views/referensi/audit/AuChecklistList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/audit/checklist-iso',
    name: 'au-checklist-iso-list',
    component: () => import('@/views/referensi/audit/AuChecklistIsoList.vue'),
    meta: { requiresAuth: true },
  },
  // Kuesioner Routes
  {
    path: '/mutu/kuesioner/periode-kuesioner',
    name: 'qu-periodeakad-list',
    component: () => import('@/views/referensi/kuesioner/QuPeriodeakadList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/jenis-soal',
    name: 'qu-jenis-soal-list',
    component: () => import('@/views/referensi/kuesioner/QuJenisSoalList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/tipe-jawaban',
    name: 'ms-answer-type-list',
    component: () => import('@/views/referensi/kuesioner/MsAnswerTypeList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/daftar-pertanyaan',
    name: 'qu-question-list',
    component: () => import('@/views/referensi/kuesioner/QuQuestionList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/daftar-responden',
    name: 'lv-user-group-list',
    component: () => import('@/views/referensi/kuesioner/LvUserGroupList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/nilai-index',
    name: 'ms-index-kuesioner-list',
    component: () => import('@/views/referensi/kuesioner/MsIndexKuesionerList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/daftar-rekanan',
    name: 'ms-rekanan-list',
    component: () => import('@/views/referensi/kuesioner/MsRekananList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/soal-kuesioner',
    name: 'qu-soalquesioner-list',
    component: () => import('@/views/referensi/kuesioner/QuSoalquesionerList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/hasil-ikmkd',
    name: 'qu-rekaphasilquesioner-list',
    component: () => import('@/views/referensi/kuesioner/QuRekaphasilquesionerList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/rekap-elearning',
    name: 'qu-rekaphasilquesionerelearning-list',
    component: () => import('@/views/referensi/kuesioner/QuRekaphasilquesionerelearningList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/daftar-kuesioner',
    name: 'qu-quisioner-list',
    component: () => import('@/views/referensi/kuesioner/QuQuisionerList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/periode-kuesioner-non-akademik',
    name: 'qu-periodequisioner-list',
    component: () => import('@/views/referensi/kuesioner/QuPeriodequisionerList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/hasil-kuesioner-non-akademik',
    name: 'qu-hasil-kuesioner-list',
    component: () => import('@/views/referensi/kuesioner/QuHasilKuesionerList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/kuesioner/statistik-kuesioner-non-akademik',
    name: 'qu-statistik-kuesioner-list',
    component: () => import('@/views/referensi/kuesioner/QuStatistikKuesionerList.vue'),
    meta: { requiresAuth: true },
  },
  // Referensi Pelengkap Routes
  {
    path: '/mutu/referensi/pelengkap/pengumuman',
    name: 'ms-pengumuman-list',
    component: () => import('@/views/referensi/pelengkap/MsPengumumanList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/pelengkap/program-pendidikan',
    name: 'lv-progpend-list',
    component: () => import('@/views/referensi/pelengkap/LvProgpendList.vue'),
    meta: { requiresAuth: true },
  },
  // Referensi Program Kerja Routes
  {
    path: '/mutu/referensi/program-kerja/rencana-strategis',
    name: 'rk-program-renstra-list',
    component: () => import('@/views/referensi/programkerja/RkProgramRenstraList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/program-kerja/sasaran-kerja',
    name: 'rk-sasaran-list',
    component: () => import('@/views/referensi/programkerja/RkSasaranList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/program-kerja/program',
    name: 'rk-program-list',
    component: () => import('@/views/referensi/programkerja/RkProgramList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/program-kerja/indikator-kinerja',
    name: 'rk-indikator-list',
    component: () => import('@/views/referensi/programkerja/RkIndikatorList.vue'),
    meta: { requiresAuth: true },
  },
  // Referensi Standar Mutu Routes
  {
    path: '/mutu/referensi/standar-mutu/standar',
    name: 'sm-standar-list',
    component: () => import('@/views/referensi/standarmutu/SmStandarList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/referensi/standar-mutu/periode',
    name: 'sm-periode-list',
    component: () => import('@/views/referensi/standarmutu/SmPeriodeList.vue'),
    meta: { requiresAuth: true },
  },
  // Penugasan Audit Routes
  {
    path: '/mutu/audit/penugasan',
    name: 'au-penugasan-list',
    component: () => import('@/views/audit/AuPenugasanList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/penugasan/create',
    name: 'au-penugasan-create',
    component: () => import('@/views/audit/AuPenugasanForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/penugasan/:id',
    name: 'au-penugasan-detail',
    component: () => import('@/views/audit/AuPenugasanDetail.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/penugasan/:id/edit',
    name: 'au-penugasan-edit',
    component: () => import('@/views/audit/AuPenugasanForm.vue'),
    meta: { requiresAuth: true },
  },
  // Penugasan Audit ISO Routes
  {
    path: '/mutu/audit/penugasan-iso',
    name: 'au-penugasan-iso-list',
    component: () => import('@/views/audit/AuPenugasanIsoList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/penugasan-iso/create',
    name: 'au-penugasan-iso-create',
    component: () => import('@/views/audit/AuPenugasanIsoForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/penugasan-iso/:id',
    name: 'au-penugasan-iso-detail',
    component: () => import('@/views/audit/AuPenugasanIsoDetail.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/penugasan-iso/:id/edit',
    name: 'au-penugasan-iso-edit',
    component: () => import('@/views/audit/AuPenugasanIsoForm.vue'),
    meta: { requiresAuth: true },
  },
  // Laporan Audit Internal Routes
  {
    path: '/mutu/audit/laporan-audit',
    name: 'au-laporan-audit-list',
    component: () => import('@/views/audit/AuLaporanAuditList.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/laporan-audit/create',
    name: 'au-laporan-audit-create',
    component: () => import('@/views/audit/AuLaporanAuditForm.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/laporan-audit/:kodelap',
    name: 'au-laporan-audit-detail',
    component: () => import('@/views/audit/AuLaporanAuditDetail.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/mutu/audit/laporan-audit/:kodelap/edit',
    name: 'au-laporan-audit-edit',
    component: () => import('@/views/audit/AuLaporanAuditForm.vue'),
    meta: { requiresAuth: true },
  },
  // Settings Routes
  {
    path: '/mutu/settings',
    name: 'settings',
    component: () => import('@/views/settings/SettingsList.vue'),
    meta: { requiresAuth: true },
  },
  // Borang Akreditasi Old Routes
  ...akreditasiOldRoutes,
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Navigation guards
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore();
  const isAuthenticated = authStore.isLoggedIn;
  const hasModuleSession = !!localStorage.getItem('session_token');

  // Check if route requires authentication
  if (to.meta.requiresAuth && !isAuthenticated) {
    next({ name: 'login' });
    return;
  }

  // Check if route is for guests only
  if (to.meta.guest && isAuthenticated) {
    // After login, redirect to module selection instead of home
    next({ name: 'module-selection' });
    return;
  }

  // Check if authenticated user needs to select module
  // Skip check for module-selection page itself and login/logout pages
  if (
    isAuthenticated &&
    !hasModuleSession &&
    to.meta.requiresAuth &&
    !to.meta.skipModuleCheck &&
    to.name !== 'module-selection'
  ) {
    next({ name: 'module-selection' });
    return;
  }

  // Allow navigation
  next();
});

export default router;
