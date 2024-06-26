<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no `home.php` file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

get_header();
?>

<section id="primary bg-background">
			<header class="py-16 mb-3 mx-16">
            	<h1 class="font-serif text-3xl md:text-5xl text-center text-secondary font-bold">Blogi</h1>
            </header><!-- .entry-header -->
		<main class="grid grid-cols-auto gap-2 place-items-center mx-16 pb-10 md:grid-cols-2 md:gap-16">
			
			<?php
			if ( have_posts() ) {

				if ( is_home() && ! is_front_page() ) :
					?>
					
					<?php
				endif;

				// Load posts loop.
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/content/content', 'excerpt' );
				}

				// Previous/next page navigation.
				nimini_custom_the_posts_navigation();

			} else {

				// If no content, include the "No posts found" template.
				get_template_part( 'template-parts/content/content', 'none' );

			}
			?>

		</main><!-- #main -->
	</section><!-- #primary -->


<?php
get_footer();
