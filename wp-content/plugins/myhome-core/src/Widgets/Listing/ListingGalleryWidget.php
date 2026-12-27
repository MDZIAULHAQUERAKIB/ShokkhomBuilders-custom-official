<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Image;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\GalleryFieldControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\ImageSizeControl;

class ListingGalleryWidget extends BaseModelSingleWidget
{
    use GalleryFieldControl;
    use ImageSizeControl;

    public function getKey(): string
    {
        return 'listing_gallery';
    }

    public function getName(): string
    {
        return esc_html__('Listing Gallery', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startStyleControlsSection();

        $this->addGalleryFieldControl();

        $this->addImageSizeControl('myhome_375_240');

        $this->addHeightControl();

        $this->addNavigationStyleControls();

        $this->addImageNumberStyleControls();

        $this->addZoomStyleControls();

        $this->endControlsSection();

        $this->addVisibilitySection();
    }

    private function addHeightControl(): void
    {
        $this->add_responsive_control(
            'gallery_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-swiper-container' => 'height: {{SIZE}}{{UNIT}}; max-height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-swiper-slide' => 'height: {{SIZE}}{{UNIT}}; max-height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-listing-image' => 'height: {{SIZE}}{{UNIT}}; max-height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );
    }

    /**
     * @return Collection|Image[]
     */
    public function getImages(): Collection
    {
        $listing = $this->getModel();
        if (!$listing) {
            return tdf_collect();
        }

        $galleryField = $this->getGalleryField();
        if (!$galleryField) {
            return $listing->getImages();
        }

        return $galleryField->getImages($listing);
    }

    private function addImageNumberStyleControls(): void
    {
        $this->add_control(
            'image_number_heading',
            [
                'label' => esc_html__('Image number', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'image_number_height',
            [
                'label' => esc_html__('Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 50,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__count' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_number_padding_left',
            [
                'label' => esc_html__('Padding Left', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__count' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_number_padding_right',
            [
                'label' => esc_html__('Padding Right', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__count' => 'padding-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_number_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__count' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'image_number_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__count' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'image_number_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__count' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'image_number_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-gallery-v1__count',
            ]
        );
    }

    private function addNavigationStyleControls(): void
    {
        $this->add_control(
            'navigation_heading',
            [
                'label' => esc_html__('Navigation', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'navigation_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 50,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__arrow' => 'box-sizing: border-box; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'navigation_icon_size',
            [
                'label' => esc_html__('Icon Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__arrow svg' => 'height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->start_controls_tabs('navigation_style_tabs');

        $this->start_controls_tab('navigation_style_tab_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'navigation_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__arrow path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__arrow' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__arrow' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('navigation_style_tab_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'navigation_color_hover',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__arrow:hover path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_background_hover',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__arrow:hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'navigation_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__arrow:hover' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }

    private function addZoomStyleControls(): void
    {
        $this->add_control(
            'zoom_heading',
            [
                'label' => esc_html__('Zoom button', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'zoom_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 50,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__zoom' => 'box-sizing: border-box; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'zoom_icon_size',
            [
                'label' => esc_html__('Icon Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__zoom svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ]
            ]
        );

        // Normal/Hover tabs for zoom styles
        $this->start_controls_tabs('zoom_style');

        // Normal
        $this->start_controls_tab('zoom_style_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        // Keep existing keys for backward compatibility
        $this->add_control(
            'zoom_color',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__zoom path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'zoom_background',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__zoom' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'zoom_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__zoom' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        // Hover
        $this->start_controls_tab('zoom_style_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'zoom_color_hover',
            [
                'label' => esc_html__('Text Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__zoom:hover path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'zoom_background_hover',
            [
                'label' => esc_html__('Background Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__zoom:hover' => 'background: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'zoom_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-gallery-v1__zoom:hover' => 'border: 1px solid {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();
    }
}
