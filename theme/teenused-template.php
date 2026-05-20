<?php
/*
Template Name: Teenused Template
*/

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="nimini-teenused-main mx-auto max-w-[1800px] px-6 py-16 sm:px-10 lg:px-16 xl:px-24">
	<h1 class="text-secondary text-4xl font-bold py-12 text-center md:text-5xl"><?php esc_html_e( 'Meie teenused', 'nimini-custom' ); ?></h1>

	<?php
	$teenus_query = new WP_Query(
		array(
			'post_type'      => 'teenus',
			'posts_per_page' => 6,
		)
	);

	if ( $teenus_query->have_posts() ) :
		$count = 0;

		while ( $teenus_query->have_posts() ) :
			$teenus_query->the_post();
			$count++;

			$teenusenimi       = get_field( 'teenuse_nimi' );
			$teenusekirjeldus  = get_field( 'teenuse_kirjeldus' );
			$teenushind        = get_field( 'teenuse_hind' );
			$is_reversed_class = ( 0 === $count % 2 ) ? 'nimini-teenused-row--reverse' : '';
			?>

			<div class="nimini-teenused-row flex flex-col <?php echo esc_attr( $is_reversed_class ); ?> items-top gap-8">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="nimini-teenused-service-art group">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/images/Vector.svg' ); ?>" class="nimini-teenused-service-vector nimini-teenused-service-vector--base" alt="">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/images/Vector-2.svg' ); ?>" class="nimini-teenused-service-vector nimini-teenused-service-vector--offset" alt="">
						<?php the_post_thumbnail( 'full', array( 'class' => 'nimini-teenused-service-image' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="nimini-teenused-copy w-full max-w-3xl">
					<p class="text-must text-lg font-light text-justify dark:text-background">
						<span class="text-secondary font-bold text-xl"><?php echo esc_html( $teenusenimi ); ?></span>
						<?php echo esc_html( $teenusekirjeldus ); ?>
					</p>
					<p class="text-secondary font-bold text-2xl py-6"><?php echo esc_html( $teenushind ); ?></p>
					<a href="<?php the_permalink(); ?>" class="text-secondary hover:text-primary mt-4"><?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?> <span aria-hidden="true">→</span></a>
				</div>
			</div>

			<?php
		endwhile;
		wp_reset_postdata();
	else :
		echo '<p>' . esc_html__( 'No services found.', 'nimini-custom' ) . '</p>';
	endif;
	?>
</section>

<?php get_template_part( 'template-parts/sections/services-stack' ); ?>

<?php
get_footer();
