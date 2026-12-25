<?php
/* @var Tangibledesign\MyHome\Widgets\User\UserListingsWidget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-app">
    <mh-users-models
            request-url="<?php echo esc_url(tdf_action_url('myhome/users/models/template')); ?>"
            v-bind:initial-count="<?php echo esc_attr($mhCurrentWidget->getListingsNumber()); ?>"
            v-bind:user-ids="<?php echo esc_attr(json_encode($mhCurrentWidget->getListingsUsersIds())); ?>"
            initial-template="templates/widgets/user/user-showcase/listings-row"
            wrapper-class="myhome-user-listings__grid"
            initial-sort-by="<?php echo esc_attr($mhCurrentWidget->getInitialSortBy()); ?>"
            v-bind:dependency-terms="<?php echo htmlspecialchars(json_encode(tdf_app('dependency_terms'))); ?>"
            v-bind:initial-terms-count="<?php echo htmlspecialchars(json_encode($mhCurrentWidget->getTermsCount())); ?>"
            v-bind:limit="<?php echo esc_attr($mhCurrentWidget->getListingsLimit()); ?>"
    >
        <div class="myhome-user-listings" slot-scope="props">
            <?php
            $mhTabs = $mhCurrentWidget->getListingsTabs();

            if ($mhTabs->isNotEmpty() || $mhCurrentWidget->showSortBy()) :?>
                <div class="myhome-user-listings__bar">
                    <div class="myhome-user-listings__tabs myhome-tabs">
                        <?php if ($mhTabs->isNotEmpty()) : ?>
                            <button
                                    class="myhome-tab-v2 myhome-tab-v2--height-45"
                                    v-bind:class="{'myhome-tab-v2--active': props.isAllTabActive }"
                                    v-on:click.prevent="props.clear"
                            >
                                <?php echo esc_html(tdf_string('all') . ' (' . $mhCurrentWidget->getListingsNumber() . ')'); ?>
                            </button>

                            <?php foreach ($mhTabs as $mhTab) : /* @var Tangibledesign\Framework\Models\Term\CustomTerm $mhTab */ ?>
                                <button
                                        class="myhome-tab-v2 myhome-tab-v2--height-45"
                                        v-bind:class="{'myhome-tab-v2--active': props.isTermSelected('<?php echo esc_attr($mhTab->getTaxonomyKey()); ?>', <?php echo esc_html($mhTab->getId()); ?>) }"
                                        v-on:click.prevent="props.setTerm('<?php echo esc_attr($mhTab->getTaxonomyKey()); ?>', <?php echo esc_html($mhTab->getId()); ?>)"
                                >
                                    <?php echo esc_html($mhTab->getName()); ?>

                                    (<span v-html="props.getTermCount(<?php echo esc_attr($mhTab->getId()); ?>)"></span>)
                                </button>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <?php if ($mhCurrentWidget->showSortBy()) : ?>
                        <div class="myhome-user-listings__sort-by">
                            <div class="myhome-user-listings__sort-by-label">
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
                                                v-bind:is-selected="props.isSortByActive"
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
                </div>
            <?php endif; ?>

            <div
                    v-show="props.inProgress"
                    class="myhome-user-listings__skeleton-grid"
                    key="skeleton"
            >
                <?php tdf_template('partials/listing-card/skeleton_listing_card_row'); ?>
            </div>

            <div v-show="!props.inProgress" key="listings">
                <div class="myhome-user-listings__grid">
                    <?php
                    tdf_template('widgets/shared/listings-grid-cards', [
                        'models' => $mhCurrentWidget->getListings(),
                    ]);
                    ?>
                </div>
            </div>

            <template>
                <div v-if="props.count > 0" class="myhome-user-listings__pagination">
                    <div class="myhome-user-listings__pagination-desktop">
                        <mh-pagination
                                v-bind:total-items="props.count"
                                v-bind:current-page="props.page"
                                v-bind:page-size="<?php echo esc_attr($mhCurrentWidget->getListingsLimit()); ?>"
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

                                        <span>{{ pagination.endIndex + 1
                                            }}</span> <?php echo esc_html(tdf_string('of')); ?>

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
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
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
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                             class="feather feather-chevron-right" aria-hidden="true" focusable="false">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </mh-pagination>
                    </div>

                    <div class="myhome-user-listings__pagination-mobile">
                        <mh-pagination
                                v-bind:total-items="props.count"
                                v-bind:current-page="props.page"
                                v-bind:page-size="<?php echo esc_attr($mhCurrentWidget->getListingsLimit()); ?>"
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
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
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
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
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
    </mh-users-models>
</div>