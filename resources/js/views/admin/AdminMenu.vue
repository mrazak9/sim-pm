<template>
    <div class="admin-menu">
        <!-- Header -->
        <div class="page-header">
            <h1>📋 Daftar Menu</h1>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-row">
                <label>Modul :</label>
                <select v-model="selectedModul" @change="loadMenuTree" class="form-select">
                    <option value="">-- Pilih Modul --</option>
                    <option v-for="modul in modulList" :key="modul.kodemodul" :value="modul.kodemodul">
                        {{ modul.namamodul }}
                    </option>
                </select>
                <button v-if="selectedModul" @click="addRootMenu" class="btn-add-root">
                    <span>➕</span> Tambah Menu Utama
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="loading-container">
            <div class="spinner"></div>
            <p>Memuat data...</p>
        </div>

        <!-- Main Content: 2 Columns -->
        <div v-else-if="selectedModul" class="content-wrapper">
            <!-- Left Column: Menu Table -->
            <div class="tree-column">
                <div class="menu-table" v-if="menuTree.length === 0">
                    <div class="no-data">
                        <p>Belum ada menu</p>
                        <button @click="addRootMenu" class="btn-add-first">Tambah Menu Pertama</button>
                    </div>
                </div>
                <table v-else class="menu-table-grid">
                    <tbody>
                        <template v-for="(menu, idx) in flattenedMenu" :key="menu.idmenu">
                            <tr
                                :class="['menu-row', { 'odd': idx % 2 === 0, 'selected': menu.idmenu === selectedMenuId }]">
                                <td class="cell-menu">
                                    <div class="menu-content" :style="{ paddingLeft: (menu.level * 24) + 'px' }">
                                        <button class="btn-toggle" :class="{ 'has-children': menu.hasChildren }"
                                            @click="toggleExpand(menu.idmenu)">
                                            <template v-if="menu.hasChildren">
                                                {{ expandedIds.has(menu.idmenu) ? '⊟' : '⊞' }}
                                            </template>
                                        </button>
                                        <span class="menu-label"
                                            :class="{ 'is-parent': menu.hasChildren || menu.level === 0 }"
                                            @click="selectMenu(menu)">
                                            {{ menu.namamenu }}
                                        </span>
                                    </div>
                                </td>
                                <td class="cell-actions">
                                    <div class="action-group">
                                        <button class="btn-act" title="Tambah Sub-Menu" @click="addChildMenu(menu)">
                                            <svg width="14" height="14" viewBox="0 0 16 16" fill="#666">
                                                <path
                                                    d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                                            </svg>
                                        </button>
                                        <span class="sep">|</span>
                                        <button class="btn-act" title="Edit" @click="selectMenu(menu)">
                                            <svg width="14" height="14" viewBox="0 0 16 16" fill="#f0ad4e">
                                                <path
                                                    d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
                                            </svg>
                                        </button>
                                        <button class="btn-act btn-del" title="Hapus" @click="deleteMenu(menu)">
                                            <svg width="14" height="14" viewBox="0 0 16 16" fill="#d9534f">
                                                <path
                                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z" />
                                                <path fill-rule="evenodd"
                                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z" />
                                            </svg>
                                        </button>
                                        <span class="sep">|</span>
                                        <button class="btn-act" :class="{ 'disabled': menu.isFirst }"
                                            title="Pindah Ke Atas" @click="moveUp(menu)" :disabled="menu.isFirst">
                                            <svg width="14" height="14" viewBox="0 0 16 16"
                                                :fill="menu.isFirst ? '#ccc' : '#5cb85c'">
                                                <path fill-rule="evenodd"
                                                    d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5z" />
                                            </svg>
                                        </button>
                                        <button class="btn-act" :class="{ 'disabled': menu.isLast }"
                                            title="Pindah Ke Bawah" @click="moveDown(menu)" :disabled="menu.isLast">
                                            <svg width="14" height="14" viewBox="0 0 16 16"
                                                :fill="menu.isLast ? '#ccc' : '#5cb85c'">
                                                <path fill-rule="evenodd"
                                                    d="M8 1a.5.5 0 0 1 .5.5v11.793l3.146-3.147a.5.5 0 0 1 .708.708l-4 4a.5.5 0 0 1-.708 0l-4-4a.5.5 0 0 1 .708-.708L7.5 13.293V1.5A.5.5 0 0 1 8 1z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Right Column: Form Editor -->
            <div class="form-column">
                <div v-if="!selectedMenuId && !isAddingNew" class="form-placeholder">
                    <div class="placeholder-icon">✏️</div>
                    <p>Pilih menu dari daftar untuk mengedit</p>
                    <p class="placeholder-hint">atau klik tombol ➕ untuk menambah menu baru</p>
                </div>

                <div v-else class="form-content">
                    <div class="form-header">
                        <h3>{{ isAddingNew ? '➕ Tambah Menu Baru' : '✏️ Edit Menu' }}</h3>
                    </div>

                    <div class="form-body">
                        <div class="form-group" v-if="menuForm.parentName">
                            <label>Parent Menu</label>
                            <div class="parent-badge">📁 {{ menuForm.parentName }}</div>
                        </div>

                        <div class="form-group">
                            <label>Label Menu <span class="required">*</span></label>
                            <input v-model="menuForm.namamenu" type="text" class="form-input"
                                placeholder="Masukkan nama menu..." maxlength="100" />
                        </div>

                        <div class="form-group">
                            <label>File/Route</label>
                            <input v-model="menuForm.namafile" type="text" class="form-input"
                                placeholder="Contoh: /admin/users" maxlength="255" />
                        </div>

                        <!-- File Pendukung -->
                        <div v-if="!isAddingNew" class="form-section">
                            <div class="section-header">
                                <h4>📎 File Pendukung</h4>
                                <button @click="showAddFileForm = true" class="btn-section-add"
                                    v-if="!showAddFileForm">+
                                    Tambah</button>
                            </div>

                            <div v-if="showAddFileForm" class="inline-form">
                                <input v-model="newFile" type="text" class="form-input-inline"
                                    placeholder="Nama file..." />
                                <button @click="addFile" class="btn-inline-ok">✓</button>
                                <button @click="showAddFileForm = false; newFile = ''"
                                    class="btn-inline-cancel">✕</button>
                            </div>

                            <div class="item-list" v-if="menuFiles.length > 0">
                                <div v-for="file in menuFiles" :key="file.idmenufile" class="item-row">
                                    <span class="item-icon">📄</span>
                                    <span class="item-text">{{ file.namafile }}</span>
                                    <button @click="deleteFile(file.idmenufile)" class="btn-item-delete">🗑</button>
                                </div>
                            </div>
                            <div v-else class="empty-list">Belum ada file pendukung</div>
                        </div>

                        <!-- Hak Akses Tambahan -->
                        <div v-if="!isAddingNew" class="form-section">
                            <div class="section-header">
                                <h4>🔐 Hak Akses Tambahan</h4>
                                <button @click="showAddAccessForm = true" class="btn-section-add"
                                    v-if="!showAddAccessForm">+
                                    Tambah</button>
                            </div>

                            <div v-if="showAddAccessForm" class="inline-form">
                                <input v-model="newAccess.kodeakses" type="text" class="form-input-code"
                                    placeholder="Kode" maxlength="1" />
                                <input v-model="newAccess.namaakses" type="text" class="form-input-inline"
                                    placeholder="Nama akses..." maxlength="50" />
                                <button @click="addAccess" class="btn-inline-ok">✓</button>
                                <button @click="showAddAccessForm = false; newAccess = { kodeakses: '', namaakses: '' }"
                                    class="btn-inline-cancel">✕</button>
                            </div>

                            <div class="item-list" v-if="menuAccess.length > 0">
                                <div v-for="access in menuAccess" :key="access.idmenuakses" class="item-row">
                                    <span class="access-code">{{ access.kodeakses }}</span>
                                    <span class="item-text">{{ access.namaakses }}</span>
                                    <button @click="deleteAccess(access.idmenuakses)"
                                        class="btn-item-delete">🗑</button>
                                </div>
                            </div>
                            <div v-else class="empty-list">Belum ada hak akses tambahan</div>
                        </div>
                    </div>

                    <div class="form-footer">
                        <button @click="resetForm" class="btn-cancel">Batal</button>
                        <button @click="saveMenu" class="btn-save" :disabled="saving">
                            {{ saving ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </div>
            </div>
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
const selectedModul = ref('');
const menuTree = ref([]);
const selectedMenuId = ref(null);
const isAddingNew = ref(false);
const expandedIds = reactive(new Set());
const showAddFileForm = ref(false);
const showAddAccessForm = ref(false);

const menuForm = ref({
    idmenu: null,
    idmenuparent: null,
    parentName: '',
    namamenu: '',
    namafile: '',
});

const menuFiles = ref([]);
const menuAccess = ref([]);
const newFile = ref('');
const newAccess = ref({ kodeakses: '', namaakses: '' });

// Computed: Flatten tree for table display
const flattenedMenu = computed(() => {
    const result = [];

    const flatten = (items, level, parentExpanded = true) => {
        items.forEach((item, index) => {
            if (parentExpanded) {
                const hasChildren = item.children && item.children.length > 0;
                result.push({
                    ...item,
                    level,
                    hasChildren,
                    isFirst: index === 0,
                    isLast: index === items.length - 1,
                    siblingCount: items.length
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
        const response = await axios.get('/api/admin/menu/modul-list');
        if (response.data.success) {
            modulList.value = response.data.data;
        }
    } catch (err) {
        console.error('Error loading modul list:', err);
    }
};

const loadMenuTree = async () => {
    if (!selectedModul.value) return;
    loading.value = true;
    resetForm();
    try {
        const response = await axios.get('/api/admin/menu', {
            params: { kodemodul: selectedModul.value }
        });
        if (response.data.success) {
            menuTree.value = buildTree(response.data.data);
            // Auto expand all root items
            menuTree.value.forEach(menu => expandedIds.add(menu.idmenu));
        }
    } catch (err) {
        console.error('Error loading menu tree:', err);
        alert('Gagal memuat menu tree');
    } finally {
        loading.value = false;
    }
};

const buildTree = (flatList) => {
    const tree = [];
    const map = {};
    flatList.forEach(item => { map[item.idmenu] = { ...item, children: [] }; });
    flatList.forEach(item => {
        if (item.idmenuparent && map[item.idmenuparent]) {
            map[item.idmenuparent].children.push(map[item.idmenu]);
        } else if (!item.idmenuparent) {
            tree.push(map[item.idmenu]);
        }
    });
    return tree;
};

const toggleExpand = (idmenu) => {
    if (expandedIds.has(idmenu)) expandedIds.delete(idmenu);
    else expandedIds.add(idmenu);
};

const selectMenu = async (menu) => {
    selectedMenuId.value = menu.idmenu;
    isAddingNew.value = false;
    try {
        const response = await axios.get(`/api/admin/menu/${menu.idmenu}`);
        if (response.data.success) {
            const data = response.data.data;
            menuForm.value = {
                idmenu: data.menu.idmenu,
                idmenuparent: data.menu.idmenuparent,
                parentName: '',
                namamenu: data.menu.namamenu,
                namafile: data.menu.namafile || '',
            };
            menuFiles.value = data.files || [];
            menuAccess.value = data.access || [];
        }
    } catch (err) {
        console.error('Error loading menu detail:', err);
        alert('Gagal memuat detail menu');
    }
};

const addRootMenu = () => {
    isAddingNew.value = true;
    selectedMenuId.value = null;
    menuForm.value = { idmenu: null, idmenuparent: null, parentName: '', namamenu: '', namafile: '' };
    menuFiles.value = [];
    menuAccess.value = [];
};

const addChildMenu = (parentMenu) => {
    isAddingNew.value = true;
    selectedMenuId.value = null;
    menuForm.value = {
        idmenu: null,
        idmenuparent: parentMenu.idmenu,
        parentName: parentMenu.namamenu,
        namamenu: '',
        namafile: '',
    };
    menuFiles.value = [];
    menuAccess.value = [];
    expandedIds.add(parentMenu.idmenu);
};

const saveMenu = async () => {
    if (!menuForm.value.namamenu.trim()) { alert('Label menu harus diisi'); return; }
    saving.value = true;
    try {
        const data = {
            kodemodul: selectedModul.value,
            idmenuparent: menuForm.value.idmenuparent,
            namamenu: menuForm.value.namamenu,
            namafile: menuForm.value.namafile,
        };
        let response;
        if (isAddingNew.value) response = await axios.post('/api/admin/menu', data);
        else response = await axios.put(`/api/admin/menu/${menuForm.value.idmenu}`, data);
        if (response.data.success) { alert(response.data.message); loadMenuTree(); resetForm(); }
    } catch (err) {
        console.error('Error saving menu:', err);
        alert(err.response?.data?.message || 'Gagal menyimpan menu');
    } finally { saving.value = false; }
};

const deleteMenu = async (menu) => {
    if (!confirm(`Hapus menu "${menu.namamenu}"?`)) return;
    try {
        const response = await axios.delete(`/api/admin/menu/${menu.idmenu}`);
        if (response.data.success) {
            alert(response.data.message);
            if (selectedMenuId.value === menu.idmenu) resetForm();
            loadMenuTree();
        }
    } catch (err) {
        console.error('Error deleting menu:', err);
        alert(err.response?.data?.message || 'Gagal menghapus menu');
    }
};

const moveUp = (menu) => { alert('Fitur Move Up akan segera ditambahkan'); };
const moveDown = (menu) => { alert('Fitur Move Down akan segera ditambahkan'); };

const addFile = async () => {
    if (!newFile.value.trim()) { alert('Nama file harus diisi'); return; }
    try {
        const response = await axios.post(`/api/admin/menu/${menuForm.value.idmenu}/files`, { namafile: newFile.value });
        if (response.data.success) { newFile.value = ''; showAddFileForm.value = false; selectMenu({ idmenu: menuForm.value.idmenu }); }
    } catch (err) { console.error('Error adding file:', err); alert('Gagal menambahkan file'); }
};

const deleteFile = async (idmenufile) => {
    if (!confirm('Hapus file ini?')) return;
    try {
        const response = await axios.delete(`/api/admin/menu/files/${idmenufile}`);
        if (response.data.success) selectMenu({ idmenu: menuForm.value.idmenu });
    } catch (err) { console.error('Error deleting file:', err); alert('Gagal menghapus file'); }
};

const addAccess = async () => {
    if (!newAccess.value.kodeakses.trim() || !newAccess.value.namaakses.trim()) { alert('Kode dan nama akses harus diisi'); return; }
    try {
        const response = await axios.post(`/api/admin/menu/${menuForm.value.idmenu}/access`, newAccess.value);
        if (response.data.success) { newAccess.value = { kodeakses: '', namaakses: '' }; showAddAccessForm.value = false; selectMenu({ idmenu: menuForm.value.idmenu }); }
    } catch (err) { console.error('Error adding access:', err); alert('Gagal menambahkan hak akses'); }
};

const deleteAccess = async (idmenuakses) => {
    if (!confirm('Hapus hak akses ini?')) return;
    try {
        const response = await axios.delete(`/api/admin/menu/access/${idmenuakses}`);
        if (response.data.success) selectMenu({ idmenu: menuForm.value.idmenu });
    } catch (err) { console.error('Error deleting access:', err); alert('Gagal menghapus hak akses'); }
};

const resetForm = () => {
    isAddingNew.value = false;
    selectedMenuId.value = null;
    menuForm.value = { idmenu: null, idmenuparent: null, parentName: '', namamenu: '', namafile: '' };
    menuFiles.value = [];
    menuAccess.value = [];
    showAddFileForm.value = false;
    showAddAccessForm.value = false;
};

onMounted(() => { loadModulList(); });
</script>


<style scoped>
.admin-menu {
    padding: 20px;
    max-width: 1400px;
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
    gap: 16px;
    flex-wrap: wrap;
}

.filter-row label {
    font-size: 14px;
    font-weight: 600;
    color: #374151;
}

.form-select {
    padding: 10px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    min-width: 280px;
    background: white;
}

.form-select:focus {
    outline: none;
    border-color: #667eea;
}

.btn-add-root {
    padding: 10px 20px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-add-root:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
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

.content-wrapper {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 20px;
    align-items: start;
}

/* Menu Table */
.tree-column {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #d1d5db;
    overflow: hidden;
}

.menu-table {
    min-height: 300px;
}

.menu-table-grid {
    width: 100%;
    border-collapse: collapse;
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

.menu-row.selected {
    background: #e0e7ff;
}

/* Cell Menu - Left side */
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

/* Toggle Button */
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

/* Menu Label */
.menu-label {
    font-size: 14px;
    color: #333;
    cursor: pointer;
    padding: 2px 4px;
}

.menu-label:hover {
    color: #0066cc;
    text-decoration: underline;
}

.menu-label.is-parent {
    font-weight: 600;
}

/* Cell Actions - Right side */
.cell-actions {
    padding: 8px 12px;
    vertical-align: middle;
    text-align: right;
    white-space: nowrap;
    background: rgba(0, 0, 0, 0.02);
    border-left: 1px solid #e5e7eb;
}

.action-group {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.sep {
    color: #ccc;
    font-size: 14px;
    margin: 0 2px;
}

.btn-act {
    width: 26px;
    height: 26px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    padding: 0;
}

.btn-act:hover:not(.disabled) {
    background: rgba(0, 0, 0, 0.08);
}

.btn-act.disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.btn-act svg {
    display: block;
}

/* No Data */
.no-data {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
}

.no-data p {
    margin: 0 0 20px;
}

.btn-add-first {
    padding: 12px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
}

/* Form Column */
.form-column {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    border: 1px solid #e5e7eb;
    overflow: hidden;
    position: sticky;
    top: 20px;
}

.form-placeholder {
    padding: 60px 20px;
    text-align: center;
    color: #9ca3af;
}

.placeholder-icon {
    font-size: 40px;
    margin-bottom: 12px;
    opacity: 0.4;
}

.form-placeholder p {
    margin: 0 0 6px;
    font-size: 13px;
}

.placeholder-hint {
    font-size: 11px !important;
    color: #d1d5db !important;
}

.form-header {
    padding: 14px 18px;
    background: #f8fafc;
    border-bottom: 1px solid #e5e7eb;
}

.form-header h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #1f2937;
}

.form-body {
    padding: 18px;
    max-height: 420px;
    overflow-y: auto;
}

.form-group {
    margin-bottom: 14px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    font-size: 12px;
    color: #374151;
}

.required {
    color: #ef4444;
}

.parent-badge {
    padding: 8px 12px;
    background: #f3f4f6;
    border-radius: 6px;
    font-size: 13px;
    color: #4b5563;
}

.form-input {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 13px;
    box-sizing: border-box;
}

.form-input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-section {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #e5e7eb;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.section-header h4 {
    margin: 0;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}

.btn-section-add {
    padding: 5px 10px;
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    cursor: pointer;
    font-size: 11px;
}

.btn-section-add:hover {
    background: #e5e7eb;
}

.inline-form {
    display: flex;
    gap: 6px;
    margin-bottom: 10px;
}

.form-input-inline {
    flex: 1;
    padding: 7px 10px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    font-size: 12px;
}

.form-input-code {
    width: 45px;
    padding: 7px 10px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    font-size: 12px;
    text-align: center;
}

.btn-inline-ok,
.btn-inline-cancel {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 13px;
}

.btn-inline-ok {
    background: #10b981;
    color: white;
}

.btn-inline-cancel {
    background: #6b7280;
    color: white;
}

.item-list {
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    overflow: hidden;
}

.item-row {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    background: white;
    border-bottom: 1px solid #f3f4f6;
}

.item-row:last-child {
    border-bottom: none;
}

.item-row:hover {
    background: #f9fafb;
}

.item-icon {
    font-size: 13px;
    opacity: 0.7;
}

.item-text {
    flex: 1;
    font-size: 12px;
    color: #374151;
}

.access-code {
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #667eea;
    color: white;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
}

.btn-item-delete {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 11px;
    opacity: 0.5;
}

.btn-item-delete:hover {
    opacity: 1;
}

.empty-list {
    padding: 16px;
    text-align: center;
    color: #9ca3af;
    font-size: 12px;
    background: #f9fafb;
    border: 1px dashed #e5e7eb;
    border-radius: 6px;
}

.form-footer {
    padding: 14px 18px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    background: #f8fafc;
}

.btn-cancel,
.btn-save {
    padding: 9px 20px;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
}

.btn-cancel {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}

.btn-save {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-save:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

@media (max-width: 900px) {
    .content-wrapper {
        grid-template-columns: 1fr;
    }

    .form-column {
        position: static;
    }
}
</style>
