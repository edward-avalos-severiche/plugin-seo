<?php
/** Standalone fallback test. Run: php tests/test-image-fallback.php */
define('ABSPATH', __DIR__);
function get_post_meta($id,$key,$single=true){return 0;}
require dirname(__DIR__).'/includes/class-asp-images.php';
$expected='https://acampolis.com/wp-content/uploads/2017/05/logo.png';
if(ASP_Images::url(123)!==$expected){fwrite(STDERR,"FAIL: fallback image mismatch\n");exit(1);}
echo "OK: logo fallback exacto\n";
