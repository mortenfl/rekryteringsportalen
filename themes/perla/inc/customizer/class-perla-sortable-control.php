<?php
/**
 * Customizer control: reorder front page sections with up/down buttons (keyboard friendly).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sortable list stored as a comma separated string.
 */
class Perla_Sortable_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'perla-sortable';

	/**
	 * Renders the control.
	 */
	public function render_content() {
		$order = array_filter( explode( ',', (string) $this->value() ) );
		$items = array();
		foreach ( $order as $key ) {
			if ( isset( $this->choices[ $key ] ) ) {
				$items[ $key ] = $this->choices[ $key ];
			}
		}
		$items += $this->choices;
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<span class="description customize-control-description"><?php esc_html_e( 'Flytta sektionerna upp eller ned. Bocka i eller ur vilka som visas längre ned.', 'perla' ); ?></span>
		<ul class="perla-sortable">
			<?php foreach ( $items as $key => $label ) : ?>
				<li data-key="<?php echo esc_attr( $key ); ?>">
					<span><?php echo esc_html( $label ); ?></span>
					<?php /* translators: %s: section name */ ?>
					<button type="button" class="button perla-up" aria-label="<?php echo esc_attr( sprintf( __( 'Flytta upp %s', 'perla' ), $label ) ); ?>">↑</button>
					<?php /* translators: %s: section name */ ?>
					<button type="button" class="button perla-down" aria-label="<?php echo esc_attr( sprintf( __( 'Flytta ned %s', 'perla' ), $label ) ); ?>">↓</button>
				</li>
			<?php endforeach; ?>
		</ul>
		<input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr( implode( ',', array_keys( $items ) ) ); ?>">
		<?php
	}
}
