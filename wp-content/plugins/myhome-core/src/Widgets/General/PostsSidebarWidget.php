<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\BlogPost;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\SelectRemoteControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\BlogWidgetStyleControls;

class PostsSidebarWidget extends BaseGeneralWidget
{
    use BlogWidgetStyleControls;

    public function getKey(): string
    {
        return 'posts_sidebar';
    }

    public function getName(): string
    {
        return tdf_admin_string('posts_sidebar');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->addPostsControl();

        $this->addHidePublishDateControl();

        $this->addLimitControl();

        $this->endControlsSection();

        $this->startStyleControlsSection();

        $this->addBlogWidgetStyleControls();

        $this->addContentMarginControl();

        $this->addTitleStyleControls();

        $this->addIconStyleControls();

        $this->addDateStyleControls();

        $this->addLayoutStyleControls();

        $this->endControlsSection();
    }

    private function addLimitControl(): void
    {
        $this->add_control(
            'limit',
            [
                'label' => tdf_admin_string('limit'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3,
            ]
        );
    }

    private function getLimit(): int
    {
        $limit = (int)$this->get_settings_for_display('limit');
        if (empty($limit)) {
            return 3;
        }

        return $limit;
    }

    private function addPostsControl(): void
    {
        $posts = new Repeater();
        $posts->add_control(
            'post_id',
            [
                'label' => tdf_admin_string('post'),
                'type' => SelectRemoteControl::TYPE,
                'source' => get_rest_url() . 'wp/v2/posts',
            ]
        );

        $this->add_control(
            'posts',
            [
                'label' => tdf_admin_string('posts'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $posts->get_controls(),
                'prevent_empty' => false,
            ]
        );
    }

    /**
     * @return Collection|BlogPost[]
     */
    public function getPosts(): Collection
    {
        $posts = $this->getStaticPosts();
        if ($posts->isNotEmpty()) {
            return $posts;
        }

        return $this->getDynamicPosts();
    }

    private function getDynamicPosts(): Collection
    {
        return tdf_query_blog_posts()->take($this->getLimit())->get();
    }

    /**
     * @return Collection|BlogPost[]
     */
    private function getStaticPosts(): Collection
    {
        $posts = $this->get_settings_for_display('posts');
        if (empty($posts) || !is_array($posts)) {
            return tdf_collect();
        }

        $postIds = tdf_collect($posts)->map(static function ($post) {
            return (int)($post['post_id'] ?? 0);
        })->filter(static function ($postId) {
            return !empty($postId);
        })->values();

        if (empty($postIds)) {
            return tdf_collect();
        }

        return tdf_query_blog_posts()->in($postIds)->get();
    }

    private function addLabelControl(): void
    {
        $this->add_control(
            'label',
            [
                'label' => tdf_admin_string('label'),
                'type' => Controls_Manager::TEXT,
            ]
        );
    }

    public function getLabel(): string
    {
        $label = (string)$this->get_settings_for_display('label');
        if (empty($label)) {
            return tdf_string('popular_posts');
        }

        return $label;
    }

    private function addIconStyleControls(): void
    {
        $this->add_control(
            'icon_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-posts__icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-sidebar-posts__icon svg' => 'stroke: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'icon_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-posts__icon' => 'background-color: {{VALUE}};'
                ]
            ]
        );
    }

    private function addTitleStyleControls(): void
    {
        $this->add_control(
            'title_heading',
            [
                'label' => esc_html__('Title', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .myhome-sidebar-posts__label',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-posts__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label' => esc_html__('Hover color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-posts__label:hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        // Text transform explicit control to ensure uppercase can be disabled
        $this->add_control(
            'title_text_transform',
            [
                'label' => esc_html__('Text transform', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default', 'myhome-core'),
                    'none' => esc_html__('None', 'myhome-core'),
                    'uppercase' => esc_html__('Uppercase', 'myhome-core'),
                    'lowercase' => esc_html__('Lowercase', 'myhome-core'),
                    'capitalize' => esc_html__('Capitalize', 'myhome-core'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-posts__label' => 'text-transform: {{VALUE}};',
                ],
            ]
        );

        // Max lines (truncate) for title
        $this->add_control(
            'title_max_lines',
            [
                'label' => esc_html__('Max title lines', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 6,
                'step' => 1,
                'selectors' => [
                    // Only applied when a value is provided
                    '{{WRAPPER}} .myhome-sidebar-posts__label' => 'display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: {{VALUE}}; overflow: hidden;',
                ],
            ]
        );
    }

    private function addDateStyleControls(): void
    {
        $this->add_control(
            'date_heading',
            [
                'label' => esc_html__('Date', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'date_typography',
                'selector' => '{{WRAPPER}} .myhome-sidebar-posts__date',
            ]
        );

        $this->add_control(
            'date_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-posts__date' => 'color: {{VALUE}};',
                ]
            ]
        );
    }

    private function addLayoutStyleControls(): void
    {
        $this->add_control(
            'layout_heading',
            [
                'label' => esc_html__('Layout', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'image_width',
            [
                'label' => esc_html__('Image width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 400],
                    '%' => ['min' => 0, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-posts__image' => 'width: {{SIZE}}{{UNIT}}; flex-basis: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Gap between image and title/date using flex gap on the item
        $this->add_responsive_control(
            'image_content_gap',
            [
                'label' => esc_html__('Gap: image ↔ content', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 60],
                ],
                'selectors' => [
                    // Apply flex gap on the item so it works for wrap/non-wrap
                    '{{WRAPPER}} .myhome-sidebar-posts__item' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Gap between posts (items) using flex column gap on the list
        $this->add_responsive_control(
            'items_gap',
            [
                'label' => esc_html__('Gap between posts', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 60],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-posts' => 'display: flex; flex-direction: column; gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }

    private function addHidePublishDateControl(): void
    {
        $this->add_control(
            'hide_publish_date',
            [
                'label' => esc_html__('Hide publish date', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );
    }

    public function hidePublishDate(): bool
    {
        return !empty((int)$this->get_settings_for_display('hide_publish_date'));
    }

    private function addContentMarginControl(): void
    {
        $this->add_control(
            'content_margin_heading',
            [
                'label' => esc_html__('Content', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-widget__content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
    }
}
