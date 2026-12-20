<?php
if (!defined('WP_UNINSTALL_PLUGIN')) { exit; }
$o=get_option('asp_options',array());
if (empty($o['keep_data'])) {
 delete_option('asp_options');
 delete_option('asp_redirects');
 delete_option('asp_sitemap_generated_at');
 delete_option('asp_sitemap_url_count');
 delete_transient('asp_sitemap_xml');
 global $wpdb;
 $wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '\\_asp\\_%'");
 $wpdb->query("DELETE FROM {$wpdb->termmeta} WHERE meta_key LIKE '\\_asp\\_%'");
}
