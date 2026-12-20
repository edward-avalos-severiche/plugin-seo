<?php
if (!defined('ABSPATH')) exit;
class ASP_Compatibility {
 public static function init(){add_action('admin_notices',array(__CLASS__,'notice'));}
 public static function providers(){return array('Yoast SEO'=>defined('WPSEO_VERSION')||class_exists('WPSEO_Options'),'Rank Math'=>defined('RANK_MATH_VERSION'),'AIOSEO'=>defined('AIOSEO_VERSION'),'SEOPress'=>defined('SEOPRESS_VERSION')||defined('SEOPRESS_PRO_VERSION'));}
 public static function active(){return array_filter(self::providers());}
 public static function notice(){if(!current_user_can('manage_options')||empty(self::active()))return;echo '<div class="notice notice-warning"><p><strong>ACAMPOLIS SEO PRO:</strong> Se detectó otro sistema SEO: '.esc_html(implode(', ',array_keys(self::active()))).'. Configura en ACAMPOLIS SEO → Configuración qué sistema controla cada tipo de metadato para evitar duplicados.</p></div>';}
}
