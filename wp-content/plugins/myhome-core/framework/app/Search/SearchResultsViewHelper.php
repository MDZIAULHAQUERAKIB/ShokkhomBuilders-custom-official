<?php

namespace Tangibledesign\Framework\Search;

use Tangibledesign\Framework\Core\Collection;

class SearchResultsViewHelper
{
    public const VIEW_CARD = 'card';
    public const VIEW_ROW = 'row';

    public const TEMPLATE_CARD = 'templates/widgets/general/search/partials/search_results_card';
    public const TEMPLATE_ROW = 'templates/widgets/general/search/partials/search_results_row';

    /**
     * @var string[]
     */
    private array $allowedTemplates = [
        self::TEMPLATE_CARD,
        self::TEMPLATE_ROW,
        'templates/partials/search_results_card_regular',
        'templates/partials/search_results_card_small',
        'templates/partials/search_results_simple_card',
        'templates/partials/search_results_row',
        'templates/partials/search_results_row_regular',
        'templates/partials/search_results_row_regular_v2',
    ];

    public function normalizeView(string $view, string $default = self::VIEW_ROW): string
    {
        if ($view === self::VIEW_ROW) {
            return self::VIEW_ROW;
        }

        if ($view === self::VIEW_CARD) {
            return self::VIEW_CARD;
        }

        return $default === self::VIEW_ROW ? self::VIEW_ROW : self::VIEW_CARD;
    }

    public function getTemplatePath(string $view, string $default = self::VIEW_ROW): string
    {
        $normalizedView = $this->normalizeView($view, $default);

        if ($normalizedView === self::VIEW_CARD) {
            return self::TEMPLATE_CARD;
        }

        return self::TEMPLATE_ROW;
    }

    public function getViewFromTemplate(string $template, string $default = self::VIEW_ROW): string
    {
        if ($template === self::TEMPLATE_CARD) {
            return self::VIEW_CARD;
        }

        if ($template === self::TEMPLATE_ROW) {
            return self::VIEW_ROW;
        }

        if (str_contains($template, 'card')) {
            return self::VIEW_CARD;
        }

        if (str_contains($template, 'row')) {
            return self::VIEW_ROW;
        }

        return $this->normalizeView($default, self::VIEW_ROW);
    }

    public function getUrlPartials(array $filters, array $params, string $template = ''): Collection
    {
        $urlPartials = tdf_collect();

        foreach (tdf_app('search_url_modifiers') as $searchUrlModifier) {
            /* @var SearchUrlModifier $searchUrlModifier */
            $urlPartials[] = $searchUrlModifier->geSearchUrlPartials($filters, $params);
        }

        return apply_filters(
            tdf_prefix() . '/search/urlPartials',
            $urlPartials,
            $template
        );
    }

    public function buildUrlFromPartials(Collection $urlPartials): string
    {
        $url = apply_filters(
            tdf_prefix() . '/term/url',
            $urlPartials
                ->filter(static function ($urlPartial) {
                    return !empty($urlPartial);
                })
                ->implode('&'),
            false,
            false
        );

        if (tdf_settings()->prettyUrls()) {
            return $url !== '?=' ? $url : '';
        }

        if (!empty($url) && !str_contains($url, '?')) {
            $url = '?' . $url;
        }

        return $url !== '?=' ? $url : '';
    }

    public function buildUrl(array $filters, array $params, string $template = ''): string
    {
        return $this->buildUrlFromPartials(
            $this->getUrlPartials($filters, $params, $template)
        );
    }

    public function buildUrlForView(array $filters, array $params, string $view, string $defaultView = self::VIEW_ROW): string
    {
        return $this->buildUrl(
            $filters,
            $params,
            $this->getTemplatePath($view, $defaultView)
        );
    }

    public function renderTemplate(array $modelIds, string $template): string
    {
        if (empty($modelIds)) {
            return '';
        }

        global ${tdf_short_prefix() . 'CurrentListings'};
        ${tdf_short_prefix() . 'CurrentListings'} = tdf_query_models()
            ->in($modelIds)
            ->orderByIn()
            ->get();

        if (!in_array($template, $this->allowedTemplates, true)) {
            $template = self::TEMPLATE_ROW;
        }

        ob_start();
        get_template_part($template);
        return (string) ob_get_clean();
    }

    public function renderView(array $modelIds, string $view, string $defaultView = self::VIEW_ROW): string
    {
        return $this->renderTemplate(
            $modelIds,
            $this->getTemplatePath($view, $defaultView)
        );
    }
}
