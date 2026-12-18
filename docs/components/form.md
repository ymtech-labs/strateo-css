<script setup lang="ts">
import { flag, tidy } from '../.vitepress/theme/utils/html';

const controls = [
  { type: 'toggle', name: 'row', label: 'Deux colonnes (form__row)' },
  { type: 'toggle', name: 'invalid', label: 'Erreur' },
  { type: 'toggle', name: 'hint', label: 'Aide', default: true },
  { type: 'toggle', name: 'disabled', label: 'Champs désactivés' },
];

const render = ({ row, invalid, hint, disabled }) => {
  const nameField = `<div class="form__field">
      <label class="form__label form__label--required" for="name">Nom</label>
      <input id="name" required${invalid ? ' aria-invalid="true" aria-describedby="name-error"' : ''}${flag('disabled', disabled)}>
      ${invalid ? '<p class="form__error" id="name-error">Ce champ est requis.</p>' : ''}
    </div>`;
  const emailField = `<div class="form__field">
      <label class="form__label" for="email">E-mail</label>
      <input id="email" type="email"${hint ? ' aria-describedby="email-hint"' : ''}${flag('disabled', disabled)}>
      ${hint ? '<p class="form__hint" id="email-hint">Nous ne le partagerons pas.</p>' : ''}
    </div>`;

  return tidy(`
<form class="form">
  ${row ? `<div class="form__row">\n    ${nameField}\n    ${emailField}\n  </div>` : `${nameField}\n  ${emailField}`}
  <label class="form__check"><input type="checkbox"${flag('disabled', disabled)}> J'accepte les conditions</label>
  <div class="form__actions"><button class="button">Envoyer</button></div>
</form>`);
};
</script>

# Form

Mise en page d'un formulaire : champs, libellés, aide, erreurs et actions. Les contrôles natifs
(`input`, `select`, `textarea`) sont stylés par la couche `elements` : le composant ne gère que
l'organisation autour.

<ComponentPlayground :controls="controls" :render="render" />

## Anatomie

| Classe           | Rôle                                                              |
| ---------------- | ----------------------------------------------------------------- |
| `.form`          | Bloc. Sur `<form>` ; empile les champs                            |
| `.form__field`   | Un libellé, son contrôle et ses messages                          |
| `.form__row`     | Plusieurs champs côte à côte quand la place le permet (14rem min) |
| `.form__label`   | Libellé                                                           |
| `.form__hint`    | Texte d'aide                                                      |
| `.form__error`   | Message d'erreur                                                  |
| `.form__check`   | Case à cocher ou bouton radio avec son libellé                    |
| `.form__actions` | Boutons de validation                                             |

## Modifiers

| Modifier                 | Effet                                 |
| ------------------------ | ------------------------------------- |
| `.form__label--required` | Ajoute un astérisque après le libellé |

## États

- **Erreur** : `aria-invalid="true"` sur le contrôle colore le champ et son libellé (`:has()`), sans
  classe supplémentaire.
- **Désactivé** : attribut `disabled` natif.

## Accessibilité

- Chaque contrôle a un `<label for>` associé.
- Aide et erreur sont reliées au contrôle par `aria-describedby`, pour être lues avec lui.
- L'astérisque de `--required` est décoratif : gardez l'attribut `required` sur le contrôle.

Import seul : `@include meta.load-css("strateo/components/form")` dans `@layer components`, **avec**
`strateo/elements` pour le style des contrôles natifs.
