---
layout: home

hero:
  name: Strateo CSS
  text: Un socle Sass léger et prévisible
  tagline: ITCSS pour structurer, BEM d'abord, Sass pour mutualiser, utilitaires avec parcimonie.
  actions:
    - theme: brand
      text: Installation
      link: /guide/installation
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
