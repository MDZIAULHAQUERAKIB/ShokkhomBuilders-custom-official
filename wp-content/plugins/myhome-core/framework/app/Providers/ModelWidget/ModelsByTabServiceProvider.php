<?php

namespace Tangibledesign\Framework\Providers\ModelWidget;

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Models\Term\Term;

class ModelsByTabServiceProvider extends ServiceProvider
{

    public function afterInitiation(): void
    {
        add_action('admin_post_'.tdf_prefix().'/modelWidget/queryByTab', [$this, 'response']);
        add_action('admin_post_nopriv_'.tdf_prefix().'/modelWidget/queryByTab', [$this, 'response']);
    }

    public function response(): void
    {
        $template = isset($_POST['template']) ? sanitize_key(wp_unslash($_POST['template'])) : '';
        if (empty($template)) {
            wp_die('Invalid template', '', 400);
        }

        $allowedTemplates = $this->getAllowedTemplates();
        if (!isset($allowedTemplates[$template])) {
            wp_die('Template not allowed', '', 400);
        }

        $templatePath = $this->resolveTemplatePath($allowedTemplates[$template]);
        if ($templatePath === null) {
            wp_die('Template not found', '', 404);
        }

        global ${tdf_short_prefix().'Models'};
        ${tdf_short_prefix().'Models'} = $this->getModels();

        load_template($templatePath, false);
        exit;
    }

    private function getAllowedTemplates(): array
    {
        $defaults = [
            'listing_grid_card' => 'listing_grid_card',
            'listing_carousel_card' => 'listing_carousel_card',
        ];

        $templates = apply_filters('tdf_model_widget_allowed_templates', $defaults);

        if (!is_array($templates)) {
            return $defaults;
        }

        return array_filter(
            $templates,
            static function ($template): bool {
                return is_string($template) && $template !== '';
            }
        );
    }

    private function resolveTemplatePath(string $template): ?string
    {
        $basePath = wp_normalize_path(trailingslashit(get_theme_file_path('templates/partials')));
        $path = wp_normalize_path(get_theme_file_path('templates/partials/'.$template.'.php'));

        if (!str_starts_with($path, $basePath) || !file_exists($path)) {
            return null;
        }

        return $path;
    }

    /**
     * @return Collection
     */
    public function getModels(): Collection
    {
        if (!isset($_POST['limit'], $_POST['tab'])) {
            return tdf_collect();
        }

        $limit = (int) $_POST['limit'];
        $tab = htmlspecialchars($_POST['tab']);
        $includeExcluded = !empty($_POST['includeExcluded']);
        $orderBy = $_POST['orderBy'] ?? 'newest';
        $featuredOnly = !empty($_POST['featuredOnly']);

        if ($tab === 'most_popular') {
            return $this->getMostPopular($limit, $includeExcluded, $orderBy);
        }

        if ($tab === 'recently_viewed') {
            return $this->getRecentlyViewed($limit, $includeExcluded, $orderBy);
        }

        if ($tab === 'all') {
            return $this->getAll($limit, $includeExcluded, $orderBy, $featuredOnly);
        }

        return $this->getByTerm($tab, $limit, $includeExcluded, $orderBy, $featuredOnly);
    }

    /**
     * @param  int  $limit
     * @param  bool  $includeExcluded
     * @param  string  $orderBy
     * @return Collection
     */
    private function getMostPopular(int $limit, bool $includeExcluded, string $orderBy = 'newest'): Collection
    {
        $query = tdf_query_models()
            ->mostPopular()
            ->orderBy($orderBy)
            ->take($limit);

        if (!$includeExcluded) {
            $query->notIn(tdf_app('models_excluded_from_search'));
        }

        return $query->get();
    }

    /**
     * @param  int  $limit
     * @param  bool  $includeExcluded
     * @param  string  $orderBy
     * @return Collection
     */
    private function getRecentlyViewed(int $limit, bool $includeExcluded, string $orderBy = 'newest'): Collection
    {
        $query = tdf_query_models()
            ->recentlyViewed()
            ->orderBy($orderBy)
            ->take($limit);

        if (!$includeExcluded) {
            $query->notIn(tdf_app('models_excluded_from_search'));
        }

        return $query->get();
    }

    /**
     * @param  int  $limit
     * @param  bool  $includeExcluded
     * @param  string  $orderBy
     * @param  bool  $featuredOnly
     * @return Collection
     */
    private function getAll(
        int $limit,
        bool $includeExcluded,
        string $orderBy = 'newest',
        bool $featuredOnly = false
    ): Collection {
        $query = tdf_query_models()
            ->orderBy($orderBy)
            ->take($limit);

        if (!$includeExcluded) {
            $query->notIn(tdf_app('models_excluded_from_search'));
        }

        if ($featuredOnly) {
            $query->featured();
        }

        return $query->get();
    }

    /**
     * @param  int  $termId
     * @param  int  $limit
     * @param  bool  $includeExcluded
     * @param  string  $orderBy
     * @param  bool  $featuredOnly
     * @return Collection
     * @noinspection PhpMissingParamTypeInspection
     */
    private function getByTerm(
        $termId,
        int $limit,
        bool $includeExcluded,
        string $orderBy = 'newest',
        bool $featuredOnly = false
    ): Collection {
        $term = tdf_term_factory()->create((int) $termId);
        if (!$term instanceof Term) {
            return tdf_collect();
        }

        $query = tdf_query_models()
            ->setTaxQuery([
                [
                    'taxonomy' => $term->getTaxonomyKey(),
                    'field' => 'term_id',
                    'operator' => 'IN',
                    'terms' => [$termId]
                ]
            ])
            ->orderBy($orderBy)
            ->take($limit);

        if (!$includeExcluded) {
            $query->notIn(tdf_app('models_excluded_from_search'));
        }

        if ($featuredOnly) {
            $query->featured();
        }

        return $query->get();
    }

}
