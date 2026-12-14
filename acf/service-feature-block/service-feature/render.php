<?php
defined('ABSPATH') || exit;

$heading = get_field('heading');
$description = get_field('description');
$image = get_field('image');
$link = get_field('destination');

$heading = is_string($heading) ? trim($heading) : '';
$description = is_string($description) ? trim($description) : '';
$image_id = filter_var($image, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$url = is_array($link) && is_string($link['url'] ?? null) ? $link['url'] : '';
$label = is_array($link) && is_string($link['title'] ?? null) ? trim($link['title']) : '';
$preview = !empty($is_preview);

if ($heading === '') {
    if ($preview) {
        echo '<p>' . esc_html__('Add a service feature heading.', 'stafflancer') . '</p>';
    }
    return;
}

// ACF supplies the editor wrapper. Use WordPress wrapper attributes only on the frontend.
$extra = ['class' => 'stafflancer-service-feature'];
// Carry the editor's anchor into frontend markup when one is set.
if (!$preview && is_string($block['anchor'] ?? null) && $block['anchor'] !== '') {
    $extra['id'] = $block['anchor'];
}
$wrapper = $preview
    ? 'class="stafflancer-service-feature"'
    : get_block_wrapper_attributes($extra);
?>
<div <?php echo $wrapper; ?>>
    <?php if ($image_id !== false) {
        echo wp_get_attachment_image($image_id, 'large');
    } ?>
    <div class="stafflancer-service-feature__body">
        <h3><?php echo esc_html($heading); ?></h3>
        <?php if ($description !== '') : ?>
            <p><?php echo nl2br(esc_html($description)); ?></p>
        <?php endif; ?>
        <?php if (esc_url($url) !== '' && $label !== '') : ?>
            <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
        <?php endif; ?>
    </div>
</div>
