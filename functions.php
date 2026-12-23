<?php

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css' );
});

function makeInternalLinkRelative($src) {
    return str_replace(get_option('siteurl'), '', $src);
}
add_filter('style_loader_src', 'makeInternalLinkRelative', 10, 4);
add_filter('script_loader_src', 'makeInternalLinkRelative', 10, 4);

