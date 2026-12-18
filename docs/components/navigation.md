<script setup lang="ts">
import { cx, tidy } from '../.vitepress/theme/utils/html';

const controls = [
  {
    type: 'select',
    name: 'mode',
    label: 'Mode',
    options: [
      { label: 'Menu mobile (popover)', value: 'popover' },
      { label: 'Liste toujours visible', value: 'static' },
      { label: 'Verticale', value: 'vertical' },
    ],
  },
];

const LINKS = `<li><a class="navigation__link" href="#" aria-current="page">Accueil</a></li>
    <li><a class="navigation__link" href="#">Documentation</a></li>
    <li><a class="navigation__link" href="#">Blog</a></li>`;

const render = ({ mode }) =>
  mode === 'popover'
    ? tidy(`
<nav class="navigation" aria-label="Principale">
  <button class="navigation__toggle" type="button" popovertarget="main-nav">Menu</button>
  <ul class="navigation__list" id="main-nav" popover role="list">
    ${LINKS}
  </ul>
</nav>`)
    : tidy(`
<nav class="${cx('navigation', mode === 'vertical' && 'navigation--vertical')}" aria-label="Secondaire">
  <ul class="navigation__list" role="list">
    ${LINKS}
  </ul>
</nav>`);
</script>

# Navigation

Liste de liens de navigation. Horizontale à partir du breakpoint `md` ; en dessous, la liste s'ouvre
dans un panneau grâce à l'**API Popover native** : aucun JavaScript, fermeture au clic extérieur et à
la touche Échap incluses.

<ComponentPlayground :controls="controls" :render="render" :min-height="240" />

Passez l'aperçu en largeur Mobile puis cliquez sur « Menu » pour ouvrir le panneau.

## Anatomie

| Classe                | Rôle                                                        |
| --------------------- | ----------------------------------------------------------- |
| `.navigation`         | Bloc. Sur `<nav>` avec un `aria-label`                      |
| `.navigation__toggle` | Bouton d'ouverture du panneau (masqué à partir de `md`)     |
| `.navigation__list`   | Liste des liens ; avec `popover`, devient le panneau mobile |
| `.navigation__link`   | Lien ; `aria-current="page"` marque la page courante        |

## Modifiers

| Modifier                | Effet                       |
| ----------------------- | --------------------------- |
| `.navigation--vertical` | Liens empilés verticalement |

Sans `popover` ni bouton, la liste est toujours visible (pied de page, barre latérale).

## Accessibilité

- Le bouton est relié à la liste par `popovertarget` : le navigateur gère l'état ouvert, le focus et
  la touche Échap.
- `aria-current="page"` annonce la page courante aux lecteurs d'écran, en plus du style visuel.
- `role="list"` conserve la sémantique de liste malgré `list-style: none` dans Safari.

Import seul : `@include meta.load-css("strateo/components/navigation")` dans `@layer components`.
