<?php

namespace Grav\Plugin;

use Grav\Common\Plugin;

/**
 * Adds the standard Hitsteps tracker to selected public HTML pages.
 *
 * @license MIT
 */
class HitstepsAnalyticsPlugin extends Plugin
{
    public function onTwigSiteVariables(): void
    {
        $settings = $this->config();
        $path = trim((string)($this->grav['uri']->path() ?? ''), '/');
        if (empty($settings['tracking_enabled']) || $this->isAdmin() || $this->isAdminPath($path)) {
            return;
        }

        $code = self::normalizeCode($settings['tracking_code'] ?? '');
        if ($code === null) {
            return;
        }

        $page = $this->grav['page'] ?? null;
        if ($page && method_exists($page, 'templateFormat') && $page->templateFormat() !== 'html') {
            return;
        }

        if ($this->isExcludedPath($path, $settings['exclude_paths'] ?? [])) {
            return;
        }

        if ($page && method_exists($page, 'content') && $this->contentHasTracker((string)$page->content())) {
            return;
        }

        $this->grav['assets']->addJs(
            'https://edgecdnplus.com/code?code=' . $code,
            ['group' => 'head', 'loading' => 'async', 'pipeline' => false, 'timestamp' => false]
        );
    }

    /** Match a real executable tag in page content, but not a URL in prose or a code sample. */
    private function contentHasTracker(string $content): bool
    {
        if ($content === '' || !class_exists(\DOMDocument::class)) {
            return false;
        }

        $document = new \DOMDocument();
        $previous = libxml_use_internal_errors(true);
        try {
            if (!$document->loadHTML(
                '<!doctype html><html><body>' . $content . '</body></html>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
            )) {
                return false;
            }

            foreach ($document->getElementsByTagName('script') as $script) {
                $src = trim((string)$script->getAttribute('src'));
                $parts = parse_url($src);
                if (!is_array($parts)
                    || strtolower((string)($parts['host'] ?? '')) !== 'edgecdnplus.com'
                    || ($parts['path'] ?? '') !== '/code'
                    || !isset($parts['query'])) {
                    continue;
                }

                $insideExample = false;
                for ($parent = $script->parentNode; $parent; $parent = $parent->parentNode) {
                    if ($parent instanceof \DOMElement && in_array(strtolower($parent->tagName), ['pre', 'code'], true)) {
                        $insideExample = true;
                        break;
                    }
                }
                if (!$insideExample) {
                    return true;
                }
            }
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return false;
    }

    /** Match the maintained Plesk adapter: accept a 32-hex code plus its optional suffix. */
    private static function normalizeCode($input): ?string
    {
        $input = trim((string)$input);
        if (preg_match('/[?&](?:amp;)?code=([A-Za-z0-9]+)/', $input, $match)) {
            $input = $match[1];
        }
        if (!preg_match('/^([A-Fa-f0-9]{32})[A-Za-z0-9]{0,5}$/', $input, $match)) {
            return null;
        }
        return strtolower($match[1]);
    }

    /** @param mixed $paths */
    private function isExcludedPath(string $path, $paths): bool
    {
        if (!is_array($paths)) {
            return false;
        }

        foreach ($paths as $excluded) {
            if (!is_string($excluded)) {
                continue;
            }
            $excluded = trim($excluded, " /\t\n\r\0\x0B");
            if ($excluded !== '' && ($path === $excluded || str_starts_with($path, $excluded . '/'))) {
                return true;
            }
        }

        return false;
    }

    private function isAdminPath(string $path): bool
    {
        $config = $this->grav['config'];
        $route = $config->get('plugins.admin2.route') ?: $config->get('plugins.admin.route', '/admin');
        $route = trim((string)$route, '/');
        return $route !== '' && ($path === $route || str_starts_with($path, $route . '/'));
    }
}
