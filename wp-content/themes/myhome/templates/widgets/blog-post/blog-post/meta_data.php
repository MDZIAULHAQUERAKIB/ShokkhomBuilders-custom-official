<?php
/* @var array $args */
$mhItems = $args['items'] ?? [];
$mhBlogPost = $args['post'] ?? null;

if (!$mhBlogPost instanceof \Tangibledesign\Framework\Models\BlogPost || empty($mhItems)) {
    return;
}
?>
<div class="myhome-single-post__meta-wrapper">
    <?php foreach ($mhItems as $mhItem) : ?>
        <?php if ($mhItem['type'] === 'publish_date') : ?>
            <div class="myhome-single-post__meta">
                <div class="myhome-single-post__data">
                    <div class="myhome-single-post__data-icon">
                        <?php if (!empty($mhItem['custom_icon'])) : ?>
                            <?php tdf_render_icon($mhItem['custom_icon']); ?>
                        <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H64C28.7 64 0 92.7 0 128v16 48V448c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V192 144 128c0-35.3-28.7-64-64-64H344V24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H152V24zM48 192H400V448c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V192z"></path>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <?php echo esc_html($mhBlogPost->getPublishDate()); ?>
                </div>
            </div>
        <?php elseif ($mhItem['type'] === 'publish_date_diff') : ?>
            <div class="myhome-single-post__meta">
                <div class="myhome-single-post__data">
                    <div class="myhome-single-post__data-icon">
                        <?php if (!empty($mhItem['custom_icon'])) : ?>
                            <?php tdf_render_icon($mhItem['custom_icon']); ?>
                        <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H64C28.7 64 0 92.7 0 128v16 48V448c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V192 144 128c0-35.3-28.7-64-64-64H344V24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H152V24zM48 192H400V448c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V192z"></path>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <?php echo esc_html($mhBlogPost->getPublishDateDiff()); ?>
                </div>
            </div>
        <?php elseif ($mhItem['type'] === 'modified_date') : ?>
            <div class="myhome-single-post__meta">
                <div class="myhome-single-post__data">
                    <div class="myhome-single-post__data-icon">
                        <?php if (!empty($mhItem['custom_icon'])) : ?>
                            <?php tdf_render_icon($mhItem['custom_icon']); ?>
                        <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H64C28.7 64 0 92.7 0 128v16 48V448c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V192 144 128c0-35.3-28.7-64-64-64H344V24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H152V24zM48 192H400V448c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V192z"></path>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <?php echo esc_html($mhBlogPost->getModifiedDate()); ?>
                </div>
            </div>
        <?php elseif ($mhItem['type'] === 'user') :
            $mhUser = $mhBlogPost->getUser();
            if ($mhUser) :?>
                <div class="myhome-single-post__meta">
                    <div class="myhome-single-post__data">
                        <div class="myhome-single-post__data-icon">
                            <?php if (!empty($mhItem['custom_icon'])) : ?>
                                <?php tdf_render_icon($mhItem['custom_icon']); ?>
                            <?php else : ?>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z"/>
                                </svg>
                            <?php endif; ?>
                        </div>

                        <?php echo esc_html($mhUser->getDisplayName()); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php elseif ($mhItem['type'] === 'comments') : ?>
            <div class="myhome-single-post__meta">
                <div class="myhome-single-post__data">
                    <div class="myhome-single-post__data-icon">
                        <?php if (!empty($mhItem['custom_icon'])) : ?>
                            <?php tdf_render_icon($mhItem['custom_icon']); ?>
                        <?php else : ?>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">
                                <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path d="M88.2 309.1c9.8-18.3 6.8-40.8-7.5-55.8C59.4 230.9 48 204 48 176c0-63.5 63.8-128 160-128s160 64.5 160 128s-63.8 128-160 128c-13.1 0-25.8-1.3-37.8-3.6c-10.4-2-21.2-.6-30.7 4.2c-4.1 2.1-8.3 4.1-12.6 6c-16 7.2-32.9 13.5-49.9 18c2.8-4.6 5.4-9.1 7.9-13.6c1.1-1.9 2.2-3.9 3.2-5.9zM0 176c0 41.8 17.2 80.1 45.9 110.3c-.9 1.7-1.9 3.5-2.8 5.1c-10.3 18.4-22.3 36.5-36.6 52.1c-6.6 7-8.3 17.2-4.6 25.9C5.8 378.3 14.4 384 24 384c43 0 86.5-13.3 122.7-29.7c4.8-2.2 9.6-4.5 14.2-6.8c15.1 3 30.9 4.5 47.1 4.5c114.9 0 208-78.8 208-176S322.9 0 208 0S0 78.8 0 176zM432 480c16.2 0 31.9-1.6 47.1-4.5c4.6 2.3 9.4 4.6 14.2 6.8C529.5 498.7 573 512 616 512c9.6 0 18.2-5.7 22-14.5c3.8-8.8 2-19-4.6-25.9c-14.2-15.6-26.2-33.7-36.6-52.1c-.9-1.7-1.9-3.4-2.8-5.1C622.8 384.1 640 345.8 640 304c0-94.4-87.9-171.5-198.2-175.8c4.1 15.2 6.2 31.2 6.2 47.8l0 .6c87.2 6.7 144 67.5 144 127.4c0 28-11.4 54.9-32.7 77.2c-14.3 15-17.3 37.6-7.5 55.8c1.1 2 2.2 4 3.2 5.9c2.5 4.5 5.2 9 7.9 13.6c-17-4.5-33.9-10.7-49.9-18c-4.3-1.9-8.5-3.9-12.6-6c-9.5-4.8-20.3-6.2-30.7-4.2c-12.1 2.4-24.7 3.6-37.8 3.6c-61.7 0-110-26.5-136.8-62.3c-16 5.4-32.8 9.4-50 11.8C279 439.8 350 480 432 480z"/>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <?php echo esc_html($mhBlogPost->getCommentsText()); ?>
                </div>
            </div>
        <?php elseif ($mhItem['type'] === 'categories') : ?>
            <?php
            $mhCategories = $mhBlogPost->getCategories();
            if ($mhCategories->isNotEmpty()) : ?>
                <div class="myhome-single-post__meta">
                    <div class="myhome-single-post__data">
                        <div class="myhome-single-post__data-icon">
                            <?php if (!empty($mhItem['custom_icon'])) : ?>
                                <?php tdf_render_icon($mhItem['custom_icon']); ?>
                            <?php else : ?>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M0 80V229.5c0 17 6.7 33.3 18.7 45.3l176 176c25 25 65.5 25 90.5 0L418.7 317.3c25-25 25-65.5 0-90.5l-176-176c-12-12-28.3-18.7-45.3-18.7H48C21.5 32 0 53.5 0 80zm112 32a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/>
                                </svg>
                            <?php endif; ?>
                        </div>

                        <div class="myhome-single-post__categories">
                            <?php foreach ($mhCategories as $mhIndex => $mhCategory) : ?>
                                <?php if ($mhIndex) : ?>
                                    <span class="myhome-single-post__categories-separator">, </span>
                                <?php endif; ?>

                                <a
                                        class="myhome-single-post__category"
                                        href="<?php echo esc_url($mhCategory->getUrl()); ?>"
                                >
                                    <?php echo esc_html($mhCategory->getName()); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php elseif ($mhItem['type'] === 'tags') : ?>
            <?php
            $mhTags = $mhBlogPost->getTags();
            if ($mhTags->isNotEmpty()) : ?>
                <div class="myhome-single-post__meta">
                    <div class="myhome-single-post__data">
                        <div class="myhome-single-post__data-icon">
                            <?php if (!empty($mhItem['custom_icon'])) : ?>
                                <?php tdf_render_icon($mhItem['custom_icon']); ?>
                            <?php else : ?>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <!--!Font Awesome Free 6.5.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path d="M0 80V229.5c0 17 6.7 33.3 18.7 45.3l176 176c25 25 65.5 25 90.5 0L418.7 317.3c25-25 25-65.5 0-90.5l-176-176c-12-12-28.3-18.7-45.3-18.7H48C21.5 32 0 53.5 0 80zm112 32a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/>
                                </svg>
                            <?php endif; ?>
                        </div>

                        <div class="myhome-single-post__categories">
                            <?php foreach ($mhTags as $mhIndex => $mhTag) : ?>
                                <?php if ($mhIndex) : ?>
                                    <span class="myhome-single-post__categories-separator">, </span>
                                <?php endif; ?>

                                <a
                                        class="myhome-single-post__category"
                                        href="<?php echo esc_url($mhTag->getUrl()); ?>"
                                >
                                    <?php echo esc_html($mhTag->getName()); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    <?php endforeach; ?>
</div>