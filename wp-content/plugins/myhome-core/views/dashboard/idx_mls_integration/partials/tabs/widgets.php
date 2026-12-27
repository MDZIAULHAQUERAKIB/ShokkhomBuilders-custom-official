<?php

$widgetsTab = isset($viewData['widgetsTab']) && is_array($viewData['widgetsTab'])
    ? $viewData['widgetsTab']
    : [];
$widgetsState = isset($widgetsTab['state']) ? (string) $widgetsTab['state'] : 'empty';
$widgetsCreateUrl = isset($widgetsTab['createUrl']) ? (string) $widgetsTab['createUrl'] : '';
$widgetsItems = isset($widgetsTab['items']) && is_array($widgetsTab['items']) ? $widgetsTab['items'] : [];
$widgetsErrorMessage = isset($widgetsTab['errorMessage']) ? (string) $widgetsTab['errorMessage'] : '';
$widgetsPagination = isset($widgetsTab['pagination']) && is_array($widgetsTab['pagination'])
    ? $widgetsTab['pagination']
    : [];
$paginationEnabled = !empty($widgetsPagination['enabled']);
$paginationPages = isset($widgetsPagination['pages']) && is_array($widgetsPagination['pages'])
    ? $widgetsPagination['pages']
    : [];
$paginationPrevUrl = isset($widgetsPagination['prevUrl']) ? (string) $widgetsPagination['prevUrl'] : '';
$paginationNextUrl = isset($widgetsPagination['nextUrl']) ? (string) $widgetsPagination['nextUrl'] : '';
?>
<div v-show="tabs.tab === 'widgets'" class="tabs-content">
    <div class="myhome-idx-widgets">
        <h2 class="myhome-idx-widgets__heading"><?php esc_html_e('IDX Plugin Widgets', 'myhome-core'); ?></h2>

        <div class="myhome-idx-info-box myhome-idx-widgets__description">
            <p>
                <?php esc_html_e('Below is a list of widgets created by IDX Plugin based on your IDX Broker account.', 'myhome-core'); ?>
            </p>

            <div class="myhome-idx-info-box__actions">
                <a
                    class="button button-primary myhome-idx-info-box__cta"
                    href="<?php echo esc_url('https://support-myhome.tangiblewp.com/support/solutions/articles/101000577334-how-to-add-idx-plugin-widgets-to-your-page'); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?php esc_html_e('How to Add IDX Plugin Widgets to Your Page', 'myhome-core'); ?>
                </a>
            </div>
        </div>

        <?php if ($widgetsState === 'error' && $widgetsErrorMessage !== '') : ?>
            <div class="notice notice-error inline myhome-idx-widgets__inline-notice">
                <p><?php echo tdf_filter(esc_html($widgetsErrorMessage)); ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($widgetsItems)) : ?>
            <table class="widefat striped myhome-idx-admin-table">
                <thead>
                <tr>
                    <th><?php esc_html_e('Name', 'myhome-core'); ?></th>
                    <th><?php esc_html_e('Type', 'myhome-core'); ?></th>
                    <th><?php esc_html_e('Preview', 'myhome-core'); ?></th>
                    <th><?php esc_html_e('Edit', 'myhome-core'); ?></th>
                    <th><?php esc_html_e('Remove', 'myhome-core'); ?></th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($widgetsItems as $widgetItem) :
                    $widgetName = isset($widgetItem['name']) ? (string) $widgetItem['name'] : '';
                    $widgetTypeLabel = isset($widgetItem['typeLabel']) ? (string) $widgetItem['typeLabel'] : '';
                    $widgetTypeVariant = isset($widgetItem['typeVariant']) ? (string) $widgetItem['typeVariant'] : 'search';
                    $widgetPreviewUrl = isset($widgetItem['previewUrl']) ? (string) $widgetItem['previewUrl'] : '';
                    $widgetEditUrl = isset($widgetItem['editUrl']) ? (string) $widgetItem['editUrl'] : '';
                    $widgetDeleteUrl = isset($widgetItem['deleteUrl']) ? (string) $widgetItem['deleteUrl'] : '';
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo tdf_filter(esc_html($widgetName)); ?></strong>
                        </td>

                        <td>
                            <span class="myhome-idx-widgets__badge myhome-idx-widgets__badge--<?php echo esc_attr(sanitize_html_class($widgetTypeVariant)); ?>">
                                <?php echo tdf_filter(esc_html(strtoupper($widgetTypeLabel))); ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($widgetPreviewUrl !== '') : ?>
                                <a
                                    class="myhome-idx-widgets__action-link"
                                    href="<?php echo esc_url($widgetPreviewUrl); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <?php esc_html_e('Preview', 'myhome-core'); ?>
                                </a>
                            <?php else : ?>
                                <span class="myhome-idx-admin-table__empty-value">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($widgetEditUrl !== '') : ?>
                                <a
                                    class="myhome-idx-widgets__action-link"
                                    href="<?php echo esc_url($widgetEditUrl); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <?php esc_html_e('Edit', 'myhome-core'); ?>
                                </a>
                            <?php else : ?>
                                <span class="myhome-idx-admin-table__empty-value">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($widgetDeleteUrl !== '') : ?>
                                <mh-idxplugin-widget-delete
                                    request-url="<?php echo esc_url($widgetDeleteUrl); ?>"
                                    confirm-title="<?php esc_attr_e('Delete widget?', 'myhome-core'); ?>"
                                    confirm-warning="<?php esc_attr_e('This widget will be deleted in idxplugin and this action cannot be undone.', 'myhome-core'); ?>"
                                    confirm-button-text="<?php esc_attr_e('Delete', 'myhome-core'); ?>"
                                    cancel-button-text="<?php esc_attr_e('Cancel', 'myhome-core'); ?>"
                                >
                                    <a
                                        slot-scope="props"
                                        class="myhome-idx-widgets__action-link myhome-idx-widgets__action-link--remove"
                                        href="<?php echo esc_url($widgetDeleteUrl); ?>"
                                        @click.stop.prevent="props.onDelete"
                                        :style="props.isProcessing ? 'pointer-events:none;opacity:0.7;' : ''"
                                        :aria-disabled="props.isProcessing ? 'true' : 'false'"
                                    >
                                        <?php esc_html_e('Remove', 'myhome-core'); ?>
                                    </a>
                                </mh-idxplugin-widget-delete>
                            <?php else : ?>
                                <span class="myhome-idx-admin-table__empty-value">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($paginationEnabled) : ?>
                <div class="myhome-idx-widgets__pagination">
                    <?php if ($paginationPrevUrl !== '') : ?>
                        <a class="myhome-idx-widgets__pagination-link" href="<?php echo esc_url($paginationPrevUrl); ?>">
                            <?php esc_html_e('Previous', 'myhome-core'); ?>
                        </a>
                    <?php else : ?>
                        <span class="myhome-idx-widgets__pagination-link myhome-idx-widgets__pagination-link--disabled">
                            <?php esc_html_e('Previous', 'myhome-core'); ?>
                        </span>
                    <?php endif; ?>

                    <?php foreach ($paginationPages as $paginationPage) :
                        $pageNumber = isset($paginationPage['number']) ? (int) $paginationPage['number'] : 1;
                        $pageUrl = isset($paginationPage['url']) ? (string) $paginationPage['url'] : '';
                        $isCurrentPage = !empty($paginationPage['isCurrent']);
                        ?>
                        <?php if ($isCurrentPage) : ?>
                            <span class="myhome-idx-widgets__pagination-link myhome-idx-widgets__pagination-link--current">
                                <?php echo esc_html($pageNumber); ?>
                            </span>
                        <?php elseif ($pageUrl !== '') : ?>
                            <a class="myhome-idx-widgets__pagination-link" href="<?php echo esc_url($pageUrl); ?>">
                                <?php echo esc_html($pageNumber); ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if ($paginationNextUrl !== '') : ?>
                        <a class="myhome-idx-widgets__pagination-link" href="<?php echo esc_url($paginationNextUrl); ?>">
                            <?php esc_html_e('Next', 'myhome-core'); ?>
                        </a>
                    <?php else : ?>
                        <span class="myhome-idx-widgets__pagination-link myhome-idx-widgets__pagination-link--disabled">
                            <?php esc_html_e('Next', 'myhome-core'); ?>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php elseif ($widgetsState !== 'error') : ?>
            <p class="myhome-idx-admin-table__empty">
                <?php esc_html_e('No widgets found.', 'myhome-core'); ?>
            </p>
        <?php endif; ?>

        <?php if ($widgetsCreateUrl !== '') : ?>
            <div class="myhome-idx-widgets__create">
                <a
                    class="button button-primary myhome-idx-info-box__cta"
                    href="<?php echo esc_url($widgetsCreateUrl); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?php esc_html_e('Create IDX Plugin Widget', 'myhome-core'); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
