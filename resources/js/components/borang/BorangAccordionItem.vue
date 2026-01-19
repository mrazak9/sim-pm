<template>
  <div class="accordion-item-wrapper">
    <!-- Item Button -->
    <div
      :class="[
        'accordion-item-button group flex items-start gap-2 rounded-lg px-3 py-2 text-sm transition-all cursor-pointer',
        isSelected ? 'bg-blue-100 dark:bg-blue-900 text-blue-900 dark:text-blue-100 font-medium' : 'hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300',
        `level-${level}`
      ]"
      :style="{ paddingLeft: `${level * 12}px` }"
      @click="handleClick"
    >
      <!-- Expand/Collapse Icon -->
      <button
        v-if="hasChildren"
        @click.stop="$emit('toggle-expand', item.nobutir)"
        class="flex-shrink-0 mt-0.5 p-0.5 rounded hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
      >
        <svg
          :class="['h-4 w-4 transition-transform duration-200', isExpanded ? 'rotate-90' : '']"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>
      <div v-else class="w-4 flex-shrink-0"></div>

      <!-- Item Content -->
      <div class="flex-1 min-w-0">
        <div class="flex items-start justify-between gap-2">
          <div class="flex-1 min-w-0">
            <div class="font-medium text-xs text-gray-500 dark:text-gray-400">
              {{ item.nobutir }}
            </div>
            <div class="mt-0.5 break-words">
              {{ item.butirbanpt }}
            </div>
          </div>
          
          <!-- Status Badge -->
          <BorangStatusBadge
            v-if="itemStatus"
            :status="itemStatus"
            class="flex-shrink-0"
          />
        </div>

        <!-- Additional Info (for selected item) -->
        <div
          v-if="isSelected && item.uraian"
          class="mt-2 text-xs text-gray-600 dark:text-gray-400 italic"
          v-html="sanitizeHtml(item.uraian)"
        ></div>
      </div>
    </div>

    <!-- Children (Recursive) -->
    <transition
      name="accordion-slide"
      @enter="onEnter"
      @leave="onLeave"
    >
      <div v-if="hasChildren && isExpanded" class="accordion-children">
        <BorangAccordionItem
          v-for="child in item.children"
          :key="child.nobutir"
          :item="child"
          :level="level + 1"
          :status="status"
          :selected-butir="selectedButir"
          :expanded-items="expandedItems"
          @select="$emit('select', $event)"
          @toggle-expand="$emit('toggle-expand', $event)"
        />
      </div>
    </transition>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import BorangStatusBadge from './BorangStatusBadge.vue';

const props = defineProps({
  item: {
    type: Object,
    required: true,
  },
  level: {
    type: Number,
    default: 1,
  },
  status: {
    type: Object,
    default: () => ({}),
  },
  selectedButir: {
    type: String,
    default: null,
  },
  expandedItems: {
    type: Set,
    default: () => new Set(),
  },
});

const emit = defineEmits(['select', 'toggle-expand']);

const hasChildren = computed(() => {
  return props.item.children && props.item.children.length > 0;
});

const isExpanded = computed(() => {
  return props.expandedItems.has(props.item.nobutir);
});

const isSelected = computed(() => {
  return props.selectedButir === props.item.nobutir;
});

const itemStatus = computed(() => {
  return props.status[props.item.nobutir] || null;
});

const handleClick = () => {
  emit('select', props.item.nobutir);
  
  // Auto expand if has children
  if (hasChildren.value && !isExpanded.value) {
    emit('toggle-expand', props.item.nobutir);
  }
};

const sanitizeHtml = (html) => {
  if (!html) return '';
  const parser = new DOMParser();
  const doc = parser.parseFromString(html, 'text/html');

  doc.querySelectorAll('script, style').forEach((el) => el.remove());
  doc.querySelectorAll('*').forEach((el) => {
    [...el.attributes].forEach((attr) => {
      const name = attr.name.toLowerCase();
      const value = attr.value || '';
      if (name.startsWith('on')) {
        el.removeAttribute(attr.name);
      }
      if ((name === 'href' || name === 'src') && value.trim().toLowerCase().startsWith('javascript:')) {
        el.removeAttribute(attr.name);
      }
    });
  });

  return doc.body.innerHTML;
};

// Animation helpers
const onEnter = (el) => {
  el.style.height = '0';
  el.style.overflow = 'hidden';
  // Force reflow
  el.offsetHeight;
  el.style.height = el.scrollHeight + 'px';
};

const onLeave = (el) => {
  el.style.height = el.scrollHeight + 'px';
  el.style.overflow = 'hidden';
  // Force reflow
  el.offsetHeight;
  el.style.height = '0';
};
</script>

<style scoped>
/* Accordion slide animation */
.accordion-slide-enter-active,
.accordion-slide-leave-active {
  transition: height 0.3s ease;
  overflow: hidden;
}

.accordion-slide-enter-from,
.accordion-slide-leave-to {
  height: 0;
}

/* Level indentation visual guide */
.level-1 {
  border-left: 2px solid transparent;
}

.level-2 {
  border-left: 2px solid #e5e7eb;
}

.level-3 {
  border-left: 2px solid #d1d5db;
}

.level-4 {
  border-left: 2px solid #9ca3af;
}

.dark .level-2 {
  border-left-color: #374151;
}

.dark .level-3 {
  border-left-color: #4b5563;
}

.dark .level-4 {
  border-left-color: #6b7280;
}

/* Hover effect for expand button */
.accordion-item-button:hover .expand-button {
  opacity: 1;
}
</style>
