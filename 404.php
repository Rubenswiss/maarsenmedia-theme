<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); $mm_en = 'en' === mm_theme_lang(); ?>
<section class="sec"><div class="wrap">
	<span class="kicker">404</span>
	<h1><?php echo $mm_en ? 'This page does not exist.' : 'Diese Seite gibt es nicht.'; ?></h1>
	<p class="lead"><?php echo $mm_en ? 'Maybe one of these helps:' : 'Vielleicht hilft dir eine dieser Seiten weiter:'; ?></p>
	<div class="chips"><?php mm_menu_fallback(); ?></div>
</div></section>
<?php get_footer();
