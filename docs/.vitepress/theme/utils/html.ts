/**
 * Small pure helpers for the `render` functions of interactive demos.
 */

type ClassPart = string | false | null | undefined;

/** Joins the truthy class names: `cx('button', size && `button--${size}`)`. */
export const cx = (...parts: readonly ClassPart[]): string => parts.filter(Boolean).join(' ');

/** Adds a modifier class when the value is not empty: `modifier('button', 'sm')`. */
export const modifier = (block: string, value: string | boolean | undefined): string =>
  typeof value === 'string' && value !== '' ? `${block}--${value}` : '';

/** Renders a boolean attribute (` disabled`) or nothing. */
export const flag = (name: string, enabled: unknown): string => (enabled ? ` ${name}` : '');

/** Removes the blank lines left by optional parts of a template. */
export const tidy = (html: string): string =>
  html
    .split('\n')
    .filter((line) => line.trim() !== '')
    .join('\n')
    .trim();
