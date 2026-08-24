<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ApiDocsController extends Controller
{
    /**
     * Render an explicitly registered API documentation page.
     */
    public function show(?string $page = null): View
    {
        $pages = $this->pages();
        $currentPage = $pages->firstWhere('slug', trim((string) $page, '/'));

        abort_if($currentPage === null, 404);

        $path = base_path('docs/api/'.$currentPage['file']);

        abort_unless(is_file($path), 404);

        $headings = [];
        $html = $this->withHeadingAnchors((string) Str::markdown((string) file_get_contents($path)), $headings);

        return view('docs.api', [
            'groups' => config('api-docs.groups'),
            'page' => $currentPage,
            'headings' => $headings,
            'html' => $html,
        ]);
    }

    /**
     * Download the Postman collection for the public V1 API.
     */
    public function postman(): BinaryFileResponse
    {
        $path = (string) config('api-docs.postman_collection');

        abort_unless(is_file($path), 404);

        return response()->download($path, 'aliensoft-api-v1.postman_collection.json', [
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * @return Collection<int, array{slug: string, file: string, title: string}>
     */
    private function pages(): Collection
    {
        return collect(config('api-docs.groups'))
            ->pluck('pages')
            ->flatten(1);
    }

    /**
     * @param  array<int, array{id: string, title: string, level: int}>  $headings
     */
    private function withHeadingAnchors(string $html, array &$headings): string
    {
        return (string) preg_replace_callback(
            '/<h([23])>(.*?)<\/h\1>/is',
            function (array $matches) use (&$headings): string {
                $title = trim(strip_tags($matches[2]));
                $id = Str::slug($title);

                $headings[] = [
                    'id' => $id,
                    'title' => $title,
                    'level' => (int) $matches[1],
                ];

                return '<h'.$matches[1].' id="'.$id.'">'.$matches[2].'</h'.$matches[1].'>';
            },
            $html,
        );
    }
}
