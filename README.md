# Strateo CSS — Architecture & Development Guidelines

> A lightweight, reusable Sass framework built around ITCSS, BEM and selective utility classes.

## 1. Philosophie du projet

Strateo CSS est un socle CSS modulaire conçu pour être réutilisé dans différents projets web.

Son objectif est de réduire la répétition du code, de standardiser les pratiques CSS et de faciliter la maintenance des interfaces.

Le framework repose sur quatre principes :

1. **ITCSS** : organiser les styles selon leur portée et leur spécificité.
2. **BEM** : structurer les composants et leurs variantes.
3. **Sass** : mutualiser les configurations, fonctions et abstractions.
4. **Utilities** : faciliter les ajustements ponctuels sans remplacer les composants.

### Principe fondamental

BEM est la convention de développement principale.

Les utilitaires ne constituent pas une méthode de construction des interfaces. Ils sont des outils complémentaires.

Le framework ne cherche pas à reproduire Tailwind CSS.

### Strateo CSS et Tailwind CSS

Les deux approches visent un CSS cohérent, fondé sur des design tokens, mais par des chemins opposés.
Tailwind compose l'interface dans le HTML avec des classes utilitaires, et génère à la demande les
seules classes utilisées. Strateo CSS garde le HTML sémantique (`class="card card--featured"`) et
place le style dans des composants BEM écrits en SCSS : le CSS est fixe et connu à l'avance, et l'on
réduit son poids en ne chargeant que les couches ou composants utiles. Limite assumée : ce CSS
grandit avec chaque composant du projet, alors que celui de Tailwind tend à plafonner.

Strateo CSS convient aux projets dont le HTML vient de templates, d'un CMS ou d'un back-end, et aux
équipes qui préfèrent séparer structure et présentation. Tailwind convient aux interfaces faites de
composants JavaScript et au prototypage rapide.

Détails : [Philosophie](https://ymtech-labs.github.io/strateo-css/guide/philosophy) et [Imports à la carte](https://ymtech-labs.github.io/strateo-css/guide/selective-imports).

## 2. Hiérarchie des responsabilités

| Niveau     | Responsabilité             | Convention                 |
| ---------- | -------------------------- | -------------------------- |
| Settings   | Configuration globale      | Sass maps et CSS variables |
| Tools      | Fonctions et mixins        | Sass                       |
| Generic    | Normalisation globale      | CSS                        |
| Elements   | Styles des éléments HTML   | Sélecteurs HTML            |
| Objects    | Structures de mise en page | Préfixe `o-`               |
| Components | Composants d'interface     | BEM                        |
| Utilities  | Ajustements ponctuels      | Préfixe `u-`               |

Chaque couche doit respecter sa responsabilité.

Une règle ne doit pas être placée dans une couche uniquement parce qu'elle est facile à y ajouter.

## 3. ITCSS : organisation des styles

L'ordre des couches doit être respecté.

### Settings

Contient les configurations globales :

- Couleurs.
- Espacements.
- Typographies.
- Breakpoints.
- Rayons.
- Ombres.
- Dimensions.

Aucun CSS ne doit être généré directement dans cette couche.

### Tools

Contient les outils Sass :

- Fonctions.
- Mixins.
- Helpers.
- Gestion des media queries.
- Générateurs contrôlés.

Cette couche ne doit pas produire de styles CSS directement.

### Generic

Contient les règles globales de normalisation :

- Reset.
- Box sizing.
- Normalisation générale.

Éviter d'y placer des styles spécifiques à des composants.

### Elements

Contient les styles appliqués directement aux éléments HTML :

- Titres.
- Paragraphes.
- Liens.
- Images.
- Formulaires.

Les sélecteurs doivent rester peu spécifiques.

### Objects

Contient les structures de mise en page indépendantes du métier :

- Container.
- Grid.
- Stack.
- Autres structures génériques justifiées.

Les objets ne doivent pas embarquer de styles visuels propres à un composant.

### Components

Contient les composants d'interface réutilisables.

Chaque composant possède ses propres styles, sa structure BEM et ses éventuelles variantes.

### Utilities

Contient les classes utilitaires exceptionnelles.

Cette couche doit rester limitée et ne jamais devenir le principal moyen de construire une interface.

## 4. Convention BEM

BEM signifie Block, Element, Modifier.

### Block

Un composant indépendant.

```scss
.card {
}
.button {
}
.navigation {
}
```

### Element

Une partie appartenant à un composant.

```scss
.card__header {
}
.card__title {
}
.card__content {
}
.card__footer {
}
```

Un élément ne doit pas être utilisé indépendamment de son block.

### Modifier

Une variante d'un block ou d'un élément.

```scss
.card--featured {
}
.card--horizontal {
}
.button--primary {
}
.button--secondary {
}
```

### Exemple complet

```html
<article class="card card--featured">
  <header class="card__header">
    <h2 class="card__title">Titre</h2>
  </header>

  <div class="card__content">
    <p class="card__description">Description du contenu.</p>
  </div>

  <footer class="card__footer">
    <button class="button button--primary">Découvrir</button>
  </footer>
</article>
```

### Règles BEM

- Un block doit être autonome.
- Un element appartient à son block.
- Un modifier représente une véritable variante.
- Les éléments ne doivent pas être imbriqués dans leur nom.
- Éviter les sélecteurs dépendants de la structure HTML.
- Ne pas multiplier les modifiers pour des différences insignifiantes.
- Ne pas utiliser les utilitaires pour remplacer une véritable variante de composant.

## 5. Organisation des composants

Chaque composant doit avoir une responsabilité précise.

Exemple :

```scss
.card {
  padding: var(--spacing-4);
  border-radius: var(--radius-md);
  background-color: var(--color-surface);

  &--featured {
    border: 2px solid var(--color-primary);
  }

  &--horizontal {
    display: grid;
    grid-template-columns: auto 1fr;
  }

  &__title {
    font-size: var(--font-size-lg);
  }

  &__content {
    margin-top: var(--spacing-3);
  }
}
```

### Quand créer un modifier ?

Créer un modifier lorsque :

- Une variante est récurrente.
- Elle possède une signification visuelle ou fonctionnelle.
- Elle appartient réellement au composant.
- Elle mérite d'être nommée et réutilisée.

Exemple :

```html
<div class="card card--featured"></div>
```

Ne pas créer un modifier uniquement pour changer une marge ponctuelle.

## 6. Utilitaires CSS

Les utilitaires utilisent obligatoirement le préfixe `u-`.

Exemples :

```scss
.u-mt-4 {
}
.u-mb-6 {
}
.u-p-4 {
}
.u-gap-4 {
}
.u-hidden {
}
```

### Utilisation autorisée

Les utilitaires sont adaptés aux ajustements ponctuels :

- Espacement exceptionnel.
- Visibilité conditionnelle.
- Ajustement isolé d'une dimension.
- Correction locale d'un alignement.

Exemple :

```html
<article class="card u-mb-6"></article>
```

### Utilisation déconseillée

Ne pas construire entièrement les composants avec des utilitaires.

À éviter :

```html
<div class="u-flex u-items-center u-gap-4 u-p-6 u-rounded-lg u-shadow-md"></div>
```

Préférer :

```html
<div class="card"></div>
```

Puis définir les propriétés dans le fichier SCSS du composant.

### Règle de mutualisation

Lorsqu'un même ensemble de propriétés est utilisé régulièrement dans plusieurs endroits, rechercher une abstraction adaptée :

- Composant BEM si la responsabilité est visuelle ou métier.
- Objet ITCSS si la responsabilité concerne une structure de layout.
- Mixin Sass si la logique est réellement réutilisable.
- Utilitaire si l'ajustement reste ponctuel.

Ne pas créer une nouvelle abstraction sans nécessité.

## 7. Objets ITCSS

Les objets sont des structures génériques et indépendantes du contexte métier.

Exemple :

```scss
.o-container {
  width: min(100% - 2rem, var(--container-width));
  margin-inline: auto;
}
```

```scss
.o-stack {
  display: flex;
  flex-direction: column;
  gap: var(--stack-gap, 1rem);
}
```

```scss
.o-grid {
  display: grid;
  grid-template-columns: repeat(var(--grid-columns, 2), minmax(0, 1fr));
  gap: var(--grid-gap, 1rem);
}
```

Les objets doivent rester peu nombreux et répondre à des besoins structurels réels.

## 8. Design tokens

Les valeurs récurrentes doivent être centralisées.

Exemples :

```scss
:root {
  --color-primary: #2563eb;
  --color-secondary: #64748b;

  --spacing-1: 0.25rem;
  --spacing-2: 0.5rem;
  --spacing-3: 0.75rem;
  --spacing-4: 1rem;

  --radius-sm: 0.25rem;
  --radius-md: 0.5rem;
  --radius-lg: 1rem;

  --container-width: 1200px;
}
```

### Règles

- Éviter les valeurs arbitraires répétées.
- Centraliser les valeurs communes.
- Préférer les variables CSS pour les valeurs modifiables par thème.
- Utiliser les maps Sass pour les configurations et les générateurs.
- Ne pas créer de token pour chaque valeur isolée.

Les tokens doivent faciliter la cohérence, pas ajouter une couche de complexité.

## 9. Fonctions et mixins Sass

Les fonctions doivent simplifier des opérations récurrentes.

Exemples de fonctions envisageables :

```scss
rem(24px);
spacing(4);
color(primary);
fluid(16px, 24px);
```

Les mixins peuvent encapsuler :

- Media queries.
- Container queries.
- Patterns de layout réellement répétitifs.
- Logiques Sass nécessitant plusieurs déclarations.

### Règles

- Une fonction doit avoir une responsabilité claire.
- Une mixin ne doit pas simplement masquer une propriété CSS.
- Éviter les abstractions inutiles.
- Préférer les fonctionnalités natives CSS lorsqu'elles suffisent.

## 10. Responsive design

Adopter une approche mobile-first.

Les breakpoints sont centralisés dans la configuration.

Privilégier les media queries classiques :

```scss
.card {
  padding: 1rem;

  @include media-up(md) {
    padding: 2rem;
  }
}
```

Utiliser les container queries lorsque le comportement d'un composant dépend de son espace disponible plutôt que de la taille de l'écran.

Ne pas multiplier les variantes responsives des utilitaires.

## 11. Gestion de la spécificité

La spécificité doit rester faible et prévisible.

Ordre de priorité :

1. Éléments HTML.
2. Objects.
3. Components.
4. Utilities.

Les utilitaires peuvent exceptionnellement utiliser `!important` pour garantir leur fonction de surcharge.

Cette utilisation doit rester limitée et documentée.

Éviter :

- Les sélecteurs excessivement imbriqués.
- Les sélecteurs d'identifiants.
- Les cascades difficiles à anticiper.
- Les surcharges répétées.
- L'utilisation systématique de `!important`.

## 12. Sass moderne

Utiliser le système de modules Sass :

```scss
@use '../settings/tokens' as *;
@use '../tools/mixins' as *;
```

Pour exposer les modules, utiliser `@forward`.

Interdictions :

- `@import` Sass.
- Dépendances circulaires entre modules.
- Variables globales dispersées.
- Duplication des configurations.
- Générateurs produisant des classes inutiles.

## 13. Conventions de nommage

| Élément       | Convention        |
| ------------- | ----------------- |
| Block         | `.card`           |
| Element       | `.card__title`    |
| Modifier      | `.card--featured` |
| Object        | `.o-container`    |
| Utility       | `.u-mt-4`         |
| État          | `.is-active`      |
| Présence      | `.has-error`      |
| Variable Sass | `$spacing-scale`  |
| Variable CSS  | `--spacing-4`     |
| Mixin         | `media-up()`      |
| Fonction      | `rem()`           |

Les noms doivent être explicites, cohérents et indépendants du contexte métier.

## 14. Dépendances et compatibilité

Le framework doit rester indépendant des frameworks JavaScript.

Il doit fonctionner dans :

- HTML/CSS classique.
- Vite.
- React.
- Vue.
- Next.js.
- Autres environnements compatibles avec CSS.

Privilégier les fonctionnalités natives du navigateur.

Éviter les dépendances qui ne répondent pas à un besoin concret.

## 15. Règles d'évolution et de contribution

Toute nouvelle fonctionnalité doit répondre à un besoin identifié.

Avant de créer :

- Un nouvel utilitaire : vérifier qu'un composant ou un objet ne serait pas plus pertinent.
- Un nouveau modifier : vérifier qu'il représente une véritable variante.
- Une fonction Sass : vérifier qu'une fonctionnalité native ne suffit pas.
- Un nouvel objet : vérifier qu'il est indépendant du contexte métier.

Toute modification doit préserver la cohérence de l'architecture.

Les changements doivent être documentés lorsque leur utilisation ou leur comportement évolue.

La compilation doit rester fonctionnelle après chaque modification.

## 16. Philosophie finale

Strateo CSS doit rester un framework :

- Léger.
- Prévisible.
- Modulaire.
- Réutilisable.
- Facile à comprendre.
- Facile à personnaliser.
- Facile à maintenir.

Il ne doit jamais devenir une usine à gaz.

**La priorité n'est pas de proposer le maximum de classes CSS, mais de fournir la bonne abstraction au bon endroit.**

BEM structure les composants.

ITCSS organise les responsabilités.

Sass mutualise la logique.

Les utilitaires corrigent les besoins ponctuels.

Cette hiérarchie constitue la règle architecturale fondamentale de Strateo CSS.

## 17. Outillage et démarrage

| Outil                                                                    | Rôle                                                  |
| ------------------------------------------------------------------------ | ----------------------------------------------------- |
| [Node.js](https://nodejs.org/) 22+ et [pnpm](https://pnpm.io/) 10        | Runtime et gestionnaire de paquets                    |
| [Dart Sass](https://sass-lang.com/dart-sass/) 2                          | Compilation, système de modules (`@use` / `@forward`) |
| [Stylelint](https://stylelint.io/) 18 + `stylelint-config-standard-scss` | Règles SCSS, nommage BEM via `selector-class-pattern` |
| `stylelint-config-clean-order`                                           | Ordre cohérent des propriétés                         |
| [Prettier](https://prettier.io/) 3                                       | Formatage                                             |
| [Playwright](https://playwright.dev/) + `@axe-core/playwright`           | Tests d'accessibilité (WCAG 2.2 AA) et visuels        |

```sh
pnpm install
pnpm dev      # watch src/scss/main.scss -> dist/strateo.css
pnpm build    # dist/strateo.css (+ source map) et dist/strateo.min.css
pnpm lint     # stylelint + prettier --check
pnpm test:a11y    # accessibilité : axe-core (WCAG 2.2 AA) et clavier
pnpm test:visual  # régression visuelle, dans l'image Docker de Playwright
pnpm docs:dev # site de documentation en local (VitePress)
```

La documentation complète (installation, commandes, tokens, fonctions, mixins, exemples live) est
dans [`docs/`](docs/) : `pnpm docs:dev` pour la consulter, `pnpm docs:build` pour la générer.

### Structure

```text
src/scss/
├── settings/    tokens et maps de configuration (aucun CSS généré)
├── tools/       fonctions et mixins (aucun CSS généré)
├── generic/     reset, box-sizing, custom properties sur :root
├── elements/    éléments HTML
├── objects/     objets de layout, préfixe `o-`
├── components/  composants BEM, sans préfixe
├── utilities/   utilitaires, préfixe `u-`
├── _layers.scss  ordre des cascade layers
└── main.scss    point d'entrée complet
```

Les couches generic à utilities sont placées dans des cascade layers natives (`@layer`) dans l'ordre ITCSS.
Le CSS écrit par un projet hors de toute layer passe donc toujours devant celui du framework.

### Configurer les tokens

Les maps de `settings/` sont fusionnées avec les valeurs par défaut : on ne surcharge que ce qui change.

```scss
@use 'strateo/settings' with (
  $colors: (
    primary: #0f766e,
  ),
  $colors-dark: (
    primary: #5eead4,
  ),
  $spacing: (
    24: 6rem,
  ),
  $enable-dark-theme: true
);
@use 'strateo/main';
```

Chaque token est émis en custom property sur `:root` (`--color-primary`, `--spacing-4`, `--radius-md`,
`--font-size-lg`, `--z-modal`...). Les couleurs utilisent `light-dark()` : le thème suit le système,
et `data-theme="light"` ou `data-theme="dark"` le force sur n'importe quel sous-arbre.

### Outils Sass

| Outil                                                     | Rôle                                                                    |
| --------------------------------------------------------- | ----------------------------------------------------------------------- |
| `rem(24px)`                                               | Conversion px vers rem                                                  |
| `fluid(16px, 24px)`                                       | Taille fluide avec `clamp()` entre deux largeurs d'écran                |
| `token(radius, md)`                                       | `var(--radius-md)`, avec erreur de compilation si le token n'existe pas |
| `color(primary)`, `spacing(4)`, `z(modal)`                | Raccourcis de `token()`                                                 |
| `media-up(md)`, `media-down(md)`, `media-between(sm, lg)` | Media queries mobile-first (syntaxe range)                              |
| `container-up(md, name)`                                  | Container queries                                                       |
| `visually-hidden`, `focus-ring`                           | Mixins d'accessibilité                                                  |
| `utilities(mt, margin-block-start, $values)`              | Génération contrôlée de classes `u-*`                                   |

### Composants et utilitaires fournis

| Couche     | Contenu                                                                                                                                                                                                                |
| ---------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Objects    | `o-container`, `o-stack`, `o-grid`                                                                                                                                                                                     |
| Components | `button`, `card`, `badge`, `header`, `navigation`, `form`, `accordion`, `modal`                                                                                                                                        |
| Utilities  | `u-mt-*`, `u-mb-*`, `u-p-*`, `u-px-*`, `u-py-*`, `u-gap-*`, `u-mx-auto`, `u-hidden`, `u-visually-hidden`, `u-hidden-until-md`, `u-hidden-from-md`, `u-text-start/center/end`, `u-text-muted`, `u-truncate`, `u-w-full` |

`navigation` (menu mobile), `modal` et `accordion` fonctionnent sans JavaScript, grâce à la Popover API
et à `<details>`. Les utilitaires n'utilisent pas `!important` : la cascade layer `utilities` passe déjà
devant les composants, et le CSS du projet garde la main.

### Utilisation dans un projet

Copier `src/scss/` dans le projet, surcharger les settings avec `@use ... with (...)`,
puis compiler `main.scss` avec la chaîne de build du projet.

Chaque couche a aussi son point d'entrée (`strateo/generic`, `strateo/components`...), pour ne charger
que ce qui sert : voir [Imports à la carte](https://ymtech-labs.github.io/strateo-css/guide/selective-imports).
