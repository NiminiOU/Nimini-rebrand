<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nimini_Custom
 */

?>

<footer class="bg-secondary px-16" id="colophon">
	<div class="py-14">
		<h2 class="text-valge text-semibold text-left text-2xl md:text-5xl lg:text-7xl dark:text-must">Soovid meiega koostööd teha? <a href="#"><span class="underline decoration-2 underline-offset-8">Võta meiega ühendust ja Sa ei kahetse!</span></a></h2>
	</div>
	<div class="border-bottom border-2 rounded-sm border-background dark:border-must"></div>
	
	<div class="flex flex-row justify-around text-background py-12 dark:text-must">
		<div class="">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center justify-around w-[210px] dark:hidden">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/Nim-logo.svg' ); ?>" alt="Nimini">
			</a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hidden w-[210px] dark:block">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/Nim-logo-must.svg' ); ?>" alt="Nimini">
			</a>
			<h2 class="font-semibold text-background text-2xl py-6 dark:text-must">Teeme Sinu äri<br> nähtavaks!</h2>
			<p class="font-normal text-md dark:text-must">© Kõik õigused kaitstud Nimini 2024</p>
		</div>
		<div class="text-valge dark:text-must">
			<h2 class="font-bold text-xl">Võta ühendust!</h2>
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
		<div class="">
			<h2 class="font-bold text-xl">Nimini OÜ</h2>
			<p>Virvatule 4, Harjumaa, Eesti</p>
		</div>
	</div>
	<div class="flex flex-row justify-around text-background py-12">
		<!-- Footer bottom copyright etc -->
		<div></div>
		<div class="">
			<h2 class="font-bold text-xl dark:text-must">Liitu uudiskirjaga!</h2>
			<input class="rounded-full py-2 px-6 mt-3 border border-background bg-transparent dark:text-must dark:border-must" type="text" placeholder="Sinu e-mail">
		</div>
		<div class="">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center justify-around w-[210px] dark:hidden">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/veebimajutus-helee.svg' ); ?>" alt="Veebimajutus">
			</a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hidden items-center justify-around w-[210px] dark:flex">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/veebimajutus-tume.svg' ); ?>" alt="Veebimajutus">
			</a>
		</div>
	</div>


	

</footer><!-- #colophon -->
