#!/usr/bin/env node
/**
 * Runs the Playwright suite in the official Playwright Docker image, the same
 * environment as the CI, so that screenshots match pixel for pixel whatever the
 * host OS. Arguments are forwarded to `playwright test`:
 *
 *   pnpm test:visual                      compare against the references
 *   pnpm test:visual:update               regenerate the references
 *   pnpm test:visual --grep modal         any other Playwright option
 *
 * The image tag follows the exact `@playwright/test` version of package.json.
 */
import { spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import process from 'node:process';

const SEMVER = /^\d+\.\d+\.\d+$/;

const readPackage = () => JSON.parse(readFileSync(new URL('../package.json', import.meta.url)));

const playwrightImage = ({ devDependencies = {} }) => {
  const version = devDependencies['@playwright/test'];
  if (!SEMVER.test(version ?? '')) {
    throw new Error(
      `@playwright/test must be pinned to an exact version in package.json (found "${version}"): ` +
        'the Docker image tag and the CI depend on it.',
    );
  }
  return `mcr.microsoft.com/playwright:v${version}-noble`;
};

// Files written in the mounted folder belong to root inside the container:
// hand them back to the host user on Linux.
const restoreOwnership = () =>
  typeof process.getuid === 'function'
    ? `chown -R ${process.getuid()}:${process.getgid()} tests/visual/__screenshots__ playwright-report test-results 2>/dev/null || true`
    : 'true';

const main = () => {
  const pkg = readPackage();
  const image = playwrightImage(pkg);
  const pnpm = `npx --yes ${pkg.packageManager}`;

  // `"$@"` keeps the forwarded arguments intact, without shell re-interpretation.
  const script = [
    `${pnpm} config set store-dir /pnpm-store >/dev/null`,
    `${pnpm} install --frozen-lockfile --reporter=silent`,
    `${pnpm} exec playwright test "$@"; status=$?`,
    restoreOwnership(),
    'exit $status',
  ].join(' && ');

  const { status, error } = spawnSync(
    'docker',
    [
      'run',
      '--rm',
      '--init',
      '--ipc=host',
      '--volume',
      `${process.cwd()}:/work`,
      // Linux node_modules in an anonymous volume: the host ones stay untouched.
      '--volume',
      '/work/node_modules',
      '--volume',
      'strateo-css-pnpm-store:/pnpm-store',
      '--workdir',
      '/work',
      '--env',
      'VISUAL_REGRESSION=1',
      '--env',
      'CI',
      image,
      'bash',
      '-c',
      script,
      'bash',
      ...process.argv.slice(2),
    ],
    { stdio: 'inherit' },
  );

  if (error) {
    throw new Error(`Could not start Docker (${error.message}). Is Docker installed and running?`);
  }
  process.exitCode = status ?? 1;
};

main();
