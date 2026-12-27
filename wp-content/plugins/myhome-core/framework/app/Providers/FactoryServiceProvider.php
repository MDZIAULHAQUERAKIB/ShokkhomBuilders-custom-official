<?php

namespace Tangibledesign\Framework\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Factories\CommentFactory;
use Tangibledesign\Framework\Factories\FieldFactory;
use Tangibledesign\Framework\Factories\ImageFactory;
use Tangibledesign\Framework\Factories\ModelFactory;
use Tangibledesign\Framework\Factories\PostFactory;
use Tangibledesign\Framework\Factories\ReviewFactory;
use Tangibledesign\Framework\Factories\TemplateFactory;
use Tangibledesign\Framework\Factories\TemplateTypeFactory;
use Tangibledesign\Framework\Factories\TermFactory;
use Tangibledesign\Framework\Factories\UserFactory;

class FactoryServiceProvider extends ServiceProvider
{
    public function initiation(): void
    {
        $this->container['post_factory'] = static function () {
            return new PostFactory();
        };

        $this->container['user_factory'] = static function () {
            return new UserFactory();
        };

        $this->container['template_factory'] = static function () {
            return new TemplateFactory();
        };

        $this->container['template_type_factory'] = static function () {
            return new TemplateTypeFactory();
        };

        $this->container['field_factory'] = static function () {
            return new FieldFactory();
        };

        $this->container['image_factory'] = static function () {
            return new ImageFactory();
        };

        $this->container['comment_factory'] = static function () {
            return new CommentFactory();
        };

        $this->container['term_factory'] = static function () {
            return new TermFactory();
        };

        $this->container['model_factory'] = static function () {
            return new ModelFactory();
        };

        $this->container['review_factory'] = static function () {
            return new ReviewFactory();
        };
    }
}
