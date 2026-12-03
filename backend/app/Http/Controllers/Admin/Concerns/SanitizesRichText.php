<?php

namespace App\Http\Controllers\Admin\Concerns;

trait SanitizesRichText
{
    protected function sanitizeRichText(?string $content): ?string
    {
        if ($content === null || trim($content) === '') {
            return null;
        }

        $allowedTags = [
            'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code',
            'ul', 'ol', 'li', 'a', 'img', 'table', 'thead', 'tbody', 'tfoot',
            'tr', 'th', 'td', 'caption', 'hr', 'span', 'div',
        ];
        $removedTags = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form'];
        $document = new \DOMDocument('1.0', 'UTF-8');
        $previousErrorSetting = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="rich-text-root">' . $content . '</div>',
            LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);

        $root = $document->getElementById('rich-text-root');
        if (!$root) {
            return null;
        }

        $sanitize = function (\DOMNode $node) use (&$sanitize, $allowedTags, $removedTags): void {
            foreach (iterator_to_array($node->childNodes) as $child) {
                if (!$child instanceof \DOMElement) {
                    if ($child instanceof \DOMComment) {
                        $node->removeChild($child);
                    }
                    continue;
                }

                $tag = strtolower($child->tagName);
                if (in_array($tag, $removedTags, true)) {
                    $node->removeChild($child);
                    continue;
                }
                if (!in_array($tag, $allowedTags, true)) {
                    $sanitize($child);
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                $allowedAttributes = match ($tag) {
                    'a' => ['href', 'title', 'target'],
                    'img' => ['src', 'alt', 'title', 'width', 'height'],
                    'table' => ['border', 'width', 'align'],
                    'td', 'th' => ['colspan', 'rowspan', 'width', 'height', 'align', 'scope'],
                    'ol' => ['start', 'type'],
                    'li' => ['value'],
                    default => [],
                };
                $allowedAttributes[] = 'style';
                foreach (iterator_to_array($child->attributes) as $attribute) {
                    $name = strtolower($attribute->name);
                    if (!in_array($name, $allowedAttributes, true)) {
                        $child->removeAttributeNode($attribute);
                        continue;
                    }

                    $value = trim($attribute->value);
                    if ($name === 'style') {
                        $style = $this->sanitizeRichTextStyle($value);
                        if ($style === '') {
                            $child->removeAttribute($name);
                        } else {
                            $child->setAttribute($name, $style);
                        }
                    } elseif ($name === 'href' && !$this->isSafeRichTextUrl($value, false)) {
                        $child->removeAttribute($name);
                    } elseif ($name === 'src' && !$this->isSafeRichTextUrl($value, true)) {
                        $node->removeChild($child);
                        continue 2;
                    } elseif (in_array($name, ['width', 'height', 'colspan', 'rowspan', 'start', 'value', 'border'], true)
                        && !preg_match('/^\d{1,4}$/', $value)) {
                        $child->removeAttribute($name);
                    } elseif ($name === 'align' && !in_array(strtolower($value), ['left', 'center', 'right'], true)) {
                        $child->removeAttribute($name);
                    } elseif ($name === 'target' && $value !== '_blank' && $value !== '_self') {
                        $child->removeAttribute($name);
                    }
                }

                if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                }
                $sanitize($child);
            }
        };
        $sanitize($root);

        $html = '';
        foreach ($root->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return $html !== '' ? $html : null;
    }

    private function sanitizeRichTextStyle(string $style): string
    {
        $allowedProperties = [
            'text-align' => '/^(left|center|right|justify)$/i',
            'color' => '/^(#[0-9a-f]{3,4}|#[0-9a-f]{6}|#[0-9a-f]{8}|[a-z]{1,20}|rgba?\([\d\s.,%+-]+\))$/i',
            'background-color' => '/^(#[0-9a-f]{3,4}|#[0-9a-f]{6}|#[0-9a-f]{8}|[a-z]{1,20}|rgba?\([\d\s.,%+-]+\))$/i',
            'font-size' => '/^\d+(?:\.\d+)?(?:px|pt|em|rem|%)$/i',
            'font-weight' => '/^(normal|bold|[1-9]00)$/i',
            'font-style' => '/^(normal|italic|oblique)$/i',
            'text-decoration' => '/^(none|underline|line-through|overline)$/i',
            'width' => '/^(?:\d+(?:\.\d+)?(?:px|%|em|rem)?|auto)$/i',
            'height' => '/^(?:\d+(?:\.\d+)?(?:px|%|em|rem)?|auto)$/i',
            'border' => '/^\d+(?:px|pt)?\s+(?:solid|dashed|dotted|double)\s+(?:#[0-9a-f]{3,8}|[a-z]{1,20})$/i',
            'border-collapse' => '/^(collapse|separate)$/i',
            'vertical-align' => '/^(top|middle|bottom|baseline)$/i',
            'padding' => '/^\d+(?:\.\d+)?(?:px|%|em|rem)?(?:\s+\d+(?:\.\d+)?(?:px|%|em|rem)?){0,3}$/i',
        ];
        $safeStyles = [];

        foreach (explode(';', $style) as $declaration) {
            $parts = explode(':', $declaration, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $property = strtolower(trim($parts[0]));
            $value = trim($parts[1]);
            if (isset($allowedProperties[$property]) && preg_match($allowedProperties[$property], $value)) {
                $safeStyles[] = $property . ': ' . $value;
            }
        }

        return implode('; ', $safeStyles);
    }

    private function isSafeRichTextUrl(string $url, bool $image): bool
    {
        return $image
            ? (bool) preg_match('/^(https?:\/\/|\/(?!\/))/i', $url)
            : (bool) preg_match('/^(https?:\/\/|mailto:|tel:|\/|#)/i', $url);
    }
}
