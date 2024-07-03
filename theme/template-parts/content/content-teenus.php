<?php
/**
 * Template part for displaying single Teenused
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<article class="mx-10 md:mx-14 lg:mx-38 xl:mx-56 2xl:mx-76" id="post-<?php the_ID(); ?>" <?php post_class( 'flex flex-col justify-center items-center'); ?>>


	<div <?php nimini_custom_content_class( 'pb-8 font-serif text-justify dark:text-background mx-auto' ); ?>>
		<div class="blog-image object-cover">
			<?php echo get_the_post_thumbnail(); ?>
		</div>
		<?php
		the_content(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers. */
					__( 'Continue reading<span class="font-serif text-justify font-bold dark:text-secondary"> "%s"</span>', 'nimini-custom' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				get_the_title()
			)
		);

		wp_link_pages(
			array(
				'before' => '<div>' . __( 'Pages:', 'nimini-custom' ),
				'after'  => '</div>',
			)
		);
		?>
	</div><!-- .entry-content -->
	

</article><!-- #post-${ID} -->
