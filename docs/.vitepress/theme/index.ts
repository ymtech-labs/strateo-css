import type { Theme } from 'vitepress';
import DefaultTheme from 'vitepress/theme';
import ComponentPlayground from './components/ComponentPlayground.vue';
import StrateoDemo from './components/StrateoDemo.vue';
import TokenTable from './components/TokenTable.vue';
import UtilityTable from './components/UtilityTable.vue';
import './style.css';

export default {
  extends: DefaultTheme,
  enhanceApp({ app }) {
    app.component('StrateoDemo', StrateoDemo);
    app.component('TokenTable', TokenTable);
    app.component('UtilityTable', UtilityTable);
    app.component('ComponentPlayground', ComponentPlayground);
  },
} satisfies Theme;
