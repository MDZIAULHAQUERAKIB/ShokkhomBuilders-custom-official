<?php

namespace Tangibledesign\MyHome\Providers\Settings;

use Tangibledesign\Framework\Core\Settings\SettingKey;

class Settings extends \Tangibledesign\Framework\Core\Settings\Settings
{
    public const SHOW_IDX_MLS_INTEGRATION = 'show_idx_mls_integration';

    public static function getBasicSettings(): array
    {
        return [
            SettingKey::LOGO,
            SettingKey::INVERSE_LOGO,
            SettingKey::HOMEPAGE,
            SettingKey::MAIL,
            SettingKey::PHONE,
            SettingKey::ADDRESS,
            SettingKey::COPYRIGHTS_TEXT,
            SettingKey::FACEBOOK_PROFILE,
            SettingKey::INSTAGRAM_PROFILE,
            SettingKey::TWITTER_PROFILE,
            SettingKey::LINKED_IN_PROFILE,
            SettingKey::YOU_TUBE_PROFILE,
            SettingKey::TIKTOK_PROFILE,
            SettingKey::TELEGRAM_PROFILE,
            SettingKey::FACEBOOK_API_KEY,
            SettingKey::DECIMAL_SEPARATOR,
            SettingKey::THOUSANDS_SEPARATOR,
            SettingKey::BREADCRUMBS,
            SettingKey::PRETTY_URLS,
            SettingKey::EXCLUDE_FROM_SEARCH,
            SettingKey::DELETE_MODEL_IMAGES_ON_DELETE,
            SettingKey::AUTO_GENERATE_MODEL_TITLE,
            SettingKey::KEYWORD_SEARCH_DESCRIPTION,
            SettingKey::KEYWORD_SEARCH_TERMS,
            SettingKey::SEARCH_DEFAULT_TITLE,
            SettingKey::SEARCH_DEFAULT_DESCRIPTION,
            SettingKey::SEARCH_TITLE_FIELDS,
            SettingKey::SECOND_SEARCH_TITLE_FIELDS,
            SettingKey::SEARCH_OVERRIDE_TITLE_TAG,
            SettingKey::COMPARE_MODELS,
            SettingKey::QUICK_VIEW,
            SettingKey::LISTING_LINK_TARGET,
            SettingKey::MAP_MODE,
            SettingKey::GOOGLE_MAPS_API_KEY,
            SettingKey::GOOGLE_MAP_ID,
            SettingKey::GOOGLE_PLACES_EDITOR_API,
            SettingKey::LOCATIONIQ_API_KEY,
            SettingKey::MAP_LANGUAGE,
            SettingKey::LOCATIONIQ_LANGUAGE,
            SettingKey::MAP_ZOOM_LEVEL,
            SettingKey::MAP_INITIAL_LOCATION,
            SettingKey::MAP_DEFAULT_RADIUS,
            SettingKey::MAP_RADIUS_UNIT,
            SettingKey::MAP_PROVIDER,
            SettingKey::REVIEWS_ENABLED,
            SettingKey::REVIEWS_MODERATION_ENABLED,
            SettingKey::REVIEWS_THUMBS_ENABLED,
            SettingKey::REVIEWS_IMAGES_ENABLED,
            SettingKey::REVIEWS_IMAGES_NUMBER,
            SettingKey::REVIEWS_IMAGES_SIZE,
            SettingKey::REVIEWS_ALLOW_GUESTS,
            SettingKey::REVIEW_MIN_LENGTH,
            SettingKey::REVIEW_MAX_LENGTH,
            SettingKey::REVIEW_CUTOFF_LENGTH,
            SettingKey::DELETE_REVIEW_IMAGES_ON_DELETE,
            SettingKey::SINGLE_REVIEW_PER_MODEL,
        ];
    }

    public static function getAdvancedSettings(): array
    {
        return [
            SettingKey::DISABLE_DEMO_IMPORTER,
            self::SHOW_IDX_MLS_INTEGRATION,
            SettingKey::ADDITIONAL_SEARCH_PAGES,
            SettingKey::BLOG_PAGE,
            SettingKey::ERROR_PAGE,
            SettingKey::CONTACT_USER_FORM,
            SettingKey::COMPARE_PAGE,
            SettingKey::ENABLE_CACHE,
            SettingKey::CACHE_DURATION,
        ];
    }

    public function setShowIdxMlsIntegration($show): void
    {
        $this->setSetting(self::SHOW_IDX_MLS_INTEGRATION, (int) $show);
    }

    public function showIdxMlsIntegrationPage(): bool
    {
        $show = $this->getSetting(self::SHOW_IDX_MLS_INTEGRATION);

        return $show === null || !empty((int) $show);
    }
}
