<?php

namespace Tangibledesign\Framework\Providers;

use Tangibledesign\Framework\Core\Collection;
use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Models\Template\TemplateType\TemplateType;
use Tangibledesign\Framework\Queries\QueryPosts;

class BackendApiServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        $this->registerAction('layouts');
    }

    private function registerAction(string $method): void
    {
        add_action('admin_post_tdf/api/' . $method, [$this, $method]);
        add_action('admin_post_nopriv_tdf/api/' . $method, [$this, $method]);
    }

    private function response(Collection $output): void
    {
        $this->jsonResponse($output);
    }

    private function handleInclude(QueryPosts $query): void
    {
        if (isset($_REQUEST['include'])) {
            $include = is_array($_REQUEST['include']) ? $_REQUEST['include'] : [$_REQUEST['include']];
            $query->in($include);
        }
    }

    public function layouts(): void
    {
        $query = tdf_query_templates(TemplateType::LAYOUT);

        $this->handleInclude($query);

        $this->response($query->get());
    }

}
