# Commandes

Toutes les commandes se lancent à la racine du dépôt Strateo CSS, après un `pnpm install`.

```sh
pnpm install
```

## Compiler le framework

| Commande     | Effet                                                                                    |
| ------------ | ---------------------------------------------------------------------------------------- |
| `pnpm dev`   | Recompile `dist/strateo.css` à chaque modification de `src/scss`                         |
| `pnpm build` | Génère `dist/strateo.css` (lisible, avec source map) et `dist/strateo.min.css` (minifié) |

Le dossier `dist/` n'est pas versionné.

## Qualité du code

| Commande               | Effet                                                                           |
| ---------------------- | ------------------------------------------------------------------------------- |
| `pnpm lint`            | Lance `lint:styles` puis `format:check` : à exécuter avant chaque commit        |
| `pnpm lint:styles`     | Vérifie le SCSS avec Stylelint (règles SCSS, nommage BEM, ordre des propriétés) |
| `pnpm lint:styles:fix` | Corrige automatiquement ce que Stylelint sait corriger                          |
| `pnpm format`          | Formate tous les fichiers avec Prettier                                         |
| `pnpm format:check`    | Vérifie le formatage sans modifier les fichiers                                 |

::: tip Nommage vérifié
Stylelint refuse toute classe qui ne suit pas `block__element--modifier`, avec un préfixe facultatif `o-`
(objets) ou `u-` (utilitaires). Une faute de nommage échoue donc dès `pnpm lint`.
:::

## Documentation

| Commande            | Effet                                                                      |
| ------------------- | -------------------------------------------------------------------------- |
| `pnpm docs:dev`     | Lance ce site en local avec rechargement à chaud (`http://localhost:5173`) |
| `pnpm docs:build`   | Génère le site statique dans `docs/.vitepress/dist`                        |
| `pnpm docs:preview` | Sert le site généré, pour le vérifier avant publication                    |

La documentation compile le framework directement depuis `src/scss` : les tableaux de tokens et les
exemples se mettent à jour dès que vous modifiez une valeur, sans étape manuelle.

Pour publier le site sous un sous-chemin (par exemple `https://exemple.fr/strateo-css/`), définissez
`DOCS_BASE` au moment du build :

```sh
DOCS_BASE=/strateo-css/ pnpm docs:build
```
