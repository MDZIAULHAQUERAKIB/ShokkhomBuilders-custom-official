<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin;

use Elementor\Plugin;

class DesignSettingsSyncPayloadBuilder
{
    private const BORDER_RADIUS_MIN = 0;
    private const BORDER_RADIUS_MAX = 200;
    private const DARK_HEADER_LUMINANCE_THRESHOLD = 0.18;
    private const MIN_TEXT_CONTRAST_RATIO = 4.5;
    private const WHITE = '#FFFFFF';

    /**
     * @var array<string, string>
     */
    private const HEADER_PRESET_COLORS = [
        'header_title' => '#E6E6E6',
        'header_subtitle' => '#B3B3B3',
        'header_tab_inactive' => '#B3B3B3',
    ];

    public function build(): array
    {
        $kit = $this->resolveElementorKit();
        if (!$kit) {
            return [
                'settings' => [],
            ];
        }

        $allSettings = $kit->get_settings_for_display();
        if (!is_array($allSettings)) {
            $allSettings = [];
        }

        $systemColors = $this->resolveSystemColors($kit);
        $systemTypography = $this->resolveSystemTypography($kit);
        $globalTypography = $this->resolveGlobalTypography($kit);

        $settings = [];

        $this->appendColorSettings($settings, $systemColors);
        $this->appendTypographySettings($settings, $kit, $allSettings, $systemTypography, $globalTypography);
        $this->appendSpacingSettings($settings, $kit);
        $this->appendComponentsSettings($settings, $kit);
        $this->appendLayoutSettings($settings, $kit);
        $this->appendEffectsSettings($settings, $kit, $allSettings, $systemColors);

        return [
            'settings' => $settings,
        ];
    }

    private function appendColorSettings(array &$settings, array $systemColors): void
    {
        $mapping = [
            'colors.primary' => 'lprimary1',
            'colors.primary_hover' => 'lprimary2',
            'colors.text_primary' => 'lcolor1',
            'colors.text_secondary' => 'lcolor2',
            'colors.bg_page' => 'lsectionbg',
            'colors.bg_elements' => 'lcolor5',
            'colors.input_background' => 'lcolor4',
            'colors.refinement_search_background' => 'lsectionbg',
            'colors.border_color' => 'lcolor3',
            'colors.header_bg' => 'lsectionbg2',
            'colors.header_title' => 'lcolor1',
            'colors.header_subtitle' => 'lcolor2',
            'colors.header_tab_active' => 'lprimary1',
            'colors.header_tab_underline' => 'lprimary1',
            'colors.header_tab_inactive' => 'lcolor2',
        ];

        foreach ($mapping as $path => $colorId) {
            $color = $this->resolveColorById($colorId, $systemColors);
            if ($color === null) {
                continue;
            }

            $this->setNestedValue($settings, $path, $color);
        }

        $this->enforceHeaderContrastInvariant($settings);
    }

    private function appendTypographySettings(
        array &$settings,
        $kit,
        array $allSettings,
        array $systemTypography,
        array $globalTypography
    ): void
    {
        $headingFont = $this->extractTypographyFontFamily($systemTypography['lheading2'] ?? null);
        if ($headingFont !== null) {
            $this->setNestedValue($settings, 'typography.fonts.heading', $headingFont);
        }

        $bodyFont = $this->extractTypographyFontFamily($systemTypography['ltext1'] ?? null)
            ?? $this->extractTypographyFontFamily($systemTypography['ltext2'] ?? null);
        if ($bodyFont !== null) {
            $this->setNestedValue($settings, 'typography.fonts.body', $bodyFont);
        }

        $this->appendTypographyScale($settings, 'typography.heading.large', $systemTypography['lheading2'] ?? null);
        $this->appendTypographyScale($settings, 'typography.heading.medium', $systemTypography['lheading3'] ?? null);
        $this->appendTypographyScale($settings, 'typography.heading.small', $systemTypography['lheading5'] ?? null);
        $this->appendTypographyScale($settings, 'typography.text.standard', $systemTypography['ltext1'] ?? null);
        $this->appendTypographyScale($settings, 'typography.text.secondary', $systemTypography['ltext2'] ?? null);
        $this->appendTypographyScale($settings, 'typography.label', $systemTypography['llabel'] ?? null);

        $this->appendTypographyScale(
            $settings,
            'typography.responsive.heading.large',
            $systemTypography['lheading2'] ?? null,
            'tablet',
            false
        );
        $this->appendTypographyScale(
            $settings,
            'typography.responsive.heading.medium',
            $systemTypography['lheading3'] ?? null,
            'tablet',
            false
        );
        $this->mirrorResponsiveHeadingWeightsFromDesktop($settings, $systemTypography);

        $buttonTypography = $this->resolveButtonTypography($kit, $allSettings, $globalTypography);
        foreach (['size', 'weight', 'line_height', 'letter_spacing', 'text_transform'] as $key) {
            if (!array_key_exists($key, $buttonTypography)) {
                continue;
            }

            $this->setNestedValue($settings, 'typography.button.'.$key, $buttonTypography[$key]);
        }
    }

    private function appendTypographyScale(
        array &$settings,
        string $basePath,
        ?array $entry,
        string $device = 'desktop',
        bool $allowDeviceFallback = true
    ): void {
        if (!is_array($entry)) {
            return;
        }

        $fontSize = $this->getTypographyMeasurement($entry, 'font_size', $device, $allowDeviceFallback);
        $size = $this->normalizeTypographySize($fontSize, $basePath.'.size');
        if ($size !== null) {
            $this->setNestedValue($settings, $basePath.'.size', $size);
        }

        $weightRaw = $this->getTypographyScalar($entry, 'font_weight', $device, $allowDeviceFallback);
        $weight = $this->normalizeTypographyWeight($weightRaw);
        if ($weight !== null) {
            $this->setNestedValue($settings, $basePath.'.weight', $weight);
        }

        $lineHeightMeasurement = $this->getTypographyMeasurement($entry, 'line_height', $device, $allowDeviceFallback);
        $lineHeight = $this->normalizeTypographyLineHeight($lineHeightMeasurement, $fontSize, $basePath.'.line_height');
        if ($lineHeight !== null) {
            $this->setNestedValue($settings, $basePath.'.line_height', $lineHeight);
        }

        $letterSpacingMeasurement = $this->getTypographyMeasurement($entry, 'letter_spacing', $device, $allowDeviceFallback);
        $letterSpacing = $this->normalizeTypographyLetterSpacing($letterSpacingMeasurement, $basePath.'.letter_spacing');
        if ($letterSpacing !== null) {
            $this->setNestedValue($settings, $basePath.'.letter_spacing', $letterSpacing);
        }
    }

    private function mirrorResponsiveHeadingWeightsFromDesktop(array &$settings, array $systemTypography): void
    {
        $mapping = [
            'typography.responsive.heading.large.weight' => $systemTypography['lheading2'] ?? null,
            'typography.responsive.heading.medium.weight' => $systemTypography['lheading3'] ?? null,
        ];

        foreach ($mapping as $path => $entry) {
            if (!is_array($entry)) {
                continue;
            }

            $weight = $this->normalizeTypographyWeight($this->getTypographyScalar($entry, 'font_weight'));
            if ($weight === null) {
                continue;
            }

            $this->setNestedValue($settings, $path, $weight);
        }
    }

    private function resolveButtonTypography($kit, array $allSettings, array $globalTypography): array
    {
        $globalTypographyReference = $this->getGlobalValue($allSettings, 'design_button_typography_typography');
        $entry = $this->resolveGlobalTypographyEntry($globalTypography, $globalTypographyReference);
        if (is_array($entry)) {
            $resolved = [];
            $this->appendTypographyScale($resolved, 'button', $entry);
            $textTransform = $this->normalizeTypographyTextTransform(
                $this->getTypographyScalar($entry, 'text_transform')
            );
            if ($textTransform !== null) {
                $resolved['button']['text_transform'] = $textTransform;
            }

            return $resolved['button'] ?? [];
        }

        $buttonTypography = [];

        $fontSize = $this->getSliderMeasurement($kit, 'design_button_typography_font_size');
        $size = $this->normalizeTypographySize($fontSize, 'typography.button.size');
        if ($size !== null) {
            $buttonTypography['size'] = $size;
        }

        $weight = $this->normalizeTypographyWeight($kit->get_settings_for_display('design_button_typography_font_weight'));
        if ($weight !== null) {
            $buttonTypography['weight'] = $weight;
        }

        $lineHeight = $this->normalizeTypographyLineHeight(
            $this->getSliderMeasurement($kit, 'design_button_typography_line_height'),
            $fontSize,
            'typography.button.line_height'
        );
        if ($lineHeight !== null) {
            $buttonTypography['line_height'] = $lineHeight;
        }

        $letterSpacing = $this->normalizeTypographyLetterSpacing(
            $this->getSliderMeasurement($kit, 'design_button_typography_letter_spacing'),
            'typography.button.letter_spacing'
        );
        if ($letterSpacing !== null) {
            $buttonTypography['letter_spacing'] = $letterSpacing;
        }

        $textTransform = $this->normalizeTypographyTextTransform(
            $kit->get_settings_for_display('design_button_typography_text_transform')
        );
        if ($textTransform !== null) {
            $buttonTypography['text_transform'] = $textTransform;
        }

        return $buttonTypography;
    }

    private function appendSpacingSettings(array &$settings, $kit): void
    {
        $mapping = [
            'spacing.small' => ['mh_spacer_tiny', 'desktop'],
            'spacing.medium' => ['mh_spacer_small', 'desktop'],
            'spacing.large' => ['mh_spacer_medium', 'desktop'],
            'spacing.x_large' => ['mh_spacer_large', 'desktop'],
            'spacing.responsive.large' => ['mh_spacer_medium', 'tablet'],
            'spacing.responsive.x_large' => ['mh_spacer_large', 'tablet'],
        ];

        foreach ($mapping as $path => [$key, $device]) {
            $value = $this->getResponsiveNumberValue($kit, $key, $device);
            if ($value === null) {
                continue;
            }

            $this->setNestedValue($settings, $path, $value);
        }
    }

    private function appendComponentsSettings(array &$settings, $kit): void
    {
        $formControlHeight = $this->getResponsiveSliderPixelValue($kit, 'global_button_height');
        if ($formControlHeight !== null) {
            $this->setNestedValue($settings, 'components.form_control_height', $formControlHeight);
        }

        $buttonPadding = $this->getResponsiveDimensionPixelSideValue($kit, 'global_button_padding', 'left');
        if ($buttonPadding !== null) {
            $this->setNestedValue($settings, 'components.button_padding_x', $buttonPadding);
        }

        $inputPadding = $this->getResponsiveNumberValue($kit, 'mh_spacer_small');
        if ($inputPadding !== null) {
            $this->setNestedValue($settings, 'components.input_padding_x', $inputPadding);
        }
    }

    private function appendLayoutSettings(array &$settings, $kit): void
    {
        $layoutMapping = [
            'layout.inner_container_width' => ['container_width', 'desktop'],
            'layout.inner_container_width_tablet' => ['container_width', 'tablet'],
            'layout.inner_container_width_mobile' => ['container_width', 'mobile'],
        ];

        foreach ($layoutMapping as $path => [$key, $device]) {
            $value = $this->getResponsiveSliderPixelValue($kit, $key, $device);
            if ($value === null) {
                continue;
            }

            $this->setNestedValue($settings, $path, $value);
        }
    }

    private function appendEffectsSettings(array &$settings, $kit, array $allSettings, array $systemColors): void
    {
        $micro = $this->getClampedBorderRadiusValue($kit, 'design_border_radius');
        $default = $this->getClampedBorderRadiusValue($kit, 'design_large_border_radius');

        if ($micro !== null) {
            $this->setNestedValue($settings, 'base.border_radius_micro', $micro);
        }

        if ($default !== null) {
            $this->setNestedValue($settings, 'base.border_radius_default', $default);
        }

        if ($micro !== null && $default !== null && $default < $micro) {
            $this->setNestedValue($settings, 'base.border_radius_default', $micro);
        }

        $hoverStyle = trim((string) $kit->get_settings_for_display('myhome_listing_card_hover_effect_style'));
        if ($hoverStyle !== '') {
            $this->setNestedValue($settings, 'effects.card_hover', $hoverStyle === 'modern-lift');
        }

        $borderValue = $this->resolveColorControlValue($kit, $allSettings, 'myhome_listing_card_border_color', $systemColors);
        if ($borderValue === null || $borderValue === '') {
            return;
        }

        if ($this->isTransparentColor($borderValue)) {
            $this->setNestedValue($settings, 'effects.element_borders', false);

            return;
        }

        $borderHex = $this->normalizeAnyColorToHex($borderValue, $systemColors);
        $elementsBackground = $this->resolveColorById('lcolor5', $systemColors);

        if (
            $borderHex !== null
            && $elementsBackground !== null
            && strtoupper($borderHex) === strtoupper($elementsBackground)
        ) {
            $this->setNestedValue($settings, 'effects.element_borders', false);

            return;
        }

        $this->setNestedValue($settings, 'effects.element_borders', true);
    }

    private function resolveColorById(string $colorId, array $systemColors): ?string
    {
        if (isset($systemColors[$colorId])) {
            return $systemColors[$colorId];
        }

        if (!function_exists('tdf_app')) {
            return null;
        }

        $value = tdf_app($colorId);
        if (!is_string($value) || $value === '') {
            return null;
        }

        return $this->normalizeHexColor($value);
    }

    private function resolveSystemColors($kit): array
    {
        $settings = $kit->get_settings_for_display('system_colors');
        if (!is_array($settings)) {
            return [];
        }

        $colors = [];
        foreach ($settings as $setting) {
            $id = isset($setting['_id']) ? trim((string) $setting['_id']) : '';
            $color = isset($setting['color']) ? $this->normalizeHexColor((string) $setting['color']) : null;

            if ($id === '' || $color === null) {
                continue;
            }

            $colors[$id] = $color;
        }

        return $colors;
    }

    private function resolveSystemTypography($kit): array
    {
        $settings = $kit->get_settings_for_display('system_typography');
        if (!is_array($settings)) {
            return [];
        }

        $typography = [];
        foreach ($settings as $setting) {
            $id = isset($setting['_id']) ? trim((string) $setting['_id']) : '';
            if ($id === '') {
                continue;
            }

            $typography[$id] = $setting;
        }

        return $typography;
    }

    private function resolveGlobalTypography($kit): array
    {
        $items = $this->buildGlobalTypographyItems($kit);
        if (function_exists('apply_filters')) {
            $items = apply_filters('elementor/globals/typography/items', $items);
        }

        if (!is_array($items)) {
            return [];
        }

        $typography = [];
        foreach ($items as $itemKey => $item) {
            if (!is_array($item)) {
                continue;
            }

            $id = isset($item['id']) ? trim((string) $item['id']) : trim((string) $itemKey);
            $value = $item['value'] ?? null;

            if ($id === '' || !is_array($value)) {
                continue;
            }

            $typography[$id] = $value;
        }

        return $typography;
    }

    private function buildGlobalTypographyItems($kit): array
    {
        $systemItems = $this->getRawKitTypographyItems($kit, 'system_typography');
        if ($systemItems === []) {
            $controls = $kit->get_controls('system_typography');
            if (isset($controls['default']) && is_array($controls['default'])) {
                $systemItems = $controls['default'];
            }
        }

        $customItems = $this->getRawKitTypographyItems($kit, 'custom_typography');

        return $this->normalizeGlobalTypographyItems(array_merge($systemItems, $customItems));
    }

    private function getRawKitTypographyItems($kit, string $key): array
    {
        if (method_exists($kit, 'get_data')) {
            $settings = $kit->get_data('settings');
            if (is_array($settings) && isset($settings[$key]) && is_array($settings[$key])) {
                return $settings[$key];
            }
        }

        $settings = $kit->get_settings($key);
        if (!is_array($settings)) {
            return [];
        }

        return $settings;
    }

    private function normalizeGlobalTypographyItems(array $items): array
    {
        $normalizedItems = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $id = isset($item['_id']) ? trim((string) $item['_id']) : '';
            if ($id === '') {
                continue;
            }

            foreach (array_keys($item) as $settingKey) {
                $normalizedKey = str_replace('styles_', '', $settingKey, $count);
                if ($count === 0) {
                    continue;
                }

                $item[$normalizedKey] = $item[$settingKey];
                unset($item[$settingKey]);
            }

            $title = isset($item['title']) ? sanitize_text_field((string) $item['title']) : '';
            unset($item['_id'], $item['title']);

            $normalizedItems[$id] = [
                'id' => $id,
                'title' => $title,
                'value' => $item,
            ];
        }

        return $normalizedItems;
    }

    private function resolveGlobalTypographyEntry(array $globalTypography, string $referenceOrId): ?array
    {
        $globalTypographyId = $this->extractGlobalTypographyId($referenceOrId);
        if ($globalTypographyId === '') {
            $globalTypographyId = trim($referenceOrId);
        }

        if ($globalTypographyId === '' || !isset($globalTypography[$globalTypographyId])) {
            return null;
        }

        $entry = $globalTypography[$globalTypographyId];
        if (!is_array($entry)) {
            return null;
        }

        return $entry;
    }

    private function extractTypographyFontFamily(?array $entry): ?string
    {
        if (!is_array($entry)) {
            return null;
        }

        $fontFamily = trim((string) ($entry['typography_font_family'] ?? ''));

        return $fontFamily !== '' ? $fontFamily : null;
    }

    private function getTypographyMeasurement(
        array $entry,
        string $field,
        string $device = 'desktop',
        bool $allowDeviceFallback = true
    ): ?array {
        $value = $this->getTypographyFieldValue($entry, $field, $device, $allowDeviceFallback);

        return $this->normalizeMeasurement($value);
    }

    private function getTypographyScalar(
        array $entry,
        string $field,
        string $device = 'desktop',
        bool $allowDeviceFallback = true
    ): mixed {
        return $this->getTypographyFieldValue($entry, $field, $device, $allowDeviceFallback);
    }

    private function getTypographyFieldValue(
        array $entry,
        string $field,
        string $device = 'desktop',
        bool $allowDeviceFallback = true
    ): mixed {
        $baseKey = 'typography_'.$field;
        if ($device === 'desktop') {
            return $entry[$baseKey] ?? null;
        }

        $deviceKey = $baseKey.'_'.$device;
        if (array_key_exists($deviceKey, $entry)) {
            return $entry[$deviceKey];
        }

        return $allowDeviceFallback ? ($entry[$baseKey] ?? null) : null;
    }

    private function normalizeTypographySize(?array $measurement, string $context = 'typography.size'): ?int
    {
        if ($measurement === null || $measurement['value'] === null) {
            return null;
        }

        if ($measurement['unit'] !== '' && $measurement['unit'] !== 'px') {
            $this->logUnsupportedUnit($context, $measurement['unit'], ['px']);

            return null;
        }

        return (int) round($measurement['value']);
    }

    private function normalizeTypographyWeight(mixed $value): ?int
    {
        if (is_numeric($value)) {
            return (int) round((float) $value);
        }

        $normalized = strtolower(trim((string) $value));
        if ($normalized === 'normal') {
            return 400;
        }

        if ($normalized === 'bold') {
            return 700;
        }

        return null;
    }

    private function normalizeTypographyLineHeight(
        ?array $lineHeight,
        ?array $fontSize,
        string $context = 'typography.line_height'
    ): ?float
    {
        if ($lineHeight === null || $lineHeight['value'] === null) {
            return null;
        }

        if ($lineHeight['unit'] === 'px') {
            if (
                $fontSize === null
                || $fontSize['value'] === null
                || ($fontSize['unit'] !== '' && $fontSize['unit'] !== 'px')
                || $fontSize['value'] <= 0
            ) {
                return null;
            }

            return round($lineHeight['value'] / $fontSize['value'], 3);
        }

        if (in_array($lineHeight['unit'], ['', 'em', 'rem', 'lh', 'rlh'], true)) {
            return round($lineHeight['value'], 3);
        }

        $this->logUnsupportedUnit($context, $lineHeight['unit'], ['px', 'em', 'rem', 'lh', 'rlh']);

        return null;
    }

    private function normalizeTypographyLetterSpacing(
        ?array $measurement,
        string $context = 'typography.letter_spacing'
    ): ?float
    {
        if ($measurement === null || $measurement['value'] === null) {
            return null;
        }

        if ($measurement['unit'] !== '' && $measurement['unit'] !== 'px') {
            $this->logUnsupportedUnit($context, $measurement['unit'], ['px']);

            return null;
        }

        return round($measurement['value'], 3);
    }

    private function normalizeTypographyTextTransform(mixed $value): ?string
    {
        $normalized = strtolower(trim((string) $value));
        if ($normalized === '') {
            return null;
        }

        if ($normalized === 'normal') {
            return 'none';
        }

        if (!in_array($normalized, ['none', 'uppercase', 'lowercase', 'capitalize'], true)) {
            return null;
        }

        return $normalized;
    }

    private function normalizeMeasurement(mixed $value): ?array
    {
        if (is_array($value)) {
            $raw = $value['size'] ?? null;
            if ($raw === '' || $raw === null || !is_numeric($raw)) {
                return null;
            }

            return [
                'value' => (float) $raw,
                'unit' => strtolower(trim((string) ($value['unit'] ?? ''))),
            ];
        }

        if (is_numeric($value)) {
            return [
                'value' => (float) $value,
                'unit' => '',
            ];
        }

        return null;
    }

    private function getResponsiveNumberValue($kit, string $key, string $device = 'desktop'): ?int
    {
        $value = $kit->get_settings_for_display($this->responsiveKey($key, $device));
        if (!is_numeric($value)) {
            return null;
        }

        return (int) round((float) $value);
    }

    private function getResponsiveSliderPixelValue($kit, string $key, string $device = 'desktop'): ?int
    {
        $measurement = $this->normalizeMeasurement($kit->get_settings_for_display($this->responsiveKey($key, $device)));
        if ($measurement === null || $measurement['value'] === null) {
            return null;
        }

        if ($measurement['unit'] !== '' && $measurement['unit'] !== 'px') {
            $this->logUnsupportedUnit('responsive.'.$key.'.'.$device, $measurement['unit'], ['px']);

            return null;
        }

        return (int) round($measurement['value']);
    }

    private function getSliderMeasurement($kit, string $key, string $device = 'desktop'): ?array
    {
        return $this->normalizeMeasurement($kit->get_settings_for_display($this->responsiveKey($key, $device)));
    }

    private function getResponsiveDimensionPixelSideValue(
        $kit,
        string $key,
        string $side,
        string $device = 'desktop'
    ): ?int {
        $value = $kit->get_settings_for_display($this->responsiveKey($key, $device));
        if (!is_array($value)) {
            return null;
        }

        $unit = strtolower(trim((string) ($value['unit'] ?? '')));
        if ($unit !== '' && $unit !== 'px') {
            $this->logUnsupportedUnit('responsive.'.$key.'.'.$device.'.'.$side, $unit, ['px']);

            return null;
        }

        $sideValue = $value[$side] ?? null;
        if (!is_numeric($sideValue)) {
            return null;
        }

        return (int) round((float) $sideValue);
    }

    private function getClampedBorderRadiusValue($kit, string $key): ?int
    {
        $value = $kit->get_settings_for_display($key);
        if (!is_numeric($value)) {
            return null;
        }

        return (int) max(
            self::BORDER_RADIUS_MIN,
            min(self::BORDER_RADIUS_MAX, round((float) $value))
        );
    }

    private function resolveColorControlValue($kit, array $allSettings, string $controlKey, array $systemColors): ?string
    {
        $value = trim((string) $kit->get_settings_for_display($controlKey));
        if ($value !== '') {
            return $value;
        }

        $globalReference = $this->getGlobalValue($allSettings, $controlKey);
        $globalColorId = $this->extractGlobalColorId($globalReference);
        if ($globalColorId === '') {
            return null;
        }

        $resolvedColor = $this->resolveColorById($globalColorId, $systemColors);
        if ($resolvedColor !== null) {
            return $resolvedColor;
        }

        return 'var(--e-global-color-'.$globalColorId.')';
    }

    private function getGlobalValue(array $allSettings, string $key): string
    {
        if (!isset($allSettings['__globals__']) || !is_array($allSettings['__globals__'])) {
            return '';
        }

        $value = $allSettings['__globals__'][$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    private function extractGlobalColorId(string $globalReference): string
    {
        if (preg_match('/^globals\/colors\?id=([^&]+)$/', $globalReference, $matches) !== 1) {
            return '';
        }

        return trim((string) $matches[1]);
    }

    private function extractGlobalTypographyId(string $globalReference): string
    {
        if (preg_match('/^globals\/typography\?id=([^&]+)$/', $globalReference, $matches) !== 1) {
            return '';
        }

        return trim((string) $matches[1]);
    }

    private function normalizeHexColor(string $color): ?string
    {
        $normalized = strtoupper(trim($color));
        if (preg_match('/^#(?:[0-9A-F]{3}){1,2}$/', $normalized) !== 1) {
            return null;
        }

        return $normalized;
    }

    private function normalizeAnyColorToHex(string $color, array $systemColors): ?string
    {
        $hexColor = $this->normalizeHexColor($color);
        if ($hexColor !== null) {
            return $hexColor;
        }

        if (preg_match('/^var\(--e-global-color-([^)]+)\)$/', trim($color), $matches) === 1) {
            return $this->resolveColorById(trim((string) $matches[1]), $systemColors);
        }

        if (
            preg_match(
                '/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})(?:\s*,\s*([01]?(?:\.\d+)?)\s*)?\)$/i',
                trim($color),
                $matches
            ) === 1
        ) {
            $r = max(0, min(255, (int) $matches[1]));
            $g = max(0, min(255, (int) $matches[2]));
            $b = max(0, min(255, (int) $matches[3]));
            $alpha = isset($matches[4]) ? (float) $matches[4] : 1.0;

            if ($alpha <= 0.0) {
                return null;
            }

            return sprintf('#%02X%02X%02X', $r, $g, $b);
        }

        return null;
    }

    private function isTransparentColor(string $color): bool
    {
        $normalized = strtolower(trim($color));
        if ($normalized === '' || $normalized === 'transparent') {
            return true;
        }

        if (preg_match('/^rgba\((.+),\s*([01]?(?:\.\d+)?)\)$/i', $normalized, $matches) === 1) {
            return (float) $matches[2] <= 0.0;
        }

        if (preg_match('/^#[0-9a-f]{4}$/i', $normalized) === 1) {
            return strtolower($normalized[4]) === '0';
        }

        if (preg_match('/^#[0-9a-f]{8}$/i', $normalized) === 1) {
            return substr($normalized, -2) === '00';
        }

        return false;
    }

    private function enforceHeaderContrastInvariant(array &$settings): void
    {
        $headerBackground = $this->normalizeHexColor((string) $this->getNestedValue($settings, 'colors.header_bg'));
        if ($headerBackground === null || ! $this->isDarkHeaderBackground($headerBackground)) {
            return;
        }

        foreach (self::HEADER_PRESET_COLORS as $key => $presetColor) {
            $currentColor = $this->normalizeHexColor((string) $this->getNestedValue($settings, 'colors.'.$key));
            $resolvedColor = $this->resolveAccessibleHeaderColor($currentColor, $headerBackground, $presetColor);

            $this->setNestedValue($settings, 'colors.'.$key, $resolvedColor);
        }
    }

    private function resolveAccessibleHeaderColor(?string $currentColor, string $backgroundColor, string $presetColor): string
    {
        if (
            $currentColor !== null
            && $this->contrastRatio($currentColor, $backgroundColor) >= self::MIN_TEXT_CONTRAST_RATIO
        ) {
            return $currentColor;
        }

        if ($this->contrastRatio($presetColor, $backgroundColor) >= self::MIN_TEXT_CONTRAST_RATIO) {
            return $presetColor;
        }

        return self::WHITE;
    }

    private function isDarkHeaderBackground(string $backgroundColor): bool
    {
        return $this->relativeLuminance($backgroundColor) < self::DARK_HEADER_LUMINANCE_THRESHOLD;
    }

    private function contrastRatio(string $foregroundColor, string $backgroundColor): float
    {
        $foregroundLuminance = $this->relativeLuminance($foregroundColor);
        $backgroundLuminance = $this->relativeLuminance($backgroundColor);

        $lighter = max($foregroundLuminance, $backgroundLuminance);
        $darker = min($foregroundLuminance, $backgroundLuminance);

        return ($lighter + 0.05) / ($darker + 0.05);
    }

    private function relativeLuminance(string $color): float
    {
        $normalizedColor = $this->normalizeHexColor($color);
        if ($normalizedColor === null) {
            return 0.0;
        }

        $hex = substr($normalizedColor, 1);
        $red = hexdec(substr($hex, 0, 2));
        $green = hexdec(substr($hex, 2, 2));
        $blue = hexdec(substr($hex, 4, 2));

        return (0.2126 * $this->linearizeRgbChannel($red))
            + (0.7152 * $this->linearizeRgbChannel($green))
            + (0.0722 * $this->linearizeRgbChannel($blue));
    }

    private function linearizeRgbChannel(int $channel): float
    {
        $value = $channel / 255;

        if ($value <= 0.03928) {
            return $value / 12.92;
        }

        return (($value + 0.055) / 1.055) ** 2.4;
    }

    private function logUnsupportedUnit(string $context, string $unit, array $supportedUnits): void
    {
        $normalizedUnit = strtolower(trim($unit));
        if ($normalizedUnit === '') {
            return;
        }

        if (!defined('WP_DEBUG') || !WP_DEBUG) {
            return;
        }

        error_log(
            sprintf(
                '[myhome][idxplugin] Skipping "%s" due to unsupported unit "%s" (supported: %s).',
                $context,
                $normalizedUnit,
                implode(', ', $supportedUnits)
            )
        );
    }

    private function responsiveKey(string $baseKey, string $device): string
    {
        if ($device === 'desktop') {
            return $baseKey;
        }

        return $baseKey.'_'.$device;
    }

    private function setNestedValue(array &$target, string $path, mixed $value): void
    {
        $keys = explode('.', $path);
        $cursor = &$target;

        foreach ($keys as $key) {
            if (!isset($cursor[$key]) || !is_array($cursor[$key])) {
                $cursor[$key] = [];
            }

            $cursor = &$cursor[$key];
        }

        $cursor = $value;
    }

    private function getNestedValue(array $source, string $path): mixed
    {
        $keys = explode('.', $path);
        $cursor = $source;

        foreach ($keys as $key) {
            if (!is_array($cursor) || !array_key_exists($key, $cursor)) {
                return null;
            }

            $cursor = $cursor[$key];
        }

        return $cursor;
    }

    private function resolveElementorKit()
    {
        if (function_exists('tdf_current_kit')) {
            $kit = tdf_current_kit();
            if ($kit) {
                return $kit;
            }
        }

        if (class_exists(Plugin::class)) {
            return Plugin::instance()->kits_manager->get_active_kit();
        }

        return null;
    }
}
