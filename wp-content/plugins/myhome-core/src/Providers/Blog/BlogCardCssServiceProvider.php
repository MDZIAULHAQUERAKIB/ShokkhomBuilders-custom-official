<?php

namespace Tangibledesign\MyHome\Providers\Blog;

use Tangibledesign\Framework\Core\ServiceProvider;

class BlogCardCssServiceProvider extends ServiceProvider
{

    public function afterInitiation(): void
    {
        // Aspect ratio is now controlled via SCSS default (16/9) and Elementor BlogCardTab control
        // This provider no longer generates aspect-ratio CSS
    }

}
