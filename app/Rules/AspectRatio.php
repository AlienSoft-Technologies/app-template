<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * Validates that an uploaded image is close to a target aspect ratio (width ÷
 * height), within a relative tolerance. Reads raster dimensions from the file
 * itself and SVG dimensions from the viewBox / width / height attributes;
 * files whose dimensions cannot be determined are allowed through, since the
 * mime and size rules alongside this one already vouch for the file.
 */
class AspectRatio implements ValidationRule
{
    public function __construct(
        protected float $ratio,
        protected float $tolerance = 0.2,
    ) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            return;
        }

        $dimensions = $this->dimensionsOf($value);

        if ($dimensions === null) {
            return;
        }

        [$width, $height] = $dimensions;

        if ($width <= 0.0 || $height <= 0.0) {
            return;
        }

        $actual = $width / $height;

        if (abs($actual - $this->ratio) > $this->ratio * $this->tolerance) {
            $fail(__('The :attribute should be a wide banner about :ratio times wider than it is tall.', [
                'ratio' => rtrim(rtrim(number_format($this->ratio, 1), '0'), '.'),
            ]));
        }
    }

    /**
     * Determine the intrinsic [width, height] of the upload, or null when the
     * dimensions cannot be read.
     *
     * @return array{float, float}|null
     */
    protected function dimensionsOf(UploadedFile $file): ?array
    {
        if (in_array($file->getMimeType(), ['image/svg+xml', 'image/svg'], true)) {
            return $this->svgDimensionsOf($file);
        }

        $size = @getimagesize($file->getRealPath());

        return $size === false ? null : [(float) $size[0], (float) $size[1]];
    }

    /**
     * Read an SVG's dimensions from its viewBox or width/height attributes.
     *
     * @return array{float, float}|null
     */
    protected function svgDimensionsOf(UploadedFile $file): ?array
    {
        $contents = @file_get_contents($file->getRealPath());

        if ($contents === false || $contents === '') {
            return null;
        }

        $previous = libxml_use_internal_errors(true);

        try {
            $svg = simplexml_load_string($contents);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        if ($svg === false) {
            return null;
        }

        $viewBox = (string) ($svg['viewBox'] ?? '');

        if ($viewBox !== '') {
            $parts = preg_split('/[\s,]+/', trim($viewBox));

            if (is_array($parts) && count($parts) === 4) {
                return [(float) $parts[2], (float) $parts[3]];
            }
        }

        $width = (float) $svg['width'];
        $height = (float) $svg['height'];

        return ($width > 0.0 && $height > 0.0) ? [$width, $height] : null;
    }
}
