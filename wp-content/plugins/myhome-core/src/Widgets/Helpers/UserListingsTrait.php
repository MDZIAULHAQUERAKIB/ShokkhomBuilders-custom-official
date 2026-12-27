<?php

namespace Tangibledesign\MyHome\Widgets\Helpers;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Models\Term\CustomTerm;
use Tangibledesign\Framework\Models\User\User;
use Tangibledesign\Framework\Search\SearchModels;
use Tangibledesign\Framework\Widgets\Helpers\Controls\Control;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SearchFields\SortByControls;
use Tangibledesign\Framework\Widgets\Helpers\SelectRemoteControl;

trait UserListingsTrait
{
    use Control;
    use SortByControls;

    protected ?int $listingsNumber = null;

    abstract public function getUser(): ?User;

    protected function addUserListingsControls(): void
    {
        $this->addListingsTabsControl();

        $this->add_control(
            'listings_limit',
            [
                'label' => esc_html__('Limit', 'myhome-core'),
                'type' => Controls_Manager::NUMBER,
                'placeholder' => '6',
            ]
        );

        $this->addSortByControls();
    }

    protected function addListingsTabsControl(): void
    {
        $tabs = new Repeater();

        $tabs->add_control(
            'taxonomy',
            [
                'label' => esc_html__('Taxonomy', 'myhome-core'),
                'type' => Controls_Manager::SELECT,
                'options' => tdf_app('taxonomy_list'),
            ]
        );

        foreach (tdf_taxonomy_fields() as $taxonomyField) {
            $tabs->add_control(
                'term_' . $taxonomyField->getKey(),
                [
                    'label' => tdf_admin_string('term'),
                    'type' => SelectRemoteControl::TYPE,
                    'source' => $taxonomyField->getApiEndpoint(),
                    'multiple' => false,
                    'condition' => [
                        'taxonomy' => $taxonomyField->getKey(),
                    ]
                ]
            );
        }

        $this->add_control(
            'listings_tabs',
            [
                'label' => esc_html__('Tabs', 'myhome-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $tabs->get_controls(),
                'prevent_empty' => false,
            ]
        );
    }

    public function getListingsTabs(): Collection
    {
        $tabs = $this->get_settings_for_display('listings_tabs');
        if (!is_array($tabs) || empty($tabs)) {
            return tdf_collect();
        }

        return tdf_collect($tabs)->map(function ($tab) {
            $taxonomy = $tab['taxonomy'];
            if (empty($taxonomy)) {
                return false;
            }

            $term = $tab['term_' . $taxonomy];
            if (empty($term)) {
                return false;
            }

            return tdf_term_factory()->create((int)$term);
        })->filter(function ($term) {
            return $term instanceof CustomTerm;
        });
    }

    abstract public function getListingsLimit(): int;

    public function getListings(): Collection
    {
        $user = $this->getUser();
        if (!$user) {
            return tdf_collect();
        }

        $query = tdf_query_models()
            ->userIn($user->getId())
            ->take($this->getListingsLimit());

        $listings = $query->get();

        $this->listingsNumber = $query->getResultsNumber();

        return $listings;
    }

    protected function getSearchFilters(): array
    {
        $user = $this->getUser();
        if (!$user) {
            return [];
        }

        $filters = [];

        $filters[] = [
            'key' => 'users',
            'values' => [$user->getId()],
        ];

        return $filters;
    }

    public function getListingsNumber(): int
    {
        if ($this->listingsNumber === null) {
            $this->getListings();
        }

        return (int)$this->listingsNumber;
    }

    public function getListingsUsersIds(): array
    {
        $user = $this->getUser();
        if (!$user) {
            return [];
        }

        return [$user->getId()];
    }

    public function getTermsCount(): array
    {
        return (new SearchModels())
            ->getTermsCount($this->getSearchFilters());
    }

    public function getInitialTab(): string
    {
        if (empty($this->getListingsNumber()) && tdf_settings()->reviewsEnabled()) {
            return 'reviews';
        }

        return 'listings';
    }
}