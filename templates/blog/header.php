<header class="myhome-app">
    <div class="myhome-menu-classic">
        <div class="myhome-menu-classic__inner">
            <div class="myhome-hide-mobile myhome-hide-tablet">
                <?php get_template_part('templates/blog/menu-desktop'); ?>
            </div>

            <div class="myhome-hide-desktop">
                <?php get_template_part('templates/blog/menu-mobile'); ?>
            </div>
        </div>
    </div>
</header>