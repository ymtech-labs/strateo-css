import { defineConfig, devices } from '@playwright/test';

const isCI = Boolean(process.env.CI);

/**
 * Two test suites share this configuration:
 *
 * - `tests/a11y`:   axe-core audit (WCAG 2.2 AA) and keyboard behaviour. Runs anywhere.
 * - `tests/visual`: screenshot comparison. Font rendering differs between operating
 *   systems, so the references are generated and compared in the official Playwright
 *   Docker image only (`pnpm test:visual`, and the CI job). Elsewhere the suite is skipped.
 */
export default defineConfig({
  testDir: 'tests',
  testMatch: '**/*.spec.ts',
  fullyParallel: true,
  forbidOnly: isCI,
  retries: 0,
  workers: isCI ? 2 : undefined,
  reporter: isCI
    ? [['github'], ['list'], ['html', { open: 'never' }]]
    : [['list'], ['html', { open: 'never' }]],

  // One reference per project, without the platform suffix: they all come from Linux.
  snapshotPathTemplate: '{testDir}/visual/__screenshots__/{projectName}/{arg}{ext}',
  expect: {
    toHaveScreenshot: {
      animations: 'disabled',
      caret: 'hide',
      scale: 'css',
      // No pixel budget: the references come from the same Docker image as the
      // comparison, so any difference is a real change (a 0.25rem radius fails).
    },
  },

  use: {
    trace: 'retain-on-failure',
  },

  projects: [
    {
      name: 'desktop',
      use: { ...devices['Desktop Chrome'], viewport: { width: 1280, height: 800 } },
    },
    {
      name: 'mobile',
      use: {
        ...devices['Desktop Chrome'],
        viewport: { width: 390, height: 844 },
        deviceScaleFactor: 1,
        isMobile: true,
        hasTouch: true,
      },
    },
  ],
});
