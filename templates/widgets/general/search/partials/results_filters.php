<template>
    <div v-if="props.searchFilters.length > 0" class="myhome-search-results__filters">
        <div v-for="filter in props.searchFilters" v-bind:key="filter.type === 'taxonomy' ? filter.key + '-term-' + filter.termId : filter.type + '-' + filter.key">
            <div
                    class="myhome-search-filter"
                    v-if="filter.type === 'taxonomy'"
                    v-on:click.stop.prevent="props.removeTaxonomyFilter(filter.key, filter.termId)"
            >
                <span v-html="filter.label"></span>

                <div class="myhome-search-filter__close">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                        <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/>
                    </svg>
                </div>
            </div>

            <div
                    class="myhome-search-filter"
                    v-if="filter.type === 'regular' || filter.type === 'selected_location'"
                    v-on:click.stop.prevent="props.removeFilter(filter.key)"
            >
                <span v-html="filter.label"></span>

                <div class="myhome-search-filter__close">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                        <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/>
                    </svg>
                </div>
            </div>

            <div
                    class="myhome-search-filter"
                    v-if="filter.type === 'viewport_location'"
                    v-on:click.stop.prevent="props.onViewportReset"
            >
                <span v-html="filter.label"></span>

                <div class="myhome-search-filter__close">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                        <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div
                v-if="props.searchFilters.length > 1"
                v-on:click="props.onClear"
                class="myhome-search-results__clear-filters"
        >
            <?php echo esc_html(tdf_string('clear_all')); ?>
        </div>
    </div>
</template>
