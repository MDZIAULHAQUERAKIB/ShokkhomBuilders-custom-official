<?php

namespace Tangibledesign\MyHome\Providers;

use Tangibledesign\Framework\Core\ServiceProvider;

class SpacerStylesServiceProvider extends ServiceProvider
{
    public function afterInitiation(): void
    {
        // Hook to generate spacer styles
        add_action('wp_head', [$this, 'generateSpacerStyles'], 99);
    }

    public function generateSpacerStyles(): void
    {
        ?>
        <style id="myhome-spacer-styles">
            /* MyHome Spacer - Desktop styles */
            .myhome-spacer--hero {
                height: var(--e-global-myhome-spacer-hero, 120px);
            }
            .myhome-spacer--extra-large {
                height: var(--e-global-myhome-spacer-extra-large, 90px);
            }
            .myhome-spacer--large {
                height: var(--e-global-myhome-spacer-large, 60px);
            }
            .myhome-spacer--medium {
                height: var(--e-global-myhome-spacer-medium, 30px);
            }
            .myhome-spacer--small {
                height: var(--e-global-myhome-spacer-small, 20px);
            }
            .myhome-spacer--tiny {
                height: var(--e-global-myhome-spacer-tiny, 10px);
            }

            /* MyHome Spacer - Tablet styles */
            @media (max-width: 1024px) {
                .myhome-spacer--hero {
                    height: var(--e-global-myhome-spacer-hero-tablet, var(--e-global-myhome-spacer-hero, 90px));
                }
                .myhome-spacer--extra-large {
                    height: var(--e-global-myhome-spacer-extra-large-tablet, var(--e-global-myhome-spacer-extra-large, 60px));
                }
                .myhome-spacer--large {
                    height: var(--e-global-myhome-spacer-large-tablet, var(--e-global-myhome-spacer-large, 45px));
                }
                .myhome-spacer--medium {
                    height: var(--e-global-myhome-spacer-medium-tablet, var(--e-global-myhome-spacer-medium, 25px));
                }
                .myhome-spacer--small {
                    height: var(--e-global-myhome-spacer-small-tablet, var(--e-global-myhome-spacer-small, 15px));
                }
                .myhome-spacer--tiny {
                    height: var(--e-global-myhome-spacer-tiny-tablet, var(--e-global-myhome-spacer-tiny, 10px));
                }
            }

            /* MyHome Spacer - Mobile styles */
            @media (max-width: 767px) {
                .myhome-spacer--hero {
                    height: var(--e-global-myhome-spacer-hero-mobile, var(--e-global-myhome-spacer-hero-tablet, var(--e-global-myhome-spacer-hero, 60px)));
                }
                .myhome-spacer--extra-large {
                    height: var(--e-global-myhome-spacer-extra-large-mobile, var(--e-global-myhome-spacer-extra-large-tablet, var(--e-global-myhome-spacer-extra-large, 45px)));
                }
                .myhome-spacer--large {
                    height: var(--e-global-myhome-spacer-large-mobile, var(--e-global-myhome-spacer-large-tablet, var(--e-global-myhome-spacer-large, 30px)));
                }
                .myhome-spacer--medium {
                    height: var(--e-global-myhome-spacer-medium-mobile, var(--e-global-myhome-spacer-medium-tablet, var(--e-global-myhome-spacer-medium, 20px)));
                }
                .myhome-spacer--small {
                    height: var(--e-global-myhome-spacer-small-mobile, var(--e-global-myhome-spacer-small-tablet, var(--e-global-myhome-spacer-small, 15px)));
                }
                .myhome-spacer--tiny {
                    height: var(--e-global-myhome-spacer-tiny-mobile, var(--e-global-myhome-spacer-tiny-tablet, var(--e-global-myhome-spacer-tiny, 10px)));
                }
            }
        </style>
        <?php
    }
}