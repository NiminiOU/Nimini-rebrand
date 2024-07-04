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
            

            <?php the_title( '<h1 class="font-serif text-center pt-20 text-3xl text-secondary font-bold pb-4 md:text-2xl lg:text-5xl dark:text-secondary">', '</h1>' ); ?>
            
            <?php
                $teenusenimi = get_field('teenuse_nimi'); // ACF field for position
                $teenusekirjeldus = get_field('teenuse_kirjeldus'); // ACF field for email
                $teenushind = get_field('teenuse_hind'); // ACF field for image
                $punktid = get_field('kodulehe_tegemise_punktid'); // ACF field for data

            ?>

            <div class="flex flex-col content-start justify-start md:flex-row items-start mb-36 mt-12">    
                <?php if (has_post_thumbnail()) : ?>
                    <div class="md:w-1/2 relative mb-4 md:mb-0 h-[300px] w-[300px] group">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/Vector.svg'); ?>" class="absolute inset-0 w-[350px] h-[350px] z-10 transform group-hover:rotate-[20deg] transition-transform duration-300">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/Vector-2.svg'); ?>" class="absolute ml-16 w-[350px] h-[350px] z-20 transform group-hover:rotate-[20deg] transition-transform duration-300">
                        <?php the_post_thumbnail('full', ['class' => 'absolute inset-0 mt-16 ml-20 w-[250px] h-[250px] rounded-3xl z-30']); ?>
                    </div>
                <?php endif; ?>

                <div class="md:w-1/2 p-4">
                <p class="text-must text-lg font-light text-justify mb-8 dark:text-background"><span class="text-secondary font-bold text-xl"><?php echo esc_html($teenusenimi);?></span> <?php echo esc_html($teenusekirjeldus); ?></p>
                    <?php
                    if ($punktid) {
                        echo '<div class="kodulehe-punktid">';
                        echo $punktid; // Output the content, which includes HTML
                        echo '</div>';
                    }
                    ?>

                <p class="text-secondary font-bold text-2xl py-6"><?php echo esc_html($teenushind); ?></p>
                    
                </div>

            </div>

        <?php            
		wp_link_pages(
			array(
				'before' => '<div>' . __( 'Pages:', 'nimini-custom' ),
				'after'  => '</div>',
			)
		);
		?>
	</div><!-- .entry-content -->
	

</article><!-- #post-${ID} -->
