<?php
/**
 * Maarsen Media Theme
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MM_THEME_VER', '1.0.0' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	register_nav_menus( array(
		'primary'  => 'Hauptmenü (Deutsch)',
		'primary_en' => 'Hauptmenü (Englisch)',
		'footer'   => 'Footer: Leistungen (Deutsch)',
		'footer_en' => 'Footer: Leistungen (Englisch)',
		'legal'    => 'Footer: Rechtliches (Deutsch)',
		'legal_en' => 'Footer: Rechtliches (Englisch)',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mm-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'mm-main', get_template_directory_uri() . '/assets/main.css', array(), MM_THEME_VER );
	wp_enqueue_script( 'mm-main', get_template_directory_uri() . '/assets/main.js', array(), MM_THEME_VER, true );
} );

add_filter( 'wp_resource_hints', function ( $urls, $rel ) {
	if ( 'preconnect' === $rel ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* Hilfen, falls das Core-Plugin fehlt */
function mm_theme_lang() {
	return function_exists( 'mm_lang' ) ? mm_lang() : 'de';
}
function mm_theme_opt( $key, $fallback = '' ) {
	return function_exists( 'mm_opt' ) ? mm_opt( $key, $fallback ) : $fallback;
}

/* Menü-Fallback: Standardlinks, solange kein Menü angelegt ist */
function mm_menu_fallback() {
	$en    = 'en' === mm_theme_lang();
	$items = $en
		? array( '/en/social-media-content/' => 'Social Media', '/en/websites/' => 'Websites', '/en/seo-geo/' => 'SEO & GEO', '/en/about-me/' => 'About me' )
		: array( '/social-media-content/' => 'Social Media', '/websites/' => 'Websites', '/seo-geo/' => 'SEO & GEO', '/ueber-mich/' => 'Über mich' );
	foreach ( $items as $url => $label ) {
		printf( '<a href="%s">%s</a>', esc_url( home_url( $url ) ), esc_html( $label ) );
	}
}

/* Menü-Links ohne <ul>, damit sie in die Navigation passen */
function mm_menu_links( $location ) {
	$loc = $location . ( 'en' === mm_theme_lang() ? '_en' : '' );
	if ( ! has_nav_menu( $loc ) ) {
		return false;
	}
	$items = wp_get_nav_menu_items( get_nav_menu_locations()[ $loc ] );
	if ( ! $items ) return false;
	$current = trailingslashit( home_url( add_query_arg( array() ) ) );
	foreach ( $items as $it ) {
		if ( $it->menu_item_parent ) continue;
		$on = trailingslashit( $it->url ) === $current ? ' class="on"' : '';
		printf( '<a href="%s"%s>%s</a>', esc_url( $it->url ), $on, esc_html( $it->title ) );
	}
	return true;
}
