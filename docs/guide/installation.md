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

Pour un prototype ou une page statique, vous pouvez utiliser le fichier généré par `pnpm build` dans le
dépôt du framework (voir [Commandes](./commands)), sans aucune configuration :

```html
<link rel="stylesheet" href="/css/strateo.min.css" />
```

Vous profitez alors des custom properties (`var(--color-primary)`…) mais pas des fonctions, des mixins
ni de la configuration Sass.

## Vérifier l'installation

Les tokens sont émis sur `:root`. Dans la console du navigateur :

```js
getComputedStyle(document.documentElement).getPropertyValue('--spacing-4'); // "1rem"
```

## Étapes suivantes

- [Personnaliser les tokens](./customization) de votre projet.
- Ne charger que ce dont vous avez besoin avec les [imports à la carte](./selective-imports), et centraliser la
  configuration dans un fichier `_theme.scss`.
- Découvrir les [fonctions](../reference/functions) et les [mixins](../reference/mixins).
