<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;

class TagCloudWidget extends BaseGeneralWidget
{
    public function getKey(): string
    {
        return 'tags_cloud';
    }

    public function getName(): string
    {
        return tdf_string('tag_cloud');
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addLabelStyleSection();

        $this->addTagsStyleSection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->add_control(
            'label',
            [
                'label' => tdf_admin_string('label'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('tag_cloud'),
            ]
        );

        $this->add_control(
            'taxonomy',
            [
                'label' => tdf_admin_string('taxonomy'),
                'type' => Controls_Manager::SELECT,
                'default' => 'post_tag',
                'options' => $this->getTaxonomyControlOptions(),
            ]
        );

        $this->add_control(
            'number',
            [
                'label' => tdf_admin_string('number'),
                'type' => Controls_Manager::NUMBER,
                'default' => 45,
            ]
        );

        $this->add_control(
            'show_count',
            [
                'label' => tdf_admin_string('display_count'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
            ]
        );

        $this->endControlsSection();
    }

    public function getLabel(): string
    {
        $label = (string)$this->get_settings_for_display('label');
        if (empty($label)) {
            return tdf_string('tag_cloud');
        }

        return $label;
    }

    private function getTaxonomyControlOptions(): array
    {
        $options = [
            'post_tag' => tdf_admin_string('tag'),
            'category' => tdf_admin_string('category'),
        ];

        foreach (tdf_taxonomy_fields() as $taxonomyField) {
            $options[$taxonomyField->getKey()] = $taxonomyField->getName();
        }

        return $options;
    }

    private function getTaxonomy(): string
    {
        $taxonomy = (string)$this->get_settings_for_display('taxonomy');
        if (empty($taxonomy)) {
            return 'post_tag';
        }

        return $taxonomy;
    }

    private function getNumber(): int
    {
        $number = (int)$this->get_settings_for_display('number');
        if (empty($number)) {
            return 45;
        }

        return $number;
    }

    private function showCount(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_count'));
    }

    public function getArgs(): array
    {
        return [
            'taxonomy' => $this->getTaxonomy(),
            'number' => $this->getNumber(),
            'show_count' => $this->showCount(),
        ];
    }

    private function addLabelStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->add_control(
            'label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-widget__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'label_typography',
                'selector' => '{{WRAPPER}} .myhome-sidebar-widget__label',
            ]
        );

        $this->endControlsSection();
    }

    private function addTagsStyleSection(): void
    {
        $this->startStyleControlsSection('tags_style', esc_html__('Tags', 'myhome-core'));

        $this->add_responsive_control(
            'tags_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-sidebar-tags' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'tag_heading',
            [
                'label' => esc_html__('Tag', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => esc_html__('Typography', 'myhome-core'),
                'name' => 'tag_typography',
                'selector' => '{{WRAPPER}} .tag-cloud-link',
            ]
        );

        $this->add_responsive_control(
            'tag_font_size',
            [
                'label' => esc_html__('Font Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 8, 'max' => 100],
                    'em' => ['min' => 0.5, 'max' => 10, 'step' => 0.05],
                    'rem' => ['min' => 0.5, 'max' => 10, 'step' => 0.05],
                ],
                'selectors' => [
                    '{{WRAPPER}} .tag-cloud-link' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_responsive_control(
            'tag_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .tag-cloud-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tag_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .tag-cloud-link' => 'border-radius: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->start_controls_tabs('tag_states');

        $this->start_controls_tab('tag_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'tag_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tag-cloud-link' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tag_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tag-cloud-link' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('tag_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'tag_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tag-cloud-link:hover' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'tag_hover_background_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tag-cloud-link:hover' => 'background-color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}
