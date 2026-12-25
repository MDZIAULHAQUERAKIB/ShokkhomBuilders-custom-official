<?php

use Tangibledesign\MyHome\Widgets\General\Search\HasSidebarFields;

/* @var HasSidebarFields $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-search-sidebar" @click.stop.prevent>
    <?php
    global $mhSearchField;
    foreach ($mhCurrentWidget->getSidebarFields() as $mhSearchField) :
        get_template_part('templates/widgets/general/search/partials/fields/vertical/' . $mhSearchField->getType());
    endforeach;
    ?>
</div>