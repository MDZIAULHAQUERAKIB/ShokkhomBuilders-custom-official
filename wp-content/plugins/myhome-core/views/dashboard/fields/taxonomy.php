<?php

use Tangibledesign\Framework\Models\Field\TaxonomyField;

/* @var TaxonomyField $field */
global $field;
?>
<tr>
    <th scope="row">
        <label for="<?php echo esc_attr(TaxonomyField::MULTILEVEL); ?>">
            <?php esc_html_e('Multilevel', 'myhome-core'); ?>
        </label>
    </th>

    <td>
        <label for="<?php echo esc_attr(TaxonomyField::MULTILEVEL); ?>">
            <input
                    name="<?php echo esc_attr(TaxonomyField::MULTILEVEL); ?>"
                    id="<?php echo esc_attr(TaxonomyField::MULTILEVEL); ?>"
                    type="checkbox"
                    value="1"
                <?php if ($field->isMultilevel()) : ?>
                    checked
                <?php endif; ?>
            >

            <?php esc_html_e('Allows you to create a multi-level hierarchy of terms.', 'myhome-core'); ?>
        </label>
    </td>
</tr>

<tr>
    <th scope="row">
        <label for="<?php echo esc_attr(TaxonomyField::SEARCH_LOGIC); ?>">
            <?php esc_html_e('Search Logic', 'myhome-core'); ?>
        </label>
    </th>

    <td>
        <select
                name="<?php echo esc_attr(TaxonomyField::SEARCH_LOGIC); ?>"
                id="<?php echo esc_attr(TaxonomyField::SEARCH_LOGIC); ?>"
                class="tdf-selectize-init"
            <?php if ($field->isMultilevel()) : ?>
                disabled
            <?php endif; ?>
        >
            <option
                    value="<?php echo esc_attr(TaxonomyField::SEARCH_LOGIC_AND); ?>"
                <?php if ($field->getSearchLogic() === TaxonomyField::SEARCH_LOGIC_AND) : ?>
                    selected
                <?php endif; ?>
            >
                <?php esc_html_e('AND', 'myhome-core'); ?>
            </option>

            <option
                    value="<?php echo esc_attr(TaxonomyField::SEARCH_LOGIC_OR); ?>"
                <?php if ($field->getSearchLogic() === TaxonomyField::SEARCH_LOGIC_OR) : ?>
                    selected
                <?php endif; ?>
            >
                <?php esc_html_e('OR', 'myhome-core'); ?>
            </option>
        </select>

        <?php if ($field->isMultilevel()) : ?>
            <p class="description">
                <?php esc_html_e('Always "and" for multilevel taxonomy.', 'myhome-core'); ?>
            </p>
        <?php endif; ?>
    </td>
</tr>

<tr>
    <th scope="row">
        <label for="<?php echo esc_attr(TaxonomyField::MULTIPLE_VALUES); ?>">
            <?php esc_html_e('Allow Multiple Values', 'myhome-core'); ?>
        </label>
    </th>

    <td>
        <label for="<?php echo esc_attr(TaxonomyField::MULTIPLE_VALUES); ?>">
            <input
                    name="<?php echo esc_attr(TaxonomyField::MULTIPLE_VALUES); ?>"
                    id="<?php echo esc_attr(TaxonomyField::MULTIPLE_VALUES); ?>"
                    type="checkbox"
                    value="1"
                <?php if ($field->isMultilevel()) : ?>
                    disabled
                <?php endif; ?>
                <?php if ($field->multipleValues()) : ?>
                    checked
                <?php endif; ?>
            >

            <?php if ($field->isMultilevel()) : ?>

                <?php esc_html_e('Always enabled for multilevel taxonomy.', 'myhome-core'); ?>
            <?php endif; ?>
        </label>
    </td>
</tr>

<tr>
    <th scope="row">
        <label for="<?php echo esc_attr(TaxonomyField::FIELD_DEPENDENCY); ?>">
            <?php esc_html_e('Field dependency', 'myhome-core'); ?>
        </label>
    </th>

    <td>
        <label for="<?php echo esc_attr(TaxonomyField::FIELD_DEPENDENCY); ?>">
            <input
                    name="<?php echo esc_attr(TaxonomyField::FIELD_DEPENDENCY); ?>"
                    id="<?php echo esc_attr(TaxonomyField::FIELD_DEPENDENCY); ?>"
                    type="checkbox"
                    value="1"
                <?php if ($field->fieldDependency()) : ?>
                    checked
                <?php endif; ?>
            >

            <p class="description myhome-backend-description">
                <?php esc_html_e('It allows you to show and hide specific fields on the search form and the form for adding an ad, depending on the selected terms of this taxonomy.',
                    'myhome-core'); ?>
            </p>
        </label>
    </td>
</tr>

<?php
if ($field->fieldDependency()) :
    tdf_load_view('dashboard/fields/partials/field_dependency', compact('field'));
endif;
?>

<tr>
    <th scope="row">
        <label for="<?php echo esc_attr(TaxonomyField::SHOW_FIELD_DEPENDENCY_ON_TERM_PAGE); ?>">
            <?php esc_html_e('Display Field Dependency on Term Pages', 'myhome-core'); ?>
        </label>
    </th>

    <td>
        <label for="<?php echo esc_attr(TaxonomyField::SHOW_FIELD_DEPENDENCY_ON_TERM_PAGE); ?>">
            <input
                    name="<?php echo esc_attr(TaxonomyField::SHOW_FIELD_DEPENDENCY_ON_TERM_PAGE); ?>"
                    id="<?php echo esc_attr(TaxonomyField::SHOW_FIELD_DEPENDENCY_ON_TERM_PAGE); ?>"
                    type="checkbox"
                    value="1"
                <?php if ($field->showFieldDependencyOnTermPage()) : ?>
                    checked
                <?php endif; ?>
            >

            <p class="description myhome-backend-description">
                <?php esc_html_e('Enable this option to show field dependency options on the create/edit term page. This will allow you to configure and manage field relationships more easily when creating or editing terms.',
                    'myhome-core'); ?>
            </p>
        </label>
    </td>
</tr>

<tr>
    <th scope="row">
        <label for="<?php echo esc_attr(TaxonomyField::PARENT_TAXONOMY_FIELDS); ?>">
            <?php esc_html_e('Parent taxonomies', 'myhome-core'); ?>
        </label>
    </th>

    <td>
        <select
                name="<?php echo esc_attr(TaxonomyField::PARENT_TAXONOMY_FIELDS); ?>[]"
                id="<?php echo esc_attr(TaxonomyField::PARENT_TAXONOMY_FIELDS); ?>"
                class="tdf-selectize-init"
                placeholder="<?php esc_attr_e('Not set', 'myhome-core'); ?>"
                multiple
        >
            <option value="0">
                <?php esc_html_e('Not set', 'myhome-core'); ?>
            </option>

            <?php foreach (tdf_taxonomy_fields() as $taxonomyField) :
                /* @var TaxonomyField $taxonomyField */
                if ($taxonomyField->getId() === $field->getId()) {
                    continue;
                }
                ?>
                <option
                        value="<?php echo esc_attr($taxonomyField->getId()); ?>"
                    <?php if (in_array($taxonomyField->getId(), $field->getParentTaxonomyFieldIds(), true)) : ?>
                        selected
                    <?php endif; ?>
                >
                    <?php echo esc_html($taxonomyField->getName()); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </td>
</tr>

