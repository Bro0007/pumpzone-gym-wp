<?php
function pumpzone_scripts() {
    wp_enqueue_style(
        'pumpzone-style',
        get_stylesheet_uri()
    );
}

wp_enqueue_script(
    'pumpzone-script',
    get_template_directory_uri() . '/script.js',
    array(),
    false,
    true
);

add_action('wp_enqueue_scripts', 'pumpzone_scripts')
?>