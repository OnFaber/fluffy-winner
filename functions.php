<?php

function load_fonts()
{
	wp_register_style(
		'google-fonts-Inconsolata',
		'https://fonts.googleapis.com/css2?family=Inconsolata:wght@200..900&display=swap'
	);
	wp_enqueue_style('google-fonts-Inconsolata');
}

function my_files()
{

    wp_enqueue_style(
		'coder',
		get_template_directory_uri() . '/assets/css/style.comp.css',
		false,
		NULL,
		'all'
	);

	wp_enqueue_style(
		'fontawesome',
		get_template_directory_uri() . '/assets/font-awesome',
		false,
		NULL,
		'all'
	);

	wp_enqueue_style(
		'main_styles',
		get_stylesheet_uri()
	);

	wp_enqueue_script(
		'coder_js',
		get_template_directory_uri() . '/assets/js/coder.js',
		NULL,
		NULL,
		true
	);
}

function site_features()
{
	register_nav_menu('header_menu_location', 'Header Menu Location');
	add_theme_support('title-tag');
	add_theme_support( 'post-thumbnails' );
}

add_action('wp_enqueue_scripts', 'my_files');
add_action('after_setup_theme', 'site_features');
add_action('wp_print_styles', 'load_fonts');
