<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;

class AdminMenuOrderServiceProvider extends ServiceProvider
{
    private const DEMO_IMPORTER_SLUG = 'myhome_demo_importer';
    private const MYHOME_PANEL_SLUG = 'myhome_basic_setup';
    private const IDX_MLS_INTEGRATION_SLUG = 'myhome_idx_mls_integration';
    private const LISTINGS_SLUG = 'edit.php?post_type=myhome_listing';
    private const MYHOME_UPDATER_SLUG = 'myhome-updater';
    private const ELEMENTOR_HOME_SLUG = 'elementor-home';
    private const ELEMENTOR_LEGACY_SLUG = 'elementor';
    private const DASHBOARD_SLUG = 'index.php';
    private const FIRST_SEPARATOR_SLUG = 'separator1';

    public function afterInitiation(): void
    {
        add_filter('custom_menu_order', [$this, 'enableCustomMenuOrder']);
        add_filter('menu_order', [$this, 'reorderMenuOrder']);
    }

    /**
     * @param bool|mixed $customMenuOrder
     */
    public function enableCustomMenuOrder($customMenuOrder): bool
    {
        return true;
    }

    /**
     * @param array<string>|mixed $menuOrder
     * @return array<string>|mixed
     */
    public function reorderMenuOrder($menuOrder)
    {
        if (!is_array($menuOrder) || $menuOrder === []) {
            return $menuOrder;
        }

        $desiredOrder = $this->getDesiredOrder($menuOrder);
        if ($desiredOrder === []) {
            return $menuOrder;
        }

        $remainingItems = array_values(array_filter(
            $menuOrder,
            static fn(string $slug): bool => !in_array($slug, $desiredOrder, true)
        ));

        $insertPosition = $this->findInsertPosition($remainingItems);

        array_splice($remainingItems, $insertPosition, 0, $desiredOrder);

        return $remainingItems;
    }

    /**
     * @param array<string> $menuOrder
     * @return array<string>
     */
    private function getDesiredOrder(array $menuOrder): array
    {
        $desiredOrder = [
            self::DEMO_IMPORTER_SLUG,
            self::MYHOME_PANEL_SLUG,
            self::IDX_MLS_INTEGRATION_SLUG,
            self::LISTINGS_SLUG,
            self::MYHOME_UPDATER_SLUG,
        ];

        $elementorSlug = $this->resolveElementorSlug($menuOrder);
        if ($elementorSlug !== null) {
            $desiredOrder[] = $elementorSlug;
        }

        return array_values(array_filter(
            $desiredOrder,
            static fn(string $slug): bool => in_array($slug, $menuOrder, true)
        ));
    }

    /**
     * @param array<string> $menuOrder
     */
    private function resolveElementorSlug(array $menuOrder): ?string
    {
        if (in_array(self::ELEMENTOR_HOME_SLUG, $menuOrder, true)) {
            return self::ELEMENTOR_HOME_SLUG;
        }

        if (in_array(self::ELEMENTOR_LEGACY_SLUG, $menuOrder, true)) {
            return self::ELEMENTOR_LEGACY_SLUG;
        }

        return null;
    }

    /**
     * @param array<string> $menuOrder
     */
    private function findInsertPosition(array $menuOrder): int
    {
        $dashboardPosition = array_search(self::DASHBOARD_SLUG, $menuOrder, true);
        if ($dashboardPosition === false) {
            return 0;
        }

        $separatorPosition = array_search(self::FIRST_SEPARATOR_SLUG, $menuOrder, true);
        if ($separatorPosition !== false && $separatorPosition > $dashboardPosition) {
            return $separatorPosition;
        }

        return $dashboardPosition + 1;
    }
}
