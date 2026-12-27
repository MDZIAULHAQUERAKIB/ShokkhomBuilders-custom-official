<?php

use Tangibledesign\Framework\Models\Field\Fieldable;
use Tangibledesign\Framework\Models\Field\NumberField;

/* @var NumberField $mhField */
/* @var Fieldable $mhModel */
?>
<mh-number-field
        :field-id="<?php echo esc_attr($mhField->getId()); ?>"
        field-key="<?php echo esc_attr($mhField->getKey()); ?>"
        :field="<?php echo htmlspecialchars(json_encode($mhField)); ?>"
        :taxonomy-fields-values="props.taxonomyFieldsValues"
        :validation="props.validation"
        :is-required="<?php echo esc_attr($mhField->isRequired() ? 'true' : 'false'); ?>"
        initial-value="<?php echo esc_attr($mhField->getValue($mhModel)); ?>"
        :decimal-places="<?php echo esc_attr($mhField->getDecimalPlaces()); ?>"
        decimal-separator="<?php echo esc_attr(tdf_settings()->getDecimalSeparator()); ?>"
        :dependency-terms="props.dependencyTerms"
>
    <div
            slot-scope="fieldProps"
            v-if="fieldProps.isVisible"
            class="tdfm-field-group"
            :class="fieldProps.classes"
            data-name="<?php echo esc_attr($mhField->getName()); ?>"
    >
        <label
                class="tdfm-field-group__label"
                for="<?php echo esc_attr($mhField->getKey()); ?>"
        >
            <?php echo esc_html($mhField->getName()); ?>

            <?php if ($mhField->isRequired()): ?>
                <span class="tdfm-field-group__required">*</span>
            <?php endif; ?>
        </label>

        <div class="tdfm-field-group__field">
            <div class="tdfm-input">
                <input
                        id="<?php echo esc_attr($mhField->getKey()); ?>"
                        name="<?php echo esc_attr($mhField->getKey()); ?>"
                        :value="fieldProps.value"
                        @input="fieldProps.setValue($event.target.value)"
                        type="text"
                        @keypress.enter.prevent
                    <?php if ($mhField->hasInputPlaceholder()) : ?>
                        placeholder="<?php echo esc_attr($mhField->getInputPlaceholder()); ?>"
                    <?php else : ?>
                        placeholder="<?php echo esc_attr($mhField->getName()); ?>"
                    <?php endif; ?>
                >
            </div>
        </div>
    </div>
</mh-number-field>
