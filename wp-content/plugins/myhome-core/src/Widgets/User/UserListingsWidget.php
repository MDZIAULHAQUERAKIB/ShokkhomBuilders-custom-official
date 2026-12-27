<?php

namespace Tangibledesign\MyHome\Widgets\User;

use Tangibledesign\MyHome\Widgets\Helpers\Controls\ListingCardStyleControls;
use Tangibledesign\MyHome\Widgets\Helpers\UserListingsTrait;
use Tangibledesign\Framework\Widgets\Helpers\BaseUserWidget;
use Tangibledesign\Framework\Widgets\Helpers\HasUser;

class UserListingsWidget extends BaseUserWidget
{
    use UserListingsTrait;
    use HasUser;
    use ListingCardStyleControls;

    public function getKey(): string
    {
        return 'user_listings';
    }

    public function getName(): string
    {
        return esc_html__('User Listings', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->addGeneralContentSection();

        $this->addListingCardStyleSection();

        $this->addVisibilitySection();
    }

    private function addGeneralContentSection(): void
    {
        $this->startContentControlsSection();

        $this->addUserListingsControls();

        $this->endControlsSection();
    }

    public function getListingsLimit(): int
    {
        $limit = (int)$this->get_settings_for_display('listings_limit');
        if (empty($limit)) {
            return 12;
        }

        return $limit;
    }
}