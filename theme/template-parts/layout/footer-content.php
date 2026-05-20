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

$newsletter_heading     = nimini_custom_translate_theme_mod( 'nimini_footer_newsletter_heading', __( 'Liitu uudiskirjaga!', 'nimini-custom' ), 'Footer Newsletter - Heading' );
$newsletter_action_url  = nimini_custom_translate_theme_mod( 'nimini_footer_newsletter_action_url', '', 'Footer Newsletter - MailerLite action URL' );
$newsletter_placeholder = nimini_custom_translate_theme_mod( 'nimini_footer_newsletter_placeholder', __( 'Sinu e-mail', 'nimini-custom' ), 'Footer Newsletter - Placeholder' );
$newsletter_button_text = nimini_custom_translate_theme_mod( 'nimini_footer_newsletter_button_text', __( 'Liitu', 'nimini-custom' ), 'Footer Newsletter - Button text' );
?>

<footer class="bg-secondary" id="colophon">
	<div class="nimini-footer-wrap mx-auto max-w-[1800px] px-6 sm:px-10 lg:px-16 xl:px-24">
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
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nimini-footer-logo-link flex items-center w-[210px] max-w-full dark:hidden">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/Nim-logo.svg' ); ?>" alt="<?php esc_attr_e( 'Nimini', 'nimini-custom' ); ?>" class="w-full">
				</a>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nimini-footer-logo-link hidden w-[210px] max-w-full dark:block">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/Nim-logo-must.svg' ); ?>" alt="<?php esc_attr_e( 'Nimini', 'nimini-custom' ); ?>" class="w-full">
				</a>
				<h2 class="font-semibold text-background text-2xl py-6 dark:text-must">
					<?php esc_html_e( 'Teeme Sinu äri', 'nimini-custom' ); ?><br>
					<?php esc_html_e( 'nähtavaks!', 'nimini-custom' ); ?>
				</h2>
			</div>
			<div class="text-valge dark:text-must">
				<h2 class="font-bold text-xl"><?php esc_html_e( 'Võta ühendust!', 'nimini-custom' ); ?></h2>
				<p>
					<a href="">5342276</a><br>
					<a href="">info@nimini.ee</a>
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
				<h2 class="font-bold text-xl"><?php esc_html_e( 'Nimini OÜ', 'nimini-custom' ); ?></h2>
				<p><?php esc_html_e( 'Virvatule 4, Harjumaa, Eesti', 'nimini-custom' ); ?></p>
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
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nimini-footer-partner-link flex items-center w-[210px] max-w-full dark:hidden">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/veebimajutus-helee.svg' ); ?>" alt="<?php esc_attr_e( 'Veebimajutus', 'nimini-custom' ); ?>" class="w-full">
				</a>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nimini-footer-partner-link hidden w-[210px] max-w-full dark:flex">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/veebimajutus-tume.svg' ); ?>" alt="<?php esc_attr_e( 'Veebimajutus', 'nimini-custom' ); ?>" class="w-full">
				</a>
			</div>
		</div>

		<div class="nimini-footer-legal">
			<p><?php echo esc_html( sprintf( __( 'Kõik õigused kaitstud © %s NIMINI | NIMINI OÜ', 'nimini-custom' ), date_i18n( 'Y' ) ) ); ?></p>
		</div>
	</div>
</footer><!-- #colophon -->
