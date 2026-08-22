<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Gives an organisation its document branding images — the letterhead shown at
 * the top of generated documents and the footer strip shown at the bottom —
 * stored on a public disk and resolved to public URLs, mirroring how profile
 * photos are handled in {@see HasProfilePhoto}.
 *
 * Requires nullable `letterhead_path` and `footer_path` columns.
 *
 * @property string|null $letterhead_path
 * @property string|null $footer_path
 * @property-read string|null $letterhead_url
 * @property-read string|null $footer_url
 */
trait HasBrandAssets
{
    /**
     * Store the given upload as the organisation's letterhead, replacing and
     * deleting any previous one.
     */
    public function updateLetterhead(UploadedFile $image): void
    {
        $this->updateBrandAsset('letterhead_path', $image);
    }

    /**
     * Store the given upload as the organisation's document footer, replacing
     * and deleting any previous one.
     */
    public function updateFooterImage(UploadedFile $image): void
    {
        $this->updateBrandAsset('footer_path', $image);
    }

    /**
     * Delete the organisation's letterhead image.
     */
    public function deleteLetterhead(): void
    {
        $this->deleteBrandAsset('letterhead_path');
    }

    /**
     * Delete the organisation's document footer image.
     */
    public function deleteFooterImage(): void
    {
        $this->deleteBrandAsset('footer_path');
    }

    /**
     * The public URL to the letterhead image, if one has been uploaded.
     *
     * @return Attribute<string|null, never>
     */
    public function letterheadUrl(): Attribute
    {
        return Attribute::make(get: fn (): ?string => $this->letterhead_path
            ? Storage::disk($this->brandAssetDisk())->url($this->letterhead_path)
            : null);
    }

    /**
     * The public URL to the document footer image, if one has been uploaded.
     *
     * @return Attribute<string|null, never>
     */
    public function footerUrl(): Attribute
    {
        return Attribute::make(get: fn (): ?string => $this->footer_path
            ? Storage::disk($this->brandAssetDisk())->url($this->footer_path)
            : null);
    }

    /**
     * Store the upload under the given column, deleting the previous file.
     */
    protected function updateBrandAsset(string $column, UploadedFile $image): void
    {
        tap($this->{$column}, function (?string $previous) use ($column, $image): void {
            $this->forceFill([
                $column => $image->storePublicly('organisation-branding', ['disk' => $this->brandAssetDisk()]),
            ])->save();

            if ($previous) {
                Storage::disk($this->brandAssetDisk())->delete($previous);
            }
        });
    }

    /**
     * Delete the file referenced by the given column and clear it.
     */
    protected function deleteBrandAsset(string $column): void
    {
        if (is_null($this->{$column})) {
            return;
        }

        Storage::disk($this->brandAssetDisk())->delete($this->{$column});

        $this->forceFill([$column => null])->save();
    }

    /**
     * The disk brand assets are stored on.
     */
    protected function brandAssetDisk(): string
    {
        return config('filesystems.profile_photo_disk', 'public');
    }
}
