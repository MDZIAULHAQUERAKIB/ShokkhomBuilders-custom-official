<?php

namespace Tangibledesign\Framework\Providers;

use Elementor\Plugin;
use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Factories\TemplateFactory;
use Tangibledesign\Framework\Models\Template\Helpers\HasLayoutInterface;
use Tangibledesign\Framework\Models\Template\LayoutTemplate;
use Tangibledesign\Framework\Models\Template\Template;

class TemplateLoaderServiceProvider extends ServiceProvider
{
    /**
     * @var int[]
     */
    private array $preparedTemplates = [];

    public function initiation(): void
    {
        $this->container['current_template'] = function () {
            return $this->getTemplate();
        };
    }

    public function afterInitiation(): void
    {
        add_filter('body_class', static function ($classes) {
            $template = tdf_app('current_template');
            if (!$template instanceof Template) {
                return $classes;
            }

            if ($template->hasTransparentMenu()) {
                $classes[] = tdf_prefix() . '-menu-transparent';
            }

            if ($template->hasStickyMenu() && !in_array(tdf_prefix() . '-menu-sticky', $classes, true)) {
                $classes[] = tdf_prefix() . '-menu-sticky';
            }

            if ($template->hasStretchMenu()) {
                $classes[] = tdf_prefix() . '-menu-stretch';
            }

            return $classes;
        });

        add_action(tdf_prefix() . '/templates/prepareCss', [$this, 'prepareCss']);
        add_action(tdf_prefix() . '/templates/render', [$this, 'render']);
    }

    public function prepareCss(): void
    {
        if (!class_exists(Plugin::class)) {
            return;
        }

        $template = tdf_app('current_template');
        if (!$template instanceof Template) {
            return;
        }

        if ($template instanceof HasLayoutInterface) {
            $layout = $template->getLayout();
            if ($layout instanceof LayoutTemplate) {
                $this->prepareTemplateAssets($layout);
            }
        }

        $this->prepareTemplateAssets($template);
    }

    public function render(): void
    {
        $template = tdf_app('current_template');
        if (!$template) {
            the_content();
            return;
        }

        if (!$template instanceof HasLayoutInterface) {
            $template->display();
            return;
        }

        $layout = $template->getLayout();
        if (!$layout) {
            $template->display();
            return;
        }

        $layout->display();
    }

    private function prepareTemplateAssets(Template $template): void
    {
        $templateId = $template->getId();

        if (in_array($templateId, $this->preparedTemplates, true)) {
            return;
        }

        $this->preparedTemplates[] = $templateId;

        $document = Plugin::instance()->documents->get($templateId);

        if (!$document || !$document->is_built_with_elementor()) {
            return;
        }

        // Elementor (with DOM optimization) loads some widget CSS conditionally.
        // We need those styles before wp_head for custom templates/layouts.
        $pageAssets = $document->get_meta('_elementor_page_assets');
        if (is_array($pageAssets)) {
            $styles = $pageAssets['styles'] ?? [];
            if (is_array($styles)) {
                foreach ($styles as $styleHandle) {
                    wp_enqueue_style($styleHandle);
                }
            }
            return;
        }

        // First load after saving can have empty page assets meta.
        // Enqueue only the minimal conditional styles we can safely detect early.
        $elements = $document->get_elements_data();
        if (!is_array($elements)) {
            return;
        }

        if ($this->elementsUseShapeDividers($elements)) {
            wp_enqueue_style('e-shapes');
        }

        if ($this->elementsUseDividerWidget($elements)) {
            wp_enqueue_style('widget-divider');
        }
    }

    private function elementsUseShapeDividers(array $elements): bool
    {
        $stack = $elements;

        while (!empty($stack)) {
            $element = array_pop($stack);

            if (!empty($element['settings']) && is_array($element['settings'])) {
                $settings = $element['settings'];
                if (
                    (!empty($settings['shape_divider_top']) && $settings['shape_divider_top'] !== '') ||
                    (!empty($settings['shape_divider_bottom']) && $settings['shape_divider_bottom'] !== '')
                ) {
                    return true;
                }
            }

            if (!empty($element['elements']) && is_array($element['elements'])) {
                foreach ($element['elements'] as $child) {
                    $stack[] = $child;
                }
            }
        }

        return false;
    }

    private function elementsUseDividerWidget(array $elements): bool
    {
        $stack = $elements;

        while (!empty($stack)) {
            $element = array_pop($stack);

            if (
                isset($element['elType'], $element['widgetType'])
                && $element['elType'] === 'widget'
                && $element['widgetType'] === 'divider'
            ) {
                return true;
            }

            if (!empty($element['elements']) && is_array($element['elements'])) {
                foreach ($element['elements'] as $child) {
                    $stack[] = $child;
                }
            }
        }

        return false;
    }

    /**
     * @return Template|false
     */
    private function getTemplate()
    {
        if (is_page() || is_404()) {
            return $this->getPageLayout();
        }

        $templateType = tdf_template_type_factory()->getCurrent();
        if (!$templateType) {
            return false;
        }

        if (!is_singular(tdf_prefix() . '_template')) {
            $templateType->prepare();
        }

        if (!is_singular(tdf_prefix() . '_template')) {
            return $templateType->getDefaultTemplate();
        }

        global $post;
        return TemplateFactory::make()->create($post);
    }

    /**
     * @return LayoutTemplate|false
     */
    private function getPageLayout()
    {
        global $post;

        if (is_404()) {
            $id = tdf_settings()->getErrorPageId();
            $post = get_post($id);
        }

        if (!$post) {
            return false;
        }

        $document = Plugin::instance()->documents->get($post->ID);
        $layoutId = (int)$document->get_settings('tdf_layout');

        if (empty($layoutId)) {
            return tdf_app('default_layout') ?? false;
        }

        $layout = tdf_template_factory()->create($layoutId);
        if (!$layout instanceof LayoutTemplate) {
            return false;
        }

        return $layout;
    }
}
