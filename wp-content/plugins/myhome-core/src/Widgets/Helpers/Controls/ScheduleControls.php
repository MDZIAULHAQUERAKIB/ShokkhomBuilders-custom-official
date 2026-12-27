<?php

namespace Tangibledesign\MyHome\Widgets\Helpers\Controls;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;

trait ScheduleControls
{
    use Control;

    protected function addScheduleControl(): void
    {
        $schedule = new Repeater();

        $schedule->add_control(
            'label',
            [
                'label' => esc_html__('Label', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Monday - Friday', 'myhome-core'),
                'label_block' => true,
            ]
        );

        $schedule->add_control(
            'hours',
            [
                'label' => esc_html__('Hours', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('9:00 AM - 6:00 PM', 'myhome-core'),
                'label_block' => true,
            ]
        );

        $schedule->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'myhome-core'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Regular Business Hours', 'myhome-core'),
                'label_block' => true,
            ]
        );

        $schedule->add_control(
            'is_featured',
            [
                'label' => esc_html__('Featured', 'myhome-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'myhome-core'),
                'label_off' => esc_html__('No', 'myhome-core'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'schedule_items',
            [
                'label' => esc_html__('Schedule Items', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $schedule->get_controls(),
                'default' => [
                    [
                        'label' => esc_html__('Monday - Friday', 'myhome-core'),
                        'hours' => esc_html__('9:00 AM - 6:00 PM', 'myhome-core'),
                        'description' => esc_html__('Regular Business Hours', 'myhome-core'),
                        'is_featured' => '',
                    ],
                    [
                        'label' => esc_html__('Saturday', 'myhome-core'),
                        'hours' => esc_html__('10:00 AM - 4:00 PM', 'myhome-core'),
                        'description' => esc_html__('Weekend Viewings', 'myhome-core'),
                        'is_featured' => '',
                    ],
                    [
                        'label' => esc_html__('Sunday', 'myhome-core'),
                        'hours' => esc_html__('By Appointment', 'myhome-core'),
                        'description' => esc_html__('Flexible Scheduling', 'myhome-core'),
                        'is_featured' => '',
                    ],
                    [
                        'label' => esc_html__('Emergency Support', 'myhome-core'),
                        'hours' => esc_html__('24/7', 'myhome-core'),
                        'description' => esc_html__('Always Here for You', 'myhome-core'),
                        'is_featured' => 'yes',
                    ],
                ],
                'title_field' => '{{{ label }}}',
            ]
        );
    }

    public function getScheduleItems(): Collection
    {
        $scheduleItems = $this->get_settings_for_display('schedule_items');

        if (empty($scheduleItems) || !is_array($scheduleItems)) {
            return tdf_collect();
        }

        return tdf_collect($scheduleItems);
    }
}