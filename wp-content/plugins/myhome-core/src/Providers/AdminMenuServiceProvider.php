<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Models\Field\Field;

class AdminMenuServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        add_action('admin_menu', [$this, 'dashboard']);
    }

    public function dashboard(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $config = apply_filters('tdf/admin/dashboard', []);

        $this->menu($config);

        $this->items($config['slug'], $config['items']);

        $this->fieldItems();

        $this->currencyItems();

        $this->templateItems();
    }

    private function menu(array $config): void
    {
        add_menu_page(
            $config['name'],
            $config['name'],
            'manage_options',
            $config['slug'],
            static function () {
            },
            '',
            2
        );
    }

    private function items(string $parentSlug, array $items): void
    {
        foreach ($items as $item) {
            $this->item($parentSlug, $item);
        }
    }

    private function item(string $parentSlug, array $item): void
    {
        add_submenu_page(
            $parentSlug,
            $item['name'],
            $this->menuTitle($item),
            'manage_options',
            tdf_app('slug') . '_' . $item['slug'],
            static function () use ($item) {
                require tdf_app('path') . 'views/dashboard/' . $item['slug'] . '.php';
            }
        );
    }

    private function menuTitle(array $item): string
    {
        if (!isset($item['badge']) || !is_callable($item['badge'])) {
            return $item['name'];
        }

        $badge = call_user_func($item['badge']);
        if (!is_array($badge)) {
            return $item['name'];
        }

        $label = isset($badge['label']) && is_scalar($badge['label']) ? (string) $badge['label'] : '';
        $status = isset($badge['status']) && is_scalar($badge['status']) ? sanitize_key((string) $badge['status']) : '';
        if ($label === '' || !in_array($status, ['active', 'inactive'], true)) {
            return $item['name'];
        }

        return sprintf(
            '%s <span class="myhome-admin-menu-badge myhome-admin-menu-badge--%s">%s</span>',
            esc_html($item['name']),
            esc_attr($status),
            esc_html($label)
        );
    }

    private function fieldItems(): void
    {
        foreach (tdf_fields() as $field) {
            $this->fieldItem($field);
        }

        add_submenu_page(
            tdf_prefix() . '_hidden',
            tdf_admin_string('add_new_field'),
            tdf_admin_string('add_new_field'),
            'manage_options',
            tdf_app('prefix') . '-add-new-field',
            static function () {
                require tdf_app('path') . 'views/dashboard/fields/create.php';
            }
        );
    }

    private function fieldItem(Field $currentField): void
    {
        add_submenu_page(
            tdf_prefix() . '_custom_fields',
            $currentField->getName(),
            $currentField->getName(),
            'manage_options',
            tdf_app('prefix') . '-field-' . $currentField->getId(),
            static function () use ($currentField) {
                global $field;
                $field = $currentField;

                require tdf_app('path') . 'views/dashboard/fields/field.php';
            }
        );
    }

    private function currencyItems(): void
    {
        add_submenu_page(
            tdf_prefix() . '_hidden',
            tdf_admin_string('add_new_currency'),
            tdf_admin_string('add_new_currency'),
            'manage_options',
            tdf_app('prefix') . '-add-new-currency',
            static function () {
                require tdf_app('path') . 'views/dashboard/settings/currency/create.php';
            }
        );

        add_submenu_page(
            tdf_prefix() . '_hidden',
            tdf_admin_string('edit_currency'),
            tdf_admin_string('edit_currency'),
            'manage_options',
            tdf_app('prefix') . '-edit-currency',
            static function () {
                require tdf_app('path') . 'views/dashboard/settings/currency/edit.php';
            }
        );
    }

    private function templateItems(): void
    {
        add_submenu_page(
            tdf_prefix() . '_hidden',
            tdf_admin_string('add_new_template'),
            tdf_admin_string('add_new_template'),
            'manage_options',
            tdf_app('prefix') . '-add-new-template',
            static function () {
                require tdf_app('path') . 'views/dashboard/templates/create.php';
            }
        );
    }
}
