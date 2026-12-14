<?php
define('ABSPATH', __DIR__);
$actions=[];$filters=[];$registrations=[];
function add_action($name,$callback,$priority){$GLOBALS['actions'][$name]=$callback;}
function add_filter($name,$callback){$GLOBALS['filters'][$name]=$callback;}
function register_block_type($path){$GLOBALS['registrations'][]=$path;}
if (($argv[1]??'') !== 'missing') {
    function acf_register_block_type() {}
    function acf_get_setting($name) { return $GLOBALS['argv'][1]; }
}
require __DIR__.'/../service-feature/loader.php';
$actions['init']();
$want=($argv[1]??'')==='6.6' ? 1 : 0;
if(count($registrations)!==$want) throw new RuntimeException('Registration mismatch');
$paths=$filters['acf/settings/load_json'](['original']);
if(count($paths)!==2||$paths[0]!=='original'||!is_dir($paths[1])) throw new RuntimeException('JSON path mismatch');
echo 'PASS dependency mode '.($argv[1]??'missing')." and JSON path append\n";
