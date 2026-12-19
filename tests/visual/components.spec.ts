/**
 * Visual regression: every component page, in light and dark, on desktop and
 * mobile, plus the states that only exist after an interaction.
 *
 * Update the references after an intended change with `pnpm test:visual:update`.
 */
import { FIXTURES, THEMES, expect, tabTo, test } from '../support/test';

test.skip(
  !process.env.VISUAL_REGRESSION,
  'Screenshots are compared in the Playwright Docker image only: run `pnpm test:visual`.',
);

for (const theme of THEMES) {
  test.describe(`${theme} theme`, () => {
    for (const fixture of FIXTURES) {
      test(fixture, async ({ page, openFixture }) => {
        await openFixture(fixture, theme);
        await expect(page).toHaveScreenshot(`${fixture}-${theme}.png`, { fullPage: true });
      });
    }

    test('button with keyboard focus', async ({ page, openFixture }) => {
      await openFixture('button', theme);
      await tabTo(page, '.button');
      await expect(page.locator('.button').first()).toBeFocused();
      await expect(page).toHaveScreenshot(`button-focus-${theme}.png`);
    });

    test('modal open', async ({ page, openFixture }) => {
      await openFixture('modal', theme);
      await page.getByRole('button', { name: 'Supprimer le projet' }).click();
      await expect(page.getByRole('dialog', { name: 'Confirmer la suppression' })).toBeVisible();
      await expect(page).toHaveScreenshot(`modal-open-${theme}.png`);
    });

    test('mobile menu open', async ({ page, openFixture, isMobile }) => {
      test.skip(!isMobile, 'The menu toggle only exists below the md breakpoint.');

      await openFixture('header', theme);
      await page.getByRole('button', { name: 'Menu' }).click();
      await expect(page.getByRole('link', { name: 'Accueil' })).toBeVisible();
      await expect(page).toHaveScreenshot(`menu-open-${theme}.png`);
    });
  });
}
