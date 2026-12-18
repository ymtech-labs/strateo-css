# Philosophie

> **BEM d'abord, ITCSS pour structurer, Sass pour mutualiser, utilitaires avec parcimonie.**

Strateo CSS est un socle pour écrire son propre CSS proprement, pas une boîte de classes à assembler dans
le HTML. Cette page explique ce choix et le compare à l'approche utility-first de
[Tailwind CSS](https://tailwindcss.com/), une approche différente et tout aussi légitime.

## Les quatre principes

1. **BEM d'abord.** Une interface se construit avec des composants nommés (`.card`, `.card__title`,
   `.card--featured`) qui encapsulent leurs styles. Une variante récurrente devient un modifier.
2. **ITCSS pour structurer.** Les styles sont rangés par portée et par spécificité, de `settings` à
   `utilities`, et placés dans des cascade layers natives. Voir [Architecture](./architecture).
3. **Sass pour mutualiser.** Tokens, maps, fonctions et mixins évitent de répéter les valeurs, et
   vérifient à la compilation qu'un token existe.
4. **Utilitaires avec parcimonie.** Quelques classes `u-` pour un ajustement ponctuel, jamais pour
   reconstruire un composant.

## Deux approches

|                        | Strateo CSS                                                                    | Tailwind CSS                                                                           |
| ---------------------- | ------------------------------------------------------------------------------ | -------------------------------------------------------------------------------------- |
| Unité de travail       | Le composant BEM, écrit en SCSS                                                | La classe utilitaire, composée dans le HTML                                            |
| Où vit le style        | Dans les feuilles de style                                                     | Dans les attributs `class` du balisage                                                 |
| HTML                   | Sémantique et court : `class="card card--featured"`                            | Descriptif et long : une classe par déclaration                                        |
| Poids du CSS           | Fixe, connu à l'avance, réglable par [imports à la carte](./selective-imports) | Généré à la demande en scannant les sources : seules les classes utilisées sont émises |
| Design tokens          | Maps Sass, émises en custom properties                                         | Variables de thème (`@theme`), émises en custom properties                             |
| Réutilisation          | Un composant = un nom de classe                                                | Un composant du framework JS, ou `@apply`                                              |
| Outillage requis       | Un compilateur Sass                                                            | Le moteur Tailwind dans la chaîne de build                                             |
| Courbe d'apprentissage | Connaître BEM, ITCSS et Sass                                                   | Connaître le vocabulaire des utilitaires                                               |

### Poids fixe ou généré à la demande

Tailwind analyse vos fichiers et ne génère que les classes que vous écrivez : le CSS final suit l'usage
réel, et reste petit même sur de gros projets. En contrepartie, le CSS dépend du contenu des sources.

Strateo CSS produit un CSS fixe : environ 20 Ko minifié pour tout le framework (4,5 Ko gzip), qui ne
grandit pas avec le nombre de pages puisque les pages réutilisent les mêmes composants. Pour aller plus
bas, on retire des fichiers avec les [imports à la carte](./selective-imports).

### HTML sémantique

Avec BEM, le HTML décrit **ce qu'est** un élément, la feuille de style décrit **à quoi il ressemble** :

```html
<article class="card card--featured">
  <h2 class="card__title">Titre</h2>
</article>
```

Changer l'apparence de toutes les cartes se fait à un seul endroit, sans toucher au balisage. L'approche
utility-first fait le choix inverse : le style est visible directement dans le HTML, ce qui évite de
naviguer entre fichiers et de nommer les choses, et la réutilisation passe par les composants du
framework JavaScript.

## Quand choisir l'un ou l'autre ?

**Strateo CSS convient bien quand :**

- le HTML vient d'un CMS, d'un back-end ou de templates où l'on veut des classes sémantiques et stables ;
- l'équipe préfère séparer structure et présentation, et relire du CSS plutôt que des listes de classes ;
- le projet doit rester compilable avec Sass seul, sans dépendre d'un moteur de génération ;
- on veut un socle léger à adapter, avec ses propres composants.

**Tailwind CSS convient bien quand :**

- l'interface est faite de composants JavaScript (React, Vue, Svelte…) qui portent déjà la réutilisation ;
- on prototype vite et on veut itérer sur le style sans quitter le balisage ;
- l'équipe connaît déjà son vocabulaire et veut un système de design très complet sans l'écrire.

Les deux approches visent la même chose (un CSS cohérent, fondé sur des tokens, facile à maintenir) par
des chemins différents.

## Les utilitaires dans Strateo CSS

Les classes `u-` existent pour les cas où écrire un modifier serait disproportionné :

```html
<!-- Un espacement en plus, sur une seule page -->
<section class="card u-mt-8">…</section>
```

Dès qu'une même combinaison revient, elle appartient au composant. Le jeu d'utilitaires reste
volontairement petit (espacements, visibilité, quelques helpers). Il n'a pas de préfixes d'état ou de
breakpoint (`hover:`, `md:`…) : seuls deux helpers de visibilité dépendent de la largeur d'écran.
