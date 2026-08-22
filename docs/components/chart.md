# `<x-chart>`

A single graph rendered with [ApexCharts](https://apexcharts.com) inside a WireUI card, with an
optional title + description header. One flexible component covers **line**, **area** and **bar**
charts, **horizontal** bars, **stacked / 100%-stacked / grouped** bars, and **mixed** charts (bars +
a trend line + a filled area on one canvas) — the type is driven by the `type` prop and/or a `type`
on each series.

Files:
- [`resources/views/components/chart.blade.php`](../../resources/views/components/chart.blade.php)
- Runtime (Alpine `chart` data): [`resources/js/app.js`](../../resources/js/app.js)

## Props

| Prop | Type | Default | Description |
|---|---|---|---|
| `title` | string\|null | `null` | Card header title. Null hides the header. |
| `description` | string\|null | `null` | Card header subtitle. |
| `type` | `line`\|`area`\|`bar` | `line` | Default chart type; a series can override its own. |
| `series` | array | `[]` | ApexCharts series: `[['name' => '…', 'data' => [...], 'type' => '…'], …]`. A per-series `type` makes a mixed chart. |
| `categories` | array | `[]` | X-axis labels, aligned to each series' data points. |
| `stacked` | bool | `false` | Stack bars/areas. |
| `stackType` | `normal`\|`100%`\|null | `null` | `100%` = proportional full-width stacks. Implies `stacked`. |
| `horizontal` | bool | `false` | Lay bars horizontally (bar type). |
| `height` | int\|string | `320` | Chart height. |
| `colors` | array\|null | `null` | Series colors (hex). Defaults to the theme palette. |
| `curve` | `smooth`\|`straight` | `smooth` | Line/area curve. |
| `markers` | bool | `false` | Show data-point dots on lines/areas. |
| `dataLabels` | bool | `false` | Print values on bars/points. |
| `valuePrefix` | string\|null | `null` | Axis + tooltip value prefix, e.g. `$`, `US$`. |
| `valueSuffix` | string\|null | `null` | Axis + tooltip value suffix, e.g. `%`. |
| `dashArray` | array\|int\|null | `null` | Per-series dash length for a dashed comparison line, e.g. `[0, 6]`. |
| `toolbar` | bool | `false` | Show the ApexCharts zoom/pan toolbar. |
| `legend` | bool\|null | `null` | Force the legend. Null = auto (on when more than one series). |

Each `series` entry is `['name' => string, 'data' => number[], 'type' => 'line'|'area'|'bar'?]`.
Omit `type` on a series to inherit the chart-level `type`.

## Behavior

- **Mixed charts** — as soon as two series declare different `type`s, the chart renders them
  together: bars stay flat-topped (no stroke), lines draw a curve, areas fill at 25% opacity.
- **Default palette** — info-blue, gold, green, red, amber, navy (theme-token hexes from
  [`app.css`](../../resources/css/app.css)). Override with `:colors`.
- **Value formatting** — `valuePrefix` / `valueSuffix` apply to axis labels *and* tooltips, with
  thousands separators (`"$3,000"`, `"58%"`). Category labels pass through untouched.
- **Dark mode** — the chart reads the `.dark` class on `<html>` (toggled by the theme switcher) and
  re-themes grid lines, axis labels, tooltip and legend **live** via a `MutationObserver`, no reload.
- **Livewire-safe** — the canvas is wrapped in `wire:ignore` so Livewire never diffs the
  ApexCharts-managed DOM.
- **Header** — omitted entirely when both `title` and `description` are null.

## Examples

### Line

```blade
<x-chart
    :title="__('Visitors')"
    :description="__('Last 14 days')"
    :series="[['name' => __('Visitors'), 'data' => [175, 210, 265, 225, 250, 300, 246]]]"
    :categories="['26 Jun', '28 Jun', '30 Jun', '2 Jul', '4 Jul', '6 Jul', '8 Jul']"
/>
```

### Area with `$` formatting

```blade
<x-chart
    type="area"
    :title="__('Stock price')"
    value-prefix="$"
    :series="[['name' => __('Price'), 'data' => [250, 310, 420, 380, 510, 940, 3900]]]"
    :categories="['10', '11', '12', '13', '14', '15', '18']"
/>
```

### Multi-line with markers and `%`

```blade
<x-chart
    :title="__('Social share')"
    markers
    value-suffix="%"
    :categories="['2021', '2022', '2023', '2024', '2025']"
    :series="[
        ['name' => 'Instagram', 'data' => [31, 36, 59, 43, 37]],
        ['name' => 'Twitter',   'data' => [26, 19, 22, 11, 18]],
        ['name' => 'Facebook',  'data' => [21, 14, 9, 16, 13]],
    ]"
/>
```

### Grouped bar

```blade
<x-chart
    type="bar"
    :title="__('Browser usage')"
    :categories="['2020', '2021', '2022', '2023', '2024', '2025']"
    :series="[
        ['name' => 'Chrome',  'data' => [39, 35, 43, 41, 38, 52]],
        ['name' => 'Firefox', 'data' => [40, 36, 37, 46, 45, 26]],
        ['name' => 'Safari',  'data' => [24, 25, 34, 23, 34, 22]],
    ]"
/>
```

### Stacked bar

```blade
<x-chart
    type="bar"
    stacked
    :title="__('Number of orders')"
    :categories="['Beauty', 'Books', 'Clothes', 'Garden', 'Pets', 'Sports', 'Toys']"
    :series="[
        ['name' => 'Online',    'data' => [440, 350, 580, 360, 590, 435, 490]],
        ['name' => 'Retail',    'data' => [180, 200, 300, 150, 250, 290, 160]],
        ['name' => 'Wholesale', 'data' => [155, 185, 210, 165, 105, 150, 250]],
    ]"
/>
```

### Horizontal bar

```blade
<x-chart
    type="bar"
    horizontal
    data-labels
    :title="__('Top countries')"
    :series="[['name' => __('Users'), 'data' => [1380, 1200, 1100, 690, 580, 470]]]"
    :categories="['Germany', 'China', 'United States', 'Japan', 'France', 'Italy']"
/>
```

### Mixed (bars + area + line)

```blade
<x-chart
    :title="__('Team performance')"
    markers
    :categories="['Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct']"
    :series="[
        ['name' => 'Team A', 'type' => 'bar',  'data' => [22, 27, 13, 22, 37, 21, 44, 22]],
        ['name' => 'Team B', 'type' => 'area', 'data' => [44, 67, 22, 43, 30, 41, 56, 27]],
        ['name' => 'Team C', 'type' => 'line', 'data' => [33, 30, 45, 35, 64, 52, 59, 36]],
    ]"
/>
```

### Comparison line (solid + dashed)

```blade
<x-chart
    :title="__('Today vs yesterday')"
    :dash-array="[0, 6]"
    :colors="['#3b82f6', '#9ca3af']"
    :categories="['08', '09', '10', '11', '12', '13', '14', '15', '16', '17', '18']"
    :series="[
        ['name' => __('Today'),     'data' => [650, 1300, 1700, 1900, 2600, 3200, 3300, 3950, 4050, 4300, 4600]],
        ['name' => __('Yesterday'), 'data' => [300, 550, 1100, 1550, 2100, 2400, 2700, 3000, 3400, 3900, 4650]],
    ]"
/>
```
