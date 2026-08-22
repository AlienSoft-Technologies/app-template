<?php

namespace App\Livewire\Organisations;

use App\Actions\Integrations\UpdateIntegrationConfigAction;
use App\Actions\Integrations\UpdateIntegrationStatusAction;
use App\Data\IntegrationConfigFieldData;
use App\Enums\IntegrationStatus;
use App\Models\Integration;
use App\Models\Organisation;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Organisation · Integrations')]
class IntegrationSettings extends Component
{
    public Organisation $organisation;

    /**
     * Free-text search across integration name and description.
     */
    public string $search = '';

    /**
     * Status filter: one of the IntegrationStatus values, or '' for all.
     */
    public string $statusFilter = '';

    /**
     * The integration currently open in the configure modal, if any.
     */
    public ?int $configuringId = null;

    /**
     * The editable config values keyed by config key, bound to the modal form.
     *
     * @var array<string, mixed>
     */
    public array $form = [];

    /**
     * Bind the organisation resolved from the route slug.
     */
    public function mount(Organisation $organisation): void
    {
        $this->authorize('update organisation');

        $this->organisation = $organisation;
    }

    /**
     * Keep the permission team scope aligned with this organisation.
     */
    public function boot(): void
    {
        setPermissionsTeamId($this->organisation->getKey());
    }

    /**
     * Connect an integration, then drop straight into its configure modal.
     */
    public function connect(int $id): void
    {
        $integration = $this->findIntegration($id);

        app(UpdateIntegrationStatusAction::class)->handle($integration, IntegrationStatus::Connected);

        Flux::toast(variant: 'success', text: __(':name connected.', ['name' => $integration->name]));

        $this->configure($id);
    }

    /**
     * Open the configure modal for an integration, seeding the form from its
     * stored config.
     */
    public function configure(int $id): void
    {
        $integration = $this->findIntegration($id);

        $this->configuringId = $integration->getKey();
        $this->form = $integration->config ?? [];

        Flux::modal('configure-integration')->show();
    }

    /**
     * Pause a connected integration without discarding its configuration.
     */
    public function pause(int $id): void
    {
        $integration = $this->findIntegration($id);

        app(UpdateIntegrationStatusAction::class)->handle($integration, IntegrationStatus::Paused);

        Flux::toast(variant: 'success', text: __(':name paused.', ['name' => $integration->name]));
    }

    /**
     * Disconnect an integration, returning it to the not-connected state.
     */
    public function disconnect(int $id): void
    {
        $integration = $this->findIntegration($id);

        app(UpdateIntegrationStatusAction::class)->handle($integration, IntegrationStatus::NotConnected);

        Flux::toast(variant: 'success', text: __(':name disconnected.', ['name' => $integration->name]));

        if ($this->configuringId === $integration->getKey()) {
            Flux::modal('configure-integration')->close();
            $this->reset('configuringId', 'form');
        }
    }

    /**
     * Persist the edited configuration from the modal form.
     */
    public function saveConfig(): void
    {
        $integration = $this->findIntegration((int) $this->configuringId);

        app(UpdateIntegrationConfigAction::class)->handle($integration, $this->form);

        Flux::toast(variant: 'success', text: __(':name configuration saved.', ['name' => $integration->name]));

        Flux::modal('configure-integration')->close();
        $this->reset('configuringId', 'form');
    }

    /**
     * The integration currently open in the configure modal, if any.
     */
    #[Computed]
    public function configuring(): ?Integration
    {
        return $this->configuringId
            ? $this->organisation->integrations()->find($this->configuringId)
            : null;
    }

    /**
     * The field descriptors used to render the configure form.
     *
     * @return array<int, IntegrationConfigFieldData>
     */
    #[Computed]
    public function configFields(): array
    {
        return IntegrationConfigFieldData::collectionFromConfig($this->configuring()?->config);
    }

    /**
     * Integrations grouped by category (categories alphabetical, integrations
     * alphabetical within each), after applying the search and status filters.
     *
     * @return Collection<string, Collection<int, Integration>>
     */
    #[Computed]
    public function grouped(): Collection
    {
        /** @var Collection<string, Collection<int, Integration>> $groups */
        $groups = $this->organisation->integrations()
            ->when($this->search !== '', function ($query): void {
                $term = '%'.$this->search.'%';
                $query->where(function ($query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return $groups;
    }

    public function render(): View
    {
        return view('livewire.organisations.integration-settings');
    }

    /**
     * Resolve an integration scoped to this organisation, or 404.
     */
    protected function findIntegration(int $id): Integration
    {
        $this->authorize('update organisation');

        return $this->organisation->integrations()->findOrFail($id);
    }
}
