---
layout: home

hero:
  name: Strateo CSS
  text: Un socle Sass léger et prévisible
  tagline: BEM d'abord, ITCSS pour structurer, Sass pour mutualiser, utilitaires avec parcimonie.
  actions:
    - theme: brand
      text: Installation
      link: /guide/installation
    - theme: alt
      text: Philosophie
      link: /guide/philosophy
    - theme: alt
      text: Design tokens
      link: /reference/tokens
    - theme: alt
      text: GitHub
      link: https://github.com/ymtech-labs/strateo-css

features:
  - title: Architecture ITCSS
    details: Sept couches ordonnées par portée et spécificité, placées dans des cascade layers natives. Le CSS de votre projet passe toujours devant.
  - title: Composants BEM
    details: Des composants de référence (bloc, éléments, modifiers) pensés comme des modèles à adapter, pas comme une bibliothèque exhaustive.
  - title: Design tokens
    details: Couleurs, espacements, typographie, rayons, ombres, z-index… Configurables en Sass, exposés en custom properties, thème sombre avec light-dark().
  - title: Utilitaires u-
    details: Un petit jeu de classes générées depuis les maps Sass, pour les ajustements ponctuels uniquement.
---

## La philosophie en bref

1. **BEM d'abord** : l'interface se construit avec des composants nommés (`.card`, `.card__title`,
   `.card--featured`), pas en accumulant des classes dans le HTML.
2. **ITCSS pour structurer** : des couches rangées par portée et par spécificité, dans des cascade
   layers natives.
3. **Sass pour mutualiser** : tokens, fonctions et mixins, vérifiés à la compilation.
4. **Utilitaires avec parcimonie** : quelques classes `u-` pour les ajustements ponctuels.

### Ce qui fait la différence

- **Un style de composants portable.** Tailwind fonctionne aussi partout, mais un design system Tailwind
  vit le plus souvent dans des composants React ou Vue. Ici, le style des composants (`.card`, `.button`) est du CSS
  autonome, réutilisable tel quel en React, WordPress, Astro ou HTML pur.
- **Un DOM lisible.** Les classes disent ce qu'est l'élément (`card card--featured`) plutôt que la liste
  de ses propriétés. Un avantage de lisibilité, et en partie une affaire de préférence.

Le socle est léger, et on le réduit encore avec les [imports à la carte](/guide/selective-imports).
Pour une comparaison objective avec Tailwind CSS, avec ses limites, et un tableau
qui recommande l'un ou l'autre selon le projet, lisez la page [Philosophie](/guide/philosophy).
