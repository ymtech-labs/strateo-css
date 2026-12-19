# Feuille de route

> [!WARNING]
> **Vision indicative.** Ce document décrit une direction possible, pas un engagement. Il ne fixe
> ni calendrier ni périmètre. La priorité reste la **V1** : stabiliser Strateo CSS. Les étapes
> suivantes ne seront engagées que si des projets réels en montrent le besoin, et leur contenu pourra
> changer d'ici là.

<!-- #region content -->

## Vision

Faire évoluer Strateo CSS, framework SCSS modulaire reposant sur ITCSS, BEM et des utilitaires ciblés,
vers un design system multiplateforme réutilisable dans des applications web et mobiles.

## Problématique

React Native ne prend pas en charge les feuilles de style CSS et SCSS. Les fondements graphiques et
architecturaux de Strateo peuvent pourtant être partagés : ce sont les design tokens, et non le CSS, qui
constituent le socle commun.

## Architecture envisagée

Transformer progressivement le dépôt en monorepo pnpm composé de trois packages indépendants :

- **`@strateo/tokens`** : référentiel centralisé des design tokens, indépendant des plateformes.
- **`@strateo/css`** : le framework SCSS actuel (ITCSS, BEM, utilitaires ciblés).
- **`@strateo/native`** : thème, utilitaires et composants compatibles React Native et Expo.

```text
strateo/
├── packages/
│   ├── tokens/
│   │   ├── colors.json
│   │   ├── spacing.json
│   │   ├── typography.json
│   │   ├── shadows.json
│   │   └── radius.json
│   ├── css/
│   │   └── src/scss/
│   └── native/
│       └── src/
│           ├── theme/
│           ├── utilities/
│           └── components/
├── apps/
│   └── documentation/
├── package.json
└── pnpm-workspace.yaml
```

## Une source de vérité unique

Les tokens seraient définis une seule fois, dans un format indépendant des technologies, puis
transformés automatiquement pour chaque plateforme :

- JSON vers SCSS pour le framework web ;
- JSON vers custom properties CSS pour le web ;
- JSON vers TypeScript pour React Native.

Chaque plateforme garderait la possibilité d'adapter certaines valeurs à ses propres contraintes.

## Tokens partageables

Couleurs, espacements, typographie (familles, tailles, graisses, hauteurs de ligne), épaisseurs et
rayons de bordure, ombres et élévations, opacités, z-index, breakpoints, animations (durées et
courbes d'accélération), tokens sémantiques et thèmes clair et sombre.

## Technologies à étudier

- **pnpm workspaces** pour le monorepo.
- **Style Dictionary** pour transformer les tokens.
- **DTCG** (Design Tokens Community Group) pour standardiser leur format.
- **Sass** pour le web.
- **TypeScript** et `StyleSheet` pour React Native.
- **Changesets** pour versionner les packages.

La documentation resterait sur VitePress : ses démos en direct couvrent déjà le besoin d'un catalogue
de composants, sans ajouter d'outil dédié.

## Étapes

| Étape  | Nom                   | Objectif                                                                                                 | Statut       |
| ------ | --------------------- | -------------------------------------------------------------------------------------------------------- | ------------ |
| **V1** | Strateo CSS           | Stabiliser le framework SCSS, ses conventions, ses composants et ses utilitaires.                        | En cours     |
| V2     | Strateo Tokens        | Extraire les design tokens dans un package indépendant et automatiser leur transformation.               | Envisagé     |
| V3     | Strateo Native        | Proposer une déclinaison React Native et Expo qui partage la même philosophie d'architecture.            | Exploratoire |
| V4     | Strateo Design System | Centraliser la documentation, les composants, les conventions graphiques et les outils de développement. | Exploratoire |

## Principes directeurs

- Simplicité et modularité, avec une faible empreinte technique.
- Packages indépendants, installables à la carte.
- Architecture progressive, sans abstraction prématurée.
- Respect des spécificités de chaque plateforme.
- Composants et variantes d'abord, utilitaires en complément et en nombre limité.
- Évolution guidée par les besoins de projets réels.

<!-- #endregion content -->
