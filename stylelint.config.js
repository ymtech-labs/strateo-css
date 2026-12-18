/**
 * Stylelint configuration.
 *
 * - `stylelint-config-standard-scss`: modern CSS + SCSS rules (no stylistic rules, Prettier owns formatting).
 * - `stylelint-config-clean-order`: consistent, grouped property order.
 * - `selector-class-pattern`: enforces the naming convention of the framework:
 *     block, block__element, block--modifier, block__element--modifier
 *     optional ITCSS namespace: `o-` (objects) or `u-` (utilities)
 *     state classes: `is-*`, `has-*`
 */
const KEBAB = '[a-z][a-z0-9]*(?:-[a-z0-9]+)*';
const BEM_CLASS = new RegExp(`^(?:[ou]-)?${KEBAB}(?:__${KEBAB})?(?:--${KEBAB})?$`);

/** @type {import('stylelint').Config} */
export default {
  extends: ['stylelint-config-standard-scss', 'stylelint-config-clean-order'],
  ignoreFiles: ['dist/**', 'legacy/**', 'node_modules/**'],
  rules: {
    'selector-class-pattern': [
      BEM_CLASS,
      {
        message: (selector) =>
          `Expected "${selector}" to follow BEM (block__element--modifier) with an optional o- / u- namespace`,
      },
    ],
    'scss/load-no-partial-leading-underscore': true,
    'scss/at-rule-no-unknown': true,
    // A leading hyphen marks a module-private member (Sass module system).
    'scss/dollar-variable-pattern': [`^-?${KEBAB}$`, { ignore: 'local' }],
    'scss/at-mixin-pattern': `^-?${KEBAB}$`,
    'scss/at-function-pattern': `^-?${KEBAB}$`,
    // Blank `//` lines structure SassDoc and header blocks.
    'scss/comment-no-empty': null,
    // Grouping of related variables is left to the author.
    'scss/dollar-variable-empty-line-before': null,
    'scss/percent-placeholder-pattern': `^${KEBAB}$`,
    'at-rule-empty-line-before': [
      'always',
      {
        except: ['blockless-after-same-name-blockless', 'first-nested'],
        ignore: ['after-comment'],
        ignoreAtRules: ['else'],
      },
    ],
    'max-nesting-depth': [
      3,
      { ignore: ['pseudo-classes'], ignoreAtRules: ['include', 'media', 'container', 'supports'] },
    ],
    'selector-max-id': 0,
    'selector-max-compound-selectors': 3,
    'declaration-no-important': [true, { severity: 'warning' }],
    // The Sass helper `color(background)` is mistaken for the deprecated CSS
    // system color keyword `background` inside the native `color()` function.
    'declaration-property-value-keyword-no-deprecated': null,
  },
  overrides: [
    {
      // Utilities must win; the reset enforces `[hidden]` and reduced motion.
      files: ['src/scss/utilities/**/*.scss', 'src/scss/generic/_reset.scss'],
      rules: { 'declaration-no-important': null },
    },
  ],
};
