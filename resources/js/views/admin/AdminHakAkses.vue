<template>
    <div class="admin-hak-akses">
        <!-- Header -->
        <div class="page-header">
            <h1>🔐 Hak Akses Menu</h1>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group">
                    <label>Modul :</label>
                    <select v-model="selectedModul" @change="loadMenuAccess" class="form-select">
                        <option value="">-- Pilih Modul --</option>
                        <option v-for="modul in modulList" :key="modul.kodemodul" :value="modul.kodemodul">
                            {{ modul.namamodul }}
                        </option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Role :</label>
                    <select v-model="selectedRole" @change="loadMenuAccess" class="form-select">
                        <option value="">-- Pilih Role --</option>
                        <option v-for="role in roleList" :key="role.koderole" :value="role.koderole">
                            {{ role.namarole }}
                        </option>
                    </select>
                </div>

                <button v-if="selectedModul && selectedRole" @click="saveAccess" class="btn-save" :disabled="saving">
                    {{ saving ? 'Menyimpan...' : '💾 Simpan' }}
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="loading-container">
            <div class="spinner"></div>
            <p>Memuat data...</p>
        </div>

        <!-- Access Table -->
        <div v-else-if="selectedModul && selectedRole" class="access-table-container">
            <table class="access-table">
                <thead>
                    <tr>
                        <th class="col-menu">Nama Menu</th>
                        <th class="col-select-all">Select All</th>
                        <th class="col-access">Hak Akses</th>
                    </tr>
                </thead>
                <tbody>
                    <template v-for="menu in flattenedMenu" :key="menu.idmenu">
                        <tr :class="['menu-row', { 'odd': menu.index % 2 === 0 }]">
                            <!-- Column 1: Menu Name -->
                            <td class="cell-menu">
                                <div class="menu-content" :style="{ paddingLeft: (menu.level * 24) + 'px' }">
                                    <button class="btn-toggle" :class="{ 'has-children': menu.hasChildren }"
                                        @click="toggleExpand(menu.idmenu)">
                                        <template v-if="menu.hasChildren">
                                            {{ expandedIds.has(menu.idmenu) ? '⊟' : '⊞' }}
                                        </template>
                                    </button>
                                    <span class="menu-label" :class="{ 'is-parent': menu.hasChildren }">
                                        {{ menu.namamenu }}
                                    </span>
                                </div>
                            </td>

                            <!-- Column 2: Select All -->
                            <td class="cell-select-all">
                                <label class="checkbox-label">
                                    <input type="checkbox" :checked="isAllBasicChecked(menu)"
                                        @change="toggleAllBasic(menu, $event)" />
                                    <span>Semua</span>
                                </label>
                            </td>

                            <!-- Column 3: Access Rights -->
                            <td class="cell-access">
                                <div class="access-group">
                                    <!-- Basic Access -->
                                    <div class="access-section">
                                        <span class="section-label">Dasar:</span>
                                        <label class="checkbox-label">
                                            <input type="checkbox" :checked="menu.access.read"
                                                @change="toggleAccess(menu, 'read', $event)" />
                                            <span>Read</span>
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" :checked="menu.access.insert"
                                                @change="toggleAccess(menu, 'insert', $event)" />
                                            <span>Insert</span>
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" :checked="menu.access.update"
                                                @change="toggleAccess(menu, 'update', $event)" />
                                            <span>Update</span>
                                        </label>
                                        <label class="checkbox-label">
                                            <input type="checkbox" :checked="menu.access.delete"
                                                @change="toggleAccess(menu, 'delete', $event)" />
                                            <span>Delete</span>
                                        </label>
                                    </div>

                                    <!-- Custom Access -->
                                    <div v-if="menu.customAccessList.length > 0" class="access-section">
                                        <span class="section-label">Custom:</span>
                                        <label v-for="ca in menu.customAccessList" :key="ca.kodeakses"
                                            class="checkbox-label">
                                            <input type="checkbox" :checked="hasCustomAccess(menu, ca.kodeakses)"
                                                @change="toggleAccess(menu, ca.kodeakses, $event)" />
                                            <span>{{ ca.namaakses }}</span>
                                        </label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <div v-if="flattenedMenu.length === 0" class="no-data">
                <p>Tidak ada menu untuk modul ini</p>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="empty-state">
            <div class="empty-icon">🔐</div>
            <p>Pilih Modul dan Role untuk mengelola hak akses</p>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import axios from 'axios';

// State
const loading = ref(false);
const saving = ref(false);
const modulList = ref([]);
const roleList = ref([]);
const selectedModul = ref('');
const selectedRole = ref('');
const menuTree = ref([]);
const expandedIds = reactive(new Set());
const changes = reactive(new Set()); // Track changes: "idmenu_kodeakses_value"

// Computed: Flatten tree for table display
const flattenedMenu = computed(() => {
    const result = [];
    let index = 0;

    const flatten = (items, level, parentExpanded = true) => {
        items.forEach((item) => {
            if (parentExpanded) {
                const hasChildren = item.children && item.children.length > 0;
                result.push({
                    ...item,
                    level,
                    hasChildren,
                    index: index++
                });

                if (hasChildren && expandedIds.has(item.idmenu)) {
                    flatten(item.children, level + 1, true);
                }
            }
        });
    };

    flatten(menuTree.value, 0);
    return result;
});

// Methods
const loadModulList = async () => {
    try {
        const response = await axios.get('/api/admin/hak-akses/modul-list');
        if (response.data.success) {
            modulList.value = response.data.data;
        }
    } catch (err) {
        console.error('Error loading modul list:', err);
    }
};

const loadRoleList = async () => {
    try {
        const response = await axios.get('/api/admin/hak-akses/role-list');
        if (response.data.success) {
            roleList.value = response.data.data;
        }
    } catch (err) {
        console.error('Error loading role list:', err);
    }
};

const loadMenuAccess = async () => {
    if (!selectedModul.value || !selectedRole.value) return;

    loading.value = true;
    changes.clear();

    try {
        const response = await axios.get('/api/admin/hak-akses/menu-access', {
            params: {
                kodemodul: selectedModul.value,
                koderole: selectedRole.value
            }
        });

        if (response.data.success) {
            menuTree.value = response.data.data.menus;
            // Auto expand all root items
            menuTree.value.forEach(menu => expandedIds.add(menu.idmenu));
        }
    } catch (err) {
        console.error('Error loading menu access:', err);
        alert('Gagal memuat hak akses menu');
    } finally {
        loading.value = false;
    }
};

const toggleExpand = (idmenu) => {
    if (expandedIds.has(idmenu)) {
        expandedIds.delete(idmenu);
    } else {
        expandedIds.add(idmenu);
    }
};

const toggleAccess = (menu, kodeakses, event) => {
    const value = event.target.checked ? 1 : 0;
    const changeKey = `${menu.idmenu}_${kodeakses}_${value}`;

    // Remove opposite change if exists
    const oppositeKey = `${menu.idmenu}_${kodeakses}_${value === 1 ? 0 : 1}`;
    changes.delete(oppositeKey);

    // Add current change
    changes.add(changeKey);

    // Update local state
    if (kodeakses === 'read' || kodeakses === 'insert' || kodeakses === 'update' || kodeakses === 'delete') {
        menu.access[kodeakses] = value === 1;
    } else {
        // Custom access
        const customCodes = menu.access.custom.split('');
        if (value === 1) {
            if (!customCodes.includes(kodeakses)) {
                customCodes.push(kodeakses);
            }
        } else {
            const index = customCodes.indexOf(kodeakses);
            if (index > -1) {
                customCodes.splice(index, 1);
            }
        }
        menu.access.custom = customCodes.join('');
    }
};

const isAllBasicChecked = (menu) => {
    return menu.access.read && menu.access.insert && menu.access.update && menu.access.delete;
};

const toggleAllBasic = (menu, event) => {
    const checked = event.target.checked;
    const basicAccess = ['read', 'insert', 'update', 'delete'];

    basicAccess.forEach(access => {
        const value = checked ? 1 : 0;
        const changeKey = `${menu.idmenu}_${access}_${value}`;
        const oppositeKey = `${menu.idmenu}_${access}_${value === 1 ? 0 : 1}`;

        changes.delete(oppositeKey);
        changes.add(changeKey);

        menu.access[access] = checked;
    });
};

const hasCustomAccess = (menu, kodeakses) => {
    return menu.access.custom.includes(kodeakses);
};

const saveAccess = async () => {
    if (changes.size === 0) {
        alert('Tidak ada perubahan untuk disimpan');
        return;
    }

    saving.value = true;

    try {
        const changesString = Array.from(changes).join('|');

        const response = await axios.post('/api/admin/hak-akses/save', {
            koderole: selectedRole.value,
            changes: changesString
        });

        if (response.data.success) {
            alert(response.data.message);
            changes.clear();
            loadMenuAccess(); // Reload to get fresh data
        }
    } catch (err) {
        console.error('Error saving access:', err);
        alert(err.response?.data?.message || 'Gagal menyimpan hak akses');
    } finally {
        saving.value = false;
    }
};

onMounted(() => {
    loadModulList();
    loadRoleList();
});
</script>

<style scoped>
.admin-hak-akses {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 24px 32px;
    margin-bottom: 24px;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.page-header h1 {
    margin: 0;
    font-size: 24px;
    font-weight: 600;
    color: white;
}

.filter-section {
    background: white;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    border: 1px solid #e5e7eb;
}

.filter-row {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 12px;
}

.filter-group label {
    font-size: 14px;
    font-weight: 600;
    color: #374151;
    white-space: nowrap;
}

.form-select {
    padding: 10px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    min-width: 250px;
    background: white;
}

.form-select:focus {
    outline: none;
    border-color: #667eea;
}

.btn-save {
    padding: 10px 24px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    margin-left: auto;
}

.btn-save:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
}

.btn-save:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.loading-container {
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 12px;
}

.spinner {
    width: 48px;
    height: 48px;
    border: 4px solid #e5e7eb;
    border-top-color: #667eea;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: 0 auto 16px;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.access-table-container {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.access-table {
    width: 100%;
    border-collapse: collapse;
}

.access-table thead {
    background: #f8fafc;
    border-bottom: 2px solid #e5e7eb;
}

.access-table th {
    padding: 12px 16px;
    text-align: left;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}

.col-menu {
    width: 200px;
}

.col-select-all {
    width: 100px;
    background: #fef3c7;
    text-align: center;
}

.col-access {
    width: auto;
}

.menu-row {
    border-bottom: 1px solid #e5e7eb;
}

.menu-row:last-child {
    border-bottom: none;
}

.menu-row.odd {
    background: #f9fafb;
}

.menu-row:hover {
    background: #f0f4ff;
}

.cell-menu {
    padding: 0;
    vertical-align: middle;
}

.menu-content {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
}

.btn-toggle {
    width: 20px;
    height: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f0f0f0;
    border: 1px solid #999;
    border-radius: 3px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    color: #333;
    flex-shrink: 0;
    font-family: monospace;
    line-height: 1;
}

.btn-toggle:hover {
    background: #e0e0e0;
}

.btn-toggle:not(.has-children) {
    visibility: hidden;
}

.btn-toggle.has-children {
    color: #0066cc;
    border-color: #0066cc;
    background: #e6f0ff;
}

.menu-label {
    font-size: 14px;
    color: #333;
}

.menu-label.is-parent {
    font-weight: 600;
}

.cell-select-all {
    padding: 10px 12px;
    vertical-align: middle;
    text-align: center;
    background: #fef3c7;
}

.cell-access {
    padding: 10px 12px;
    vertical-align: middle;
}

.access-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.access-section {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.section-label {
    font-size: 12px;
    font-weight: 600;
    color: #6b7280;
    min-width: 50px;
}

.checkbox-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    font-size: 13px;
    color: #374151;
}

.checkbox-label input[type="checkbox"] {
    cursor: pointer;
    width: 16px;
    height: 16px;
}

.checkbox-label span {
    user-select: none;
}

.no-data {
    padding: 60px 20px;
    text-align: center;
    color: #6b7280;
}

.empty-state {
    background: white;
    border-radius: 12px;
    padding: 80px 20px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 16px;
    opacity: 0.3;
}

.empty-state p {
    margin: 0;
    font-size: 16px;
    color: #9ca3af;
}
</style>
