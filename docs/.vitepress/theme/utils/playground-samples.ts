/**
 * HTML rendered by the token playground. Each sample exercises the tokens of
 * one group, so that the compact version only shows what it edits.
 */
import type { EditableGroup } from './token-overrides';

const BUTTONS = `<div style="display: flex; flex-wrap: wrap; gap: var(--spacing-2)">
  <button class="button" type="button">Primaire</button>
  <button class="button button--secondary" type="button">Secondaire</button>
  <button class="button button--outline" type="button">Contour</button>
  <button class="button button--danger" type="button">Danger</button>
</div>`;

const BADGES = `<div style="display: flex; flex-wrap: wrap; gap: var(--spacing-2)">
  <span class="badge">Primaire</span>
  <span class="badge badge--success">Succès</span>
  <span class="badge badge--warning">Attention</span>
  <span class="badge badge--danger badge--solid">3</span>
  <span class="badge badge--info">Info</span>
</div>`;

const CARD = `<article class="card card--featured">
  <div class="card__body">
    <h3 class="card__title">Carte mise en avant</h3>
    <p class="card__text">Texte secondaire, bordure, surface et ombre suivent les tokens.</p>
  </div>
  <div class="card__footer"><a class="button button--sm" href="#">Action</a></div>
</article>`;

const FORM = `<form class="form">
  <div class="form__row">
    <div class="form__field">
      <label class="form__label" for="pg-name">Nom</label>
      <input id="pg-name" value="Ada">
    </div>
    <div class="form__field">
      <label class="form__label" for="pg-mail">E-mail</label>
      <input id="pg-mail" aria-invalid="true" aria-describedby="pg-mail-error">
      <p class="form__error" id="pg-mail-error">Adresse invalide.</p>
    </div>
  </div>
</form>`;

const SPACING = `<div class="o-stack">
  ${['2', '4', '8']
    .map(
      (step) => `<div style="display: flex; gap: var(--spacing-3); align-items: center">
    <code style="inline-size: 5rem">spacing(${step})</code>
    <span style="block-size: 0.75rem; inline-size: var(--spacing-${step}); border-radius: 2px; background: var(--color-primary)"></span>
  </div>`,
    )
    .join('\n  ')}
</div>`;

const SAMPLES: Readonly<Record<EditableGroup, readonly string[]>> = {
  color: [BUTTONS, BADGES, CARD],
  spacing: [SPACING, CARD],
  radius: [BUTTONS, BADGES, CARD],
};

/** Sample HTML for the given groups; the full set adds a form. */
export const samplesFor = (groups: readonly EditableGroup[], full: boolean): string => {
  const blocks = full
    ? [BUTTONS, BADGES, CARD, FORM, SPACING]
    : [...new Set(groups.flatMap((group) => SAMPLES[group]))];

  return `<div class="o-stack o-stack--lg">\n${blocks.join('\n')}\n</div>`;
};
