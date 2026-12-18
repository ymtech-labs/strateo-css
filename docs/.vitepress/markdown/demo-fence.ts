/**
 * markdown-it plugin: a fenced block tagged `demo` renders a live preview of
 * its HTML, styled by the framework, above the highlighted source.
 *
 *   ```html demo
 *   <p style="padding: var(--spacing-4)">Hello</p>
 *   ```
 */
import type MarkdownIt from 'markdown-it';

const DEMO_FLAG = 'demo';

const hasDemoFlag = (info: string): boolean => info.trim().split(/\s+/).includes(DEMO_FLAG);

const withoutDemoFlag = (info: string): string =>
  info
    .trim()
    .split(/\s+/)
    .filter((part) => part !== DEMO_FLAG)
    .join(' ');

export const demoFence = (md: MarkdownIt): void => {
  const renderFence = md.renderer.rules.fence;

  if (!renderFence) {
    throw new Error('demoFence must be registered after the default fence renderer.');
  }

  md.renderer.rules.fence = (tokens, index, options, env, self) => {
    const token = tokens[index];

    if (!hasDemoFlag(token.info)) {
      return renderFence(tokens, index, options, env, self);
    }

    token.info = withoutDemoFlag(token.info);

    // URI encoding keeps the HTML out of the Vue template compiler.
    const html = encodeURIComponent(token.content.trim());
    const code = renderFence(tokens, index, options, env, self);

    return `<div class="demo-block"><StrateoDemo html="${html}" />${code}</div>`;
  };
};
