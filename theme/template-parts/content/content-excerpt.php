<?php
/**
 * Template part for displaying post archives and search results
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<article class="w-full text-center" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	

	<div class="something">
		<div class="flex flex-col justify-center items-center font-serif text-must text-center pb-10 dark:text-background">
			<?php nimini_custom_post_thumbnail(); ?>
			<header class="entry-header">
			<?php
			if ( is_sticky() && is_home() && ! is_paged() ) {
				printf( '%s', esc_html_x( 'Featured', 'post', 'nimini-custom' ) );
			}
			the_title( sprintf( '<h2 class="font-normal text-xl font-serif py-2 md:w-[500px] md:text-2xl lg:text-3xl"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
			?>
			</header><!-- .entry-header -->
			
		</div><!-- .entry-content -->
		<div class="text-must font-serif text-justify hidden">
			<?php the_excerpt(); ?>
		</div>
	</div>

</article><!-- #post-${ID} -->