<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<?php
$nimini_header_languages       = function_exists( 'nimini_custom_get_wpml_languages' ) ? nimini_custom_get_wpml_languages() : array();
$nimini_header_active_language = array();

if ( $nimini_header_languages ) {
	foreach ( $nimini_header_languages as $nimini_header_language ) {
		if ( ! empty( $nimini_header_language['active'] ) ) {
			$nimini_header_active_language = $nimini_header_language;
			break;
		}
	}

	if ( ! $nimini_header_active_language ) {
		$nimini_header_active_language = reset( $nimini_header_languages );
	}
}

$nimini_header_active_language_code = $nimini_header_active_language ? nimini_custom_language_code( $nimini_header_active_language ) : 'ET';
?>

<header id="masthead" class="sticky top-0 z-50 bg-background/95 backdrop-blur dark:bg-must/95">

	<nav id="site-navigation" class="mx-auto flex max-w-[1800px] flex-row items-center justify-between gap-8 px-6 py-6 sm:px-10 lg:px-16 xl:px-24" aria-label="<?php esc_attr_e( 'Main Navigation', 'nimini-custom' ); ?>">
		<div class="nimini-logo flex items-center">
			<?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" aria-label="<?php esc_attr_e( 'Nimini home', 'nimini-custom' ); ?>">
					<img class="custom-logo" src="<?php echo esc_url( get_template_directory_uri() . '/images/Nim-logo-purple.svg' ); ?>" alt="Nimini">
				</a>
			<?php endif; ?>
		</div>

		<div class="hidden flex-1 items-center justify-end gap-8 lg:flex">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-1',
					'menu_id'        => 'nimini-menu-items',
					'container_class' => 'menu-block',
					'menu_class'     => 'nimini-primary-menu flex flex-row items-center gap-8 text-lg font-normal text-must dark:text-background xl:text-xl',
					'fallback_cb'    => false,
				)
			);
			?>
		</div>

		<div class="flex flex-row items-center gap-3 sm:gap-5">
			<details class="nimini-mobile-menu relative lg:hidden">
				<summary class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border-2 border-primary text-primary transition-colors hover:bg-primary hover:text-background focus:outline-none dark:text-background">
					<span class="sr-only"><?php esc_html_e( 'Open menu', 'nimini-custom' ); ?></span>
					<svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
					</svg>
				</summary>
				<div class="nimini-mobile-menu-panel bg-background dark:bg-must">
					<div class="nimini-mobile-menu-shell">
						<div class="nimini-mobile-menu-bar">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nimini-mobile-menu-logo-link" aria-label="<?php esc_attr_e( 'Nimini home', 'nimini-custom' ); ?>">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/images/Nim-logo-purple.svg' ); ?>" alt="<?php esc_attr_e( 'Nimini', 'nimini-custom' ); ?>">
							</a>
							<div class="nimini-mobile-menu-actions">
								<button type="button" class="nimini-mobile-menu-close" data-mobile-menu-close>
									<?php esc_html_e( 'Sulge', 'nimini-custom' ); ?>
								</button>
								<button type="button" class="nimini-mobile-theme-toggle" onclick="toggleDarkMode()" data-dark-mode-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'nimini-custom' ); ?>">
									<span class="nimini-mobile-theme-toggle-icon" data-dark-mode-sun aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/>
											<path d="M12 2v2M12 20v2M4 12H2M22 12h-2M5 5l1.5 1.5M17.5 17.5 19 19M19 5l-1.5 1.5M6.5 17.5 5 19" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
										</svg>
									</span>
									<span class="nimini-mobile-theme-toggle-icon hidden" data-dark-mode-moon aria-hidden="true">
										<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M20 15.2A8.4 8.4 0 0 1 8.8 4a8 8 0 1 0 11.2 11.2Z" stroke="currentColor" stroke-linejoin="round" stroke-width="2"/>
										</svg>
									</span>
								</button>
							</div>
						</div>

						<div class="nimini-mobile-menu-body">
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'menu-1',
									'menu_id'        => 'nimini-mobile-menu-items',
									'container_class' => '',
									'menu_class'     => 'flex flex-col gap-4 text-lg font-normal text-must dark:text-background',
									'fallback_cb'    => false,
								)
							);
							?>
							<a href="#colophon" class="nimini-mobile-menu-contact">
								<?php esc_html_e( 'Võta ühendust!', 'nimini-custom' ); ?>
							</a>
						</div>
					</div>
				</div>
			</details>
			<a href="#colophon" class="hidden h-12 items-center rounded-full bg-primary px-8 text-lg font-normal text-background transition-colors hover:bg-must focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-4 lg:inline-flex xl:px-12">
				<?php esc_html_e( 'Võta ühendust!', 'nimini-custom' ); ?>
			</a>
			<button id="darkModeToggle" type="button" onclick="toggleDarkMode()" data-dark-mode-toggle class="relative hidden h-12 w-24 rounded-full border-2 border-primary bg-background p-1 transition-colors focus:outline-none md:inline-flex dark:bg-primary" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'nimini-custom' ); ?>" aria-pressed="false">
				<span id="toggleSwitch" data-dark-mode-switch class="flex h-9 w-9 translate-x-0 items-center justify-center rounded-full bg-primary text-background transition-transform duration-300 dark:bg-background dark:text-primary">
					<svg id="sunIcon" data-dark-mode-sun class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
						<circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/>
						<path d="M12 2v2M12 20v2M4 12H2M22 12h-2M5 5l1.5 1.5M17.5 17.5 19 19M19 5l-1.5 1.5M6.5 17.5 5 19" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
					</svg>
					<svg id="moonIcon" data-dark-mode-moon class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 15.2A8.4 8.4 0 0 1 8.8 4a8 8 0 1 0 11.2 11.2Z" stroke="currentColor" stroke-linejoin="round" stroke-width="2"/>
					</svg>
				</span>
			</button>
			<?php if ( $nimini_header_languages ) : ?>
				<details class="nimini-language-switcher hidden text-lg font-normal text-must dark:text-background md:inline-flex">
					<summary class="nimini-language-switcher-current" aria-label="<?php esc_attr_e( 'Change language', 'nimini-custom' ); ?>">
						<span><?php echo esc_html( $nimini_header_active_language_code ); ?></span>
						<svg class="h-4 w-4" viewBox="0 0 20 20" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="m5 7 5 5 5-5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
						</svg>
					</summary>
					<?php if ( count( $nimini_header_languages ) > 1 ) : ?>
						<ul class="nimini-language-switcher-menu" aria-label="<?php esc_attr_e( 'Available languages', 'nimini-custom' ); ?>">
							<?php foreach ( $nimini_header_languages as $nimini_header_language ) : ?>
								<?php
								$nimini_language_code = nimini_custom_language_code( $nimini_header_language );
								$nimini_language_name = ! empty( $nimini_header_language['native_name'] ) ? $nimini_header_language['native_name'] : $nimini_language_code;
								?>
								<li>
									<?php if ( ! empty( $nimini_header_language['active'] ) ) : ?>
										<span class="nimini-language-switcher-option is-active" aria-current="true">
											<?php echo esc_html( $nimini_language_code ); ?>
											<span class="sr-only"><?php echo esc_html( $nimini_language_name ); ?></span>
										</span>
									<?php else : ?>
										<a class="nimini-language-switcher-option" href="<?php echo esc_url( $nimini_header_language['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Switch language to %s', 'nimini-custom' ), $nimini_language_name ) ); ?>">
											<?php echo esc_html( $nimini_language_code ); ?>
											<span class="sr-only"><?php echo esc_html( $nimini_language_name ); ?></span>
										</a>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</details>
			<?php else : ?>
				<span class="nimini-language-switcher nimini-language-switcher--fallback hidden text-lg font-normal text-must dark:text-background md:inline-flex">
					<span class="nimini-language-switcher-current">
						<span><?php echo esc_html( $nimini_header_active_language_code ); ?></span>
						<svg class="h-4 w-4" viewBox="0 0 20 20" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="m5 7 5 5 5-5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
						</svg>
					</span>
				</span>
			<?php endif; ?>
		</div>
	</nav><!-- #site-navigation -->

</header><!-- #masthead -->
