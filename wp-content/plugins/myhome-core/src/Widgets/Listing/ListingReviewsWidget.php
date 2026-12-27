<?php

namespace Tangibledesign\MyHome\Widgets\Listing;

use Tangibledesign\Framework\Interfaces\HasReviewsInterface;
use Tangibledesign\Framework\Widgets\Helpers\BaseModelSingleWidget;
use Tangibledesign\MyHome\Traits\Widgets\RatingContentControlsTrait;
use Tangibledesign\MyHome\Traits\Widgets\ReviewsContentControlsTrait;
use Tangibledesign\MyHome\Traits\Widgets\ReviewsStyleControlsTrait;

class ListingReviewsWidget extends BaseModelSingleWidget
{
    use ReviewsStyleControlsTrait;
    use ReviewsContentControlsTrait;
    use RatingContentControlsTrait;

    public function getKey(): string
    {
        return 'listing_reviews';
    }

    public function getName(): string
    {
        return esc_html__('Listing Reviews', 'myhome-core');
    }

    protected function loadTemplate(): void
    {
        get_template_part('templates/widgets/shared/reviews/reviews_widget');
    }


    public function get_style_depends(): array
    {
        return ['photo-swipe'];
    }

    protected function register_controls(): void
    {
        $this->addContentSection();

        $this->addRatingContentSection();

        $this->addReviewsBaseListStyleSection();

        $this->addReviewStyleSection();

        $this->addReviewFormStyleSection();

        $this->addReviewsModalStyleSection();

        $this->addUserAvatarPlaceholderStyleSection();

        $this->addVisibilitySection();
    }

    private function addContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addInitialReviewsNumberControl();

        $this->addReviewsLimitControl();

        $this->addInitialRatingControl();

        $this->endControlsSection();
    }

    public function getReviewType(): string
    {
        return tdf_model_post_type();
    }

    public function getReviewSubjectId(): int
    {
        $model = $this->getModel();
        if (!$model) {
            return 0;
        }

        return $model->getId();
    }

    public function getReviewSubject(): ?HasReviewsInterface
    {
        $model = $this->getModel();

        return $model instanceof HasReviewsInterface ? $model : null;
    }
}