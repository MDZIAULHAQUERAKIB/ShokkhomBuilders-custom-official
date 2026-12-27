<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Tangibledesign\Framework\Widgets\General\BaseLoanCalculatorWidget;
use Tangibledesign\Framework\Widgets\Helpers\HasModel;

class MortgageCalculatorWidget extends BaseLoanCalculatorWidget
{
    use HasModel;

    public function __construct($data = [], $args = null)
    {
        parent::__construct($data, $args);

        $this->registerDeps();
    }

    public function getKey(): string
    {
        return 'mortgage_calculator';
    }

    public function getName(): string
    {
        return esc_html__('Mortgage Calculator', 'myhome-core');
    }

    private function registerDeps(): void
    {
        wp_register_script(
            'chartjs',
            tdf_app('url') . 'assets/js/chart.js',
            [],
            false,
            true
        );
    }

    public function get_script_depends(): array
    {
        return ['chartjs'];
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addPurchasePriceContentSection();

        $this->addDownPaymentContentSection();

        $this->addInterestRateContentSection();

        $this->addLoanTermContentSection();

        $this->addPropertyTaxContentSection();

        $this->addMonthlyMortgagePaymentContentSection();

        $this->addHomeownersInsuranceContentSection();

        $this->addPmiContentSection();

        $this->addHoaFeeContentSection();

        $this->addGeneralStyleSection();
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->addBackgroundControl();

        $this->addBorderColorControl();

        $this->addPaddingControl();

        $this->addChartColorsStyleControls();

        $this->addChartAndValuesTypographyStyleControls();

        $this->addHeadingStyleControls();

        $this->addFieldLabelStyleControls();

        $this->addInfoBoxStyleControls();

        $this->addTotalStyleControls();

        $this->endControlsSection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addShowLabelControl();

        $this->addLabelControl();

        $this->addShowLogicControl();

        $this->endControlsSection();
    }

    private function addPurchasePriceContentSection(): void
    {
        $this->startContentControlsSection('purchase_price', esc_html__('Purchase Price', 'myhome-core'));

        $this->add_control(
            'purchase_price_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('purchase_price'),
            ]
        );

        $this->addPriceFieldControl();

        $this->addInitialPriceControl();

        $this->endcontrolsSection();
    }

    public function getPurchasePriceLabel(): string
    {
        $label = (string)$this->get_settings_for_display('purchase_price_custom_label');
        if (empty($label)) {
            return tdf_string('purchase_price');
        }

        return $label;
    }

    private function addDownPaymentContentSection(): void
    {
        $this->startContentControlsSection('down_payment_content', esc_html__('Down Payment', 'myhome-core'));

        $this->add_control(
            'down_payment_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('down_payment'),
            ]
        );

        $this->addInitialDownPaymentControl();

        $this->addDynamicDownPaymentControls();

        $this->endcontrolsSection();
    }

    public function getDownPaymentLabel(): string
    {
        $label = (string)$this->get_settings_for_display('down_payment_custom_label');
        if (empty($label)) {
            return tdf_string('down_payment');
        }

        return $label;
    }

    private function addPropertyTaxContentSection(): void
    {
        $this->startContentControlsSection('property_tax_content', esc_html__('Property Tax', 'myhome-core'));

        $this->add_control(
            'enable_property_tax',
            [
                'label' => esc_html__('Show Field', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'property_tax_initial_value',
            [
                'label' => esc_html__('Initial Value', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control(
            'property_tax_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('property_tax'),
            ]
        );

        $this->endcontrolsSection();
    }

    public function showPropertyTax(): bool
    {
        return !empty((int)$this->get_settings_for_display('enable_property_tax'));
    }

    public function getPropertyTaxInitialValue(): string
    {
        return (string)$this->get_settings_for_display('property_tax_initial_value');
    }

    public function getPropertyTaxLabel(): string
    {
        $label = (string)$this->get_settings_for_display('property_tax_custom_label');
        if (empty($label)) {
            return tdf_string('property_tax');
        }

        return $label;
    }

    private function getResolvedColorControlValue(string $controlKey, string $fallback): string
    {
        $color = trim((string)$this->get_settings_for_display($controlKey));
        if ($color !== '' && !str_starts_with($color, 'var(')) {
            return $color;
        }

        $settings = $this->get_settings_for_display();
        if (!empty($settings['__globals__'][$controlKey]) && is_string($settings['__globals__'][$controlKey])) {
            $globalColorId = $this->getGlobalColorId($settings['__globals__'][$controlKey]);
            if ($globalColorId !== '') {
                return $this->resolveGlobalColorValue($globalColorId);
            }
        }

        if ($color !== '' && str_starts_with($color, 'var(--e-global-color-')) {
            $globalColorId = $this->getGlobalColorIdFromVariable($color);
            if ($globalColorId !== '') {
                return $this->resolveGlobalColorValue($globalColorId);
            }

            return $color;
        }

        return $fallback;
    }

    private function getGlobalColorId(string $globalColorReference): string
    {
        if (!str_starts_with($globalColorReference, 'globals/colors?id=')) {
            return '';
        }

        return trim(str_replace('globals/colors?id=', '', $globalColorReference));
    }

    private function getGlobalColorIdFromVariable(string $cssVariable): string
    {
        if (preg_match('/^var\(--e-global-color-([^)]+)\)$/', $cssVariable, $matches) !== 1) {
            return '';
        }

        return trim($matches[1]);
    }

    private function resolveGlobalColorValue(string $globalColorId): string
    {
        $colors = tdf_app('colors');
        if (is_array($colors) && !empty($colors[$globalColorId]) && is_string($colors[$globalColorId])) {
            return $colors[$globalColorId];
        }

        return 'var(--e-global-color-' . $globalColorId . ')';
    }

    public function getPropertyTaxColor(): string
    {
        return $this->getResolvedColorControlValue('property_tax_color', '#3B82F6');
    }

    private function addMonthlyMortgagePaymentContentSection(): void
    {
        $this->startContentControlsSection('monthly_mortgage_content', esc_html__('Monthly Mortgage Payment', 'myhome-core'));

        $this->add_control(
            'monthly_mortgage_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('monthly_mortgage_payment'),
            ]
        );

        $this->endcontrolsSection();
    }

    public function getMonthlyMortgagePaymentLabel(): string
    {
        $label = (string)$this->get_settings_for_display('monthly_mortgage_custom_label');
        if (empty($label)) {
            return tdf_string('monthly_mortgage_payment');
        }

        return $label;
    }

    public function getMonthlyMortgagePaymentColor(): string
    {
        return $this->getResolvedColorControlValue('monthly_mortgage_color', '#4338CA');
    }

    private function addHomeownersInsuranceContentSection(): void
    {
        $this->startContentControlsSection('homeowners_insurance_content', esc_html__('Homeowners Insurance', 'myhome-core'));

        $this->add_control(
            'enable_homeowners_insurance',
            [
                'label' => esc_html__('Show Field', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'homeowners_insurance_initial_value',
            [
                'label' => esc_html__('Initial Value', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control(
            'homeowners_insurance_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('homeowners_insurance'),
            ]
        );

        $this->endcontrolsSection();
    }

    public function showHomeownersInsurance(): bool
    {
        return !empty((int)$this->get_settings_for_display('enable_homeowners_insurance'));
    }

    public function getHomeownersInsuranceInitialValue(): string
    {
        return (string)$this->get_settings_for_display('homeowners_insurance_initial_value');
    }

    public function getHomeownersInsuranceLabel(): string
    {
        $label = (string)$this->get_settings_for_display('homeowners_insurance_custom_label');
        if (empty($label)) {
            return tdf_string('homeowners_insurance');
        }

        return $label;
    }

    public function getHomeownersInsuranceColor(): string
    {
        return $this->getResolvedColorControlValue('homeowners_insurance_color', '#10B981');
    }

    private function addPmiContentSection(): void
    {
        $this->startContentControlsSection('pmi_content', esc_html__('PMI', 'myhome-core'));

        $this->add_control(
            'enable_pmi',
            [
                'label' => esc_html__('Show Field', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'pmi_initial_value',
            [
                'label' => esc_html__('Initial Value', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control(
            'pmi_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('pmi'),
            ]
        );

        $this->endcontrolsSection();
    }

    public function showPmi(): bool
    {
        return !empty((int)$this->get_settings_for_display('enable_pmi'));
    }

    public function getPmiInitialValue(): string
    {
        return (string)$this->get_settings_for_display('pmi_initial_value');
    }

    public function getPmiLabel(): string
    {
        $label = (string)$this->get_settings_for_display('pmi_custom_label');
        if (empty($label)) {
            return tdf_string('pmi');
        }

        return $label;
    }

    public function getPmiColor(): string
    {
        return $this->getResolvedColorControlValue('pmi_color', '#FACC15');
    }

    private function addHoaFeeContentSection(): void
    {
        $this->startContentControlsSection('hoa_fee_content', esc_html__('HOA Fee', 'myhome-core'));

        $this->add_control(
            'enable_hoa_fee',
            [
                'label' => esc_html__('Show Field', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'hoa_fee_initial_value',
            [
                'label' => esc_html__('Initial Value', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control(
            'hoa_fee_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('hoa_fee_monthly'),
            ]
        );

        $this->endcontrolsSection();
    }

    public function showHoaFee(): bool
    {
        return !empty((int)$this->get_settings_for_display('enable_hoa_fee'));
    }

    public function getHoaFeeInitialValue(): string
    {
        return (string)$this->get_settings_for_display('hoa_fee_initial_value');
    }

    public function getHoaFeeLabel(): string
    {
        $label = (string)$this->get_settings_for_display('hoa_fee_custom_label');
        if (empty($label)) {
            return tdf_string('hoa_fee_monthly');
        }

        return $label;
    }

    public function getHoaFeeColor(): string
    {
        return $this->getResolvedColorControlValue('hoa_fee_color', '#A855F7');
    }

    private function addLoanTermContentSection(): void
    {
        $this->startContentControlsSection('loan_term_content', esc_html__('Loan Term', 'myhome-core'));

        $this->add_control(
            'loan_term_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('loan_term_in_years'),
            ]
        );

        $this->add_control(
            'loan_term_initial_value',
            [
                'label' => esc_html__('Initial Value', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->endcontrolsSection();
    }

    public function getLoanTermLabel(): string
    {
        $label = (string)$this->get_settings_for_display('loan_term_custom_label');
        if (empty($label)) {
            return tdf_string('loan_term_in_years');
        }

        return $label;
    }

    public function getLoanTermInitialValue(): string
    {
        return (string)$this->get_settings_for_display('loan_term_initial_value');
    }

    private function addInterestRateContentSection(): void
    {
        $this->startContentControlsSection('interest_rate_content', esc_html__('Interest Rate', 'myhome-core'));

        $this->add_control(
            'interest_rate_custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('interest_rate'),
            ]
        );

        $this->add_control(
            'interest_rate_initial_value',
            [
                'label' => esc_html__('Initial Value', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->endcontrolsSection();
    }

    public function getInterestRateLabel(): string
    {
        $label = (string)$this->get_settings_for_display('interest_rate_custom_label');
        if (empty($label)) {
            return tdf_string('interest_rate');
        }

        return $label;
    }

    public function getInterestRateInitialValue(): string
    {
        return (string)$this->get_settings_for_display('interest_rate_initial_value');
    }

    public function getChartColors(): array
    {
        return [
            $this->getMonthlyMortgagePaymentColor(),
            $this->getPropertyTaxColor(),
            $this->getPmiColor(),
            $this->getHomeownersInsuranceColor(),
            $this->getHoaFeeColor(),
        ];
    }

    private function addLabelControl(): void
    {
        $this->add_control(
            'label',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );
    }

    public function getLabel(): string
    {
        $label = (string)$this->get_settings_for_display('label');
        if (empty($label)) {
            return tdf_string('buy_now_pay_later');
        }

        return $label;
    }

    public function addShowLabelControl(): void
    {
        $this->add_control(
            'show_label',
            [
                'label' => esc_html__('Show label', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );
    }

    public function showLabel(): bool
    {
        return !empty((int)$this->get_settings_for_display('show_label'));
    }

    private function addBorderColorControl(): void
    {
        $this->add_control(
            'border_color',
            [
                'label' => esc_html__('Border color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__result' => 'border-color: {{VALUE}};'
                ]
            ]
        );
    }

    private function addChartColorsStyleControls(): void
    {
        $this->add_control(
            'chart_colors_heading',
            [
                'label' => esc_html__('Chart colors', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'down_payment_color',
            [
                'label' => esc_html__('Down payment', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__value-label--down-payment path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'loan_amount_color',
            [
                'label' => esc_html__('Loan amount', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__value-label--loan-amount path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'monthly_mortgage_color',
            [
                'label' => esc_html__('Monthly mortgage payment', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__value-label--monthly-mortgage-payment path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'property_tax_color',
            [
                'label' => esc_html__('Property tax', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__value-label--property-tax path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'pmi_color',
            [
                'label' => esc_html__('PMI', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__value-label--pmi path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'homeowners_insurance_color',
            [
                'label' => esc_html__('Homeowners insurance', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__value-label--homeowners-insurance path' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'hoa_fee_color',
            [
                'label' => esc_html__('HOA fee', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__value-label--monthly-hoa-fee path' => 'fill: {{VALUE}};',
                ]
            ]
        );
    }

    private function addChartAndValuesTypographyStyleControls(): void
    {
        $this->add_control(
            'chart_text_heading',
            [
                'label' => esc_html__('Chart text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'chart_heading_typography',
                'label' => esc_html__('Heading typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-mortgage-calculator__chart-heading',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'chart_subheading_typography',
                'label' => esc_html__('Subheading typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-mortgage-calculator__chart-subheading',
            ]
        );

        $this->add_control(
            'values_text_heading',
            [
                'label' => esc_html__('Values text', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'value_label_typography',
                'label' => esc_html__('Label typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-mortgage-calculator__value-label',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'value_data_typography',
                'label' => esc_html__('Data typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-mortgage-calculator__value-data',
            ]
        );
    }

    private function addBackgroundControl(): void
    {
        $this->add_responsive_control(
            'background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section' => 'background-color: {{VALUE}};',
                ]
            ]
        );
    }

    private function addPaddingControl(): void
    {
        $this->add_responsive_control(
            'loan_calculator_margin',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
            ]
        );
    }

    /**
     * @return float|int|string
     */
    public function getInitialPrice()
    {
        if (!is_singular(tdf_model_post_type())) {
            return parent::getInitialPrice();
        }

        $listing = $this->getModel();
        $priceFields = $this->getPriceFields();

        if (!$listing || $priceFields->isEmpty()) {
            return parent::getInitialPrice();
        }

        foreach ($priceFields as $priceField) {
            $price = $priceField->getRawValueByCurrency($listing);
            if (!empty($price)) {
                return $price;
            }
        }

        return '';
    }

    public function getDownPayment(): int
    {
        if (!$this->isDynamicDownPaymentEnabled() || !is_singular(tdf_model_post_type())) {
            return parent::getDownPayment();
        }

        $price = $this->getListingPrice();
        if (empty($price)) {
            return parent::getDownPayment();
        }

        return (int)($price * $this->getDynamicDownPaymentValue());
    }

    private function getListingPrice(): string
    {
        $listing = $this->getModel();
        $priceFields = $this->getPriceFields();

        if (!$listing || $priceFields->isEmpty()) {
            return '';
        }

        foreach ($priceFields as $priceField) {
            $price = $priceField->getRawValueByCurrency($listing);
            if (!empty($price)) {
                return $price;
            }
        }

        return '';
    }

    private function addTotalStyleControls(): void
    {
        $this->add_control(
            'total_heading',
            [
                'label' => esc_html__('Total payments', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'total_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__result--primary' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'total_value_color',
            [
                'label' => esc_html__('Value color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__result--primary span' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'total_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__result--primary' => 'background: {{VALUE}};',
                ]
            ]
        );
    }

    private function addHeadingStyleControls(): void
    {
        $this->add_control(
            'heading_heading',
            [
                'label' => esc_html__('Heading', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-listing-section__label',
            ]
        );

        $this->add_responsive_control(
            'heading_margin_bottom',
            [
                'label' => esc_html__('Label Margin Bottom', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-listing-section__label' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }

    private function addFieldLabelStyleControls(): void
    {
        $this->add_control(
            'field_label_heading',
            [
                'label' => esc_html__('Field label', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'field_label_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-field-group__label' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'field_label_required_color',
            [
                'label' => esc_html__('Required color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-field-group__label span' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'field_label_padding_left',
            [
                'label' => esc_html__('Label padding left', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 60],
                    'em' => ['min' => 0, 'max' => 5, 'step' => 0.1],
                    '%' => ['min' => 0, 'max' => 30],
                ],
                'default' => [
                    'size' => 0,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-field-group__label' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'field_label_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-field-group__label',
            ]
        );
    }

    private function addInfoBoxStyleControls(): void
    {
        $this->add_control(
            'information_heading',
            [
                'label' => esc_html__('Information box', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'information_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__result' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'information_value_color',
            [
                'label' => esc_html__('Value color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__result span' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'information_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-mortgage-calculator__result' => 'background: {{VALUE}};',
                ]
            ]
        );
    }
}
