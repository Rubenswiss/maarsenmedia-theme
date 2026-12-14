<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
$mm_en = 'en' === mm_theme_lang();
while ( have_posts() ) : the_post(); ?>
<article>
	<header class="post-head"><div class="wrap">
		<?php if ( function_exists( 'mm_breadcrumbs' ) ) mm_breadcrumbs(); ?>
		<h1><?php the_title(); ?></h1>
		<div class="post-meta">
			<span><?php the_author(); ?></span>
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<?php if ( function_exists( 'mm_reading_time' ) ) : ?><span><?php echo esc_html( mm_reading_time( get_the_ID() ) ); ?></span><?php endif; ?>
		</div>
	</div></header>
	<div class="wrap">
		<?php if ( has_post_thumbnail() ) : ?><div class="post-hero"><?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high' ) ); ?></div><?php endif; ?>
		<div class="post-body">
			<div class="prose">
				<?php the_content(); ?>
				<?php if ( function_exists( 'mm_post_cta' ) ) mm_post_cta( get_the_ID() ); ?>
				<?php if ( function_exists( 'mm_author_box' ) ) mm_author_box(); ?>
			</div>
			<aside class="post-aside"><?php if ( function_exists( 'mm_toc' ) ) mm_toc( get_the_ID() ); ?></aside>
		</div>
	</div>
</article>
<?php if ( function_exists( 'mm_related_posts' ) ) mm_related_posts( get_the_ID() ); ?>
<?php endwhile;
get_footer();
