---
aside: false
---

# Playground

Modifiez les couleurs, les espacements et les rayons : les composants ci-dessous se mettent à jour en
direct. Quand le résultat vous convient, copiez la configuration Sass générée dans le fichier
`_theme.scss` de votre projet (voir [Imports à la carte](./guide/selective-imports#configurer-les-tokens-une-seule-fois)).

<TokenPlayground />

## Bon à savoir

- **Couleurs** : chaque rôle a une valeur claire et une valeur sombre, émises avec `light-dark()`.
  Basculez l'aperçu en thème sombre pour régler la seconde. Le sélecteur de couleur du navigateur
  travaille en sRGB : la configuration exportée utilise donc des valeurs hexadécimales, alors que les
  valeurs par défaut sont en OKLCH.
- **Espacements et rayons** : toute longueur CSS valide est acceptée (`1.25rem`, `18px`,
  `clamp(…)`…). Une valeur invalide est signalée et ignorée.
- **Export** : seuls les tokens modifiés apparaissent dans le `@use … with (…)`. Les maps de settings
  sont fusionnées avec les valeurs par défaut, le reste ne change pas.
- **Rien n'est enregistré** : recharger la page rétablit les valeurs par défaut.

Les autres tokens (typographie, ombres, z-index…) se configurent de la même manière : voir
[Design tokens](./reference/tokens) et [Personnalisation](./guide/customization).
