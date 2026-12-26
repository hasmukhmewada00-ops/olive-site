<?php
declare(strict_types=1);
/**
 * Helpers for AI agents: Link headers, and a Markdown version of any page for clients
 * that ask for it with "Accept: text/markdown". Browsers and search engines get HTML as usual.
 */

function wants_markdown(): bool
{
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
    if (!str_contains($accept, 'text/markdown') || !class_exists('DOMDocument')) {
        return false;
    }
    $q = ['text/markdown' => 0.0, 'text/html' => 0.0];
    foreach (explode(',', $accept) as $part) {
        $bits = array_map('trim', explode(';', $part));
        if (!array_key_exists($bits[0], $q)) {
            continue;
        }
        $weight = 1.0;
        foreach (array_slice($bits, 1) as $param) {
            if (str_starts_with($param, 'q=')) {
                $weight = (float) substr($param, 2);
            }
        }
        $q[$bits[0]] = $weight;
    }
    return $q['text/markdown'] > 0 && $q['text/markdown'] >= $q['text/html'];
}

/** Call before any output on a public page. */
function agent_headers(string $canonical): void
{
    if (headers_sent()) {
        return;
    }
    header('Vary: Accept', false);
    header('Link: <' . canonical_url('/llms.txt') . '>; rel="describedby"; type="text/plain"', false);
    header('Link: <' . $canonical . '>; rel="alternate"; type="text/markdown"', false);
    header('Link: <' . canonical_url('/sitemap.xml') . '>; rel="sitemap"; type="application/xml"', false);
    if (wants_markdown()) {
        header('Content-Type: text/markdown; charset=utf-8');
        ob_start(fn (string $html): string => page_markdown($html, $canonical));
    }
}

function page_markdown(string $html, string $canonical): string
{
    $doc = new DOMDocument();
    $old = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8">' . $html);
    libxml_clear_errors();
    libxml_use_internal_errors($old);
    $xp = new DOMXPath($doc);
    foreach (iterator_to_array($xp->query('//script|//style|//svg|//form|//dialog|//button|//*[@aria-hidden="true"]')) as $n) {
        $n->parentNode?->removeChild($n);
    }
    $main = $doc->getElementsByTagName('main')->item(0);
    $title = trim((string) $doc->getElementsByTagName('title')->item(0)?->textContent);
    $body = $main ? md_node($main) : '';
    $body = preg_replace(["/[ \t]+\n/", "/\n[ \t]+(?![-\d])/", "/\n{3,}/"], ["\n", "\n", "\n\n"], $body);
    return '---' . "\n" . 'title: ' . json_encode($title, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n" . 'url: ' . $canonical . "\n---\n\n" . trim((string) $body) . "\n";
}

function md_node(DOMNode $node): string
{
    $out = '';
    foreach ($node->childNodes as $c) {
        if ($c instanceof DOMText) {
            $out .= preg_replace('/\s+/u', ' ', $c->textContent);
            continue;
        }
        if (!$c instanceof DOMElement) {
            continue;
        }
        $tag = $c->tagName;
        $in = $tag === 'img' ? '' : md_node($c);
        $flat = trim((string) preg_replace('/\s+/u', ' ', $in));
        switch ($tag) {
            case 'h1': case 'h2': case 'h3': case 'h4':
                $out .= $flat === '' ? '' : "\n\n" . str_repeat('#', (int) $tag[1]) . ' ' . $flat . "\n\n";
                break;
            case 'summary':
                $out .= "\n\n### " . $flat . "\n\n";
                break;
            case 'li':
                $out .= $flat === '' ? '' : "\n- " . $flat;
                break;
            case 'a':
                $href = $c->getAttribute('href');
                if (str_starts_with($href, '/')) {
                    $href = canonical_url($href);
                }
                $out .= $flat === '' || $href === '' || $href[0] === '#' ? $flat : '[' . trim($flat, '# ') . '](' . $href . ')';
                break;
            case 'strong': case 'b':
                $out .= $flat === '' ? '' : '**' . $flat . '** ';
                break;
            case 'br':
                $out .= "\n";
                break;
            case 'span':
                $out .= $in . ' ';
                break;
            case 'img':
                break;
            case 'p': case 'div': case 'ul': case 'ol': case 'section': case 'article': case 'header': case 'nav': case 'aside': case 'details': case 'figure': case 'dl': case 'dt': case 'dd': case 'blockquote': case 'address':
                $out .= "\n\n" . $in . "\n\n";
                break;
            default:
                $out .= $in;
        }
    }
    return $out;
}
