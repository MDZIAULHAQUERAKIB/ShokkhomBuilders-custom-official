<?php


namespace Tangibledesign\MyHome\Providers\Listing;


use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Models\Model;
use Tangibledesign\Framework\Models\Template\TemplateType\ModelSingleTemplateType;


/**
 * Class ListingServiceProvider
 * @package Tangibledesign\MyHome\Providers
 */
class ListingServiceProvider extends ServiceProvider
{

    public function afterInitiation(): void
    {
        add_filter('myhome/templateType/user', static function ($user, $templateType) {
            if (!$templateType instanceof ModelSingleTemplateType) {
                return $user;
            }

            global $mhModel;
            if (!$mhModel instanceof Model) {
                return false;
            }

            return $mhModel->getUser();
        }, 10, 2);

        add_filter('myhome/button/destinations', static function (array $destinations) {
            $destinations[] = [
                'id' => 'listing_archive',
                'name' => esc_html__('Listing Archive', 'myhome-core'),
            ];

            return $destinations;
        });

        add_filter('myhome/button/destination', static function ($output, $destination) {
            if ($destination !== 'listing_archive') {
                return $output;
            }

            return get_post_type_archive_link(tdf_model_post_type());
        }, 10, 2);

        add_action('myhome/model/update', static function ($listing, $isBackend) {
            if (!$isBackend) {
                return;
            }

            if (!$listing instanceof Model) {
                return;
            }

            $isFeatured = !empty($_POST[Model::FEATURED]) ? 1 : 0;
            $listing->setFeatured($isFeatured);
        }, 10, 2);

        add_filter('myhome/modelForm/name', static function () {
            return tdf_string('listing_name');
        });
    }

}