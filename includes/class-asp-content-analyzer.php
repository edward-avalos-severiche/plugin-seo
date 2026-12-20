<?php
if (!defined('ABSPATH')) exit;
class ASP_Content_Analyzer {
 public static function title($id){$t=trim(wp_strip_all_tags(get_the_title($id)));$brand=trim((string)ASP_Settings::get('brand'));if(ASP_Settings::get('append_brand')&&$brand&&stripos($t,$brand)===false&&(function_exists('mb_strlen')?mb_strlen($t.' | '.$brand,'UTF-8'):strlen($t.' | '.$brand))<=65)$t.=' | '.$brand;return $t;}
 public static function raw_text($id){$p=get_post($id);if(!$p)return ''; $raw=(string)$p->post_content;$parts=array();
  // Extract text in source order from raw HTML and builder shortcodes, without executing them.
  $pattern='/\[([a-zA-Z0-9_:-]+)([^\]]*)\]|([^\[]+)/s';preg_match_all($pattern,$raw,$tokens,PREG_SET_ORDER);
  foreach($tokens as $tok){if(!empty($tok[3])){$x=self::clean_fragment($tok[3]);if($x!=='')$parts[]=$x;continue;} if(empty($tok[1]))continue;$attrs=self::parse_attrs(isset($tok[2])?$tok[2]:'');foreach(array('title','content','text','desc','description','editor_content','html','heading','subtitle') as $key){if(!empty($attrs[$key])){$x=self::clean_fragment($attrs[$key]);if($x!=='')$parts[]=$x;}}}
  if(empty($parts)){ $x=self::clean_fragment($raw);if($x!=='')$parts[]=$x; }
  return trim(preg_replace('/\s+/u',' ',implode(' ',$parts)));
 }
 public static function parse_attrs($s){$a=array();if(preg_match_all('/([\w-]+)\s*=\s*("([^"]*)"|\'([^\']*)\'|([^\s]+))/s',$s,$m,PREG_SET_ORDER)){foreach($m as $v)$a[strtolower($v[1])]=html_entity_decode(isset($v[3])&&$v[3]!==''?$v[3]:(isset($v[4])&&$v[4]!==''?$v[4]:$v[5]),ENT_QUOTES|ENT_HTML5,'UTF-8');}return $a;}
 public static function clean_fragment($s){$s=html_entity_decode((string)$s,ENT_QUOTES|ENT_HTML5,'UTF-8');$s=preg_replace('#<(script|style|noscript|svg|iframe)[^>]*>.*?</\1>#is',' ',$s);$s=preg_replace('/\[[^\]]*\]/',' ',$s);$s=strip_shortcodes($s);$s=wp_strip_all_tags($s,true);$s=preg_replace('/\s+/u',' ',$s);return trim($s);}
 public static function first_paragraph($id){
  $p=get_post($id);
  if(!$p)return '';
  $raw=(string)$p->post_content;
  // Regla deliberadamente simple: tomar el primer <p>...</p> real en el HTML almacenado.
  // No ejecutar shortcodes, no inspeccionar atributos de constructores y no elegir otro texto.
  if(!preg_match('/<p\b[^>]*>(.*?)<\/p>/is',$raw,$m))return '';
  $html=$m[1];
  $html=preg_replace('#<(script|style|noscript|svg|iframe)\b[^>]*>.*?</\1>#is',' ',$html);
  $text=html_entity_decode(wp_strip_all_tags($html,true),ENT_QUOTES|ENT_HTML5,'UTF-8');
  $text=preg_replace('/\s+/u',' ',$text);
  return trim($text);
 }
 public static function description($id){
  $text=self::first_paragraph($id);
  if($text==='')return '';
  $length=function_exists('mb_strlen')?mb_strlen($text,'UTF-8'):strlen($text);
  if($length>160){$text=function_exists('mb_substr')?mb_substr($text,0,157,'UTF-8'):substr($text,0,157);$text=rtrim($text," \t\n\r\0\x0B,.;:-").'…';}
  return $text;
 }
 public static function content_text($id){return self::raw_text($id);}
 public static function headings($id){$p=get_post($id);$h=array();if(!$p)return $h;$raw=$p->post_content;if(preg_match_all('/<h([1-6])\b[^>]*>(.*?)<\/h\1>/is',$raw,$m,PREG_SET_ORDER))foreach($m as $v)$h[] = array('level'=>(int)$v[1],'text'=>self::clean_fragment($v[2]));return $h;}
}
