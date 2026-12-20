<?php
if (!defined('ABSPATH')) exit;
class ASP_Schema {
 public static function init(){add_action('wp_head',array(__CLASS__,'render'),30);}
 private static function organization_address(){
  $street=trim((string)ASP_Settings::get('organization_street'));$city=trim((string)ASP_Settings::get('organization_city'));$region=trim((string)ASP_Settings::get('organization_region'));$postal=trim((string)ASP_Settings::get('organization_postal'));$country=trim((string)ASP_Settings::get('organization_country'));
  if(!$street&&!$city&&!$region&&!$postal&&!$country){$legacy=trim((string)ASP_Settings::get('organization_address'));if($legacy)$street=$legacy;}if(!$street&&!$city&&!$region&&!$postal&&!$country)return null;
  $a=array('@type'=>'PostalAddress');if($street)$a['streetAddress']=$street;if($city)$a['addressLocality']=$city;if($region)$a['addressRegion']=$region;if($postal)$a['postalCode']=$postal;if($country)$a['addressCountry']=$country;return $a;
 }
 public static function extract_faq($html){
  $items=array();
  if(preg_match_all('#<details\b[^>]*>\s*<summary\b[^>]*>(.*?)</summary>(.*?)</details>#is',(string)$html,$matches,PREG_SET_ORDER))foreach($matches as $m){$q=trim(wp_strip_all_tags($m[1]));$a=trim(wp_strip_all_tags($m[2]));if($q!==''&&$a!=='')$items[]=array('@type'=>'Question','name'=>$q,'acceptedAnswer'=>array('@type'=>'Answer','text'=>$a));}
  return $items;
 }
 private static function breadcrumbs($id,$url){
  $items=array();$pos=1;$home=home_url('/');$items[]=array('@type'=>'ListItem','position'=>$pos++,'name'=>get_bloginfo('name'),'item'=>$home);
  $post=get_post($id);if($post){$ancestors=array_reverse(get_post_ancestors($id));foreach($ancestors as $ancestor){$items[]=array('@type'=>'ListItem','position'=>$pos++,'name'=>get_the_title($ancestor),'item'=>get_permalink($ancestor));}if($post->post_type==='post'){$cats=get_the_category($id);if($cats){$cat=$cats[0];$chain=array_reverse(get_ancestors($cat->term_id,'category'));foreach($chain as $term_id){$term=get_term($term_id,'category');if($term&&!is_wp_error($term))$items[]=array('@type'=>'ListItem','position'=>$pos++,'name'=>$term->name,'item'=>get_term_link($term));}$items[]=array('@type'=>'ListItem','position'=>$pos++,'name'=>$cat->name,'item'=>get_category_link($cat->term_id));}}
   $items[]=array('@type'=>'ListItem','position'=>$pos,'name'=>get_the_title($id),'item'=>$url);
  }
  return array('@type'=>'BreadcrumbList','@id'=>$url.'#breadcrumb','itemListElement'=>$items);
 }
 public static function render(){
  if(is_admin()||!ASP_Meta::enabled('schema')||ASP_Meta::other_owns('schema'))return;$r=ASP_Meta::current();if(!$r||empty($r['canonical']))return;
  $home=home_url('/');$org_name=ASP_Settings::get('organization_name')?:get_bloginfo('name');$org_type=ASP_Settings::get('organization_type');$allowed=array('Organization','Corporation','EducationalOrganization','LocalBusiness','ProfessionalService','NGO','GovernmentOrganization','Store');if(!in_array($org_type,$allowed,true))$org_type='Organization';
  $org=array('@type'=>$org_type,'@id'=>$home.'#organization','name'=>$org_name,'url'=>ASP_Settings::get('organization_url')?:$home);
  $logo=ASP_Settings::get('organization_logo')?:ASP_Images::DEFAULT_LOGO;if($logo)$org['logo']=array('@type'=>'ImageObject','url'=>$logo);
  if(ASP_Settings::get('organization_phone'))$org['telephone']=ASP_Settings::get('organization_phone');if(ASP_Settings::get('organization_email'))$org['email']=ASP_Settings::get('organization_email');$address=self::organization_address();if($address)$org['address']=$address;
  $profiles=array_filter(array_map('esc_url_raw',preg_split('/\r?\n/',trim((string)ASP_Settings::get('social_profiles')))));if($profiles)$org['sameAs']=array_values($profiles);
  $site=array('@type'=>'WebSite','@id'=>$home.'#website','url'=>$home,'name'=>get_bloginfo('name'),'publisher'=>array('@id'=>$home.'#organization'),'inLanguage'=>get_bloginfo('language'));
  $graph=array($org,$site);$url=$r['canonical'];$id=is_singular()?get_queried_object_id():0;
  $page=array('@type'=>'WebPage','@id'=>$url.'#webpage','url'=>$url,'name'=>$r['title'],'isPartOf'=>array('@id'=>$home.'#website'),'inLanguage'=>get_bloginfo('language'));
  if($r['description']!=='')$page['description']=$r['description'];if(!empty($r['image']))$page['primaryImageOfPage']=array('@type'=>'ImageObject','url'=>$r['image'],'caption'=>$id?ASP_Images::title($id):$org_name);
  if($id){$selected=get_post_meta($id,'_asp_schema',true);$type=$selected?:((get_post_type($id)==='post')?'BlogPosting':'WebPage');$valid=array('WebPage','Article','BlogPosting','Service','LocalBusiness','Person','FAQPage');if(!in_array($type,$valid,true))$type='WebPage';$page['@type']=$type;
   if(in_array($type,array('Article','BlogPosting'),true)){$page['headline']=$r['title'];$page['datePublished']=get_the_date('c',$id);$page['dateModified']=get_the_modified_date('c',$id);$author_id=(int)get_post_field('post_author',$id);$author=get_the_author_meta('display_name',$author_id);if($author)$page['author']=array('@type'=>'Person','name'=>$author,'url'=>get_author_posts_url($author_id));$page['mainEntityOfPage']=array('@id'=>$url.'#webpage');}
   if($type==='Service'){$page['serviceType']=$r['title'];$page['provider']=array('@id'=>$home.'#organization');}
   if($type==='LocalBusiness'){$page['name']=$org_name;$page['telephone']=ASP_Settings::get('organization_phone');$page['address']=$address?:null;if(!$page['telephone'])unset($page['telephone']);if(!$page['address'])unset($page['address']);}
   if($type==='Person'){$page['name']=get_the_title($id);$page['url']=$url;}
   if($type==='FAQPage'){$faq=self::extract_faq(get_post_field('post_content',$id));if($faq)$page['mainEntity']=$faq;else $page['@type']='WebPage';}
   $graph[]=$page;$graph[]=self::breadcrumbs($id,$url);
  }else{$graph[]=$page;}
  $graph=array_values(array_filter($graph));echo '<script type="application/ld+json">'.wp_json_encode(array('@context'=>'https://schema.org','@graph'=>$graph),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).'</script>' . "\n";
 }
}
