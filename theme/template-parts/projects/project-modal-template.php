<?php
/**
 * Project modal template content.
 *
 * @package Nimini_Custom
 */

defined( 'ABSPATH' ) || exit;

$args                = isset( $args ) && is_array( $args ) ? $args : array();
$project_id          = ! empty( $args['project_id'] ) ? absint( $args['project_id'] ) : get_the_ID();
$project_name        = ! empty( $args['project_name'] ) ? (string) $args['project_name'] : get_the_title( $project_id );
$project_description = ! empty( $args['project_description'] ) ? (string) $args['project_description'] : get_the_excerpt( $project_id );
$category_names      = ! empty( $args['category_names'] ) && is_array( $args['category_names'] ) ? $args['category_names'] : array();
$modal_image         = ! empty( $args['modal_image'] ) && is_array( $args['modal_image'] ) ? $args['modal_image'] : array();
$project_url         = ! empty( $args['project_url'] ) ? esc_url_raw( $args['project_url'] ) : '';
$project_cta_text    = ! empty( $args['project_cta_text'] ) ? (string) $args['project_cta_text'] : __( 'Vaata kodulehte', 'nimini-custom' );
$modal_title_id      = 'nimini-project-modal-title-' . $project_id;
$modal_image_url     = ! empty( $modal_image['url'] ) ? $modal_image['url'] : '';
$modal_image_alt     = ! empty( $modal_image['alt'] ) ? $modal_image['alt'] : sprintf( __( '%s website homepage', 'nimini-custom' ), $project_name );
$project_description_html = $project_description ? apply_filters( 'the_content', $project_description ) : '';
?>

<div class="nimini-project-modal__content">
	<header class="nimini-project-modal__header">
		<h2 id="<?php echo esc_attr( $modal_title_id ); ?>" class="nimini-project-modal__title">
			<?php echo esc_html( $project_name ); ?>
		</h2>
		<?php if ( $project_description ) : ?>
			<div class="nimini-project-modal__description">
				<?php echo wp_kses_post( $project_description_html ); ?>
			</div>
		<?php endif; ?>
		<?php if ( $project_url ) : ?>
			<div class="nimini-project-modal__actions">
				<a href="<?php echo esc_url( $project_url ); ?>" class="nimini-project-modal__cta" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( $project_cta_text ); ?>
				</a>
			</div>
		<?php endif; ?>
	</header>

	<?php if ( ! empty( $category_names ) ) : ?>
		<section class="nimini-project-modal__services" aria-label="<?php esc_attr_e( 'Project services', 'nimini-custom' ); ?>">
			<h3><?php esc_html_e( 'Meie tegime:', 'nimini-custom' ); ?></h3>
			<ul>
				<?php foreach ( $category_names as $category_name ) : ?>
					<li><?php echo esc_html( $category_name ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( $modal_image_url ) : ?>
		<figure class="nimini-project-modal__screenshot">
			<img src="<?php echo esc_url( $modal_image_url ); ?>" alt="<?php echo esc_attr( $modal_image_alt ); ?>" loading="lazy" decoding="async">
		</figure>
	<?php else : ?>
		<div class="nimini-project-modal__placeholder">
			<?php esc_html_e( 'Lisa projekti juurde pikk kodulehe pilt, et seda siin kuvada.', 'nimini-custom' ); ?>
		</div>
	<?php endif; ?>
</div>
