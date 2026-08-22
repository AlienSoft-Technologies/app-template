<?php

namespace App\Livewire\Organisations;

use App\Models\Organisation;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Organisation · AI Training')]
class AiTrainingSettings extends Component
{
    public Organisation $organisation;

    public bool $allowAiTraining = false;

    /**
     * Bind the organisation resolved from the route slug and populate the form.
     */
    public function mount(Organisation $organisation): void
    {
        $this->authorize('update organisation');

        $this->organisation = $organisation;
        $this->allowAiTraining = $organisation->allow_ai_training;
    }

    /**
     * Keep the permission team scope aligned with this organisation.
     */
    public function boot(): void
    {
        setPermissionsTeamId($this->organisation->getKey());
    }

    /**
     * Persist the consent choice as soon as the toggle changes.
     */
    public function updatedAllowAiTraining(): void
    {
        $this->authorize('update organisation');

        $this->organisation->update([
            'allow_ai_training' => $this->allowAiTraining,
        ]);

        Flux::toast(variant: 'success', text: __('AI training preference saved.'));
    }

    public function render(): View
    {
        return view('livewire.organisations.ai-training-settings');
    }
}
