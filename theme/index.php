<?php
/**
 * The main template file — generic fallback
 *
 * Used when no more specific template matches a query.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

get_header();
?>

<main id="primary" class="mx-auto max-w-[1800px] px-6 py-16 sm:px-10 lg:px-16 xl:px-24">

	<?php
	if ( have_posts() ) {

		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/content/content', get_post_type() );
		}

		nimini_custom_the_posts_navigation();

	} else {

		get_template_part( 'template-parts/content/content', 'none' );

	}
	?>

</main>

<?php get_footer();
