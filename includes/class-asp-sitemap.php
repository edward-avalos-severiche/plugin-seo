<?php
if (!defined('ABSPATH')) exit;
class ASP_Sitemap {
 public static function init(){
  add_action('init',array(__CLASS__,'register_rewrite'));
  add_filter('query_vars',array(__CLASS__,'vars'));
  add_action('template_redirect',array(__CLASS__,'output'));
  add_action('save_post',array(__CLASS__,'schedule_refresh'),30,2);
  add_action('deleted_post',array(__CLASS__,'schedule_refresh'));
  add_action('asp_regenerate_sitemap',array(__CLASS__,'generate'));
  add_action('update_option_asp_options',array(__CLASS__,'settings_changed'),10,2);
 }
 public static function register_rewrite(){add_rewrite_rule('^asp-sitemap\.xml$','index.php?asp_sitemap=1','top');}
 public static function vars($v){$v[]='asp_sitemap';return $v;}
 public static function settings_changed($old,$new){delete_transient('asp_sitemap_xml');self::schedule_refresh(0,null);}
 public static function schedule_refresh($post_id=0,$post=null){if(wp_is_post_revision($post_id)||wp_is_post_autosave($post_id))return;if(!wp_next_scheduled('asp_regenerate_sitemap'))wp_schedule_single_event(time()+30,'asp_regenerate_sitemap');}
 public static function build_xml(){
  $urls=array();$home=home_url('/');$urls[$home]=get_lastpostmodified(' GMT')?gmdate('c',strtotime(get_lastpostmodified(' GMT'))):'';$types=(array)ASP_Settings::get('post_types');
  if($types){$page=1;do{$q=new WP_Query(array('post_type'=>$types,'post_status'=>'publish','posts_per_page'=>500,'paged'=>$page,'fields'=>'ids','orderby'=>'ID','order'=>'ASC','no_found_rows'=>false));foreach($q->posts as $id){$r=ASP_Meta::resolve($id);$url=isset($r['canonical'])?$r['canonical']:'';if(stripos((string)$r['robots'],'noindex')!==false||!$url||!self::is_site_url($url)||untrailingslashit($url)!==untrailingslashit(get_permalink($id)))continue;$urls[$url]=get_post_modified_time('c',true,$id);if(count($urls)>=50000)break 2;}$more=$page<$q->max_num_pages;$page++;wp_reset_postdata();}while($more);}
  if(!ASP_Settings::get('noindex_archives'))foreach((array)ASP_Settings::get('taxonomies') as $taxonomy){$page=0;do{$terms=get_terms(array('taxonomy'=>$taxonomy,'hide_empty'=>true,'number'=>200,'offset'=>$page*200));if(is_wp_error($terms)||!$terms)break;foreach($terms as $term){$url=get_term_link($term);if(is_wp_error($url))continue;$meta=get_term_meta($term->term_id,'_asp_robots',true);$canonical=get_term_meta($term->term_id,'_asp_canonical',true);if(stripos((string)$meta,'noindex')!==false||($canonical&&untrailingslashit($canonical)!==untrailingslashit($url)))continue;$urls[$url]=!empty($term->last_update)?gmdate('c',strtotime($term->last_update)):'';}$page++;}while(count($terms)===200);}
  $xml='<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
  foreach($urls as $url=>$modified){$xml.='<url><loc>'.esc_url($url).'</loc>';if(ASP_Settings::get('sitemap_include_lastmod')&&$modified)$xml.='<lastmod>'.esc_html($modified).'</lastmod>';$xml.="</url>\n";}
  return $xml.'</urlset>';
 }
 private static function is_site_url($url){$host=wp_parse_url($url,PHP_URL_HOST);$site=wp_parse_url(home_url('/'),PHP_URL_HOST);return !$host||strtolower($host)===strtolower($site);}
 public static function generate(){if(!ASP_Settings::get('sitemap_enabled')){delete_transient('asp_sitemap_xml');update_option('asp_sitemap_generated_at','');return false;}$xml=self::build_xml();set_transient('asp_sitemap_xml',$xml,12*HOUR_IN_SECONDS);update_option('asp_sitemap_generated_at',current_time('mysql'));update_option('asp_sitemap_url_count',substr_count($xml,'<url>'));return true;}
 public static function output(){if(!get_query_var('asp_sitemap'))return;if(!ASP_Settings::get('sitemap_enabled')){status_header(404);exit;}$xml=get_transient('asp_sitemap_xml');if(!$xml){$xml=self::build_xml();set_transient('asp_sitemap_xml',$xml,12*HOUR_IN_SECONDS);}nocache_headers();header('X-Robots-Tag: noindex, follow',true);header('Content-Type: application/xml; charset=UTF-8');echo $xml;exit;}
}
