<?php

/* @var \Tangibledesign\MyHome\Widgets\General\TagCloudWidget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-sidebar-widget">
    <h3 class="myhome-sidebar-widget__label">
        <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
    </h3>

    <div class="myhome-sidebar-widget__content">
        <div class="myhome-sidebar-tags">
            <?php wp_tag_cloud($mhCurrentWidget->getArgs()); ?>
        </div>
    </div>
</div>