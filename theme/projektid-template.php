<?php
/*
Template Name: Projektid Template
*/

defined( 'ABSPATH' ) || exit;
get_header();

$project_query = new WP_Query(
	array(
		'post_type'      => 'projekt',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'meta_query'     => array(
			array(
				'key'     => '_thumbnail_id',
				'compare' => 'EXISTS',
			),
		),
		'orderby'        => 'ID',
		'order'          => 'ASC',
	)
);
?>

<main class="bg-background text-must dark:bg-must dark:text-background">
	<section class="mx-auto max-w-[1800px] px-6 pb-16 pt-16 sm:px-10 lg:px-16 lg:pb-24 lg:pt-20 xl:px-24">
		<h1 class="text-center text-5xl font-black uppercase leading-none text-secondary sm:text-6xl md:text-7xl lg:text-8xl">
			<?php esc_html_e( 'Tehtud tööd', 'nimini-custom' ); ?>
		</h1>
	</section>

	<section class="mx-auto max-w-[1800px] px-6 pb-24 sm:px-10 lg:px-16 xl:px-24">
		<?php if ( $project_query->have_posts() ) : ?>
			<div class="space-y-20 lg:space-y-28">
				<?php
				$project_count = 0;

				while ( $project_query->have_posts() ) :
					$project_query->the_post();
					$project_count++;

					$project_name        = function_exists( 'get_field' ) ? get_field( 'projekti_nimi' ) : '';
					$project_description = function_exists( 'get_field' ) ? get_field( 'projekti_kirjeldus' ) : '';
					$project_terms       = get_the_terms( get_the_ID(), 'category' );
					$category_names      = array();

					if ( $project_terms && ! is_wp_error( $project_terms ) ) {
						foreach ( $project_terms as $project_term ) {
							if ( 'uncategorized' === $project_term->slug || 'elementor_library_type' === $project_term->taxonomy ) {
								continue;
							}

							$category_names[] = $project_term->name;
						}
					}

					$project_name = $project_name ? $project_name : get_the_title();
					$project_type = ! empty( $category_names ) ? $category_names[0] : __( 'Projekt', 'nimini-custom' );

					foreach ( $category_names as $category_name ) {
						$category_key = function_exists( 'mb_strtolower' ) ? mb_strtolower( $category_name, 'UTF-8' ) : strtolower( $category_name );

						if ( false !== strpos( $category_key, 'poe' ) || false !== strpos( $category_key, 'pood' ) ) {
							$project_type = __( 'E-poed', 'nimini-custom' );
							break;
						}
					}

					$project_type = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $project_type, 'UTF-8' ) : strtoupper( $project_type );

					if ( $project_description ) {
						$project_description = wp_trim_words( wp_strip_all_tags( $project_description ), 42, '...' );
					} else {
						$project_description = get_the_excerpt() ? get_the_excerpt() : __( 'Valitud töö Nimini portfooliost.', 'nimini-custom' );
					}

					$is_even = 0 === $project_count % 2;
					?>

					<article id="post-<?php the_ID(); ?>" <?php post_class( 'nimini-project-row' ); ?>>
						<div class="<?php echo $is_even ? 'lg:order-2' : ''; ?>">
							<a href="<?php the_permalink(); ?>" class="nimini-project-frame group block" aria-label="<?php echo esc_attr( sprintf( __( 'View %s project', 'nimini-custom' ), $project_name ) ); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php
									the_post_thumbnail(
										'large',
										array(
											'class' => 'nimini-project-image',
											'alt'   => esc_attr( $project_name ),
										)
									);
									?>
								<?php else : ?>
									<div class="nimini-project-placeholder">
										<span><?php echo esc_html( $project_name ); ?></span>
									</div>
								<?php endif; ?>
							</a>
						</div>

						<div class="<?php echo $is_even ? 'lg:order-1' : ''; ?>">
							<p class="mb-12 text-4xl font-black uppercase leading-none text-secondary sm:text-5xl lg:text-6xl">
								<?php echo esc_html( $project_type ); ?>
							</p>
							<h2 class="text-3xl font-black uppercase tracking-normal text-must dark:text-background sm:text-4xl">
								<a href="<?php the_permalink(); ?>" class="transition-colors hover:text-primary">
									<?php echo esc_html( $project_name ); ?>
								</a>
							</h2>
							<p class="mt-5 max-w-3xl text-lg font-light leading-relaxed text-must/80 dark:text-background/80 sm:text-xl lg:text-2xl">
								<?php echo esc_html( $project_description ); ?>
							</p>

							<?php if ( ! empty( $category_names ) ) : ?>
								<div class="mt-10">
									<h3 class="text-2xl font-black text-must dark:text-background sm:text-3xl">
										<?php esc_html_e( 'Meie tegime:', 'nimini-custom' ); ?>
									</h3>
									<ul class="mt-5 space-y-3">
										<?php foreach ( $category_names as $category_name ) : ?>
											<li class="flex items-center gap-4 text-xl font-light text-must dark:text-background sm:text-2xl">
												<span class="h-4 w-4 shrink-0 rounded-full bg-secondary"></span>
												<?php echo esc_html( $category_name ); ?>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<a href="<?php the_permalink(); ?>" class="mt-10 inline-flex items-center gap-3 rounded-full bg-primary px-8 py-3 text-lg font-normal text-background transition-colors hover:bg-must focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-4 dark:hover:bg-background dark:hover:text-primary">
								<?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?>
								<span aria-hidden="true">-></span>
							</a>
						</div>
					</article>

				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p class="text-center text-xl text-must dark:text-background">
				<?php esc_html_e( 'Projekte ei leitud.', 'nimini-custom' ); ?>
			</p>
		<?php endif; ?>
	</section>
</main>

<?php get_footer(); ?>
