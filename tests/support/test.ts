/**
 * Shared Playwright fixtures.
 *
 * Test pages live in `tests/fixtures/` and are served from a virtual origin
 * (`http://strateo.test`) through request interception: no web server, no
 * build step. `/strateo.css` is compiled from `src/scss/main.scss` once per
 * worker, so the tests always run against the current sources.
 */
import { readFile } from 'node:fs/promises';
import { extname, resolve, sep } from 'node:path';
import { fileURLToPath } from 'node:url';
import { test as base, expect, type Page } from '@playwright/test';
import { compileAsync } from 'sass';

export const ORIGIN = 'http://strateo.test';

export const THEMES = ['light', 'dark'] as const;
export type Theme = (typeof THEMES)[number];

/** One page per component, in `tests/fixtures/<name>.html`. */
export const FIXTURES = [
  'accordion',
  'badge',
  'button',
  'card',
  'form',
  'header',
  'modal',
] as const;
export type Fixture = (typeof FIXTURES)[number];

const ROOT = fileURLToPath(new URL('../..', import.meta.url));
const FIXTURES_DIR = resolve(ROOT, 'tests/fixtures');
const ENTRY_POINT = resolve(ROOT, 'src/scss/main.scss');

const CONTENT_TYPES: Readonly<Record<string, string>> = {
  '.css': 'text/css; charset=utf-8',
  '.html': 'text/html; charset=utf-8',
};

/** Resolves a request path inside the fixtures folder, or `null` if it escapes it. */
const toFixturePath = (pathname: string): string | null => {
  const file = resolve(FIXTURES_DIR, `.${decodeURIComponent(pathname)}`);
  return file.startsWith(`${FIXTURES_DIR}${sep}`) ? file : null;
};

type WorkerFixtures = { frameworkCss: string };
type TestFixtures = {
  /** Opens a fixture page in the given color scheme. */
  openFixture: (name: Fixture, theme?: Theme) => Promise<void>;
};

export const test = base.extend<TestFixtures, WorkerFixtures>({
  frameworkCss: [
    async ({}, use) => {
      const { css } = await compileAsync(ENTRY_POINT, { style: 'expanded' });
      await use(css);
    },
    { scope: 'worker' },
  ],

  page: async ({ page, frameworkCss }, use) => {
    await page.route(`${ORIGIN}/**`, async (route) => {
      const { pathname } = new URL(route.request().url());

      if (pathname === '/strateo.css') {
        return route.fulfill({ body: frameworkCss, contentType: CONTENT_TYPES['.css'] });
      }

      const file = toFixturePath(pathname);
      const contentType = file ? CONTENT_TYPES[extname(file)] : undefined;

      if (!file || !contentType) {
        return route.fulfill({ status: 404 });
      }

      try {
        return await route.fulfill({ body: await readFile(file), contentType });
      } catch {
        return route.fulfill({ status: 404 });
      }
    });

    await use(page);
  },

  openFixture: async ({ page }, use) => {
    await use(async (name, theme = 'light') => {
      await page.emulateMedia({ colorScheme: theme });
      await page.goto(`${ORIGIN}/${name}.html`);
      await page.evaluate(() => document.fonts.ready);
    });
  },
});

export { expect };

/** Moves the keyboard focus to `selector` the way a user would, so that `:focus-visible` matches. */
export const tabTo = async (page: Page, selector: string, maxSteps = 50): Promise<void> => {
  for (let step = 0; step < maxSteps; step += 1) {
    await page.keyboard.press('Tab');
    if (await page.evaluate((s) => document.activeElement?.matches(s) ?? false, selector)) {
      return;
    }
  }
  throw new Error(`"${selector}" is not reachable with the Tab key.`);
};

/** Waits for the running CSS transitions and animations of the page to end (opening effects). */
export const waitForAnimations = (page: Page): Promise<void> =>
  page.evaluate(async () => {
    await Promise.all(document.getAnimations().map((animation) => animation.finished));
  });
