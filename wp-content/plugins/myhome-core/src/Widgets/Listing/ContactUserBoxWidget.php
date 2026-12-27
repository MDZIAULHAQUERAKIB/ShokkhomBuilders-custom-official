<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Interfaces\HasReviewsInterface;
use Tangibledesign\Framework\Models\User\User;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\Framework\Widgets\Helpers\HasContactForm;
use Tangibledesign\Framework\Widgets\Helpers\UserOnlineCheckTrait;
use Tangibledesign\MyHome\Traits\Widgets\RatingContentControlsTrait;
use Tangibledesign\MyHome\Traits\Widgets\RatingStyleControlsTrait;
use Tangibledesign\MyHome\Widgets\Helpers\UserPhoneStyleSectionTrait;

class ContactUserBoxWidget extends BaseModelSingleWidget
{
    use HasContactForm;
    use RatingContentControlsTrait;
    use RatingStyleControlsTrait;
    use UserOnlineCheckTrait;
    use UserPhoneStyleSectionTrait;

    public function getKey(): string
    {
        return 'contact_user_box';
    }

    public function getName(): string
    {
        return esc_html__('Contact User Box', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/' . $this->getTemplateDirectory() . 'contact-user-box/' . $this->getKey());
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addGeneralStyleSection();

        $this->addHeaderStyleSection();

        $this->addAvatarStyleSection();

        $this->addUserNameStyleSection();

        $this->addPhoneStyleSection();

        $this->addContactAreaStyleSection();

        $this->addaddressStyleSection();

        $this->addJobTitleStyleSection();

        $this->addUserStateStyleSection();

        $this->addRatingStyleSection();

        $this->addSeeAllLinkStyleSection();

        $this->addContactFormButtonStyleSection();

        $this->addContactButtonsStyleSection();

        $this->addVisibilitySection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addContactFormControl();

        $this->addPhoneControls();

        $this->addElementsControl();

        $this->addContactButtonsControl();

        $this->endControlsSection();
    }

    private function addContactAreaStyleSection(): void
    {
        $this->startStyleControlsSection('contact_area', esc_html__('Contact Area', 'myhome-core'));

        $this->add_control(
            'contact_area_background',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__contact' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'contact_area_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__contact' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'contact_area_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__contact' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'contact_area_gap',
            [
                'label' => esc_html__('Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__contact' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addHeaderStyleSection(): void
    {
        $this->startStyleControlsSection('header', esc_html__('Header', 'myhome-core'));

        $this->add_responsive_control(
            'header_padding',
            [
                'label' => esc_html__('Padding', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addGeneralStyleSection(): void
    {
        $this->startStyleControlsSection();

        $this->add_responsive_control(
            'elements_gap',
            [
                'label' => esc_html__('Elements Gap', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__meta' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    public function getReviewSubject(): ?HasReviewsInterface
    {
        return $this->getUser();
    }

    public function getUser(): ?User
    {
        $model = $this->getModel();
        if (!$model) {
            return null;
        }

        return $model->getUser();
    }

    private function addPhoneControls(): void
    {
        $this->add_control(
            'show_phone',
            [
                'label' => esc_html__('Display phone', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
            ]
        );

        $this->add_control(
            'hide_phone_number',
            [
                'label' => esc_html__('Hide number', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '1',
                'condition' => [
                    'show_phone' => '1',
                ]
            ]
        );
    }

    public function showPhone(): bool
    {
        return !empty($this->get_settings_for_display('show_phone'));
    }

    public function hidePhoneNumber(): bool
    {
        return !empty($this->get_settings_for_display('hide_phone_number'));
    }

    private function addAvatarStyleSection(): void
    {
        $this->startStyleControlsSection('avatar', esc_html__('Avatar', 'myhome-core'));

        $this->add_responsive_control(
            'avatar_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__avatar-wrapper' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-contact-user-box__avatar' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-contact-user-box__avatar img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'avatar_border_radius',
            [
                'label' => esc_html__('Border Radius', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__avatar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'avatar_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__avatar-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addUserNameStyleSection(): void
    {
        $this->startStyleControlsSection('user_name', esc_html__('User Name', 'myhome-core'));

        $this->add_control(
            'user_name_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__name' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'user_name_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__name',
            ]
        );

        $this->add_responsive_control(
            'user_name_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->endControlsSection();
    }

    private function addContactButtonsControl(): void
    {
        $buttons = new Repeater();

        $buttons->add_control(
            'type',
            [
                'label' => esc_html__('Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'email' => esc_html__('Email', 'myhome-core'),
                    'phone' => esc_html__('Phone', 'myhome-core'),
                    'whatsapp' => esc_html__('WhatsApp', 'myhome-core'),
                    'viber' => esc_html__('Viber', 'myhome-core'),
                ],
                'default' => 'whatsapp',
            ]
        );

        $buttons->add_control(
            'label',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $buttons->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::ICONS,
            ]
        );

        $this->add_control(
            'contact_buttons',
            [
                'label' => esc_html__('Contact buttons', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $buttons->get_controls(),
                'default' => [
                    [
                        'type' => 'whatsapp',
                    ],
                    [
                        'type' => 'viber',
                    ],
                ],
            ]
        );
    }

    public function getContactButtons(): Collection
    {
        $buttons = $this->get_settings_for_display('contact_buttons');
        if (empty($buttons) || !is_array($buttons)) {
            return tdf_collect();
        }

        return tdf_collect($buttons);
    }

    public function getRenderableContactButtons(User $user, ?Collection $buttons = null): Collection
    {
        $buttons = $buttons instanceof Collection ? $buttons : $this->getContactButtons();

        return $buttons
            ->filter(static function ($button) use ($user) {
                if (!is_array($button) || empty($button['type'])) {
                    return false;
                }

                switch ($button['type']) {
                    case 'phone':
                        return $user->hasPhone();
                    case 'whatsapp':
                        return $user->hasWhatsApp() && !tdf_settings()->disableWhatsApp();
                    case 'viber':
                        return $user->hasViber() && !tdf_settings()->disableViber();
                    case 'email':
                        return (bool) $user->getMail();
                    default:
                        return false;
                }
            })
            ->toValues();
    }

    private function addElementsControl(): void
    {
        $elements = new Repeater();

        $elements->add_control(
            'type',
            [
                'label' => esc_html__('Type', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'job_title' => esc_html__('Job Title', 'myhome-core'),
                    'rating' => esc_html__('Rating', 'myhome-core'),
                    'state' => esc_html__('State', 'myhome-core'),
                    'address' => esc_html__('Address', 'myhome-core'),
                    'see_all_listings' => esc_html__('See All Listings', 'myhome-core'),
                ],
            ]
        );

        $elements->add_control(
            'text_before',
            [
                'label' => esc_html__('Text Before', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'condition' => [
                    'type' => [
                        'job_title',
                    ],
                ]
            ]
        );

        $elements->add_control(
            'text_after',
            [
                'label' => esc_html__('Text After', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'condition' => [
                    'type' => [
                        'job_title',
                    ],
                ]
            ]
        );

        $elements->add_control(
            'custom_label',
            [
                'label' => esc_html__('Custom Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'condition' => [
                    'type' => [
                        'see_all_listings',
                    ],
                ]
            ]
        );

        $elements->add_control(
            'user_online_text',
            [
                'label' => esc_html__('User Online Text', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('user_is_online_now'),
                'condition' => [
                    'type' => 'state',
                ],
            ]
        );

        $elements->add_control(
            'user_offline_text',
            [
                'label' => esc_html__('User Offline Text', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => tdf_string('user_is_offline'),
                'condition' => [
                    'type' => 'state',
                ],
            ]
        );

        $elements->add_control(
            'user_online_minutes',
            [
                'label' => esc_html__('Online when active in the last X minutes', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'description' => esc_html__('Consider a user online when active in the last X minutes.', 'myhome-core'),
                'default' => '5',
                'condition' => [
                    'type' => 'state',
                    'show_user_state' => '1',
                ],
            ]
        );

        $elements->add_control(
            'show_user_ratings_number',
            [
                'label' => esc_html__('Show User Ratings Number', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => '1',
                'default' => '0',
                'condition' => [
                    'type' => 'rating',
                ],
            ]
        );

        $this->add_control(
            'elements',
            [
                'label' => esc_html__('User Box Elements', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $elements->get_controls(),
                'default' => [
                    [
                        'type' => 'job_title',
                    ],
                    [
                        'type' => 'see_all_listings',
                    ],
                ],
            ]
        );
    }

    public function getElements(): Collection
    {
        $elements = $this->get_settings_for_display('elements');
        if (empty($elements) || !is_array($elements)) {
            return tdf_collect();
        }

        return tdf_collect($elements);
    }

    private function addAddressStyleSection(): void
    {
        $this->startStyleControlsSection('address_style', esc_html__('Address', 'myhome-core'));

        $this->add_responsive_control(
            'address_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__address' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'address_heading',
            [
                'label' => esc_html__('Icon', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'address_icon_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__address-icon i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-contact-user-box__address-icon path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'address_icon_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__address-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .myhome-contact-user-box__address-icon svg' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'address_style_heading',
            [
                'label' => esc_html__('Address', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'address_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__address' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'address_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__address',
            ]
        );

        $this->endControlsSection();
    }

    private function addJobTitleStyleSection(): void
    {
        $this->startStyleControlsSection('job_title_style', esc_html__('Job Title', 'myhome-core'));

        $this->add_responsive_control(
            'job_title_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__job-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'job_title_text_before_heading',
            [
                'label' => esc_html__('Text Before', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'job_title_text_before_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__job-title-text-before' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'job_title_text_before_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__job-title-text-before',
            ]
        );

        $this->add_control(
            'job_title_text_after_heading',
            [
                'label' => esc_html__('Text After', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'job_title_text_after_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__job-title-text-after' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'job_title_text_after_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__job-title-text-after',
            ]
        );

        $this->add_control(
            'job_title_value_heading',
            [
                'label' => esc_html__('Value', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'job_title_value_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__job-title-value' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'job_title_value_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__job-title-value',
            ]
        );

        $this->endControlsSection();
    }

    private function addSeeAllLinkStyleSection(): void
    {
        $this->startStyleControlsSection('see_all_link', esc_html__('See All Link', 'myhome-core'));

        $this->add_responsive_control(
            'see_all_link_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__cta-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('see_all_link_style');

        $this->start_controls_tab('normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'see_all_link_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__cta-button' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'see_all_link_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__cta-button',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'see_all_link_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__cta-button:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'see_all_link_hover_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__cta-button:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addUserStateStyleSection(): void
    {
        $this->startStyleControlsSection('user_state', esc_html__('User State', 'myhome-core'));

        $this->add_responsive_control(
            'user_state_margin',
            [
                'label' => esc_html__('Margin', 'myhome-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__state' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'user_state_dot_heading',
            [
                'label' => esc_html__('Dot', 'myhome-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_responsive_control(
            'user_state_dot_size',
            [
                'label' => esc_html__('Size', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__state:before' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'user_state_dot_space',
            [
                'label' => esc_html__('Space', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__state:before' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('user_state_style');

        $this->start_controls_tab('online', ['label' => esc_html__('Online', 'myhome-core')]);

        $this->add_control(
            'user_state_online_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__state--online' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-contact-user-box__state--online:before' => 'background-color: {{VALUE}}'
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'user_state_online_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__state--online',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('offline', ['label' => esc_html__('Offline', 'myhome-core')]);

        $this->add_control(
            'user_state_offline_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__state--offline' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-contact-user-box__state--offline:before' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'user_state_offline_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-user-box__state--offline',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addRatingStyleSection(): void
    {
        $this->startStyleControlsSection('rating_style', esc_html__('Rating', 'myhome-core'));

        $this->addAllRatingStyleControls();

        $this->endControlsSection();
    }

    private function addContactFormButtonStyleSection(): void
    {
        $this->startStyleControlsSection('contact_form_button', esc_html__('Contact Form Button', 'myhome-core'));

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'contact_form_button_typography',
                'label' => esc_html__('Typography', 'myhome-core'),
                'selector' => '{{WRAPPER}} .myhome-contact-form__button .myhome-button',
            ]
        );

        $this->add_responsive_control(
            'contact_form_button_height',
            [
                'label' => esc_html__('Button Height', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 30,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('contact_form_button_tabs');

        $this->start_controls_tab('contact_form_button_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'contact_form_button_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'contact_form_button_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('contact_form_button_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'contact_form_button_hover_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button:hover' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button:hover path' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'contact_form_button_hover_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-form__button .myhome-button:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }

    private function addContactButtonsStyleSection(): void
    {
        $this->startStyleControlsSection('contact_buttons_style', esc_html__('Contact Buttons', 'myhome-core'));

        $this->add_responsive_control(
            'contact_buttons_border_width',
            [
                'label' => esc_html__('Border Width', 'myhome-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__action-button' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                ],
            ]
        );

        $this->start_controls_tabs('contact_buttons_tabs');

        $this->start_controls_tab('contact_buttons_normal', ['label' => esc_html__('Normal', 'myhome-core')]);

        $this->add_control(
            'contact_buttons_bg',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__action-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'contact_buttons_color',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__action-button' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__action-button path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'contact_buttons_border_color',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__action-button' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('contact_buttons_hover', ['label' => esc_html__('Hover', 'myhome-core')]);

        $this->add_control(
            'contact_buttons_bg_hover',
            [
                'label' => esc_html__('Background', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__action-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'contact_buttons_color_hover',
            [
                'label' => esc_html__('Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__action-button:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .myhome-contact-user-box__action-button:hover path' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'contact_buttons_border_color_hover',
            [
                'label' => esc_html__('Border Color', 'myhome-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .myhome-contact-user-box__action-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->endControlsSection();
    }
}
