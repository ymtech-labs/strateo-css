/**
 * Automated WCAG 2.2 AA audit with axe-core, on every component page, in
 * light and dark, including the states that only exist after an interaction.
 */
import AxeBuilder from '@axe-core/playwright';
import type { Page } from '@playwright/test';
import { FIXTURES, THEMES, expect, test, waitForAnimations } from '../support/test';

const WCAG_22_AA = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'];

/** Readable summary of the violations, so that a failure explains itself in the CI log. */
const formatViolations = (violations: Awaited<ReturnType<AxeBuilder['analyze']>>['violations']) =>
  violations
    .map(
      ({ id, impact, help, nodes }) =>
        `[${impact}] ${id}: ${help}\n${nodes.map((node) => `  - ${node.target.join(' ')}\n    ${node.failureSummary?.replaceAll('\n', '\n    ')}`).join('\n')}`,
    )
    .join('\n\n');

const expectNoViolations = async (page: Page) => {
  const { violations } = await new AxeBuilder({ page }).withTags(WCAG_22_AA).analyze();
  expect(violations, formatViolations(violations)).toEqual([]);
};

for (const theme of THEMES) {
  test.describe(`${theme} theme`, () => {
    for (const fixture of FIXTURES) {
      test(fixture, async ({ page, openFixture }) => {
        await openFixture(fixture, theme);
        await expectNoViolations(page);
      });
    }

    test('modal open', async ({ page, openFixture }) => {
      await openFixture('modal', theme);
      await page.getByRole('button', { name: 'Supprimer le projet' }).click();
      await expect(page.getByRole('dialog')).toBeVisible();
      // Contrast is measured on the final colors, not halfway through the fade-in.
      await waitForAnimations(page);
      await expectNoViolations(page);
    });

    test('mobile menu open', async ({ page, openFixture, isMobile }) => {
      test.skip(!isMobile, 'The menu toggle only exists below the md breakpoint.');

      await openFixture('header', theme);
      await page.getByRole('button', { name: 'Menu' }).click();
      await expect(page.getByRole('link', { name: 'Accueil' })).toBeVisible();
      await expectNoViolations(page);
    });
  });
}
