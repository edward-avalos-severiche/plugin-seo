<?php
if (!defined('ABSPATH')) exit;
class ASP_Images {
 const DEFAULT_LOGO = 'https://acampolis.com/wp-content/uploads/2026/12/logo-redes.png';
 public static function url($id){
  $aid=(int)get_post_meta($id,'_asp_image_id',true);
  if($aid){$u=wp_get_attachment_image_url($aid,'full');if($u)return $u;}
  return self::DEFAULT_LOGO;
 }
 public static function alt($id){$a=get_post_meta($id,'_asp_image_alt',true);if($a)return $a;$aid=(int)get_post_meta($id,'_asp_image_id',true);return $aid?get_post_meta($aid,'_wp_attachment_image_alt',true):'Acámpolis';}
 public static function title($id){$t=get_post_meta($id,'_asp_image_title',true);if($t)return $t;$aid=(int)get_post_meta($id,'_asp_image_id',true);return $aid?get_the_title($aid):'Acámpolis';}
}
