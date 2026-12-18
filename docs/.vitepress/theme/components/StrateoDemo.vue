<script setup lang="ts">
/**
 * Live example rendered in a sandboxed iframe, so that the framework's
 * reset and element styles never leak into the documentation theme (and
 * vice versa). The iframe follows the documentation's light / dark mode
 * through the framework's own `data-theme` attribute.
 */
import { useData } from 'vitepress';
import { computed, onBeforeUnmount, ref } from 'vue';
import { data } from '../../data/strateo.data';

const props = defineProps<{
  /** URI-encoded HTML of the example. */
  html: string;
}>();

const { isDark } = useData();
const frame = ref<HTMLIFrameElement | null>(null);
const height = ref(96);
let observer: ResizeObserver | null = null;

// Lowest-priority layer: only gives the bare page a readable background
// until the elements layer styles `body`.
const BASELINE = `@layer demo; @layer demo {
  body { margin: 0; padding: 1.5rem; background: var(--color-background); color: var(--color-text);
    font-family: var(--font-family-base); }
}`;

const srcdoc = computed(
  () => `<!doctype html>
<html lang="fr" data-theme="${isDark.value ? 'dark' : 'light'}">
<head><meta charset="utf-8"><style>${BASELINE}</style><style>${data.css}</style></head>
<body>${decodeURIComponent(props.html)}</body>
</html>`,
);

const fitContent = (): void => {
  const root = frame.value?.contentDocument?.documentElement;

  if (root) {
    height.value = root.scrollHeight;
  }
};

const onLoad = (): void => {
  observer?.disconnect();
  fitContent();

  const body = frame.value?.contentDocument?.body;

  if (body) {
    observer = new ResizeObserver(fitContent);
    observer.observe(body);
  }
};

onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
  <div class="strateo-demo">
    <div class="strateo-demo__toolbar">
      <span>Aperçu</span>
      <span class="strateo-demo__hint">Glisser le coin pour redimensionner</span>
    </div>
    <div class="strateo-demo__viewport">
      <iframe
        ref="frame"
        class="strateo-demo__frame"
        title="Exemple Strateo CSS"
        sandbox="allow-same-origin"
        loading="lazy"
        :srcdoc="srcdoc"
        :style="{ height: `${height}px` }"
        @load="onLoad"
      />
    </div>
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

.strateo-demo__viewport {
  resize: horizontal;
  overflow: auto;
  min-width: 240px;
  max-width: 100%;
}

.strateo-demo__frame {
  display: block;
  width: 100%;
  border: 0;
}
</style>
