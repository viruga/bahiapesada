<?php
/**
 * Title: Loop de Banners
 * Slug: loop-banners
 * Categories: loop
 * Description: Loop de Últimos Banners
 * Inserter: no
 */

$banners_query = new WP_Query( [
	'post_type'      => 'banners',
	'posts_per_page' => 5,
	'post_status'    => 'publish',
] );

if ( $banners_query->have_posts() ) :
	while ( $banners_query->have_posts() ) :
		$banners_query->the_post();
		?>
		<div class="banner-item d-none">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'full' );
			}
			?>
			<h3><?php the_title(); ?></h3>
            <?php the_content(); ?>
		</div>
		<?php
	endwhile;
	wp_reset_postdata();
endif;