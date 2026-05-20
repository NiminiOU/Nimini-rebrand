<?php
/**
 * Services stack section.
 *
 * @package Nimini_Custom
 */

defined( 'ABSPATH' ) || exit;

$stack_heading     = nimini_custom_services_option_text( 'nimini_services_stack_heading', __( 'Mida me kasutame oma töös igapäevaselt?', 'nimini-custom' ) );
$stack_items       = nimini_custom_get_services_stack_items();
$active_stack_item = nimini_custom_get_services_stack_active_item( $stack_items );
?>

<?php if ( $stack_items && $active_stack_item ) : ?>
	<section class="nimini-teenused-stack bg-no-repeat bg-cover bg-top z-10 pb-12 px-6 sm:px-10 lg:px-16 xl:px-24" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/svg/laine-teenused.svg' ); ?>');">
		<div class="mx-auto max-w-[1800px]">
			<h2 class="nimini-teenused-stack-heading font-extrabold text-background text-center mb-8 dark:text-must"><?php echo esc_html( $stack_heading ); ?></h2>
			<div class="prose font-light text-justify text-background py-16 dark:text-must"></div>

			<div class="tabs-main-content" data-nimini-stack>
				<div class="nimini-teenused-stack-copy text-content text-background prose font-thin text-sm dark:text-must" data-nimini-stack-text><?php echo esc_html( $active_stack_item['description'] ); ?></div>
				<div class="icon-content">
					<img data-nimini-stack-main-icon src="<?php echo esc_url( $active_stack_item['icon_url'] ); ?>" alt="<?php echo esc_attr( $active_stack_item['label'] ); ?>">
				</div>
			</div>

			<ul class="icon-list">
				<?php foreach ( $stack_items as $stack_item ) : ?>
					<li class="py-8">
						<button type="button" class="nimini-stack-icon-button" aria-label="<?php echo esc_attr( sprintf( __( 'Show %s stack information', 'nimini-custom' ), $stack_item['label'] ) ); ?>">
							<span class="nimini-stack-icon-frame">
								<img
									src="<?php echo esc_url( $stack_item['icon_url'] ); ?>"
									alt="<?php echo esc_attr( $stack_item['label'] ); ?>"
									data-nimini-stack-icon
									data-label="<?php echo esc_attr( $stack_item['label'] ); ?>"
									data-text="<?php echo esc_attr( $stack_item['description'] ); ?>"
									data-hover="<?php echo esc_url( $stack_item['hover_icon_url'] ); ?>"
									data-original="<?php echo esc_url( $stack_item['icon_url'] ); ?>"
								>
							</span>
							<span class="nimini-stack-icon-label"><?php echo esc_html( $stack_item['label'] ); ?></span>
						</button>
					</li>
				<?php endforeach; ?>
			</ul>

			<script>
			document.addEventListener('DOMContentLoaded', function () {
				document.querySelectorAll('[data-nimini-stack]').forEach((stack) => {
					if (stack.dataset.niminiStackInitialized === 'true') {
						return;
					}

					stack.dataset.niminiStackInitialized = 'true';

					const textContent = stack.querySelector('[data-nimini-stack-text]');
					const mainIcon = stack.querySelector('[data-nimini-stack-main-icon]');
					const iconList = stack.nextElementSibling;
					const icons = iconList ? iconList.querySelectorAll('[data-nimini-stack-icon]') : [];

					icons.forEach((icon) => {
						const button = icon.closest('button');

						const activate = () => {
							if (textContent) {
								textContent.textContent = icon.getAttribute('data-text') || '';
							}

							if (mainIcon) {
								mainIcon.src = icon.getAttribute('data-original') || icon.src;
								mainIcon.alt = icon.getAttribute('data-label') || '';
							}
						};

						const hoverTarget = button || icon;

						if (button) {
							button.addEventListener('click', activate);
						}

						hoverTarget.addEventListener('mouseenter', function () {
							const hoverIcon = icon.getAttribute('data-hover');

							if (hoverIcon) {
								icon.src = hoverIcon;
							}
						});

						hoverTarget.addEventListener('mouseleave', function () {
							icon.src = icon.getAttribute('data-original') || icon.src;
						});
					});
				});
			});
			</script>
		</div>
	</section>
<?php endif; ?>
