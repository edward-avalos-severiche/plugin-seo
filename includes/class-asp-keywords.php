<?php
if (!defined('ABSPATH')) exit;
class ASP_Keywords {
 public static function save($id,$main,$secondary){update_post_meta($id,'_asp_keyword',sanitize_text_field($main));update_post_meta($id,'_asp_secondary',sanitize_text_field($secondary));}
 public static function cannibalization($limit=500){global $wpdb;$rows=$wpdb->get_results($wpdb->prepare("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key=%s AND meta_value<>'' LIMIT %d",'_asp_keyword',$limit));$map=array();foreach($rows as $r){$k=(function_exists('mb_strtolower')?mb_strtolower(trim($r->meta_value),'UTF-8'):strtolower(trim($r->meta_value)));$map[$k][]=(int)$r->post_id;}return array_filter($map,function($ids){return count($ids)>1;});}
}
