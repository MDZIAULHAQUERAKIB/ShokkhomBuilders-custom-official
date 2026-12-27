<?php

use Tangibledesign\Framework\Models\Template\TemplateType\TemplateType;

/* @var TemplateType $mhTemplateType */
?>
<mh-templates
        :templates="<?php echo htmlspecialchars(json_encode($mhTemplateType->getTemplates())); ?>"
        delete-request-url="<?php echo esc_url(tdf_action_url('myhome/template/delete')); ?>"
        delete-nonce="<?php echo esc_attr(wp_create_nonce('myhome/template/delete')); ?>"
        set-default-request-url="<?php echo esc_url(tdf_action_url('myhome/template/setDefault')); ?>"
        duplicate-request-url="<?php echo esc_url(tdf_action_url('myhome/template/duplicate')); ?>"
        type="<?php echo esc_attr($mhTemplateType->getType()); ?>"
        :default-template-id="<?php echo esc_attr($mhTemplateType->getDefaultTemplateId()); ?>"
        delete-title-text="<?php esc_attr_e('Are you sure?', 'myhome-core'); ?>"
        confirm-button-text="<?php esc_attr_e('Confirm', 'myhome-core'); ?>"
        cancel-button-text="<?php esc_attr_e('Cancel', 'myhome-core'); ?>"
>
    <div slot-scope="props" class="myhome-backend-content">
        <table class="wp-list-table widefat fixed striped posts myhome-backend-table myhome-backend-table--compact">
            <thead>
            <tr>
                <th class="myhome-backend-table__col myhome-backend-table__col--small"></th>

                <th class="myhome-backend-table__col myhome-backend-table__col--primary">
                    <?php esc_html_e('Name', 'myhome-core'); ?>
                </th>

                <th class="myhome-backend-table__col myhome-backend-table__col--wide">
                    <?php esc_html_e('Actions', 'myhome-core'); ?>
                </th>
            </tr>
            </thead>

            <tbody>
            <tr
                    v-for="template in props.templates"
                    :key="template.id"
            >
                <th>
                    <input
                            type="radio"
                            :checked="template.id === props.defaultTemplateId"
                            @click="props.setDefault(template.id)"
                    >
                </th>

                <th class="myhome-backend-table__cell myhome-backend-table__cell--primary">
                    <span>{{ template.name }}</span>
                </th>

                <td class="myhome-backend-table__cell">
                    <?php if ($mhTemplateType->getType() === 'post_single') : ?>
                        <?php if (tdf_query_blog_posts()->anyStatus()->take(1)->get()->isEmpty()) : ?>
                            <?php esc_html_e('Add at least 1 post to edit template', 'myhome-core'); ?><br>
                        <?php else : ?>
                            <a
                                    class="button button-small button-primary"
                                    :href="template.editUrl"
                                    target="_blank"
                            >
                                <?php esc_html_e('Edit', 'myhome-core'); ?>
                            </a>
                        <?php endif; ?>
                    <?php elseif ($mhTemplateType->getType() === 'listing_single') : ?>
                        <?php if (tdf_query_models()->anyStatus()->take(1)->get()->isEmpty()) : ?>
                            <?php esc_html_e('Add at least 1 listing to edit template', 'myhome-core'); ?><br>
                        <?php else : ?>
                            <a
                                    class="button button-small button-primary"
                                    :href="template.editUrl"
                                    target="_blank"
                            >
                                <?php esc_html_e('Edit', 'myhome-core'); ?>
                            </a>
                        <?php endif; ?>
                    <?php else : ?>
                        <a
                                class="button button-small button-primary"
                                :href="template.editUrl"
                                target="_blank"
                        >
                            <?php esc_html_e('Edit', 'myhome-core'); ?>
                        </a>
                    <?php endif; ?>

                    <button
                            class="button button-small button-secondary"
                            @click.prevent="props.duplicate(template.id)"
                    >
                        <?php esc_html_e('Duplicate', 'myhome-core'); ?>
                    </button>

                    <a
                            class="button button-small button-secondary"
                            :href="template.url"
                            target="_blank"
                            title="<?php esc_attr_e('Preview', 'myhome-core'); ?>"
                    >
                        <?php esc_html_e('Preview', 'myhome-core'); ?>
                    </a>

                    <button
                            v-if="props.templates.length > 1"
                            @click.prevent="props.delete(template.id)"
                            class="button button-small button-secondary"
                    >
                        <?php esc_html_e('Delete', 'myhome-core'); ?>
                    </button>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</mh-templates>