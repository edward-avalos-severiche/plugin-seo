<?php
if (!defined('ABSPATH')) exit;
class ASP_Core {
 public static function instance(){ ASP_Settings::init(); ASP_Compatibility::init(); ASP_Meta::init(); ASP_Social::init(); ASP_Schema::init(); ASP_Robots::init(); ASP_Sitemap::init(); ASP_Post_Meta::init(); ASP_Term_Meta::init(); ASP_Redirects::init(); ASP_Admin::init(); }
 public static function activate(){ if(!get_option('asp_options')) add_option('asp_options',ASP_Settings::defaults()); ASP_Sitemap::register_rewrite(); flush_rewrite_rules(); }
 public static function deactivate(){ flush_rewrite_rules(); }
}
