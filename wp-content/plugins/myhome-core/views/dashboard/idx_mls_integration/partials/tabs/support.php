<div v-show="tabs.tab === 'support'" class="tabs-content">
    <div class="myhome-idx-support-card">
        <h2 class="myhome-idx-support-card__heading"><?php esc_html_e("We're here for you. Seriously, just write to us!", 'myhome-core'); ?></h2>
        <p class="myhome-idx-support-card__description">
            <?php esc_html_e("Have a question? Need a hand with setup? Just want to make sure everything's running smoothly? Whatever it is, big or small, we love hearing from you. No question is too simple, no topic too niche. Hit us up and let's figure it out together.", 'myhome-core'); ?>
        </p>

        <a href="mailto:support@idxplugin.com" class="myhome-idx-support-card__email">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            support@idxplugin.com
        </a>

        <p class="myhome-idx-support-card__note"><?php esc_html_e('We respond as quickly as possible.', 'myhome-core'); ?></p>
    </div>
</div>
