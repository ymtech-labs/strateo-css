<script setup lang="ts">
/**
 * Live token editor. Edits colors (light and dark), spacing and radii, shows
 * the framework's components with the new values, and exports the matching
 * `@use "strateo/settings" with (…)`.
 *
 * - full (default): every editable group, used on the Playground page.
 * - compact: collapsed by default and limited to `groups`, used next to the
 *   token tables.
 */
import { computed, ref } from 'vue';
import { data } from '../../data/strateo.data';
import { splitLightDark, toHex } from '../utils/color';
import { samplesFor } from '../utils/playground-samples';
import {
  EMPTY_OVERRIDES,
  type EditableGroup,
  type Overrides,
  isEmpty,
  toPreviewCss,
  toSassConfig,
  withOverride,
} from '../utils/token-overrides';
import DemoFrame, { type DemoTheme } from './DemoFrame.vue';

const props = withDefaults(
  defineProps<{ groups?: readonly EditableGroup[]; compact?: boolean }>(),
  {
    groups: () => ['color', 'spacing', 'radius'],
    compact: false,
  },
);

const GROUP_LABELS: Readonly<Record<EditableGroup, string>> = {
  color: 'Couleurs',
  spacing: 'Espacements',
  radius: 'Rayons',
};

// CSS property used to validate a free-form length of each group.
const VALIDATION_PROPERTY: Readonly<Record<Exclude<EditableGroup, 'color'>, string>> = {
  spacing: 'padding',
  radius: 'border-radius',
};

const overrides = ref<Overrides>(EMPTY_OVERRIDES);
const theme = ref<DemoTheme>('light');
const copied = ref(false);

const tokensOf = (group: EditableGroup) => data.tokens.filter((token) => token.group === group);

const colors = computed(() =>
  tokensOf('color').map((token) => {
    const original = splitLightDark(token.value);

    return {
      name: token.name,
      light: overrides.value.colorLight[token.name] ?? toHex(original.light) ?? '#000000',
      dark: overrides.value.colorDark[token.name] ?? toHex(original.dark) ?? '#000000',
      edited: token.name in overrides.value.colorLight || token.name in overrides.value.colorDark,
    };
  }),
);

const lengths = (group: 'spacing' | 'radius') =>
  tokensOf(group).map((token) => ({
    name: token.name,
    original: token.value,
    value: overrides.value[group][token.name] ?? token.value,
    edited: token.name in overrides.value[group],
  }));

const previewCss = computed(() => toPreviewCss(data.tokens, overrides.value));
const sassConfig = computed(() => toSassConfig(overrides.value));
const html = computed(() => samplesFor(props.groups, !props.compact));
const pristine = computed(() => isEmpty(overrides.value));

const setColor = (entry: 'colorLight' | 'colorDark', name: string, value: string): void => {
  overrides.value = withOverride(overrides.value, entry, name, value);
};

const resetColor = (name: string): void => {
  overrides.value = withOverride(
    withOverride(overrides.value, 'colorLight', name, null),
    'colorDark',
    name,
    null,
  );
};

const setLength = (
  group: 'spacing' | 'radius',
  name: string,
  original: string,
  event: Event,
): void => {
  const input = event.target as HTMLInputElement;
  const value = input.value.trim();
  const valid = value !== '' && CSS.supports(VALIDATION_PROPERTY[group], value);

  input.setCustomValidity(valid ? '' : 'Valeur CSS invalide');

  if (valid) {
    overrides.value = withOverride(overrides.value, group, name, value === original ? null : value);
  }
};

const reset = (): void => {
  overrides.value = EMPTY_OVERRIDES;
};

const copy = async (): Promise<void> => {
  await navigator.clipboard.writeText(sassConfig.value);
  copied.value = true;
  setTimeout(() => (copied.value = false), 1500);
};
</script>

<template>
  <component
    :is="compact ? 'details' : 'section'"
    class="token-playground"
    :class="{ 'token-playground--compact': compact }"
  >
    <summary v-if="compact" class="token-playground__summary">Essayer en direct</summary>

    <div class="token-playground__editor">
      <fieldset v-for="group in groups" :key="group" class="token-playground__group">
        <legend>{{ GROUP_LABELS[group] }}</legend>

        <template v-if="group === 'color'">
          <div class="token-playground__row token-playground__row--head">
            <span>Token</span><span>Clair</span><span>Sombre</span><span />
          </div>
          <div v-for="color in colors" :key="color.name" class="token-playground__row">
            <code>{{ color.name }}</code>
            <input
              type="color"
              :value="color.light"
              :aria-label="`${color.name}, thème clair`"
              @input="setColor('colorLight', color.name, ($event.target as HTMLInputElement).value)"
            />
            <input
              type="color"
              :value="color.dark"
              :aria-label="`${color.name}, thème sombre`"
              @input="setColor('colorDark', color.name, ($event.target as HTMLInputElement).value)"
            />
            <button
              v-if="color.edited"
              type="button"
              class="token-playground__undo"
              :aria-label="`Rétablir ${color.name}`"
              @click="resetColor(color.name)"
            >
              ↺
            </button>
          </div>
        </template>

        <template v-else>
          <label v-for="token in lengths(group)" :key="token.name" class="token-playground__row">
            <code>{{ group }}-{{ token.name }}</code>
            <input
              class="token-playground__length"
              :class="{ 'token-playground__length--edited': token.edited }"
              :value="token.value"
              :placeholder="token.original"
              spellcheck="false"
              @change="setLength(group, token.name, token.original, $event)"
            />
          </label>
        </template>
      </fieldset>
    </div>

    <div class="token-playground__toolbar">
      <div role="group" aria-label="Thème de l'aperçu" class="token-playground__chips">
        <button
          type="button"
          class="token-playground__chip"
          :aria-pressed="theme === 'light'"
          @click="theme = 'light'"
        >
          Clair
        </button>
        <button
          type="button"
          class="token-playground__chip"
          :aria-pressed="theme === 'dark'"
          @click="theme = 'dark'"
        >
          Sombre
        </button>
      </div>
      <button type="button" class="token-playground__chip" :disabled="pristine" @click="reset">
        Tout rétablir
      </button>
    </div>

    <DemoFrame :html="html" :theme="theme" :extra-css="previewCss" />

    <div class="token-playground__export">
      <button type="button" class="token-playground__copy" :disabled="pristine" @click="copy">
        {{ copied ? 'Copié' : 'Copier la configuration' }}
      </button>
      <pre><code>{{ sassConfig }}</code></pre>
    </div>
  </component>
</template>

<style scoped>
.token-playground {
  overflow: hidden;
  margin: 16px 0;
  border: 1px solid var(--vp-c-divider);
  border-radius: 8px;
}

.token-playground__summary {
  cursor: pointer;
  padding: 10px 16px;
  font-size: 14px;
  font-weight: 600;
  color: var(--vp-c-brand-1);
  background: var(--vp-c-bg-soft);
}

.token-playground--compact[open] .token-playground__summary {
  border-bottom: 1px solid var(--vp-c-divider);
}

.token-playground__editor {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(15rem, 100%), 1fr));
  gap: 16px;
  padding: 16px;
  background: var(--vp-c-bg-soft);
}

.token-playground__group {
  min-width: 0;
  margin: 0;
  padding: 0;
  border: 0;
}

.token-playground__group legend {
  margin-bottom: 8px;
  font-size: 13px;
  font-weight: 600;
}

.token-playground__row {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 40px 40px 20px;
  gap: 6px;
  align-items: center;
  margin-block: 4px;
  font-size: 12px;
}

.token-playground__row--head {
  font-size: 11px;
  color: var(--vp-c-text-3);
}

.token-playground__row:has(.token-playground__length) {
  grid-template-columns: minmax(0, 1fr) 6rem;
}

.token-playground__row code {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.token-playground input[type='color'] {
  inline-size: 40px;
  block-size: 24px;
  padding: 0;
  border: 1px solid var(--vp-c-divider);
  border-radius: 4px;
  background: none;
  cursor: pointer;
}

.token-playground__length {
  padding: 2px 6px;
  border: 1px solid var(--vp-c-divider);
  border-radius: 4px;
  font-family: var(--vp-font-family-mono);
  font-size: 12px;
  background: var(--vp-c-bg);
}

.token-playground__length--edited {
  border-color: var(--vp-c-brand-1);
}

.token-playground__length:invalid {
  border-color: var(--vp-c-danger-1);
}

.token-playground__undo {
  font-size: 14px;
  color: var(--vp-c-text-2);
}

.token-playground__toolbar {
  display: flex;
  justify-content: space-between;
  padding: 6px 12px;
  border-block: 1px solid var(--vp-c-divider);
}

.token-playground__chips {
  display: flex;
  gap: 4px;
}

.token-playground__chip {
  padding: 2px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 500;
  color: var(--vp-c-text-2);
}

.token-playground__chip[aria-pressed='true'] {
  color: var(--vp-c-brand-1);
  background: var(--vp-c-brand-soft);
}

.token-playground__chip:disabled,
.token-playground__copy:disabled {
  cursor: default;
  opacity: 0.5;
}

.token-playground__export {
  position: relative;
  border-top: 1px solid var(--vp-c-divider);
  background: var(--vp-code-block-bg);
}

.token-playground__export pre {
  overflow-x: auto;
  margin: 0;
  padding: 16px 20px;
  font-family: var(--vp-font-family-mono);
  font-size: var(--vp-code-font-size);
  line-height: var(--vp-code-line-height);
  color: var(--vp-code-block-color);
}

.token-playground__copy {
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
