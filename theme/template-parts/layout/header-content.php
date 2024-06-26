<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<header id="masthead" class="bg-transparent">

	<nav id="site-navigation" class="flex flex-row justify-between items-center py-10 shadow-md bg-transparent px-16" aria-label="<?php esc_attr_e( 'Main Navigation', 'nimini-custom' ); ?>">
		<!-- Logo -->
		<div>
			<?php if ( function_exists( 'the_custom_logo' ) ) : ?>
				<div class="">
					<?php the_custom_logo(); ?>
				</div>
			<?php endif; ?>
		</div>
		<!-- Menu, CTA, TOGGLE and language switcher -->
        <div class="flex flex-row justify-around items-center space-x-6">
		<?php
            wp_nav_menu(
                array(
                    'theme_location' => 'menu-1',
                    'menu_id'        => 'nimini-menu-items',
                    'container_class' => 'menu-block',
					'menu_class'	=> 'flex flex-row text-xl text-must font-serif space-x-4 dark:text-background',

					
                )
            );
            ?>
			<button class="text-lg bg-primary text-background font-normal px-6 py-2.5 rounded-3xl hover:bg-must">
                Võta ühendust!
            </button>
            <!-- Dark mode toggle button -->
            <button onclick="toggleDarkMode()" class="relative hidden w-28 h-12 bg-background border-2 border-primary rounded-full pl-[1px] md:inline-block dark:bg-primary">
                <div id="toggleSwitch" class="flex items-center justify-between w-10 h-10 bg-primary border-2 border-background rounded-full transform transition-transform duration-300  dark:translate-x-16 dark:border-must">
                    <!-- Sun icon for light mode -->
                    <svg id="sunIcon" viewBox="0 0 256 256" xmlns="http://www.w3.org/2000/svg" class="sunicon w-6 h-6 text-center dark:hidden"><rect fill="none" height="256" width="256"/><circle cx="128" cy="128" fill="none" r="60" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16"/><line fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" x1="128" x2="128" y1="36" y2="16"/><line fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" x1="62.9" x2="48.8" y1="62.9" y2="48.8"/><line fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" x1="36" x2="16" y1="128" y2="128"/><line fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" x1="62.9" x2="48.8" y1="193.1" y2="207.2"/><line fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" x1="128" x2="128" y1="220" y2="240"/><line fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" x1="193.1" x2="207.2" y1="193.1" y2="207.2"/><line fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" x1="220" x2="240" y1="128" y2="128"/><line fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" x1="193.1" x2="207.2" y1="62.9" y2="48.8"/>
                    </svg>
                    <!-- Moon icon for dark mode -->
                    <svg id="moonIcon" enable-background="new 0 0 512 512" class="w-10 h-10 text-center font-normal" height="512px" id="Layer_1" version="1.1" viewBox="0 0 512 512" width="512px" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                        <path d="M349.852,343.15c-49.875,49.916-131.083,49.916-181,0c-49.916-49.918-49.916-131.125,0-181.021  c13.209-13.187,29.312-23.25,47.832-29.812c5.834-2.042,12.293-0.562,16.625,3.792c4.376,4.375,5.855,10.833,3.793,16.625  c-12.542,35.375-4,73.666,22.25,99.917c26.209,26.228,64.5,34.75,99.916,22.25c5.792-2.062,12.271-0.582,16.625,3.793  c4.376,4.332,5.834,10.812,3.771,16.625C373.143,313.838,363.06,329.941,349.852,343.15z M191.477,184.754  c-37.438,37.438-37.438,98.354,0,135.771c40,40.021,108.125,36.416,143-8.168c-35.959,2.25-71.375-10.729-97.75-37.084  c-26.375-26.354-39.333-61.771-37.084-97.729C196.769,179.796,194.039,182.192,191.477,184.754z" fill="#1D1D1B"/>
                    </svg>
					
                </div>
            </button>
            <div class="font-serif text-primary1 md:inline-block">ET</div>
        </div>
	</nav><!-- #site-navigation -->

</header><!-- #masthead -->

