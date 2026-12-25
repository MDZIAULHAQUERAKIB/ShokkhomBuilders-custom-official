<?php

use Tangibledesign\MyHome\Widgets\General\Search\SearchMapV2Widget;

/* @var SearchMapV2Widget $mhCurrentWidget */
global $mhCurrentWidget;

$mhResultsShellClass = trim('myhome-search-map-v2-results__shell ' . ($args['shell_class'] ?? ''));
$mhLayoutMode = $args['layout_mode'] ?? $mhCurrentWidget->getInitialLayout();
$mhInitialCount = $mhCurrentWidget->getInitialCount();
$mhInitialRenderedResultsHtml = $mhCurrentWidget->getInitialRenderedResultsHtml();
$mhInitialSortByLabel = $mhCurrentWidget->getInitialSortByLabel();
$mhInitialListMinHeight = $mhCurrentWidget->getInitialResultsListMinHeight($mhLayoutMode);
$mhResultsListStyle = '--mh-search-map-v2-results-initial-min-height: ' . $mhInitialListMinHeight . 'px;';
$mhUsesEnhancedEmptyState = in_array($mhLayoutMode, ['split', 'grid'], true);
?>
<div class="myhome-search-map-v2-results">
    <div
        class="<?php echo esc_attr($mhResultsShellClass); ?>"
        v-bind:class="{
            'myhome-search-map-v2-results__shell--locked': props.hasMapViewportResultsLock,
            'myhome-search-map-v2-results__shell--mobile': props.isMobileViewport,
            'myhome-search-map-v2-results__shell--grid': !props.isMobileViewport && props.layoutMode === 'grid'
        }"
        data-mh-search-map-v2-layout-results="true"
    >
        <div class="myhome-search-map-v2-results__header">
            <div class="myhome-search-map-v2-results__summary">
                <div class="myhome-search-map-v2-results__count">
                    <span
                        v-if="!props.isHydrated"
                        class="myhome-search-map-v2-results__count-value myhome-search-map-v2-results__count-value--fallback"
                    >
                        <?php echo esc_html($mhInitialCount); ?>
                    </span>

                    <span class="myhome-search-map-v2-results__count-value myhome-search-map-v2-results__count-value--live">
                        {{ props.count }}
                    </span>

                    <span class="myhome-search-map-v2-results__count-label">
                        <?php echo esc_html(tdf_string('results')); ?>
                    </span>
                </div>
            </div>

            <div class="myhome-search-map-v2-results__actions">
                <?php if ($mhCurrentWidget->showSortBy()) : ?>
                    <div class="myhome-search-map-v2-results__sort-by">
                        <span class="myhome-search-map-v2-results__sort-by-label">
                            <?php echo esc_html(tdf_string('sort_by')); ?>
                        </span>

                        <div
                            v-if="!props.isHydrated"
                            class="myhome-search-map-v2-results__sort-by-fallback"
                        >
                            <div class="myhome-select myhome-select--width-auto myhome-search-map-v2-results__sort-by-placeholder">
                                <div class="myhome-select__placeholder">
                                    <?php echo esc_html($mhInitialSortByLabel); ?>
                                </div>

                                <div class="myhome-select__arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5" viewBox="0 0 7 5" fill="none">
                                        <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z" fill="#2A3946"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="myhome-search-map-v2-results__sort-by-live">
                            <mh-sort-by-options
                                v-bind:options="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getSortByOptions())); ?>"
                                v-bind:dependencies="props.dependencies"
                                v-bind:sort-by="props.sortBy"
                            >
                                <div slot-scope="sortByOptions">
                                    <mh-select
                                        v-bind:options="sortByOptions.options"
                                        v-on:input="props.setSortBy"
                                        active-text-class="myhome-select__option--highlight-text"
                                        highlight-option-class="myhome-select__option--highlight"
                                        order-type="none"
                                    >
                                        <div
                                            slot-scope="select"
                                            class="myhome-select myhome-select--width-auto"
                                            v-bind:class="{'myhome-select--open': select.open}"
                                            tabindex="0"
                                            v-on:click="select.onOpen"
                                            v-on:focusin="select.focusIn"
                                            v-on:focusout="select.focusOut"
                                            v-on:keyup.esc="select.onClose"
                                            v-on:keyup.up="select.decreaseOptionIndex"
                                            v-on:keyup.down="select.increaseOptionIndex"
                                            v-on:keyup.enter="select.setOptionByIndex"
                                        >
                                            <div class="myhome-select__placeholder" v-html="select.getOptionLabel(props.sortBy)"></div>

                                            <div class="myhome-select__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="7" height="5" viewBox="0 0 7 5" fill="none">
                                                    <path d="M3.5 2.56768L5.87477 0.192917C6.13207 -0.0643854 6.54972 -0.0643854 6.80702 0.192917C7.06433 0.45022 7.06433 0.86787 6.80702 1.12517L3.9394 3.99279C3.6964 4.2358 3.30298 4.2358 3.0606 3.99279L0.192977 1.12517C-0.0643257 0.86787 -0.0643257 0.45022 0.192977 0.192917C0.45028 -0.0643854 0.86793 -0.0643854 1.12523 0.192917L3.5 2.56768Z" fill="#2A3946"/>
                                                </svg>
                                            </div>

                                            <div v-if="select.open" class="myhome-select__dropdown myhome-select__dropdown--auto-width">
                                                <div
                                                    v-for="(option, index) in select.options"
                                                    v-bind:key="option.id"
                                                    class="myhome-select__option"
                                                    v-bind:class="{
                                                        'myhome-select__option--active': option.selected,
                                                        'myhome-select__option--highlight': index === select.optionIndex,
                                                        'myhome-select__option--disabled': option.disabled && !option.selected
                                                    }"
                                                    v-on:click="select.setOption(option)"
                                                >
                                                    <div class="myhome-select__value" v-html="option.label"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </mh-select>
                                </div>
                            </mh-sort-by-options>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($mhCurrentWidget->showSearchFilters()) : ?>
            <template v-if="props.layoutMode === 'map' || props.count > 0 || props.inProgress || props.useResultsOverlayLoading">
                <?php get_template_part('templates/widgets/general/search/partials/results_filters'); ?>
            </template>
        <?php endif; ?>

        <?php if ($mhInitialCount > 0) : ?>
            <div
                v-if="props.showInitialResultsFallback"
                class="myhome-search-map-v2-results__list myhome-search-map-v2-results__list--fallback"
                style="<?php echo esc_attr($mhResultsListStyle); ?>"
            >
                <div class="myhome-search-map-v2-results__list-results">
                    <?php echo tdf_filter($mhInitialRenderedResultsHtml); ?>
                </div>
            </div>
        <?php endif; ?>

        <div
            v-if="props.showLiveResultsList"
            class="myhome-search-map-v2-results__list myhome-search-map-v2-results__list--live"
            style="<?php echo esc_attr($mhResultsListStyle); ?>"
            v-bind:class="{'myhome-search-map-v2-results__list--overlay-loading': props.useResultsOverlayLoading}"
        >
            <div v-if="props.inProgress && !props.useResultsOverlayLoading" class="myhome-listing-grid myhome-listing-grid--small-cards myhome-listing-grid--cards">
                <?php get_template_part('templates/partials/listing-card/skeleton_listing_card_regular'); ?>
            </div>

            <div
                class="myhome-search-map-v2-results__list-live"
                v-bind:aria-busy="props.useResultsOverlayLoading ? 'true' : 'false'"
                v-show="!props.inProgress || props.useResultsOverlayLoading"
            >
                <mh-v2-search-results-html
                    v-bind:html="props.renderedResultsHtml"
                    wrapper-class="myhome-search-map-v2-results__list-results"
                >
                    <div slot-scope="searchResultsHtml" v-bind="searchResultsHtml.mountTargetAttrs"></div>
                </mh-v2-search-results-html>
            </div>

            <div v-if="props.useResultsOverlayLoading" class="myhome-search-map-v2-results__list-loading-overlay" aria-hidden="true">
                <div class="myhome-search-map-v2-results__list-loading-pill">
                    <span class="myhome-search-map-v2-results__list-loading-spinner"></span>
                    <span><?php echo esc_html(tdf_string('updating_results')); ?></span>
                </div>
            </div>
        </div>

        <?php if ($mhInitialCount === 0) : ?>
            <?php if ($mhUsesEnhancedEmptyState) : ?>
                <div
                    v-if="!props.isHydrated"
                    class="myhome-search-map-v2-results__empty myhome-search-map-v2-results__empty--fallback myhome-search-map-v2-results__empty--enhanced"
                >
                    <div class="myhome-search-map-v2-results__empty-body">
                        <h3 class="myhome-search-map-v2-results__empty-title">
                            <?php echo esc_html(tdf_string('no_properties_match_your_search')); ?>
                        </h3>
                    </div>
                </div>
            <?php else : ?>
                <div
                    v-if="!props.isHydrated"
                    class="myhome-search-map-v2-results__empty myhome-search-map-v2-results__empty--fallback"
                >
                    <?php echo esc_html(tdf_string('no_results')); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div
            v-if="(props.isMobileViewport || props.layoutMode !== 'map') && !props.inProgress && !props.useResultsOverlayLoading && props.count === 0"
            class="myhome-search-map-v2-results__empty myhome-search-map-v2-results__empty--live myhome-search-map-v2-results__empty--enhanced"
        >
            <div class="myhome-search-map-v2-results__empty-body">
                <h3 class="myhome-search-map-v2-results__empty-title">
                    <?php echo esc_html(tdf_string('no_properties_match_your_search')); ?>
                </h3>

                <?php if ($mhCurrentWidget->showNoResultsFilterPills()) : ?>
                    <p v-if="props.searchFilters.length > 0" class="myhome-search-map-v2-results__empty-copy">
                        <?php echo esc_html(tdf_string('remove_a_filter_below_or')); ?>

                        <button
                            type="button"
                            class="myhome-search-map-v2-results__empty-clear"
                            v-on:click.prevent="props.onClear"
                        >
                            <?php echo esc_html(tdf_string('clear_all_filters')); ?>
                        </button>

                        <?php echo esc_html(tdf_string('to_start_over')); ?>
                    </p>

                    <?php get_template_part('templates/widgets/general/search/partials/map_v2/results_empty_filters'); ?>
                <?php else : ?>
                    <p v-if="props.searchFilters.length > 0" class="myhome-search-map-v2-results__empty-copy">
                        <button
                            type="button"
                            class="myhome-search-map-v2-results__empty-clear"
                            v-on:click.prevent="props.onClear"
                        >
                            <?php echo esc_html(tdf_string('clear_all_filters')); ?>
                        </button>

                        <?php echo esc_html(tdf_string('to_start_over')); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <div
            v-if="!props.isMobileViewport && props.layoutMode === 'map' && !props.inProgress && !props.useResultsOverlayLoading && props.count === 0"
            class="myhome-search-map-v2-results__empty myhome-search-map-v2-results__empty--live"
        >
            <?php echo esc_html(tdf_string('no_results')); ?>
        </div>

        <div v-if="props.pagination && props.pagination.totalPages > 1" class="myhome-search-map-v2-results__pagination myhome-search-map-v2-results__pagination--live">
            <mh-pagination
                v-bind:total-items="props.pagination.totalItems"
                v-bind:current-page="props.pagination.page"
                v-bind:page-size="props.pagination.perPage"
                v-bind:max-pages="4"
            >
                <div class="myhome-pagination" slot-scope="pagination">
                    <div class="myhome-pagination__info">
                        <?php echo esc_html(tdf_string('showing')); ?>
                        <span>{{ pagination.startIndex + 1 >= 0 ? pagination.startIndex + 1 : 0 }}</span>
                        <?php echo esc_html(tdf_string('to')); ?>
                        <span>{{ pagination.endIndex + 1 }}</span>
                        <?php echo esc_html(tdf_string('of')); ?>
                        <span>{{ pagination.totalItems }}</span>
                        <?php echo esc_html(tdf_string('results_lower_case')); ?>
                    </div>

                    <div v-if="pagination.pages.length > 1" class="myhome-pagination__list">
                        <div
                            v-if="pagination.currentPage > 1"
                            class="myhome-pagination__item"
                            v-on:click.prevent="props.setPage(props.pagination.page - 1)"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

                        <div v-if="pagination.startPage > 2" class="myhome-pagination__item">...</div>

                        <div
                            v-for="page in pagination.pages"
                            v-bind:key="page"
                            class="myhome-pagination__item"
                            v-bind:class="{'myhome-pagination__item--active': page === props.pagination.page}"
                            v-on:click.prevent="props.setPage(page)"
                        >
                            {{ page }}
                        </div>

                        <div
                            v-if="pagination.endPage < pagination.totalPages - 1"
                            class="myhome-pagination__item"
                        >
                            ...
                        </div>

                        <div
                            v-if="pagination.endPage < pagination.totalPages"
                            class="myhome-pagination__item"
                            v-on:click.prevent="props.setPage(pagination.totalPages)"
                        >
                            {{ pagination.totalPages }}
                        </div>

                        <div
                            v-if="pagination.currentPage < pagination.totalPages"
                            class="myhome-pagination__item"
                            v-on:click.prevent="props.setPage(props.pagination.page + 1)"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </div>
                    </div>
                </div>
            </mh-pagination>
        </div>
    </div>
</div>
