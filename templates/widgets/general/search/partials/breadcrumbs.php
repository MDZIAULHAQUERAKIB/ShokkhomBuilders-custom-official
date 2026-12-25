<?php

use Tangibledesign\Framework\Widgets\Helpers\HasBreadcrumbs;

/* @var HasBreadcrumbs $mhCurrentWidget */
global $mhCurrentWidget;

$mhBreadcrumbs = $mhCurrentWidget->getBreadcrumbs();
if (empty($mhBreadcrumbs)) {
    return;
}

$mhBreadcrumbsNumber = count($mhBreadcrumbs) - 1;
?>
<div class="myhome-app myhome-breadcrumbs-widget">
    <mh-breadcrumbs>
        <div slot-scope="props" class="myhome-breadcrumbs-wrapper">
            <div
                    v-if="!props.breadcrumbs"
                    class="myhome-breadcrumbs"
            >
                <?php foreach ($mhBreadcrumbs as $mhIndex => $mhBreadcrumb) : ?>
                    <?php if ($mhIndex < $mhBreadcrumbsNumber) : ?>
                        <a
                                class="myhome-breadcrumbs__item"
                                href="<?php echo esc_url($mhBreadcrumb['url']); ?>"
                                title="<?php echo esc_attr($mhBreadcrumb['name']); ?>"
                        >
                            <?php echo esc_html($mhBreadcrumb['name']); ?>
                        </a>

                        <span class="myhome-breadcrumbs__separator">
                            <svg xmlns="http://www.w3.org/2000/svg" width="5" height="7" viewBox="0 0 5 7" fill="none">
                                <path d="M2.56744 3.5L0.192673 1.12523C-0.0646296 0.86793 -0.0646296 0.45028 0.192673 0.192977C0.449976 -0.0643258 0.867626 -0.0643258 1.12493 0.192977L3.99255 3.0606C4.23556 3.3036 4.23556 3.69702 3.99255 3.9394L1.12493 6.80702C0.867626 7.06433 0.449976 7.06433 0.192673 6.80702C-0.0646296 6.54972 -0.0646296 6.13207 0.192673 5.87477L2.56744 3.5Z"
                                      fill="#F09965"/>
                            </svg>
                        </span>
                    <?php else : ?>
                        <span class="myhome-breadcrumbs__item">
                            <?php echo esc_html($mhBreadcrumb['name']); ?>
                        </span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <template v-if="props.breadcrumbs">
                <div class="myhome-breadcrumbs">
                    <div
                            class="myhome-breadcrumbs__element"
                            v-for="(breadcrumb, index) in props.breadcrumbs"
                            v-bind:key="breadcrumb.key + '-' + index"
                    >
                        <template v-if="index < props.breadcrumbs.length - 1">
                            <a
                                    class="myhome-breadcrumbs__item"
                                    v-bind:href="breadcrumb.url"
                                    v-html="breadcrumb.name"
                            ></a>

                            <span class="myhome-breadcrumbs__separator">
                                <svg xmlns="http://www.w3.org/2000/svg" width="5" height="7" viewBox="0 0 5 7"
                                     fill="none">
                                    <path d="M2.56744 3.5L0.192673 1.12523C-0.0646296 0.86793 -0.0646296 0.45028 0.192673 0.192977C0.449976 -0.0643258 0.867626 -0.0643258 1.12493 0.192977L3.99255 3.0606C4.23556 3.3036 4.23556 3.69702 3.99255 3.9394L1.12493 6.80702C0.867626 7.06433 0.449976 7.06433 0.192673 6.80702C-0.0646296 6.54972 -0.0646296 6.13207 0.192673 5.87477L2.56744 3.5Z"
                                          fill="#F09965"/>
                                </svg>
                            </span>
                        </template>

                        <span
                                class="myhome-breadcrumbs__item"
                                v-if="index === props.breadcrumbs.length - 1"
                                v-html="breadcrumb.name"
                        ></span>
                    </div>
                </div>
            </template>
        </div>
    </mh-breadcrumbs>
</div>