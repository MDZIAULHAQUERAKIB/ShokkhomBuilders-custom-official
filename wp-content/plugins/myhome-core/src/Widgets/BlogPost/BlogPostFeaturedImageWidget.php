<?php

namespace Tangibledesign\MyHome\Widgets\BlogPost;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Tangibledesign\Framework\Widgets\Helpers\BasePostSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\ImageSizeControl;

class BlogPostFeaturedImageWidget extends BasePostSingleWidget
{
    use ImageSizeControl;

    private const IMAGE_SIZE_CONTROL_KEY = 'featured_image';

    public function getKey(): string
    {
        return 'blog_post_featured_image';
    }

    public function getName(): string
    {
        return esc_html__('Blog Post Featured Image', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/blog-post/blog_post_featured_image');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();
        $this->addImageStyleSection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection('content_section', esc_html__('Content', 'myhome-core'));

        $this->addImageSizeControl('large', self::IMAGE_SIZE_CONTROL_KEY, esc_html__('Image Source', 'myhome-core'));

        $this->add_control(
            'fallback_image',
            [
                'label' => esc_html__('Fallback image', 'myhome-core'),
                'type' => Controls_Manager::MEDIA,
                'description' => esc_html__('Optional image displayed when the post has no featured image.', 'myhome-core'),
            ]
        );

        $this->endControlsSection();
    }

    private function addImageStyleSection(): void
    {
        $this->startStyleControlsSection('image_style_section', esc_html__('Image', 'myhome-core'));

        $this->add_responsive_control(
            'image_aspect_ratio',
            [
                'label' => esc_html__('Aspect ratio', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1/1' => '1:1',
                    '4/3' => '4:3',
                    '16/9' => '16:9',
                    '3/2' => '3:2',
                    '2/1' => '2:1',
                    '3/1' => '3:1',
                    '3/4' => '3:4',
                    '9/16' => '9:16',
                    '2/3' => '2:3',
                    '1/2' => '1:2',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-featured-image-widget__image img' => 'aspect-ratio: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_object_fit',
            [
                'label' => esc_html__('Object fit', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'cover' => esc_html__('Cover', 'myhome-core'),
                    'contain' => esc_html__('Contain', 'myhome-core'),
                    'fill' => esc_html__('Fill', 'myhome-core'),
                    'none' => esc_html__('None', 'myhome-core'),
                    'scale-down' => esc_html__('Scale down', 'myhome-core'),
                ],
                'default' => 'cover',
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-featured-image-widget__image img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label' => esc_html__('Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px', 'vw'],
                'range' => [
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 100,
                        'max' => 1500,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-featured-image-widget__image' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_alignment_wrapper',
            [
                'label' => esc_html__('Alignment', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Left', 'myhome-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'myhome-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Right', 'myhome-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-featured-image-widget' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => esc_html__('Border radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-featured-image-widget__image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-featured-image-widget__image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-featured-image-widget__image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'selector' => '{{WRAPPER}} .myhome-blog-featured-image-widget__image img',
            ]
        );

        $this->endControlsSection();
    }

    public function getImageSizeSetting(): string
    {
        return $this->getImageSize(self::IMAGE_SIZE_CONTROL_KEY);
    }

    public function getFallbackImage(): array
    {
        $image = $this->get_settings_for_display('fallback_image');
        if (is_array($image)) {
            return $image;
        }

        return [];
    }
}
