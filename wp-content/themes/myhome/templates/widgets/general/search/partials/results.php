<?php

use Tangibledesign\MyHome\Widgets\General\Search\HasResults;
use Tangibledesign\MyHome\Widgets\General\Search\SearchMapWidget;

/* @var HasResults $mhCurrentWidget */
global $mhCurrentWidget, $mhCurrentListings;

$mhCurrentListings = $mhCurrentWidget->getResults();
?>
<div
    <?php if ($mhCurrentWidget instanceof SearchMapWidget) : ?>
        class="myhome-search-results myhome-highlight-featured-listings myhome-search-results--map"
    <?php else : ?>
        class="myhome-search-results myhome-highlight-featured-listings"
    <?php endif; ?>
>
    <?php if (!$mhCurrentWidget->hideSearchResultsBar()) : ?>
        <div class="myhome-search-results__row">
            <div class="myhome-search-results__row-left">
                <template>
                    <div class="myhome-search-results__results-number">
                        <span class="myhome-search-results__results-number-count">
                            {{ props.count }}
                        </span>

                        <span class="myhome-search-results__results-number-label">
                            <?php echo esc_html(tdf_string('results')); ?>
                        </span>
                    </div>

                    <template v-if="props.title !== ''">
                        <h1 class="myhome-search-results__title" v-html="props.title"></h1>
                    </template>
                </template>
            </div>

            <div class="myhome-search-results__row-right">
                <?php if ($mhCurrentWidget->showSortBy()) : ?>
                    <div class="myhome-search-results__sort-by">
                        <div class="myhome-search-results__sort-by-label">
                            <?php echo esc_html(tdf_string('sort_by')); ?>
                        </div>

                        <template>
                            <mh-sort-by-options
                                    v-bind:options="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getSortByOptions())); ?>"
                                    v-bind:dependencies="props.dependencies"
                                    v-bind:sort-by="props.sortBy"
                            >
                                <div slot-scope="sortByOptions">
                                    <mh-select
                                            v-bind:options="sortByOptions.options"
                                            v-on:input="props.setSortBy"
                                            v-bind:is-selected="props.isSortBy"
                                            active-text-class="myhome-select__option--highlight-text"
                                            highlight-option-class="myhome-select__option--highlight"
                                            order-type="none"
                                    >
                                        <div
                                                slot-scope="select"
                                                v-on:focusin="select.focusIn"
                                                v-on:focusout="select.focusOut"
                                                v-on:keyup.esc="select.onClose"
                                                v-on:keyup.up="select.decreaseOptionIndex"
                                                v-on:keyup.down="select.increaseOptionIndex"
                                                v-on:keyup.enter="select.setOptionByIndex"
                                                tabindex="0"
                                                v-on:click="select.onOpen"
                                                class="myhome-select myhome-select--width-auto"
                                                v-bind:class="{
                                                    'myhome-select--open': select.open
                                                }"
                                        >
                                            <div
                                                    class="myhome-select__placeholder"
                                                    v-html="select.getOptionLabel(props.sortBy)"
                                            ></div>

                                            <div class="myhome-select__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5"
                                                     viewBox="0 0 7 5" fill="none">
                                                    <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z"
                                                          fill="#2A3946"/>
                                                </svg>
                                            </div>

                                            <template>
                                                <div
                                                        v-if="select.open"
                                                        class="myhome-select__dropdown myhome-select__dropdown--auto-width"
                                                >
                                                    <div
                                                            v-for="(option, index) in select.options"
                                                            v-bind:key="option.id"
                                                            v-on:click="select.setOption(option)"
                                                            class="myhome-select__option"
                                                            v-bind:class="{
                                                                    'myhome-select__option--active': option.selected,
                                                                    'myhome-select__option--highlight': index === select.optionIndex,
                                                                    'myhome-select__option--disabled': option.disabled && !option.selected,
                                                                }"
                                                    >
                                                        <div class="myhome-select__value"
                                                             v-html="option.label"></div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </mh-select>
                                </div>
                            </mh-sort-by-options>
                        </template>
                    </div>
                <?php endif; ?>

                <?php if ($mhCurrentWidget->showViewSelector()) : ?>
                    <div class="myhome-search-results__views">
                        <div class="myhome-view-selector-group">
                            <div
                                    v-on:click.prevent="props.setTemplate('<?php echo esc_attr($mhCurrentWidget->getCardTemplatePath()); ?>')"
                                    class="myhome-view-selector"
                                    v-bind:class="{'myhome-view-selector--active': props.template === 'templates/widgets/general/search/partials/search_results_card' }"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-grid" aria-hidden="true" focusable="false">
                                    <rect x="3" y="3" width="7" height="7"/>
                                    <rect x="14" y="3" width="7" height="7"/>
                                    <rect x="14" y="14" width="7" height="7"/>
                                    <rect x="3" y="14" width="7" height="7"/>
                                </svg>
                            </div>

                            <div
                                    v-on:click.prevent="props.setTemplate('<?php echo esc_attr($mhCurrentWidget->getRowCardTemplatePath()); ?>')"
                                    class="myhome-view-selector"
                                    v-bind:class="{'myhome-view-selector--active': props.template === 'templates/widgets/general/search/partials/search_results_row' }"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu" aria-hidden="true" focusable="false">
                                    <line x1="3" y1="12" x2="21" y2="12"></line>
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <line x1="3" y1="18" x2="21" y2="18"></line>
                                </svg>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <template>
        <div
                class="myhome-search-results__description"
                v-if="props.description !== ''"
                v-html="props.description"
        ></div>
    </template>

    <?php if ($mhCurrentWidget->showSearchFilters()) : ?>
        <?php get_template_part('templates/widgets/general/search/partials/results_filters'); ?>
    <?php endif; ?>

    <div v-show="props.count > 0" class="myhome-search-results__list">
        <template>
            <div
                    v-if="props.inProgress && props.template === 'templates/widgets/general/search/partials/search_results_card'"
                    class="myhome-listing-grid myhome-listing-grid--small-cards myhome-listing-grid--cards"
            >
                <?php get_template_part('templates/partials/listing-card/skeleton_listing_card_regular'); ?>
            </div>

            <div
                    v-if="props.inProgress && (props.template === 'templates/widgets/general/search/partials/search_results_row')"
                    class="myhome-listing-grid myhome-listing-grid--rows-v2 myhome-listing-grid--1-col"
            >
                <?php get_template_part('templates/partials/listing-card/skeleton_listing_row'); ?>
            </div>
        </template>

        <div v-show="!props.inProgress">
            <div class="myhome-search-results__list-results">
                <?php get_template_part($mhCurrentWidget->getInitialTemplate()); ?>
            </div>
        </div>
    </div>

    <template>
        <div v-if="props.count > 0" class="myhome-search-results__pagination">
            <div class="myhome-search-results__pagination-desktop">
                <mh-pagination
                        v-bind:total-items="props.count"
                        v-bind:current-page="props.page"
                        v-bind:page-size="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
                        v-bind:max-pages="4"
                >
                    <div
                            class="myhome-pagination"
                            slot-scope="pagination"
                    >
                        <div class="myhome-pagination__info">
                            <div class="myhome-pagination__info">
                                <?php echo esc_html(tdf_string('showing')); ?>
                                <span>{{ pagination.startIndex + 1 >= 0 ? pagination.startIndex + 1 : 0
                                    }}</span> <?php echo esc_html(tdf_string('to')); ?>

                                <span>{{ pagination.endIndex + 1 }}</span> <?php echo esc_html(tdf_string('of')); ?>

                                <span>{{ pagination.totalItems
                                    }}</span> <?php echo esc_html(tdf_string('results_lower_case')); ?>
                            </div>
                        </div>

                        <div v-if="pagination.pages.length > 1" class="myhome-pagination__list">
                            <div
                                    v-if="pagination.currentPage > 1"
                                    class="myhome-pagination__item"
                                    v-on:click.prevent="props.setPage(props.page - 1)"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     class="feather feather-chevron-left" aria-hidden="true" focusable="false">
                                    <polyline points="15 18 9 12 15 6"></polyline>
                                </svg>
                            </div>

                            <div
                                    v-if="pagination.startPage > 1"
                                    class="myhome-pagination__item"
                                    v-on:click.prevent="props.setPage(1)"
                            >
                                1
                            </div>

                            <div
                                    v-if="pagination.startPage > 2"
                                    class="myhome-pagination__item"
                            >
                                ...
                            </div>

                            <div
                                    v-for="page in pagination.pages"
                                    class="myhome-pagination__item"
                                    v-bind:class="{'myhome-pagination__item--active': page === props.page}"
                                    v-on:click.prevent="props.setPage(page)"
                            >
                                {{ page }}
                            </div>

                            <div
                                    v-if="pagination.currentPage < pagination.endPage"
                                    class="myhome-pagination__item"
                                    v-on:click.prevent="props.setPage(props.page + 1)"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     class="feather feather-chevron-right" aria-hidden="true" focusable="false">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </div>
                        </div>
                    </div>
                </mh-pagination>
            </div>

            <div class="myhome-search-results__pagination-mobile">
                <mh-pagination
                        v-bind:total-items="props.count"
                        v-bind:current-page="props.page"
                        v-bind:page-size="<?php echo esc_attr($mhCurrentWidget->getLimit()); ?>"
                        v-bind:max-pages="3"
                >
                    <div
                            class="myhome-pagination"
                            slot-scope="pagination"
                    >
                        <div class="myhome-pagination__info">
                            <?php echo esc_html(tdf_string('showing')); ?>
                            <span>{{ pagination.startIndex + 1
                                }}</span> <?php echo esc_html(tdf_string('to')); ?>

                            <span>{{ pagination.endIndex + 1 }}</span> <?php echo esc_html(tdf_string('of')); ?>

                            <span>{{ pagination.totalItems
                                }}</span> <?php echo esc_html(tdf_string('results_lower_case')); ?>
                        </div>

                        <div
                                v-if="pagination.pages.length > 1"
                                class="myhome-pagination__list"
                        >
                            <div
                                    v-if="pagination.currentPage > 1"
                                    class="myhome-pagination__item"
                                    v-on:click.prevent="props.setPage(props.page - 1)"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     class="feather feather-chevron-left" aria-hidden="true" focusable="false">
                                    <polyline points="15 18 9 12 15 6"></polyline>
                                </svg>
                            </div>

                            <div
                                    v-if="pagination.startPage > 1"
                                    class="myhome-pagination__item"
                                    v-on:click.prevent="props.setPage(1)"
                            >
                                1
                            </div>

                            <div
                                    v-if="pagination.startPage > 2"
                                    class="myhome-pagination__item"
                            >
                                ...
                            </div>

                            <div
                                    v-for="page in pagination.pages"
                                    class="myhome-pagination__item"
                                    v-bind:class="{'myhome-pagination__item--active': page === props.page}"
                                    v-on:click.prevent="props.setPage(page)"
                            >
                                {{ page }}
                            </div>

                            <div
                                    v-if="pagination.currentPage < pagination.endPage"
                                    class="myhome-pagination__item"
                                    v-on:click.prevent="props.setPage(props.page + 1)"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     class="feather feather-chevron-right" aria-hidden="true" focusable="false">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </div>
                        </div>
                    </div>
                </mh-pagination>
            </div>
        </div>
    </template>
</div>
