<template>
  <aside :class="[
    'fixed left-0 top-0 z-9999 flex h-screen flex-col overflow-y-hidden border-r border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 transition-all duration-300',
    sidebarExpanded ? 'w-[290px]' : 'lg:w-[80px]',
    sidebarMobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
  ]">
    <!-- Sidebar Header -->
    <div :class="[
      'flex items-center gap-2 py-8 transition-all duration-300',
      sidebarExpanded || sidebarMobileOpen ? 'justify-between px-5' : 'justify-center px-2 flex-col'
    ]">
      <router-link to="/" class="flex items-center justify-center"
        :title="!sidebarExpanded && !sidebarMobileOpen ? appName : ''">
        <!-- Logo Image or Text - Expanded -->
        <div v-if="sidebarExpanded || sidebarMobileOpen" class="flex items-center justify-center">
          <img v-if="currentLogo" :src="currentLogo" :alt="appName" class="h-12 w-auto max-w-[220px] object-contain" />
          <div v-else class="text-xl font-bold text-gray-800 dark:text-white">
            {{ appName }}
          </div>
        </div>
        <!-- Logo Icon - Collapsed -->
        <div v-else class="flex items-center justify-center">
          <img v-if="logoIcon || currentLogo" :src="logoIcon || currentLogo" :alt="appName"
            class="h-12 w-12 object-contain rounded-lg" />
          <div v-else
            class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-xl font-bold shadow-lg">
            {{ appName.charAt(0) }}
          </div>
        </div>
      </router-link>

      <!-- Toggle button (desktop only) -->
      <button @click="toggleSidebar"
        class="hidden lg:block p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-all"
        :title="sidebarExpanded ? 'Perkecil Sidebar' : 'Perbesar Sidebar'">
        <svg class="w-5 h-5 transition-transform duration-300" :class="{ 'rotate-180': !sidebarExpanded }" fill="none"
          stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
        </svg>
      </button>
    </div>

    <!-- Sidebar Menu -->
    <nav :class="[
      'flex-1 overflow-y-auto no-scrollbar transition-all duration-300',
      sidebarExpanded || sidebarMobileOpen ? 'px-5' : 'px-2'
    ]">
      <!-- Menu Group: Main -->
      <div class="mb-6">
        <h3 class="mb-4 text-xs uppercase text-gray-400 font-semibold">
          <span v-if="sidebarExpanded || sidebarMobileOpen">MENU</span>
          <span v-else class="flex justify-center">•••</span>
        </h3>

        <ul class="space-y-2">
          <!-- Dashboard -->
          <li>
            <router-link to="/mutu" @click="closeMobileSidebar"
              :title="!sidebarExpanded && !sidebarMobileOpen ? 'Dashboard' : ''" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path === '/mutu'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
              <span v-if="sidebarExpanded || sidebarMobileOpen">Dashboard</span>
            </router-link>
          </li>
        </ul>
      </div>

      <!-- Menu Group: Master Data -->
      <div class="mb-6">
        <button @click="toggleMasterData" :title="!sidebarExpanded && !sidebarMobileOpen ? 'Master Data' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">MASTER DATA</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', masterDataOpen ? 'rotate-180' : '']" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="masterDataOpen" class="space-y-2 overflow-hidden">
            <!-- Unit Kerja -->
            <li>
              <router-link to="/mutu/master-data/unit-kerja" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/mutu/unit-kerja')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Unit Kerja</span>
              </router-link>
            </li>

            <!-- Program Studi -->
            <li>
              <router-link to="/mutu/master-data/program-studi" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/program-studi')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Program Studi</span>
              </router-link>
            </li>

            <!-- Jabatan -->
            <li>
              <router-link to="/mutu/master-data/jabatan" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/jabatan')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Jabatan</span>
              </router-link>
            </li>

            <!-- Tahun Akademik -->
            <li>
              <router-link to="/mutu/master-data/tahun-akademik" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/tahun-akademik')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Tahun Akademik</span>
              </router-link>
            </li>

            <!-- User Management -->
            <li>
              <router-link to="/mutu/users" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/users')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">User Management</span>
              </router-link>
            </li>
          </ul>
        </transition>
      </div>

      <!-- Menu Group: Dokumen -->
      <div class="mb-6">
        <button @click="toggleDokumen" :title="!sidebarExpanded && !sidebarMobileOpen ? 'Dokumen' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">DOKUMEN</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', dokumenOpen ? 'rotate-180' : '']" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="dokumenOpen" class="space-y-2 overflow-hidden">
            <!-- Manajemen Representatif -->
            <li>
              <router-link to="/mutu/master-data/manajemen-representatif" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/manajemen-representatif')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Manajemen Representatif</span>
              </router-link>
            </li>

            <!-- Dokumen Mutu -->
            <li>
              <router-link to="/mutu/dokumen" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path === '/dokumen'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Dokumen Mutu</span>
              </router-link>
            </li>

            <!-- Kategori Dokumen -->
            <li>
              <router-link to="/mutu/dokumen/categories" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path === '/dokumen/categories'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Kategori Dokumen</span>
              </router-link>
            </li>

            <!-- Usulan Dokumen Internal -->
            <li>
              <router-link to="/mutu/dokumen/usulan-internal" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/usulan-internal')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Usulan Dok. Internal</span>
              </router-link>
            </li>

            <!-- Usulan Dokumen Eksternal -->
            <li>
              <router-link to="/mutu/dokumen/usulan-eksternal" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/usulan-eksternal')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Usulan Dok. Eksternal</span>
              </router-link>
            </li>
          </ul>
        </transition>
      </div>

      <!-- Menu Group: Audit -->
      <div class="mb-6">
        <button @click="toggleAudit" :title="!sidebarExpanded && !sidebarMobileOpen ? 'Audit' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">AUDIT</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', auditOpen ? 'rotate-180' : '']" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="auditOpen" class="space-y-2 overflow-hidden">
            <!-- Rencana Audit -->
            <li>
              <router-link to="/mutu/audit/plans" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/audit/plans')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Rencana Audit</span>
              </router-link>
            </li>

            <!-- Jadwal Audit -->
            <li>
              <router-link to="/mutu/audit/schedules" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/audit/schedules')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Jadwal Audit</span>
              </router-link>
            </li>

            <!-- Temuan Audit -->
            <li>
              <router-link to="/mutu/audit/findings" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/audit/findings')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Temuan Audit</span>
              </router-link>
            </li>

            <!-- RTL -->
            <li>
              <router-link to="/mutu/audit/rtls" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/audit/rtls')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Tindak Lanjut (RTL)</span>
              </router-link>
            </li>

            <!-- Audit External -->
            <li>
              <router-link to="/mutu/audit/audit-external" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/audit/audit-external')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Audit External</span>
              </router-link>
            </li>

            <!-- Penugasan Audit Internal -->
            <li>
              <router-link to="/mutu/audit/penugasan" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/audit/penugasan') && !$route.path.includes('iso')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Penugasan Audit Internal</span>
              </router-link>
            </li>

            <!-- Penugasan Audit ISO -->
            <li>
              <router-link to="/mutu/audit/penugasan-iso" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/audit/penugasan-iso')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Penugasan Audit ISO</span>
              </router-link>
            </li>

            <!-- Laporan Audit Internal -->
            <li>
              <router-link to="/mutu/audit/laporan-audit" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/audit/laporan-audit')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Laporan Audit Internal</span>
              </router-link>
            </li>
          </ul>
        </transition>
      </div>

      <!-- Menu Group: SPMI -->
      <div class="mb-6">
        <button @click="toggleSPMI" :title="!sidebarExpanded && !sidebarMobileOpen ? 'SPMI' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">SPMI</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', spmiOpen ? 'rotate-180' : '']" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="spmiOpen" class="space-y-2 overflow-hidden">
            <!-- Standar SPMI -->
            <li>
              <router-link to="/mutu/spmi/standards" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/spmi/standards')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Standar SPMI</span>
              </router-link>
            </li>

            <!-- Indikator -->
            <li>
              <router-link to="/mutu/spmi/indicators" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/spmi/indicators')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Indikator</span>
              </router-link>
            </li>

            <!-- Monitoring -->
            <li>
              <router-link to="/mutu/spmi/monitorings" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/spmi/monitorings')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Monitoring</span>
              </router-link>
            </li>

            <!-- RTM -->
            <li>
              <router-link to="/mutu/spmi/rtm" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/spmi/rtm') && !$route.path.includes('rtm-actions')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">RTM</span>
              </router-link>
            </li>

            <!-- Action Items RTM -->
            <li>
              <router-link to="/mutu/spmi/rtm-actions" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/spmi/rtm-actions')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Action Items</span>
              </router-link>
            </li>
          </ul>
        </transition>
      </div>

      <!-- Menu Group: User Management -->
      <div class="mb-6">
        <button @click="toggleUsers" :title="!sidebarExpanded && !sidebarMobileOpen ? 'Pengguna' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">PENGGUNA</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', usersOpen ? 'rotate-180' : '']" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="usersOpen" class="space-y-2 overflow-hidden">
            <!-- Daftar Pengguna -->
            <li>
              <router-link to="/mutu/users" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/users') && !$route.path.includes('/roles') && !$route.path.includes('/permissions')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Daftar Pengguna</span>
              </router-link>
            </li>

            <!-- Role Management -->
            <li>
              <router-link to="/mutu/users/roles" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/users/roles')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Role</span>
              </router-link>
            </li>

            <!-- Permission Management -->
            <li>
              <router-link to="/mutu/users/permissions" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.includes('/users/permissions')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Permission</span>
              </router-link>
            </li>

            <!-- Profile -->
            <li>
              <router-link to="/profile" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path === '/profile'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Profil Saya</span>
              </router-link>
            </li>
          </ul>
        </transition>
      </div>

      <!-- Menu Group: IKU -->
      <div class="mb-6">
        <button @click="toggleIKU" :title="!sidebarExpanded && !sidebarMobileOpen ? 'IKU' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">IKU</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', ikuOpen ? 'rotate-180' : '']" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-48 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-48 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="ikuOpen" class="space-y-2 overflow-hidden">
            <!-- IKU Dashboard -->
            <li>
              <router-link to="/mutu/iku" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path === '/iku'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Dashboard IKU</span>
              </router-link>
            </li>

            <!-- IKU Management -->
            <li>
              <router-link to="/mutu/iku/list" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/iku/') && !$route.path.includes('/target') && !$route.path.includes('/progress')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Kelola IKU</span>
              </router-link>
            </li>
          </ul>
        </transition>
      </div>

      <!-- Menu: Kuesioner -->
      <div class="mb-6">
        <ul class="space-y-2">
          <li>
            <router-link to="/mutu/surveys" @click="closeMobileSidebar"
              :title="!sidebarExpanded && !sidebarMobileOpen ? 'Kuesioner' : ''" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/surveys')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
              </svg>
              <span v-if="sidebarExpanded || sidebarMobileOpen">Kuesioner</span>
            </router-link>
          </li>
        </ul>
      </div>

      <!-- Menu Group: Kuesioner (3 LEVEL) -->
      <div class="mb-6">
        <button @click="toggleKuesioner" :title="!sidebarExpanded && !sidebarMobileOpen ? 'kuesioner' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">KUESIONER</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', kuesionerOpen ? 'rotate-180' : '']" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-[1000px] opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-[1000px] opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="kuesionerOpen" class="space-y-2 overflow-hidden">

            <!-- LEVEL 2: Kuesioner Akademik -->
            <li>
              <button @click="toggleReferensiKuesioner" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isKuesionerAkademikMenuActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Kuesioner Akademik</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiKuesionerOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiKuesionerOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">

                  <!-- Periode Kuesioner -->
                  <li>
                    <router-link to="/mutu/kuesioner/periode-kuesioner" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/periode-kuesioner'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Periode Kuesioner</span>
                    </router-link>
                  </li>

                  <!-- Soal Kuesioner -->
                  <li>
                    <router-link to="/mutu/kuesioner/soal-kuesioner" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/soal-kuesioner'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Soal Kuesioner</span>
                    </router-link>
                  </li>

                  <!-- Hasil Kuesioner IKMKD -->
                  <li>
                    <router-link to="/mutu/kuesioner/hasil-ikmkd" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/hasil-ikmkd'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Hasil Kuesioner IKMKD</span>
                    </router-link>
                  </li>

                  <!-- Rekap hasil Elearning -->
                  <li>
                    <router-link to="/mutu/kuesioner/rekap-elearning" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/rekap-elearning'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Rekap Kuesioner E-Learning</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

            <!-- LEVEL 2: Kuesioner Non Akademik -->
            <li>
              <button @click="toggleKuesionerAkademik" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isKuesionerAkademikActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Kuesioner Non Akademik</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', kuesionerAkademikOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- LEVEL 3: Menu Items Kuesioner Non Akademik -->
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="kuesionerAkademikOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/kuesioner/periode-kuesioner-non-akademik" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/periode-kuesioner-non-akademik'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Periode Kuesioner</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/kuesioner/daftar-kuesioner" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/daftar-kuesioner'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Daftar Kuesioner</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/kuesioner/hasil-kuesioner-non-akademik" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/hasil-kuesioner-non-akademik'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Hasil Kuesioner</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/kuesioner/statistik-kuesioner-non-akademik" @click="closeMobileSidebar"
                      :class="[
                        'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                        $route.path === '/kuesioner/statistik-kuesioner-non-akademik'
                          ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                          : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                      ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Statistika Kuesioner</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

          </ul>
        </transition>
      </div>

      <!-- Menu Group: Referensi (3 LEVEL) -->
      <div class="mb-6">
        <button @click="toggleReferensi" :title="!sidebarExpanded && !sidebarMobileOpen ? 'Referensi' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">REFERENSI</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', referensiOpen ? 'rotate-180' : '']" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-[1000px] opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-[1000px] opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="referensiOpen" class="space-y-2 overflow-hidden">

            <!-- LEVEL 2: Dokumen -->
            <li>
              <button @click="toggleReferensiDokumen" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isReferensiDokumenActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Dokumen</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiDokumenOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- LEVEL 3: Menu Items Dokumen -->
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiDokumenOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/referensi/jenis-dokumen" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/jenis-dokumen'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Jenis Dokumen</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

            <!-- LEVEL 2: Audit Internal -->
            <li>
              <button @click="toggleReferensiAuditInternal" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isReferensiAuditInternalActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Audit Internal</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiAuditInternalOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- LEVEL 3: Menu Items Audit Internal -->
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiAuditInternalOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/referensi/audit/badan-sertifikasi" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/audit/badan-sertifikasi'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Badan Sertifikasi</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/audit/periode-audit" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/audit/periode-audit'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Periode Audit</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/audit/sk-auditor-internal" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/audit/sk-auditor-internal'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">SK Auditor</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/audit/checklist-mutu" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/audit/checklist-mutu'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Checklist Audit</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

            <!-- LEVEL 2: Audit ISO -->
            <li>
              <button @click="toggleReferensiAuditIso" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isReferensiAuditIsoActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Audit ISO</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiAuditIsoOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- LEVEL 3: Menu Items Audit ISO -->
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiAuditIsoOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/referensi/audit/badan-sertifikasi-iso" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/audit/badan-sertifikasi-iso'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Badan Sertifikasi</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/audit/periode-audit-iso" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/audit/periode-audit-iso'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Periode Audit</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/audit/sk-auditor-iso" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/audit/sk-auditor-iso'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">SK Auditor</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/audit/checklist-iso" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/audit/checklist-iso'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Checklist Audit</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

            <!-- LEVEL 2: Kuesioner -->
            <li>
              <button @click="toggleReferensiKuesioner" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isReferensiKuesionerActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Kuesioner</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiKuesionerOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiKuesionerOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/kuesioner/jenis-soal" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/jenis-soal'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Jenis Soal</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/kuesioner/tipe-jawaban" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/tipe-jawaban'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Tipe Jawaban</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/kuesioner/daftar-pertanyaan" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/daftar-pertanyaan'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Daftar Pertanyaan</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/kuesioner/daftar-responden" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/daftar-responden'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Daftar Responden</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/kuesioner/nilai-index" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/nilai-index'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Nilai Index</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/kuesioner/daftar-rekanan" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/kuesioner/daftar-rekanan'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Daftar Rekanan</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

            <!-- LEVEL 2: Akreditasi -->
            <li>
              <button @click="toggleReferensiAkreditasi" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isReferensiAkreditasiActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Akreditasi</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiAkreditasiOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiAkreditasiOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/level-akses" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/level-akses'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Level Akses</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/jenis-buku" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/jenis-buku'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Jenis Buku</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/edisi-akreditasi" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/edisi-akreditasi'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Edisi Akreditasi</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/butir-akreditasi" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/butir-akreditasi'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Butir Akreditasi</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/dokumen-pendukung" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/dokumen-pendukung'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Dokumen Pendukung</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/komponen-evaluasi-diri" @click="closeMobileSidebar"
                      :class="[
                        'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                        $route.path === '/referensi/akreditasi/komponen-evaluasi-diri'
                          ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                          : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                      ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Komponen Evaluasi Diri</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/edisi-penilaian-spmi" @click="closeMobileSidebar"
                      :class="[
                        'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                        $route.path === '/referensi/akreditasi/edisi-penilaian-spmi'
                          ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                          : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                      ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Edisi Penilaian SPMI</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/elemen-penilaian" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/elemen-penilaian'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Elemen Penilaian</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/setting-hak-akses" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/setting-hak-akses'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Setting Hak Akses</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/jenis-validasi" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/jenis-validasi'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Jenis Validasi</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/akreditasi/setting-validasi" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/akreditasi/setting-validasi'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Setting Validasi</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

            <!-- LEVEL 2: Pelengkap -->
            <li>
              <button @click="toggleReferensiPelengkap" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isReferensiPelengkapActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Pelengkap</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiPelengkapOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiPelengkapOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/referensi/pelengkap/pengumuman" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/pelengkap/pengumuman'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Pengumuman & Berita</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/pelengkap/program-pendidikan" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/pelengkap/program-pendidikan'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Program Pendidikan</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

            <!-- LEVEL 2: Program Kerja -->
            <li>
              <button @click="toggleReferensiProgramKerja" :class="[
                'flex w-full items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors',
                isReferensiProgramKerjaActive
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Program Kerja</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiProgramKerjaOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiProgramKerjaOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/referensi/program-kerja/rencana-strategis" @click="closeMobileSidebar"
                      :class="[
                        'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                        $route.path === '/referensi/program-kerja/rencana-strategis'
                          ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                          : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                      ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Rencana Strategis</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/program-kerja/sasaran-kerja" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/program-kerja/sasaran-kerja'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Sasaran Kerja</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/program-kerja/program" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/program-kerja/program'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Program</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/program-kerja/indikator-kinerja" @click="closeMobileSidebar"
                      :class="[
                        'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                        $route.path === '/referensi/program-kerja/indikator-kinerja'
                          ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                          : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                      ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Indikator Kinerja</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

            <!-- LEVEL 2: Standar Mutu -->
            <li>
              <button @click="toggleReferensiStandarMutu" :class="[
                'flex w-full items-center justify-between px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/referensi/standar-mutu')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Standar Mutu</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', referensiStandarMutuOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="referensiStandarMutuOpen"
                  class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
                  <li>
                    <router-link to="/mutu/referensi/standar-mutu/standar" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/standar-mutu/standar'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Standar</span>
                    </router-link>
                  </li>
                  <li>
                    <router-link to="/mutu/referensi/standar-mutu/periode" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                      $route.path === '/referensi/standar-mutu/periode'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Standar Periode</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>

          </ul>
        </transition>
      </div>

      <!-- Menu Group: Akreditasi -->
      <div class="mb-6">
        <button @click="toggleAkreditasi" :title="!sidebarExpanded && !sidebarMobileOpen ? 'Akreditasi' : ''"
          class="mb-2 flex w-full items-center justify-between rounded-lg px-2 py-2 text-xs font-semibold uppercase text-gray-400 transition-colors hover:bg-gray-100 dark:hover:bg-gray-800">
          <span v-if="sidebarExpanded || sidebarMobileOpen">AKREDITASI</span>
          <span v-else class="flex w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-4 w-4 transition-transform', akreditasiOpen ? 'rotate-180' : '']" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="akreditasiOpen" class="space-y-2 overflow-hidden">
            <!-- Akreditasi Dashboard -->
            <li>
              <router-link to="/mutu/akreditasi" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path === '/akreditasi'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Dashboard</span>
              </router-link>
            </li>

            <!-- Instrumen Akreditasi -->
            <li>
              <router-link to="/mutu/akreditasi/instrumen" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/akreditasi/instrumen')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Instrumen Akreditasi</span>
              </router-link>
            </li>

            <!-- Periode Akreditasi -->
            <li>
              <router-link to="/mutu/akreditasi/periode" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/akreditasi/periode')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Periode Akreditasi</span>
              </router-link>
            </li>

            <!-- Butir Akreditasi -->
            <li>
              <router-link to="/mutu/akreditasi/butir" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/akreditasi/butir')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Butir Akreditasi</span>
              </router-link>
            </li>

            <!-- Pengisian Butir -->
            <li>
              <router-link to="/mutu/akreditasi/pengisian" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/akreditasi/pengisian')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Pengisian Butir</span>
              </router-link>
            </li>

            <!-- Dokumen Akreditasi -->
            <li>
              <router-link to="/mutu/akreditasi/dokumen" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/akreditasi/dokumen')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Dokumen</span>
              </router-link>
            </li>

            <!-- Data Source Mapping -->
            <li>
              <router-link to="/mutu/akreditasi/data-source-mappings" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/mutu/akreditasi/data-source-mappings')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Data Source Mapping</span>
              </router-link>
            </li>

            <!-- Scoring Simulation -->
            <li>
              <router-link to="/mutu/akreditasi/scoring-simulation" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/akreditasi/scoring-simulation')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Simulasi Penilaian</span>
              </router-link>
            </li>

            <!-- Akreditasi Old (Legacy System) with Submenus -->
            <li>
              <button @click="toggleAkreditasiOld"
                :title="!sidebarExpanded && !sidebarMobileOpen ? 'Akreditasi Old' : ''"
                class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-lg transition-colors" :class="[
                  $route.path.startsWith('/mutu/akreditasi-old')
                    ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                    : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
                ]">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <span v-if="sidebarExpanded || sidebarMobileOpen">Akreditasi Old</span>
                </div>
                <svg v-if="sidebarExpanded || sidebarMobileOpen"
                  :class="['h-4 w-4 transition-transform', akreditasiOldOpen ? 'rotate-180' : '']" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- Akreditasi Old Submenus -->
              <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
                enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
                <ul v-show="akreditasiOldOpen" class="space-y-2 overflow-hidden mt-2">
                  <!-- Dashboard -->
                  <li>
                    <router-link to="/mutu/akreditasi-old" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                      $route.path === '/mutu/akreditasi-old'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Dashboard</span>
                    </router-link>
                  </li>

                  <!-- Periodebanpt -->
                  <li>
                    <router-link to="/mutu/akreditasi-old/periode" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                      $route.path.startsWith('/mutu/akreditasi-old/periode')
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Periodebanpt</span>
                    </router-link>
                  </li>

                  <!-- Daftar Pengisian Butir Akreditasi -->
                  <li>
                    <router-link to="/mutu/akreditasi-old/list" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                      $route.path === '/mutu/akreditasi-old/list'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Pengisian Butir Akreditasi</span>
                    </router-link>
                  </li>

                  <!-- Mapping Butir -->
                  <li>
                    <router-link to="/mutu/akreditasi-old/mapping" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                      $route.path === '/mutu/akreditasi-old/mapping'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 10V3L4 14h7v7l9-11h-7z" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Mapping Butir</span>
                    </router-link>
                  </li>

                  <!-- Penilaian Borang -->
                  <li>
                    <router-link to="/mutu/akreditasi-old/penilaian" @click="closeMobileSidebar" :class="[
                      'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                      $route.path === '/mutu/akreditasi-old/penilaian'
                        ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                        : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
                    ]">
                      <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5h6m-6 4h6m-6 4h6m-3 4h3m-8-8h.01M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z" />
                      </svg>
                      <span v-if="sidebarExpanded || sidebarMobileOpen">Penilaian</span>
                    </router-link>
                  </li>
                </ul>
              </transition>
            </li>
          </ul>
        </transition>
      </div>

      <!-- Menu: Settings -->
      <div class="mb-6">
        <ul class="space-y-2">
          <li>
            <router-link to="/settings" @click="closeMobileSidebar"
              :title="!sidebarExpanded && !sidebarMobileOpen ? 'Pengaturan' : ''" :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors',
                $route.path.startsWith('/settings')
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
              <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <span v-if="sidebarExpanded || sidebarMobileOpen">Pengaturan</span>
            </router-link>
          </li>
        </ul>
      </div>
    </nav>

    <!-- User Profile (at bottom) -->
    <div class="border-t border-gray-200 dark:border-gray-800 px-5 py-4">
      <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-gray-50 dark:bg-gray-800">
        <div
          class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold flex-shrink-0">
          {{ userInitials }}
        </div>
        <div v-if="sidebarExpanded || sidebarMobileOpen" class="flex-1 min-w-0">
          <p class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ userName }}</p>
          <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ userRole }}</p>
        </div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useSidebar } from '@/composables/useSidebar';
import { useAuthStore } from '@/stores/auth';

const { sidebarExpanded, sidebarMobileOpen, toggleSidebar, closeMobileSidebar } = useSidebar();
const authStore = useAuthStore();
const $route = useRoute();

const userName = computed(() => authStore.user?.name || 'User');
const userRole = computed(() => authStore.user?.roles?.[0]?.name || 'User');
const userInitials = computed(() => {
  const name = authStore.user?.name || 'U';
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
});

// App settings - use ref for reactivity
const appSettingsRef = ref(window.appSettings || {});
const appName = computed(() => appSettingsRef.value?.name || 'SIM-PM');
const logo = computed(() => appSettingsRef.value?.logo);
const logoDark = computed(() => appSettingsRef.value?.logoDark);
const logoIcon = computed(() => appSettingsRef.value?.logoIcon);

// Detect dark mode
const isDarkMode = ref(false);
const checkDarkMode = () => {
  isDarkMode.value = document.documentElement.classList.contains('dark');
};

// Current logo based on theme
const currentLogo = computed(() => {
  if (isDarkMode.value && logoDark.value) {
    return logoDark.value;
  }
  return logo.value;
});

// Watch for dark mode changes and settings updates
onMounted(() => {
  checkDarkMode();
  const observer = new MutationObserver(checkDarkMode);
  observer.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class']
  });

  // Listen for settings updates
  window.addEventListener('settings-updated', (event) => {
    // Update reactive ref with new settings
    appSettingsRef.value = { ...window.appSettings };
    checkDarkMode();
  });
});

// Collapsible menu states - Level 1
const masterDataOpen = ref(false);
const dokumenOpen = ref(false);
const auditOpen = ref(false);
const spmiOpen = ref(false);
const usersOpen = ref(false);
const ikuOpen = ref(false);
const akreditasiOpen = ref(false);
const akreditasiOldOpen = ref(false);
const referensiOpen = ref(false);

// Level 2 states for nested menus
const auditInternalOpen = ref(true);
const auditIsoOpen = ref(true);
const referensiDokumenOpen = ref(true);
const referensiAuditInternalOpen = ref(true);
const referensiAuditIsoOpen = ref(true);
const referensiKuesionerOpen = ref(true);
const referensiAkreditasiOpen = ref(true);
const referensiPelengkapOpen = ref(true);
const referensiProgramKerjaOpen = ref(true);
const referensiStandarMutuOpen = ref(true);

// Level 1 state for Kuesioner menu
const kuesionerOpen = ref(false);

// Level 2 states for Kuesioner submenu
const kuesionerAkademikOpen = ref(true);
const kuesionerNonAkademikOpen = ref(true);

// Helper function to close all level 1 menus
const closeAllLevel1Menus = () => {
  masterDataOpen.value = false;
  dokumenOpen.value = false;
  auditOpen.value = false;
  spmiOpen.value = false;
  usersOpen.value = false;
  ikuOpen.value = false;
  akreditasiOpen.value = false;
  referensiOpen.value = false;
};

// Toggle functions with accordion behavior
const toggleMasterData = () => {
  if (!masterDataOpen.value) {
    closeAllLevel1Menus();
  }
  masterDataOpen.value = !masterDataOpen.value;
  localStorage.setItem('sidebar_activeMenu', masterDataOpen.value ? 'masterData' : '');
};

const toggleDokumen = () => {
  if (!dokumenOpen.value) {
    closeAllLevel1Menus();
  }
  dokumenOpen.value = !dokumenOpen.value;
  localStorage.setItem('sidebar_activeMenu', dokumenOpen.value ? 'dokumen' : '');
};

const toggleAudit = () => {
  if (!auditOpen.value) {
    closeAllLevel1Menus();
  }
  auditOpen.value = !auditOpen.value;
  localStorage.setItem('sidebar_activeMenu', auditOpen.value ? 'audit' : '');
};

const toggleSPMI = () => {
  if (!spmiOpen.value) {
    closeAllLevel1Menus();
  }
  spmiOpen.value = !spmiOpen.value;
  localStorage.setItem('sidebar_activeMenu', spmiOpen.value ? 'spmi' : '');
};

const toggleUsers = () => {
  if (!usersOpen.value) {
    closeAllLevel1Menus();
  }
  usersOpen.value = !usersOpen.value;
  localStorage.setItem('sidebar_activeMenu', usersOpen.value ? 'users' : '');
};

const toggleIKU = () => {
  if (!ikuOpen.value) {
    closeAllLevel1Menus();
  }
  ikuOpen.value = !ikuOpen.value;
  localStorage.setItem('sidebar_activeMenu', ikuOpen.value ? 'iku' : '');
};

const toggleAkreditasi = () => {
  if (!akreditasiOpen.value) {
    closeAllLevel1Menus();
  }
  akreditasiOpen.value = !akreditasiOpen.value;
  localStorage.setItem('sidebar_activeMenu', akreditasiOpen.value ? 'akreditasi' : '');
};

const toggleAkreditasiOld = () => {
  akreditasiOldOpen.value = !akreditasiOldOpen.value;
  localStorage.setItem('sidebar_akreditasi_old', akreditasiOldOpen.value);
};

const toggleKuesioner = () => {
  if (!kuesionerOpen.value) {
    closeAllLevel1Menus();
  }
  kuesionerOpen.value = !kuesionerOpen.value;
  localStorage.setItem('sidebar_activeMenu', kuesionerOpen.value ? 'kuesioner' : '');
};

const toggleReferensi = () => {
  if (!referensiOpen.value) {
    closeAllLevel1Menus();
  }
  referensiOpen.value = !referensiOpen.value;
  localStorage.setItem('sidebar_activeMenu', referensiOpen.value ? 'referensi' : '');
};

// Level 2 toggle functions
const toggleAuditInternal = () => {
  auditInternalOpen.value = !auditInternalOpen.value;
  localStorage.setItem('sidebar_audit_internal', auditInternalOpen.value);
};

const toggleAuditIso = () => {
  auditIsoOpen.value = !auditIsoOpen.value;
  localStorage.setItem('sidebar_audit_iso', auditIsoOpen.value);
};

const toggleKuesionerAkademik = () => {
  kuesionerAkademikOpen.value = !kuesionerAkademikOpen.value;
  localStorage.setItem('sidebar_kuesioner_akademik', kuesionerAkademikOpen.value);
};

const toggleKuesionerNonAkademik = () => {
  kuesionerNonAkademikOpen.value = !kuesionerNonAkademikOpen.value;
  localStorage.setItem('sidebar_kuesioner_non_akademik', kuesionerNonAkademikOpen.value);
};

const toggleReferensiDokumen = () => {
  referensiDokumenOpen.value = !referensiDokumenOpen.value;
  localStorage.setItem('sidebar_referensi_dokumen', referensiDokumenOpen.value);
};

const toggleReferensiAuditInternal = () => {
  referensiAuditInternalOpen.value = !referensiAuditInternalOpen.value;
  localStorage.setItem('sidebar_referensi_audit_internal', referensiAuditInternalOpen.value);
};

const toggleReferensiAuditIso = () => {
  referensiAuditIsoOpen.value = !referensiAuditIsoOpen.value;
  localStorage.setItem('sidebar_referensi_audit_iso', referensiAuditIsoOpen.value);
};

const toggleReferensiKuesioner = () => {
  referensiKuesionerOpen.value = !referensiKuesionerOpen.value;
  localStorage.setItem('sidebar_referensi_kuesioner', referensiKuesionerOpen.value);
};

const toggleReferensiAkreditasi = () => {
  referensiAkreditasiOpen.value = !referensiAkreditasiOpen.value;
  localStorage.setItem('sidebar_referensi_akreditasi', referensiAkreditasiOpen.value);
};

const toggleReferensiPelengkap = () => {
  referensiPelengkapOpen.value = !referensiPelengkapOpen.value;
  localStorage.setItem('sidebar_referensi_pelengkap', referensiPelengkapOpen.value);
};

const toggleReferensiProgramKerja = () => {
  referensiProgramKerjaOpen.value = !referensiProgramKerjaOpen.value;
  localStorage.setItem('sidebar_referensi_program_kerja', referensiProgramKerjaOpen.value);
};

const toggleReferensiStandarMutu = () => {
  referensiStandarMutuOpen.value = !referensiStandarMutuOpen.value;
  localStorage.setItem('sidebar_referensi_standar_mutu', referensiStandarMutuOpen.value);
};

// Active state checkers
const isAuditInternalActive = computed(() => {
  return $route.path.startsWith('/audit/internal') || $route.path.startsWith('/referensi/audit-internal');
});

const isAuditIsoActive = computed(() => {
  return $route.path.startsWith('/audit/iso') || $route.path.startsWith('/referensi/audit-iso');
});

const isReferensiDokumenActive = computed(() => {
  return $route.path.startsWith('/referensi/jenis-dokumen');
});

const isReferensiAuditInternalActive = computed(() => {
  return $route.path.startsWith('/referensi/audit-internal');
});

const isReferensiAuditIsoActive = computed(() => {
  return $route.path.startsWith('/referensi/audit-iso');
});

// Computed property untuk menu Kuesioner di dalam Referensi (jenis-soal, tipe-jawaban, dll)
const isReferensiKuesionerActive = computed(() => {
  const referensiKuesionerPaths = [
    '/kuesioner/jenis-soal',
    '/kuesioner/tipe-jawaban',
    '/kuesioner/daftar-pertanyaan',
    '/kuesioner/daftar-responden',
    '/kuesioner/nilai-index',
    '/kuesioner/daftar-rekanan'
  ];
  return referensiKuesionerPaths.some(path => $route.path.startsWith(path));
});

// Computed property untuk menu Kuesioner Akademik di menu group Kuesioner
const isKuesionerAkademikMenuActive = computed(() => {
  const akademikPaths = [
    '/kuesioner/periode-kuesioner',
    '/kuesioner/soal-kuesioner',
    '/kuesioner/hasil-ikmkd',
    '/kuesioner/rekap-elearning'
  ];
  return akademikPaths.some(path => $route.path.startsWith(path));
});

const isReferensiAkreditasiActive = computed(() => {
  return $route.path.startsWith('/referensi/akreditasi');
});

const isReferensiPelengkapActive = computed(() => {
  return $route.path.startsWith('/referensi/pelengkap');
});

const isReferensiProgramKerjaActive = computed(() => {
  return $route.path.startsWith('/referensi/program-kerja');
});

const isKuesionerAkademikActive = computed(() => {
  // Kuesioner Non Akademik: periode-kuesioner-non-akademik, daftar-kuesioner, hasil-kuesioner-non-akademik, statistik-kuesioner-non-akademik
  const nonAkademikPaths = [
    '/kuesioner/periode-kuesioner-non-akademik',
    '/kuesioner/daftar-kuesioner',
    '/kuesioner/hasil-kuesioner-non-akademik',
    '/kuesioner/statistik-kuesioner-non-akademik'
  ];
  return nonAkademikPaths.some(path => $route.path.startsWith(path));
});

const isKuesionerNonAkademikActive = computed(() => {
  return $route.path.startsWith('/kuesioner/non-akademik');
});

// Load saved states from localStorage
onMounted(() => {
  // Load active menu from localStorage (accordion behavior)
  const savedActiveMenu = localStorage.getItem('sidebar_activeMenu');

  if (savedActiveMenu) {
    switch (savedActiveMenu) {
      case 'masterData':
        masterDataOpen.value = true;
        break;
      case 'dokumen':
        dokumenOpen.value = true;
        break;
      case 'audit':
        auditOpen.value = true;
        break;
      case 'spmi':
        spmiOpen.value = true;
        break;
      case 'users':
        usersOpen.value = true;
        break;
      case 'iku':
        ikuOpen.value = true;
        break;
      case 'akreditasi':
        akreditasiOpen.value = true;
        break;
      case 'referensi':
        referensiOpen.value = true;
        break;
      case 'kuesioner':
        kuesionerOpen.value = true;
        break;
    }
  }

  // Auto-open menu group based on current route
  if ($route.path.startsWith('/kuesioner/')) {
    kuesionerOpen.value = true;
  }

  // Level 2 states
  const savedAuditInternal = localStorage.getItem('sidebar_audit_internal');
  const savedAuditIso = localStorage.getItem('sidebar_audit_iso');
  const savedRefDokumen = localStorage.getItem('sidebar_referensi_dokumen');
  const savedRefAuditInternal = localStorage.getItem('sidebar_referensi_audit_internal');
  const savedRefAuditIso = localStorage.getItem('sidebar_referensi_audit_iso');
  const savedRefKuesioner = localStorage.getItem('sidebar_referensi_kuesioner');
  const savedRefAkreditasi = localStorage.getItem('sidebar_referensi_akreditasi');

  if (savedAuditInternal !== null) auditInternalOpen.value = savedAuditInternal === 'true';
  if (savedAuditIso !== null) auditIsoOpen.value = savedAuditIso === 'true';
  if (savedRefDokumen !== null) referensiDokumenOpen.value = savedRefDokumen === 'true';
  if (savedRefAuditInternal !== null) referensiAuditInternalOpen.value = savedRefAuditInternal === 'true';
  if (savedRefAuditIso !== null) referensiAuditIsoOpen.value = savedRefAuditIso === 'true';
  if (savedRefKuesioner !== null) referensiKuesionerOpen.value = savedRefKuesioner === 'true';
  if (savedRefAkreditasi !== null) referensiAkreditasiOpen.value = savedRefAkreditasi === 'true';

  const savedRefPelengkap = localStorage.getItem('sidebar_referensi_pelengkap');
  if (savedRefPelengkap !== null) referensiPelengkapOpen.value = savedRefPelengkap === 'true';

  const savedRefProgramKerja = localStorage.getItem('sidebar_referensi_program_kerja');
  if (savedRefProgramKerja !== null) referensiProgramKerjaOpen.value = savedRefProgramKerja === 'true';

  const savedRefStandarMutu = localStorage.getItem('sidebar_referensi_standar_mutu');
  if (savedRefStandarMutu !== null) referensiStandarMutuOpen.value = savedRefStandarMutu === 'true';

  const savedKuesionerAkademik = localStorage.getItem('sidebar_kuesioner_akademik');
  if (savedKuesionerAkademik !== null) kuesionerAkademikOpen.value = savedKuesionerAkademik === 'true';

  const savedKuesionerNonAkademik = localStorage.getItem('sidebar_kuesioner_non_akademik');
  if (savedKuesionerNonAkademik !== null) kuesionerNonAkademikOpen.value = savedKuesionerNonAkademik === 'true';

  // Auto-open submenu based on current route
  // Menu Kuesioner di Referensi (jenis-soal, tipe-jawaban, dll)
  if (isReferensiKuesionerActive.value) {
    referensiOpen.value = true;
    referensiKuesionerOpen.value = true;
  }
  // Menu Kuesioner Akademik di menu group Kuesioner
  if (isKuesionerAkademikMenuActive.value) {
    kuesionerOpen.value = true;
    referensiKuesionerOpen.value = true;
  }
  // Menu Kuesioner Non Akademik di menu group Kuesioner
  if (isKuesionerAkademikActive.value) {
    kuesionerOpen.value = true;
    kuesionerAkademikOpen.value = true;
  }
});
</script>
