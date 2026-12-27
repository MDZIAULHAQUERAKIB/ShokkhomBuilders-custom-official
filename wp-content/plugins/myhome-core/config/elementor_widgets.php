<?php

use Tangibledesign\Framework\Widgets\General\LogoWidget;
use Tangibledesign\Framework\Widgets\General\MapWidget;
use Tangibledesign\Framework\Widgets\TemplateLoaderWidget;
use Tangibledesign\MyHome\Widgets\BlogArchive\BlogArchiveWidget;
use Tangibledesign\MyHome\Widgets\BlogArchive\BlogCategoriesArchiveWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\BlogPostAuthorWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\BlogPostCategoriesWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\BlogPostCommentsWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\BlogPostContentWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\BlogPostFeaturedImageWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\BlogPostMetaWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\BlogPostTitleWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\BlogPostWidget;
use Tangibledesign\MyHome\Widgets\BlogPost\RelatedBlogPostsCarouselWidget;
use Tangibledesign\MyHome\Widgets\General\AccordionWidget;
use Tangibledesign\MyHome\Widgets\General\AddressWidget;
use Tangibledesign\MyHome\Widgets\General\BlogCategoriesWidget;
use Tangibledesign\MyHome\Widgets\General\BlogKeywordSearchWidget;
use Tangibledesign\MyHome\Widgets\General\BlogPostListWidget;
use Tangibledesign\MyHome\Widgets\General\BreadcrumbsWidget;
use Tangibledesign\MyHome\Widgets\General\ButtonWidget;
use Tangibledesign\MyHome\Widgets\General\CompareAreaWidget;
use Tangibledesign\MyHome\Widgets\General\ContactFormWidget;
use Tangibledesign\MyHome\Widgets\General\CopyrightsWidget;
use Tangibledesign\MyHome\Widgets\General\DynamicTitleWidget;
use Tangibledesign\MyHome\Widgets\General\EmailWidget;
use Tangibledesign\MyHome\Widgets\General\FooterListingListWidget;
use Tangibledesign\MyHome\Widgets\General\HeadingWidget;
use Tangibledesign\MyHome\Widgets\General\IdxPluginConsoleWidget;
use Tangibledesign\MyHome\Widgets\General\LinksSidebarWidget;
use Tangibledesign\MyHome\Widgets\General\ListingCarouselWidget;
use Tangibledesign\MyHome\Widgets\General\ListingCarouselWithTabsWidget;
use Tangibledesign\MyHome\Widgets\General\ListingListV2Widget;
use Tangibledesign\MyHome\Widgets\General\ListingListWidget;
use Tangibledesign\MyHome\Widgets\General\ListingListWithTabsV2Widget;
use Tangibledesign\MyHome\Widgets\General\ListingListWithTabsWidget as ListingListWithTabsWidgetAlias;
use Tangibledesign\MyHome\Widgets\General\ListingNameWidget;
use Tangibledesign\MyHome\Widgets\General\MortgageCalculatorWidget;
use Tangibledesign\MyHome\Widgets\General\MenuWidget;
use Tangibledesign\MyHome\Widgets\General\PhoneWidget;
use Tangibledesign\MyHome\Widgets\General\PostCarouselWidget;
use Tangibledesign\MyHome\Widgets\General\PostsSidebarWidget;
use Tangibledesign\MyHome\Widgets\General\QuoteWidget;
use Tangibledesign\MyHome\Widgets\General\SearchFormWidget;
//use Tangibledesign\MyHome\Widgets\General\Search\SearchMapWidget;
use Tangibledesign\MyHome\Widgets\General\Search\SearchMapV2Widget;
use Tangibledesign\MyHome\Widgets\General\Search\SearchVerticalWidget;
//use Tangibledesign\MyHome\Widgets\General\Search\SearchWidget;
use Tangibledesign\MyHome\Widgets\General\SimpleListWidget;
use Tangibledesign\MyHome\Widgets\General\SimpleMenuWidget;
use Tangibledesign\MyHome\Widgets\General\ServicesWidget;
use Tangibledesign\MyHome\Widgets\General\ScheduleWidget;
use Tangibledesign\MyHome\Widgets\General\FaqWidget;
use Tangibledesign\MyHome\Widgets\General\SocialProfilesWidget;
use Tangibledesign\MyHome\Widgets\General\SpacerWidget;
use Tangibledesign\MyHome\Widgets\General\TestimonialsWidget;
use Tangibledesign\MyHome\Widgets\General\StatsV2Widget;
use Tangibledesign\MyHome\Widgets\General\StatsWidget;
use Tangibledesign\MyHome\Widgets\General\TagCloudWidget;
use Tangibledesign\MyHome\Widgets\General\TeamRosterWidget;
use Tangibledesign\MyHome\Widgets\General\TermListWidget;
use Tangibledesign\MyHome\Widgets\General\CustomCardListWidget;
use Tangibledesign\MyHome\Widgets\General\TestimonialListWidget;
use Tangibledesign\MyHome\Widgets\General\TestimonialsV2Widget;
use Tangibledesign\MyHome\Widgets\General\UserProfilesWidget;
use Tangibledesign\MyHome\Widgets\General\UserProfileV2Widget;
use Tangibledesign\MyHome\Widgets\Listing\ListingAddressWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingAttachmentsWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingAttributesV3Widget;
use Tangibledesign\MyHome\Widgets\Listing\ListingAttributesV4Widget;
use Tangibledesign\MyHome\Widgets\Listing\ListingDescriptionWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingEmbedFieldWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingFeaturesWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingGalleryV2Widget;
use Tangibledesign\MyHome\Widgets\Listing\ListingGalleryV3Widget;
use Tangibledesign\MyHome\Widgets\Listing\ListingGalleryWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingLinkFieldWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingMapWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingAttributesWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingPricePerNumberWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingPriceWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingReviewsWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingRichTextFieldWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingSocialsWidget;
use Tangibledesign\MyHome\Widgets\Listing\ContactUserBoxWidget;
use Tangibledesign\MyHome\Widgets\Listing\RelatedListingsWidget;
use Tangibledesign\MyHome\Widgets\Listing\ListingUserListingsWidget;
use Tangibledesign\MyHome\Widgets\User\RatingUserWidget;
use Tangibledesign\MyHome\Widgets\User\UserBoxWidget;
use Tangibledesign\MyHome\Widgets\User\UserDescriptionWidget;
use Tangibledesign\MyHome\Widgets\User\UserElementsWidget;
use Tangibledesign\MyHome\Widgets\User\UserImageWidget;
use Tangibledesign\MyHome\Widgets\User\UserListingsWidget;
use Tangibledesign\MyHome\Widgets\User\UserPhoneWidget;
use Tangibledesign\MyHome\Widgets\User\UserReviewsWidget;
use Tangibledesign\MyHome\Widgets\User\UserShowcaseWidget;
use Tangibledesign\MyHome\Widgets\User\UserSocialsWidget;
use Tangibledesign\MyHome\Widgets\User\UserWebsite;

add_filter('tdf/widgets', static function (array $widgets) {
    return array_merge($widgets, [
        HeadingWidget::class,
        QuoteWidget::class,
        IdxPluginConsoleWidget::class,
        TemplateLoaderWidget::class,
        BlogPostListWidget::class,
        AccordionWidget::class,
        ButtonWidget::class,
        SpacerWidget::class,
        SocialProfilesWidget::class,
        ContactFormWidget::class,
        LogoWidget::class,
        SimpleMenuWidget::class,
        CopyrightsWidget::class,
        MapWidget::class,
        PhoneWidget::class,
        AddressWidget::class,
        EmailWidget::class,
        LinksSidebarWidget::class,
        ListingCarouselWithTabsWidget::class,
        UserProfileV2Widget::class,
        BreadcrumbsWidget::class,
        CompareAreaWidget::class,
        MenuWidget::class,
        ListingListWithTabsWidgetAlias::class,
        TestimonialsV2Widget::class,
        UserProfilesWidget::class,
        FooterListingListWidget::class,
        BlogCategoriesWidget::class,
        TagCloudWidget::class,
        PostsSidebarWidget::class,
        BlogKeywordSearchWidget::class,
        ListingListWidget::class,
        ListingListV2Widget::class,
        ListingCarouselWidget::class,
        ListingListWithTabsV2Widget::class,
        TermListWidget::class,
        CustomCardListWidget::class,
        TestimonialListWidget::class,
        PostCarouselWidget::class,
        StatsV2Widget::class,
        StatsWidget::class,
        SearchFormWidget::class,
        ServicesWidget::class,
        ScheduleWidget::class,
        FaqWidget::class,
        TestimonialsWidget::class,
        TeamRosterWidget::class,
        SimpleListWidget::class,
        DynamicTitleWidget::class,
        SearchVerticalWidget::class,
        SearchMapV2Widget::class,
        /**
         * Listing
         */
        ListingPricePerNumberWidget::class,
        ListingAttributesWidget::class,
        ListingGalleryWidget::class,
        ListingGalleryV2Widget::class,
        ListingGalleryV3Widget::class,
        ListingDescriptionWidget::class,
        ListingAttributesWidget::class,
        ListingEmbedFieldWidget::class,
        ListingMapWidget::class,
        ListingUserListingsWidget::class,
        ListingAddressWidget::class,
        MortgageCalculatorWidget::class,
        ListingAttachmentsWidget::class,
        RelatedListingsWidget::class,
        ListingSocialsWidget::class,
        ListingNameWidget::class,
        ListingAttributesV3Widget::class,
        ListingPriceWidget::class,
        ListingFeaturesWidget::class,
        ContactUserBoxWidget::class,
        ListingLinkFieldWidget::class,
        ListingRichTextFieldWidget::class,
        ListingAttributesV4Widget::class,
        ListingReviewsWidget::class,
        /**
         * User
         */
        UserShowcaseWidget::class,
        UserBoxWidget::class,
        UserListingsWidget::class,
        UserWebsite::class,
        UserSocialsWidget::class,
        UserReviewsWidget::class,
        RatingUserWidget::class,
        UserDescriptionWidget::class,
        UserElementsWidget::class,
        UserPhoneWidget::class,
        /**
         * Blog
         */
        BlogArchiveWidget::class,
        BlogCategoriesArchiveWidget::class,
        /**
         * Post
         */
        BlogPostAuthorWidget::class,
        BlogPostCategoriesWidget::class,
        BlogPostCommentsWidget::class,
        BlogPostContentWidget::class,
        BlogPostFeaturedImageWidget::class,
        BlogPostMetaWidget::class,
        BlogPostTitleWidget::class,
        RelatedBlogPostsCarouselWidget::class,
        BlogPostWidget::class,
        UserImageWidget::class,
    ]);
});
