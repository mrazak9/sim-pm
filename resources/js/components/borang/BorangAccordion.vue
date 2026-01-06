<template>
  <div class="borang-accordion space-y-1">
    <div
      v-for="item in structure"
      :key="item.nobutir"
      class="accordion-item"
    >
      <BorangAccordionItem
        :item="item"
        :level="1"
        :status="status"
        :selected-butir="selectedButir"
        :expanded-items="expandedItems"
        @select="$emit('select', $event)"
        @toggle-expand="$emit('toggle-expand', $event)"
      />
    </div>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';
import BorangAccordionItem from './BorangAccordionItem.vue';

defineProps({
  structure: {
    type: Array,
    required: true,
    default: () => [],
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

defineEmits(['select', 'toggle-expand']);
</script>

<style scoped>
.borang-accordion {
  max-height: calc(100vh - 200px);
  overflow-y: auto;
}

/* Custom scrollbar */
.borang-accordion::-webkit-scrollbar {
  width: 6px;
}

.borang-accordion::-webkit-scrollbar-track {
  background: transparent;
}

.borang-accordion::-webkit-scrollbar-thumb {
  background: #cbd5e0;
  border-radius: 3px;
}

.borang-accordion::-webkit-scrollbar-thumb:hover {
  background: #a0aec0;
}

/* Dark mode scrollbar */
.dark .borang-accordion::-webkit-scrollbar-thumb {
  background: #4a5568;
}

.dark .borang-accordion::-webkit-scrollbar-thumb:hover {
  background: #718096;
}
</style>
