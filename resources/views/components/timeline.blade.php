{{--
    Timeline — a vertical activity feed for logs, audit trails, status history and
    the like. A `flow-root` list of <x-timeline.item> rows, each with a leading
    icon (or avatar) dot connected by a running vertical line, a bold title, a
    content slot, and a right-aligned human-diff timestamp.

    The connector line is drawn on every item and hidden on the last one
    automatically, so callers never manage it.

    Usage:
        <x-timeline>
            <x-timeline.item icon="check" color="success" :title="__('Payment settled')" :timestamp="$log->created_at">
                Settled to <a href="#" class="font-medium text-neutral-900 dark:text-white">Acme Ltd</a>.
            </x-timeline.item>
            <x-timeline.item :avatar="$user->avatar_url" :title="__('Advanced to review')" :timestamp="$log->created_at" />
        </x-timeline>
--}}
<div {{ $attributes->class(['flow-root']) }}>
    <ul role="list" class="-mb-8 [&>li:last-child_.timeline-line]:hidden">
        {{ $slot }}
    </ul>
</div>
