<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use WPCF7_FormTag;

class ContactFormSubmitTagServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        // Register immediately if CF7 is already loaded, and also hook into
        // wpcf7_init to cover cases when CF7 loads later in the request.
        if (function_exists('wpcf7_add_form_tag')) {
            $this->registerCustomSubmitTag();
        }
        add_action('wpcf7_init', [$this, 'registerCustomSubmitTag'], 5);
    }

    public function registerCustomSubmitTag(): void
    {
        if (function_exists('wpcf7_add_form_tag')) {
            wpcf7_add_form_tag('mh_submit', [ $this, 'renderCustomSubmit' ], [
                'not-for-mail' => true,
                'do-not-store' => true,
                'zero-controls' => true,
            ]);
        }
    }

    /**
     * Render handler for [mh_submit "Label" class:btn-primary icon:paper-plane]
     */
    public function renderCustomSubmit(WPCF7_FormTag $tag): string
    {
        $label = $this->extractLabel($tag);
        $classes = $this->extractClasses($tag);
        // Height utility class (default 45)
        $heightClass = $this->extractHeightClass($tag);
        if ($heightClass) { $classes[] = $heightClass; }
        [$iconStyle, $iconName] = $this->extractIconSpec($tag);

        $attrs = [
            'class' => implode(' ', array_unique(array_filter($classes))),
            'type' => 'submit',
        ];
        $id = $tag->get_id_option();
        if (!empty($id)) {
            $attrs['id'] = $id;
        }

        $attrString = $this->buildAttributes($attrs);
        $iconHtml = $this->renderIcon($iconStyle, $iconName);

        return '<button' . $attrString . '><span>' . esc_html($label) . '</span>' . $iconHtml . '</button>';
    }

    private function extractLabel(WPCF7_FormTag $tag): string
    {
        // 1) Quoted label inside attr, e.g. "Send Message"
        if (is_string($tag->attr) && preg_match('/"([^"]+)"|\'([^\']+)\'/u', $tag->attr, $m)) {
            $candidate = trim(($m[1] ?? $m[2] ?? ''));
            if ($candidate !== '') { return $candidate; }
        }
        // 2) Values array (older CF7)
        if (!empty($tag->values) && is_array($tag->values)) {
            $label = trim(implode(' ', array_filter($tag->values, static fn($v) => is_string($v) && $v !== '')));
            if ($label !== '') { return $label; }
        }
        // 3) Content between tags [mh_submit]Label[/mh_submit]
        if (property_exists($tag, 'content') && is_string($tag->content) && trim($tag->content) !== '') {
            return trim($tag->content);
        }
        // 4) Fallback
        return esc_html__('Send', 'myhome-core');
    }

    private function extractClasses(WPCF7_FormTag $tag): array
    {
        $base = ['wpcf7-form-control', 'wpcf7-submit', 'myhome-button', 'myhome-button--primary-1'];
        $extra = $tag->get_class_option();
        if (is_string($extra)) {
            $extra = preg_split('/\s+/', trim($extra)) ?: [];
        }
        $classes = is_array($extra) ? $extra : [];
        // Extract class: tokens from attr
        if (is_string($tag->attr) && preg_match_all('/\bclass:([^\s"\']+)/', $tag->attr, $m)) {
            foreach ($m[1] as $c) {
                $classes[] = $c;
            }
        }
        // Sanitize class names
        $classes = array_map(static fn($c) => sanitize_html_class((string)$c), array_filter($classes));
        return array_merge($base, $classes);
    }

    private function extractIconSpec(WPCF7_FormTag $tag): array
    {
        // Supported (Font Awesome only):
        // icon:none
        // icon:paper-plane         => fas fa-paper-plane
        // icon:far:paper-plane     => far fa-paper-plane
        // icon:fab:facebook        => fab fa-facebook
        $style = 'fas';
        $icon = 'paper-plane';

        $tokens = [];
        if (is_array($tag->options) && $tag->options) { $tokens = array_merge($tokens, $tag->options); }
        if (is_string($tag->attr) && $tag->attr !== '') {
            preg_match_all('/\bicon:([^\s"\']+)/', $tag->attr, $m);
            if (!empty($m[1])) {
                foreach ($m[1] as $spec) { $tokens[] = 'icon:' . $spec; }
            }
        }

        foreach ($tokens as $opt) {
            if (!is_string($opt) || !str_starts_with($opt, 'icon:')) { continue; }
            $spec = substr($opt, 5);
            if ($spec === 'none') { return ['none', null]; }
            $parts = explode(':', $spec, 2);
            if (count($parts) === 2) {
                [$maybeStyle, $name] = $parts;
                if (in_array($maybeStyle, ['fas','far','fab'], true) && $name !== '') { $style = $maybeStyle; $icon = $name; }
                elseif (in_array($maybeStyle, ['fa','svg'], true) && $name !== '') { $style = 'fas'; $icon = $name; } // backward compat
            } else if ($spec !== '') {
                $icon = $spec;
            }
        }

        return [$style, $icon];
    }

    private function buildAttributes(array $attrs): string
    {
        if (function_exists('wpcf7_format_atts')) {
            return ' ' . ltrim(wpcf7_format_atts($attrs));
        }
        $out = '';
        foreach ($attrs as $k => $v) {
            $out .= ' ' . $k . '="' . esc_attr((string)$v) . '"';
        }
        return $out;
    }

    private function renderIcon(string $style, ?string $iconName): string
    {
        if ($style === 'none' || !$iconName) {
            return '';
        }
        // default: Font Awesome
        $fa = $style . ' fa-' . sanitize_html_class($iconName);
        $html = '<i class="' . esc_attr($fa) . '" aria-hidden="true"></i>';
        // Allow projects to override icon HTML (e.g., custom inline SVG) centrally
        return apply_filters('myhome/contact_form_submit/icon_html', $html, $style, $iconName);
    }

    // Removed inline SVG renderer in favor of FA + filter-based override

    private function extractHeightClass(WPCF7_FormTag $tag): ?string
    {
        // Parse options like h:45 or height:45 to produce utility class
        $candidates = [];
        if (is_array($tag->options)) { $candidates = array_merge($candidates, $tag->options); }
        if (is_string($tag->attr) && $tag->attr !== '') {
            preg_match_all('/\b(?:h|height):(\d{2,3})\b/', $tag->attr, $m);
            foreach ($m[0] as $i => $_) { $candidates[] = 'height:' . $m[1][$i]; }
        }
        foreach ($candidates as $opt) {
            if (!is_string($opt)) { continue; }
            if (preg_match('/^(?:h|height):(\d{2,3})$/', $opt, $m)) {
                return 'myhome-button--height-' . $m[1];
            }
        }
        // default
        return 'myhome-button--height-45';
    }
}
