/**
 * Controls of an interactive demo. A demo is a pure `render(state)` function
 * of the values chosen in these controls.
 */

export interface ControlOption {
  readonly label: string;
  readonly value: string;
}

export interface SelectControl {
  readonly type: 'select';
  readonly name: string;
  readonly label: string;
  readonly options: readonly ControlOption[];
  /** Defaults to the first option. */
  readonly default?: string;
}

export interface ToggleControl {
  readonly type: 'toggle';
  readonly name: string;
  readonly label: string;
  readonly default?: boolean;
}

export type Control = SelectControl | ToggleControl;

export type ControlState = Readonly<Record<string, string | boolean>>;

export type Render = (state: ControlState) => string;

/** Initial state of a set of controls. */
export const initialState = (controls: readonly Control[]): ControlState =>
  Object.fromEntries(
    controls.map((control) =>
      control.type === 'select'
        ? [control.name, control.default ?? control.options[0]?.value ?? '']
        : [control.name, control.default ?? false],
    ),
  );
