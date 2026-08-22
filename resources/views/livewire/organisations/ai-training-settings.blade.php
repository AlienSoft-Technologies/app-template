<section class="w-full">
    <x-settings.layout
        :heading="__('AI Training')"
        :subheading="__('Choose whether :name\'s data may be used to improve our models.', ['name' => $organisation->name])"
    >
        <div class="w-full max-w-2xl space-y-6">
            <flux:text>
                {{ __('AlienSoft uses artificial intelligence to decide on the actions to be taken.') }}<br />
                {{ __('You may allow us to use your data to train our models for better performance.') }}
            </flux:text>

            <x-toggle
                wire:model.live="allowAiTraining"
                :label="__('Allow use of my data for training')"
                lg
            />
        </div>
    </x-settings.layout>
</section>
