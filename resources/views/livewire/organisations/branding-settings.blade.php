<section class="w-full">
    <x-settings.layout
        :heading="__('Branding')"
        :subheading="__('Control how :name appears on the documents and emails it sends.', ['name' => $organisation->name])"
    >
        <div class="grid w-full grid-cols-1 gap-6 xl:grid-cols-2">
            {{-- Brand identity form --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="mb-6">
                    <div class="flex items-center gap-2">
                        <flux:icon name="paint-brush" class="size-5 text-blue-950 dark:text-blue-200" />
                        <flux:heading size="lg">{{ __('Brand Identity') }}</flux:heading>
                    </div>
                    <flux:subheading>{{ __('Basic configuration for your legal entity') }}</flux:subheading>
                </div>

                <form wire:submit="save" class="space-y-6">
                    <x-image-dropzone
                        :label="__('Letterhead Image')"
                        wire-model="letterhead"
                        :preview-url="$organisation->letterhead_url"
                        :has-image="(bool) $organisation->letterhead_path"
                        remove-action="removeLetterhead"
                        :ratio="config('organisation.branding.letterhead.ratio')"
                        :output-width="config('organisation.branding.letterhead.width')"
                        :usage-hint="__('Used at the top of documents')"
                        :recommended-hint="__('Recommended: :size', ['size' => config('organisation.branding.letterhead.recommended')])"
                    >
                        {{ __('Drag and drop your letterhead or click to browse') }}
                    </x-image-dropzone>

                    <x-image-dropzone
                        :label="__('Footer Image')"
                        wire-model="footerImage"
                        :preview-url="$organisation->footer_url"
                        :has-image="(bool) $organisation->footer_path"
                        remove-action="removeFooterImage"
                        :ratio="config('organisation.branding.footer.ratio')"
                        :output-width="config('organisation.branding.footer.width')"
                        :usage-hint="__('Used at the bottom of documents')"
                        :recommended-hint="__('Recommended: :size', ['size' => config('organisation.branding.footer.recommended')])"
                    >
                        {{ __('Drag and drop your footer or click to browse') }}
                    </x-image-dropzone>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ __('Brand Colours') }}</label>
                        <div class="flex flex-wrap items-center gap-8">
                            <x-color-swatch-field :label="__('Primary')" wire-model="brandPrimaryColor" />
                            <x-color-swatch-field :label="__('Accent')" wire-model="brandAccentColor" />
                        </div>
                    </div>

                    <x-input wire:model="senderName" type="text" :label="__('Sender Name')" :placeholder="__('Name shown on outgoing messages')" />

                    <x-input wire:model="replyToEmail" type="email" :label="__('Reply-to Email')" placeholder="collections@example.com" />

                    <x-button primary type="submit" class="w-full" spinner="save">{{ __('Save Brand Settings') }}</x-button>
                </form>
            </div>

            {{-- Sample preview --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="mb-6">
                    <div class="flex items-center gap-2">
                        <flux:icon name="document-text" class="size-5 text-blue-950 dark:text-blue-200" />
                        <flux:heading size="lg">{{ __('Sample Preview') }}</flux:heading>
                    </div>
                    <flux:subheading>{{ __('See how a physical document will appear') }}</flux:subheading>
                </div>

                <flux:text class="mb-2 text-sm font-medium">{{ __('Preview') }}</flux:text>

                <div class="flex aspect-[210/297] w-full flex-col overflow-hidden rounded-lg border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-600">
                    {{-- Letterhead band --}}
                    @if ($this->letterheadPreviewUrl())
                        <img src="{{ $this->letterheadPreviewUrl() }}" alt="{{ __('Letterhead Image') }}" class="h-auto w-full" />
                    @else
                        <div class="h-8 w-1/3 animate-pulse rounded bg-neutral-200 dark:bg-neutral-400"></div>
                    @endif

                    <div class="mt-4 h-1 w-full rounded" style="background-color: {{ $brandPrimaryColor }}"></div>

                    {{-- Document body skeleton --}}
                    <div class="mt-6 h-3 w-1/2 rounded bg-neutral-200 dark:bg-neutral-400"></div>

                    <div class="mt-6 grid grid-cols-3 gap-4">
                        <div class="h-24 rounded-lg bg-neutral-100 dark:bg-neutral-500"></div>
                        <div class="h-24 rounded-lg bg-neutral-100 dark:bg-neutral-500"></div>
                        <div class="h-24 rounded-lg bg-neutral-100 dark:bg-neutral-500"></div>
                    </div>

                    <div class="mt-8 space-y-3">
                        <div class="h-2.5 w-full rounded bg-neutral-100 dark:bg-neutral-500"></div>
                        <div class="h-2.5 w-full rounded bg-neutral-100 dark:bg-neutral-500"></div>
                        <div class="h-2.5 w-2/3 rounded bg-neutral-100 dark:bg-neutral-500"></div>
                    </div>

                    <div class="mt-6 h-8 w-32 rounded-md" style="background-color: {{ $brandAccentColor }}"></div>

                    {{-- Footer band --}}
                    <div class="mt-auto">
                        @if ($this->footerPreviewUrl())
                            <img src="{{ $this->footerPreviewUrl() }}" alt="{{ __('Footer Image') }}" class="h-auto w-full" />
                        @else
                            <div class="h-4 w-full rounded bg-neutral-100 dark:bg-neutral-500"></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-settings.layout>
</section>
