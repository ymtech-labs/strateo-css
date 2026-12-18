<script setup lang="ts">
/**
 * Static live example produced by a ```html demo fence (see
 * markdown/demo-fence.ts): a preview of the HTML above its source.
 */
import { computed } from 'vue';
import DemoFrame from './DemoFrame.vue';

const props = defineProps<{
  /** URI-encoded HTML of the example. */
  html: string;
}>();

const decoded = computed(() => decodeURIComponent(props.html));
</script>

<template>
  <div class="strateo-demo">
    <div class="strateo-demo__toolbar">
      <span>Aperçu</span>
      <span class="strateo-demo__hint">Glisser le coin pour redimensionner</span>
    </div>
    <DemoFrame :html="decoded" />
  </div>
</template>

<style scoped>
.strateo-demo {
  overflow: hidden;
  border: 1px solid var(--vp-c-divider);
  border-bottom: 0;
  border-radius: 8px 8px 0 0;
}

.strateo-demo__toolbar {
  display: flex;
  justify-content: space-between;
  padding: 6px 12px;
  border-bottom: 1px solid var(--vp-c-divider);
  font-size: 12px;
  font-weight: 500;
  color: var(--vp-c-text-2);
  background: var(--vp-c-bg-soft);
}

.strateo-demo__hint {
  color: var(--vp-c-text-3);
}
</style>
