/**
 * Pure helpers that turn the compiled framework CSS into a typed token list.
 * Kept free of I/O so they can be unit-tested and reused by any loader.
 */

export type TokenGroup =
  | 'color'
  | 'spacing'
  | 'radius'
  | 'shadow'
  | 'font-family'
  | 'font-size'
  | 'font-weight'
  | 'line-height'
  | 'container'
  | 'duration'
  | 'ease'
  | 'z';

export interface Token {
  readonly group: TokenGroup;
  readonly name: string;
  /** Custom property name, including the leading `--`. */
  readonly property: string;
  readonly value: string;
}

/**
 * Prefixes of the custom properties, mirroring `$token-groups` in
 * `src/scss/tools/_functions.scss`. Sorted longest first so that
 * `font-size` wins over a hypothetical `font` group.
 */
export const TOKEN_GROUPS: readonly TokenGroup[] = [
  'color',
  'spacing',
  'radius',
  'shadow',
  'font-family',
  'font-size',
  'font-weight',
  'line-height',
  'container',
  'duration',
  'ease',
  'z',
];

const GROUPS_BY_LENGTH = [...TOKEN_GROUPS].sort((a, b) => b.length - a.length);

const ROOT_BLOCK = /:root\s*\{([^}]*)\}/;
const DECLARATION = /--([a-z0-9-]+)\s*:\s*([^;]+);/gi;

/** Splits `font-size-lg` into its group and name, or `null` if unknown. */
export const splitProperty = (property: string): { group: TokenGroup; name: string } | null => {
  const group = GROUPS_BY_LENGTH.find((candidate) => property.startsWith(`${candidate}-`));

  return group ? { group, name: property.slice(group.length + 1) } : null;
};

/** Extracts the design tokens emitted on the first `:root` rule of a stylesheet. */
export const parseTokens = (css: string): readonly Token[] => {
  const body = ROOT_BLOCK.exec(css)?.[1] ?? '';

  return [...body.matchAll(DECLARATION)].flatMap(([, property, value]) => {
    const parts = splitProperty(property);

    return parts ? [{ ...parts, property: `--${property}`, value: value.trim() }] : [];
  });
};
