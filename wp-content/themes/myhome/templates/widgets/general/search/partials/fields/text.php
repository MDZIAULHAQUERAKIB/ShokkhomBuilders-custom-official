<?php
/* @var \Tangibledesign\Framework\Search\Field\TextSearchField $mhSearchField */
global $mhSearchField;
?>
<mh-text-search-field
        :field="<?php echo htmlspecialchars(json_encode($mhSearchField)); ?>"
        :filters="props.filters"
        :dependencies="props.dependencies"
>
    <div
            slot-scope="textField"
            v-if="textField.isVisible"
            class="myhome-field"
            :class="{'myhome-field--active': textField.value !== ''}"
    >
        <div class="myhome-relative">
            <input
                    type="text"
                    @input="textField.setValue($event.target.value)"
                    :value="textField.value"
                    placeholder="<?php echo esc_attr($mhSearchField->getPlaceholder()); ?>"
            >

            <div
                    v-if="textField.value !== ''"
                    class="myhome-field__icon myhome-field__icon--clear"
                    @click.prevent="textField.clear"
            ></div>
        </div>
    </div>
</mh-text-search-field>
