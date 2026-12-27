<?php
/* @var \Tangibledesign\MyHome\Widgets\General\LoanCalculatorLinkWidget $mhCurrentWidget */
global $mhCurrentWidget;

if (!$mhCurrentWidget->hasPrice()) {
    return;
}
?>
<div class="myhome-app">
    <div class="myhome-loan-calculator-link">
        <template>
            <mh-scroll-to-link selector=".myhome-loan-calculator-anchor" prefix="myhome">
                <a slot-scope="props" v-if="props.visible" @click.prevent="props.onClick" href="#">
                    <i class="fas fa-calculator"></i> 
                    <?php echo esc_html($mhCurrentWidget->getLabel()); ?>
                </a>
            </mh-scroll-to-link>
        </template>
    </div>
</div>