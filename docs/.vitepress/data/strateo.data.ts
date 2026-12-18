/**
 * Build-time data loader: compiles the framework from `src/scss` so that the
 * documentation always shows the real tokens and the real CSS, never a copy.
 * Re-runs on every change under `src/scss` while `pnpm docs:dev` is running.
 */
import { fileURLToPath } from 'node:url';
import { compile } from 'sass';
import { defineLoader } from 'vitepress';
import { parseTokens, type Token } from './tokens';
import { parseUtilities, type Utility } from './utilities';

export interface StrateoData {
  /** Compiled framework, injected into the live examples. */
  readonly css: string;
  readonly tokens: readonly Token[];
  readonly utilities: readonly Utility[];
}

declare const data: StrateoData;
export { data };

const ENTRY = fileURLToPath(new URL('../../../src/scss/main.scss', import.meta.url));

export default defineLoader({
  watch: ['../../../src/scss/**/*.scss'],
  load(): StrateoData {
    const { css } = compile(ENTRY, { style: 'compressed' });
    const expanded = compile(ENTRY, { style: 'expanded' }).css;

    return { css, tokens: parseTokens(expanded), utilities: parseUtilities(expanded) };
  },
});
