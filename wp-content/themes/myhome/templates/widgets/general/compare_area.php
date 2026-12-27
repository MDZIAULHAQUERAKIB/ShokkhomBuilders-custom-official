<?php

use Elementor\Plugin;
use Tangibledesign\Framework\Core\Image\RenderImage;
use Tangibledesign\Framework\Models\Field\PriceField;
use Tangibledesign\Framework\Models\Field\SalaryField;
use Tangibledesign\Framework\Models\Model;

/* @var Tangibledesign\MyHome\Widgets\General\CompareAreaWidget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-app">
    <mh-compare-area
            v-bind:redirect="<?php echo esc_attr(Plugin::instance()->editor->is_edit_mode() ? 'false' : 'true'); ?>"
            redirect-url="<?php echo esc_url(get_site_url()); ?>"
            v-bind:breakpoints="<?php echo esc_attr(json_encode($mhCurrentWidget->getBreakpoints())); ?>"
            v-bind:items-to-show="<?php echo esc_attr(json_encode($mhCurrentWidget->getItemsToShow())); ?>"
    >
        <div slot-scope="props" class="myhome-compare-area">
            <template>
                <div class="myhome-compare-area__row">
                    <div class="myhome-compare-area__head">
                        <div class="myhome-compare-area__heading-wrapper">
                            <h1 class="myhome-compare-area__heading">
                                <?php echo esc_html(tdf_string('compare')); ?>

                                <span class="myhome-compare-area__heading-count">
                                    {{ props.count }}
                                </span>
                            </h1>
                        </div>

                        <div class="myhome-compare-area__head-bottom">
                            <div class="myhome-compare-area__back-button">
                                <a
                                        class="myhome-button myhome-button--secondary"
                                        href="<?php echo esc_url(get_post_type_archive_link(tdf_model_post_type())); ?>"
                                >
                                    <?php echo esc_html(tdf_string('back_to_search')); ?>
                                </a>
                            </div>

                            <div class="myhome-compare-area__nav myhome-box-arrows">
                                <div
                                        class="myhome-box-arrow"
                                        v-bind:class="{'myhome-box-arrow--disabled': props.disablePrev}"
                                        v-on:click="props.prev"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                        <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                                    </svg>
                                </div>

                                <div
                                        class="myhome-box-arrow"
                                        v-bind:class="{'myhome-box-arrow--disabled': props.disableNext}"
                                        v-on:click="props.next"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                                        <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php foreach (tdf_app('compareModels') as $mhIndex => $mhListing) : /* @var Model $mhListing */ ?>
                        <a
                                v-if="props.isVisible(<?php echo esc_attr($mhListing->getId()); ?>)"
                                v-bind:key="'compare-' + <?php echo esc_attr($mhListing->getId()); ?>"
                                class="myhome-compare-area__image"
                                v-bind:class="{'myhome-compare-area__locked': props.isLocked(<?php echo esc_attr($mhListing->getId()); ?>)}"
                                href="<?php echo esc_url($mhListing->getUrl()); ?>"
                                target="_blank"
                        >
                            <?php RenderImage::render($mhListing->getMainImage(), 'myhome_360_240'); ?>

                            <div
                                    class="myhome-compare-area__remove"
                                    v-on:click.stop.prevent="props.remove(<?php echo esc_attr($mhListing->getId()); ?>)"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                    <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/>
                                </svg>
                            </div>

                            <div
                                    class="myhome-compare-area__lock"
                                    v-if="props.showLock(<?php echo esc_attr($mhListing->getId()); ?>)"
                                    v-on:click.stop.prevent="props.lock(<?php echo esc_attr($mhListing->getId()); ?>)"
                            >
                                <span v-if="!props.isLocked(<?php echo esc_attr($mhListing->getId()); ?>)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                        <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path d="M352 144c0-44.2 35.8-80 80-80s80 35.8 80 80v48c0 17.7 14.3 32 32 32s32-14.3 32-32V144C576 64.5 511.5 0 432 0S288 64.5 288 144v48H64c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V256c0-35.3-28.7-64-64-64H352V144z"/>
                                    </svg>

                                    <span>
                                        <?php echo esc_html(tdf_string('lock')); ?>
                                    </span>
                                </span>

                                <span v-if="props.isLocked(<?php echo esc_attr($mhListing->getId()); ?>)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                        <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"/>
                                    </svg>

                                    <span>
                                        <?php echo esc_html(tdf_string('locked')); ?>
                                    </span>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="myhome-compare-area__row myhome-compare-area__row--with-border">
                    <div class="myhome-compare-area__empty-block"></div>

                    <?php foreach (tdf_app('compareModels') as $mhListing) : /* @var Model $mhListing */ ?>
                        <a
                                v-if="props.isVisible(<?php echo esc_html($mhListing->getId()); ?>)"
                                v-bind:key="'compare-' + <?php echo esc_attr($mhListing->getId()); ?>"
                                class="myhome-compare-area__cell myhome-compare-area__cell--label"
                                v-bind:class="{'myhome-compare-area__locked': props.isLocked(<?php echo esc_attr($mhListing->getId()); ?>)}"
                                href="<?php echo esc_url($mhListing->getUrl()); ?>"
                                target="_blank"
                        >
                            <?php echo esc_html($mhListing->getName()); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($mhCurrentWidget->getFields() as $mhField) :
                    $mhValues = $mhCurrentWidget->getValues($mhField);
                    if ($mhValues) : ?>
                        <div class="myhome-compare-area__row myhome-compare-area__row--with-border">
                            <div class="myhome-compare-area__cell myhome-compare-area__cell--field-label">
                                <?php echo esc_html($mhField->getName()); ?>
                            </div>

                            <?php foreach (tdf_app('compareModels') as $mhListing) : /* @var Model $mhListing */ ?>
                                <div
                                        v-if="props.isVisible(<?php echo esc_html($mhListing->getId()); ?>)"
                                        v-bind:key="'compare-' + <?php echo esc_attr($mhListing->getId()); ?>"
                                    <?php if ($mhField instanceof PriceField || $mhField instanceof SalaryField) : ?>
                                        class="myhome-compare-area__cell myhome-compare-area__cell--primary-value"
                                    <?php else : ?>
                                        class="myhome-compare-area__cell"
                                    <?php endif; ?>
                                        v-bind:class="{'myhome-compare-area__locked': props.isLocked(<?php echo esc_attr($mhListing->getId()); ?>)}"
                                >
                                    <?php
                                    $mhValue = implode(', ', $mhField->getSimpleTextValue($mhListing));
                                    $mhValue = trim($mhValue);
                                    if ($mhValue === '') {
                                        $mhValue = '-';
                                    }
                                    ?>
                                    <?php echo esc_html($mhValue); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                <div class="myhome-compare-area__row myhome-compare-area__row--button">
                    <div class="myhome-compare-area__empty-block"></div>

                    <?php foreach (tdf_app('compareModels') as $mhListing) : /* @var Model $mhListing */ ?>
                        <div
                                v-if="props.isVisible(<?php echo esc_html($mhListing->getId()); ?>)"
                                v-bind:key="'compare-' + <?php echo esc_attr($mhListing->getId()); ?>"
                                class="myhome-compare-area__cell myhome-compare-area__cell--button"
                                v-bind:class="{'myhome-compare-area__locked': props.isLocked(<?php echo esc_attr($mhListing->getId()); ?>)}"
                        >
                            <a
                                    class="myhome-button myhome-button--primary-1"
                                    href="<?php echo esc_url($mhListing->getUrl()); ?>"
                                    target="_blank"
                            >
                                <span>
                                    <?php echo esc_html(tdf_string('view_listing')); ?>
                                </span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </template>
        </div>
    </mh-compare-area>
</div>
