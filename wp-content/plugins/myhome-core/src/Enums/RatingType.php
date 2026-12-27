<?php

namespace Tangibledesign\MyHome\Enums;

enum RatingType
{
    public const LISTING = 'listing';
    public const USER = 'user';

    public static function getLabels(): array
    {
        return [
            self::LISTING => esc_html__('Listing', 'myhome-core'),
            self::USER => esc_html__('User', 'myhome-core'),
        ];
    }
}
