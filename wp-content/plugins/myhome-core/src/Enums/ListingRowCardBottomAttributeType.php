<?php

namespace Tangibledesign\MyHome\Enums;

enum ListingRowCardBottomAttributeType
{
    public const NONE = 'none';
    public const USER = 'user';
    public const VIEWS = 'views';
    public const PUBLISH_DATE = 'publish_date';
    public const PUBLISH_DATE_DIFF = 'publish_date_diff';
    public const MAIN_VALUE = 'main_value';

    public static function getLabels(): array
    {
        return [
            self::NONE => esc_html__('None', 'myhome-core'),
            self::MAIN_VALUE => esc_html__('Main Value', 'myhome-core'),
            self::USER => esc_html__('User', 'myhome-core'),
            self::VIEWS => esc_html__('Views', 'myhome-core'),
            self::PUBLISH_DATE => esc_html__('Publish Date', 'myhome-core'),
            self::PUBLISH_DATE_DIFF => esc_html__('Publish Date Difference', 'myhome-core'),
        ];
    }
}