<?php
/**
 * Plugin Name: Stafflancer Code Presentation
 * Description: Progressive syntax highlighting and accessible copy controls for marked tutorial code blocks.
 * Version: 0.1.2
 * Requires PHP: 7.4
 * License: GPL-2.0-only
 */
defined('ABSPATH') || exit;

// Restrict to explicitly marked native code blocks, including nested groups.
function slcp_has_marked_code(array $blocks): bool {
    foreach ($blocks as $block) {
        $classes = $block['attrs']['className'] ?? '';
        if (($block['blockName'] ?? '') === 'core/code' && is_string($classes) &&
            preg_match('/(?:^|\s)sl-tutorial-code(?:\s|$)/', $classes)) {
            return true;
        }
        if (!empty($block['innerBlocks']) && slcp_has_marked_code($block['innerBlocks'])) {
            return true;
        }
    }
    return false;
}
add_action('wp_enqueue_scripts', function () {
    if (!is_singular('post')) {
        return;
    }
    $post = get_queried_object();
    if (!($post instanceof WP_Post) || strpos($post->post_content, 'sl-tutorial-code') === false ||
        !slcp_has_marked_code(parse_blocks($post->post_content))) {
        return;
    }
    $base = plugin_dir_url(__FILE__) . 'assets/';
    wp_enqueue_style('sl-code-presentation', $base . 'code.css', [], '0.1.2');
    wp_enqueue_script('sl-code-prism', $base . 'prism-bundle.js', [], '1.30.0-slcp1', true);
    wp_enqueue_script('sl-code-presentation', $base . 'code.js', ['sl-code-prism'], '0.1.1', true);
});
