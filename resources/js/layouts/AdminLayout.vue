<template>
    <div class="admin-layout">
        <!-- Top Navigation Bar -->
        <nav class="top-navbar">
            <div class="navbar-container">
                <!-- Left: Logo -->
                <div class="navbar-left">
                    <div class="module-info">
                        <!-- Logo Image -->
                        <img v-if="currentLogo" :src="currentLogo" :alt="appName" class="module-logo" />
                        <!-- Fallback Icon -->
                        <svg v-else class="module-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Center: Navigation Menu -->
                <div class="navbar-center">
                    <div class="nav-menu">
                        <!-- Dynamic Menu from Database -->
                        <template v-for="menu in menuItems" :key="menu.idmenu">
                            <!-- Menu without children (direct link) -->
                            <router-link v-if="!menu.children || menu.children.length === 0" :to="menu.namafile || '#'"
                                class="nav-item" :class="{ 'active': isActive(menu.namafile) }">
                                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        :d="getMenuIcon(menu.namamenu)" />
                                </svg>
                                <span>{{ menu.namamenu }}</span>
                            </router-link>

                            <!-- Menu with children (dropdown) -->
                            <div v-else class="nav-item-dropdown" @mouseenter="openDropdown('menu_' + menu.idmenu)"
                                @mouseleave="closeDropdown">
                                <button class="nav-item"
                                    :class="{ 'active': menu.namafile && isActiveGroup(menu.namafile) }">
                                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            :d="getMenuIcon(menu.namamenu)" />
                                    </svg>
                                    <span>{{ menu.namamenu }}</span>
                                    <svg class="dropdown-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <transition name="dropdown">
                                    <div v-if="activeDropdown === 'menu_' + menu.idmenu" class="dropdown-menu">
                                        <router-link v-for="child in menu.children" :key="child.idmenu"
                                            :to="child.namafile || '#'" class="dropdown-item">
                                            {{ child.namamenu }}
                                        </router-link>
                                    </div>
                                </transition>
                            </div>
                        </template>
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
import axios from 'axios';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

// State
const showUserMenu = ref(false);
const activeDropdown = ref(null);
const menuItems = ref([]);

// App settings for logo
const appSettingsRef = ref(window.appSettings || {});
const appName = computed(() => appSettingsRef.value?.name || 'Admin');
const logo = computed(() => appSettingsRef.value?.logo);
const logoDark = computed(() => appSettingsRef.value?.logoDark);

// Detect dark mode
const isDarkMode = ref(false);
const checkDarkMode = () => {
    isDarkMode.value = document.documentElement.classList.contains('dark');
};

// Current logo - only use logo column (not logoIcon)
const currentLogo = computed(() => {
    if (isDarkMode.value && logoDark.value) {
        return logoDark.value;
    }
    return logo.value;
});

// Computed
const userName = computed(() => authStore.user?.name || authStore.user?.userdesc || 'User');

// Methods
const isActive = (path) => {
    return route.path === path;
};

const isActiveGroup = (pathPrefix) => {
    return route.path.startsWith(pathPrefix);
};

const openDropdown = (dropdownName) => {
    activeDropdown.value = dropdownName;
};

const closeDropdown = () => {
    activeDropdown.value = null;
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

// Load menu from database
const loadNavigationMenu = async () => {
    try {
        const response = await axios.get('/api/admin/menu/navigation', {
            params: { kodemodul: 'ADMIN' }
        });
        if (response.data.success) {
            menuItems.value = response.data.data;
        }
    } catch (error) {
        console.error('Failed to load navigation menu:', error);
        // Fallback to hardcoded menu if API fails
        menuItems.value = [];
    }
};

// Get icon for menu item based on name
const getMenuIcon = (menuName) => {
    const iconMap = {
        'Home': 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'Manage User': 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
        'Referensi': 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        'Akses Menu': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'Administrasi': 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
    };
    return iconMap[menuName] || 'M4 6h16M4 12h16M4 18h16';
};

// Lifecycle
onMounted(() => {
    document.addEventListener('click', closeUserMenu);
    loadNavigationMenu();

    // Check dark mode
    checkDarkMode();
    const observer = new MutationObserver(checkDarkMode);
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });

    // Listen for settings updates
    window.addEventListener('settings-updated', () => {
        appSettingsRef.value = { ...window.appSettings };
        checkDarkMode();
    });
});

onUnmounted(() => {
    document.removeEventListener('click', closeUserMenu);
});
</script>

<style scoped>
.admin-layout {
    min-height: 100vh;
    background-color: #f9fafb;
}

/* Top Navigation Bar */
.top-navbar {
    background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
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
    height: 40px;
    width: auto;
    max-width: 200px;
    object-fit: contain;
}

.module-icon {
    width: 32px;
    height: 32px;
}

/* Navbar Center - Navigation Menu */
.navbar-center {
    flex: 1;
    display: flex;
    justify-content: center;
    max-width: 900px;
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

.nav-item-dropdown {
    position: relative;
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
    border: none;
    background: none;
    cursor: pointer;
}

.nav-item:hover {
    background: rgba(255, 255, 255, 0.15);
    color: white;
}

.nav-item.active {
    background: white;
    color: #7c3aed;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.nav-icon {
    width: 18px;
    height: 18px;
}

.dropdown-arrow {
    width: 14px;
    height: 14px;
    transition: transform 0.2s ease;
}

.nav-item:hover .dropdown-arrow {
    transform: rotate(180deg);
}

/* Dropdown Menu */
.dropdown-menu {
    position: absolute;
    top: calc(100% + 0.5rem);
    left: 0;
    min-width: 180px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    padding: 0.5rem;
    z-index: 1001;
}

.dropdown-item {
    display: block;
    padding: 0.75rem 1rem;
    color: #374151;
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background: #f3f4f6;
    color: #7c3aed;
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

.user-dropdown .dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
}

.user-dropdown .dropdown-item.logout {
    color: #dc2626;
}

.user-dropdown .dropdown-item.logout:hover {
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
}

@media (max-width: 768px) {
    .navbar-container {
        padding: 0 0.75rem;
        gap: 0.5rem;
    }

    .module-logo {
        height: 32px;
        max-width: 150px;
    }

    .navbar-center {
        flex: 1;
        margin: 0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .navbar-center::-webkit-scrollbar {
        display: none;
    }

    .nav-menu {
        padding: 0.25rem;
        gap: 0.25rem;
        display: inline-flex;
    }

    .nav-item span {
        display: none;
    }

    .dropdown-arrow {
        display: none;
    }

    .user-name {
        display: none;
    }

    .user-menu-button {
        padding: 0.5rem;
    }
}
</style>
