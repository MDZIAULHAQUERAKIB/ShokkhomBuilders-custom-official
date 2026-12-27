<?php

namespace Tangibledesign\Framework\Providers;

use Elementor\Plugin;
use Elementor\Utils;
use Exception;
use Tangibledesign\Framework\Core\Demo;
use Tangibledesign\Framework\Core\ServiceProvider;
use Tangibledesign\Framework\Models\BlogPost;
use Tangibledesign\Framework\Models\Field\TaxonomyField;
use Tangibledesign\MyHome\Integrations\TangibleWp\HostedProfileContext;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpClient;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpClientException;
use Tangibledesign\MyHome\Integrations\TangibleWp\TangibleWpConnectionStore;
use WC_Install;
use WP_Query;

class DemosServiceProvider extends ServiceProvider
{
    /**
     * @var bool
     */
    protected bool $fullDemo = false;

    /**
     * @var array<string, mixed>|null
     */
    private ?array $tangibleWpDemoManifest = null;

    /**
     * @return void
     */
    public function initiation(): void
    {
        $this->container['demos'] = static function () {
            return tdf_collect(apply_filters(tdf_prefix() . '/demoImporter/demos', []))->map(static function ($demo) {
                return new Demo($demo);
            });
        };
    }

    public function afterInitiation(): void
    {
        add_filter(tdf_prefix() . '/demoImporter/isAvailable', [$this, 'demoImporterIsAvailable']);

        add_action('admin_post_' . tdf_prefix() . '/demoImporter/prepare', [$this, 'prepare']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/meta', [$this, 'meta']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/posts', [$this, 'addPosts']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/terms', [$this, 'addTerms']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/term_taxonomy', [$this, 'addTermTaxonomy']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/term_relationships', [$this, 'addTermRelationships']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/term_meta', [$this, 'addTermMeta']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/comments', [$this, 'addComments']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/options', [$this, 'addOptions']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/users', [$this, 'addUsers']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/media', [$this, 'addMedia']);
        add_action('admin_post_' . tdf_prefix() . '/demoImporter/cache', [$this, 'reset']);

        add_action('admin_menu', static function () {
            if (!current_user_can('manage_options')) {
                return;
            }

            if (!tdf_settings()->demoImporterIsAvailable()) {
                return;
            }

            if (class_exists(HostedProfileContext::class) && !(new HostedProfileContext())->allowsProductDemoImporters()) {
                return;
            }

            if (tdf_settings()->showDemoImporter()) {
                add_menu_page(
                    tdf_admin_string('demo_importer'),
                    tdf_admin_string('demo_importer'),
                    'manage_options',
                    tdf_prefix() . '_demo_importer',
                    static function () {
                        tdf_load_view('importer/importer');
                    },
                    'dashicons-migrate',
                    2
                );

                return;
            }

            add_submenu_page(
                tdf_prefix() . '_hidden',
                tdf_admin_string('demo_importer'),
                tdf_admin_string('demo_importer'),
                'manage_options',
                tdf_prefix() . '_demo_importer',
                static function () {
                    tdf_load_view('importer/importer');
                }
            );
        });

        add_action('admin_init', [$this, 'refreshTermsCount']);

        add_action('admin_init', static function () {
            $redirect = get_option(tdf_prefix() . '_importer_redirect');
            if (!empty($redirect)) {
                update_option(tdf_prefix() . '_importer_redirect', 0);

                if (
                    !tdf_settings()->showDemoImporter()
                    || (class_exists(HostedProfileContext::class) && !(new HostedProfileContext())->allowsProductDemoImporters())
                ) {
                    return;
                }

                wp_safe_redirect(admin_url('admin.php?page=' . tdf_prefix() . '_demo_importer'));
                exit;
            }
        });
    }

    /**
     * @param bool|mixed $available
     */
    public function demoImporterIsAvailable($available): bool
    {
        if (class_exists(HostedProfileContext::class) && !(new HostedProfileContext())->allowsProductDemoImporters()) {
            return false;
        }

        return (bool)$available;
    }

    public function meta(): void
    {
        $this->assertDemoImportAllowed();

        if ($this->isLegacyDemoImportFlow()) {
            wp_send_json($this->getData($this->getSourceUrl() . '/meta.json?time=' . time()));
        }

        wp_send_json($this->getTangibleWpDemoArtifactData('meta'));
    }

    public function reset(): void
    {
        $this->assertDemoImportAllowed();

        $this->clearCache();

        update_option(tdf_prefix() . '_refresh_terms_count', 1);

        tdf_settings()->setDisableDemoImporter(0);
        tdf_settings()->save();

        do_action(tdf_prefix() . '/demoImporter/finished');

        do_action(tdf_prefix() . '/urls/flush');

        $this->fixMenus();
    }

    /** @noinspection SqlNoDataSourceInspection */
    public function prepare(): void
    {
        $this->assertDemoImportAllowed();

        $this->clearCache();

        update_option(tdf_prefix() . '_status', 'demo_installation');

        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->posts} ");
        $wpdb->query("DELETE FROM {$wpdb->postmeta} ");
        $wpdb->query("DELETE FROM {$wpdb->commentmeta} ");
        $wpdb->query("DELETE FROM {$wpdb->comments} ");
        $wpdb->query("DELETE FROM {$wpdb->terms} ");
        $wpdb->query("DELETE FROM {$wpdb->term_taxonomy} ");
        $wpdb->query("DELETE FROM {$wpdb->term_relationships} ");
        $wpdb->query("DELETE FROM {$wpdb->termmeta} ");
        $wpdb->query("DELETE FROM {$wpdb->users} WHERE ID != 1 AND ID != " . get_current_user_id());
        $wpdb->query("DELETE FROM {$wpdb->usermeta} WHERE user_id != 1 AND user_id != " . get_current_user_id());
    }

    /**
     * @return string
     */
    private function getSourceUrl(): string
    {
        if (!isset($_POST['demoKey'])) {
            return '';
        }

        return apply_filters(tdf_prefix() . '/demoImporter/sourceUrl', '') . '/' . $_POST['demoKey'];
    }

    /**
     * @return string
     */
    private function getDemoUrl(): string
    {
        $demo = $this->getDemo();

        if (!$demo) {
            return '';
        }

        return $demo->getUrl();
    }

    public function addPosts(): void
    {
        $this->assertDemoImportAllowed();

        if (!isset($_POST['start'], $_POST['limit'], $_POST['demoKey'])) {
            return;
        }

        $start = (int)$_POST['start'];
        $end = (int)$_POST['limit'];

        $posts = get_option(tdf_prefix() . '_demo_posts');
        if (empty($posts)) {
            $posts = $this->getDemoImportData('posts', $this->getSourceUrl() . '/posts.json?time=' . time());
            update_option(tdf_prefix() . '_demo_posts', $posts);
        }

        global $wpdb;

        $exclude = [];

        for ($i = $start; $i < $end; $i++) {
            $post = $posts[$i]['post'];
            $post_meta = $posts[$i]['post_meta'];

            if (in_array($post['ID'], $exclude, true)) {
                continue;
            }

            if (!$this->fullDemo) {
                $post['post_author'] = get_current_user_id();
            }

            $wpdb->insert($wpdb->posts, $post);

            if (is_array($post_meta)) {
                foreach ($post_meta as $key => $meta) {
                    if ($meta['meta_key'] === '_menu_item_url' && $post['post_type'] === 'nav_menu_item') {
                        $meta['meta_value'] = str_replace($this->getDemoUrl(), site_url(), $meta['meta_value']);
                    }

                    $check = get_post_meta_by_id($meta['meta_id']);
                    if (!$check) {
                        $wpdb->insert(
                            $wpdb->postmeta,
                            $meta
                        );
                    }
                }
            }
        }
    }

    public function addTerms(): void
    {
        $this->assertDemoImportAllowed();

        if (isset($_POST['start'], $_POST['limit'])) {
            $start = (int)$_POST['start'];
            $end = (int)$_POST['limit'];

            $terms = get_option(tdf_prefix() . '_demo_terms');
            if (empty($terms)) {
                $terms = $this->getDemoImportData('terms', $this->getSourceUrl() . '/terms.json');
                update_option(tdf_prefix() . '_demo_terms', $terms);
            }

            global $wpdb;

            $excluded = [''];

            for ($i = $start; $i < $end; $i++) {
                if (in_array($terms[$i]['term_id'], $excluded, true)) {
                    continue;
                }

                $wpdb->insert($wpdb->terms, $terms[$i]);
            }
        }
    }

    public function addTermTaxonomy(): void
    {
        $this->assertDemoImportAllowed();

        if (isset($_POST['start'], $_POST['limit'])) {
            $start = (int)$_POST['start'];
            $end = (int)$_POST['limit'];

            $termTaxonomy = get_option(tdf_prefix() . '_demo_term_taxonomy');
            if (empty($termTaxonomy)) {
                $termTaxonomy = $this->getDemoImportData('term_taxonomy', $this->getSourceUrl() . '/term_taxonomy.json');
                update_option(tdf_prefix() . '_demo_term_taxonomy', $termTaxonomy);
            }

            global $wpdb;
            for ($i = $start; $i < $end; $i++) {
                $wpdb->insert($wpdb->term_taxonomy, $termTaxonomy[$i]);
            }
        }
    }

    public function addTermRelationships(): void
    {
        $this->assertDemoImportAllowed();

        if (isset($_POST['start'], $_POST['limit'])) {
            $start = (int)$_POST['start'];
            $end = (int)$_POST['limit'];

            $termRelationships = get_option(tdf_prefix() . '_demo_term_relationships');
            if (empty($termRelationships)) {
                $termRelationships = $this->getDemoImportData('term_relationships', $this->getSourceUrl() . '/term_relationships.json');
                update_option(tdf_prefix() . '_demo_term_relationships', $termRelationships);
            }

            global $wpdb;
            for ($i = $start; $i < $end; $i++) {
                if (!isset($termRelationships[$i])) {
                    continue;
                }
                $wpdb->insert($wpdb->term_relationships, $termRelationships[$i]);
            }
        }
    }

    public function addTermMeta(): void
    {
        $this->assertDemoImportAllowed();

        if (isset($_POST['start'], $_POST['limit'])) {
            $start = (int)$_POST['start'];
            $end = (int)$_POST['limit'];

            $termMeta = get_option(tdf_prefix() . '_demo_term_meta');
            if (empty($termMeta)) {
                $termMeta = $this->getDemoImportData('term_meta', $this->getSourceUrl() . '/term_meta.json');
                update_option(tdf_prefix() . '_demo_term_meta', $termMeta);
            }

            global $wpdb;
            for ($i = $start; $i < $end; $i++) {
                $wpdb->insert($wpdb->termmeta, $termMeta[$i]);
            }
        }
    }

    public function addComments(): void
    {
        $this->assertDemoImportAllowed();

        if (!$this->fullDemo) {
            return;
        }

        if (isset($_POST['start'], $_POST['limit'])) {
            $start = (int)$_POST['start'];
            $end = (int)$_POST['limit'];
            $comments = $this->getDemoImportData('comments', $this->getSourceUrl() . '/comments.json');

            global $wpdb;
            for ($i = $start; $i < $end; $i++) {
                $comment = $comments[$i]['comment'];
                $comment_meta = $comments[$i]['comment_meta'];
                $wpdb->insert($wpdb->comments, $comment);
                if (is_array($comment_meta)) {
                    foreach ($comment_meta as $meta) {
                        $wpdb->insert($wpdb->commentmeta, $meta);
                    }
                }
            }
        }
    }

    /** @noinspection SqlNoDataSourceInspection */
    public function addOptions(): void
    {
        $this->assertDemoImportAllowed();

        if (isset($_POST['start'], $_POST['limit'])) {
            $start = (int)$_POST['start'];
            $end = (int)$_POST['limit'];
            $options = $this->getDemoImportData('options', $this->getSourceUrl() . '/options.json');

            global $wpdb;
            for ($i = $start; $i < $end; $i++) {
                $option = $options[$i];

                if ($option['option_name'] === 'theme_mods_' . tdf_prefix() . '-child' || $option['option_name'] === 'theme_mods_' . tdf_prefix()) {
                    $theme = get_option('stylesheet');
                    $option['option_name'] = 'theme_mods_' . $theme;
                }

                $wpdb->query("
                    DELETE FROM {$wpdb->options}
                    WHERE option_name = '" . $option['option_name'] . "'
                ");
                $wpdb->insert(
                    $wpdb->options,
                    array(
                        'option_name' => $option['option_name'],
                        'option_value' => $option['option_value'],
                        'autoload' => $option['autoload']
                    )
                );
            }
        }
    }

    public function addUsers(): void
    {
        $this->assertDemoImportAllowed();

        if (isset($_POST['start'], $_POST['limit'])) {
            $start = (int)$_POST['start'];
            $end = (int)$_POST['limit'];
            $users = $this->getDemoImportData('users', $this->getSourceUrl() . '/users.json');
            $current_user = wp_get_current_user();

            global $wpdb;
            for ($i = $start; $i < $end; $i++) {
                $user = $users[$i]['user'];
                if ($user['user_login'] === 'admin'
                    || $user['ID'] === get_current_user_id()
                    || $user['ID'] === 1
                    || $user['ID'] === '1'
                ) {
                    continue;
                }

                $user['user_pass'] = $current_user->data->user_pass;
                $user_meta = $users[$i]['user_meta'];
                $wpdb->insert($wpdb->users, $user);
                foreach ($user_meta as $meta) {
                    $test = get_metadata_by_mid('user', $meta['umeta_id']);
                    if ($test !== false) {
                        continue;
                    }

                    $wpdb->insert($wpdb->usermeta, $meta);
                    if (strpos($meta['meta_key'], '_capabilities') !== false) {
                        if (strpos($meta['meta_value'], tdf_prefix() . '_user') !== false) {
                            $role = tdf_prefix() . '_user';
                        } elseif (strpos($meta['meta_value'], 'editor') !== false) {
                            $role = 'editor';
                        } elseif (strpos($meta['meta_value'], 'subscriber') !== false) {
                            $role = 'subscriber';
                        }

                        if (isset($role)) {
                            wp_update_user(['ID' => $user['ID'], 'role' => $role]);
                        }
                    }
                }
            }
        }
    }

    /**
     * @return string
     */
    private function getDemoKey(): string
    {
        if (!isset($_POST['demoKey']) || !is_string($_POST['demoKey'])) {
            return '';
        }

        return sanitize_key(wp_unslash($_POST['demoKey']));
    }

    /**
     * @return Demo|false
     */
    private function getDemo()
    {
        return tdf_app('demos')->find(function ($demo) {
            /* @var Demo $demo */
            return $demo->getKey() === $this->getDemoKey();
        });
    }

    public function addMedia(): void
    {
        $this->assertDemoImportAllowed();

        $demo = $this->getDemo();
        if ($this->isLegacyDemoImportFlow() && !$demo) {
            return;
        }

        $upload_dir = wp_upload_dir();
        $save_path = $upload_dir['basedir'] . '/';

        if (isset($_POST['start'], $_POST['limit'])) {
            $start = (int)$_POST['start'];
            $end = (int)$_POST['limit'];

            $media = get_option(tdf_prefix() . '_demo_media');
            if (empty($media)) {
                $media = $this->getDemoImportData('media', $this->getSourceUrl() . '/media.json');
                update_option(tdf_prefix() . '_demo_media', $media);
            }

            global $wpdb;
            $generateLocalMetadata = $this->shouldGenerateLocalAttachmentMetadata();

            for ($i = $start; $i < $end; $i++) {
                if (!isset($media[$i])) {
                    continue;
                }

                $attachment = $media[$i]['attachment'];
                $attachment_meta = $media[$i]['attachment_meta'];

                $attachmentId = isset($attachment['ID']) ? (int)$attachment['ID'] : 0;
                if ($attachmentId === 0 || !get_post($attachmentId)) {
                    $check = $wpdb->insert($wpdb->posts, $attachment);
                    if (!$check) {
                        continue;
                    }
                }

                if (!is_array($attachment_meta)) {
                    continue;
                }

                $attachmentMetadata = null;
                foreach ($attachment_meta as $meta) {
                    if ($meta['meta_key'] === '_wp_attachment_metadata') {
                        $attachmentMetadata = unserialize($meta['meta_value']);

                        if (isset($attachmentMetadata['sizes'])) {
                            unset($attachmentMetadata['sizes']['woocommerce_thumbnail']);
                            unset($attachmentMetadata['sizes']['woocommerce_single']);
                            unset($attachmentMetadata['sizes']['woocommerce_gallery_thumbnail']);
                            unset($attachmentMetadata['sizes']['shop_catalog']);
                            unset($attachmentMetadata['sizes']['shop_single']);
                            unset($attachmentMetadata['sizes']['shop_thumbnail']);
                        }

                        break;
                    }
                }

                foreach ($attachment_meta as $key => $meta) {
                    if ($meta['meta_key'] === '_wp_attachment_metadata' && is_array($attachmentMetadata)) {
                        if ($generateLocalMetadata) {
                            continue;
                        }

                        $meta['meta_value'] = serialize($attachmentMetadata);
                    }

                    if ($meta['meta_key'] === '_wp_attached_file') {
                        $name = $save_path . $meta['meta_value'];

                        $dir = dirname($name);
                        if (!is_dir($dir)) {
                            mkdir($dir, 0777, true);
                        }
                        $file = $this->getMediaFile((string)$meta['meta_value'], $demo ?: null);
                        if ($file === '' && !file_exists($name)) {
                            continue;
                        }

                        if ($file !== '') {
                            file_put_contents($name, $file);
                        }

                        if ($generateLocalMetadata) {
                            $metadata = wp_generate_attachment_metadata($attachment['ID'], $name);
                            if (!empty($metadata)) {
                                wp_update_attachment_metadata($attachment['ID'], $metadata);
                            }
                        } elseif (is_array($attachmentMetadata) && isset($attachmentMetadata['sizes'])) {
                            $basePath = trailingslashit(dirname($meta['meta_value']));
                            foreach ($attachmentMetadata['sizes'] as $size) {
                                if (empty($size['file'])) {
                                    continue;
                                }

                                $sizeName = $save_path . $basePath . $size['file'];
                                if (file_exists($sizeName)) {
                                    continue;
                                }

                                $sizeFile = $this->getMediaFile($basePath . $size['file'], $demo ?: null);
                                if ($sizeFile !== '') {
                                    file_put_contents($sizeName, $sizeFile);
                                }
                            }
                        } else {
                            $metadata = wp_generate_attachment_metadata($attachment['ID'], $name);
                            if (!empty($metadata)) {
                                wp_update_attachment_metadata($attachment['ID'], $metadata);
                            }
                        }
                    }

                    $check = get_post_meta_by_id($meta['meta_id']);
                    if (!$check) {
                        $wpdb->insert($wpdb->postmeta, $meta);
                    }
                }
            }
        }
    }

    private function shouldGenerateLocalAttachmentMetadata(): bool
    {
        return !$this->isLegacyDemoImportFlow();
    }

    /** @noinspection SqlNoDataSourceInspection */
    public function clearCache(): void
    {
        global $wp_rewrite;
        $wp_rewrite->set_permalink_structure('/%postname%/');
        update_option('rewrite_rules', false);
        $wp_rewrite->flush_rules(true);

        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%transient_%' ");

        wp_load_alloptions();
        wp_cache_delete('alloptions', 'options');

        $options = get_option('theme_mods_' . tdf_prefix());
        update_option('theme_mods_' . tdf_prefix(), $options);
        update_option(tdf_prefix() . '_status', '0');
        update_option(tdf_prefix() . '_reset_rewrites', 1);

        update_option(tdf_prefix() . '_demo_posts', '0');
        update_option(tdf_prefix() . '_demo_terms', '0');
        update_option(tdf_prefix() . '_demo_term_taxonomy', '0');
        update_option(tdf_prefix() . '_demo_term_relationships', '0');
        update_option(tdf_prefix() . '_demo_term_meta', '0');
        update_option(tdf_prefix() . '_demo_media', '0');
        update_option(tdf_prefix() . '_demo', '1');
        $this->clearTangibleWpDemoManifestCache();

        if (class_exists(WC_Install::class)) {
            WC_Install::create_pages();
        }

        $this->updateContactForms();

//        $kit = Plugin::instance()->kits_manager->get_active_kit_for_frontend();
//        $kit->set_settings('container_width', [
//            'size' => 1428,
//            'unit' => 'px',
//            'sizes' => []
//        ]);
//
//        $kit->set_settings('viewport_md', 900);
//        $kit->set_settings('viewport_lg', 1200);
//        $kit->set_settings('viewport_mobile', 900);
//        $kit->set_settings('viewport_tablet', 1200);
//        $kit->save(['settings' => $kit->get_settings()]);

        $mc = get_option('mc4wp');
        $mc['api_key'] = '';
        update_option('mc4wp', $mc);

        try {
            Utils::replace_urls($this->getDemoUrl(), site_url());
        } catch (Exception $e) {
        }
        Plugin::instance()->files_manager->clear_cache();
    }

    protected function updateContactForms(): void
    {
        $query = new WP_Query([
            'post_type' => 'wpcf7_contact_form',
            'posts_per_page' => -1
        ]);

        if (isset($_SERVER['SERVER_NAME'])) {
            $domain = $_SERVER['SERVER_NAME'];
        } else {
            $domain = 'tangibledesign.net';
        }

        $user = _wp_get_current_user();
        if ($user) {
            $adminMail = $user->user_email;
        } else {
            $adminMail = get_option('admin_email');
        }

        foreach ($query->posts as $post) {
            if ($post->ID === apply_filters(tdf_prefix() . '/contactForm/contactAdminId', 647)) {
                $cf = new BlogPost($post);
                $mail = $cf->getMeta('_mail');
                $mail['sender'] = 'info@' . $domain;
                $mail['recipient'] = $adminMail;
                $cf->setMeta('_mail', $mail);
            } elseif ($post->ID === apply_filters(tdf_prefix() . '/contactForm/contactAdminId', 423)) {
                $cf = new BlogPost($post);
                $mail = $cf->getMeta('_mail');
                $mail['sender'] = 'info@' . $domain;
                $mail['recipient'] = '[_post_author_email]';
                $cf->setMeta('_mail', $mail);
            }
        }
    }

    public function refreshTermsCount(): void
    {

        $check = get_option(tdf_prefix() . '_refresh_terms_count');
        if (empty($check)) {
            return;
        }

        $taxonomies = tdf_taxonomy_fields();
        if ($taxonomies->isEmpty()) {
            return;
        }

        $taxonomies = $taxonomies->map(static function ($taxonomy) {
            /* @var TaxonomyField $taxonomy */
            return $taxonomy->getKey();
        })->values();

        $taxonomies[] = 'category';
        $taxonomies[] = 'post_tag';

        foreach ($taxonomies as $taxonomy) {
            $args = [
                'taxonomy' => $taxonomy,
                'fields' => 'ids',
                'hide_empty' => false,
            ];

            $terms = get_terms($args);
            if (!empty($terms) && is_array($terms)) {
                wp_update_term_count_now($terms, $taxonomy);
            }
        }

        update_option(tdf_prefix() . '_refresh_terms_count', '0');

        do_action(tdf_prefix() . '/demoImporter/checkGalleries');
    }


    /**
     * @param string $url
     * @return mixed
     */
    private function getData(string $url)
    {
        $response = wp_remote_get($url, [
            'timeout' => 60
        ]);

        if (!is_wp_error($response)) {
            return json_decode($response['body'], true);
        }

        if (ini_get('allow_url_fopen')) {
            return json_decode(file_get_contents($url), true);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);

        return json_decode($result, true);
    }

    /**
     * @return mixed
     */
    private function getDemoImportData(string $type, string $legacyUrl)
    {
        if (!$this->isLegacyDemoImportFlow()) {
            return $this->getTangibleWpDemoArtifactData($type);
        }

        return $this->getData($legacyUrl);
    }

    /**
     * @return mixed
     */
    private function getTangibleWpDemoArtifactData(string $type)
    {
        $artifact = $this->getTangibleWpDemoArtifact($type);
        if (!is_array($artifact) || !isset($artifact['url']) || !is_string($artifact['url'])) {
            wp_die('TangibleWP demo import artifact is missing.', 'Demo Importer', [
                'response' => 404,
            ]);
        }

        try {
            return $this->tangibleWpClient()->demoImportJsonArtifact($artifact['url']);
        } catch (TangibleWpClientException $exception) {
            wp_die($this->tangibleWpConnectionFailureMessage($exception, 'TangibleWP demo import artifact could not be loaded.'), 'Demo Importer', [
                'response' => 502,
            ]);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function getTangibleWpDemoArtifact(string $type): ?array
    {
        $manifest = $this->getTangibleWpDemoManifest();
        $artifacts = isset($manifest['artifacts']) && is_array($manifest['artifacts']) ? $manifest['artifacts'] : [];

        foreach ($artifacts as $artifact) {
            if (is_array($artifact) && ($artifact['type'] ?? null) === $type) {
                return $artifact;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function getTangibleWpDemoManifest(): array
    {
        if ($this->tangibleWpDemoManifest !== null) {
            return $this->tangibleWpDemoManifest;
        }

        try {
            $manifest = $this->tangibleWpClient()->demoImportManifest($this->getTangibleWpDemoManifestUrl());
        } catch (TangibleWpClientException $exception) {
            wp_die($this->tangibleWpConnectionFailureMessage($exception, 'TangibleWP demo import manifest could not be loaded.'), 'Demo Importer', [
                'response' => 502,
            ]);
        }

        $this->tangibleWpDemoManifest = $manifest;

        return $manifest;
    }

    private function getTangibleWpDemoManifestUrl(): string
    {
        $demoKey = $this->getDemoKey();

        if ($demoKey === '') {
            wp_die('TangibleWP demo import package is missing.', 'Demo Importer', [
                'response' => 404,
            ]);
        }

        try {
            $demos = $this->tangibleWpClient()->demoImports();
        } catch (TangibleWpClientException $exception) {
            wp_die($this->tangibleWpConnectionFailureMessage($exception, 'TangibleWP demo imports could not be loaded.'), 'Demo Importer', [
                'response' => 502,
            ]);
        }

        foreach ($demos as $demo) {
            if (!is_array($demo) || ($demo['slug'] ?? null) !== $demoKey) {
                continue;
            }

            $package = isset($demo['package']) && is_array($demo['package']) ? $demo['package'] : [];
            $manifestUrl = $package['manifest_url'] ?? null;

            if (is_string($manifestUrl) && $manifestUrl !== '') {
                return $manifestUrl;
            }
        }

        wp_die('TangibleWP demo import package is not available.', 'Demo Importer', [
            'response' => 404,
        ]);
    }

    private function clearTangibleWpDemoManifestCache(): void
    {
        global $wpdb;

        $wpdb->query(
            $wpdb->prepare(
                "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
                $wpdb->esc_like(tdf_prefix() . '_tangiblewp_demo_manifest_') . '%'
            )
        );
    }

    private function tangibleWpConnectionFailureMessage(TangibleWpClientException $exception, string $fallback): string
    {
        if ($exception->connectionInvalid()) {
            return 'Connect to TangibleWP before importing Elementor demos.';
        }

        return $fallback;
    }

    private function getMediaFile(string $path, ?Demo $demo): string
    {
        if ($this->isLegacyDemoImportFlow()) {
            if (!$demo instanceof Demo) {
                return '';
            }

            $response = wp_remote_get($demo->getMediaSource() . $path, [
                'timeout' => 60
            ]);

            if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
                return '';
            }

            return wp_remote_retrieve_body($response);
        }

        $url = $this->getTangibleWpMediaUrl($path);
        if ($url === '') {
            return '';
        }

        try {
            return $this->tangibleWpClient()->download($url);
        } catch (TangibleWpClientException) {
            return '';
        }
    }

    private function getTangibleWpMediaUrl(string $path): string
    {
        $manifest = $this->getTangibleWpDemoManifest();
        $media = isset($manifest['media']) && is_array($manifest['media']) ? $manifest['media'] : [];
        $normalizedPath = ltrim($path, '/');

        foreach ($media as $asset) {
            if (!is_array($asset) || !isset($asset['url']) || !is_string($asset['url'])) {
                continue;
            }

            $sourcePath = isset($asset['source_path']) && is_string($asset['source_path'])
                ? ltrim($asset['source_path'], '/')
                : '';

            if ($sourcePath === $normalizedPath || str_ends_with($sourcePath, '/' . $normalizedPath)) {
                return $asset['url'];
            }
        }

        return '';
    }

    private function assertDemoImportAllowed(): void
    {
        if (class_exists(HostedProfileContext::class) && !(new HostedProfileContext())->allowsProductDemoImporters()) {
            wp_die('Demo Importer is not available on this hosted site.', 'Demo Importer', [
                'response' => 403,
            ]);
        }

        if (!tdf_settings()->demoImporterIsAvailable()) {
            wp_die('Demo Importer is not available on this site.', 'Demo Importer', [
                'response' => 403,
            ]);
        }

        if ($this->isLegacyDemoImportFlow()) {
            return;
        }

        if (!class_exists(TangibleWpConnectionStore::class)) {
            wp_die('MyHome Core TangibleWP connection service is not available.', 'Demo Importer', [
                'response' => 403,
            ]);
        }

        $connection = new TangibleWpConnectionStore();

        if ($connection->isConnected()) {
            return;
        }

        wp_die('Connect to TangibleWP before importing Elementor demos.', 'Demo Importer', [
            'response' => 403,
        ]);
    }

    private function isLegacyDemoImportFlow(): bool
    {
        return class_exists('Vc_Manager') || get_option('myhome_page_builder') === 'wpbakery';
    }

    private function tangibleWpClient(): TangibleWpClient
    {
        return new TangibleWpClient(new TangibleWpConnectionStore());
    }

    public function fixMenus(): void
    {
        foreach (wp_get_nav_menus() as $menu) {
            foreach (wp_get_nav_menu_items($menu) as $menuItem) {
                if ('post_type' === $menuItem->type && !get_post($menuItem->object_id)) {
                    wp_update_nav_menu_item($menu->term_id, $menuItem->ID, [
                        'menu-item-object-id' => 0,
                        'menu-item-status' => 'draft'
                    ]);
                }
            }
        }
    }

}
