<?php
if (!defined('ABSPATH')) exit;
class ASP_Social {
 public static function init(){add_action('wp_head',array(__CLASS__,'render'),5);}
 public static function render(){
  if(is_admin()||!ASP_Meta::enabled('social')||ASP_Meta::other_owns('social'))return;
  $r=ASP_Meta::current();if(!$r)return;
  $id=is_singular()?get_queried_object_id():0;
  $image=$r['image'];$alt=$id?ASP_Images::alt($id):get_bloginfo('name');
  $image_id=$id?(int)get_post_meta($id,'_asp_image_id',true):0;
  $attachment_meta=$image_id?wp_get_attachment_metadata($image_id):array();
  $width=is_array($attachment_meta)&&isset($attachment_meta['width'])?(int)$attachment_meta['width']:0;
  $height=is_array($attachment_meta)&&isset($attachment_meta['height'])?(int)$attachment_meta['height']:0;
  if((!$width||!$height)&&$image_id){$file=get_attached_file($image_id);if($file&&file_exists($file)){$size=@getimagesize($file);if($size){$width=(int)$size[0];$height=(int)$size[1];}}}
  if((!$width||!$height)&&$image){$upload=wp_upload_dir();if(!empty($upload['baseurl'])&&!empty($upload['basedir'])){$path=str_replace($upload['baseurl'],$upload['basedir'],$image);if($path&&file_exists($path)){$size=@getimagesize($path);if($size){$width=(int)$size[0];$height=(int)$size[1];}}}}
  $mime=$image_id?get_post_mime_type($image_id):'image/png';
  $type=is_singular('post')?'article':'website';
  $site=get_bloginfo('name');
  echo '<meta property="og:locale" content="'.esc_attr(get_locale()).'">'."\n";
  echo '<meta property="og:site_name" content="'.esc_attr($site).'">'."\n";
  echo '<meta property="og:type" content="'.esc_attr($type).'">'."\n";
  echo '<meta property="og:title" content="'.esc_attr($r['title']).'">'."\n";
  if($r['description']!=='')echo '<meta property="og:description" content="'.esc_attr($r['description']).'">'."\n";
  echo '<meta property="og:url" content="'.esc_url($r['canonical']).'">'."\n";
  if($image){echo '<meta property="og:image" content="'.esc_url($image).'">'."\n";echo '<meta property="og:image:secure_url" content="'.esc_url($image).'">'."\n";echo '<meta property="og:image:alt" content="'.esc_attr($alt).'">'."\n";if($width&&$height){echo '<meta property="og:image:width" content="'.(int)$width.'">'."\n";echo '<meta property="og:image:height" content="'.(int)$height.'">'."\n";}if($mime)echo '<meta property="og:image:type" content="'.esc_attr($mime).'">'."\n";}
  echo '<meta name="twitter:card" content="summary_large_image">'."\n";
  echo '<meta name="twitter:title" content="'.esc_attr($r['title']).'">'."\n";
  if($r['description']!=='')echo '<meta name="twitter:description" content="'.esc_attr($r['description']).'">'."\n";
  if($image){echo '<meta name="twitter:image" content="'.esc_url($image).'">'."\n";echo '<meta name="twitter:image:alt" content="'.esc_attr($alt).'">'."\n";if($width&&$height){echo '<meta name="twitter:image:width" content="'.(int)$width.'">'."\n";echo '<meta name="twitter:image:height" content="'.(int)$height.'">'."\n";}}
 }
}