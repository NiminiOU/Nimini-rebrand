<?php
/*
Template Name: Front Page
*/

defined( 'ABSPATH' ) || exit;

$default_words = array(
	__( 'Kodulehti', 'nimini-custom' ),
	__( 'E-poode', 'nimini-custom' ),
	__( 'strateegiat', 'nimini-custom' ),
	__( 'Turundust', 'nimini-custom' ),
	__( 'Brändi kujundust', 'nimini-custom' ),
	__( 'Veebilehe disaini', 'nimini-custom' ),
	__( 'Kodulehe haldust', 'nimini-custom' ),
);

$word_rows    = function_exists( 'get_field' ) ? get_field( 'nimini_home_hero_words', 'option' ) : array();
$typing_words = array();

if ( is_array( $word_rows ) ) {
	foreach ( $word_rows as $word_index => $word_row ) {
		if ( ! empty( $word_row['word'] ) ) {
			$typing_words[] = nimini_custom_translate_home_string( $word_row['word'], 'Hero word ' . ( $word_index + 1 ) );
		}
	}
}

$typing_words = $typing_words ? $typing_words : $default_words;

$hero_prefix = nimini_custom_home_option_text( 'nimini_home_hero_prefix', __( 'Me teeme', 'nimini-custom' ) );

$screen_image        = function_exists( 'get_field' ) ? get_field( 'nimini_home_laptop_screen', 'option' ) : '';
$default_screen_url  = nimini_custom_asset_url( 'assets/images/nimini-screenshot.png', 'images/nimini-screenshot.png' );
$screen_url          = nimini_custom_home_image_url( $screen_image, $default_screen_url );
$model_url           = nimini_custom_asset_url( 'assets/models/macbook_pro_m3_16_inch_2024.glb', 'images/models/macbook_pro_m3_16_inch_2024.glb' );

$projects_heading = nimini_custom_home_option_text( 'nimini_home_projects_heading', __( 'Meie tehtud tööd', 'nimini-custom' ) );
$services_heading = nimini_custom_home_option_text( 'nimini_home_services_heading', __( 'Teenused', 'nimini-custom' ) );
$testimonials_heading = nimini_custom_home_option_text( 'nimini_home_testimonials_heading', __( 'Kliendid räägivad', 'nimini-custom' ) );

$project_ids = function_exists( 'get_field' ) ? get_field( 'nimini_home_projects', 'option' ) : array();
$project_ids = is_array( $project_ids ) ? array_map( 'nimini_custom_translate_post_id', $project_ids ) : array();

if ( empty( $project_ids ) ) {
	$project_query = new WP_Query(
		array(
			'post_type'      => 'projekt',
			'posts_per_page' => 8,
			'post_status'    => 'publish',
			'meta_query'     => array(
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'EXISTS',
				),
			),
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);
	$project_ids = $project_query->posts;
}

$service_ids = function_exists( 'get_field' ) ? get_field( 'nimini_home_services', 'option' ) : array();
$service_ids = is_array( $service_ids ) ? array_map( 'nimini_custom_translate_post_id', $service_ids ) : array();

if ( empty( $service_ids ) ) {
	$service_query = new WP_Query(
		array(
			'post_type'      => 'teenus',
			'posts_per_page' => 6,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);
	$service_ids = $service_query->posts;
}

$testimonials = array();

$klient_query = new WP_Query( array(
	'post_type'      => 'klient',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
) );

if ( $klient_query->have_posts() ) {
	while ( $klient_query->have_posts() ) {
		$klient_query->the_post();
		$testimonials[] = array(
			'name'  => get_the_title(),
			'quote' => function_exists( 'get_field' ) ? (string) get_field( 'kliendi_tsitaat' ) : '',
			'image' => has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : '',
		);
	}
	wp_reset_postdata();
}

if ( empty( $testimonials ) ) {
	$option_testimonials = function_exists( 'get_field' ) ? get_field( 'nimini_home_testimonials', 'option' ) : array();
	if ( is_array( $option_testimonials ) ) {
		$testimonials = $option_testimonials;
	}
}

get_header();
?>

<main class="nimini-home bg-background text-must dark:bg-must dark:text-background">
	<section class="nimini-home-hero relative overflow-visible bg-secondary">
		<div class="nimini-home-hero-inner relative z-10 mx-auto grid max-w-[1800px] items-center gap-10 px-6 pb-28 pt-6 sm:px-10 md:pt-8 lg:grid-cols-[0.65fr_1.35fr] lg:px-16 lg:pb-36 lg:pt-4 xl:px-24">
				<div class="nimini-home-hero-copy max-w-[425px] lg:self-center">
				<h1 class="text-4xl font-black uppercase leading-tight tracking-normal text-background dark:text-must sm:text-5xl lg:min-h-[180px] lg:text-5xl xl:min-h-[225px] xl:text-6xl">
					<span class="nimini-hero-prefix"><?php echo esc_html( $hero_prefix ); ?></span>
					<span
						class="nimini-typed-word text-primary"
						data-nimini-typing
						data-words="<?php echo esc_attr( wp_json_encode( array_values( $typing_words ) ) ); ?>"
					><?php echo esc_html( $typing_words[0] ); ?></span>
				</h1>
			</div>

			<div class="nimini-home-hero-model relative lg:-ml-12 lg:-mr-16 xl:-ml-16 xl:-mr-24">
				<div
					id="nimini-home-laptop"
					class="absolute inset-0"
					data-model-url="<?php echo esc_url( $model_url ); ?>"
					data-screen-url="<?php echo esc_url( $screen_url ); ?>"
					aria-label="<?php esc_attr_e( 'Nimini portfolio laptop preview', 'nimini-custom' ); ?>"
				></div>
			</div>
		</div>

		<div class="absolute bottom-[-1px] left-0 z-0 w-full text-background dark:text-must" aria-hidden="true">
			<svg class="block h-[110px] w-full md:h-[160px]" viewBox="0 0 1440 220" preserveAspectRatio="none" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
				<path d="M0 124c76 18 151-46 231-82 84-38 172-7 277 34 109 42 230 86 395 46 111-27 198-67 310-34 97 29 145 78 227 44v88H0V124Z"/>
			</svg>
		</div>
	</section>

	<section class="py-20 md:py-32">
		<div class="mx-auto max-w-[1800px] px-6 sm:px-10 lg:px-16 xl:px-24">
			<h2 class="text-center text-3xl font-bold text-secondary md:text-5xl">
				<?php echo esc_html( $projects_heading ); ?>
			</h2>
		</div>

		<div class="nimini-carousel mt-10 md:mt-14" data-nimini-carousel>
			<div class="nimini-carousel-track nimini-project-slider px-6 sm:px-10 lg:px-16 xl:px-24">
				<?php foreach ( $project_ids as $project_id ) : ?>
					<?php
					$project_id = nimini_custom_translate_post_id( $project_id );

					if ( ! $project_id ) {
						continue;
					}

					$project_title   = function_exists( 'get_field' ) ? get_field( 'projekti_nimi', $project_id ) : '';
					$project_title   = $project_title ? $project_title : get_the_title( $project_id );
					$project_text    = function_exists( 'get_field' ) ? get_field( 'projekti_kirjeldus', $project_id ) : '';
					$project_text    = $project_text ? wp_trim_words( wp_strip_all_tags( $project_text ), 18, '...' ) : get_the_excerpt( $project_id );
					$mobile_img      = function_exists( 'get_field' ) ? get_field( 'projekti_mobiil_screenshot', $project_id ) : null;
					$desktop_img     = function_exists( 'get_field' ) ? get_field( 'projekti_desktop_screenshot', $project_id ) : null;
					$has_mockup      = ! empty( $mobile_img ) || ! empty( $desktop_img );
					?>
				<article class="nimini-project-slide flex shrink-0 flex-col rounded-3xl bg-secondary p-8 text-background shadow-xl dark:text-must">
						<h3 class="text-lg font-black uppercase">
							<a href="<?php echo esc_url( get_permalink( $project_id ) ); ?>" class="hover:underline">
								<?php echo esc_html( $project_title ); ?>
							</a>
						</h3>
						<p class="mt-3 min-h-[3rem] max-w-xl text-sm font-light leading-relaxed">
							<?php echo esc_html( $project_text ); ?>
						</p>

						<?php if ( $has_mockup ) : ?>
							<div class="nimini-mockup-wrap<?php echo ( ! $mobile_img ) ? ' nimini-mockup-wrap--desktop-only' : ''; ?><?php echo ( ! $desktop_img ) ? ' nimini-mockup-wrap--phone-only' : ''; ?>">
								<?php if ( $mobile_img ) : ?>
									<div class="nimini-mockup-phone">
										<div class="nimini-mockup-phone-notch"></div>
										<div class="nimini-mockup-phone-screen">
											<img src="<?php echo esc_url( $mobile_img['url'] ); ?>" alt="<?php echo esc_attr( $mobile_img['alt'] ?: sprintf( __( '%s mobile', 'nimini-custom' ), $project_title ) ); ?>">
										</div>
									</div>
								<?php endif; ?>
								<?php if ( $desktop_img ) : ?>
									<div class="nimini-mockup-desktop">
										<div class="nimini-mockup-desktop-monitor">
											<div class="nimini-mockup-desktop-screen">
												<img src="<?php echo esc_url( $desktop_img['url'] ); ?>" alt="<?php echo esc_attr( $desktop_img['alt'] ?: sprintf( __( '%s desktop', 'nimini-custom' ), $project_title ) ); ?>">
											</div>
										</div>
										<div class="nimini-mockup-desktop-chin"></div>
										<div class="nimini-mockup-desktop-stand"></div>
										<div class="nimini-mockup-desktop-base"></div>
									</div>
								<?php endif; ?>
							</div>
						<?php elseif ( has_post_thumbnail( $project_id ) ) : ?>
							<?php echo get_the_post_thumbnail( $project_id, 'large', array( 'class' => 'mt-6 h-56 w-full rounded-md object-cover object-top md:h-72' ) ); ?>
						<?php else : ?>
							<div class="mt-6 grid h-56 place-items-center rounded-md border border-background/40 text-3xl font-black uppercase md:h-72">
								<?php echo esc_html( $project_title ); ?>
							</div>
						<?php endif; ?>

							<a href="<?php echo esc_url( get_permalink( $project_id ) ); ?>" class="nimini-home-project-link mt-6 inline-flex items-center gap-2 text-sm font-black text-background transition-colors hover:text-primary dark:text-must">
								<?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?> <span aria-hidden="true">→</span>
							</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="py-10 md:py-20">
		<div class="mx-auto max-w-[1500px] px-6 sm:px-10 lg:px-16">
			<h2 class="text-center text-3xl font-bold text-secondary md:text-5xl">
				<?php echo esc_html( $services_heading ); ?>
			</h2>

				<div class="nimini-carousel mt-12" data-nimini-carousel>
					<div class="nimini-carousel-track nimini-services-slider">
						<?php foreach ( $service_ids as $service_id ) : ?>
						<?php
						$service_id = nimini_custom_translate_post_id( $service_id );

						if ( ! $service_id ) {
							continue;
						}

						$service_name = function_exists( 'get_field' ) ? get_field( 'teenuse_nimi', $service_id ) : '';
						$service_name = $service_name ? $service_name : get_the_title( $service_id );
						$service_text = function_exists( 'get_field' ) ? get_field( 'teenuse_kirjeldus', $service_id ) : '';
						$service_text = $service_text ? $service_text : wp_strip_all_tags( get_post_field( 'post_content', $service_id ) );
						$service_price = function_exists( 'get_field' ) ? get_field( 'teenuse_hind', $service_id ) : '';
						$service_image = has_post_thumbnail( $service_id ) ? get_the_post_thumbnail_url( $service_id, 'large' ) : get_template_directory_uri() . '/images/svg/health.svg';
						?>
						<article class="nimini-service-slide grid shrink-0 items-center gap-10 md:grid-cols-2 md:gap-16">
							<div class="flex justify-center">
								<div class="nimini-service-art">
									<img src="<?php echo esc_url( get_template_directory_uri() . '/images/Vector.svg' ); ?>" class="nimini-service-art-vector nimini-service-art-vector--base" alt="">
									<img src="<?php echo esc_url( get_template_directory_uri() . '/images/Vector-2.svg' ); ?>" class="nimini-service-art-vector nimini-service-art-vector--offset" alt="">
									<img src="<?php echo esc_url( $service_image ); ?>" alt="<?php echo esc_attr( $service_name ); ?>" class="nimini-service-art-image">
								</div>
							</div>
								<div class="nimini-service-copy">
									<p class="nimini-service-description text-base font-light leading-relaxed text-must dark:text-background md:text-lg">
									<strong class="font-black text-secondary"><?php echo esc_html( $service_name ); ?></strong>
									<?php echo esc_html( wp_trim_words( wp_strip_all_tags( $service_text ), 62, '...' ) ); ?>
								</p>
								<?php if ( $service_price ) : ?>
									<p class="mt-6 text-2xl font-black text-secondary"><?php echo esc_html( $service_price ); ?></p>
								<?php endif; ?>
								<a href="<?php echo esc_url( get_permalink( $service_id ) ); ?>" class="mt-6 inline-flex items-center gap-2 text-lg font-black text-secondary transition-colors hover:text-primary">
									<?php esc_html_e( 'Vaata lähemalt', 'nimini-custom' ); ?>
									<span aria-hidden="true">-></span>
								</a>
							</div>
						</article>
						<?php endforeach; ?>
					</div>

					<div class="mt-10 flex justify-center gap-8">
					<button class="nimini-carousel-prev text-5xl text-secondary transition-colors hover:text-primary" type="button" aria-label="<?php esc_attr_e( 'Previous service', 'nimini-custom' ); ?>">‹</button>
					<button class="nimini-carousel-next text-5xl text-secondary transition-colors hover:text-primary" type="button" aria-label="<?php esc_attr_e( 'Next service', 'nimini-custom' ); ?>">›</button>
				</div>
			</div>
		</div>
	</section>

	<section class="nimini-testimonials relative mt-8 overflow-hidden bg-secondary pb-24 pt-36 text-background dark:text-must md:pb-32 md:pt-44">
		<div class="absolute left-0 top-[-1px] w-full text-background dark:text-must" aria-hidden="true">
			<svg class="block h-[110px] w-full md:h-[150px]" viewBox="0 0 1440 220" preserveAspectRatio="none" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
				<path d="M0 28c85-48 151 21 229 45 108 33 263-10 428-42 123-24 203 5 299 39 92 32 162 48 247 5 112-57 164-74 237-22V0H0v28Z"/>
			</svg>
		</div>

		<div class="relative mx-auto max-w-[1500px] px-6 sm:px-10 lg:px-16">
			<h2 class="text-center text-3xl font-bold md:text-5xl">
				<?php echo esc_html( $testimonials_heading ); ?>
			</h2>

			<div class="nimini-carousel mt-16" data-nimini-carousel data-nimini-autoplay="7000">
				<div class="nimini-carousel-track nimini-testimonials-slider">
					<?php foreach ( $testimonials as $testimonial_index => $testimonial ) : ?>
						<?php
						$testimonial_name = ! empty( $testimonial['name'] ) ? nimini_custom_translate_home_string( $testimonial['name'], 'Testimonial name ' . ( $testimonial_index + 1 ) ) : '';
						$testimonial_quote = ! empty( $testimonial['quote'] ) ? nimini_custom_translate_home_string( $testimonial['quote'], 'Testimonial quote ' . ( $testimonial_index + 1 ) ) : '';
						$testimonial_image = ! empty( $testimonial['image'] ) ? nimini_custom_home_image_url( $testimonial['image'] ) : get_template_directory_uri() . '/images/Meist_inimene.png';
						?>
						<article class="nimini-testimonial-slide nimini-testimonial-card text-center">
							<?php if ( $testimonial_image ) : ?>
								<img src="<?php echo esc_url( $testimonial_image ); ?>" alt="<?php echo esc_attr( $testimonial_name ); ?>" class="nimini-testimonial-image mx-auto h-64 w-64 object-cover">
							<?php endif; ?>
							<h3 class="mt-8 text-lg font-black uppercase"><?php echo esc_html( $testimonial_name ); ?></h3>
							<p class="mt-6 text-base font-light leading-relaxed">
								<?php echo esc_html( $testimonial_quote ); ?>
							</p>
						</article>
					<?php endforeach; ?>
				</div>

				<?php if ( count( $testimonials ) > 2 ) : ?>
					<div class="mt-10 flex justify-center gap-8">
						<button class="nimini-carousel-prev text-5xl text-background transition-colors hover:text-primary dark:text-must" type="button" aria-label="<?php esc_attr_e( 'Previous testimonial', 'nimini-custom' ); ?>">‹</button>
						<button class="nimini-carousel-next text-5xl text-background transition-colors hover:text-primary dark:text-must" type="button" aria-label="<?php esc_attr_e( 'Next testimonial', 'nimini-custom' ); ?>">›</button>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
