<?php

namespace Tangibledesign\MyHome\Widgets\BlogPost;

use Elementor\Controls_Manager;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\BoxArrowStyleControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\BlogPostCard;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\BlogPostCardControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HeadingControls;

class RelatedBlogPostsCarouselWidget extends \Tangibledesign\Framework\Widgets\BlogPost\RelatedBlogPostsWidget implements BlogPostCard
{
    use HeadingControls;
    use BoxArrowStyleControls;
    use BlogPostCardControls;

    /**
     * @return string
     */
    public function getKey(): string
    {
        return 'related_blog_posts_carousel';
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return esc_html__('Related Blog Posts Carousel', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addHeadingControls();

        $this->addLimitControl(6);

        $this->addShowCategoriesControl();

        $this->addShowReadMoreButtonControl();

        $this->endControlsSection();

        $this->startControlsSection(
            'carousel_layout',
            esc_html__('Carousel', 'myhome-core'),
            Controls_Manager::TAB_CONTENT
        );

        $this->add_control(
            'slides_per_view_desktop',
            [
                'label' => esc_html__('Slides Per View (≥1024px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 6,
                'step' => 1,
                'default' => 3,
            ]
        );

        $this->add_control(
            'space_between_desktop',
            [
                'label' => esc_html__('Gap Between Cards (px)', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 100,
                'step' => 1,
                'default' => 30,
                'selectors' => [
                    '{{WRAPPER}} .myhome-post-carousel__content' => '--mh-post-carousel-gap-desktop: {{VALUE}}px;',
                ],
            ]
        );

        $this->endControlsSection();

        $this->startStyleControlsSection();

        $this->add_control(
            'card_style_heading',
            [
                'label' => esc_html__('Card', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'card_content_background',
            [
                'label' => esc_html__('Content Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__content' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'card_content_padding',
            [
                'label' => esc_html__('Content Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'default' => [
                    'top' => 30,
                    'right' => 30,
                    'bottom' => 30,
                    'left' => 30,
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'card_disable_hover_shadow',
            [
                'label' => esc_html__('Disable Hover Shadow', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-post-card-v5:hover' => 'box-shadow: none;',
                ],
            ]
        );

        $this->addMetaMarginControl();
        $this->addTextMarginControl();

        $this->add_control(
            'navigation_heading',
            [
                'label' => esc_html__('Navigation', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addBoxArrowStyleControls();

        $this->add_control(
            'heading_heading',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addHeadingStyleControls();

        $this->endControlsSection();
    }

    public function getSlidesPerViewDesktop(): int
    {
        $slides = (int)$this->get_settings_for_display('slides_per_view_desktop');

        if ($slides < 1) {
            return 3;
        }

        return $slides;
    }

    public function getSpaceBetweenDesktop(): int
    {
        $gap = (int)$this->get_settings_for_display('space_between_desktop');
        if ($gap <= 0) {
            return 30;
        }

        return $gap;
    }
}
