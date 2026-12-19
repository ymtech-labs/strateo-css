import { defineConfig } from 'vitepress';
import { demoFence } from './markdown/demo-fence';

const REPOSITORY = 'https://github.com/ymtech-labs/strateo-css';
// Sub-path when served from a project page (e.g. `/strateo-css/`).
const BASE = process.env.DOCS_BASE ?? '/';

export default defineConfig({
  lang: 'fr-FR',
  title: 'Strateo CSS',
  description:
    'Framework Sass léger : ITCSS, composants BEM, design tokens et quelques utilitaires.',
  base: BASE,
  cleanUrls: true,
  lastUpdated: true,

  markdown: {
    config: (md) => md.use(demoFence),
  },

  themeConfig: {
    nav: [
      { text: 'Guide', link: '/guide/installation', activeMatch: '/guide/' },
      { text: 'Composants', link: '/components/button', activeMatch: '/components/' },
      { text: 'Référence', link: '/reference/tokens', activeMatch: '/reference/' },
      { text: 'Playground', link: '/playground' },
    ],

    sidebar: [
      {
        text: 'Démarrer',
        items: [
          { text: 'Installation', link: '/guide/installation' },
          { text: 'Imports à la carte', link: '/guide/selective-imports' },
          { text: 'Commandes', link: '/guide/commands' },
        ],
      },
      {
        text: 'Concepts',
        items: [
          { text: 'Philosophie', link: '/guide/philosophy' },
          { text: 'Architecture', link: '/guide/architecture' },
          { text: 'Personnalisation', link: '/guide/customization' },
        ],
      },
      {
        text: 'Composants',
        items: [
          { text: 'Accordion', link: '/components/accordion' },
          { text: 'Badge', link: '/components/badge' },
          { text: 'Button', link: '/components/button' },
          { text: 'Card', link: '/components/card' },
          { text: 'Form', link: '/components/form' },
          { text: 'Header', link: '/components/header' },
          { text: 'Modal', link: '/components/modal' },
          { text: 'Navigation', link: '/components/navigation' },
        ],
      },
      {
        text: 'Référence',
        items: [
          { text: 'Design tokens', link: '/reference/tokens' },
          { text: 'Playground', link: '/playground' },
          { text: 'Objets', link: '/reference/objects' },
          { text: 'Utilitaires', link: '/reference/utilities' },
          { text: 'Fonctions', link: '/reference/functions' },
          { text: 'Mixins', link: '/reference/mixins' },
        ],
      },
    ],

    // Shown on the home page only. The roadmap stays out of the nav and sidebar on purpose:
    // it is an indicative vision, not part of the framework documentation.
    footer: {
      message: `<a href="${BASE}roadmap">Feuille de route</a> (vision indicative)`,
    },

    socialLinks: [{ icon: 'github', link: REPOSITORY }],

    editLink: {
      pattern: `${REPOSITORY}/edit/main/docs/:path`,
      text: 'Modifier cette page sur GitHub',
    },

    search: {
      provider: 'local',
      options: {
        translations: {
          button: { buttonText: 'Rechercher', buttonAriaLabel: 'Rechercher' },
          modal: {
            noResultsText: 'Aucun résultat pour',
            resetButtonTitle: 'Effacer la recherche',
            footer: { selectText: 'choisir', navigateText: 'naviguer', closeText: 'fermer' },
          },
        },
      },
    },

    outline: { level: [2, 3], label: 'Sur cette page' },
    docFooter: { prev: 'Page précédente', next: 'Page suivante' },
    lastUpdated: { text: 'Mis à jour le' },
    darkModeSwitchLabel: 'Apparence',
    lightModeSwitchTitle: 'Passer au thème clair',
    darkModeSwitchTitle: 'Passer au thème sombre',
    sidebarMenuLabel: 'Menu',
    returnToTopLabel: 'Retour en haut',
    langMenuLabel: 'Langue',
    notFound: {
      title: 'Page introuvable',
      quote: "Cette page n'existe pas ou a été déplacée.",
      linkText: "Retour à l'accueil",
    },
  },
});
