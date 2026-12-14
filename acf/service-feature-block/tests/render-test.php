<?php
// Isolated PHP test doubles. This does not load WordPress or ACF PRO.
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
define('ABSPATH', __DIR__);
function get_field($name) { return $GLOBALS['fields'][$name] ?? null; }
function esc_html($v) { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function esc_html__($v, $domain) { return esc_html($v); }
function esc_url($v) {
    if (!preg_match('~^(https?://|/|#)~i', $v) || str_starts_with($v, '//')) return '';
    return esc_html($v);
}
function get_block_wrapper_attributes($attrs) {
    $GLOBALS['wrapper_calls']++;
    $attrs['class'] .= ' wp-block-stafflancer-service-feature' . ($GLOBALS['class_name'] ? ' ' . $GLOBALS['class_name'] : '');
    $out = [];
    foreach ($attrs as $key => $value) $out[] = $key . '="' . esc_html($value) . '"';
    return implode(' ', $out);
}
function wp_get_attachment_image($id, $size) {
    $GLOBALS['image_calls'][] = [$id,$size];
    return $id === 7 ? '<img src="fixture.webp" alt="Example image" width="640" height="360">' : '';
}
function render($fields, $is_preview = false, $block = []) {
    $GLOBALS['fields'] = $fields;
    $GLOBALS['class_name'] = $block['className'] ?? '';
    $GLOBALS['wrapper_calls'] = 0;
    $GLOBALS['image_calls'] = [];
    ob_start();
    try { include __DIR__ . '/../service-feature/render.php'; return ob_get_clean(); }
    catch (Throwable $e) { ob_end_clean(); throw $e; }
}
$n=0;
function check($name, $value) { global $n; if (!$value) throw new RuntimeException('FAIL: '.$name); $n++; echo "PASS $name\n"; }
check('missing heading suppresses frontend', render([]) === '');
check('empty preview displays prompt', str_contains(render([], true), 'Add a service feature heading.'));
$x=render(['heading'=>'Example'],true,['anchor'=>'feature']);
check('preview skips core wrapper API', $GLOBALS['wrapper_calls']===0);
check('preview keeps scoped CSS class', str_contains($x,'class="stafflancer-service-feature"'));
check('preview does not duplicate anchor', !str_contains($x,'id='));
$x=render(['heading'=>'<script>alert(1)</script>','description'=>"One\nTwo <b>text</b>",'image'=>7,'destination'=>['url'=>'https://example.com/?a=1&b=2','title'=>'Read <more>']],false,['anchor'=>'feature','className'=>'custom']);
check('frontend calls wrapper API once', $GLOBALS['wrapper_calls']===1);
check('anchor appears once', substr_count($x,'id="feature"')===1);
check('custom class retained in simulated wrapper', str_contains($x,' custom"'));
check('heading escaped', str_contains($x,'&lt;script&gt;') && !str_contains($x,'<script>'));
check('description escaped and line breaks preserved', str_contains($x,'<br') && str_contains($x,'&lt;b&gt;'));
check('attachment markup returned', str_contains($x,'alt="Example image"') && $GLOBALS['image_calls']===[[7,'large']]);
check('URL and label escaped', str_contains($x,'a=1&amp;b=2') && str_contains($x,'Read &lt;more&gt;'));
check('same tab link', !str_contains($x,'target='));
$x=render(['heading'=>'Example','destination'=>['url'=>'javascript:alert(1)','title'=>'Unsafe']]);
check('unsafe URL omitted by test URL policy', !str_contains($x,'<a '));
check('empty label hides link', !str_contains(render(['heading'=>'Example','destination'=>['url'=>'https://example.com','title'=>' ']]),'<a '));
$x=render(['heading'=>'Example','description'=>[],'image'=>['id'=>7],'destination'=>['url'=>[],'title'=>[]]]);
check('malformed optional field types handled without warning', !str_contains($x,'<a ') && !str_contains($x,'<img') && !str_contains($x,'<p>'));
$x=render(['heading'=>'Example','image'=>999]);
check('missing image output does not break card', str_contains($x,'<h3>Example</h3>') && !str_contains($x,'<img'));
check('independent render outputs', str_contains(render(['heading'=>'Second']),'Second') && !str_contains(render(['heading'=>'First']),'Second'));
check('string image ID accepted', str_contains(render(['heading'=>'Example','image'=>'7']),'fixture.webp'));
echo "$n checks passed (PHP test doubles only).\n";
