<template>
  <span
    :class="badgeClasses"
    class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium"
  >
    {{ badgeText }}
  </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  status: {
    type: String,
    default: 'empty',
    validator: (value) => ['empty', 'partial', 'filled'].includes(value),
  },
});

const badgeClasses = computed(() => {
  switch (props.status) {
    case 'filled':
      return 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
    case 'partial':
      return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
    case 'empty':
    default:
      return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
  }
});

const badgeText = computed(() => {
  switch (props.status) {
    case 'filled':
      return 'Lengkap';
    case 'partial':
      return 'Sebagian';
    case 'empty':
    default:
      return 'Kosong';
  }
});
</script>
