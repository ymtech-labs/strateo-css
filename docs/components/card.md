<script setup lang="ts">
import { cx, tidy } from '../.vitepress/theme/utils/html';

const controls = [
  {
    type: 'select',
    name: 'layout',
    label: 'Disposition',
    options: [
      { label: 'Verticale', value: '' },
      { label: 'Horizontale', value: 'horizontal' },
    ],
  },
  { type: 'toggle', name: 'featured', label: 'Mise en avant' },
  { type: 'toggle', name: 'media', label: 'Média', default: true },
  { type: 'toggle', name: 'footer', label: 'Pied', default: true },
];

// Inline SVG placeholder: the demo stays self-contained.
const IMAGE =
  "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 9'%3E%3Cdefs%3E%3ClinearGradient id='g'%3E%3Cstop stop-color='%2394a3b8'/%3E%3Cstop offset='1' stop-color='%23475569'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='16' height='9' fill='url(%23g)'/%3E%3C/svg%3E";

const render = ({ layout, featured, media, footer }) =>
  tidy(`
<article class="${cx('card', layout && `card--${layout}`, featured && 'card--featured')}">
  ${media ? `<div class="card__media"><img src="${IMAGE}" alt=""></div>` : ''}
  <div class="card__body">
    <h3 class="card__title">Titre de la carte</h3>
    <p class="card__text">Une description courte qui résume le contenu.</p>
  </div>
  ${footer ? '<div class="card__footer"><a class="button button--sm" href="#">Lire la suite</a></div>' : ''}
</article>`);
</script>

# Card

Conteneur de contenu : média, titre, texte et actions. La carte est une **size container** : ses
espacements et son titre s'adaptent à la largeur qu'elle reçoit (cellule de grille, barre latérale…),
pas à celle de l'écran. Changez la largeur de l'aperçu pour le voir.

<ComponentPlayground :controls="controls" :render="render" />

## Anatomie

| Classe          | Rôle                                           |
| --------------- | ---------------------------------------------- |
| `.card`         | Bloc. Sur `<article>` pour un contenu autonome |
| `.card__media`  | Image ou vidéo, recadrée en 16/9               |
| `.card__body`   | Contenu principal                              |
| `.card__title`  | Titre                                          |
| `.card__text`   | Texte secondaire                               |
| `.card__footer` | Actions (boutons, liens)                       |

## Modifiers

| Modifier            | Effet                                                                    |
| ------------------- | ------------------------------------------------------------------------ |
| `.card--featured`   | Bordure primaire et ombre                                                |
| `.card--horizontal` | Média à côté du contenu dès que les deux tiennent à 16rem, empilés sinon |

## Comportement responsive

- **Container query** : à partir de 40rem de large (`container-up(md, card)`), le padding et la taille
  du titre augmentent.
- **Disposition horizontale intrinsèque** : `.card--horizontal` utilise une grille `auto-fit`, sans
  breakpoint.

## Accessibilité

- Utilisez un niveau de titre cohérent avec la page (`h2`, `h3`…).
- Une image décorative a un `alt=""` ; une image informative, un texte alternatif descriptif.

Import seul : `@include meta.load-css("strateo/components/card")` dans `@layer components`. Le pied
d'exemple utilise aussi le [bouton](./button).
