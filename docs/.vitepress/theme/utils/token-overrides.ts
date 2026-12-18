/**
 * Pure model of the token playground: which tokens were edited, the CSS that
 * previews them, and the Sass configuration that reproduces them.
 */
import type { Token } from '../../data/tokens';
import { splitLightDark } from './color';

export type EditableGroup = 'color' | 'spacing' | 'radius';

export interface Overrides {
  readonly colorLight: Readonly<Record<string, string>>;
  readonly colorDark: Readonly<Record<string, string>>;
  readonly spacing: Readonly<Record<string, string>>;
  readonly radius: Readonly<Record<string, string>>;
}

export const EMPTY_OVERRIDES: Overrides = {
  colorLight: {},
  colorDark: {},
  spacing: {},
  radius: {},
};

export const isEmpty = (overrides: Overrides): boolean =>
  Object.values(overrides).every((entries) => Object.keys(entries).length === 0);

/** Returns a copy of `overrides` where `entry[name]` is set, or removed when `value` is null. */
export const withOverride = (
  overrides: Overrides,
  entry: keyof Overrides,
  name: string,
  value: string | null,
): Overrides => {
  const { [name]: _removed, ...rest } = overrides[entry];

  return { ...overrides, [entry]: value === null ? rest : { ...rest, [name]: value } };
};

const colorDeclarations = (tokens: readonly Token[], overrides: Overrides): readonly string[] =>
  tokens
    .filter(
      ({ group, name }) =>
        group === 'color' && (name in overrides.colorLight || name in overrides.colorDark),
    )
    .map(({ name, property, value }) => {
      const original = splitLightDark(value);
      const light = overrides.colorLight[name] ?? original.light;
      const dark = overrides.colorDark[name] ?? original.dark;

      return `${property}: light-dark(${light}, ${dark});`;
    });

const plainDeclarations = (
  prefix: string,
  entries: Readonly<Record<string, string>>,
): readonly string[] =>
  Object.entries(entries).map(([name, value]) => `--${prefix}-${name}: ${value};`);

/** Unlayered `:root` rule: it wins over the framework's `generic` layer. */
export const toPreviewCss = (tokens: readonly Token[], overrides: Overrides): string => {
  const declarations = [
    ...colorDeclarations(tokens, overrides),
    ...plainDeclarations('spacing', overrides.spacing),
    ...plainDeclarations('radius', overrides.radius),
  ];

  return declarations.length ? `:root { ${declarations.join(' ')} }` : '';
};

const sassMap = (
  variable: string,
  entries: Readonly<Record<string, string>>,
  quoteKeys: boolean,
): string | null => {
  const pairs = Object.entries(entries);

  if (!pairs.length) {
    return null;
  }

  const body = pairs
    .map(([key, value]) => `    ${quoteKeys ? `"${key}"` : key}: ${value},`)
    .join('\n');

  return `  ${variable}: (\n${body}\n  ),`;
};

/** `@use "strateo/settings" with (…)` reproducing the edited tokens. */
export const toSassConfig = (overrides: Overrides): string => {
  const maps = [
    sassMap('$colors', overrides.colorLight, true),
    sassMap('$colors-dark', overrides.colorDark, true),
    sassMap('$spacing', overrides.spacing, false),
    sassMap('$radii', overrides.radius, true),
  ].filter((map): map is string => map !== null);

  return maps.length
    ? `@use "strateo/settings" with (\n${maps.join('\n')}\n);`
    : "// Aucun token modifié : la configuration par défaut s'applique.";
};
