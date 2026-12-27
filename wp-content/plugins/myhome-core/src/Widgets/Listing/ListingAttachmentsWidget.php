<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\AttachmentsFieldControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasLabelStyleSection;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HasResponsiveBackgroundSection;

class ListingAttachmentsWidget extends BaseModelSingleWidget
{
    use AttachmentsFieldControl;
    use HasLabelStyleSection;
    use HasResponsiveBackgroundSection;

    public function getKey(): string
    {
        return 'listing_attachments';
    }

    public function getName(): string
    {
        return esc_html__('Listing Attachments', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addlabelStyleSection();

        $this->addAttachmentsStyleSection();

        $this->addAttachmentStyleSection();

        $this->addResponsiveBackgroundSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->addAttachmentsFieldControl();

        $this->endControlsSection();
    }

    private function addAttachmentsStyleSection(): void
    {
        $this->startStyleControlsSection('attachments_style', esc_html__('Attachments', 'myhome-core'));

        $this->add_responsive_control(
            'gap_columns',
            [
                'label' => esc_html__('Columns Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachments' => 'column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap_rows',
            [
                'label' => esc_html__('Rows Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachments' => 'row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addAttachmentStyleSection(): void
    {
        $this->startStyleControlsSection('attachment_style', esc_html__('Attachment', 'myhome-core'));

        $this->add_responsive_control(
            'attachment_icon_spacing',
            [
                'label' => esc_html__('Icon Spacing', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment__icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attachment_icon_height',
            [
                'label' => esc_html__('Icon Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment__icon img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attachment_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attachment_border_heading',
            [
                'label' => esc_html__('Border', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'attachment_border_width',
            [
                'label' => esc_html__('Border Width', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'attachment_border_style',
            [
                'label' => esc_html__('Border Style', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => esc_html__('None', 'myhome-core'),
                    'solid' => esc_html__('Solid', 'myhome-core'),
                    'double' => esc_html__('Double', 'myhome-core'),
                    'dotted' => esc_html__('Dotted', 'myhome-core'),
                    'dashed' => esc_html__('Dashed', 'myhome-core'),
                    'groove' => esc_html__('Groove', 'myhome-core'),
                    'ridge' => esc_html__('Ridge', 'myhome-core'),
                    'inset' => esc_html__('Inset', 'myhome-core'),
                    'outset' => esc_html__('Outset', 'myhome-core'),
                ],
                'default' => 'solid',
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment' => 'border-style: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'attachment_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('attachment_style_tabs');

        $this->start_controls_tab('attachment_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'attachment_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'attachment_bg_color',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'attachment_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'attachment_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-attachment',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('attachment_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'attachment_color_hover',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'attachment_bg_color_hover',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'attachment_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-attachment:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'attachment_typography_hover',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-attachment:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    public function getAttachments(): Collection
    {
        $listing = $this->getModel();
        $attachmentsField = $this->getAttachmentsField();

        if (!$listing || !$attachmentsField) {
            return tdf_collect();
        }

        return $this->getAttachmentFieldAttachments($listing);
    }
}