<?php

class Analyzer
{
    public function analyze(string $url): array
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('Invalid URL');
        }

        $html = $this->fetchHtml($url);

        if (!$html) {
            throw new RuntimeException('Could not fetch website content');
        }

        return $this->extractMetadata($html, $url);
    }

    private function fetchHtml(string $url): string
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Mozilla/5.0\r\n",
                'timeout' => 10
            ]
        ]);

        $html = @file_get_contents($url, false, $context);

        return $html !== false ? $html : '';
    }

    private function extractMetadata(string $html, string $baseUrl): array
    {
        libxml_use_internal_errors(true);

        $dom = new DOMDocument();
        $dom->loadHTML($html);

        $xpath = new DOMXPath($dom);

        $title = $this->getTitle($dom);
        $description = $this->getMetaContent($xpath, 'description');
        $ogTitle = $this->getMetaProperty($xpath, 'og:title');
        $ogDescription = $this->getMetaProperty($xpath, 'og:description');
        $ogImage = $this->getMetaProperty($xpath, 'og:image');

        if ($ogImage && !str_starts_with($ogImage, 'http')) {
            $ogImage = $this->resolveRelativeUrl($baseUrl, $ogImage);
        }

        return [
            'url' => $baseUrl,
            'title' => $title,
            'description' => $description,
            'ogTitle' => $ogTitle,
            'ogDescription' => $ogDescription,
            'ogImage' => $ogImage
        ];
    }

    private function getTitle(DOMDocument $dom): ?string
    {
        $titles = $dom->getElementsByTagName('title');

        if ($titles->length > 0) {
            return trim($titles->item(0)->textContent);
        }

        return null;
    }

    private function getMetaContent(DOMXPath $xpath, string $name): ?string
    {
        $nodes = $xpath->query("//meta[@name='$name']");

        if ($nodes->length > 0) {
            return trim($nodes->item(0)->getAttribute('content'));
        }

        return null;
    }

    private function getMetaProperty(DOMXPath $xpath, string $property): ?string
    {
        $nodes = $xpath->query("//meta[@property='$property']");

        if ($nodes->length > 0) {
            return trim($nodes->item(0)->getAttribute('content'));
        }

        return null;
    }

    private function resolveRelativeUrl(string $baseUrl, string $relativePath): string
    {
        $parsed = parse_url($baseUrl);

        if (!$parsed || !isset($parsed['scheme'], $parsed['host'])) {
            return $relativePath;
        }

        $scheme = $parsed['scheme'];
        $host = $parsed['host'];

        if (str_starts_with($relativePath, '/')) {
            return $scheme . '://' . $host . $relativePath;
        }

        return $scheme . '://' . $host . '/' . ltrim($relativePath, '/');
    }
}