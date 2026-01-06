<template>
  <div class="bg-white rounded-lg shadow p-4 dark:bg-gray-800">
    <div class="flex items-center justify-between gap-4">
      <!-- Previous Button -->
      <button
        @click="$emit('prev')"
        :disabled="!canPrev"
        class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
        title="Previous (Arrow Left)"
      >
        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Previous
      </button>

      <!-- Progress Indicator -->
      <div class="flex-1 text-center">
        <div class="text-sm text-gray-600 dark:text-gray-400">
          <span class="font-semibold text-gray-900 dark:text-white">{{ currentIndex + 1 }}</span>
          <span class="mx-1">/</span>
          <span>{{ totalButir }}</span>
        </div>
        <div v-if="currentButir" class="mt-1 text-xs text-gray-500 dark:text-gray-500">
          Butir: {{ currentButir }}
        </div>
        
        <!-- Progress Bar -->
        <div class="mt-2 w-full bg-gray-200 rounded-full h-1.5 dark:bg-gray-700">
          <div
            class="bg-blue-600 h-1.5 rounded-full transition-all duration-300"
            :style="{ width: progressPercentage + '%' }"
          ></div>
        </div>
      </div>

      <!-- Next Button -->
      <button
        @click="$emit('next')"
        :disabled="!canNext"
        class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
        title="Next (Arrow Right)"
      >
        Next
        <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>
    </div>

    <!-- Keyboard Hint -->
    <div class="mt-3 text-center text-xs text-gray-500 dark:text-gray-500">
      <span class="inline-flex items-center gap-1">
        <kbd class="px-2 py-0.5 text-xs font-semibold text-gray-800 bg-gray-100 border border-gray-200 rounded-lg dark:bg-gray-600 dark:text-gray-100 dark:border-gray-500">←</kbd>
        <span>Previous</span>
        <span class="mx-2">•</span>
        <kbd class="px-2 py-0.5 text-xs font-semibold text-gray-800 bg-gray-100 border border-gray-200 rounded-lg dark:bg-gray-600 dark:text-gray-100 dark:border-gray-500">→</kbd>
        <span>Next</span>
      </span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  currentButir: {
    type: String,
    default: null,
  },
  totalButir: {
    type: Number,
    default: 0,
  },
  currentIndex: {
    type: Number,
    default: 0,
  },
  canPrev: {
    type: Boolean,
    default: false,
  },
  canNext: {
    type: Boolean,
    default: false,
  },
});

defineEmits(['prev', 'next', 'back']);

const progressPercentage = computed(() => {
  if (props.totalButir === 0) return 0;
  return ((props.currentIndex + 1) / props.totalButir) * 100;
});
</script>
