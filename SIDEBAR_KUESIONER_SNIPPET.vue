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
    enter-to-class="max-h-screen opacity-100" leave-active-class="transition-all duration-200 ease-in"
    leave-from-class="max-h-screen opacity-100" leave-to-class="max-h-0 opacity-0">
    <div v-show="referensiKuesionerOpen"
      class="ml-4 mt-2 space-y-2 overflow-hidden border-l-2 border-gray-200 dark:border-gray-700 pl-4">
      
      <!-- LEVEL 3: Kuesioner Akademik -->
      <div>
        <button @click="toggleKuesionerAkademik" :class="[
          'flex w-full items-center justify-between gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
          isKuesionerAkademikActive
            ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
            : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
        ]">
          <span v-if="sidebarExpanded || sidebarMobileOpen">Kuesioner Akademik</span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-3 w-3 transition-transform', kuesionerAkademikOpen ? 'rotate-180' : '']" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        
        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="kuesionerAkademikOpen" class="ml-4 mt-2 space-y-1 overflow-hidden">
            <li>
              <router-link to="/referensi/kuesioner/periode-kuesioner" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/periode-kuesioner'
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
              <router-link to="/referensi/kuesioner/soal-kuesioner" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/soal-kuesioner'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Soal Kuesioner</span>
              </router-link>
            </li>
            <li>
              <router-link to="/referensi/kuesioner/hasil-ikmkd" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/hasil-ikmkd'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Hasil Kuesioner IKMKD</span>
              </router-link>
            </li>
            <li>
              <router-link to="/referensi/kuesioner/rekap-elearning" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/rekap-elearning'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Rekap Kuesioner E-Learning</span>
              </router-link>
            </li>
            <li>
              <router-link to="/referensi/kuesioner/jenis-soal" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/jenis-soal'
                  ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
                  : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
              ]">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span v-if="sidebarExpanded || sidebarMobileOpen">Jenis Soal</span>
              </router-link>
            </li>
          </ul>
        </transition>
      </div>
      
      <!-- LEVEL 3: Kuesioner Non Akademik -->
      <div>
        <button @click="toggleKuesionerNonAkademik" :class="[
          'flex w-full items-center justify-between gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
          isKuesionerNonAkademikActive
            ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-medium'
            : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'
        ]">
          <span v-if="sidebarExpanded || sidebarMobileOpen">Kuesioner Non Akademik</span>
          <svg v-if="sidebarExpanded || sidebarMobileOpen"
            :class="['h-3 w-3 transition-transform', kuesionerNonAkademikOpen ? 'rotate-180' : '']" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        
        <transition enter-active-class="transition-all duration-200 ease-out" enter-from-class="max-h-0 opacity-0"
          enter-to-class="max-h-96 opacity-100" leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="max-h-96 opacity-100" leave-to-class="max-h-0 opacity-0">
          <ul v-show="kuesionerNonAkademikOpen" class="ml-4 mt-2 space-y-1 overflow-hidden">
            <li>
              <router-link to="/referensi/kuesioner/daftar-kuesioner" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/daftar-kuesioner'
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
              <router-link to="/referensi/kuesioner/tipe-jawaban" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/tipe-jawaban'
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
              <router-link to="/referensi/kuesioner/daftar-pertanyaan" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/daftar-pertanyaan'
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
              <router-link to="/referensi/kuesioner/daftar-responden" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/daftar-responden'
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
              <router-link to="/referensi/kuesioner/nilai-index" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/nilai-index'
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
              <router-link to="/referensi/kuesioner/daftar-rekanan" @click="closeMobileSidebar" :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm',
                $route.path === '/referensi/kuesioner/daftar-rekanan'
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
      </div>
      
    </div>
  </transition>
</li>
