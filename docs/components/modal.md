<script setup lang="ts">
import { tidy } from '../.vitepress/theme/utils/html';

const controls = [
  { type: 'toggle', name: 'footer', label: 'Pied avec actions', default: true },
  { type: 'toggle', name: 'close', label: 'Bouton fermer', default: true },
];

const render = ({ footer, close }) =>
  tidy(`
<button class="button" type="button" popovertarget="confirm">Supprimer le projet</button>

<dialog class="modal" id="confirm" popover aria-labelledby="confirm-title">
  <div class="modal__header">
    <h2 class="modal__title" id="confirm-title">Confirmer la suppression</h2>
    ${close ? '<button class="modal__close" type="button" popovertarget="confirm" popovertargetaction="hide" aria-label="Fermer">×</button>' : ''}
  </div>
  <div class="modal__body">Cette action est définitive.</div>
  ${
    footer
      ? `<div class="modal__footer">
    <button class="button button--ghost" type="button" popovertarget="confirm" popovertargetaction="hide">Annuler</button>
    <button class="button button--danger" type="button">Supprimer</button>
  </div>`
      : ''
  }
</dialog>`);
</script>

# Modal

Fenêtre modale **sans JavaScript**, construite sur `<dialog>` et l'API Popover : ouverture et fermeture
par des boutons, avec la touche Échap et le clic sur l'arrière-plan inclus.

<ComponentPlayground :controls="controls" :render="render" :min-height="380" />

Cliquez sur « Supprimer le projet » dans l'aperçu pour ouvrir la modale.

## Anatomie

| Classe           | Rôle                                               |
| ---------------- | -------------------------------------------------- |
| `.modal`         | Bloc. Sur `<dialog popover>` avec un `id`          |
| `.modal__header` | Titre et bouton de fermeture                       |
| `.modal__title`  | Titre, référencé par `aria-labelledby`             |
| `.modal__close`  | Bouton de fermeture (`popovertargetaction="hide"`) |
| `.modal__body`   | Contenu                                            |
| `.modal__footer` | Actions                                            |

## Fonctionnement

- Un bouton avec `popovertarget="id"` ouvre la modale ; `popovertargetaction="hide"` la ferme.
- `:popover-open` applique l'apparence ouverte ; Échap et le clic à l'extérieur la ferment (light
  dismiss).

::: warning Popover ou modale bloquante
Le popover n'est pas une modale bloquante : le reste de la page n'est pas rendu inerte et reste
accessible au clavier. Le composant est conçu pour l'API Popover : son état ouvert repose sur
`:popover-open`. Ouvert avec `showModal()` en JavaScript, le `<dialog>` resterait transparent ; il
faudrait ajouter une règle `.modal[open]` dans le projet.
:::

## Accessibilité

- `aria-labelledby` associe le titre à la modale.
- Le bouton de fermeture « × » a un `aria-label`.

Import seul : `@include meta.load-css("strateo/components/modal")` dans `@layer components`. Le HTML
d'exemple utilise aussi [Button](./button).
