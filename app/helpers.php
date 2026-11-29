<?php

use App\Service\SettingService;
use Illuminate\Support\Facades\Session;

if (!function_exists('setting')) {
    /**
     * Get a setting value from DB table_settings.
     *
     * @param string $key Dot-notation key, e.g. 'email.domain'
     * @param string $default Fallback value if key not found
     */
    function setting(string $key, string $default = ''): string
    {
        return app(SettingService::class)->get($key, $default);
    }
}

if (!function_exists('pushNotify')) {
    /**
     * Flash success or error message to session.
     *
     * @param mixed $response
     *
     * @return void
     */
    function pushNotify($response)
    {
        if (true === $response || 1 === $response) {
            Session::flash('success', 'Thành công!');
        } else {
            Session::flash('error', 'Thất bại!');
        }
    }
}

if (!function_exists('render_safe_html')) {
    /**
     * Render HTML content safely by filtering out dangerous tags and attributes.
     *
     * @param string|null $value
     *
     * @return string
     */
    function render_safe_html(string|null $value): string
    {
        $html = html_entity_decode((string)($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html = preg_replace('/\*\*(.+?)\*\*/us', '<b>$1</b>', $html) ?? $html;
        $html = preg_replace('/__([^_\n]+?)__/us', '<u>$1</u>', $html) ?? $html;
        $containsHtml = 1 === preg_match('/<\s*[a-z][^>]*>/i', $html);

        if (!$containsHtml) {
            $html = preg_replace("/\r\n|\r|\n/", '<br>', $html) ?? $html;
        }

        if ('' === trim($html)) {
            return '';
        }

        $allowedTags = [
            'p' => [],
            'br' => [],
            'ruby' => [],
            'rt' => [],
            'rp' => [],
            'strong' => [],
            'b' => [],
            's' => [],
            'strike' => [],
            'del' => [],
            'em' => [],
            'i' => [],
            'u' => [],
            'span' => ['class', 'style'],
            'code' => ['class'],
            'pre' => ['class'],
            'ul' => [],
            'ol' => [],
            'li' => [],
            'blockquote' => [],
            'sub' => [],
            'sup' => [],
            'table' => [],
            'thead' => [],
            'tbody' => [],
            'tfoot' => [],
            'tr' => [],
            'th' => ['colspan', 'rowspan'],
            'td' => ['colspan', 'rowspan'],
            'a' => ['href', 'title', 'target'],
            'img' => ['src', 'alt', 'title', 'width', 'height', 'class', 'style'],
            'audio' => ['src', 'controls', 'preload'],
            'video' => ['src', 'controls', 'preload', 'width', 'height', 'poster'],
            'source' => ['src', 'type'],
        ];

        $dangerousTags = [
            'script',
            'style',
            'iframe',
            'object',
            'embed',
            'link',
            'meta',
        ];

        $doc = new DOMDocument('1.0', 'UTF-8');

        $previousLibxmlSetting = libxml_use_internal_errors(true);
        $encodedHtml = mb_encode_numericentity($html, [0x80, 0x10FFFF, 0, 0x1FFFFF], 'UTF-8');
        $doc->loadHTML(
            '<div>' . $encodedHtml . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousLibxmlSetting);

        $container = $doc->documentElement;

        $sanitizeUrl = static function (string $url, bool $isImage): string|null {
            $u = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

            if ('' === $u) {
                return null;
            }

            $lower = strtolower($u);

            if (str_starts_with($lower, 'javascript:')) {
                return null;
            }

            if (str_starts_with($lower, 'data:')) {
                if ($isImage && str_starts_with($lower, 'data:image/')) {
                    return $u;
                }

                return null;
            }

            if (str_starts_with($u, '#')) {
                return $u;
            }

            $parsed = parse_url($u);

            if (false === $parsed) {
                return null;
            }

            $scheme = strtolower((string)($parsed['scheme'] ?? ''));

            if ('' === $scheme) {
                return $u;
            }

            if (in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
                return $u;
            }

            return null;
        };

        $sanitizeNode = static function (DOMNode $node) use (&$sanitizeNode, $allowedTags, $dangerousTags, $sanitizeUrl): void {
            $child = $node->firstChild;

            while ($child) {
                $next = $child->nextSibling;

                if ($child instanceof DOMComment) {
                    $node->removeChild($child);
                    $child = $next;
                    continue;
                }

                if ($child instanceof DOMElement) {
                    $tag = strtolower($child->tagName);

                    if (in_array($tag, $dangerousTags, true)) {
                        $node->removeChild($child);
                        $child = $next;
                        continue;
                    }

                    if (!array_key_exists($tag, $allowedTags)) {
                        while ($child->firstChild) {
                            $node->insertBefore($child->firstChild, $child);
                        }
                        $node->removeChild($child);
                        $child = $next;
                        continue;
                    }

                    $originalAttrs = [];
                    $attrNames = [];

                    if ($child->hasAttributes()) {
                        foreach ($child->attributes as $attr) {
                            $attrNames[] = $attr->name;
                            $originalAttrs[strtolower($attr->name)] = $attr->value;
                        }
                    }

                    foreach ($attrNames as $attrName) {
                        $child->removeAttribute($attrName);
                    }

                    foreach ($allowedTags[$tag] as $attrName) {
                        $key = strtolower($attrName);

                        if (!array_key_exists($key, $originalAttrs)) {
                            continue;
                        }

                        $val = (string)$originalAttrs[$key];

                        if (('a' === $tag && 'href' === $key) || (in_array($tag, ['img', 'audio', 'video', 'source'], true) && 'src' === $key)) {
                            $safe = $sanitizeUrl($val, 'img' === $tag);

                            if (null !== $safe) {
                                $child->setAttribute($attrName, $safe);
                            }
                            continue;
                        }

                        if ('a' === $tag && 'target' === $key) {
                            if ('_blank' === $val) {
                                $child->setAttribute('target', '_blank');
                                $child->setAttribute('rel', 'noopener noreferrer');
                            }
                            continue;
                        }

                        if (in_array($tag, ['img', 'video'], true) && ('width' === $key || 'height' === $key)) {
                            if (preg_match('/^\d{1,4}(?:px|%)?$/', $val)) {
                                $child->setAttribute($attrName, $val);
                            }
                            continue;
                        }

                        if (in_array($tag, ['th', 'td'], true) && in_array($key, ['colspan', 'rowspan'], true)) {
                            if (preg_match('/^\d{1,4}$/', $val)) {
                                $child->setAttribute($attrName, $val);
                            }
                            continue;
                        }

                        if (in_array($key, ['title', 'alt', 'type', 'preload', 'poster'], true)) {
                            $child->setAttribute($attrName, $val);
                            continue;
                        }

                        if ('controls' === $key) {
                            $child->setAttribute('controls', 'controls');
                            continue;
                        }

                        if ('class' === $key) {
                            if (preg_match('/^[a-zA-Z0-9_\-\s]+$/', $val)) {
                                $child->setAttribute('class', $val);
                            }
                            continue;
                        }

                        if ('style' === $key) {
                            if (!preg_match('/javascript:|expression|\burl\(|behavior/i', $val)) {
                                $child->setAttribute('style', $val);
                            }
                            continue;
                        }
                    }

                    $sanitizeNode($child);
                }

                $child = $next;
            }
        };

        if ($container) {
            $sanitizeNode($container);
        }

        $out = '';

        if ($container) {
            foreach (iterator_to_array($container->childNodes) as $child) {
                $out .= $doc->saveHTML($child);
            }
        }

        $htmlSpace = '(?:[\s\x{00A0}\x{200B}\x{FEFF}\x{3000}]|&nbsp;)*';
        $out = preg_replace('/<p>(?:[\s\x{00A0}\x{200B}\x{FEFF}\x{3000}]|&nbsp;|<br\s*\/?>)*<\/p>/iu', '', $out) ?? $out;
        $out = preg_replace('/(<\/(?:p|ul|ol|li|blockquote|table|thead|tbody|tfoot|tr)>)' . $htmlSpace . '(?:<br\s*\/?>' . $htmlSpace . ')+/iu', '$1', $out) ?? $out;
        $out = preg_replace('/(?:<br\s*\/?>' . $htmlSpace . ')+(<(?:p|ul|ol|li|blockquote|table|thead|tbody|tfoot|tr)\b)/iu', '$1', $out) ?? $out;
        $out = preg_replace('/(?:<br\s*\/?>\s*){3,}/i', '<br><br>', $out) ?? $out;

        return $out;
    }
}
