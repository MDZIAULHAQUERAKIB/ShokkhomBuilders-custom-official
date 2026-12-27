<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\TermCardControls;

class CustomCardListWidget extends BaseGeneralWidget
{
    use TermCardControls;

    public function getKey(): string
    {
        return 'custom_card_list';
    }

    public function getName(): string
    {
        return esc_html__('Custom Card List', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addGeneralStyleSection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addLayoutControls();
        $this->addImageSizeControl();
        $this->addCardsControl();

        $this->endControlsSection();
    }

    private function addLayoutControls(): void
    {
        $this->add_responsive_control(
            'cards_columns',
            [
                'label' => esc_html__('Columns', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'default' => '3',
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-list' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ],
            ]
        );

        $this->add_responsive_control(
            'cards_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-list' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'cards_row_height',
            [
                'label' => esc_html__('Tile Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 150,
                        'max' => 700,
                        'step' => 10,
                    ],
                ],
                'default' => [
                    'size' => 260,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-list' => '--mh-term-list-row-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'cards_auto_flow',
            [
                'label' => esc_html__('Fill gaps automatically', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => 'dense',
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-list' => '--mh-term-list-auto-flow: {{VALUE}};',
                ],
            ]
        );
    }

    private function addCardsControl(): void
    {
        $cards = new Repeater();

        $cards->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Card Title', 'myhome-core'),
            ]
        );

        $cards->add_control(
            'subtitle',
            [
                'label' => esc_html__('Subtitle', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => '',
            ]
        );

        $cards->add_control(
            'image',
            [
                'label' => esc_html__('Image', 'myhome-core'),
                'type' => Controls_Manager::MEDIA,
            ]
        );

        $cards->add_control(
            'url',
            [
                'label' => esc_html__('Link', 'myhome-core'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'default' => [
                    'url' => '',
                    'is_external' => false,
                ],
            ]
        );

        $cards->add_responsive_control(
            'column_span',
            [
                'label' => esc_html__('Tile Width', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => esc_html__('1 column', 'myhome-core'),
                    '2' => esc_html__('2 columns', 'myhome-core'),
                    '3' => esc_html__('3 columns', 'myhome-core'),
                    '4' => esc_html__('4 columns', 'myhome-core'),
                ],
                'default' => '1',
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-list__item{{CURRENT_ITEM}}' => 'grid-column: span {{VALUE}};',
                ],
            ]
        );

        $cards->add_responsive_control(
            'row_span',
            [
                'label' => esc_html__('Tile Height', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => esc_html__('1 row', 'myhome-core'),
                    '2' => esc_html__('2 rows', 'myhome-core'),
                    '3' => esc_html__('3 rows', 'myhome-core'),
                ],
                'default' => '1',
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-list__item{{CURRENT_ITEM}}' => 'grid-row: span {{VALUE}};',
                ],
            ]
        );

        $cards->add_control(
            'content_vertical_align',
            [
                'label' => esc_html__('Content Vertical Alignment', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Top', 'myhome-core'),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'center' => [
                        'title' => esc_html__('Middle', 'myhome-core'),
                        'icon' => 'eicon-v-align-middle',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Bottom', 'myhome-core'),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                ],
                'default' => 'flex-end',
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-list__item{{CURRENT_ITEM}} .myhome-term-card__content' => '--mh-term-card-vertical: {{VALUE}};',
                ],
            ]
        );

        $cards->add_control(
            'content_horizontal_align',
            [
                'label' => esc_html__('Content Horizontal Alignment', 'myhome-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Left', 'myhome-core'),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'myhome-core'),
                        'icon' => 'eicon-h-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Right', 'myhome-core'),
                        'icon' => 'eicon-h-align-right',
                    ],
                ],
                'default' => 'flex-start',
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-list__item{{CURRENT_ITEM}} .myhome-term-card__content' => '{{VALUE}}',
                ],
                'selectors_dictionary' => [
                    'flex-start' => '--mh-term-card-horizontal: flex-start; --mh-term-card-text-align: left;',
                    'center' => '--mh-term-card-horizontal: center; --mh-term-card-text-align: center;',
                    'flex-end' => '--mh-term-card-horizontal: flex-end; --mh-term-card-text-align: right;',
                ],
            ]
        );

        $this->add_control(
            'cards',
            [
                'label' => esc_html__('Cards', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $cards->get_controls(),
                'prevent_empty' => false,
                'title_field' => '{{{ title }}}',
            ]
        );
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->add_control(
            'card_heading',
            [
                'label' => esc_html__('Tile', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addTermCardMaskStyleControl('card_mask_style');

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => esc_html__('Tile Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card__content' => '--mh-term-card-padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->addTermCardBorderRadiusControl('card_border_radius');

        $this->addTermCardHoverEffectsControls(
            'card_hover_effects_heading',
            'card_hover_effect_style',
            'card_modern_lift_shadow'
        );

        $this->addTermCardDisableImageZoomControl('disable_card_image_zoom');

        $this->add_control(
            'title_heading',
            [
                'label' => esc_html__('Title', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card__name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-term-card__name',
            ]
        );

        $this->add_control(
            'subtitle_heading',
            [
                'label' => esc_html__('Subtitle', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card__count' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'subtitle_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-term-card__count',
            ]
        );

        $this->endControlsSection();
    }

    private function addImageSizeControl(): void
    {
        $this->addTermCardImageSizeControl('card_image_size');
    }

    public function getCards(): Collection
    {
        $cardsData = $this->get_settings_for_display('cards');
        if (empty($cardsData) || !is_array($cardsData)) {
            return tdf_collect();
        }

        return tdf_collect($cardsData)->filter(static function ($cardData) {
            return !empty($cardData['title']);
        });
    }

    public function getImageSizeSetting(): string
    {
        return $this->getTermCardImageSizeSetting('card_image_size');
    }
}
