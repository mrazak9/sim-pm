<template>
    <div class="tree-node">
        <div :class="[
            'flex items-center justify-between rounded-lg border p-3 transition-colors',
            'hover:bg-gray-50 dark:hover:bg-gray-700',
            level === 0
                ? 'border-gray-300 bg-white dark:border-gray-600 dark:bg-gray-800'
                : 'border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-750',
            !node.pivot?.is_active && 'opacity-50',
            isDragging && 'opacity-30'
        ]" :style="{ marginLeft: `${level * 24}px` }" draggable="true" @dragstart="handleDragStart"
            @dragend="handleDragEnd" @dragover="handleDragOver" @drop="handleDrop" :data-butir-id="node.id"
            :data-parent-id="node.parent_id || ''">
            <div class="flex flex-1 items-center gap-3">
                <!-- Drag Handle -->
                <div
                    class="drag-handle cursor-grab active:cursor-grabbing flex-shrink-0 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                    </svg>
                </div>
                <!-- Expand/Collapse Button -->
                <button v-if="node.children && node.children.length > 0" @click="toggleExpand"
                    class="flex-shrink-0 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                    <svg class="h-5 w-5 transition-transform" :class="{ 'rotate-90': isExpanded }" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                <div v-else class="w-5 flex-shrink-0"></div>

                <!-- Butir Info -->
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm font-medium text-blue-600 dark:text-blue-400">
                            {{ node.kode }}
                        </span>
                        <span class="font-medium text-gray-900 dark:text-white">
                            {{ node.nama }}
                        </span>
                        <!-- Parent Badge -->
                        <span v-if="isParent"
                            class="inline-flex rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-800 dark:bg-indigo-900 dark:text-indigo-300">
                            Parent
                        </span>
                    </div>
                    <div class="mt-1 flex items-center gap-2">
                        <span v-if="node.kategori"
                            class="inline-flex rounded-full bg-purple-100 px-2 py-0.5 text-xs font-medium text-purple-800 dark:bg-purple-900 dark:text-purple-300">
                            {{ node.kategori }}
                        </span>
                        <!-- Status Badge -->
                        <button @click="$emit('toggle-active', node.id, node.pivot?.is_active)"
                            class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium" :class="node.pivot?.is_active
                                ? 'bg-green-100 text-green-800 hover:bg-green-200 dark:bg-green-900 dark:text-green-300'
                                : 'bg-gray-100 text-gray-800 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300'">
                            <span class="h-2 w-2 rounded-full"
                                :class="node.pivot?.is_active ? 'bg-green-600' : 'bg-gray-600'"></span>
                            {{ node.pivot?.is_active ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </div>
                    <p v-if="node.deskripsi" class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                        {{ truncate(node.deskripsi, 100) }}
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2">
                <!-- Edit Template Pengisian Button - Only show for non-parent butir -->
                <button v-if="!isParent" @click="$emit('edit-template', node)"
                    class="rounded p-1.5 text-purple-600 hover:bg-purple-50 dark:text-purple-400 dark:hover:bg-purple-900/30"
                    title="Edit Template Pengisian">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </button>

                <!-- Edit Butir Button -->
                <button @click="$emit('edit', node)"
                    class="rounded p-1.5 text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900/30"
                    title="Edit Butir & Konfigurasi Data Source">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </button>

                <!-- Toggle Active Button -->
                <button @click="$emit('toggle-active', node.id, node.pivot?.is_active)"
                    :title="node.pivot?.is_active ? 'Nonaktifkan' : 'Aktifkan'"
                    class="rounded p-1.5 text-gray-600 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-900/30">
                    <svg v-if="node.pivot?.is_active" class="h-5 w-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                    <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>

                <!-- Delete Button -->
                <button @click="$emit('delete', node)"
                    class="rounded p-1.5 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/30"
                    title="Hapus">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Children -->
        <div v-if="isExpanded && node.children && node.children.length > 0" class="mt-2 space-y-2">
            <PeriodeButirTreeNode v-for="child in node.children" :key="child.id" :node="child" :level="level + 1"
                @edit="$emit('edit', $event)" @delete="$emit('delete', $event)"
                @toggle-active="$emit('toggle-active', $event)" @edit-template="$emit('edit-template', $event)"
                @reorder="$emit('reorder', $event)" />
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    node: {
        type: Object,
        required: true
    },
    level: {
        type: Number,
        default: 0
    }
})

const emit = defineEmits(['edit', 'delete', 'toggle-active', 'edit-template', 'reorder'])

const isExpanded = ref(true)
const isDragging = ref(false)

// Check if this node is a parent (has children)
const isParent = computed(() => {
    return props.node.children && props.node.children.length > 0
})

const toggleExpand = () => {
    isExpanded.value = !isExpanded.value
}

const truncate = (text, length) => {
    if (!text) return ''
    return text.length > length ? text.substring(0, length) + '...' : text
}

// Drag and Drop handlers
const handleDragStart = (e) => {
    isDragging.value = true
    e.dataTransfer.effectAllowed = 'move'
    e.dataTransfer.setData('text/plain', props.node.id)
    e.target.classList.add('dragging')
}

const handleDragEnd = (e) => {
    isDragging.value = false
    e.target.classList.remove('dragging')
}

const handleDragOver = (e) => {
    e.preventDefault()
    e.dataTransfer.dropEffect = 'move'
}

const handleDrop = (e) => {
    e.preventDefault()
    e.stopPropagation()

    const draggedId = parseInt(e.dataTransfer.getData('text/plain'))
    const targetId = props.node.id

    if (draggedId !== targetId) {
        emit('reorder', { draggedId, targetId })
    }
}
</script>

<style scoped>
.tree-node .dragging {
    opacity: 0.3;
}

.drag-handle {
    cursor: grab;
}

.drag-handle:active {
    cursor: grabbing;
}
</style>
