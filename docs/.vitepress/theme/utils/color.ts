/**
 * Color helpers for the token playground. `<input type="color">` only speaks
 * sRGB hex, while the framework's defaults are written in OKLCH.
 */

export interface ColorPair {
  readonly light: string;
  readonly dark: string;
}

const LIGHT_DARK = /^light-dark\(\s*(.+?\))\s*,\s*(.+\))\s*\)$/;
const OKLCH = /^oklch\(\s*([\d.]+)(%?)\s+([\d.]+)\s+([\d.]+)(?:deg)?\s*(?:\/[^)]*)?\)$/;
const HEX = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i;

/** Splits a `light-dark(a, b)` token value; a plain value is used for both. */
export const splitLightDark = (value: string): ColorPair => {
  const match = LIGHT_DARK.exec(value.trim());

  return match ? { light: match[1], dark: match[2] } : { light: value.trim(), dark: value.trim() };
};

const clamp01 = (value: number): number => Math.min(1, Math.max(0, value));

const toGamma = (linear: number): number =>
  linear <= 0.0031308 ? 12.92 * linear : 1.055 * linear ** (1 / 2.4) - 0.055;

const toHexByte = (channel: number): string =>
  Math.round(clamp01(channel) * 255)
    .toString(16)
    .padStart(2, '0');

/** OKLCH to sRGB hex (gamut clipped), after Björn Ottosson's OKLab matrices. */
const oklchToHex = (lightness: number, chroma: number, hue: number): string => {
  const radians = (hue * Math.PI) / 180;
  const a = chroma * Math.cos(radians);
  const b = chroma * Math.sin(radians);

  const l = (lightness + 0.3963377774 * a + 0.2158037573 * b) ** 3;
  const m = (lightness - 0.1055613458 * a - 0.0638541728 * b) ** 3;
  const s = (lightness - 0.0894841775 * a - 1.291485548 * b) ** 3;

  const red = 4.0767416621 * l - 3.3077115913 * m + 0.2309699292 * s;
  const green = -1.2684380046 * l + 2.6097574011 * m - 0.3413193965 * s;
  const blue = -0.0041960863 * l - 0.7034186147 * m + 1.707614701 * s;

  return `#${[red, green, blue].map((channel) => toHexByte(toGamma(channel))).join('')}`;
};

/** Converts an `oklch()` or hex color to a 6-digit hex, or `null` if unsupported. */
export const toHex = (color: string): string | null => {
  const value = color.trim();
  const hex = HEX.exec(value);

  if (hex) {
    const digits =
      hex[1].length === 3 ? [...hex[1]].map((digit) => digit + digit).join('') : hex[1];

    return `#${digits.toLowerCase()}`;
  }

  const oklch = OKLCH.exec(value);

  if (!oklch) {
    return null;
  }

  const [, rawLightness, percent, chroma, hue] = oklch;
  const lightness = Number(rawLightness) / (percent ? 100 : 1);

  return oklchToHex(lightness, Number(chroma), Number(hue));
};
