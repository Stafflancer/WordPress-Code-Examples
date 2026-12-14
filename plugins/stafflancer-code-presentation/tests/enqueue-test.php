<?php
// Isolated WordPress API doubles.
define('ABSPATH', __DIR__);
class WP_Post {public $post_content; function __construct($content){$this->post_content=$content;}}
function add_action($hook,$cb){$GLOBALS['cb']=$cb;}
function is_singular($type){return $GLOBALS['singular'] && $type==='post';}
function get_queried_object(){return $GLOBALS['post'];}
function parse_blocks($s){return json_decode($s,true) ?: [];}
function plugin_dir_url($path){return 'https://example.test/';}
function wp_enqueue_style(...$args){$GLOBALS['queued'][]=$args[0];}
function wp_enqueue_script(...$args){$GLOBALS['queued'][]=$args[0];}
require dirname(__DIR__).'/stafflancer-code-presentation.php';
$code = ['blockName'=>'core/code','attrs'=>['className'=>'sl-tutorial-code language-php']];
$group = ['blockName'=>'core/group','innerBlocks'=>[$code]];
$plain = ['blockName'=>'core/code','attrs'=>['className'=>'ordinary']];
$falseMarker = ['blockName'=>'core/paragraph','attrs'=>['className'=>'sl-tutorial-code']];
$substring = ['blockName'=>'core/code','attrs'=>['className'=>'not-sl-tutorial-code']];
$postOf = fn($block)=>new WP_Post(json_encode([$block]));
$cases=[[false,$postOf($code),0],[true,null,0],[true,new WP_Post('ordinary content'),0],[true,$postOf($plain),0],[true,$postOf($code),3],[true,$postOf($group),3],[true,$postOf($falseMarker),0],[true,$postOf($substring),0]];
foreach($cases as $i=>$case){[$singular,$post,$expected]=$case;$queued=[];$cb();if(count($queued)!==$expected)throw new RuntimeException('enqueue case '.$i);echo 'PASS isolated enqueue scenario '.($i+1).PHP_EOL;}
