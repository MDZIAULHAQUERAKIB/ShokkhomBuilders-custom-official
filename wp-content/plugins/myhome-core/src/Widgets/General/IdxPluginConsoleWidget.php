<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Plugin;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginConnectionStore;
use Tangibledesign\MyHome\Integrations\IdxPlugin\IdxPluginWidgetCatalog;

class IdxPluginConsoleWidget extends BaseGeneralWidget
{
    private const SETUP_GUIDE_URL = 'https://support-myhome.tangiblewp.com/support/solutions/articles/101000555172-getting-started-with-idx-mls-using-idx-plugin-and-idx-broker';

    private ?array $resolvedSelection = null;

    public function getKey(): string
    {
        return 'idxplugin-console';
    }

    public function getName(): string
    {
        return esc_html__('IDX Plugin Widget', 'myhome-core');
    }

    public function get_icon(): string
    {
        return 'myhome-idx-plugin-widget-icon';
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $catalog = $this->catalog()->getCatalog();
        $typeOptions = $this->buildTypeOptions($catalog);

        if (!$this->store()->isConnected()) {
            $this->add_control(
                'idxplugin_connection_notice',
                [
                    'type' => Controls_Manager::RAW_HTML,
                    'raw' => $this->getSidebarConnectionRequiredMessageHtml(),
                    'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
                ]
            );

            $this->add_control(
                'idxplugin_connection_notice_button',
                [
                    'type' => Controls_Manager::RAW_HTML,
                    'raw' => $this->getSidebarConnectionRequiredButtonHtml(),
                    'content_classes' => 'myhome-idxplugin-connection-notice-button',
                ]
            );
        }

        if (empty($typeOptions)) {
            $typeOptions = [
                '' => esc_html__('No widget types available', 'myhome-core'),
            ];
        }

        $this->add_control(
            'widget_type',
            [
                'label' => esc_html__('Widget Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $typeOptions,
                'default' => (string) array_key_first($typeOptions),
                'label_block' => true,
            ]
        );

        foreach ($typeOptions as $typeValue => $typeLabel) {
            if ($typeValue === '') {
                continue;
            }

            $this->addTypeWidgetControl($typeValue, (string) $typeLabel, $catalog['widgets']);
        }

        $this->add_control(
            'idxplugin_auto_select_info',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => esc_html__(
                    'When a specific widget is missing or unavailable, the newest widget from the selected type is used automatically.',
                    'myhome-core'
                ),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
            ]
        );

        foreach (array_keys($typeOptions) as $typeValue) {
            if ($typeValue === '') {
                continue;
            }

            $this->addTypeEditWidgetButtonControl($typeValue, $catalog['widgets']);
        }

        $this->endControlsSection();
    }

    public function getResolvedEmbedCode(): string
    {
        $resolvedSelection = $this->getResolvedSelection();

        return isset($resolvedSelection['embed_code']) ? (string) $resolvedSelection['embed_code'] : '';
    }

    public function shouldRenderEditorPlaceholder(): bool
    {
        return $this->isElementorEditorMode();
    }

    public function getEditorPlaceholderData(): array
    {
        $widgetType = $this->getSelectedWidgetType();
        $selectedWidgetId = $this->getSelectedWidgetId($widgetType);
        $catalog = $this->catalog()->getCatalog();
        $typeOptions = $this->buildTypeOptions($catalog);
        $resolvedSelection = $this->getResolvedSelection();
        $variant = $this->resolveEditorPreviewVariant((string) ($resolvedSelection['reason'] ?? ''));

        return [
            'variant' => $variant,
            'type_label' => $this->resolveSelectedTypeLabel($widgetType, $typeOptions),
            'widget_label' => $this->resolveSelectedWidgetLabel($widgetType, $selectedWidgetId, $catalog['widgets'] ?? []),
            'primary_message' => esc_html__(
                'Your widget will appear here when you view the published page.',
                'myhome-core'
            ),
            'secondary_message' => esc_html__(
                'It doesn\'t load inside the editor.',
                'myhome-core'
            ),
            'status_note' => $this->resolveEditorPreviewStatusNote($variant),
        ];
    }

    public function shouldShowDiagnosticPlaceholder(): bool
    {
        return is_admin() || $this->isElementorEditorMode();
    }

    public function getDiagnosticMessage(): string
    {
        $resolvedSelection = $this->getResolvedSelection();
        $reason = isset($resolvedSelection['reason']) ? (string) $resolvedSelection['reason'] : '';

        if ($reason === 'no_connection') {
            return esc_html__('This widget requires an active IDX Plugin connection.', 'myhome-core');
        }

        if ($reason === 'no_type_selected') {
            return esc_html__('Select a widget type in Elementor settings.', 'myhome-core');
        }

        if ($reason === 'api_error') {
            return esc_html__(
                'Unable to fetch widgets from idxplugin Console. Reconnect the integration or refresh connection status.',
                'myhome-core'
            );
        }

        if ($reason === 'no_widgets_for_type') {
            return esc_html__(
                'No widgets are available for the selected type in idxplugin Console.',
                'myhome-core'
            );
        }

        return esc_html__('Unable to resolve an IDXPlugin widget for rendering.', 'myhome-core');
    }

    private function getSidebarConnectionRequiredMessageHtml(): string
    {
        return sprintf(
            __(
                'This widget requires an active IDX Plugin connection. Follow our %1$squick setup guide%2$s to connect and start displaying live MLS listings.',
                'myhome-core'
            ),
            '<a href="' . esc_url(self::SETUP_GUIDE_URL) . '" target="_blank" rel="noopener noreferrer">',
            '</a>'
        );
    }

    private function getSidebarConnectionRequiredButtonHtml(): string
    {
        return sprintf(
            '<a class="elementor-button elementor-button-default" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
            esc_url(self::SETUP_GUIDE_URL),
            esc_html__('IDX Plugin Setup Guide', 'myhome-core')
        );
    }

    private function addTypeWidgetControl(string $typeValue, string $typeLabel, array $widgets): void
    {
        $controlKey = $this->widgetSelectControlKey($typeValue);
        $options = $this->buildWidgetOptions($widgets, $typeValue);

        $this->add_control(
            $controlKey,
            [
                'label' => sprintf(
                    esc_html__('%s Widget', 'myhome-core'),
                    $typeLabel
                ),
                'type' => Controls_Manager::SELECT,
                'options' => $options,
                'default' => '',
                'label_block' => true,
                'condition' => [
                    'widget_type' => $typeValue,
                ],
            ]
        );
    }

    private function addTypeEditWidgetButtonControl(string $typeValue, array $widgets): void
    {
        $widgetEditUrls = $this->buildWidgetEditUrls($widgets, $typeValue);

        if (empty($widgetEditUrls)) {
            return;
        }

        $this->add_control(
            $this->widgetEditButtonControlKey($typeValue),
            [
                'type' => Controls_Manager::BUTTON,
                'label' => esc_html__('Edit Widget in IDX Plugin', 'myhome-core'),
                'text' => esc_html__('Edit Widget in IDX Plugin', 'myhome-core'),
                'show_label' => false,
                'event' => 'myhome:idxplugin:open-widget-editor',
                'button_type' => 'default',
                'separator' => 'before',
                'condition' => [
                    'widget_type' => $typeValue,
                ],
                'select_control_key' => $this->widgetSelectControlKey($typeValue),
                'widget_edit_urls' => $widgetEditUrls,
                'auto_edit_url' => $this->resolveAutoEditUrl($widgets, $typeValue),
            ]
        );
    }

    private function buildTypeOptions(array $catalog): array
    {
        $options = [];
        $types = isset($catalog['types']) && is_array($catalog['types']) ? $catalog['types'] : [];

        foreach ($types as $type) {
            if (!is_array($type)) {
                continue;
            }

            $value = isset($type['value']) ? trim((string) $type['value']) : '';
            $label = isset($type['label']) ? trim((string) $type['label']) : '';

            if ($value === '' || $label === '') {
                continue;
            }

            $options[$value] = $label;
        }

        $widgets = isset($catalog['widgets']) && is_array($catalog['widgets']) ? $catalog['widgets'] : [];

        foreach ($widgets as $widget) {
            if (!is_array($widget)) {
                continue;
            }

            $type = isset($widget['type']) ? trim((string) $widget['type']) : '';
            $typeLabel = isset($widget['type_label']) ? trim((string) $widget['type_label']) : '';

            if ($type === '' || isset($options[$type])) {
                continue;
            }

            $options[$type] = $typeLabel !== '' ? $typeLabel : $type;
        }

        return $options;
    }

    private function buildWidgetOptions(array $widgets, string $type): array
    {
        $options = [
            '' => esc_html__('Auto (Newest from Type)', 'myhome-core'),
        ];

        foreach ($widgets as $widget) {
            if (!is_array($widget)) {
                continue;
            }

            if ((string) ($widget['type'] ?? '') !== $type) {
                continue;
            }

            $widgetId = isset($widget['id']) ? (string) $widget['id'] : '';
            $widgetName = isset($widget['name']) ? trim((string) $widget['name']) : '';

            if ($widgetId === '' || $widgetName === '') {
                continue;
            }

            $options[$widgetId] = $widgetName.' (#'.$widgetId.')';
        }

        return $options;
    }

    private function buildWidgetEditUrls(array $widgets, string $type): array
    {
        $urls = [];

        foreach ($widgets as $widget) {
            if (!is_array($widget)) {
                continue;
            }

            if ((string) ($widget['type'] ?? '') !== $type) {
                continue;
            }

            $widgetId = isset($widget['id']) ? (string) $widget['id'] : '';
            $editUrl = isset($widget['edit_url']) ? trim((string) $widget['edit_url']) : '';

            if ($widgetId === '' || !$this->isAbsoluteUrl($editUrl)) {
                continue;
            }

            $urls[$widgetId] = $editUrl;
        }

        return $urls;
    }

    private function resolveAutoEditUrl(array $widgets, string $type): string
    {
        foreach ($widgets as $widget) {
            if (!is_array($widget)) {
                continue;
            }

            if ((string) ($widget['type'] ?? '') !== $type) {
                continue;
            }

            $editUrl = isset($widget['edit_url']) ? trim((string) $widget['edit_url']) : '';

            if ($this->isAbsoluteUrl($editUrl)) {
                return $editUrl;
            }
        }

        return '';
    }

    private function getResolvedSelection(): array
    {
        if (is_array($this->resolvedSelection)) {
            return $this->resolvedSelection;
        }

        $widgetType = $this->getSelectedWidgetType();
        $selectedWidgetId = $this->getSelectedWidgetId($widgetType);

        $this->resolvedSelection = $this->catalog()->resolveWidgetEmbed($widgetType, $selectedWidgetId);

        return $this->resolvedSelection;
    }

    private function getSelectedWidgetType(): string
    {
        return trim((string) $this->get_settings_for_display('widget_type'));
    }

    private function getSelectedWidgetId(string $widgetType): string
    {
        if ($widgetType === '') {
            return '';
        }

        return trim((string) $this->get_settings_for_display($this->widgetSelectControlKey($widgetType)));
    }

    private function resolveSelectedTypeLabel(string $widgetType, array $typeOptions): string
    {
        if ($widgetType !== '' && isset($typeOptions[$widgetType])) {
            return (string) $typeOptions[$widgetType];
        }

        if ($widgetType !== '') {
            return $widgetType;
        }

        return esc_html__('No type selected', 'myhome-core');
    }

    private function resolveSelectedWidgetLabel(string $widgetType, string $selectedWidgetId, array $widgets): string
    {
        if ($selectedWidgetId === '' || $selectedWidgetId === 'auto') {
            return esc_html__('Auto (Newest from Type)', 'myhome-core');
        }

        foreach ($widgets as $widget) {
            if (!is_array($widget)) {
                continue;
            }

            if ((string) ($widget['type'] ?? '') !== $widgetType) {
                continue;
            }

            if ((string) ($widget['id'] ?? '') !== $selectedWidgetId) {
                continue;
            }

            $widgetName = trim((string) ($widget['name'] ?? ''));
            if ($widgetName === '') {
                break;
            }

            return $widgetName . ' (#' . $selectedWidgetId . ')';
        }

        return esc_html__('Selected widget unavailable', 'myhome-core');
    }

    private function resolveEditorPreviewVariant(string $reason): string
    {
        return match ($reason) {
            'resolved_selected', 'resolved_fallback' => 'ready',
            'no_connection' => 'no_connection',
            'no_type_selected' => 'no_type_selected',
            'api_error' => 'api_error',
            'no_widgets_for_type' => 'no_widgets_for_type',
            default => 'unresolved',
        };
    }

    private function resolveEditorPreviewStatusNote(string $variant): string
    {
        return match ($variant) {
            'no_connection' => esc_html__(
                'Connect IDX Plugin to display a live widget on the published page.',
                'myhome-core'
            ),
            'no_type_selected' => esc_html__(
                'Select a widget type in Elementor settings.',
                'myhome-core'
            ),
            'api_error' => esc_html__(
                'Unable to load widgets from IDX Plugin right now.',
                'myhome-core'
            ),
            'no_widgets_for_type' => esc_html__(
                'No widgets are available for the selected type.',
                'myhome-core'
            ),
            'unresolved' => esc_html__(
                'Unable to resolve this IDX widget right now.',
                'myhome-core'
            ),
            default => '',
        };
    }

    private function widgetSelectControlKey(string $widgetType): string
    {
        $safeType = strtolower($widgetType);
        $safeType = preg_replace('/[^a-z0-9_]/', '_', $safeType);

        if (!is_string($safeType) || $safeType === '') {
            $safeType = 'generic';
        }

        return 'idxplugin_widget_'.$safeType;
    }

    private function widgetEditButtonControlKey(string $widgetType): string
    {
        $safeType = strtolower($widgetType);
        $safeType = preg_replace('/[^a-z0-9_]/', '_', $safeType);

        if (!is_string($safeType) || $safeType === '') {
            $safeType = 'generic';
        }

        return 'idxplugin_widget_edit_button_'.$safeType;
    }

    private function isAbsoluteUrl(string $url): bool
    {
        return $url !== '' && preg_match('#^https?://#i', $url) === 1;
    }

    private function isElementorEditorMode(): bool
    {
        if (!class_exists(Plugin::class)) {
            return false;
        }

        try {
            return Plugin::instance()->editor->is_edit_mode();
        } catch (\Throwable $exception) {
            return false;
        }
    }

    private function catalog(): IdxPluginWidgetCatalog
    {
        return new IdxPluginWidgetCatalog();
    }

    private function store(): IdxPluginConnectionStore
    {
        return new IdxPluginConnectionStore();
    }
}
