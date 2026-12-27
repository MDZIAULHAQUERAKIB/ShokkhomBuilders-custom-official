<?php

namespace Tangibledesign\Framework\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Search\SearchResultsViewHelper;
use Tangibledesign\Framework\Search\V2\SearchFieldSectionKeys;
use Tangibledesign\Framework\Search\V2\SearchFieldSectionsResolver;
use Tangibledesign\Framework\Search\V2\SearchMapService;
use Tangibledesign\Framework\Search\V2\SearchPopupDetailsService;
use Tangibledesign\Framework\Search\V2\SearchResultItemFormatter;
use Tangibledesign\Framework\Search\V2\SearchService;

class SearchV2ServiceProvider extends ServiceProvider
{
    public function initiation(): void
    {
        $this->container['search_v2_field_sections_resolver'] = static function () {
            return new SearchFieldSectionsResolver();
        };

        $this->container['search_v2_result_item_formatter'] = static function () {
            return new SearchResultItemFormatter();
        };

        $this->container['search_results_view_helper'] = static function () {
            return new SearchResultsViewHelper();
        };

        $this->container['search_v2_service'] = static function () {
            return new SearchService(
                tdf_app('search_v2_result_item_formatter'),
                tdf_app('search_results_view_helper')
            );
        };

        $this->container['search_v2_map_service'] = static function () {
            return new SearchMapService(
                tdf_app('search_v2_result_item_formatter')
            );
        };

        $this->container['search_v2_popup_service'] = static function () {
            return new SearchPopupDetailsService(
                tdf_app('search_v2_result_item_formatter')
            );
        };
    }

    public function afterInitiation(): void
    {
        add_filter(tdf_prefix() . '/core/sharedState', static function (array $sharedState) {
            $sharedState['searchV2'] = [
                'endpoints' => [
                    'results' => get_rest_url(null, 'myhome/v2/search/results'),
                    'map' => get_rest_url(null, 'myhome/v2/search/map'),
                    'popup' => get_rest_url(null, 'myhome/v2/search/popup'),
                ],
                'sections' => SearchFieldSectionKeys::all(),
            ];

            return $sharedState;
        });
    }
}
