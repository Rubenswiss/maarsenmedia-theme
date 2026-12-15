<?php if ( ! defined( 'ABSPATH' ) ) exit;
$mm_en = 'en' === mm_theme_lang();
?>
</main>
<footer class="ftr"><div class="wrap"><div class="g">
	<div>
		<b><?php echo esc_html( mm_theme_opt( 'company', 'Maarsen Media' ) ); ?></b>
		<?php echo esc_html( mm_theme_opt( 'street', 'Artmattstrasse 24' ) ); ?><br>
		<?php echo esc_html( mm_theme_opt( 'zip', '4563' ) . ' ' . mm_theme_opt( 'city', 'Gerlafingen' ) ); ?>
		<?php if ( mm_theme_opt( 'email' ) ) : ?><a href="mailto:<?php echo esc_attr( mm_theme_opt( 'email' ) ); ?>"><?php echo esc_html( mm_theme_opt( 'email' ) ); ?></a><?php endif; ?>
		<?php if ( mm_theme_opt( 'phone' ) ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', mm_theme_opt( 'phone' ) ) ); ?>"><?php echo esc_html( mm_theme_opt( 'phone' ) ); ?></a><?php endif; ?>
	</div>
	<div><b><?php echo $mm_en ? 'Services' : 'Leistungen'; ?></b><?php if ( ! mm_menu_links( 'footer' ) ) mm_menu_fallback(); ?></div>
	<?php if ( function_exists( 'mm_footer_regions' ) ) mm_footer_regions(); ?>
	<div><b><?php echo $mm_en ? 'Legal' : 'Rechtliches'; ?></b><?php if ( ! mm_menu_links( 'legal' ) ) mm_legal_fallback(); ?></div>
</div><small>© <?php echo esc_html( gmdate( 'Y' ) . ' ' . mm_theme_opt( 'company', 'Maarsen Media' ) ); ?></small></div></footer>
<?php wp_footer(); ?>
</body>
</html>
