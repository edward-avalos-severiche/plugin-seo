<?php
if (!defined('ABSPATH')) { exit; }
/** Safe, local URL redirect manager. */
class ASP_Redirects {
 public static function init(){ add_action('template_redirect',array(__CLASS__,'maybe_redirect'),1); }
 public static function all(){ $v=get_option('asp_redirects',array()); return is_array($v)?$v:array(); }
 public static function normalize_path($url){ $path=wp_parse_url($url,PHP_URL_PATH); if(!$path)return '/'; return '/'.ltrim(rawurldecode($path),'/'); }
 public static function maybe_redirect(){
  if(is_admin()||wp_doing_ajax()||is_preview()||is_404()===false)return;
  $path=self::normalize_path(home_url(wp_unslash($_SERVER['REQUEST_URI']??'/'))); $rules=self::all();
  foreach($rules as $rule){ if(empty($rule['source'])||empty($rule['target']))continue; if(untrailingslashit($path)!==untrailingslashit($rule['source']))continue;
   $target=esc_url_raw($rule['target']); $scheme=wp_parse_url($target,PHP_URL_SCHEME); if(!in_array($scheme,array('http','https'),true))return;
   if(untrailingslashit($target)===untrailingslashit(home_url($path)))return;
   wp_safe_redirect($target,((int)$rule['code']===302?302:301),'ACAMPOLIS SEO PRO'); exit;
  }
 }
 public static function save($rows){
  $clean=array(); foreach((array)$rows as $row){ if(!is_array($row))continue; $source=isset($row['source'])?sanitize_text_field($row['source']):''; $target=isset($row['target'])?esc_url_raw($row['target']):''; $code=isset($row['code'])?(int)$row['code']:301;
   if(!$source||!$target||!in_array($code,array(301,302),true))continue;
   if(preg_match('/^[a-z][a-z0-9+.-]*:/i',$source))$source=self::normalize_path($source); else $source='/'.ltrim($source,'/');
   $clean[]=array('source'=>$source,'target'=>$target,'code'=>$code);
  } update_option('asp_redirects',$clean,false); return count($clean);
 }
}
