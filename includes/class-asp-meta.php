<?php
if (!defined('ABSPATH')) exit;
class ASP_Meta {

 public static function init(){
  add_action('wp_head',array(__CLASS__,'remove_core_canonical'),0);
  add_filter('pre_get_document_title',array(__CLASS__,'filter_title'),99);
  add_action('wp_head',array(__CLASS__,'head'),1);
 }

 public static function remove_core_canonical(){
  if(self::enabled('canonical')&&!self::other_owns('canonical')) remove_action('wp_head','rel_canonical');
 }

 public static function enabled($key){
  $owner=ASP_Settings::get('control_'.$key);
  return $owner==='asp';
 }

 public static function resolve($id){
  $p=get_post($id);
  $mode=get_post_meta($id,'_asp_mode',true)?:'auto';
  $manual=$mode==='manual';
  $title=$manual?get_post_meta($id,'_asp_title',true):'';
  $desc=$manual?get_post_meta($id,'_asp_description',true):'';
  $title=$title?:ASP_Content_Analyzer::title($id);
  $desc=$desc?:ASP_Content_Analyzer::description($id);
  $canonical=get_post_meta($id,'_asp_canonical',true)?:get_permalink($id);
  $robots=get_post_meta($id,'_asp_robots',true)?:'index,follow';
  if(!$p||$p->post_status!=='publish'||$p->post_password) $robots='noindex,follow';
  $image=ASP_Images::url($id);
  return array(
   'title'=>$title,
   'description'=>$desc,
   'canonical'=>$canonical,
   'robots'=>$robots,
   'image'=>$image,
   'keyword'=>get_post_meta($id,'_asp_keyword',true)
  );
 }

 public static function current(){
  if(is_singular()) return self::resolve(get_queried_object_id());

  if(is_front_page()||is_home()){
   $t=get_bloginfo('name');
   $d=ASP_Settings::get('home_description');
   return array(
    'title'=>$t,
    'description'=>$d,
    'canonical'=>home_url('/'),
    'robots'=>'index,follow',
    'image'=>ASP_Images::DEFAULT_LOGO,
    'keyword'=>''
   );
  }

  if(is_category()||is_tag()||is_tax()){
   $term=get_queried_object();
   if($term&&isset($term->term_id)){
    $name=single_term_title('',false);
    $desc=get_term_meta($term->term_id,'_asp_term_description',true);
    if(!$desc) $desc=ASP_Content_Analyzer::clean_fragment(term_description($term->term_id));
    $url=get_term_link($term);
    if(is_wp_error($url)) $url='';
    $title=get_term_meta($term->term_id,'_asp_term_title',true);
    if(!$title) $title=$name.((ASP_Settings::get('append_brand')&&ASP_Settings::get('brand'))?' | '.ASP_Settings::get('brand'):'');
    $canonical=get_term_meta($term->term_id,'_asp_term_canonical',true)?:$url;
    $robots=get_term_meta($term->term_id,'_asp_term_robots',true)?:(ASP_Settings::get('noindex_archives')?'noindex,follow':'index,follow');
    return array(
     'title'=>$title,
     'description'=>$desc,
     'canonical'=>$canonical,
     'robots'=>$robots,
     'image'=>ASP_Images::DEFAULT_LOGO,
     'keyword'=>''
    );
   }
  }

  if(is_post_type_archive()){
   $obj=get_queried_object();
   $name=$obj&&isset($obj->labels->name)?$obj->labels->name:get_bloginfo('name');
   $url=get_post_type_archive_link(get_query_var('post_type'));
   return array(
    'title'=>$name.' | '.ASP_Settings::get('brand'),
    'description'=>$obj&&isset($obj->description)?ASP_Content_Analyzer::clean_fragment($obj->description):'',
    'canonical'=>$url,
    'robots'=>ASP_Settings::get('noindex_archives')?'noindex,follow':'index,follow',
    'image'=>ASP_Images::DEFAULT_LOGO,
    'keyword'=>''
   );
  }

  if(is_author()){
   $u=get_queried_object();
   return array(
    'title'=>get_the_author_meta('display_name',$u->ID),
    'description'=>'',
    'canonical'=>get_author_posts_url($u->ID),
    'robots'=>ASP_Settings::get('noindex_archives')?'noindex,follow':'index,follow',
    'image'=>ASP_Images::DEFAULT_LOGO,
    'keyword'=>''
   );
  }

  if(is_search()) return array(
   'title'=>'Resultados de búsqueda | '.get_bloginfo('name'),
   'description'=>'',
   'canonical'=>get_search_link(),
   'robots'=>'noindex,follow',
   'image'=>ASP_Images::DEFAULT_LOGO,
   'keyword'=>''
  );

  return null;
 }

 public static function filter_title($title){
  if(!self::enabled('title')||self::other_owns('title')) return $title;
  $r=self::current();
  return $r&&!empty($r['title'])?$r['title']:$title;
 }

 public static function other_owns($key){
  return ASP_Settings::get('control_'.$key)!=='asp';
 }

 public static function head(){
  if(is_admin()) return;
  $r=self::current();
  if(!$r) return;

  echo "\n<!-- INICIO SEO ACAMPOLIS -->\n";

  if(self::enabled('description')&&!self::other_owns('description')&&$r['description']!==''){
   echo '<meta name="description" content="'.esc_attr($r['description']).'">'."\n";
  }
  if(self::enabled('canonical')&&!self::other_owns('canonical')&&!empty($r['canonical'])){
   echo '<link rel="canonical" href="'.esc_url($r['canonical']).'">'."\n";
  }

  // Fallback meta robots para WordPress < 5.7 (sin filtro wp_robots)
  if(self::enabled('robots')&&!self::other_owns('robots')&&!function_exists('wp_robots')){
   $robots=!empty($r['robots'])?$r['robots']:'index,follow';
   if(!get_option('blog_public')) $robots='noindex,nofollow';
   echo '<meta name="robots" content="'.esc_attr($robots).'">'."\n";
  }

  echo "<!-- FIN SEO ACAMPOLIS -->\n";
 }

}