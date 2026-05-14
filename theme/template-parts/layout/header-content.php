<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<header id="masthead" class="sticky top-0 z-50 bg-background/95 backdrop-blur dark:bg-must/95">

	<nav id="site-navigation" class="mx-auto flex max-w-[1800px] flex-row items-center justify-between gap-8 px-6 py-6 sm:px-10 lg:px-16 xl:px-24" aria-label="<?php esc_attr_e( 'Main Navigation', 'nimini-custom' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nimini-logo flex items-center" aria-label="<?php esc_attr_e( 'Nimini home', 'nimini-custom' ); ?>">
			<?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img class="h-12 w-auto sm:h-16" src="<?php echo esc_url( get_template_directory_uri() . '/images/Nim-logo.svg' ); ?>" alt="Nimini">
			<?php endif; ?>
		</a>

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
				<summary class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border-2 border-primary text-primary transition-colors hover:bg-primary hover:text-background focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-4 dark:text-background">
					<span class="sr-only"><?php esc_html_e( 'Open menu', 'nimini-custom' ); ?></span>
					<svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
					</svg>
				</summary>
				<div class="absolute right-0 top-full mt-4 w-[min(82vw,20rem)] rounded-lg border border-primary/20 bg-background p-5 shadow-xl dark:bg-must">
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
					<a href="#colophon" class="mt-5 inline-flex w-full justify-center rounded-full bg-primary px-6 py-3 text-lg font-normal text-background transition-colors hover:bg-must dark:hover:bg-background dark:hover:text-primary">
						Võta ühendust!
					</a>
				</div>
			</details>
			<a href="#colophon" class="hidden rounded-full bg-primary px-8 py-3 text-lg font-normal text-background transition-colors hover:bg-must focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-4 dark:hover:bg-background dark:hover:text-primary lg:inline-flex xl:px-12">
				Võta ühendust!
			</a>
			<button id="darkModeToggle" type="button" onclick="toggleDarkMode()" class="relative hidden h-12 w-24 rounded-full border-2 border-primary bg-background p-1 transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-4 md:inline-flex dark:bg-primary" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'nimini-custom' ); ?>" aria-pressed="false">
				<span id="toggleSwitch" class="flex h-9 w-9 translate-x-0 items-center justify-center rounded-full bg-primary text-background transition-transform duration-300 dark:bg-background dark:text-primary">
					<svg id="sunIcon" class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
						<circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/>
						<path d="M12 2v2M12 20v2M4 12H2M22 12h-2M5 5l1.5 1.5M17.5 17.5 19 19M19 5l-1.5 1.5M6.5 17.5 5 19" stroke="currentColor" stroke-linecap="round" stroke-width="2"/>
					</svg>
					<svg id="moonIcon" class="hidden h-5 w-5" viewBox="0 0 24 24" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M20 15.2A8.4 8.4 0 0 1 8.8 4a8 8 0 1 0 11.2 11.2Z" stroke="currentColor" stroke-linejoin="round" stroke-width="2"/>
					</svg>
				</span>
			</button>
			<span class="hidden items-center gap-2 text-lg font-normal text-must dark:text-background md:inline-flex">
				ET
				<svg class="h-4 w-4" viewBox="0 0 20 20" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="m5 7 5 5 5-5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
				</svg>
			</span>
		</div>
	</nav><!-- #site-navigation -->

</header><!-- #masthead -->
