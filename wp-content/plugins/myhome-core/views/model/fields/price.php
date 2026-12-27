<?php

use Tangibledesign\Framework\Models\Field\Fieldable;
use Tangibledesign\Framework\Models\Field\PriceField;

/* @var PriceField $mhField */
/* @var Fieldable $mhModel */

foreach (tdf_currencies() as $currency) : ?>
    <mh-price-field
            :field-id="<?php echo esc_attr($mhField->getId()); ?>"
            field-key="<?php echo esc_attr($mhField->getValueKey($currency)); ?>"
            :field="<?php echo htmlspecialchars(json_encode($mhField)); ?>"
            :taxonomy-fields-values="props.taxonomyFieldsValues"
            :validation="props.validation"
            :is-required="<?php echo esc_attr($mhField->isRequired() ? 'true' : 'false'); ?>"
            initial-value="<?php echo esc_attr($mhField->getValueForBackendEditor($mhModel, $currency)); ?>"
            :decimal-places="<?php echo esc_attr($currency->getDecimalPlaces()); ?>"
            decimal-separator="<?php echo esc_attr($currency->getDecimalSeparator()); ?>"
            thousands-separator="<?php echo esc_attr($currency->getThousandsSeparator()); ?>"
            currency-sign="<?php echo esc_attr($currency->getSign()); ?>"
            currency-sign-position="<?php echo esc_attr($currency->getSignPosition() === 'before' ? 'p' : 's'); ?>"
            :dependency-terms="props.dependencyTerms"
            :is-indian-currency="<?php echo esc_attr($currency->isIndian() ? 'true' : 'false'); ?>"
    >
        <div
                slot-scope="fieldProps"
                v-if="fieldProps.isVisible"
                class="tdfm-field-group"
                :class="fieldProps.classes"
                data-name="<?php echo esc_attr($mhField->getName() . ' (' . $currency->getSign() . ')'); ?>"
        >
            <label
                    class="tdfm-field-group__label"
                    for="<?php echo esc_attr($mhField->getValueKey($currency)); ?>"
            >
                <?php echo esc_html($mhField->getName()); ?>

                <?php if ($mhField->isRequired()): ?>
                    <span class="tdfm-field-group__required">*</span>
                <?php endif; ?>
            </label>

            <div class="tdfm-field-group__field">
                <div class="tdfm-input">
                    <input
                            id="<?php echo esc_attr($mhField->getValueKey($currency)); ?>"
                            name="<?php echo esc_attr($mhField->getKey()); ?>[<?php echo esc_attr($mhField->getValueKey($currency)); ?>]"
                            :value="fieldProps.value"
                            @input="fieldProps.setValue($event.target.value)"
                            type="text"
                            @keypress.enter.prevent
                        <?php if ($mhField->hasInputPlaceholder()) : ?>
                            placeholder="<?php echo esc_attr($mhField->getInputPlaceholder()); ?> (<?php echo esc_attr($currency->getSign()); ?>)"
                        <?php else : ?>
                            placeholder="<?php echo esc_attr($mhField->getName()); ?> (<?php echo esc_attr($currency->getSign()); ?>)"
                        <?php endif; ?>
                    >
                </div>
            </div>
        </div>
    </mh-price-field>
<?php
endforeach;