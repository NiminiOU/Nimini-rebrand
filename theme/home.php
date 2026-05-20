<?php
/**
 * The blog posts page template
 *
 * Used when a static front page is set and a posts page is designated
 * in Settings > Reading.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

get_header();
?>

<section id="primary" class="mx-auto max-w-[1800px] bg-background px-6 py-16 text-must dark:bg-must dark:text-background sm:px-10 lg:px-16 xl:px-24">
	<header>
		<h1 class="text-secondary text-4xl font-bold pt-10 pb-24 text-center md:text-5xl"><?php esc_html_e( 'Blogi', 'nimini-custom' ); ?></h1>
	</header>
	<main class="grid grid-cols-auto gap-2 place-items-center pb-10 md:grid-cols-2 md:gap-16">

		<?php
		if ( have_posts() ) {

			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content/content', 'excerpt' );
			}

			nimini_custom_the_posts_navigation();

		} else {

			get_template_part( 'template-parts/content/content', 'none' );

		}
		?>

	</main>
</section>

<?php get_footer();
