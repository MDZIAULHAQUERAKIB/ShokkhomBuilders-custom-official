<?php

namespace Tangibledesign\MyHome\Providers\Search;

use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Search\V2\SearchMapRequest;
use Tangibledesign\Framework\Search\V2\SearchRequest;
use WP_REST_Request;

class SearchListingsV2ServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        add_action('rest_api_init', function () {
            register_rest_route('myhome/v2', '/search/results', [
                'methods' => ['GET', 'POST'],
                'callback' => [$this, 'results'],
                'permission_callback' => '__return_true',
            ]);

            register_rest_route('myhome/v2', '/search/map', [
                'methods' => ['GET', 'POST'],
                'callback' => [$this, 'map'],
                'permission_callback' => '__return_true',
            ]);

            register_rest_route('myhome/v2', '/search/popup', [
                'methods' => ['GET', 'POST'],
                'callback' => [$this, 'popup'],
                'permission_callback' => '__return_true',
            ]);
        });
    }

    public function results(WP_REST_Request $request): array
    {
        $payload = $request->get_json_params();
        if (!is_array($payload)) {
            $payload = [];
        }

        $payload = array_merge($request->get_params(), $payload);

        return tdf_app('search_v2_service')->search(
            SearchRequest::fromArray($payload)
        );
    }

    public function map(WP_REST_Request $request): array
    {
        $payload = $request->get_json_params();
        if (!is_array($payload)) {
            $payload = [];
        }

        $payload = array_merge($request->get_params(), $payload);

        return tdf_app('search_v2_map_service')->search(
            SearchMapRequest::fromArray($payload)
        );
    }

    public function popup(WP_REST_Request $request): array
    {
        $payload = $request->get_json_params();
        if (!is_array($payload)) {
            $payload = [];
        }

        $payload = array_merge($request->get_params(), $payload);

        return tdf_app('search_v2_popup_service')->get(
            (int) ($payload['listingId'] ?? $payload['id'] ?? 0),
            (int) ($payload['resultPage'] ?? 0)
        );
    }
}
