<?php

namespace App\Livewire\Organisations;

use App\Models\Organisation;
use App\Rules\AspectRatio;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Organisation · Branding')]
class BrandingSettings extends Component
{
    use WithFileUploads;

    /**
     * The default brand colours applied until an organisation picks its own.
     */
    public const DEFAULT_PRIMARY_COLOR = '#0D2357';

    public const DEFAULT_ACCENT_COLOR = '#C9A227';

    public Organisation $organisation;

    /**
     * A newly selected letterhead upload (Livewire temporary file), if any.
     *
     * @var TemporaryUploadedFile|null
     */
    public $letterhead = null;

    /**
     * A newly selected footer image upload (Livewire temporary file), if any.
     *
     * @var TemporaryUploadedFile|null
     */
    public $footerImage = null;

    public string $brandPrimaryColor = self::DEFAULT_PRIMARY_COLOR;

    public string $brandAccentColor = self::DEFAULT_ACCENT_COLOR;

    public string $senderName = '';

    public string $replyToEmail = '';

    /**
     * Bind the organisation resolved from the route slug and populate the form.
     */
    public function mount(Organisation $organisation): void
    {
        $this->authorize('update organisation');

        $this->organisation = $organisation;

        $this->brandPrimaryColor = $organisation->brand_primary_color ?? self::DEFAULT_PRIMARY_COLOR;
        $this->brandAccentColor = $organisation->brand_accent_color ?? self::DEFAULT_ACCENT_COLOR;
        $this->senderName = (string) $organisation->sender_name;
        $this->replyToEmail = (string) $organisation->reply_to_email;
    }

    /**
     * Keep the permission team scope aligned with this organisation.
     */
    public function boot(): void
    {
        setPermissionsTeamId($this->organisation->getKey());
    }

    /**
     * Validation rules for the branding form.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'letterhead' => $this->brandImageRules('letterhead'),
            'footerImage' => $this->brandImageRules('footer'),
            'brandPrimaryColor' => ['required', 'hex_color'],
            'brandAccentColor' => ['required', 'hex_color'],
            'senderName' => ['nullable', 'string', 'max:255'],
            'replyToEmail' => ['nullable', 'email', 'max:255'],
        ];
    }

    /**
     * Human-friendly names used in validation messages.
     *
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'letterhead' => __('letterhead'),
            'footerImage' => __('footer image'),
            'brandPrimaryColor' => __('primary colour'),
            'brandAccentColor' => __('accent colour'),
            'senderName' => __('sender name'),
            'replyToEmail' => __('reply-to email'),
        ];
    }

    /**
     * Save the organisation's branding.
     */
    public function save(): void
    {
        $this->authorize('update organisation');

        $this->validate();

        $this->organisation->update([
            'brand_primary_color' => $this->brandPrimaryColor,
            'brand_accent_color' => $this->brandAccentColor,
            'sender_name' => $this->senderName ?: null,
            'reply_to_email' => $this->replyToEmail ?: null,
        ]);

        if ($this->letterhead !== null) {
            $this->organisation->updateLetterhead($this->letterhead);
            $this->reset('letterhead');
        }

        if ($this->footerImage !== null) {
            $this->organisation->updateFooterImage($this->footerImage);
            $this->reset('footerImage');
        }

        Flux::toast(variant: 'success', text: __('Brand settings updated.'));
    }

    /**
     * Remove the organisation's letterhead image.
     */
    public function removeLetterhead(): void
    {
        $this->authorize('update organisation');

        $this->organisation->deleteLetterhead();
        $this->reset('letterhead');

        Flux::toast(variant: 'success', text: __('Letterhead removed.'));
    }

    /**
     * Remove the organisation's document footer image.
     */
    public function removeFooterImage(): void
    {
        $this->authorize('update organisation');

        $this->organisation->deleteFooterImage();
        $this->reset('footerImage');

        Flux::toast(variant: 'success', text: __('Footer image removed.'));
    }

    /**
     * The letterhead shown in the sample preview — the pending upload when one
     * is selected, otherwise the stored image.
     */
    public function letterheadPreviewUrl(): ?string
    {
        return $this->previewUrlFor($this->letterhead, $this->organisation->letterhead_url);
    }

    /**
     * The footer shown in the sample preview — the pending upload when one is
     * selected, otherwise the stored image.
     */
    public function footerPreviewUrl(): ?string
    {
        return $this->previewUrlFor($this->footerImage, $this->organisation->footer_url);
    }

    /**
     * Validation rules for a brand image, shaped by the configured A4 band
     * aspect ratio for the given config key.
     *
     * @return array<int, mixed>
     */
    protected function brandImageRules(string $key): array
    {
        /** @var float $ratio */
        $ratio = config("organisation.branding.{$key}.ratio");

        /** @var float $tolerance */
        $tolerance = config('organisation.branding.ratio_tolerance', 0.2);

        return [
            'nullable',
            'file',
            'mimes:png,jpg,jpeg,svg,bmp,webp',
            'max:2048',
            new AspectRatio($ratio, $tolerance),
        ];
    }

    /**
     * Resolve the preview URL for a pending upload, falling back to the given
     * stored URL. Temporary URLs can fail for uploads Livewire cannot preview,
     * in which case the stored image (or nothing) is shown.
     */
    protected function previewUrlFor(?TemporaryUploadedFile $pending, ?string $fallback): ?string
    {
        if ($pending !== null) {
            try {
                return $pending->temporaryUrl();
            } catch (\Throwable) {
                return $fallback;
            }
        }

        return $fallback;
    }

    public function render(): View
    {
        return view('livewire.organisations.branding-settings');
    }
}
