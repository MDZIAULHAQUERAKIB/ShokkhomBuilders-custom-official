<?php

use Tangibledesign\Framework\Models\Field\Fieldable;
use Tangibledesign\Framework\Models\Field\RichTextField;

/* @var RichTextField $mhField */
/* @var Fieldable $mhModel */
?>

<h3><?php echo esc_html($mhField->getName()); ?></h3>

<?php wp_editor($mhField->getValue($mhModel), $mhField->getKey()); ?>
