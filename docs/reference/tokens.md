---
aside: false
---

# Design tokens

Chaque token est défini dans une map de `settings/`, émis en custom property sur `:root`
(`--{groupe}-{nom}`) et accessible en Sass avec [`token()`](./functions#token) ou un raccourci.
Les tableaux ci-dessous sont générés à partir du framework compilé : ils montrent toujours les valeurs
réelles.

```scss
@use 'strateo/tools' as *;

.alert {
  padding: spacing(4); // var(--spacing-4)
  border-radius: token(radius, md); // var(--radius-md)
  color: color(text); // var(--color-text)
  transition: opacity token(duration, base); // var(--duration-base)
}
```

Pour modifier ou ajouter des valeurs, voir [Personnalisation](../guide/customization). Pour essayer
des valeurs en direct, ouvrez « Essayer en direct » sous les couleurs, les espacements et les rayons,
ou le [Playground](../playground) complet.

## Couleurs

Rôles sémantiques neutres, à remplacer par l'identité de chaque projet. Les aperçus suivent le thème
clair ou sombre de cette documentation. Map : `$colors` et `$colors-dark`.

<TokenTable group="color" />

<TokenPlayground :groups="['color']" compact />

## Espacements

Base de 4px : la clé est un multiple de la base, `spacing(4)` vaut `1rem`. Map : `$spacing`.

<TokenTable group="spacing" />

<TokenPlayground :groups="['spacing']" compact />

## Rayons

Map : `$radii`.

<TokenTable group="radius" />

<TokenPlayground :groups="['radius']" compact />

## Ombres

Map : `$shadows`.

<TokenTable group="shadow" />

## Polices

Map : `$font-families`.

<TokenTable group="font-family" />

## Tailles de texte

Les tailles fluides utilisent `clamp()` entre 320px et 1280px de large. Map : `$font-sizes`.

<TokenTable group="font-size" />

## Graisses

Map : `$font-weights`.

<TokenTable group="font-weight" />

## Interlignages

Map : `$line-heights`.

<TokenTable group="line-height" />

## Conteneurs

Largeurs maximales des conteneurs. Map : `$containers`.

<TokenTable group="container" />

## Durées

Survolez une ligne pour voir l'animation. Map : `$durations`.

<TokenTable group="duration" />

## Courbes d'accélération

Map : `$easings`.

<TokenTable group="ease" />

## Z-index

Des couches nommées plutôt que des nombres arbitraires : `z(modal)`. Map : `$z-indexes`.

<TokenTable group="z" />

## Breakpoints

Les breakpoints ne sont pas des custom properties (elles ne fonctionnent pas dans les media queries).
Ils s'utilisent avec les mixins [`media-up()`](./mixins#media-up) et [`container-up()`](./mixins#container-up).

| Clé  | Viewport (`$breakpoints`) | Container (`$container-breakpoints`) |
| ---- | ------------------------- | ------------------------------------ |
| `sm` | `36em` (576px)            | `24rem` (384px)                      |
| `md` | `48em` (768px)            | `40rem` (640px)                      |
| `lg` | `64em` (1024px)           | `56rem` (896px)                      |
| `xl` | `80em` (1280px)           |                                      |
