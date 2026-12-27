<table class="form-table">
    <tbody>
    <tr>
        <th scope="row">
            <label>
                <?php esc_html_e('Connect Terms', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <a
                    class="button button-secondary"
                    href="<?php echo esc_url(tdf_action_url(tdf_prefix() . '/term/relations/connect')); ?>"
            >
                <?php esc_html_e('Connect Terms', 'myhome-core'); ?>
            </a>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label>
                <?php esc_html_e('Order by most relevant', 'myhome-core'); ?>
            </label>
        </th>

        <td>
            <a
                    class="button button-secondary"
                    href="<?php echo esc_url(tdf_action_url('myhome/bugs/featured')); ?>"
            >
                <?php esc_html_e('Fix order by most relevant when using WP All Import'); ?>
            </a>
        </td>
    </tr>

    <tr>
        <th scope="row">
            <label>
                <?php echo sprintf(esc_html__('Regenerate %s titles', 'myhome-core'), tdf_string('listings')); ?>
            </label>
        </th>

        <td>
            <mh-generate-model-titles
                    request-url="<?php echo esc_url(tdf_action_url(tdf_prefix() . '/model/regenerate-titles')); ?>"
                    :count="<?php echo esc_attr(tdf_app('models_count')); ?>"
            >
                <div slot-scope="props">
                    <div v-if="!props.isDone">
                        <div v-if="!props.inProgress">
                            <button
                                    class="button button-secondary"
                                    @click="props.onStart"
                            >
                                <?php esc_html_e('Regenerate', 'myhome-core'); ?>
                            </button>

                            <p class="myhome-backend-description">
                                <?php esc_html_e('Note: This applies only when the "Settings -> SEO -> Auto-generate Title" option is enabled.', 'myhome-core'); ?>
                            </p>
                        </div>

                        <div v-if="props.inProgress">
                            <div class="spinner is-active" style="float:left;"></div>
                        </div>
                    </div>

                    <div v-if="props.isDone">
                        <strong><?php esc_html_e('Finished!', 'myhome-core'); ?></strong>
                    </div>
                </div>
            </mh-generate-model-titles>
        </td>
    </tr>
    </tbody>
</table>