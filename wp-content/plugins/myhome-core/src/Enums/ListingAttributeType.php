<?php

namespace Tangibledesign\MyHome\Enums;

enum ListingAttributeType
{
    public const ADDRESS = 'address';
    public const USER = 'user';
    public const PUBLISHED_DATE = 'published_date';
    public const PUBLISHED_DATE_DIFF = 'published_date_diff';
    public const UPDATED_DATE = 'updated_date';
    public const VIEWS = 'views';
    public const ACCOUNT_TYPE = 'account_type';

    public static function getLabels(): array
    {
        return [
            self::ADDRESS => esc_html__('Address', 'myhome-core'),
            self::USER => esc_html__('User', 'myhome-core'),
            self::PUBLISHED_DATE => esc_html__('Published Date', 'myhome-core'),
            self::PUBLISHED_DATE_DIFF => esc_html__('Published Date Diff', 'myhome-core'),
            self::UPDATED_DATE => esc_html__('Updated Date', 'myhome-core'),
            self::VIEWS => esc_html__('Views', 'myhome-core'),
            self::ACCOUNT_TYPE => esc_html__('Account Type', 'myhome-core'),
        ];
    }
}
