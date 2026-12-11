<?php

namespace Grav\Plugin;

use Grav\Common\Plugin;
use Grav\Plugin\Consent\Consent;
use Grav\Plugin\Consent\Service;
use RocketTheme\Toolbox\Event\Event;

/**
 * Adds the standard Hitsteps tracker to selected public HTML pages.
 *
 * @license MIT
 */
class HitstepsAnalyticsPlugin extends Plugin
{
    private const SERVICE_ID = 'hitsteps-analytics';
    private const LOADER = 'https://edgecdnplus.com/code?code=';

    public static function getSubscribedEvents(): array
    {
        return [
            'onTwigSiteVariables' => ['onTwigSiteVariables', 0],
            'onConsentRegisterServices' => ['onConsentRegisterServices', 0],
        ];
    }

    public function onConsentRegisterServices(Event $event): void
    {
        $category = $event['categories']?->get('analytics');
        if ($category && !$category->required && $this->trackingCode() !== null) {
            $event['services']->add(self::SERVICE_ID, self::consentService());
        }
    }

    public function onTwigSiteVariables(): void
    {
        $code = $this->trackingCode();
        $path = trim((string)($this->grav['uri']->path() ?? ''), '/');
        if ($code === null || $this->isAdmin() || $this->isAdminPath($path)) {
            return;
        }

        $page = $this->grav['page'] ?? null;
        if ($page && method_exists($page, 'templateFormat') && $page->templateFormat() !== 'html') {
            return;
        }

        if ($this->isExcludedPath($path, $this->config()['exclude_paths'] ?? [])) {
            return;
        }

        if ($page && method_exists($page, 'content') && $this->contentHasTracker((string)$page->content())) {
            return;
        }

        $url = self::LOADER . $code;
        if ($this->grav['config']->get('plugins.consent.enabled', false)) {
            // Keep the normal loader off even if the configured consent extension cannot boot.
            if (class_exists(Consent::class) && is_callable([Consent::class, 'services'])) {
                $services = Consent::services();
                $service = $services->get(self::SERVICE_ID);
                if ($service && $service->source === Service::SOURCE_PLUGIN && $service->owner === self::SERVICE_ID) {
                    // Keep the service ID stable on every route, including the decision endpoint.
                    // Add its script only after this page has passed the existing loader checks.
                    $services->remove(self::SERVICE_ID);
                    $services->add(self::SERVICE_ID, self::consentService($url));

                    // Dynamic Consent can emit an executable tag on the server for returning opt-ins.
                    // Prevent a shared cache from serving that response to another visitor.
                    if ($page && $this->grav['config']->get('plugins.consent.render_mode') === 'dynamic') {
                        $page->cacheControl('private, no-store');
                    }
                }
            }
            return;
        }

        $this->grav['assets']->addJs(
            $url,
            ['group' => 'head', 'loading' => 'async', 'pipeline' => false, 'timestamp' => false]
        );
    }

    private function trackingCode(): ?string
    {
        $settings = $this->config();
        return empty($settings['tracking_enabled']) ? null : self::normalizeCode($settings['tracking_code'] ?? '');
    }

    private static function consentService(?string $url = null): array
    {
        return [
            'category' => 'analytics',
            'name' => 'Hitsteps Analytics',
            'description' => 'Measures visits and page activity. The loader at edgecdnplus.com may set a third-party visitor cookie.',
            'provider' => 'Hitsteps',
            'privacy_url' => 'https://www.hitsteps.com/privacy.php',
            'owner' => self::SERVICE_ID,
            'scripts' => $url === null ? [] : [['src' => $url, 'async' => true]],
        ];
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
