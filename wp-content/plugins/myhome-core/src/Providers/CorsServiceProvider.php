<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;

class CorsServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        add_filter('mod_rewrite_rules', [$this, 'addCorsHeaders']);
    }

    /**
     * Add CORS headers for static files to .htaccess via mod_rewrite_rules filter
     *
     * @param string $rules Existing .htaccess rules
     * @return string Modified rules with CORS headers
     */
    public function addCorsHeaders(string $rules): string
    {
        $corsRules = $this->getCorsRules();
        return $corsRules . "\n" . $rules;
    }

    /**
     * Get CORS rules for static files
     *
     * @return string CORS rules for .htaccess
     */
    private function getCorsRules(): string
    {
        $corsRules = <<<EOD
# MyHome CORS Headers for Static Resources - IDX Broker Integration
<IfModule mod_headers.c>
    <FilesMatch "\.(ttf|ttc|otf|eot|woff|woff2|font\.css|css|js|gif|png|jpe?g|svg|svgz|ico|webp)$">
        Header set Access-Control-Allow-Origin "*"
        Header set Access-Control-Allow-Methods "GET, OPTIONS"
        Header set Access-Control-Allow-Headers "X-Requested-With"
        Header set Access-Control-Max-Age "86400"
    </FilesMatch>
</IfModule>
EOD;

        return apply_filters('myhome/cors/rules', $corsRules);
    }
}