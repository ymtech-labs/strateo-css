<script setup lang="ts">
import { cx, modifier, tidy } from '../.vitepress/theme/utils/html';

// Visible boxes for the demos only: objects have no cosmetics of their own.
const BOX =
  'padding: var(--spacing-3); border-radius: var(--radius-md); background: color-mix(in oklch, var(--color-primary) 15%, transparent)';
const box = (label: string, tag = 'div') => `<${tag} style="${BOX}">${label}</${tag}>`;

const containerControls = [
  {
    type: 'select',
    name: 'size',
    label: 'Largeur max',
    options: [
      { label: 'lg (défaut)', value: '' },
      { label: 'sm', value: 'sm' },
      { label: 'md', value: 'md' },
      { label: 'xl', value: 'xl' },
      { label: 'full', value: 'full' },
    ],
  },
];
const renderContainer = ({ size }) =>
  tidy(`
<div class="${cx('o-container', modifier('o-container', size))}">
  ${box('Contenu centré, largeur limitée')}
</div>`);

const stackControls = [
  {
    type: 'select',
    name: 'gap',
    label: 'Espacement',
    options: [
      { label: 'Défaut (spacing 4)', value: '' },
      { label: 'xs (spacing 1)', value: 'xs' },
      { label: 'sm (spacing 2)', value: 'sm' },
      { label: 'lg (spacing 8)', value: 'lg' },
      { label: 'xl (spacing 12)', value: 'xl' },
    ],
  },
];
const renderStack = ({ gap }) =>
  tidy(`
<div class="${cx('o-stack', modifier('o-stack', gap))}">
  ${box('Premier')}
  ${box('Deuxième')}
  ${box('Troisième')}
</div>`);

const gridControls = [
  {
    type: 'select',
    name: 'mode',
    label: 'Mode',
    options: [
      { label: 'Intrinsèque (auto-fit)', value: '' },
      { label: '2 colonnes dès md', value: 'cols-2' },
      { label: '3 colonnes dès md', value: 'cols-3' },
      { label: '4 colonnes dès md', value: 'cols-4' },
    ],
  },
  {
    type: 'select',
    name: 'min',
    label: 'Largeur min (intrinsèque)',
    options: [
      { label: '16rem (défaut)', value: '' },
      { label: '10rem', value: '10rem' },
      { label: '20rem', value: '20rem' },
    ],
  },
];
const renderGrid = ({ mode, min }) =>
  tidy(`
<ul class="${cx('o-grid', modifier('o-grid', mode))}" role="list"${!mode && min ? ` style="--o-grid-min: ${min}"` : ''}>
  ${[1, 2, 3, 4, 5, 6].map((n) => box(`Élément ${n}`, 'li')).join('\n  ')}
</ul>`);
</script>

# Objets

Les objets sont des structures de mise en page **sans décoration** : ils placent les éléments, sans
leur donner de couleur ni de bordure. Préfixe `o-`, couche `objects`. Les fonds colorés des aperçus
ne servent qu'à rendre les zones visibles.

## Container

Centre le contenu et limite sa largeur, avec une gouttière latérale fluide (de 16px à 32px).

<ComponentPlayground :controls="containerControls" :render="renderContainer" />

| Classe                                     | Effet                                   |
| ------------------------------------------ | --------------------------------------- |
| `.o-container`                             | Largeur max `container-lg` (64rem)      |
| `.o-container--sm`, `--md`, `--lg`, `--xl` | Une classe par largeur de `$containers` |
| `.o-container--full`                       | Pleine largeur, gouttière seulement     |

Pour une valeur ponctuelle : `style="--o-container-max: 72rem"`.

## Stack

Rythme vertical entre éléments frères, sans marge sur les enfants (`gap` sur une colonne flex).

<ComponentPlayground :controls="stackControls" :render="renderStack" />

| Classe                                 | Espacement                   |
| -------------------------------------- | ---------------------------- |
| `.o-stack`                             | `spacing(4)`                 |
| `.o-stack--xs`, `--sm`, `--lg`, `--xl` | `spacing(1)`, `2`, `8`, `12` |

Pour une valeur ponctuelle : `style="--o-stack-gap: var(--spacing-6)"`.

## Grid

Grille CSS générique, en deux modes, tous deux mobile-first.

<ComponentPlayground :controls="gridControls" :render="renderGrid" />

| Classe                                    | Effet                                                                                         |
| ----------------------------------------- | --------------------------------------------------------------------------------------------- |
| `.o-grid`                                 | Autant de colonnes que possible, chacune d'au moins `--o-grid-min` (16rem). Sans media query. |
| `.o-grid--cols-2`, `--cols-3`, `--cols-4` | Une colonne sur petit écran, N colonnes à partir de `md`                                      |

Custom properties : `--o-grid-min` (largeur minimale en mode intrinsèque) et `--o-grid-gap`
(espacement, `spacing(4)` par défaut).

::: tip Intrinsèque d'abord
Le mode intrinsèque s'adapte à la place réellement disponible, y compris dans une colonne étroite. Les
colonnes fixes sont utiles quand le nombre de colonnes fait partie du design.
:::
