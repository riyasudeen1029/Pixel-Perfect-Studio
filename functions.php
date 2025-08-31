<?php
function pixelperfect_theme_setup() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'pixelperfect_theme_setup');

function pixelperfect_theme_styles() {
    wp_enqueue_style('pixelperfect-theme-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'pixelperfect_theme_styles');
?>