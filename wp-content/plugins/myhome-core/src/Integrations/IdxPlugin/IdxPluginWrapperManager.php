<?php

namespace Tangibledesign\MyHome\Integrations\IdxPlugin;

use Elementor\Plugin;
use RuntimeException;
use Tangibledesign\Framework\Models\Template\LayoutTemplate;
use WP_Error;
use WP_Post;

class IdxPluginWrapperManager
{
    public const OPTION_KEY = 'myhome_idxplugin_wrapper';

    public const WRAPPER_PAGE_SLUG = 'idx-broker-wrapper';

    private const WRAPPER_PAGE_TITLE = 'IDX Broker Wrapper';
    private const WRAPPER_PAGE_MARKERS = "<div id=\"idxStart\"></div>\n<div id=\"idxStop\"></div>";
    private const MANAGED_PAGE_META_KEY = '_myhome_idxplugin_wrapper_managed';
    private const ELEMENTOR_PAGE_SETTINGS_META_KEY = '_elementor_page_settings';

    public function get(): array
    {
        $rawSettings = get_option(self::OPTION_KEY, []);
        if (!is_array($rawSettings)) {
            $rawSettings = [];
        }

        $hasStoredLayoutId = array_key_exists('layout_id', $rawSettings);

        $settings = array_merge($this->defaults(), $rawSettings);

        $settings['layout_id'] = (int) $settings['layout_id'];
        $settings['wrapper_page_id'] = (int) $settings['wrapper_page_id'];
        $settings['wrapper_url'] = $this->buildWrapperUrl();
        $settings['updated_at'] = is_string($settings['updated_at']) ? trim($settings['updated_at']) : '';

        if ($settings['wrapper_page_id'] > 0 && !$hasStoredLayoutId) {
            $settings['layout_id'] = $this->resolveLayoutIdFromPage($settings['wrapper_page_id']);
        }

        return $settings;
    }

    /**
     * @return array{layout_id: int, wrapper_page_id: int, wrapper_url: string}
     */
    public function prepareSyncPayload(int $layoutId): array
    {
        if ($layoutId < 0) {
            throw new RuntimeException('Selected layout is invalid.');
        }

        if ($layoutId === 0) {
            $this->resolveDefaultLayoutOrThrow();
        } else {
            $layout = tdf_template_factory()->create($layoutId);
            if (!$layout instanceof LayoutTemplate) {
                throw new RuntimeException('Selected layout is invalid.');
            }

            $layoutId = $layout->getId();
        }

        $wrapperPageId = $this->resolveManagedPageIdOrThrow();

        return [
            'layout_id' => $layoutId,
            'wrapper_page_id' => $wrapperPageId,
            'wrapper_url' => $this->buildWrapperUrl(),
        ];
    }

    /**
     * @param  array{layout_id: int, wrapper_page_id: int, wrapper_url: string}  $staged
     * @return array{layout_id: int, wrapper_page_id: int, wrapper_url: string, updated_at: string}
     */
    public function commit(array $staged): array
    {
        $layoutId = (int) ($staged['layout_id'] ?? 0);
        if ($layoutId < 0) {
            throw new RuntimeException('Selected layout is invalid.');
        }

        if ($layoutId === 0) {
            $this->resolveDefaultLayoutOrThrow();
        }

        $wrapperPageId = (int) ($staged['wrapper_page_id'] ?? 0);
        if ($wrapperPageId <= 0) {
            $wrapperPageId = $this->createManagedWrapperPage();
        }

        $this->synchronizeManagedPage($wrapperPageId);
        $this->assignLayoutToPage($wrapperPageId, $layoutId);

        $wrapperUrl = $this->buildWrapperUrl();

        $data = [
            'layout_id' => $layoutId,
            'wrapper_page_id' => $wrapperPageId,
            'wrapper_url' => trim($wrapperUrl),
            'updated_at' => gmdate('c'),
        ];

        update_option(self::OPTION_KEY, $data, false);

        return $data;
    }

    public function buildWrapperUrl(): string
    {
        return home_url('/'.self::WRAPPER_PAGE_SLUG.'/');
    }

    private function defaults(): array
    {
        return [
            'layout_id' => 0,
            'wrapper_page_id' => 0,
            'wrapper_url' => '',
            'updated_at' => '',
        ];
    }

    private function resolveManagedPageIdOrThrow(): int
    {
        $settings = $this->get();
        $configuredPageId = (int) ($settings['wrapper_page_id'] ?? 0);

        if ($configuredPageId > 0) {
            $configuredPage = get_post($configuredPageId);
            if ($configuredPage instanceof WP_Post && $configuredPage->post_type === 'page') {
                if ($this->isManagedPage($configuredPageId)) {
                    return $configuredPageId;
                }

                throw new RuntimeException('Configured wrapper page is not managed by MyHome IDX integration.');
            }
        }

        $existingPage = get_page_by_path(self::WRAPPER_PAGE_SLUG, OBJECT, 'page');
        if (!$existingPage instanceof WP_Post) {
            return 0;
        }

        if ($this->isManagedPage((int) $existingPage->ID)) {
            return (int) $existingPage->ID;
        }

        throw new RuntimeException('URL /idx-broker-wrapper/ is already used by another page. Resolve conflict and try again.');
    }

    private function createManagedWrapperPage(): int
    {
        $existingPage = get_page_by_path(self::WRAPPER_PAGE_SLUG, OBJECT, 'page');
        if ($existingPage instanceof WP_Post) {
            if ($this->isManagedPage((int) $existingPage->ID)) {
                return (int) $existingPage->ID;
            }

            throw new RuntimeException('URL /idx-broker-wrapper/ is already used by another page. Resolve conflict and try again.');
        }

        $pageId = wp_insert_post([
            'post_title' => self::WRAPPER_PAGE_TITLE,
            'post_name' => self::WRAPPER_PAGE_SLUG,
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_content' => self::WRAPPER_PAGE_MARKERS,
            'comment_status' => 'closed',
        ], true);

        if ($pageId instanceof WP_Error || $pageId <= 0) {
            $this->throwInsertError($pageId);
        }

        $page = get_post($pageId);
        if (!$page instanceof WP_Post || $page->post_name !== self::WRAPPER_PAGE_SLUG) {
            wp_delete_post($pageId, true);

            throw new RuntimeException('URL /idx-broker-wrapper/ is already used by another page. Resolve conflict and try again.');
        }

        update_post_meta($pageId, self::MANAGED_PAGE_META_KEY, '1');

        return $pageId;
    }

    private function synchronizeManagedPage(int $pageId): void
    {
        if (!$this->isManagedPage($pageId)) {
            throw new RuntimeException('Configured wrapper page is not managed by MyHome IDX integration.');
        }

        $updated = wp_update_post([
            'ID' => $pageId,
            'post_title' => self::WRAPPER_PAGE_TITLE,
            'post_name' => self::WRAPPER_PAGE_SLUG,
            'post_status' => 'publish',
            'post_content' => self::WRAPPER_PAGE_MARKERS,
        ], true);

        if ($updated instanceof WP_Error) {
            throw new RuntimeException($updated->get_error_message());
        }

        $page = get_post($pageId);
        if (!$page instanceof WP_Post || $page->post_type !== 'page') {
            throw new RuntimeException('Managed wrapper page is invalid.');
        }

        if ($page->post_name !== self::WRAPPER_PAGE_SLUG) {
            throw new RuntimeException('URL /idx-broker-wrapper/ is already used by another page. Resolve conflict and try again.');
        }

        update_post_meta($pageId, self::MANAGED_PAGE_META_KEY, '1');
    }

    private function assignLayoutToPage(int $pageId, int $layoutId): void
    {
        if (class_exists(Plugin::class)) {
            $document = Plugin::instance()->documents->get($pageId);
            if ($document) {
                $document->update_settings([
                    'tdf_layout' => $layoutId,
                ]);
            }
        }

        $pageSettings = get_post_meta($pageId, self::ELEMENTOR_PAGE_SETTINGS_META_KEY, true);
        if (!is_array($pageSettings)) {
            $pageSettings = [];
        }

        $pageSettings['tdf_layout'] = $layoutId;
        update_post_meta($pageId, self::ELEMENTOR_PAGE_SETTINGS_META_KEY, $pageSettings);
    }

    private function resolveLayoutIdFromPage(int $pageId): int
    {
        if (class_exists(Plugin::class)) {
            $document = Plugin::instance()->documents->get($pageId);
            if ($document) {
                return (int) $document->get_settings('tdf_layout');
            }
        }

        $pageSettings = get_post_meta($pageId, self::ELEMENTOR_PAGE_SETTINGS_META_KEY, true);
        if (!is_array($pageSettings)) {
            return 0;
        }

        return (int) ($pageSettings['tdf_layout'] ?? 0);
    }

    private function isManagedPage(int $pageId): bool
    {
        return get_post_meta($pageId, self::MANAGED_PAGE_META_KEY, true) === '1';
    }

    private function resolveDefaultLayoutOrThrow(): LayoutTemplate
    {
        $defaultLayout = tdf_app('default_layout');
        if (!$defaultLayout instanceof LayoutTemplate) {
            throw new RuntimeException('Default site layout is not configured. Select a specific layout first.');
        }

        return $defaultLayout;
    }

    /**
     * @param  int|WP_Error  $result
     */
    private function throwInsertError($result): void
    {
        if ($result instanceof WP_Error) {
            throw new RuntimeException($result->get_error_message());
        }

        throw new RuntimeException('Unable to create IDX wrapper page.');
    }
}
