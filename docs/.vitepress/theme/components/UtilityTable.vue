<script setup lang="ts">
/**
 * Utility classes whose name matches `pattern`, read from the compiled
 * framework: class, declarations and, when relevant, the media query.
 */
import { computed } from 'vue';
import { data } from '../../data/strateo.data';

const props = defineProps<{
  /** Regular expression source matched against the class name. */
  pattern: string;
}>();

const utilities = computed(() => {
  const matcher = new RegExp(props.pattern);

  return data.utilities.filter(({ name }) => matcher.test(name));
});

const hasMedia = computed(() => utilities.value.some(({ media }) => media !== null));
</script>

<template>
  <table class="utility-table">
    <thead>
      <tr>
        <th>Classe</th>
        <th>Déclarations</th>
        <th v-if="hasMedia">Condition</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="utility in utilities" :key="utility.name + (utility.media ?? '')">
        <td class="utility-table__name">
          <code>.{{ utility.name }}</code>
        </td>
        <td>
          <code
            v-for="declaration in utility.declarations"
            :key="declaration"
            class="utility-table__declaration"
          >
            {{ declaration }};
          </code>
        </td>
        <td v-if="hasMedia">
          <code v-if="utility.media">@media {{ utility.media }}</code>
        </td>
      </tr>
    </tbody>
  </table>
</template>

<style scoped>
.utility-table__name {
  white-space: nowrap;
}

.utility-table__declaration {
  display: table;
  margin-block: 2px;
}
</style>
