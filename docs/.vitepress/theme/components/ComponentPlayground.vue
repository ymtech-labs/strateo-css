<script setup lang="ts">
/**
 * Interactive demo of a component: controls for its modifiers and states,
 * light / dark theme, viewport width, live preview and the generated HTML.
 */
import { computed, ref } from 'vue';
import { type Control, type Render, initialState } from '../utils/controls';
import DemoFrame, { type DemoTheme } from './DemoFrame.vue';

const props = withDefaults(
  defineProps<{
    controls?: readonly Control[];
    render: Render;
    minHeight?: number;
  }>(),
  { controls: () => [], minHeight: 0 },
);

const WIDTHS = [
  { label: 'Mobile', value: 375 },
  { label: 'Tablette', value: 768 },
  { label: 'Fluide', value: null },
] as const;

const THEMES = [
  { label: 'Auto', value: null },
  { label: 'Clair', value: 'light' },
  { label: 'Sombre', value: 'dark' },
] as const;

const state = ref({ ...initialState(props.controls) });
const width = ref<number | null>(null);
const theme = ref<DemoTheme | null>(null);
const copied = ref(false);

const html = computed(() => props.render(state.value));

const copy = async (): Promise<void> => {
  await navigator.clipboard.writeText(html.value);
  copied.value = true;
  setTimeout(() => (copied.value = false), 1500);
};
</script>

<template>
  <div class="playground">
    <div v-if="controls.length" class="playground__controls">
      <label v-for="control in controls" :key="control.name" class="playground__control">
        <span class="playground__label">{{ control.label }}</span>
        <select
          v-if="control.type === 'select'"
          v-model="state[control.name]"
          class="playground__select"
        >
          <option v-for="option in control.options" :key="option.value" :value="option.value">
            {{ option.label }}
          </option>
        </select>
        <input v-else v-model="state[control.name]" type="checkbox" class="playground__checkbox" />
      </label>
    </div>

    <div class="playground__toolbar">
      <div class="playground__group" role="group" aria-label="Largeur de l'aperçu">
        <button
          v-for="option in WIDTHS"
          :key="option.label"
          type="button"
          class="playground__chip"
          :aria-pressed="width === option.value"
          @click="width = option.value"
        >
          {{ option.label }}
        </button>
      </div>
      <div class="playground__group" role="group" aria-label="Thème de l'aperçu">
        <button
          v-for="option in THEMES"
          :key="option.label"
          type="button"
          class="playground__chip"
          :aria-pressed="theme === option.value"
          @click="theme = option.value"
        >
          {{ option.label }}
        </button>
      </div>
    </div>

    <DemoFrame :html="html" :theme="theme" :width="width" :min-height="minHeight" />

    <div class="playground__code">
      <button type="button" class="playground__copy" @click="copy">
        {{ copied ? 'Copié' : 'Copier le HTML' }}
      </button>
      <pre><code>{{ html }}</code></pre>
    </div>
  </div>
</template>

<style scoped>
.playground {
  overflow: hidden;
  margin: 16px 0;
  border: 1px solid var(--vp-c-divider);
  border-radius: 8px;
}

.playground__controls {
  display: flex;
  flex-wrap: wrap;
  gap: 12px 20px;
  padding: 12px 16px;
  border-bottom: 1px solid var(--vp-c-divider);
  background: var(--vp-c-bg-soft);
}

.playground__control {
  display: flex;
  gap: 8px;
  align-items: center;
  font-size: 13px;
}

.playground__label {
  font-weight: 500;
  color: var(--vp-c-text-2);
}

.playground__select {
  padding: 2px 24px 2px 8px;
  border: 1px solid var(--vp-c-divider);
  border-radius: 6px;
  color: var(--vp-c-text-1);
  background: var(--vp-c-bg)
    url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23888'/%3E%3C/svg%3E")
    no-repeat right 8px center;
  appearance: none;
}

.playground__checkbox {
  inline-size: 16px;
  block-size: 16px;
  accent-color: var(--vp-c-brand-1);
}

.playground__toolbar {
  display: flex;
  flex-wrap: wrap;
  gap: 8px 16px;
  justify-content: space-between;
  padding: 6px 12px;
  border-bottom: 1px solid var(--vp-c-divider);
}

.playground__group {
  display: flex;
  gap: 4px;
}

.playground__chip {
  padding: 2px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 500;
  color: var(--vp-c-text-2);
}

.playground__chip[aria-pressed='true'] {
  color: var(--vp-c-brand-1);
  background: var(--vp-c-brand-soft);
}

.playground__code {
  position: relative;
  border-top: 1px solid var(--vp-c-divider);
  background: var(--vp-code-block-bg);
}

.playground__code pre {
  overflow-x: auto;
  margin: 0;
  padding: 16px 20px;
  font-family: var(--vp-font-family-mono);
  font-size: var(--vp-code-font-size);
  line-height: var(--vp-code-line-height);
  color: var(--vp-code-block-color);
}

.playground__copy {
  position: absolute;
  inset-block-start: 8px;
  inset-inline-end: 8px;
  padding: 2px 10px;
  border: 1px solid var(--vp-c-divider);
  border-radius: 6px;
  font-size: 12px;
  color: var(--vp-c-text-2);
  background: var(--vp-c-bg);
}
</style>
