<?php
/**
 * Plugin Name: ACAMPOLIS SEO PRO
 * Description: Suite SEO independiente: metadatos, auditoría, Schema, sitemap y gestión editorial.
 * Version: 3.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * Author: ACAMPOLIS
 * Text Domain: acampolis-seo-pro
 */
if (!defined('ABSPATH')) { exit; }
define('ASP_VERSION', '3.0.0');
define('ASP_FILE', __FILE__);
define('ASP_DIR', plugin_dir_path(__FILE__));
define('ASP_URL', plugin_dir_url(__FILE__));
$asp_files = array('class-asp-settings','class-asp-content-analyzer','class-asp-compatibility','class-asp-keywords','class-asp-images','class-asp-links','class-asp-meta','class-asp-social','class-asp-schema','class-asp-robots','class-asp-sitemap','class-asp-audit','class-asp-post-meta','class-asp-term-meta','class-asp-redirects','class-asp-admin','class-asp-core');
foreach ($asp_files as $asp_file) { require_once ASP_DIR . 'includes/' . $asp_file . '.php'; }
register_activation_hook(__FILE__, array('ASP_Core','activate'));
register_deactivation_hook(__FILE__, array('ASP_Core','deactivate'));
add_action('plugins_loaded', array('ASP_Core','instance'));
