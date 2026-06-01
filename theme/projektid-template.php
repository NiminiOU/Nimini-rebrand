<?php
/*
Template Name: Projektid Template
*/

defined( 'ABSPATH' ) || exit;
get_header();

$projects_per_page = absint( apply_filters( 'nimini_project_archive_posts_per_page', 6 ) );
$projects_per_page = $projects_per_page ? $projects_per_page : 6;
$paged             = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
$project_meta_query = array(
	array(
		'key'     => '_thumbnail_id',
		'compare' => 'EXISTS',
	),
);
$requested_project_category = isset( $_GET['project_category'] ) ? sanitize_title( wp_unslash( $_GET['project_category'] ) ) : '';
$filter_categories          = array();
$all_project_ids_query      = new WP_Query(
	array(
		'post_type'              => 'projekt',
		'posts_per_page'         => -1,
		'post_status'            => 'publish',
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
		'meta_query'             => $project_meta_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	)
);

if ( $all_project_ids_query->have_posts() ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'object_ids' => $all_project_ids_query->posts,
		)
	);

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( 'uncategorized' === $term->slug ) {
				continue;
			}

			$filter_categories[] = $term;
		}
	}
}

wp_reset_postdata();

$filter_category_slugs    = wp_list_pluck( $filter_categories, 'slug' );
$active_project_category  = in_array( $requested_project_category, $filter_category_slugs, true ) ? $requested_project_category : '';
$project_query_args       = array(
	'post_type'      => 'projekt',
	'posts_per_page' => $projects_per_page,
	'paged'          => $paged,
	'post_status'    => 'publish',
	'meta_query'     => $project_meta_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	'orderby'        => 'ID',
	'order'          => 'ASC',
);

if ( $active_project_category ) {
	$project_query_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		array(
			'taxonomy' => 'category',
			'field'    => 'slug',
			'terms'    => $active_project_category,
		),
	);
}

$project_query = new WP_Query(
	$project_query_args
);
?>

<main class="bg-background text-must dark:bg-must dark:text-background">
	<section class="mx-16 py-16 md:mx-32">
		<h1 class="text-secondary text-4xl font-bold pt-10 pb-24 text-center md:text-5xl">
			<?php esc_html_e( 'Tehtud tööd', 'nimini-custom' ); ?>
		</h1>

		<?php if ( ! empty( $filter_categories ) ) : ?>
			<nav class="flex flex-wrap justify-center gap-3" aria-label="<?php esc_attr_e( 'Project categories', 'nimini-custom' ); ?>">
				<a href="<?php echo esc_url( remove_query_arg( array( 'project_category', 'project' ), get_permalink() ) ); ?>" class="nimini-filter-btn rounded-full border-2 border-primary px-6 py-2 text-base font-normal text-primary transition-colors hover:bg-primary hover:text-background<?php echo $active_project_category ? '' : ' is-active'; ?>"<?php echo $active_project_category ? '' : ' aria-current="page"'; ?>>
					<?php esc_html_e( 'Kõik', 'nimini-custom' ); ?>
				</a>
				<?php foreach ( $filter_categories as $term ) : ?>
					<?php
					$is_active_filter = $active_project_category === $term->slug;
					$filter_url       = add_query_arg(
						array(
							'project_category' => $term->slug,
						),
						get_permalink()
					);
					?>
					<a href="<?php echo esc_url( $filter_url ); ?>" class="nimini-filter-btn rounded-full border-2 border-primary px-6 py-2 text-base font-normal text-primary transition-colors hover:bg-primary hover:text-background<?php echo $is_active_filter ? ' is-active' : ''; ?>"<?php echo $is_active_filter ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $term->name ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</section>

	<section class="mx-auto max-w-[1800px] px-6 pb-24 sm:px-10 lg:px-16 xl:px-24">
		<?php if ( $project_query->have_posts() ) : ?>
			<div class="space-y-20 lg:space-y-28">
				<?php
				$project_count = ( $paged - 1 ) * $projects_per_page;

				while ( $project_query->have_posts() ) :
					$project_query->the_post();
					$project_count++;

					$project_name              = function_exists( 'get_field' ) ? get_field( 'projekti_nimi' ) : '';
					$project_description       = function_exists( 'get_field' ) ? get_field( 'projekti_kirjeldus' ) : '';
					$project_popup_title       = function_exists( 'get_field' ) ? get_field( 'projekti_popup_pealkiri' ) : '';
					$project_popup_description = function_exists( 'get_field' ) ? get_field( 'projekti_popup_kirjeldus' ) : '';
					$project_website_url       = function_exists( 'get_field' ) ? get_field( 'projekti_popup_url' ) : '';
					$project_cta_text          = function_exists( 'get_field' ) ? get_field( 'projekti_popup_cta_tekst' ) : '';
					$project_modal_description = $project_popup_description ? $project_popup_description : $project_description;
					$project_modal_description = $project_modal_description ? $project_modal_description : get_the_content( null, false, get_the_ID() );
					$project_modal_description = $project_modal_description ? $project_modal_description : get_the_excerpt();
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
					$project_modal_name = $project_popup_title ? $project_popup_title : $project_name;
					$project_type = ! empty( $category_names ) ? $category_names[0] : __( 'Projekt', 'nimini-custom' );
					$project_permalink = get_permalink();
					$project_modal_id  = 'nimini-project-modal-template-' . get_the_ID();
					$project_slug      = sanitize_title( get_post_field( 'post_name', get_the_ID() ) );
					$project_slug      = $project_slug ? $project_slug : (string) get_the_ID();
					$project_website_url = $project_website_url ? esc_url_raw( $project_website_url ) : '';
					$project_cta_text  = $project_cta_text ? $project_cta_text : __( 'Vaata kodulehte', 'nimini-custom' );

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
					$fullpage_img = function_exists( 'get_field' ) ? get_field( 'projekti_fullpage_screenshot' ) : null;
					$modal_image = ! empty( $fullpage_img ) ? $fullpage_img : $desktop_img;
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
										<a href="<?php echo esc_url( $project_permalink ); ?>" class="nimini-project-card-cta nimini-project-card-cta--card" data-nimini-project-modal-trigger data-modal-template="<?php echo esc_attr( $project_modal_id ); ?>" data-project-slug="<?php echo esc_attr( $project_slug ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Vaata lähemalt: %s', 'nimini-custom' ), $project_name ) ); ?>">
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
														<img src="<?php echo esc_url( $mobile_img['url'] ); ?>" alt="<?php echo esc_attr( $mobile_img['alt'] ?: sprintf( __( '%s mobile', 'nimini-custom' ), $project_name ) ); ?>" loading="lazy" decoding="async">
													</div>
												</div>
											<?php endif; ?>

											<?php if ( $desktop_img ) : ?>
												<div class="nimini-mockup-desktop">
													<a href="<?php echo esc_url( $project_permalink ); ?>" class="nimini-project-card-cta" data-nimini-project-modal-trigger data-modal-template="<?php echo esc_attr( $project_modal_id ); ?>" data-project-slug="<?php echo esc_attr( $project_slug ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Vaata lähemalt: %s', 'nimini-custom' ), $project_name ) ); ?>">
														<?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?>
														<span aria-hidden="true">→</span>
													</a>
													<div class="nimini-mockup-desktop-monitor">
														<div class="nimini-mockup-desktop-screen">
															<img src="<?php echo esc_url( $desktop_img['url'] ); ?>" alt="<?php echo esc_attr( $desktop_img['alt'] ?: sprintf( __( '%s desktop', 'nimini-custom' ), $project_name ) ); ?>" loading="lazy" decoding="async">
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
									<a href="<?php echo esc_url( $project_permalink ); ?>" class="transition-colors hover:text-primary">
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

								<a href="<?php echo esc_url( $project_permalink ); ?>" class="mt-10 inline-flex items-center gap-2 text-lg font-bold text-secondary transition-colors hover:text-primary" data-nimini-project-modal-trigger data-modal-template="<?php echo esc_attr( $project_modal_id ); ?>" data-project-slug="<?php echo esc_attr( $project_slug ); ?>">
									<?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?>
									<span aria-hidden="true">→</span>
								</a>
							</div>
						</article>
						<template id="<?php echo esc_attr( $project_modal_id ); ?>">
							<?php
							get_template_part(
								'template-parts/projects/project-modal-template',
								null,
								array(
									'project_id'          => get_the_ID(),
									'project_name'        => $project_modal_name,
									'project_description' => $project_modal_description,
									'category_names'      => $category_names,
									'modal_image'         => $modal_image,
									'project_url'         => $project_website_url,
									'project_cta_text'    => $project_cta_text,
								)
							);
							?>
						</template>

				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
			<?php if ( $project_query->max_num_pages > 1 ) : ?>
				<?php
				$pagination_big  = 999999999;
				$pagination_args = array();

				if ( $active_project_category ) {
					$pagination_args['project_category'] = $active_project_category;
				}

				$pagination_links = paginate_links(
					array(
						'base'      => str_replace( $pagination_big, '%#%', esc_url( remove_query_arg( array( 'project', 'project_category' ), get_pagenum_link( $pagination_big ) ) ) ),
						'format'    => '',
						'current'   => $paged,
						'total'     => $project_query->max_num_pages,
						'mid_size'  => 1,
						'end_size'  => 1,
						'prev_text' => esc_html__( 'Eelmine', 'nimini-custom' ),
						'next_text' => esc_html__( 'Järgmine', 'nimini-custom' ),
						'type'      => 'array',
						'add_args'  => $pagination_args,
					)
				);
				?>
				<?php if ( ! empty( $pagination_links ) ) : ?>
					<nav class="nimini-project-pagination" aria-label="<?php esc_attr_e( 'Projects pagination', 'nimini-custom' ); ?>">
						<?php foreach ( $pagination_links as $pagination_link ) : ?>
							<?php echo wp_kses_post( $pagination_link ); ?>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			<?php endif; ?>
			<dialog class="nimini-project-modal" data-nimini-project-modal aria-label="<?php esc_attr_e( 'Project details', 'nimini-custom' ); ?>">
				<div class="nimini-project-modal__frame">
					<button type="button" class="nimini-project-modal__close" data-nimini-project-modal-close aria-label="<?php esc_attr_e( 'Close project popup', 'nimini-custom' ); ?>">
						<span aria-hidden="true">&times;</span>
					</button>
					<div data-nimini-project-modal-content></div>
				</div>
			</dialog>
		<?php else : ?>
			<p class="text-center text-xl text-must dark:text-background">
				<?php esc_html_e( 'Projekte ei leitud.', 'nimini-custom' ); ?>
			</p>
		<?php endif; ?>
	</section>
</main>

<?php get_footer(); ?>
