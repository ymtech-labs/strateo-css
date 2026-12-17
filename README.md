# FEO framework

Personal, project-agnostic Sass framework.

> BEM first, ITCSS to structure, Sass to share, utilities sparingly.

## Stack

| Tool                                                                     | Role                                                |
| ------------------------------------------------------------------------ | --------------------------------------------------- |
| [Node.js](https://nodejs.org/) 22+ and [pnpm](https://pnpm.io/) 10       | Runtime and package manager                         |
| [Dart Sass](https://sass-lang.com/dart-sass/) 2                          | Compiler, Sass module system (`@use`)               |
| [Stylelint](https://stylelint.io/) 18 + `stylelint-config-standard-scss` | Lint rules, BEM naming via `selector-class-pattern` |
| `stylelint-config-clean-order`                                           | Consistent property order                           |
| [Prettier](https://prettier.io/) 3                                       | Formatting                                          |

## Getting started

```sh
pnpm install
pnpm dev      # watch src/scss/main.scss -> dist/feo.css
pnpm build    # dist/feo.css (+ source map) and dist/feo.min.css
pnpm lint     # stylelint + prettier --check
```

## Structure

```text
src/scss/
├── settings/    tokens and configuration maps (no CSS output)
├── tools/       functions and mixins (no CSS output)
├── generic/     reset, box-sizing, :root custom properties
├── elements/    bare HTML elements
├── objects/     layout objects, `o-` prefix
├── components/  BEM components, no prefix
├── utilities/   utilities, `u-` prefix
└── main.scss    entry point, defines the cascade layer order
legacy/          previous version of the framework, migrated then removed
```

## Naming

- Components: `.card`, `.card__title`, `.card--featured`
- Objects: `.o-container`, `.o-stack--lg`
- Utilities: `.u-mt-4`, `.u-hidden`
- States: `.is-active`, `.has-error`

## Using it in a project

Copy `src/scss/` into the project, override the settings with `@use ... with (...)`,
and compile `main.scss` with the project's own pipeline.

## Legacy code

`legacy/` holds the former `@import`-based version. Its useful parts (pure CSS accordion,
script-free modal, grid and flex mixins, maps) are migrated into the new layers step by step;
the folder is deleted once the migration is complete. It is ignored by Stylelint and Prettier.
