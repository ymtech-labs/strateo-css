/**
 * Pure helpers that list the utility classes of the compiled framework, so
 * that the documentation never drifts from `src/scss/utilities`.
 */

export interface Utility {
  /** Class name without the leading dot, e.g. `u-mt-4`. */
  readonly name: string;
  readonly declarations: readonly string[];
  /** Media query condition when the class only applies at some widths. */
  readonly media: string | null;
}

const LAYER_START = '@layer utilities {';

// `(@media … {)? .u-name { declarations }`. Rules with pseudo-classes
// (`.u-x:focus`) are complements of a base rule and are left out.
const RULE = /(?:@media\s*([^{]+?)\s*\{\s*)?\.(u-[a-z0-9-]+)\s*\{([^{}]*)\}/g;

/** Returns the content of the `utilities` cascade layer, or an empty string. */
const utilitiesLayer = (css: string): string => {
  const start = css.indexOf(LAYER_START);

  return start === -1 ? '' : css.slice(start + LAYER_START.length);
};

const splitDeclarations = (body: string): readonly string[] =>
  body
    .split(';')
    .map((declaration) => declaration.trim())
    .filter(Boolean);

/** Extracts every `u-` class of an expanded (non-minified) stylesheet. */
export const parseUtilities = (css: string): readonly Utility[] =>
  [...utilitiesLayer(css).matchAll(RULE)].map(([, media, name, body]) => ({
    name,
    declarations: splitDeclarations(body),
    media: media?.trim() ?? null,
  }));
