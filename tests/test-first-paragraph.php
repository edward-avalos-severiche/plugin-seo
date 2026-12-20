<?php
/** Standalone smoke test for the first <p> extractor. Run with: php tests/test-first-paragraph.php */
define('ABSPATH', __DIR__);
$GLOBALS['asp_test_post']=(object)array('post_content'=>'<div><p class="intro">Primer <strong>párrafo</strong> real.</p><p>Segundo párrafo.</p></div>');
function get_post($id){return $GLOBALS['asp_test_post'];}
function wp_strip_all_tags($text,$remove_breaks=false){return strip_tags($text);}
require dirname(__DIR__).'/includes/class-asp-content-analyzer.php';
$actual=ASP_Content_Analyzer::first_paragraph(1);
if($actual!=='Primer párrafo real.'){fwrite(STDERR,"FAIL: ".$actual.PHP_EOL);exit(1);}
$GLOBALS['asp_test_post']->post_content='<div>Texto sin párrafo</div><p></p>';
$actual=ASP_Content_Analyzer::first_paragraph(1);
if($actual!==''){fwrite(STDERR,"FAIL: se esperaba descripción vacía".PHP_EOL);exit(1);}
echo "OK: primer <p> y ausencia de párrafo con texto".PHP_EOL;
