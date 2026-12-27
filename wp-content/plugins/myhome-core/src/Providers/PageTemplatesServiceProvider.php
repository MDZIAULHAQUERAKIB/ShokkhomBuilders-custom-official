<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;

class PageTemplatesServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        add_filter('theme_page_templates', [$this, 'removePageTemplates']);
    }

    public function removePageTemplates(array $templates): array
    {
        unset(
            $templates['page_agents.php'],
            $templates['page_blank.php'],
            $templates['page_full_width.php'],
            $templates['page_full_width-with-top-title.php'],
            $templates['page_left_sidebar.php'],
            $templates['page_left_sidebar-with-top-title.php'],
            $templates['page_right_sidebar.php'],
            $templates['page_right_sidebar-with-top-title.php']
        );

        return $templates;
    }
}