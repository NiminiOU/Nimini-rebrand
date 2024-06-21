<?php
/**
 * Template part for displaying single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<article class="mx-10 md:mx-14 lg:mx-38 xl:mx-56 2xl:mx-76" id="post-<?php the_ID(); ?>" <?php post_class( 'flex flex-col justify-center items-center'); ?>>
		<?php
			$mycontent = $post->post_content; // wordpress users only
			$word = str_word_count(strip_tags($mycontent));
			$m = floor($word / 200);
			$s = floor($word % 200 / (200 / 60));
			$est = $m . ' minut' . ($m == 1 ? '' : 'it') . ' ja ' . $s . ' sekund' . ($s == 1 ? '' : 'it');
		?>

	<header class="pt-8">
		<?php the_title( '<h1 class="font-serif pt-12 text-3xl text-left text-secondary font-bold pb-4 md:text-2xl lg:text-5xl dark:text-secondary">', '</h1>' ); ?>
		<?php $author_id = get_the_author_meta('ID'); ?>
		<?php if ( ! is_page() ) : ?>
			<div class="flex flex-row items-center space-x-3 text-md text-must font-serif text-left dark:text-background">
				<div><?php echo get_avatar($author_id, 36, '', '', array('class' => 'rounded-sm')); ?></div> 
				<div><?php the_author(); ?> / <?php the_time( get_option('date_format' )); ?> / <?php echo $est; ?></div>
			</div><!-- .entry-meta -->
		<?php endif; ?>
	</header><!-- .entry-header -->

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
