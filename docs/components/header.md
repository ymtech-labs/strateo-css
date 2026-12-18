<script setup lang="ts">
import { cx, tidy } from '../.vitepress/theme/utils/html';

const controls = [
  { type: 'toggle', name: 'navigation', label: 'Navigation', default: true },
  { type: 'toggle', name: 'actions', label: 'Actions', default: true },
  { type: 'toggle', name: 'static', label: 'Non collant (--static)' },
];

const render = ({ navigation, actions, static: isStatic }) =>
  tidy(`
<header class="${cx('header', isStatic && 'header--static')}">
  <div class="header__inner o-container">
    <a class="header__brand" href="#">Marque</a>
    ${
      navigation
        ? `<nav class="navigation" aria-label="Principale">
      <button class="navigation__toggle" type="button" popovertarget="header-nav">Menu</button>
      <ul class="navigation__list" id="header-nav" popover role="list">
        <li><a class="navigation__link" href="#" aria-current="page">Accueil</a></li>
        <li><a class="navigation__link" href="#">Produits</a></li>
        <li><a class="navigation__link" href="#">Contact</a></li>
      </ul>
    </nav>`
        : ''
    }
    ${actions ? '<div class="header__actions"><a class="button button--sm" href="#">Connexion</a></div>' : ''}
  </div>
</header>`);
</script>

# Header

En-tête de site : marque, navigation et actions. Il reste collé en haut de la page au défilement
(`position: sticky`), avec un fond légèrement translucide.

<ComponentPlayground :controls="controls" :render="render" :min-height="260" />

En largeur Mobile, la navigation devient un bouton « Menu » qui ouvre un panneau (voir
[Navigation](./navigation)).

## Anatomie

| Classe             | Rôle                                                       |
| ------------------ | ---------------------------------------------------------- |
| `.header`          | Bloc. Sur `<header>`                                       |
| `.header__inner`   | Rangée flex, à combiner avec `o-container` pour la largeur |
| `.header__brand`   | Logo ou nom du site                                        |
| `.header__actions` | Boutons ou liens secondaires (connexion, panier…)          |

## Modifiers

| Modifier          | Effet                             |
| ----------------- | --------------------------------- |
| `.header--static` | Désactive le comportement collant |

## Accessibilité

- Un seul `<header>` de premier niveau par page porte le rôle `banner`.
- Donnez un `aria-label` à la navigation quand la page en contient plusieurs.

Import seul : `@include meta.load-css("strateo/components/header")` dans `@layer components`. Le HTML
d'exemple utilise aussi [`o-container`](../reference/objects#container),
[Navigation](./navigation) et [Button](./button).
