<div class="myhome-backend-content">
    <mh-currencies
            delete-currency-request-url="<?php echo esc_url(admin_url('admin-post.php?action=myhome/currency/delete')); ?>"
            delete-nonce="<?php echo esc_attr(wp_create_nonce('myhome/currency/delete')); ?>"
            delete-title-text="<?php esc_attr_e('Are you sure?', 'myhome-core'); ?>"
            confirm-button-text="<?php esc_attr_e('Confirm', 'myhome-core'); ?>"
            cancel-button-text="<?php esc_attr_e('Cancel', 'myhome-core'); ?>"
        <?php if (!tdf_currencies()->isEmpty()) : ?>
            :initial-currencies="<?php echo htmlspecialchars(json_encode(tdf_currencies()->values())); ?>"
        <?php endif; ?>
    >
        <div slot-scope="props">
            <table class="wp-list-table widefat fixed striped posts myhome-backend-table myhome-backend-table--compact">
                <thead>
                <tr>
                    <th class="myhome-backend-table__col myhome-backend-table__col--primary">
                        <?php esc_html_e('Name', 'myhome-core'); ?>
                    </th>

                    <th class="myhome-backend-table__col">
                        <?php esc_html_e('Sign', 'myhome-core'); ?>
                    </th>

                    <th class="myhome-backend-table__col">
                        <?php esc_html_e('Sign Position', 'myhome-core'); ?>
                    </th>

                    <th class="myhome-backend-table__col">
                        <?php esc_html_e('Format', 'myhome-core'); ?>
                    </th>

                    <th class="myhome-backend-table__col">
                        <?php esc_html_e('Actions', 'myhome-core'); ?>
                    </th>
                </tr>

                <tbody>
                <tr v-for="(currency, index) in props.currencies" :key="index">
                    <th class="myhome-backend-table__cell myhome-backend-table__cell--primary">
                        {{ currency.name }}
                    </th>

                    <td class="myhome-backend-table__cell">
                        {{ currency.sign }}
                    </td>

                    <td class="myhome-backend-table__cell">
                        {{ currency.sign_position }}
                    </td>

                    <td class="myhome-backend-table__cell">
                        {{ currency.format }}
                    </td>

                    <td class="myhome-backend-table__cell">
                        <a
                                class="button button-secondary"
                                :href="'<?php echo esc_url(admin_url('admin.php?page=myhome-edit-currency&currencyId=')); ?>' + currency.id"
                        >
                            <?php esc_html_e('Edit', 'myhome-core'); ?>
                        </a>

                        <button
                                v-if="props.currencies.length > 1"
                                @click.prevent="props.onDelete(currency.id)"
                                class="button button-secondary"
                        >
                            <?php esc_html_e('Delete', 'myhome-core'); ?>
                        </button>
                    </td>
                </tr>
                </tbody>
                </thead>
            </table>
        </div>
    </mh-currencies>
</div>

<a
        class="button button-secondary"
        href="<?php echo esc_url(admin_url('admin.php?page=myhome-add-new-currency')); ?>"
>
    <?php esc_html_e('Add New Currency', 'myhome-core'); ?>
</a>