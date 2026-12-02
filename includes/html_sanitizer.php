<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Shared HTML sanitizer for course content.
 * Uses a conservative allowlist and strips executable/active content.
 */

if (!function_exists('sanitizeCourseHtmlContent')) {
    function sanitizeCourseHtmlContent($html)
    {
        $html = (string) $html;
        if ($html === '') {
            return '';
        }

        $html = str_replace("\0", '', $html);

        // Remove PHP blocks entirely.
        $html = preg_replace('/<\?(?:php|=)?.*?\?>/is', '', $html) ?? $html;

        // Remove dangerous tags (with content).
        $blockedWithContent = [
            'script',
            'iframe',
            'object',
            'embed',
            'form',
            'style',
            'svg',
            'math',
            'applet',
            'noscript',
            'template',
            'textarea',
            'button',
            'select',
            'option'
        ];

        foreach ($blockedWithContent as $tag) {
            $html = preg_replace('#<\s*' . $tag . '\b[^>]*>.*?<\s*/\s*' . $tag . '\s*>#is', '', $html) ?? $html;
            $html = preg_replace('#<\s*' . $tag . '\b[^>]*?/?>#is', '', $html) ?? $html;
        }

        // Remove dangerous standalone tags.
        $blockedStandalone = ['meta', 'link', 'base', 'frame', 'frameset', 'input'];
        foreach ($blockedStandalone as $tag) {
            $html = preg_replace('#<\s*' . $tag . '\b[^>]*?/?>#is', '', $html) ?? $html;
        }

        // Strip event handlers and dangerous attributes.
        // SECURITY: HTML5 does not require whitespace between a quoted attribute value
        // and the next attribute name (e.g. <img src="x"onerror="...">). Use a
        // lookbehind for a quote/whitespace/'/' separator instead of requiring \s+.
        // `data-on-*` is stripped because `assets/course_event_runtime.js` binds it;
        // stored content must not be able to trigger arbitrary JS. `srcset` and
        // `background` are URL-loading attributes and are removed.
        $html = preg_replace(
            '/(?<=["\'\s\/])(?:on[a-z0-9_-]+|style|srcdoc|xmlns(?::[a-z0-9_-]+)?|formaction|action|srcset|background|data-on-[a-z0-9_-]+|is)\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/iu',
            '',
            $html
        ) ?? $html;

        $entityFlags = ENT_QUOTES | (defined('ENT_HTML5') ? ENT_HTML5 : 0);
        $isDangerousUri = static function ($value) use ($entityFlags) {
            $decoded = html_entity_decode((string) $value, $entityFlags, 'UTF-8');
            // Decode nested entities a second time (defense against double-encoding).
            $decoded = html_entity_decode($decoded, $entityFlags, 'UTF-8');
            $normalized = preg_replace('/[\x00-\x20\x7f]+/u', '', $decoded);
            if ($normalized === null) {
                $normalized = $decoded;
            }
            // Remove common obfuscation separators used in javascript: URIs.
            $normalized = str_replace(["\t", "\n", "\r", "\0", '`'], '', $normalized);
            $normalized = strtolower(trim($normalized));
            if ($normalized === '') {
                return false;
            }
            // Block javascript/vbscript and non-image data: URIs.
            if (preg_match('/^(?:javascript|vbscript|blob):/i', $normalized) === 1) {
                return true;
            }
            if (strpos($normalized, 'data:') === 0) {
                // Allow only safe image data URIs for course media.
                return preg_match('#^data:image/(?:png|jpe?g|gif|webp);base64,#i', $normalized) !== 1;
            }
            return false;
        };

        // Sanitize quoted URI-bearing attributes.
        $html = preg_replace_callback(
            '/\b(href|src|xlink:href|action|formaction|poster)\s*=\s*(["\'])(.*?)\2/isu',
            static function ($matches) use ($isDangerousUri) {
                $attr = strtolower($matches[1]);
                $quote = $matches[2];
                $value = (string) $matches[3];
                if ($isDangerousUri($value)) {
                    return $attr . '=' . $quote . '#' . $quote;
                }
                return $attr . '=' . $quote . $value . $quote;
            },
            $html
        ) ?? $html;

        // Sanitize unquoted URI-bearing attributes.
        $html = preg_replace_callback(
            '/\b(href|src|xlink:href|action|formaction|poster)\s*=\s*([^\s>"\']+)/iu',
            static function ($matches) use ($isDangerousUri) {
                $attr = strtolower($matches[1]);
                $value = (string) $matches[2];
                if ($isDangerousUri($value)) {
                    return $attr . '="#"';
                }
                return $attr . '=' . $value;
            },
            $html
        ) ?? $html;

        // Keep only structural/formatting tags needed for course content.
        $allowedTags = '<h1><h2><h3><h4><h5><h6><p><br><hr>'
            . '<ul><ol><li><dl><dt><dd>'
            . '<strong><b><em><i><u><s><small><mark><sup><sub>'
            . '<blockquote><code><pre>'
            . '<table><thead><tbody><tfoot><tr><th><td>'
            . '<a><img>'
            . '<div><span><section><article><header><footer><main>'
            . '<figure><figcaption>';

        $html = strip_tags($html, $allowedTags);

        // After strip_tags, re-run event-handler strip in case attributes remained on allowed tags.
        $html = preg_replace(
            '/(?<=["\'\s\/])(?:on[a-z0-9_-]+|style|srcdoc|xmlns(?::[a-z0-9_-]+)?|formaction|action|srcset|background|data-on-[a-z0-9_-]+|is)\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/iu',
            '',
            $html
        ) ?? $html;

        return trim((string) $html);
    }
}
