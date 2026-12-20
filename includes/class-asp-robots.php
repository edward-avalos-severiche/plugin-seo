<?php
if (!defined('ABSPATH')) exit;
class ASP_Robots {
 public static function init(){add_filter('wp_robots',array(__CLASS__,'filter'),99);add_filter('robots_txt',array(__CLASS__,'robots_txt'),99,2);}
 public static function robots_txt($output,$public){
  if(!$public)return $output;
  $custom=trim((string)ASP_Settings::get('robots_rules'));
  $base=trim((string)$output);
  if($custom!==''){$lines=preg_split('/\r?\n/', $custom);$existing=array_map('trim',preg_split('/\r?\n/',$base));foreach($lines as $line){$line=trim($line);if($line!==''&&!in_array($line,$existing,true)){$base.=($base!==''?"\n":'').$line;$existing[]=$line;}}}
  $sitemap='Sitemap: '.home_url('/asp-sitemap.xml');if(ASP_Settings::get('sitemap_enabled')&&stripos($base,$sitemap)===false)$base.=($base!==''?"\n":'').$sitemap;
  return rtrim($base)."\n";
 }
 public static function filter($robots){
  if(!ASP_Meta::enabled('robots')||ASP_Meta::other_owns('robots'))return $robots;
  // Respect the global WordPress setting that discourages search engines from indexing the site.
  if(!get_option('blog_public'))return $robots;
  if(is_singular()||is_category()||is_tag()||is_tax()||is_post_type_archive()||is_author()){$r=ASP_Meta::current();if(!$r)return $robots;$robots=array();foreach(explode(',',strtolower($r['robots'])) as $v){$v=trim($v);if($v==='noindex')$robots['noindex']=true;if($v==='nofollow')$robots['nofollow']=true;if($v==='index')$robots['index']=true;if($v==='follow')$robots['follow']=true;}}
  return $robots;
 }
}
