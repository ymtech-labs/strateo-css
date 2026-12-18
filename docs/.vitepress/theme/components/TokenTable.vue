<script setup lang="ts">
/**
 * Table of the design tokens of one group, read from the compiled
 * framework: name of the custom property, Sass accessor, value and preview.
 */
import { useData } from 'vitepress';
import { computed } from 'vue';
import { data } from '../../data/strateo.data';
import type { Token, TokenGroup } from '../../data/tokens';

const props = defineProps<{ group: TokenGroup }>();

const { isDark } = useData();

const SHORTHANDS: Partial<Record<TokenGroup, string>> = {
  color: 'color',
  spacing: 'spacing',
  z: 'z',
};

const accessor = ({ group, name }: Token): string => {
  const shorthand = SHORTHANDS[group];

  return shorthand ? `${shorthand}(${name})` : `token(${group}, ${name})`;
};

const tokens = computed(() => data.tokens.filter((token) => token.group === props.group));

// Colors use `light-dark()`: the swatch follows the documentation theme.
const colorScheme = computed(() => (isDark.value ? 'dark' : 'light'));
</script>

<template>
  <table class="token-table">
    <thead>
      <tr>
        <th>Custom property</th>
        <th>Sass</th>
        <th>Valeur</th>
        <th v-if="group !== 'z' && group !== 'container'">Aperçu</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="token in tokens" :key="token.property">
        <td>
          <code>{{ token.property }}</code>
        </td>
        <td>
          <code>{{ accessor(token) }}</code>
        </td>
        <td class="token-table__value">
          <code>{{ token.value }}</code>
        </td>
        <td v-if="group !== 'z' && group !== 'container'" class="token-table__preview">
          <span
            v-if="group === 'color'"
            class="token-table__swatch"
            :style="{ background: token.value, colorScheme }"
          />
          <span
            v-else-if="group === 'spacing'"
            class="token-table__bar"
            :style="{ width: token.value }"
          />
          <span
            v-else-if="group === 'radius'"
            class="token-table__box"
            :style="{ borderRadius: token.value }"
          />
          <span
            v-else-if="group === 'shadow'"
            class="token-table__box token-table__box--shadow"
            :style="{ boxShadow: token.value }"
          />
          <span v-else-if="group === 'font-size'" :style="{ fontSize: token.value }">Aa</span>
          <span v-else-if="group === 'font-family'" :style="{ fontFamily: token.value }">
            Portez ce vieux whisky
          </span>
          <span v-else-if="group === 'font-weight'" :style="{ fontWeight: token.value }">Aa</span>
          <span
            v-else-if="group === 'line-height'"
            class="token-table__lines"
            :style="{ lineHeight: token.value }"
          >
            Ligne un<br />Ligne deux
          </span>
          <span
            v-else-if="group === 'duration' || group === 'ease'"
            class="token-table__track"
            title="Survoler la ligne pour jouer l'animation"
          >
            <span
              class="token-table__dot"
              :style="
                group === 'duration'
                  ? { transitionDuration: token.value }
                  : { transitionDuration: '600ms', transitionTimingFunction: token.value }
              "
            />
          </span>
        </td>
      </tr>
    </tbody>
  </table>
</template>

<style scoped>
.token-table__name {
  white-space: nowrap;
}

.token-table__value code {
  white-space: normal;
  word-break: break-word;
}

.token-table__preview {
  min-width: 96px;
}

.token-table__swatch {
  display: block;
  width: 48px;
  height: 32px;
  border: 1px solid var(--vp-c-divider);
  border-radius: 6px;
}

.token-table__bar {
  display: block;
  height: 12px;
  border-radius: 2px;
  background: var(--vp-c-brand-1);
}

.token-table__box {
  display: block;
  width: 40px;
  height: 40px;
  border: 2px solid var(--vp-c-brand-1);
  background: var(--vp-c-brand-soft);
}

.token-table__box--shadow {
  border: 0;
  border-radius: 6px;
  background: var(--vp-c-bg);
}

.token-table__lines {
  display: block;
  font-size: 13px;
}

.token-table__track {
  display: block;
  width: 80px;
  height: 12px;
  border-radius: 6px;
  background: var(--vp-c-divider);
}

.token-table__dot {
  display: block;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: var(--vp-c-brand-1);
  transition-property: transform;
}

tr:hover .token-table__dot {
  transform: translateX(68px);
}
</style>
