<?php

namespace App\Services\Security;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizerService
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup',
        'div', 'span', 'h1', 'h2', 'h3', 'h4', 'blockquote', 'hr',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'ol', 'ul', 'li',
    ];

    private const DROP_WITH_CONTENT_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'applet',
        'svg', 'math', 'form', 'input', 'button', 'textarea', 'select',
        'link', 'meta', 'base', 'noscript',
    ];

    private const ALLOWED_ATTRIBUTES = [
        'class', 'style', 'colspan', 'rowspan', 'align', 'valign',
    ];

    private const ALLOWED_CSS_PROPERTIES = [
        'width', 'min-width', 'max-width', 'height',
        'text-align', 'vertical-align',
        'margin', 'margin-top', 'margin-right', 'margin-bottom', 'margin-left',
        'padding', 'padding-top', 'padding-right', 'padding-bottom', 'padding-left',
        'font-size', 'font-weight', 'font-style', 'text-decoration', 'text-transform',
        'letter-spacing', 'line-height',
        'color', 'background-color',
        'border', 'border-top', 'border-right', 'border-bottom', 'border-left', 'border-collapse',
    ];

    public function sanitize(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="UTF-8"><div id="sanitizer-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('sanitizer-root');
        if (! $root) {
            return '';
        }

        $this->cleanChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }

    private function cleanChildren(DOMNode $parent): void
    {
        $nodes = [];
        foreach ($parent->childNodes as $child) {
            $nodes[] = $child;
        }

        foreach ($nodes as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);
                continue;
            }

            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::DROP_WITH_CONTENT_TAGS, true)) {
                $parent->removeChild($node);
                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                $this->cleanChildren($node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);
                continue;
            }

            $this->cleanAttributes($node);
            $this->cleanChildren($node);
        }
    }

    private function cleanAttributes(DOMElement $element): void
    {
        $attrNames = [];
        foreach ($element->attributes as $attr) {
            $attrNames[] = $attr->name;
        }

        foreach ($attrNames as $name) {
            $lower = strtolower($name);
            if (str_starts_with($lower, 'on') || ! in_array($lower, self::ALLOWED_ATTRIBUTES, true)) {
                $element->removeAttribute($name);
                continue;
            }

            $value = $element->getAttribute($name);

            if ($lower === 'style') {
                $cleanStyle = $this->sanitizeStyle($value);
                if ($cleanStyle === '') {
                    $element->removeAttribute($name);
                } else {
                    $element->setAttribute($name, $cleanStyle);
                }
                continue;
            }

            if ($lower === 'class') {
                $cleanClass = preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $value) ?? '';
                $element->setAttribute($name, trim($cleanClass));
                continue;
            }

            if (in_array($lower, ['colspan', 'rowspan'], true)) {
                $intVal = max(1, min(20, (int) $value));
                $element->setAttribute($name, (string) $intVal);
            }
        }
    }

    private function sanitizeStyle(string $style): string
    {
        $declarations = explode(';', $style);
        $safe = [];

        foreach ($declarations as $decl) {
            if (preg_match('/(expression|javascript|vbscript|url\s*\(|@import|behavior)/i', $decl)) {
                continue;
            }

            $parts = explode(':', $decl, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $prop = strtolower(trim($parts[0]));
            $val = trim($parts[1]);

            if ($val === '' || ! in_array($prop, self::ALLOWED_CSS_PROPERTIES, true)) {
                continue;
            }

            if (preg_match('/[^a-zA-Z0-9#\s.%(),\-]/', $val)) {
                continue;
            }

            $safe[] = $prop . ': ' . $val;
        }

        return implode('; ', $safe);
    }
}
