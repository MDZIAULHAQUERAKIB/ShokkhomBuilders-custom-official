<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Field\TaxonomyField;
use Tangibledesign\Framework\Models\Term\CustomTerm;
use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\SelectRemoteControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\TermCardControls;

class TermListWidget extends BaseGeneralWidget
{
    use TermCardControls;

    public function getKey(): string
    {
        return 'term_list';
    }

    public function getName(): string
    {
        return esc_html__('Term List', 'myhome-core');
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
        $this->addTermsControl();

        $this->endControlsSection();
    }

    private function addLayoutControls(): void
    {
        $this->add_responsive_control(
            'terms_columns',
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
            'terms_gap',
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
            'terms_row_height',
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
            'terms_auto_flow',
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

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->add_control(
            'term_card_heading',
            [
                'label' => esc_html__('Tile', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->addTermCardMaskStyleControl('term_mask_style');

        $this->add_responsive_control(
            'term_card_padding',
            [
                'label' => esc_html__('Tile Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-term-card__content' => '--mh-term-card-padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->addTermCardBorderRadiusControl('term_card_border_radius');

        $this->addTermCardHoverEffectsControls(
            'term_hover_effects_heading',
            'term_hover_effect_style',
            'term_modern_lift_shadow'
        );

        $this->addTermCardDisableImageZoomControl('disable_term_image_zoom');

        $this->add_control(
            'term_name_heading',
            [
                'label' => esc_html__('Name', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'term_name_color',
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
                'name' => 'term_name_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-term-card__name',
            ]
        );

        $this->add_control(
            'term_count_heading',
            [
                'label' => esc_html__('Count', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'term_count_color',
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
                'name' => 'term_count_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-term-card__count',
            ]
        );

        $this->endControlsSection();
    }

    private function addImageSizeControl(): void
    {
        $this->addTermCardImageSizeControl('term_image_size');
    }

    private function addTermsControl(): void
    {
        $this->add_control(
            'taxonomy',
            [
                'label' => tdf_admin_string('taxonomy'),
                'type' => Controls_Manager::SELECT,
                'options' => tdf_app('taxonomy_list'),
            ]
        );

        foreach (tdf_taxonomy_fields() as $taxonomy) {
            $this->addTermsControlByTaxonomy($taxonomy);
        }
    }

    private function addTermsControlByTaxonomy(TaxonomyField $taxonomyField): void
    {
        $terms = new Repeater();

        $terms->add_control(
            'termId',
            [
                'label' => tdf_admin_string('term'),
                'type' => SelectRemoteControl::TYPE,
                'source' => $taxonomyField->getApiEndpoint(),
                'multiple' => false,

            ]
        );

        $terms->add_control(
            'image',
            [
                'label' => tdf_admin_string('image'),
                'type' => Controls_Manager::MEDIA,
            ]
        );

        $terms->add_responsive_control(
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

        $terms->add_responsive_control(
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

        $terms->add_control(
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

        $terms->add_control(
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
            'terms_' . $taxonomyField->getKey(),
            [
                'label' => tdf_admin_string('terms'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $terms->get_controls(),
                'prevent_empty' => false,
                'condition' => [
                    'taxonomy' => $taxonomyField->getKey(),
                ]
            ]
        );
    }

    public function getTerms(): Collection
    {
        $taxonomyField = $this->getTaxonomyField();
        if (!$taxonomyField) {
            return tdf_collect();
        }

        $termsData = $this->get_settings_for_display('terms_' . $taxonomyField->getKey());
        if (empty($termsData) || !is_array($termsData)) {
            return tdf_collect();
        }

        return tdf_collect($termsData)
            ->map(static function ($termData) {
                $term = tdf_term_factory()->create((int)$termData['termId']);
                if (!$term instanceof CustomTerm) {
                    return false;
                }

                $termData['term'] = $term;

                return $termData;
            })
            ->filter(static function ($termData) {
                return $termData !== false;
            });
    }

    public function getImageSizeSetting(): string
    {
        return $this->getTermCardImageSizeSetting('term_image_size');
    }

    private function getTaxonomyField(): ?TaxonomyField
    {

        $taxonomyKey = $this->get_settings_for_display('taxonomy');
        if (empty($taxonomyKey)) {
            return null;
        }

        $taxonomyField = tdf_taxonomy_fields()->find(static function ($taxonomy) use ($taxonomyKey) {
            /* @var TaxonomyField $taxonomy */
            return $taxonomy->getKey() === $taxonomyKey;
        });

        if (!$taxonomyField instanceof TaxonomyField) {
            return null;
        }

        return $taxonomyField;
    }
}
