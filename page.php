<?php if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
while ( have_posts() ) : the_post();
	if ( function_exists( 'mm_has_sections' ) && mm_has_sections( get_the_ID() ) ) {
		mm_render_sections( get_the_ID() );
	} else { ?>
		<section class="sec"><div class="wrap">
			<h1><?php the_title(); ?></h1>
			<div class="prose"><?php the_content(); ?></div>
		</div></section>
	<?php }
endwhile;
get_footer();
