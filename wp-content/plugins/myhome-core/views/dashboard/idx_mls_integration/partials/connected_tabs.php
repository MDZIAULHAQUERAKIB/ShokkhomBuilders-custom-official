<?php

$tab = isset($viewData['tab']) ? (string) $viewData['tab'] : 'welcome';
$adminPageUrl = isset($viewData['adminPageUrl']) ? (string) $viewData['adminPageUrl'] : '';
?>
<mh-tabs
    initial-tab="<?php echo esc_attr($tab); ?>"
    base-url="<?php echo esc_url($adminPageUrl); ?>"
>
    <div slot-scope="tabs">
        <h2 class="nav-tab-wrapper">
            <a
                @click="tabs.setTab('welcome')"
                href="#"
                class="nav-tab"
                :class="{'nav-tab-active': tabs.tab === 'welcome'}"
            >
                <?php esc_html_e('Welcome', 'myhome-core'); ?>
            </a>

            <a
                @click="tabs.setTab('templates')"
                href="#"
                class="nav-tab"
                :class="{'nav-tab-active': tabs.tab === 'templates'}"
            >
                <?php esc_html_e('IDX Broker Pages', 'myhome-core'); ?>
            </a>

            <a
                @click="tabs.setTab('widgets')"
                href="#"
                class="nav-tab"
                :class="{'nav-tab-active': tabs.tab === 'widgets'}"
            >
                <?php esc_html_e('IDX Plugin Widgets', 'myhome-core'); ?>
            </a>

            <a
                @click="tabs.setTab('settings')"
                href="#"
                class="nav-tab"
                :class="{'nav-tab-active': tabs.tab === 'settings'}"
            >
                <?php esc_html_e('Settings', 'myhome-core'); ?>
            </a>

            <a
                @click="tabs.setTab('support')"
                href="#"
                class="nav-tab"
                :class="{'nav-tab-active': tabs.tab === 'support'}"
            >
                <?php esc_html_e('Support', 'myhome-core'); ?>
            </a>
        </h2>

        <template>
            <?php require __DIR__.'/tabs/welcome.php'; ?>
            <?php require __DIR__.'/tabs/templates.php'; ?>
            <?php require __DIR__.'/tabs/widgets.php'; ?>
            <?php require __DIR__.'/tabs/settings.php'; ?>
            <?php require __DIR__.'/tabs/support.php'; ?>
        </template>
    </div>
</mh-tabs>
