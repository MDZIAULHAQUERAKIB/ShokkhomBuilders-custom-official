<?php

use Tangibledesign\MyHome\Widgets\General\Search\HasPrimaryFields;

/* @var HasPrimaryFields $mhCurrentWidget */
global $mhCurrentWidget;

$mhPrimaryFields = $mhCurrentWidget->getPrimaryFields();
?>
<div class="myhome-main-search-form">
    <?php if ($mhPrimaryFields->isNotEmpty()) : ?>
        <div class="myhome-main-search-form__primary-wrapper">
            <div class="myhome-search-v2__container">
                <div class="myhome-main-search-form__primary">
                    <?php
                    global $mhSearchField;
                    foreach ($mhPrimaryFields as $mhSearchField) :
                        get_template_part('templates/widgets/general/search/partials/fields/horizontal/' . $mhSearchField->getType());
                    endforeach;
                    ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
