<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Nimini_Custom
 */

get_header();
?>

	<section id="primary">
		<main id="main">
        
			<?php
			/* Start the Loop */
			while ( have_posts() ) :
                the_post();

                // Check if the post type is 'teenus'
                if ( get_post_type( get_the_ID() ) == 'teenus' ) {
                    // If the post type is 'teenus', use the 'content-teenus' template part
                    get_template_part( 'template-parts/content/content', 'teenus' );
                } else {
                    // For all other post types, use the 'content-single' template part
                    get_template_part( 'template-parts/content/content', 'single' );
                }
                ?>
				
				
                <?php if ( is_singular( 'post' ) ) {
                    // Previous/next post navigation.
                    the_post_navigation( array(
                        'class' => 'post-nav',
                        'prev_text' => '<span class="align-center font-serif pb-4 text-secondary"><i class="fa-solid fa-arrow-left"></i> ' . esc_html__( 'Previous Post', 'nimini-custom' ) . ' </span> <div class="flex flex-col justify-center"><div class="">'.get_the_post_thumbnail( get_previous_post(), 'thumbnail' ).'</div><div class="text-left pt-3 font-serif text-2xl font-semibold dark:text-background">'.get_previous_post_link( '%title' ).'</div></div>',
                        'next_text' => '<span class="font-serif pb-4 text-secondary">' . esc_html__( 'Next Post', 'nimini-custom' ) . ' <i class="fa-solid fa-arrow-right"></i></span> <div class="flex flex-col justify-center"><div class="">'.get_the_post_thumbnail( get_next_post(), 'thumbnail' ).'</div><div class="text-right pt-3 font-serif text-2xl font-semibold dark:text-background">'.get_next_post_link( '%title' ).'</div></div>',
                    ));
                }

                // If comments are open, or we have at least one comment, load the comment template.
                /*
                if ( comments_open() || get_comments_number() ) {
                    comments_template();
                }
                */
				
                // End the loop.
            endwhile;
			?>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
