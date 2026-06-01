<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<?php
$footer_cta_intro     = nimini_custom_translate_theme_mod( 'nimini_footer_cta_intro', __( 'Soovid meiega koostööd teha?', 'nimini-custom' ), 'Footer CTA - Intro text' );
$footer_cta_link_text = nimini_custom_translate_theme_mod( 'nimini_footer_cta_link_text', __( 'Võta meiega ühendust ja Sa ei kahetse!', 'nimini-custom' ), 'Footer CTA - Link text' );
$footer_cta_link_url  = nimini_custom_translate_theme_mod( 'nimini_footer_cta_link_url', '#', 'Footer CTA - Link URL' );
$footer_cta_link_url  = $footer_cta_link_url ? $footer_cta_link_url : '#';

$footer_logo_light = get_theme_mod( 'nimini_footer_logo_light', get_template_directory_uri() . '/images/Nim-logo.svg' );
$footer_logo_dark  = get_theme_mod( 'nimini_footer_logo_dark', get_template_directory_uri() . '/images/Nim-logo-must.svg' );
$footer_logo_alt   = nimini_custom_translate_theme_mod( 'nimini_footer_logo_alt', __( 'Nimini', 'nimini-custom' ), 'Footer Logo - Alt text' );
$footer_logo_url   = nimini_custom_translate_theme_mod( 'nimini_footer_logo_url', home_url( '/' ), 'Footer Logo - URL' );
$footer_logo_url   = $footer_logo_url ? $footer_logo_url : home_url( '/' );
$footer_tagline    = nimini_custom_translate_theme_mod( 'nimini_footer_tagline', __( "Teeme Sinu äri\nnähtavaks!", 'nimini-custom' ), 'Footer Tagline' );

$footer_contact_heading = nimini_custom_translate_theme_mod( 'nimini_footer_contact_heading', __( 'Võta ühendust!', 'nimini-custom' ), 'Footer Contact - Heading' );
$footer_contact_phone   = nimini_custom_translate_theme_mod( 'nimini_footer_contact_phone', '5342276', 'Footer Contact - Phone' );
$footer_contact_email   = nimini_custom_translate_theme_mod( 'nimini_footer_contact_email', 'info@nimini.ee', 'Footer Contact - Email' );
$footer_contact_tel     = preg_replace( '/[^0-9+]/', '', $footer_contact_phone );

$footer_company_name    = nimini_custom_translate_theme_mod( 'nimini_footer_company_name', __( 'Nimini OÜ', 'nimini-custom' ), 'Footer Company - Name' );
$footer_company_address = nimini_custom_translate_theme_mod( 'nimini_footer_company_address', __( 'Virvatule 4, Harjumaa, Eesti', 'nimini-custom' ), 'Footer Company - Address' );

$footer_partner_logo_light = get_theme_mod( 'nimini_footer_partner_logo_light', get_template_directory_uri() . '/images/veebimajutus-helee.svg' );
$footer_partner_logo_dark  = get_theme_mod( 'nimini_footer_partner_logo_dark', get_template_directory_uri() . '/images/veebimajutus-tume.svg' );
$footer_partner_alt        = nimini_custom_translate_theme_mod( 'nimini_footer_partner_alt', __( 'Veebimajutus', 'nimini-custom' ), 'Footer Partner - Alt text' );
$footer_partner_url        = nimini_custom_translate_theme_mod( 'nimini_footer_partner_url', home_url( '/' ), 'Footer Partner - URL' );
$footer_partner_url        = $footer_partner_url ? $footer_partner_url : home_url( '/' );

$newsletter_heading     = nimini_custom_translate_theme_mod( 'nimini_footer_newsletter_heading', __( 'Liitu uudiskirjaga!', 'nimini-custom' ), 'Footer Newsletter - Heading' );
$newsletter_action_url  = nimini_custom_translate_theme_mod( 'nimini_footer_newsletter_action_url', '', 'Footer Newsletter - MailerLite action URL' );
$newsletter_placeholder = nimini_custom_translate_theme_mod( 'nimini_footer_newsletter_placeholder', __( 'Sinu e-mail', 'nimini-custom' ), 'Footer Newsletter - Placeholder' );
$newsletter_button_text = nimini_custom_translate_theme_mod( 'nimini_footer_newsletter_button_text', __( 'Liitu', 'nimini-custom' ), 'Footer Newsletter - Button text' );
$footer_legal_text      = nimini_custom_translate_theme_mod( 'nimini_footer_legal_text', __( 'Kõik õigused kaitstud © {year} NIMINI | NIMINI OÜ', 'nimini-custom' ), 'Footer Legal - Text' );
$footer_legal_text      = str_replace( '{year}', date_i18n( 'Y' ), $footer_legal_text );

$footer_client_logos = array();
$footer_client_logos_heading = nimini_custom_translate_theme_mod( 'nimini_footer_client_logos_heading', __( 'Meie koostööpartnerid', 'nimini-custom' ), 'Footer Client Logos - Heading' );

for ( $footer_logo_index = 1; $footer_logo_index <= 10; $footer_logo_index++ ) {
	$client_logo_image = get_theme_mod( 'nimini_footer_client_logo_' . $footer_logo_index . '_image', '' );
	$client_logo_label = nimini_custom_translate_theme_mod( 'nimini_footer_client_logo_' . $footer_logo_index . '_label', '', 'Footer Client Logo ' . $footer_logo_index . ' - Label' );
	$client_logo_url   = nimini_custom_translate_theme_mod( 'nimini_footer_client_logo_' . $footer_logo_index . '_url', '', 'Footer Client Logo ' . $footer_logo_index . ' - URL' );

	if ( ! $client_logo_image ) {
		continue;
	}

	$footer_client_logos[] = array(
		'image' => $client_logo_image,
		'label' => $client_logo_label ? $client_logo_label : sprintf( __( 'Client logo %d', 'nimini-custom' ), $footer_logo_index ),
		'url'   => $client_logo_url,
	);
}
?>

<footer class="bg-secondary" id="colophon">
	<div class="nimini-footer-wrap mx-auto max-w-[1800px] px-6 sm:px-10 lg:px-16 xl:px-24">
		<?php if ( ! empty( $footer_client_logos ) ) : ?>
			<section class="nimini-footer-client-logos" aria-label="<?php esc_attr_e( 'Clients we have worked with', 'nimini-custom' ); ?>">
				<?php if ( $footer_client_logos_heading ) : ?>
					<h2 class="nimini-footer-client-logos-heading">
						<?php echo esc_html( $footer_client_logos_heading ); ?>
					</h2>
				<?php endif; ?>
				<div class="nimini-footer-logo-slider" data-nimini-logo-slider>
					<div class="nimini-footer-logo-slider-track" data-nimini-logo-slider-track>
						<?php foreach ( $footer_client_logos as $client_logo ) : ?>
							<?php if ( $client_logo['url'] ) : ?>
								<a href="<?php echo esc_url( $client_logo['url'] ); ?>" class="nimini-footer-client-logo" target="_blank" rel="noopener noreferrer">
									<img src="<?php echo esc_url( $client_logo['image'] ); ?>" alt="<?php echo esc_attr( $client_logo['label'] ); ?>" loading="lazy" decoding="async">
								</a>
							<?php else : ?>
								<span class="nimini-footer-client-logo">
									<img src="<?php echo esc_url( $client_logo['image'] ); ?>" alt="<?php echo esc_attr( $client_logo['label'] ); ?>" loading="lazy" decoding="async">
								</span>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<div class="py-10 md:py-14">
			<h2 class="nimini-footer-cta-heading text-valge text-semibold text-xl md:text-2xl lg:text-5xl dark:text-must">
				<?php echo esc_html( $footer_cta_intro ); ?>
				<?php if ( $footer_cta_link_text ) : ?>
					<a href="<?php echo esc_url( $footer_cta_link_url ); ?>"><span class="underline decoration-2 underline-offset-8"><?php echo esc_html( $footer_cta_link_text ); ?></span></a>
				<?php endif; ?>
			</h2>
		</div>
		<div class="border-bottom border-2 rounded-sm border-background dark:border-must"></div>

		<div class="nimini-footer-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 text-background py-10 md:py-12 dark:text-must">
			<div>
				<?php if ( $footer_logo_light ) : ?>
					<a href="<?php echo esc_url( $footer_logo_url ); ?>" class="nimini-footer-logo-link flex items-center w-[210px] max-w-full dark:hidden">
						<img src="<?php echo esc_url( $footer_logo_light ); ?>" alt="<?php echo esc_attr( $footer_logo_alt ); ?>" class="w-full">
					</a>
				<?php endif; ?>
				<?php if ( $footer_logo_dark ) : ?>
					<a href="<?php echo esc_url( $footer_logo_url ); ?>" class="nimini-footer-logo-link hidden w-[210px] max-w-full dark:block">
						<img src="<?php echo esc_url( $footer_logo_dark ); ?>" alt="<?php echo esc_attr( $footer_logo_alt ); ?>" class="w-full">
					</a>
				<?php endif; ?>
				<h2 class="font-semibold text-background text-2xl py-6 dark:text-must">
					<?php echo nl2br( esc_html( $footer_tagline ) ); ?>
				</h2>
			</div>
			<div class="text-valge dark:text-must">
				<h2 class="font-bold text-xl"><?php echo esc_html( $footer_contact_heading ); ?></h2>
				<p>
					<?php if ( $footer_contact_phone ) : ?>
						<a href="<?php echo esc_url( $footer_contact_tel ? 'tel:' . $footer_contact_tel : '#' ); ?>"><?php echo esc_html( $footer_contact_phone ); ?></a><br>
					<?php endif; ?>
					<?php if ( $footer_contact_email ) : ?>
						<a href="<?php echo esc_url( 'mailto:' . sanitize_email( $footer_contact_email ) ); ?>"><?php echo esc_html( $footer_contact_email ); ?></a>
					<?php endif; ?>
				</p>
			</div>
			<?php if ( has_nav_menu( 'menu-2' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Footer Menu', 'nimini-custom' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-2',
							'menu_class'     => 'flex flex-col space-y-3 text-background dark:text-must',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>
			<div>
				<h2 class="font-bold text-xl"><?php echo esc_html( $footer_company_name ); ?></h2>
				<p><?php echo nl2br( esc_html( $footer_company_address ) ); ?></p>
			</div>
		</div>

		<div class="nimini-footer-bottom flex flex-col gap-8 text-background py-10 dark:text-must md:py-12 md:flex-row md:items-end md:justify-between">
			<div class="nimini-newsletter-block">
				<div class="nimini-newsletter-inner">
					<h2 class="nimini-newsletter-heading font-bold text-xl dark:text-must"><?php echo esc_html( $newsletter_heading ); ?></h2>
					<form
						class="nimini-newsletter-form"
						action="<?php echo esc_url( $newsletter_action_url ? $newsletter_action_url : '#' ); ?>"
						method="post"
						target="_blank"
					>
						<label class="sr-only" for="nimini-newsletter-email"><?php esc_html_e( 'E-mail', 'nimini-custom' ); ?></label>
						<div class="nimini-newsletter-fields">
							<input
								id="nimini-newsletter-email"
								name="fields[email]"
								type="email"
								placeholder="<?php echo esc_attr( $newsletter_placeholder ); ?>"
								autocomplete="email"
								required
							>
							<button class="nimini-newsletter-submit" type="submit" <?php disabled( ! $newsletter_action_url ); ?>>
								<?php echo esc_html( $newsletter_button_text ); ?>
							</button>
						</div>
						<input type="hidden" name="ml-submit" value="1">
						<input type="hidden" name="anticsrf" value="true">
					</form>
				</div>
			</div>
			<div>
				<?php if ( $footer_partner_logo_light ) : ?>
					<a href="<?php echo esc_url( $footer_partner_url ); ?>" class="nimini-footer-partner-link flex items-center w-[210px] max-w-full dark:hidden">
						<img src="<?php echo esc_url( $footer_partner_logo_light ); ?>" alt="<?php echo esc_attr( $footer_partner_alt ); ?>" class="w-full">
					</a>
				<?php endif; ?>
				<?php if ( $footer_partner_logo_dark ) : ?>
					<a href="<?php echo esc_url( $footer_partner_url ); ?>" class="nimini-footer-partner-link hidden w-[210px] max-w-full dark:flex">
						<img src="<?php echo esc_url( $footer_partner_logo_dark ); ?>" alt="<?php echo esc_attr( $footer_partner_alt ); ?>" class="w-full">
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="nimini-footer-legal">
			<p><?php echo esc_html( $footer_legal_text ); ?></p>
		</div>
	</div>
</footer><!-- #colophon -->
