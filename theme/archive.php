<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

get_header();
?>

	<section id="primary">
		<main id="main" class="grid grid-cols-2 gap-4">

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
			</header><!-- .page-header -->

			<?php
			// Start the Loop.
			while ( have_posts() ) :
				the_post();

				// Use the project card template for the custom project post type.
				if ( 'projekt' === get_post_type() ) {
					get_template_part( 'template-parts/content/content', 'projektid' );
				} else {
					get_template_part( 'template-parts/content/content', 'excerpt' );
				}

				// End the loop.
			endwhile;

			// Previous/next page navigation.
			nimini_custom_the_posts_navigation();

		else :

			// If no content, include the "No posts found" template.
			get_template_part( 'template-parts/content/content', 'none' );

		endif;
		?>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
