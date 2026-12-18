<script setup lang="ts">
import { cx, modifier, tidy } from '../.vitepress/theme/utils/html';

const controls = [
  {
    type: 'select',
    name: 'tone',
    label: 'Ton',
    options: [
      { label: 'Primaire', value: '' },
      { label: 'Neutre', value: 'neutral' },
      { label: 'Succès', value: 'success' },
      { label: 'Avertissement', value: 'warning' },
      { label: 'Danger', value: 'danger' },
      { label: 'Info', value: 'info' },
    ],
  },
  { type: 'toggle', name: 'solid', label: 'Plein' },
];

const render = ({ tone, solid }) =>
  tidy(`<span class="${cx('badge', modifier('badge', tone), solid && 'badge--solid')}">Nouveau</span>`);
</script>

# Badge

Étiquette courte pour un statut, une catégorie ou un compteur.

<ComponentPlayground :controls="controls" :render="render" />

## Anatomie

| Classe   | Rôle                                                  |
| -------- | ----------------------------------------------------- |
| `.badge` | Bloc. Sur un élément en ligne (`<span>`, `<strong>`…) |

## Modifiers

| Modifier                                             | Effet                                            |
| ---------------------------------------------------- | ------------------------------------------------ |
| `.badge--neutral`                                    | Ton neutre (`text-muted`)                        |
| `.badge--success`, `--warning`, `--danger`, `--info` | Ton associé au rôle de couleur du même nom       |
| `.badge--solid`                                      | Fond plein de la couleur du ton, texte contrasté |

Sans modifier de ton, le badge utilise la couleur primaire. Le fond et le texte sont dérivés de la
couleur du ton avec `color-mix()` : ils restent lisibles en thème clair comme en thème sombre.

## Accessibilité

Un badge qui transmet une information (statut, nombre de notifications) doit rester compréhensible
sans la couleur : son texte doit suffire, ou être complété par un texte masqué
(`<span class="u-visually-hidden">notifications non lues</span>`).

## Personnaliser

Le ton est porté par une seule custom property :

```scss
.badge--premium {
  --badge-color: oklch(60% 0.15 300deg);
}
```

Import seul : `@include meta.load-css("strateo/components/badge")` dans `@layer components` (voir
[imports à la carte](../guide/selective-imports)).
