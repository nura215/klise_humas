<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class LinkPreviewService
{
    /**
     * @return array{title:?string,description:?string,image:?string}
     */
    public function fetch(?string $url): array
    {
        if (blank($url)) {
            return [
                'title' => null,
                'description' => null,
                'image' => null,
            ];
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; KLISE/1.0; +https://klise.local)',
                    'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
                ])
                ->get($url);

            if (! $response->successful() || blank($response->body())) {
                return $this->emptyPreview();
            }

            $html = $response->body();
            $previous = libxml_use_internal_errors(true);

            $dom = new DOMDocument();
            $dom->loadHTML($html);
            $xpath = new DOMXPath($dom);

            libxml_clear_errors();
            libxml_use_internal_errors($previous);

            $title = $this->firstMetaContent($xpath, [
                "//meta[@property='og:title']",
                "//meta[@name='twitter:title']",
                '//title',
            ]);

            $description = $this->firstMetaContent($xpath, [
                "//meta[@property='og:description']",
                "//meta[@name='description']",
                "//meta[@name='twitter:description']",
            ]);

            $image = $this->firstMetaContent($xpath, [
                "//meta[@property='og:image']",
                "//meta[@name='twitter:image']",
            ]);

            return [
                'title' => $title,
                'description' => $description,
                'image' => $this->resolveUrl($image, $url),
            ];
        } catch (Throwable $exception) {
            report($exception);

            return $this->emptyPreview();
        }
    }

    /**
     * @param  list<string>  $queries
     */
    private function firstMetaContent(DOMXPath $xpath, array $queries): ?string
    {
        foreach ($queries as $query) {
            $nodes = $xpath->query($query);

            if ($nodes === false || $nodes->length === 0) {
                continue;
            }

            $node = $nodes->item(0);

            if ($node === null) {
                continue;
            }

            if ($node->nodeName === 'title') {
                $content = trim($node->textContent ?? '');
            } else {
                $content = trim($node->attributes?->getNamedItem('content')?->nodeValue ?? '');
            }

            if ($content !== '') {
                return $content;
            }
        }

        return null;
    }

    private function resolveUrl(?string $url, string $base): ?string
    {
        if (blank($url)) {
            return null;
        }

        if (Str::startsWith($url, ['http://', 'https://'])) {
            return $url;
        }

        $parts = parse_url($base);

        if (! $parts || blank($parts['scheme'] ?? null) || blank($parts['host'] ?? null)) {
            return $url;
        }

        $root = ($parts['scheme'] ?? 'https').'://'.($parts['host'] ?? '');

        if (isset($parts['port'])) {
            $root .= ':'.$parts['port'];
        }

        if (Str::startsWith($url, '//')) {
            return ($parts['scheme'] ?? 'https').':'.$url;
        }

        if (Str::startsWith($url, '/')) {
            return $root.$url;
        }

        $path = isset($parts['path']) ? rtrim(dirname($parts['path']), '/\\') : '';
        $path = $path === '.' ? '' : $path;

        return $root.($path !== '' ? '/'.$path : '').'/'.$url;
    }

    /**
     * @return array{title:null,description:null,image:null}
     */
    private function emptyPreview(): array
    {
        return [
            'title' => null,
            'description' => null,
            'image' => null,
        ];
    }
}
