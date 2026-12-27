<?php

namespace Tangibledesign\MyHome\Widgets\General;

use Tangibledesign\Framework\Widgets\Helpers\BaseGeneralWidget;
use Tangibledesign\Framework\Widgets\Helpers\Controls\QueryPostsControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\BoxArrowStyleControls;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\ButtonTypeControl;
use Tangibledesign\MyHome\Widgets\Helpers\Controls\HeadingControls;

class PostCarouselWidget extends BaseGeneralWidget
{
    use HeadingControls;
    use QueryPostsControl;
    use ButtonTypeControl;
    use BoxArrowStyleControls;

    /**
     * @return string
     */
    public function getKey(): string
    {
        return 'post_carousel';
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return esc_html__('Post carousel', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addHeadingControls();

        $this->addButtonTypeControl();

        $this->addQueryPostsControls();

        $this->endControlsSection();

        $this->addBoxArrowStyleSection();
    }

}