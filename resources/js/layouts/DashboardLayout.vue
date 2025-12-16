<template>
    <div class="dashboard-layout">
        <!-- Top Navigation Bar -->
        <nav class="top-navbar">
            <div class="navbar-container">
                <!-- Left: Logo & Module Name -->
                <div class="navbar-left">
                    <div class="module-info">
                        <!-- Logo Image or Icon -->
                        <img v-if="logoIcon || currentLogo" :src="logoIcon || currentLogo" :alt="appName"
                            class="module-logo" />
                        <!-- Fallback Icon -->
                        <svg v-else class="module-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span class="module-name">Dashboard</span>
                    </div>
                </div>

                <!-- Center: Navigation Menu -->
                <div class="navbar-center">
                    <div class="nav-menu">
                        <router-link v-for="item in menuItems" :key="item.path" :to="item.path" class="nav-item"
                            :class="{ 'active': isActive(item.path) }">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path v-if="item.icon === 'users'" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                <path v-else-if="item.icon === 'academic'" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                <path v-else-if="item.icon === 'usergroup'" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                <path v-else-if="item.icon === 'chart'" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                <path v-else-if="item.icon === 'clipboard'" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                <path v-else-if="item.icon === 'badge'" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                            <span>{{ item.label }}</span>
                        </router-link>
                    </div>
                </div>

                <!-- Right: User Menu -->
                <div class="navbar-right">
                    <button @click="toggleUserMenu" class="user-menu-button">
                        <div class="user-avatar">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <span class="user-name">{{ userName }}</span>
                        <svg class="dropdown-icon" :class="{ 'rotate': showUserMenu }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- User Dropdown Menu -->
                    <transition name="dropdown">
                        <div v-if="showUserMenu" class="user-dropdown">
                            <router-link to="/mutu/profile" class="dropdown-item">
                                <svg class="dropdown-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profile
                            </router-link>
                            <router-link to="/module-selection" class="dropdown-item">
                                <svg class="dropdown-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                Switch Module
                            </router-link>
                            <div class="dropdown-divider"></div>
                            <button @click="handleLogout" class="dropdown-item logout">
                                <svg class="dropdown-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Logout
                            </button>
                        </div>
                    </transition>
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="main-content">
            <router-view />
        </main>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

// State
const showUserMenu = ref(false);

// App settings for logo
const appSettingsRef = ref(window.appSettings || {});
const appName = computed(() => appSettingsRef.value?.name || 'Dashboard');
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

// Computed
const userName = computed(() => authStore.user?.name || 'User');

// Menu Items
const menuItems = ref([
    {
        path: '/dashboard',
        label: 'Mahasiswa',
        icon: 'users'
    },
    {
        path: '/dashboard/dosen',
        label: 'Dosen',
        icon: 'academic'
    },
    {
        path: '/dashboard/tendik',
        label: 'Tendik',
        icon: 'usergroup'
    },
    {
        path: '/dashboard/kpi',
        label: 'KPI',
        icon: 'chart'
    },
    {
        path: '/dashboard/audit',
        label: 'Audit',
        icon: 'clipboard'
    },
    {
        path: '/dashboard/akreditasi',
        label: 'Akreditasi',
        icon: 'badge'
    }
]);

// Methods
const isActive = (path) => {
    // Exact match for root dashboard
    if (path === '/dashboard') {
        return route.path === '/dashboard';
    }
    // For other paths, check if current path starts with it
    return route.path === path || route.path.startsWith(path + '/');
};

const toggleUserMenu = () => {
    showUserMenu.value = !showUserMenu.value;
};

const closeUserMenu = (event) => {
    if (!event.target.closest('.user-menu-button') && !event.target.closest('.user-dropdown')) {
        showUserMenu.value = false;
    }
};

const handleLogout = async () => {
    try {
        await authStore.logout();
        router.push('/login');
    } catch (error) {
        console.error('Logout error:', error);
    }
};

// Lifecycle
onMounted(() => {
    document.addEventListener('click', closeUserMenu);

    // Check dark mode
    checkDarkMode();
    const observer = new MutationObserver(checkDarkMode);
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });

    // Listen for settings updates
    window.addEventListener('settings-updated', (event) => {
        appSettingsRef.value = { ...window.appSettings };
        checkDarkMode();
    });
});

onUnmounted(() => {
    document.removeEventListener('click', closeUserMenu);
});

</script>

<style scoped>
.dashboard-layout {
    min-height: 100vh;
    background-color: #f9fafb;
}

/* Top Navigation Bar */
.top-navbar {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.navbar-container {
    max-width: 1920px;
    margin: 0 auto;
    padding: 0 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 64px;
}

/* Navbar Left */
.navbar-left {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.module-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: white;
}

.module-logo {
    height: 32px;
    width: auto;
    max-width: 40px;
    object-fit: contain;
}

.module-icon {
    width: 28px;
    height: 28px;
}

.module-name {
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: -0.025em;
}

/* Navbar Center - Navigation Menu */
.navbar-center {
    flex: 1;
    display: flex;
    justify-content: center;
    max-width: 800px;
    margin: 0 2rem;
}

.nav-menu {
    display: flex;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.1);
    padding: 0.5rem;
    border-radius: 12px;
    backdrop-filter: blur(10px);
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.nav-item:hover {
    background: rgba(255, 255, 255, 0.15);
    color: white;
}

.nav-item.active {
    background: white;
    color: #1e40af;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.nav-icon {
    width: 18px;
    height: 18px;
}

/* Navbar Right - User Menu */
.navbar-right {
    position: relative;
}

.user-menu-button {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    border-radius: 12px;
    color: white;
    cursor: pointer;
    transition: all 0.2s ease;
    backdrop-filter: blur(10px);
}

.user-menu-button:hover {
    background: rgba(255, 255, 255, 0.2);
}

.user-avatar {
    width: 32px;
    height: 32px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.user-avatar svg {
    width: 20px;
    height: 20px;
}

.user-name {
    font-weight: 500;
    font-size: 0.875rem;
}

.dropdown-icon {
    width: 16px;
    height: 16px;
    transition: transform 0.2s ease;
}

.dropdown-icon.rotate {
    transform: rotate(180deg);
}

/* User Dropdown */
.user-dropdown {
    position: absolute;
    top: calc(100% + 0.5rem);
    right: 0;
    min-width: 200px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    padding: 0.5rem;
    z-index: 1001;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: #374151;
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
    cursor: pointer;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
}

.dropdown-item:hover {
    background: #f3f4f6;
    color: #1e40af;
}

.dropdown-item.logout {
    color: #dc2626;
}

.dropdown-item.logout:hover {
    background: #fee2e2;
    color: #dc2626;
}

.dropdown-item-icon {
    width: 18px;
    height: 18px;
}

.dropdown-divider {
    height: 1px;
    background: #e5e7eb;
    margin: 0.5rem 0;
}

/* Dropdown Transition */
.dropdown-enter-active,
.dropdown-leave-active {
    transition: all 0.2s ease;
}

.dropdown-enter-from,
.dropdown-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

/* Main Content */
.main-content {
    min-height: calc(100vh - 64px);
}

/* Responsive */
@media (max-width: 1024px) {
    .navbar-center {
        margin: 0 1rem;
    }

    .nav-menu {
        gap: 0.25rem;
    }

    .nav-item {
        padding: 0.5rem 0.875rem;
        font-size: 0.8125rem;
    }

    .nav-item span {
        display: none;
    }

    .nav-icon {
        width: 20px;
        height: 20px;
    }
}

@media (max-width: 768px) {
    .navbar-container {
        padding: 0 0.75rem;
        gap: 0.5rem;
    }

    .module-logo {
        height: 28px;
        max-width: 32px;
    }

    .module-name {
        display: none;
    }

    .navbar-center {
        flex: 1;
        margin: 0;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .navbar-center::-webkit-scrollbar {
        display: none;
    }

    .nav-menu {
        padding: 0.25rem;
        gap: 0.25rem;
        display: inline-flex;
        background: rgba(255, 255, 255, 0.12);
    }

    .nav-item {
        padding: 0.5rem 0.625rem;
        min-width: 44px;
        justify-content: center;
        flex-shrink: 0;
    }

    .nav-item span {
        display: none;
    }

    .nav-icon {
        width: 20px;
        height: 20px;
    }

    .user-name {
        display: none;
    }

    .user-menu-button {
        padding: 0.5rem;
    }
}

@media (max-width: 640px) {
    .navbar-container {
        height: 56px;
        padding: 0 0.5rem;
    }

    .navbar-left {
        gap: 0.5rem;
    }

    .module-icon {
        width: 24px;
        height: 24px;
    }

    .nav-menu {
        padding: 0.25rem;
        gap: 0.125rem;
    }

    .nav-item {
        padding: 0.5rem;
        min-width: 40px;
        border-radius: 6px;
    }

    .nav-icon {
        width: 18px;
        height: 18px;
    }

    .user-menu-button {
        padding: 0.375rem;
    }

    .user-avatar {
        width: 28px;
        height: 28px;
    }

    .user-avatar svg {
        width: 18px;
        height: 18px;
    }

    .dropdown-icon {
        display: none;
    }
}
</style>
