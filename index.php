<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
$mm_en = 'en' === mm_theme_lang();
?>
<section class="sec"><div class="wrap">
	<span class="kicker">Blog</span>
	<h1><?php
		if ( is_category() || is_tag() ) { single_term_title(); }
		elseif ( is_search() ) { echo esc_html( ( $mm_en ? 'Search: ' : 'Suche: ' ) . get_search_query() ); }
		else { echo $mm_en ? 'Tips for visibility' : 'Tipps für mehr Sichtbarkeit'; }
	?></h1>
	<?php if ( is_category() && category_description() ) : ?><div class="lead"><?php echo wp_kses_post( category_description() ); ?></div><?php endif; ?>
	<div class="posts">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<a href="<?php the_permalink(); ?>" data-reveal>
			<div class="media"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'medium_large' ); ?></div>
			<small><?php $c = get_the_category(); echo $c ? esc_html( $c[0]->name ) : ''; ?></small>
			<h3><?php the_title(); ?></h3>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		</a>
	<?php endwhile; else : ?>
		<p><?php echo $mm_en ? 'No posts yet.' : 'Noch keine Beiträge.'; ?></p>
	<?php endif; ?>
	</div>
	<div class="pager"><?php echo paginate_links( array( 'prev_text' => '←', 'next_text' => '→' ) ); ?></div>
</div></section>
<?php get_footer();
