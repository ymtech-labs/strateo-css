<script setup lang="ts">
import { tidy } from '../.vitepress/theme/utils/html';

const controls = [
  { type: 'toggle', name: 'exclusive', label: 'Un seul ouvert à la fois', default: true },
  { type: 'toggle', name: 'open', label: 'Premier ouvert', default: true },
];

const ITEMS = [
  ['Qu\'est-ce que Strateo CSS ?', 'Un socle Sass léger, organisé en couches ITCSS, avec des composants BEM.'],
  ['Faut-il du JavaScript ?', 'Non : l\'accordéon repose sur les éléments natifs details et summary.'],
  ['Peut-on animer l\'ouverture ?', 'Oui, là où ::details-content est pris en charge. Ailleurs, l\'ouverture est instantanée.'],
];

const render = ({ exclusive, open }) =>
  tidy(`
<div class="accordion">
${ITEMS.map(
  ([question, answer], index) => `  <details class="accordion__item"${exclusive ? ' name="faq"' : ''}${open && index === 0 ? ' open' : ''}>
    <summary class="accordion__summary">${question}</summary>
    <div class="accordion__content">${answer}</div>
  </details>`,
).join('\n')}
</div>`);
</script>

# Accordion

Liste de sections repliables, en CSS pur, construite sur les éléments natifs `<details>` et
`<summary>` : clavier et lecteurs d'écran fonctionnent sans JavaScript.

<ComponentPlayground :controls="controls" :render="render" />

## Anatomie

| Classe                | Rôle                                                 |
| --------------------- | ---------------------------------------------------- |
| `.accordion`          | Bloc. Regroupe les sections                          |
| `.accordion__item`    | Une section, sur `<details>`                         |
| `.accordion__summary` | Titre cliquable, sur `<summary>`, avec un indicateur |
| `.accordion__content` | Contenu révélé                                       |

## États

- **Ouvert** : attribut `open` sur `<details>`.
- **Exclusif** : un même attribut `name` sur plusieurs `<details>` n'en laisse qu'un ouvert à la fois
  (comportement natif du navigateur).
- **Animation** : l'ouverture est animée là où `::details-content` est pris en charge, instantanée
  ailleurs (amélioration progressive).

## Accessibilité

`<details>` et `<summary>` sont annoncés comme un bouton dépliable, ouvrable à la touche Entrée ou
Espace. Ne remplacez pas `<summary>` par un autre élément.

Import seul : `@include meta.load-css("strateo/components/accordion")` dans `@layer components`.
