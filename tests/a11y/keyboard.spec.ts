/**
 * Keyboard and assistive technology behaviour that axe-core cannot check on a
 * static page: visible focus, modal focus management, mobile menu, form labels.
 */
import type { Page } from '@playwright/test';
import { FIXTURES, THEMES, expect, tabTo, test } from '../support/test';

/** WCAG 2.4.13 (AAA) and 1.4.11 (AA) both ask for a 3:1 contrast on the focus indicator. */
const MIN_FOCUS_CONTRAST = 3;
const MIN_OUTLINE_WIDTH = 2;

type FocusIssue = { element: string; issue: string };

/**
 * Checks the focus indicator of the active element, in the page: a solid outline
 * at least 2px wide whose color contrasts with the background it is drawn on.
 * Returns `null` when the focus has left the document content.
 */
const inspectFocus = (page: Page, minWidth: number, minContrast: number) =>
  page.evaluate(
    ([minOutlineWidth, minRatio]): FocusIssue[] | null => {
      const element = document.activeElement;
      if (!element || element === document.body) return null;

      const canvas = document.createElement('canvas');
      canvas.width = 1;
      canvas.height = 1;
      const context = canvas.getContext('2d', { willReadFrequently: true })!;

      // The canvas resolves any CSS color (oklch(), color-mix()...) to sRGB.
      const toRgba = (color: string): [number, number, number, number] => {
        context.clearRect(0, 0, 1, 1);
        context.fillStyle = color;
        context.fillRect(0, 0, 1, 1);
        const [r, g, b, a] = context.getImageData(0, 0, 1, 1).data;
        return [r, g, b, a / 255];
      };

      const luminance = ([r, g, b]: number[]) => {
        const [R, G, B] = [r, g, b].map((channel) => {
          const c = channel / 255;
          return c <= 0.04045 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4;
        });
        return 0.2126 * R + 0.7152 * G + 0.0722 * B;
      };

      const contrast = (a: number[], b: number[]) => {
        const [light, dark] = [luminance(a), luminance(b)].sort((x, y) => y - x);
        return (light + 0.05) / (dark + 0.05);
      };

      // Background under the outline: the element itself for an inset outline,
      // its ancestors otherwise. Translucent layers are blended down to the
      // first opaque one.
      const effectiveBackground = (start: Element | null): number[] => {
        const layers: [number, number, number, number][] = [];
        for (let node = start; node; node = node.parentElement) {
          const rgba = toRgba(getComputedStyle(node).backgroundColor);
          if (rgba[3] > 0) layers.push(rgba);
          if (rgba[3] === 1) break;
        }
        return layers.reduceRight<number[]>(
          (below, [r, g, b, a]) => [r, g, b].map((c, i) => c * a + below[i] * (1 - a)),
          [255, 255, 255],
        );
      };

      const style = getComputedStyle(element);
      const name = `<${element.tagName.toLowerCase()}${element.className ? ` class="${element.className}"` : ''}> "${element.textContent?.trim().slice(0, 30) ?? ''}"`;
      const issues: FocusIssue[] = [];

      if (style.outlineStyle === 'none' || parseFloat(style.outlineWidth) < minOutlineWidth) {
        issues.push({
          element: name,
          issue: `outline ${style.outlineStyle} ${style.outlineWidth}, expected at least ${minOutlineWidth}px`,
        });
        return issues;
      }

      const inset = parseFloat(style.outlineOffset) < 0;
      const background = effectiveBackground(inset ? element : element.parentElement);
      const ratio = contrast(toRgba(style.outlineColor), background);

      if (ratio < minRatio) {
        issues.push({
          element: name,
          issue: `focus outline contrast ${ratio.toFixed(2)}:1, expected ${minRatio}:1`,
        });
      }
      return issues;
    },
    [minWidth, minContrast] as const,
  );

/** Tabs through the whole page and returns the focus problems found on the way. */
const auditFocusOrder = async (page: Page, maxSteps = 40) => {
  const issues: FocusIssue[] = [];
  let visited = 0;

  for (let step = 0; step < maxSteps; step += 1) {
    await page.keyboard.press('Tab');
    const result = await inspectFocus(page, MIN_OUTLINE_WIDTH, MIN_FOCUS_CONTRAST);
    if (result === null) break;
    visited += 1;
    issues.push(...result);
  }

  return { issues, visited };
};

test.describe('visible focus', () => {
  for (const theme of THEMES) {
    for (const fixture of FIXTURES) {
      test(`${fixture} (${theme})`, async ({ page, openFixture }) => {
        await openFixture(fixture, theme);
        const { issues, visited } = await auditFocusOrder(page);

        if (fixture !== 'badge') expect(visited, 'focusable elements').toBeGreaterThan(0);
        expect(issues, JSON.stringify(issues, null, 2)).toEqual([]);
      });
    }
  }
});

test.describe('modal', () => {
  test.beforeEach(async ({ openFixture }) => {
    await openFixture('modal');
  });

  test('opens as a modal dialog and moves the focus inside', async ({ page }) => {
    await tabTo(page, '[command="show-modal"]');
    await page.keyboard.press('Enter');

    const dialog = page.getByRole('dialog', { name: 'Confirmer la suppression' });
    await expect(dialog).toBeVisible();
    expect(await dialog.evaluate((element) => element.matches(':modal'))).toBe(true);
    await expect(dialog.getByRole('button', { name: 'Fermer' })).toBeFocused();
  });

  test('keeps the focus inside and the page inert', async ({ page }) => {
    await page.getByRole('button', { name: 'Supprimer le projet' }).click();
    const dialog = page.getByRole('dialog', { name: 'Confirmer la suppression' });
    await expect(dialog).toBeVisible();

    // The focus may leave for the browser UI (the document itself), never for the page.
    for (let step = 0; step < 8; step += 1) {
      await page.keyboard.press('Tab');
      const location = await page.evaluate(() => {
        const active = document.activeElement;
        if (!active || active === document.body) return 'outside-document';
        return active.closest('dialog#confirm') ? 'dialog' : 'page';
      });
      expect(location).not.toBe('page');
    }

    const pageLink = page.getByText('Lien après les déclencheurs');
    await pageLink.focus();
    await expect(pageLink).not.toBeFocused();
  });

  test('closes with Escape and gives the focus back to its trigger', async ({ page }) => {
    const trigger = page.getByRole('button', { name: 'Supprimer le projet' });
    await tabTo(page, '[command="show-modal"]');
    await page.keyboard.press('Enter');
    await expect(page.getByRole('dialog')).toBeVisible();

    await page.keyboard.press('Escape');
    await expect(page.getByRole('dialog')).toBeHidden();
    await expect(trigger).toBeFocused();
  });

  test('closes with its close button and on a backdrop click', async ({ page }) => {
    const trigger = page.getByRole('button', { name: 'Supprimer le projet' });
    const dialog = page.getByRole('dialog', { name: 'Confirmer la suppression' });

    await trigger.click();
    await dialog.getByRole('button', { name: 'Fermer' }).click();
    await expect(dialog).toBeHidden();

    await trigger.click();
    await expect(dialog).toBeVisible();
    await page.mouse.click(5, 5);
    await expect(dialog).toBeHidden();
  });

  test('non-blocking popover variant closes with Escape', async ({ page }) => {
    await tabTo(page, '[popovertarget="details"]');
    await page.keyboard.press('Enter');
    const panel = page.getByRole('dialog', { name: 'Détails' });
    await expect(panel).toBeVisible();

    await page.keyboard.press('Escape');
    await expect(panel).toBeHidden();
    await expect(page.getByRole('button', { name: 'Voir les détails' })).toBeFocused();
  });
});

test.describe('navigation', () => {
  test('mobile menu opens, is keyboard reachable and closes with Escape', async ({
    page,
    openFixture,
    isMobile,
  }) => {
    test.skip(!isMobile, 'The menu toggle only exists below the md breakpoint.');
    await openFixture('header');

    const toggle = page.getByRole('button', { name: 'Menu' });
    const home = page.getByRole('link', { name: 'Accueil' });
    await expect(home).toBeHidden();

    await tabTo(page, '.navigation__toggle');
    await page.keyboard.press('Enter');
    await expect(home).toBeVisible();
    await expect(home).toHaveAttribute('aria-current', 'page');

    // Popover focus navigation: the next Tab enters the open panel.
    await page.keyboard.press('Tab');
    await expect(home).toBeFocused();

    await page.keyboard.press('Escape');
    await expect(home).toBeHidden();
    await expect(toggle).toBeFocused();
  });

  test('desktop shows the links inline, without a toggle', async ({
    page,
    openFixture,
    isMobile,
  }) => {
    test.skip(isMobile, 'Desktop layout only.');
    await openFixture('header');

    await expect(page.getByRole('button', { name: 'Menu' })).toBeHidden();
    await tabTo(page, '.navigation__link');
    await expect(page.getByRole('link', { name: 'Accueil' })).toBeFocused();
  });
});

test.describe('form', () => {
  test('every control has a label and messages are announced', async ({ page, openFixture }) => {
    await openFixture('form');

    for (const control of await page.locator('form :is(input, select, textarea)').all()) {
      await expect(control).toHaveAccessibleName(/\S/);
    }

    const email = page.getByRole('textbox', { name: 'E-mail' });
    await expect(email).toHaveAccessibleDescription('Nous ne le partagerons pas.');

    const phone = page.getByRole('textbox', { name: 'Téléphone' });
    await expect(phone).toHaveAttribute('aria-invalid', 'true');
    await expect(phone).toHaveAccessibleDescription('Numéro incomplet.');
  });
});
