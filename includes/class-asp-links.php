<?php
if (!defined('ABSPATH')) exit;
class ASP_Links {
 public static function analyze($id){$p=get_post($id);$out=array('internal'=>0,'external'=>0,'broken'=>0);if(!$p)return $out;if(preg_match_all('/href=["\']([^"\']+)["\']/i',$p->post_content,$m))foreach($m[1] as $url){$host=wp_parse_url($url,PHP_URL_HOST);if(!$host||strtolower($host)===strtolower(wp_parse_url(home_url(),PHP_URL_HOST)))$out['internal']++;else $out['external']++;}return $out;}
 /**
  * Finds published content pages with no incoming internal links in stored post_content.
  * This is a conservative source-content check, not a rendered-site crawler.
  */
 public static function orphaned_pages($limit=5000){
  $q=new WP_Query(array('post_type'=>ASP_Settings::get('post_types'),'post_status'=>'publish','posts_per_page'=>$limit,'fields'=>'ids','orderby'=>'ID','order'=>'ASC','no_found_rows'=>true));$targets=array();$posts=array();
  foreach($q->posts as $id){$url=get_permalink($id);$key=self::url_key($url);if($key){$targets[$key]=$id;$posts[$id]=$url;}}
  $incoming=array_fill_keys(array_keys($posts),0);$site_host=strtolower((string)wp_parse_url(home_url('/'),PHP_URL_HOST));
  foreach($q->posts as $source_id){$content=(string)get_post_field('post_content',$source_id);if(!preg_match_all('/href=["\']([^"\']+)["\']/i',$content,$matches))continue;foreach($matches[1] as $href){$host=wp_parse_url($href,PHP_URL_HOST);if($host&&strtolower($host)!==$site_host)continue;$absolute=wp_parse_url($href,PHP_URL_HOST)?$href:home_url($href);$key=self::url_key($absolute);if(isset($targets[$key])&&$targets[$key]!==$source_id)$incoming[$targets[$key]]++;}}
  $orphans=array();foreach($incoming as $id=>$count)if($count===0)$orphans[]=$id;return array('ids'=>$orphans,'scanned'=>count($q->posts),'truncated'=>count($q->posts)>=$limit);
 }
 private static function url_key($url){$path=wp_parse_url($url,PHP_URL_PATH);if(!$path)return '';return untrailingslashit(strtolower(rawurldecode($path)));}
}
