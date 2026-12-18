<script setup lang="ts">
/**
 * Sandboxed iframe that renders HTML with the compiled framework, so that the
 * framework's reset and element styles never leak into the documentation
 * theme (and vice versa). Shared by every live example of the documentation.
 *
 * - `theme`: forces the framework theme; follows the documentation otherwise.
 * - `width`: fixed preview width in px (mobile / tablet); fluid otherwise.
 * - `extraCss`: appended after the framework, e.g. token overrides.
 */
import { useData } from 'vitepress';
import { computed, onBeforeUnmount, ref } from 'vue';
import { data } from '../../data/strateo.data';

export type DemoTheme = 'light' | 'dark';

const props = withDefaults(
  defineProps<{
    html: string;
    theme?: DemoTheme | null;
    width?: number | null;
    extraCss?: string;
    minHeight?: number;
  }>(),
  { theme: null, width: null, extraCss: '', minHeight: 0 },
);

const { isDark } = useData();
const frame = ref<HTMLIFrameElement | null>(null);
const contentHeight = ref(96);
let observer: ResizeObserver | null = null;

// Lowest-priority layer: gives the bare page some padding only.
const BASELINE = '@layer demo; @layer demo { body { margin: 0; padding: 1.5rem; } }';

const resolvedTheme = computed<DemoTheme>(() => props.theme ?? (isDark.value ? 'dark' : 'light'));

const srcdoc = computed(
  () => `<!doctype html>
<html lang="fr" data-theme="${resolvedTheme.value}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<style>${BASELINE}</style><style>${data.css}</style><style>${props.extraCss}</style></head>
<body>${props.html}</body>
</html>`,
);

const height = computed(() => Math.max(contentHeight.value, props.minHeight));

const fitContent = (): void => {
  const root = frame.value?.contentDocument?.documentElement;

  if (root) {
    contentHeight.value = root.scrollHeight;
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
  <div class="demo-frame" :class="{ 'demo-frame--fixed': width !== null }">
    <div class="demo-frame__viewport" :style="width !== null ? { width: `${width}px` } : undefined">
      <iframe
        ref="frame"
        class="demo-frame__iframe"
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
.demo-frame--fixed {
  background: repeating-linear-gradient(
    45deg,
    var(--vp-c-bg-soft),
    var(--vp-c-bg-soft) 6px,
    var(--vp-c-bg-alt) 6px,
    var(--vp-c-bg-alt) 12px
  );
}

.demo-frame__viewport {
  resize: horizontal;
  overflow: auto;
  min-width: 240px;
  max-width: 100%;
  margin-inline: auto;
}

.demo-frame--fixed .demo-frame__viewport {
  border-inline: 1px solid var(--vp-c-divider);
}

.demo-frame__iframe {
  display: block;
  width: 100%;
  border: 0;
}
</style>
