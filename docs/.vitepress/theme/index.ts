import type { Theme } from 'vitepress';
import DefaultTheme from 'vitepress/theme';
import StrateoDemo from './components/StrateoDemo.vue';
import TokenTable from './components/TokenTable.vue';
import './style.css';

export default {
  extends: DefaultTheme,
  enhanceApp({ app }) {
    app.component('StrateoDemo', StrateoDemo);
    app.component('TokenTable', TokenTable);
  },
} satisfies Theme;
