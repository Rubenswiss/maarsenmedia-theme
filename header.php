<?php if ( ! defined( 'ABSPATH' ) ) exit;
$mm_en = 'en' === mm_theme_lang();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="hdr" id="hdr"><div class="wrap">
	<a class="logo" href="<?php echo esc_url( home_url( $mm_en ? '/en/' : '/' ) ); ?>">
		<?php if ( has_custom_logo() ) { echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'style' => 'height:28px;width:auto;display:block' ) ); } else { ?>Maarsen<i>.</i>Media<?php } ?>
	</a>
	<button class="burger" id="menuBtn" aria-label="<?php echo $mm_en ? 'Open menu' : 'Menü öffnen'; ?>" aria-expanded="false"><i></i><i></i></button>
	<nav class="nav" id="nav">
		<?php if ( ! mm_menu_links( 'primary' ) ) mm_menu_fallback(); ?>
		<?php if ( function_exists( 'mm_lang_switch' ) ) mm_lang_switch(); ?>
		<a href="<?php echo esc_url( mm_theme_opt( $mm_en ? 'cta_url_en' : 'cta_url', home_url( '/kontakt/' ) ) ); ?>" class="navcta"><?php echo esc_html( mm_theme_opt( $mm_en ? 'cta_label_en' : 'cta_label', $mm_en ? 'Start a project' : 'Projekt anfragen' ) ); ?> <b aria-hidden="true">→</b></a>
		<span class="foot"><?php echo esc_html( mm_theme_opt( 'company', 'Maarsen Media' ) . ' · ' . mm_theme_opt( 'city', 'Gerlafingen' ) ); ?></span>
	</nav>
</div></header>
<main class="site" id="main">
