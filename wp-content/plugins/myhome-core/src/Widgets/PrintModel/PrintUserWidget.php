<?php

namespace Tangibledesign\MyHome\Widgets\PrintModel;

use Tangibledesign\Framework\Widgets\Helpers\Controls\MarginControl;
use Tangibledesign\Framework\Widgets\Helpers\Controls\SimpleLabelControl;

class PrintUserWidget extends BasePrintModelWidget
{
    use SimpleLabelControl;
    use MarginControl;

    /**
     * @return string
     */
    public function getKey(): string
    {
        return 'print_user';
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return esc_html__('User', 'myhome-core');
    }

    protected function register_controls(): void
    {
        $this->startContentControlsSection();

        $this->addLabelControl();

        $this->addMarginControl('.myhome-print-user-wrapper');

        $this->endControlsSection();
    }

}