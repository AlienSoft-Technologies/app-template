{{--
    Chart — a single ApexCharts graph inside a WireUI card, with an optional
    title + description header. One flexible component covers line, area and bar
    charts, horizontal bars, stacked / 100%-stacked / grouped bars, and *mixed*
    charts (bars + a trend line + a filled area on one canvas) by letting each
    series carry its own `type`.

    Rendering is client-side (ApexCharts), wired via the `chart` Alpine data
    component in resources/js/app.js. The canvas sits inside `wire:ignore` so
    Livewire never diffs the chart DOM, and it re-themes live on dark-mode toggle.

    Usage — simple line:
        <x-chart :title="__('Visitors')" :description="__('Last 14 days')"
            :series="[['name' => __('Visitors'), 'data' => [175, 210, 265, 225, 250, 300, 246]]]"
            :categories="['26 Jun', '28 Jun', '30 Jun', '2 Jul', '4 Jul', '6 Jul', '8 Jul']" />

    Usage — mixed (bars + area + line):
        <x-chart :title="__('Team performance')" :categories="$months" :markers="true"
            :series="[
                ['name' => 'Team A', 'type' => 'bar',  'data' => [22, 27, 13, 22, 37, 21, 44]],
                ['name' => 'Team B', 'type' => 'area', 'data' => [44, 55, 41, 67, 22, 43, 21]],
                ['name' => 'Team C', 'type' => 'line', 'data' => [33, 25, 35, 20, 32, 45, 44]],
            ]" />

    Usage — horizontal bar:
        <x-chart :title="__('Top countries')" horizontal :data-labels="true"
            :series="[['name' => __('Users'), 'data' => [1380, 1200, 1100, 690, 580]]]"
            :categories="['Germany', 'China', 'United States', 'Japan', 'France']" />
--}}
@props([
    // Card header title (flux:heading). Null hides the header.
    'title' => null,
    // Card header description (flux:subheading).
    'description' => null,
    // Default chart type: 'line' | 'area' | 'bar'. A series may override its own.
    'type' => 'line',
    // ApexCharts series: [['name' => '...', 'data' => [...], 'type' => '...'], ...].
    // Per-series 'type' ('line'|'area'|'bar') makes it a mixed chart.
    'series' => [],
    // X-axis category labels (aligned to each series' data points).
    'categories' => [],
    // Stack bars/areas (the "Number of orders" screenshot).
    'stacked' => false,
    // 'normal' | '100%' — full-width proportional stacks. Implies stacked.
    'stackType' => null,
    // Lay bars horizontally (bar type only).
    'horizontal' => false,
    // Chart height in px (or any CSS value ApexCharts accepts).
    'height' => 320,
    // Override series colors (hex). Defaults to the theme palette below.
    'colors' => null,
    // Line/area curve: 'smooth' | 'straight'.
    'curve' => 'smooth',
    // Show data-point dots on lines/areas.
    'markers' => false,
    // Print values on the bars/points (e.g. stacked bars).
    'dataLabels' => false,
    // Value prefix for axis + tooltip, e.g. '$' or 'US$'.
    'valuePrefix' => null,
    // Value suffix for axis + tooltip, e.g. '%'.
    'valueSuffix' => null,
    // Per-series dash length for a dashed comparison line, e.g. [0, 6].
    'dashArray' => null,
    // Show the ApexCharts zoom/pan toolbar.
    'toolbar' => false,
    // Force the legend on/off. Null = auto (on when >1 series).
    'legend' => null,
])

@php
    // Theme-token hexes from resources/css/app.css (info, gold/primary, positive,
    // negative, warning, navy). Callers override via :colors.
    $palette = $colors ?? ['#3b82f6', '#cf9e28', '#10b981', '#ef4444', '#f59e0b', '#3b5bbf'];

    $config = [
        'type' => $type,
        'series' => array_values($series),
        'categories' => array_values($categories),
        'stacked' => (bool) ($stacked || $stackType !== null),
        'stackType' => $stackType,
        'horizontal' => (bool) $horizontal,
        'height' => $height,
        'colors' => $palette,
        'curve' => $curve,
        'markers' => (bool) $markers,
        'dataLabels' => (bool) $dataLabels,
        'valuePrefix' => $valuePrefix,
        'valueSuffix' => $valueSuffix,
        'dashArray' => $dashArray,
        'toolbar' => (bool) $toolbar,
        'legend' => $legend,
    ];
@endphp

<x-card {{ $attributes }}>
    @if ($title || $description)
        <x-slot name="header" class="border-b border-neutral-100 px-4 py-5 sm:px-6 dark:border-navy-800">
            @if ($title)
                <flux:heading size="lg">{{ $title }}</flux:heading>
            @endif
            @if ($description)
                <flux:subheading class="mt-1">{{ $description }}</flux:subheading>
            @endif
        </x-slot>
    @endif

    <div x-data="chart(@js($config))" wire:ignore>
        <div x-ref="canvas"></div>
    </div>
</x-card>
