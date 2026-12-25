<?php
/* @var Tangibledesign\MyHome\Widgets\General\TermListWidget $mhCurrentWidget */
global $mhCurrentWidget;
?>
<div class="myhome-term-list">
    <?php foreach ($mhCurrentWidget->getTerms() as $mhTermData) :
        /* @var Tangibledesign\Framework\Models\Term\CustomTerm $mhTerm */
        $mhTerm = $mhTermData['term'];
        $mhImageSize = $mhCurrentWidget->getImageSizeSetting();
        $mhImageSrcset = !empty($mhTermData['image']['id']) ? wp_get_attachment_image_srcset($mhTermData['image']['id'], $mhImageSize) : '';
        $mhImageUrl = '';
        if (!empty($mhTermData['image']['id'])) {
            $mhImageUrl = wp_get_attachment_image_url($mhTermData['image']['id'], $mhImageSize);
        }

        if (empty($mhImageUrl) && !empty($mhTermData['image']['url'])) {
            $mhImageUrl = $mhTermData['image']['url'];
        }
        $mhRepeaterClass = '';
        if (!empty($mhTermData['_id'])) {
            $mhRepeaterClass = ' elementor-repeater-item-' . sanitize_html_class($mhTermData['_id']);
        }
        ?>
        <a
                class="myhome-term-list__item myhome-term-card<?php echo esc_attr($mhRepeaterClass); ?>"
                href="<?php echo esc_url($mhTerm->getUrl()); ?>"
        >
            <div class="myhome-term-card__image">
                <img
                        class="lazyload"
                    <?php if (!empty($mhImageSrcset)) : ?>
                        data-sizes="auto"
                        data-srcset="<?php echo esc_attr($mhImageSrcset); ?>"
                    <?php else : ?>
                        src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAMAAAACCAQAAAA3fa6RAAAADklEQVR42mNkAANGCAUAACMAA2w/AMgAAAAASUVORK5CYII="
                        data-src="<?php echo esc_url($mhImageUrl); ?>"
                    <?php endif; ?>
                        alt="<?php echo esc_attr($mhTerm->getName()); ?>"
                >
            </div>

            <div class="myhome-term-card__content">
                <div class="myhome-term-card__name">
                    <?php echo esc_html($mhTerm->getName()); ?>
                </div>

                <div class="myhome-term-card__count">
                    <?php echo esc_html($mhTerm->getCount() . ' ' . tdf_string('listings')); ?>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
</div>
