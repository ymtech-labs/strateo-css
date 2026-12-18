# Installation

Strateo CSS se distribue sous forme de **sources Sass** à intégrer dans un projet. Le framework n'est pas
encore publié sur npm : on copie le dossier `src/scss` dans le projet, ce qui permet aussi d'adapter les
composants, conçus comme des modèles.

## Prérequis

| Outil                                         | Version                 |
| --------------------------------------------- | ----------------------- |
| [Node.js](https://nodejs.org/)                | 22 ou +                 |
| [pnpm](https://pnpm.io/)                      | 10                      |
| [Dart Sass](https://sass-lang.com/dart-sass/) | 2 (`@use` / `@forward`) |

::: warning Sass moderne uniquement
Le framework utilise exclusivement le système de modules (`@use`, `@forward`, `sass:map`…). LibSass,
`node-sass` et l'API legacy de Sass ne sont pas supportés.
:::

## Avec Vite

C'est l'intégration recommandée pour un nouveau projet.

### 1. Créer le projet et installer Sass

```sh
pnpm create vite@latest mon-projet --template vanilla-ts
cd mon-projet
pnpm add -D sass-embedded
```

### 2. Copier les sources du framework

Copiez le dossier `src/scss` du dépôt Strateo CSS dans `src/styles/strateo` :

```text
mon-projet/
└── src/
    ├── styles/
    │   ├── strateo/      ← contenu de src/scss
    │   └── main.scss     ← vos styles
    └── main.ts
```

### 3. Déclarer le chemin de chargement

Le chemin de chargement permet d'écrire `@use "strateo/..."` depuis n'importe quel fichier.

```ts [vite.config.ts]
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';

export default defineConfig({
  css: {
    preprocessorOptions: {
      scss: {
        loadPaths: [fileURLToPath(new URL('./src/styles', import.meta.url))],
      },
    },
  },
});
```

### 4. Importer le framework

```scss [src/styles/main.scss]
// 1. Configuration (facultative), toujours en premier.
@use 'strateo/settings' with (
  $colors: (
    primary: #0f766e,
  ),
  $colors-dark: (
    primary: #5eead4,
  )
);

// 2. Le framework.
@use 'strateo/main';

// 3. Vos styles, avec les fonctions et mixins du framework.
@use 'strateo/tools' as *;

.hero {
  padding-block: spacing(16);
  color: color(primary);
}
```

```ts [src/main.ts]
import './styles/main.scss';
```

### 5. Lancer le projet

```sh
pnpm dev
```

## Sans bundler

Avec le seul compilateur Sass, passez le chemin de chargement en option :

```sh
pnpm add -D sass
pnpm exec sass --load-path=src/styles src/styles/main.scss dist/main.css --watch
```

## CSS compilé

Pour un prototype ou une page statique, vous pouvez utiliser les fichiers générés par `pnpm build` dans le
dépôt du framework (voir [Commandes](./commands)), sans aucune configuration :

| Fichier                         | Classes et tokens                     |
| ------------------------------- | ------------------------------------- |
| `dist/strateo.min.css`          | `.card`, `var(--color-primary)`       |
| `dist/strateo.prefixed.min.css` | `.st-card`, `var(--st-color-primary)` |

```html
<link rel="stylesheet" href="/css/strateo.min.css" />
```

Vous profitez alors des custom properties (`var(--color-primary)`…) mais pas des fonctions, des mixins
ni de la configuration Sass.

## Avec ou sans préfixe ?

Les noms du framework (`.card`, `.button`, `.badge`, `--color-primary`…) sont volontairement courts et
courants. Si votre page charge déjà d'autres styles, deux `.card` peuvent s'appliquer au même élément et
se mélanger. Le préfixe optionnel `$prefix` ajoute un espace de noms à tout le framework pour l'éviter.

| Votre situation                                                          | Choix            |
| ------------------------------------------------------------------------ | ---------------- |
| Nouveau projet, Strateo est la seule base CSS                            | **Sans préfixe** |
| Projet existant avec son propre CSS, ou une autre librairie (Bootstrap…) | **Avec préfixe** |
| Thème de CMS (WordPress, Drupal…), widget intégré chez un tiers          | **Avec préfixe** |
| Micro-frontends qui partagent la même page                               | **Avec préfixe** |

::: tip Le choix se fait à l'import, pas à l'installation
On installe toujours le même framework. Le préfixe se choisit au moment où on charge les styles : avec
l'option Sass `$prefix`, ou en liant le fichier CSS précompilé `strateo.prefixed.min.css` (préfixe `st-`).
On peut changer d'avis plus tard sans rien réinstaller.
:::

### Activer le préfixe

Avec Sass, choisissez votre propre préfixe. Il doit se terminer par un tiret :

```scss [src/styles/main.scss]
@use 'strateo/settings' with (
  $prefix: 'st-'
);
@use 'strateo/main';
```

Sans Sass, liez le fichier précompilé :

```html
<link rel="stylesheet" href="/css/strateo.prefixed.min.css" />
```

### Ce qui change

Le préfixe s'ajoute devant chaque classe (objets, composants, utilitaires) et chaque custom property
publique (tokens et variables des objets) :

| Sans préfixe              | Avec `$prefix: 'st-'`           |
| ------------------------- | ------------------------------- |
| `.card`, `.card__title`   | `.st-card`, `.st-card__title`   |
| `.button--outline`        | `.st-button--outline`           |
| `.o-grid`, `.o-stack--lg` | `.st-o-grid`, `.st-o-stack--lg` |
| `.u-mt-4`, `.u-hidden`    | `.st-u-mt-4`, `.st-u-hidden`    |
| `var(--color-primary)`    | `var(--st-color-primary)`       |
| `--o-grid-min`            | `--st-o-grid-min`               |

Ne changent pas : les styles des éléments HTML (`h1`, `a`, `input`…), l'attribut `data-theme`, et les
variables internes des composants (`--button-bg`, `--badge-color`), déjà isolées sur l'élément du
composant.

HTML sans préfixe :

```html
<article class="card card--featured u-mb-6">
  <div class="card__body">
    <h3 class="card__title">Titre</h3>
    <a class="button button--outline" href="#">Lire</a>
  </div>
</article>
```

Le même HTML avec le préfixe `st-` :

```html
<article class="st-card st-card--featured st-u-mb-6">
  <div class="st-card__body">
    <h3 class="st-card__title">Titre</h3>
    <a class="st-button st-button--outline" href="#">Lire</a>
  </div>
</article>
```

CSS généré, avant puis après :

```css
/* Sans préfixe */
:root {
  --color-primary: light-dark(oklch(50% 0.13 255deg), oklch(72% 0.12 255deg));
}
.card--featured {
  border-color: var(--color-primary);
}

/* Avec $prefix: 'st-' */
:root {
  --st-color-primary: light-dark(oklch(50% 0.13 255deg), oklch(72% 0.12 255deg));
}
.st-card--featured {
  border-color: var(--st-color-primary);
}
```

Dans vos propres fichiers Sass, rien ne change : `color(primary)`, `spacing(4)` ou `token(radius, md)`
renvoient automatiquement la variable préfixée.

## Vérifier l'installation

Les tokens sont émis sur `:root`. Dans la console du navigateur :

```js
getComputedStyle(document.documentElement).getPropertyValue('--spacing-4'); // "1rem" (ou '--st-spacing-4' avec le préfixe)
```

## Étapes suivantes

- [Personnaliser les tokens](./customization) de votre projet.
- Ne charger que ce dont vous avez besoin avec les [imports à la carte](./selective-imports), et centraliser la
  configuration dans un fichier `_theme.scss`.
- Découvrir les [fonctions](../reference/functions) et les [mixins](../reference/mixins).
