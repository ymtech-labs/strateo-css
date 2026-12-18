<script setup lang="ts">
import { cx, flag, modifier, tidy } from '../.vitepress/theme/utils/html';

const controls = [
  {
    type: 'select',
    name: 'variant',
    label: 'Variante',
    options: [
      { label: 'Primaire', value: '' },
      { label: 'Secondaire', value: 'secondary' },
      { label: 'Danger', value: 'danger' },
      { label: 'Contour', value: 'outline' },
      { label: 'Fantôme', value: 'ghost' },
    ],
  },
  {
    type: 'select',
    name: 'size',
    label: 'Taille',
    options: [
      { label: 'Moyenne', value: '' },
      { label: 'Petite', value: 'sm' },
      { label: 'Grande', value: 'lg' },
    ],
  },
  { type: 'toggle', name: 'block', label: 'Pleine largeur' },
  { type: 'toggle', name: 'icon', label: 'Icône' },
  { type: 'toggle', name: 'disabled', label: 'Désactivé' },
];

const ICON = `<svg class="button__icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
    <path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 1 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z"/>
  </svg>`;

const render = ({ variant, size, block, icon, disabled }) =>
  tidy(`
<button class="${cx('button', modifier('button', variant), modifier('button', size), block && 'button--block')}" type="button"${flag('disabled', disabled)}>
  ${icon ? ICON : ''}
  Enregistrer
</button>`);
</script>

# Button

Bouton d'action, utilisable sur un `<button>` ou un lien `<a>`. Les variantes ne modifient que des
custom properties locales : créer sa propre variante tient en quelques lignes.

<ComponentPlayground :controls="controls" :render="render" />

## Anatomie

| Classe          | Rôle                                                          |
| --------------- | ------------------------------------------------------------- |
| `.button`       | Bloc. Sur `<button type="button">` ou `<a href>`              |
| `.button__icon` | Icône (SVG), dimensionnée à `1.25em`, avant ou après le texte |

## Modifiers

| Modifier             | Effet                                        |
| -------------------- | -------------------------------------------- |
| `.button--secondary` | Couleur secondaire                           |
| `.button--danger`    | Action destructive (couleur `danger`)        |
| `.button--outline`   | Fond transparent, bordure et texte primaires |
| `.button--ghost`     | Fond transparent, sans bordure               |
| `.button--sm`        | Petite taille                                |
| `.button--lg`        | Grande taille                                |
| `.button--block`     | Occupe toute la largeur disponible           |

## États

- **Survol** : la couleur de fond est assombrie avec `color-mix()`.
- **Focus clavier** : anneau de focus visible uniquement au clavier (`:focus-visible`).
- **Désactivé** : attribut `disabled` sur un `<button>`, ou `aria-disabled="true"` sur un lien.

## Accessibilité

- Utilisez `<button type="button">` pour une action et `<a href>` pour une navigation.
- Un bouton qui ne contient qu'une icône doit avoir un `aria-label`.
- Les icônes décoratives portent `aria-hidden="true"`.

## Personnaliser

Chaque variante redéfinit les mêmes custom properties. Pour créer la vôtre :

```scss
.button--success {
  --button-fg: #{color(primary-contrast)};
  --button-bg: #{color(success)};
}
```

| Custom property           | Rôle                      |
| ------------------------- | ------------------------- |
| `--button-fg`             | Couleur du texte          |
| `--button-bg`             | Couleur de fond           |
| `--button-bg-hover`       | Couleur de fond au survol |
| `--button-border`         | Couleur de bordure        |
| `--button-padding-block`  | Padding vertical          |
| `--button-padding-inline` | Padding horizontal        |

Import seul : `@include meta.load-css("strateo/components/button")` dans `@layer components` (voir
[imports à la carte](../guide/selective-imports)).
