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

$filter_categories = array();

if ( $project_query->have_posts() ) {
	$post_ids = wp_list_pluck( $project_query->posts, 'ID' );
	$terms    = get_terms( array(
		'taxonomy'   => 'category',
		'hide_empty' => true,
		'object_ids' => $post_ids,
	) );

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( 'uncategorized' === $term->slug ) {
				continue;
			}
			$filter_categories[] = $term;
		}
	}
}
?>

<main class="bg-background text-must dark:bg-must dark:text-background">
	<section class="mx-16 py-16 md:mx-32">
		<h1 class="text-secondary text-4xl font-bold pt-10 pb-24 text-center md:text-5xl">
			<?php esc_html_e( 'Tehtud tööd', 'nimini-custom' ); ?>
		</h1>

		<?php if ( ! empty( $filter_categories ) ) : ?>
			<div class="flex flex-wrap justify-center gap-3" data-nimini-project-filter>
				<button type="button" data-filter="*" class="nimini-filter-btn is-active rounded-full border-2 border-primary px-6 py-2 text-base font-normal text-primary transition-colors hover:bg-primary hover:text-background">
					<?php esc_html_e( 'Kõik', 'nimini-custom' ); ?>
				</button>
				<?php foreach ( $filter_categories as $term ) : ?>
					<button type="button" data-filter="<?php echo esc_attr( $term->slug ); ?>" class="nimini-filter-btn rounded-full border-2 border-primary px-6 py-2 text-base font-normal text-primary transition-colors hover:bg-primary hover:text-background">
						<?php echo esc_html( $term->name ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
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

					$mobile_img  = function_exists( 'get_field' ) ? get_field( 'projekti_mobiil_screenshot' ) : null;
					$desktop_img = function_exists( 'get_field' ) ? get_field( 'projekti_desktop_screenshot' ) : null;
					$has_mockup  = ! empty( $mobile_img ) || ! empty( $desktop_img );

					$category_slugs = array();
					if ( $project_terms && ! is_wp_error( $project_terms ) ) {
						foreach ( $project_terms as $project_term ) {
							if ( 'uncategorized' === $project_term->slug || 'elementor_library_type' === $project_term->taxonomy ) {
								continue;
							}
							$category_slugs[] = $project_term->slug;
						}
					}
					?>
						<article id="post-<?php the_ID(); ?>" data-categories="<?php echo esc_attr( implode( ' ', $category_slugs ) ); ?>" <?php post_class( 'nimini-project-row' ); ?>>
							<div class="<?php echo $is_even ? 'lg:order-2' : ''; ?>">
									<div class="nimini-project-slide flex w-full flex-col rounded-3xl bg-secondary p-8 text-background shadow-xl dark:text-must">
									<?php if ( ! $desktop_img ) : ?>
										<a href="<?php echo esc_url( get_permalink() ); ?>" class="nimini-project-card-cta nimini-project-card-cta--card" aria-label="<?php echo esc_attr( sprintf( __( 'Vaata lähemalt: %s', 'nimini-custom' ), $project_name ) ); ?>">
											<?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?>
											<span aria-hidden="true">→</span>
										</a>
									<?php endif; ?>

									<?php if ( $has_mockup ) : ?>
										<div class="nimini-mockup-wrap<?php echo ( ! $mobile_img ) ? ' nimini-mockup-wrap--desktop-only' : ''; ?><?php echo ( ! $desktop_img ) ? ' nimini-mockup-wrap--phone-only' : ''; ?>">
											<?php if ( $mobile_img ) : ?>
												<div class="nimini-mockup-phone">
													<div class="nimini-mockup-phone-notch"></div>
													<div class="nimini-mockup-phone-screen">
														<img src="<?php echo esc_url( $mobile_img['url'] ); ?>" alt="<?php echo esc_attr( $mobile_img['alt'] ?: sprintf( __( '%s mobile', 'nimini-custom' ), $project_name ) ); ?>">
													</div>
												</div>
											<?php endif; ?>

											<?php if ( $desktop_img ) : ?>
												<div class="nimini-mockup-desktop">
													<a href="<?php echo esc_url( get_permalink() ); ?>" class="nimini-project-card-cta" aria-label="<?php echo esc_attr( sprintf( __( 'Vaata lähemalt: %s', 'nimini-custom' ), $project_name ) ); ?>">
														<?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?>
														<span aria-hidden="true">→</span>
													</a>
													<div class="nimini-mockup-desktop-monitor">
														<div class="nimini-mockup-desktop-screen">
															<img src="<?php echo esc_url( $desktop_img['url'] ); ?>" alt="<?php echo esc_attr( $desktop_img['alt'] ?: sprintf( __( '%s desktop', 'nimini-custom' ), $project_name ) ); ?>">
														</div>
													</div>
													<div class="nimini-mockup-desktop-chin"></div>
													<div class="nimini-mockup-desktop-stand"></div>
													<div class="nimini-mockup-desktop-base"></div>
												</div>
											<?php endif; ?>
										</div>
									<?php elseif ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'large', array( 'class' => 'mt-6 h-56 w-full rounded-md object-cover object-top md:h-72' ) ); ?>
									<?php else : ?>
										<div class="nimini-project-placeholder mt-6">
											<span><?php echo esc_html( $project_name ); ?></span>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<div class="<?php echo $is_even ? 'lg:order-1' : ''; ?>">
								<h2 class="text-3xl font-black uppercase tracking-normal text-must dark:text-background sm:text-3xl">
									<a href="<?php the_permalink(); ?>" class="transition-colors hover:text-primary">
										<?php echo esc_html( $project_name ); ?>
								</a>
							</h2>
							<p class="mt-5 max-w-3xl text-lg font-light leading-relaxed text-must/80 dark:text-background/80 sm:text-xl lg:text-xl">
								<?php echo esc_html( $project_description ); ?>
							</p>

							<?php if ( ! empty( $category_names ) ) : ?>
								<div class="mt-10">
									<h3 class="text-2xl font-black text-must dark:text-background sm:text-xl">
										<?php esc_html_e( 'Meie tegime:', 'nimini-custom' ); ?>
									</h3>
									<ul class="mt-5 space-y-3">
										<?php foreach ( $category_names as $category_name ) : ?>
											<li class="flex items-center gap-4 text-xl font-light text-must dark:text-background sm:text-lg">
												<span class="h-4 w-4 shrink-0 rounded-full bg-secondary"></span>
												<?php echo esc_html( $category_name ); ?>
											</li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>

								<a href="<?php the_permalink(); ?>" class="mt-10 inline-flex items-center gap-2 text-lg font-bold text-secondary transition-colors hover:text-primary">
									<?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?>
									<span aria-hidden="true">→</span>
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

<script>
(function () {
	var container = document.querySelector('[data-nimini-project-filter]');
	if (!container) return;

	var buttons = container.querySelectorAll('.nimini-filter-btn');
	var rows = document.querySelectorAll('.nimini-project-row');

	buttons.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var filter = btn.getAttribute('data-filter');

			buttons.forEach(function (b) {
				b.classList.remove('is-active');
			});
			btn.classList.add('is-active');

			rows.forEach(function (row) {
				var cats = (row.getAttribute('data-categories') || '').split(' ');
				if (filter === '*' || cats.indexOf(filter) !== -1) {
					row.style.display = '';
				} else {
					row.style.display = 'none';
				}
			});
		});
	});
})();
</script>

<?php get_footer(); ?>
