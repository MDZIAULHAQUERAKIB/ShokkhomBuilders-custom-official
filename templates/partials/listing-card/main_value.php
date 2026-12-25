<?php
/* @var array $args */
$mhMainValue = $args['main_value'] ?? null;
$mhClass = $args['class'] ?? '';

if (!empty($mhMainValue)) : ?>
    <div class="myhome-listing-card-main-value<?php echo !empty($mhClass) ? ' ' . esc_attr($mhClass) : ''; ?>">
        <?php echo wp_kses_post($mhMainValue); ?>
    </div>
<?php elseif (!empty(tdf_app('card_main_value_text_when_empty'))) : ?>
    <div class="myhome-listing-card-main-value<?php echo !empty($mhClass) ? ' ' . esc_attr($mhClass) : ''; ?>">
        <?php echo esc_html(tdf_app('card_main_value_text_when_empty')); ?>
    </div>
<?php endif; ?>
