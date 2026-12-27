<?php

namespace Tangibledesign\MyHome\Widgets\BlogPost;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BasePostSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\TextAlignControl;

class BlogPostTitleWidget extends BasePostSingleWidget
{
    use TextAlignControl;

    public function getKey(): string
    {
        return 'blog_post_title';
    }

    public function getName(): string
    {
        return esc_html__('Blog Post Title', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/blog-post/blog_post_title');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->add_control(
            'color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-blog-title-widget' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .myhome-blog-title-widget',
            ]
        );

        $this->addTextAlignControl('.myhome-blog-title-widget');

        $this->endControlsSection();
    }
}