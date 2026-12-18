<script setup lang="ts">
import { cx, tidy } from '../.vitepress/theme/utils/html';

const STEPS = ['0', '2', '4', '6', '8', '12'].map((step) => ({ label: step, value: step }));
const NONE = [{ label: 'Aucun', value: '' }];

const controls = [
  { type: 'select', name: 'mt', label: 'u-mt', options: [...NONE, ...STEPS] },
  { type: 'select', name: 'p', label: 'u-p', options: [...NONE, ...STEPS] },
  {
    type: 'select',
    name: 'text',
    label: 'u-text',
    options: [...NONE, { label: 'center', value: 'center' }, { label: 'end', value: 'end' }],
  },
  { type: 'toggle', name: 'muted', label: 'u-text-muted' },
  { type: 'toggle', name: 'hiddenUntilMd', label: 'u-hidden-until-md' },
];

const render = ({ mt, p, text, muted, hiddenUntilMd }) =>
  tidy(`
<div class="card">
  <div class="card__body">Une carte sans ajustement.</div>
</div>
<div class="${cx('card', mt && `u-mt-${mt}`, p && `u-p-${p}`, text && `u-text-${text}`, muted && 'u-text-muted', hiddenUntilMd && 'u-hidden-until-md')}">
  <div class="card__body">Une carte ajustée ponctuellement.</div>
</div>`);
</script>

# Utilitaires

Un petit jeu de classes `u-` pour les **ajustements ponctuels**. Elles sont placées dans la dernière
cascade layer : elles l'emportent sur les composants sans `!important`. Les listes ci-dessous sont
générées depuis le framework compilé.

::: warning À utiliser avec parcimonie
Un utilitaire corrige un cas isolé. Si la même combinaison revient, elle appartient au composant,
sous forme d'élément ou de modifier BEM. Voir [Philosophie](../guide/philosophy#les-utilitaires-dans-strateo-css).
:::

<ComponentPlayground :controls="controls" :render="render" />

## Espacements

Les paliers viennent de `$utility-spacing-steps` (`0, 2, 4, 6, 8, 12` par défaut), volontairement
courts : chaque palier ajoute une classe par utilitaire.

<UtilityTable pattern="^u-(mt|mb|p|px|py|gap|mx)-" />

```scss
// Ajouter un palier
@use 'strateo/settings' with (
  $utility-spacing-steps: (
    0,
    2,
    4,
    6,
    8,
    12,
    16,
  )
);
```

## Visibilité

Les deux seuls utilitaires responsive du framework : afficher ou masquer un bloc autour du breakpoint
`md` est un besoin ponctuel fréquent.

<UtilityTable pattern="^u-(hidden|visually-hidden)" />

## Typographie et mise en page

<UtilityTable pattern="^u-(text|truncate|w)-?" />
