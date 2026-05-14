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

$screen_image = function_exists( 'get_field' ) ? get_field( 'nimini_home_laptop_screen', 'option' ) : '';
$screen_url   = nimini_custom_home_image_url( $screen_image, get_template_directory_uri() . '/images/nimini-screenshot.png' );
$model_path   = get_template_directory() . '/images/models/macbook_pro_m3_16_inch_2024.glb';
$model_url    = file_exists( $model_path ) ? get_template_directory_uri() . '/images/models/macbook_pro_m3_16_inch_2024.glb' : '';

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

$testimonials = function_exists( 'get_field' ) ? get_field( 'nimini_home_testimonials', 'option' ) : array();

if ( empty( $testimonials ) || ! is_array( $testimonials ) ) {
	$testimonials = array(
		array(
			'name'  => __( 'Tiiu Vilbrant', 'nimini-custom' ),
			'quote' => __( 'Meil on äärmiselt hea meel, et alustasime koostööd Niminiga. Meie tööd ristusid Eesti Turismis ja Recifirmade Liidu projektides ning igal hetkel oli tulemus täpne, läbimõeldud ja soe.', 'nimini-custom' ),
			'image' => get_template_directory_uri() . '/images/Meist_inimene.png',
		),
		array(
			'name'  => __( 'Merike Kadar', 'nimini-custom' ),
			'quote' => __( 'Nimini mõtleb kaasa, küsib õigeid küsimusi ja aitab ideed päriselt toimivaks digikogemuseks vormida.', 'nimini-custom' ),
			'image' => get_template_directory_uri() . '/images/vaike-pilt.png',
		),
	);
}

get_header();
?>

<main class="nimini-home bg-background text-must dark:bg-must dark:text-background">
	<section class="nimini-home-hero relative overflow-hidden bg-secondary">
		<div class="relative z-10 mx-auto grid min-h-[640px] max-w-[1900px] items-center gap-10 px-6 pb-28 pt-16 sm:px-10 md:min-h-[760px] lg:grid-cols-[0.86fr_1.14fr] lg:px-16 lg:pb-36 lg:pt-12 xl:px-24">
			<div class="max-w-4xl">
				<h1 class="text-4xl font-black uppercase leading-tight tracking-normal text-background sm:text-5xl lg:text-5xl xl:text-6xl">
					<span class="nimini-hero-prefix"><?php echo esc_html( $hero_prefix ); ?></span>
					<span
						class="nimini-typed-word text-primary"
						data-nimini-typing
						data-words="<?php echo esc_attr( wp_json_encode( array_values( $typing_words ) ) ); ?>"
					><?php echo esc_html( $typing_words[0] ); ?></span>
				</h1>
			</div>

			<div class="relative min-h-[420px] lg:-ml-12 lg:-mr-16 lg:min-h-[680px] xl:-ml-16 xl:-mr-24 xl:min-h-[760px]">
				<div
					id="nimini-home-laptop"
					class="absolute inset-0"
					data-model-url="<?php echo esc_url( $model_url ); ?>"
					data-screen-url="<?php echo esc_url( $screen_url ); ?>"
					aria-label="<?php esc_attr_e( 'Nimini portfolio laptop preview', 'nimini-custom' ); ?>"
				></div>
				<img class="pointer-events-none absolute left-1/2 top-1/2 hidden max-w-[72%] -translate-x-1/2 -translate-y-1/2 rounded-xl shadow-2xl" src="<?php echo esc_url( $screen_url ); ?>" alt="">
			</div>
		</div>

		<div class="absolute bottom-[-1px] left-0 z-0 w-full text-background" aria-hidden="true">
			<svg class="block h-[110px] w-full md:h-[160px]" viewBox="0 0 1440 220" preserveAspectRatio="none" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
				<path d="M0 124c76 18 151-46 231-82 84-38 172-7 277 34 109 42 230 86 395 46 111-27 198-67 310-34 97 29 145 78 227 44v88H0V124Z"/>
			</svg>
		</div>
	</section>

	<section class="py-16 md:py-24">
		<div class="mx-auto max-w-[1800px] px-6 sm:px-10 lg:px-16 xl:px-24">
			<h2 class="text-center text-3xl font-black uppercase text-secondary md:text-5xl">
				<?php echo esc_html( $projects_heading ); ?>
			</h2>
		</div>

		<div class="nimini-carousel mt-8 md:mt-12" data-nimini-carousel>
			<div class="nimini-carousel-track nimini-project-slider px-6 sm:px-10 lg:px-16 xl:px-24">
				<?php foreach ( $project_ids as $project_id ) : ?>
					<?php
					$project_id = nimini_custom_translate_post_id( $project_id );

					if ( ! $project_id ) {
						continue;
					}

					$project_title = function_exists( 'get_field' ) ? get_field( 'projekti_nimi', $project_id ) : '';
					$project_title = $project_title ? $project_title : get_the_title( $project_id );
					$project_text  = function_exists( 'get_field' ) ? get_field( 'projekti_kirjeldus', $project_id ) : '';
					$project_text  = $project_text ? wp_trim_words( wp_strip_all_tags( $project_text ), 18, '...' ) : get_the_excerpt( $project_id );
					?>
					<article class="nimini-project-slide shrink-0 rounded-3xl bg-secondary p-8 text-background shadow-xl">
						<a href="<?php echo esc_url( get_permalink( $project_id ) ); ?>" class="block">
							<h3 class="text-lg font-black uppercase"><?php echo esc_html( $project_title ); ?></h3>
							<p class="mt-3 min-h-[3rem] max-w-xl text-sm font-light leading-relaxed">
								<?php echo esc_html( $project_text ); ?>
							</p>
							<?php if ( has_post_thumbnail( $project_id ) ) : ?>
								<?php echo get_the_post_thumbnail( $project_id, 'large', array( 'class' => 'mt-6 h-56 w-full rounded-md object-cover object-top md:h-72' ) ); ?>
							<?php else : ?>
								<div class="mt-6 grid h-56 place-items-center rounded-md border border-background/40 text-3xl font-black uppercase md:h-72">
									<?php echo esc_html( $project_title ); ?>
								</div>
							<?php endif; ?>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="py-10 md:py-20">
		<div class="mx-auto max-w-[1500px] px-6 sm:px-10 lg:px-16">
			<h2 class="text-center text-3xl font-black uppercase text-secondary md:text-5xl">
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
								<div class="nimini-service-icon-wrap">
									<img src="<?php echo esc_url( $service_image ); ?>" alt="" class="h-full w-full object-contain">
								</div>
							</div>
							<div>
								<p class="text-base font-light leading-relaxed text-must dark:text-background md:text-lg">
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

	<section class="nimini-testimonials relative mt-8 overflow-hidden bg-secondary pb-24 pt-36 text-background md:pb-32 md:pt-44">
		<div class="absolute left-0 top-[-1px] w-full text-background" aria-hidden="true">
			<svg class="block h-[110px] w-full md:h-[150px]" viewBox="0 0 1440 220" preserveAspectRatio="none" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
				<path d="M0 28c85-48 151 21 229 45 108 33 263-10 428-42 123-24 203 5 299 39 92 32 162 48 247 5 112-57 164-74 237-22V0H0v28Z"/>
			</svg>
		</div>

		<div class="relative mx-auto max-w-[1500px] px-6 sm:px-10 lg:px-16">
			<h2 class="text-center text-3xl font-black uppercase md:text-5xl">
				<?php echo esc_html( $testimonials_heading ); ?>
			</h2>

			<div class="mt-16 grid gap-16 md:grid-cols-2 md:gap-24">
				<?php foreach ( $testimonials as $testimonial_index => $testimonial ) : ?>
					<?php
					$testimonial_name = ! empty( $testimonial['name'] ) ? nimini_custom_translate_home_string( $testimonial['name'], 'Testimonial name ' . ( $testimonial_index + 1 ) ) : '';
					$testimonial_quote = ! empty( $testimonial['quote'] ) ? nimini_custom_translate_home_string( $testimonial['quote'], 'Testimonial quote ' . ( $testimonial_index + 1 ) ) : '';
					$testimonial_image = ! empty( $testimonial['image'] ) ? nimini_custom_home_image_url( $testimonial['image'] ) : get_template_directory_uri() . '/images/Meist_inimene.png';
					?>
					<article class="nimini-testimonial-card mx-auto max-w-xl text-center">
						<?php if ( $testimonial_image ) : ?>
							<img src="<?php echo esc_url( $testimonial_image ); ?>" alt="<?php echo esc_attr( $testimonial_name ); ?>" class="nimini-testimonial-image mx-auto h-64 w-64 object-cover grayscale">
						<?php endif; ?>
						<h3 class="mt-8 text-lg font-black uppercase"><?php echo esc_html( $testimonial_name ); ?></h3>
						<p class="mt-6 text-base font-light leading-relaxed">
							<?php echo esc_html( $testimonial_quote ); ?>
						</p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
