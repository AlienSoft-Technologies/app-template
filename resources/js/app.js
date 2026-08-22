// Livewire PowerGrid browser runtime. Registers the Alpine components
// (e.g. `pgRenderActions`) that render row action buttons and other
// interactive grid behaviour. Without this import the Actions column
// stays blank. The matching styles are imported in resources/css/app.css.
import '../../vendor/power-components/livewire-powergrid/dist/powergrid.js';

import Cropper from 'cropperjs';

// Chart runtime for the <x-chart> blade component. Boots an ApexCharts
// instance from a config blob (assembled in chart.blade.php) and keeps it in
// sync with the app's light/dark appearance. Supports single-type charts
// (line / area / bar) and *mixed* charts where each series carries its own
// `type` (e.g. bars + a trend line + a filled area on one canvas).
//
// The chart lives inside a `wire:ignore` wrapper so Livewire never diffs the
// ApexCharts-managed DOM. Dark mode is class-based (`.dark` on <html>, toggled
// by Flux's appearance store — see components/theme-switcher.blade.php); we
// read it on init and observe <html> so a theme switch re-themes live.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('chart', (config) => ({
        chart: null,
        observer: null,
        destroyed: false,

        // ApexCharts (~200 kB gzip) is code-split via dynamic import so it only
        // loads on pages that actually render a chart, keeping the main bundle
        // lean. init() is async; Alpine awaits it before teardown.
        async init() {
            const { default: ApexCharts } = await import('apexcharts');

            // Guard against the element being torn down mid-load (fast navigate).
            if (this.destroyed) {
                return;
            }

            this.chart = new ApexCharts(this.$refs.canvas, this.buildOptions());
            this.chart.render();

            // Re-theme when the `.dark` class on <html> flips.
            this.observer = new MutationObserver(() => {
                this.chart?.updateOptions(this.themeOptions(), false, false);
            });
            this.observer.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['class'],
            });
        },

        // Alpine calls destroy() automatically when the element is removed
        // (e.g. wire:navigate away), so the observer + ApexCharts instance don't
        // leak across page visits.
        destroy() {
            this.destroyed = true;
            this.observer?.disconnect();
            this.chart?.destroy();
        },

        isDark() {
            return document.documentElement.classList.contains('dark');
        },

        // Per-series ApexCharts type wants `column` for vertical bars; callers
        // say `bar`. Note: this mapping is ONLY valid at the *series* level of a
        // mixed chart — `chart.type` must stay `bar` (ApexCharts rejects
        // `column` as a chart-level type and renders nothing).
        seriesType(type) {
            return type === 'bar' ? 'column' : type;
        },

        buildOptions() {
            // Resolve each series' effective type (inherits chart-level `type`).
            const resolvedTypes = config.series.map((s) =>
                this.seriesType(s.type ?? config.type),
            );
            const mixed = new Set(resolvedTypes).size > 1;

            // Only attach per-series `type` for a genuinely mixed chart; a
            // single-type chart is driven by `chart.type` alone (a valid
            // line/area/bar), which avoids ApexCharts' combo-mode quirks.
            const series = mixed
                ? config.series.map((s, i) => ({ ...s, type: resolvedTypes[i] }))
                : config.series.map(({ type, ...rest }) => rest);

            // Per-series stroke + fill so lines/areas draw a curve while
            // columns stay flat-topped, even on a mixed canvas.
            const strokeWidth = resolvedTypes.map((t) =>
                t === 'column' ? 0 : t === 'area' ? 2 : 3,
            );
            const fillOpacity = resolvedTypes.map((t) =>
                t === 'area' ? 0.25 : t === 'column' ? 0.9 : 1,
            );

            const dashArray = config.dashArray ?? 0;
            const showMarkers = config.markers === true;
            const foreground = this.isDark() ? '#94a3b8' : '#6b7280';

            const options = {
                series,
                chart: {
                    // config.type is always a valid chart-level type; mixed
                    // charts use `line` as the base and let series override.
                    type: mixed ? 'line' : config.type,
                    height: config.height,
                    stacked: config.stacked === true,
                    stackType: config.stackType ?? 'normal',
                    fontFamily: 'inherit',
                    toolbar: { show: config.toolbar === true },
                    zoom: { enabled: config.toolbar === true },
                    animations: { speed: 400 },
                    background: 'transparent',
                },
                colors: config.colors,
                stroke: {
                    curve: config.curve ?? 'smooth',
                    width: strokeWidth,
                    dashArray,
                },
                fill: { opacity: fillOpacity },
                markers: { size: showMarkers ? 5 : 0, strokeWidth: 0, hover: { sizeOffset: 2 } },
                dataLabels: { enabled: config.dataLabels === true },
                plotOptions: {
                    bar: {
                        horizontal: config.horizontal === true,
                        borderRadius: 4,
                        columnWidth: '55%',
                        // Horizontal bars read better with the label at the end.
                        dataLabels: { position: config.horizontal === true ? 'center' : 'top' },
                    },
                },
                legend: {
                    show: config.legend ?? series.length > 1,
                    position: 'bottom',
                    markers: { radius: 12 },
                    itemMargin: { horizontal: 10 },
                    labels: { colors: foreground },
                },
                xaxis: {
                    categories: config.categories,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    // In horizontal mode the x-axis carries the numeric values;
                    // formatValue leaves category strings untouched, so this is
                    // safe for vertical charts too.
                    labels: { formatter: (v) => this.formatValue(v), style: { colors: foreground } },
                },
                yaxis: {
                    labels: {
                        formatter: (v) => this.formatValue(v),
                        style: { colors: foreground },
                    },
                },
                tooltip: {
                    y: { formatter: (v) => this.formatValue(v) },
                },
                grid: {
                    borderColor: this.gridColor(),
                    strokeDashArray: 4,
                    padding: { left: 8, right: 8 },
                },
                theme: { mode: this.isDark() ? 'dark' : 'light' },
            };

            return options;
        },

        // Format axis + tooltip values with the optional prefix/suffix, adding
        // thousands separators (e.g. "$3,000", "58%").
        formatValue(value) {
            const number = Number(value);

            // Leave non-numeric category strings (e.g. "Current", "1-30 days")
            // untouched — Number.isNaN(value) misses them because it doesn't
            // coerce, so we test the coerced number instead.
            if (value === null || value === undefined || Number.isNaN(number)) {
                return value;
            }

            const rounded = Number.isInteger(number)
                ? number.toLocaleString()
                : number.toLocaleString(undefined, { maximumFractionDigits: 2 });

            return `${config.valuePrefix ?? ''}${rounded}${config.valueSuffix ?? ''}`;
        },

        gridColor() {
            return this.isDark() ? '#1e293b' : '#e5e7eb';
        },

        // The subset of options that depend on the theme, reapplied on toggle.
        themeOptions() {
            const foreground = this.isDark() ? '#94a3b8' : '#6b7280';

            return {
                theme: { mode: this.isDark() ? 'dark' : 'light' },
                grid: { borderColor: this.gridColor() },
                chart: { background: 'transparent' },
                xaxis: { labels: { style: { colors: foreground } } },
                yaxis: { labels: { style: { colors: foreground } } },
                legend: { labels: { colors: foreground } },
            };
        },
    }));
});

// Image upload with an optional fixed-ratio crop step, used by the
// <x-image-dropzone> and <x-avatar-upload> blade components. When a `ratio`
// is configured the chosen image opens in a Cropper.js overlay locked to
// that ratio (e.g. the A4 letterhead/footer bands, or 1:1 avatars) and the
// cropped PNG is what gets used; without a ratio the file is used as-is.
// With a `property` the file uploads to that Livewire property; without one
// (plain-form mode) it is written back into the file input so a normal form
// submit carries it.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('imageDropzone', (config) => ({
        preview: config.previewUrl,
        hasImage: config.hasImage,
        round: Boolean(config.round),
        dragging: false,
        cropping: false,
        uploading: false,
        cropper: null,
        pendingName: null,

        handleFiles(files) {
            const file = files[0];

            if (!file) {
                return;
            }

            if (!config.ratio || !file.type.startsWith('image/')) {
                this.dispatch(file);

                return;
            }

            this.pendingName = file.name;
            this.cropping = true;

            // Wait for the overlay to be rendered AND painted before measuring:
            // Cropper sizes itself from its parent at init, and a display:none
            // or unpainted parent measures 0, collapsing the crop area to the
            // 200×100 minimum.
            this.$nextTick(() => {
                requestAnimationFrame(() => {
                    const image = this.$refs.cropperImage;
                    const wrapper = image.parentElement;

                    image.src = URL.createObjectURL(file);

                    this.cropper?.destroy();
                    this.cropper = new Cropper(image, {
                        aspectRatio: config.ratio,
                        viewMode: 1,
                        autoCropArea: 1,
                        background: false,
                        dragMode: 'move',
                        minContainerWidth: wrapper.clientWidth,
                        minContainerHeight: wrapper.clientHeight,
                    });
                });
            });
        },

        zoom(delta) {
            this.cropper?.zoom(delta);
        },

        applyCrop() {
            const canvas = this.cropper?.getCroppedCanvas({
                width: config.outputWidth,
                imageSmoothingQuality: 'high',
            });

            if (!canvas) {
                return;
            }

            const name = (this.pendingName || 'image').replace(/\.[^.]+$/, '') + '.png';

            this.closeCropper();

            canvas.toBlob((blob) => {
                if (!blob) {
                    return;
                }

                this.dispatch(new File([blob], name, { type: 'image/png' }));
            }, 'image/png');
        },

        cancelCrop() {
            this.closeCropper();
        },

        // Hand the final file over — to Livewire, or back into the input.
        dispatch(file) {
            this.preview = URL.createObjectURL(file);
            this.hasImage = true;

            if (config.property) {
                this.upload(file);

                return;
            }

            const transfer = new DataTransfer();
            transfer.items.add(file);
            this.$refs.input.files = transfer.files;
        },

        upload(file) {
            this.uploading = true;

            this.$wire.upload(
                config.property,
                file,
                () => (this.uploading = false),
                () => (this.uploading = false),
            );
        },

        closeCropper() {
            this.cropper?.destroy();
            this.cropper = null;
            this.cropping = false;
            this.pendingName = null;
            this.$refs.input.value = '';
        },
    }));
});
