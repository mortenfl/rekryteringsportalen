<?php
/**
 * Base class for Perla's Elementor widgets.
 *
 * Widgets render the same components as the shortcodes. Style controls override the
 * theme's CSS variables inside the widget ({{WRAPPER}}), so everything defaults to the
 * global colours/fonts (synced from Theme Adjustments) and can be changed per widget.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

/**
 * Base widget.
 */
abstract class Perla_Widget extends Widget_Base {

	/**
	 * Widget category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'perla' );
	}

	/**
	 * Keywords for the widget search.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'perla', 'smycken' );
	}

	/**
	 * Main stylesheet (already global, declared so Elementor knows the dependency).
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'perla-main' );
	}

	/**
	 * Builds the HTML for the current settings.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	abstract protected function component( $s );

	/**
	 * Content controls of the widget.
	 */
	abstract protected function content_controls();

	/**
	 * Registers controls: widget content first, then the shared style tab.
	 */
	protected function register_controls() {
		$this->content_controls();
		$this->style_controls();
	}

	/**
	 * Starts a content section.
	 *
	 * @param string $label Label.
	 */
	protected function content_section( $label = '' ) {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => $label ? $label : __( 'Innehåll', 'perla' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);
	}

	/**
	 * Heading + columns + layout controls used by most widgets.
	 *
	 * @param array $layouts Layout choices (empty = no layout control).
	 * @param int   $columns Default columns (0 = no columns control).
	 */
	protected function common_content_controls( $layouts = array(), $columns = 3 ) {
		$this->add_control(
			'title',
			array(
				'label'       => __( 'Rubrik', 'perla' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
		if ( $layouts ) {
			$this->add_control(
				'layout',
				array(
					'label'   => __( 'Layout', 'perla' ),
					'type'    => Controls_Manager::SELECT,
					'options' => $layouts,
					'default' => (string) array_key_first( $layouts ),
				)
			);
		}
		if ( $columns ) {
			$this->add_responsive_control(
				'columns',
				array(
					'label'          => __( 'Kolumner', 'perla' ),
					'type'           => Controls_Manager::NUMBER,
					'min'            => 1,
					'max'            => 6,
					'default'        => $columns,
					'tablet_default' => min( 2, $columns ),
					'mobile_default' => 1,
					'selectors'      => array( '{{WRAPPER}}' => '--perla-columns: {{VALUE}};' ),
				)
			);
		}
	}

	/**
	 * Shared style controls.
	 */
	protected function style_controls() {
		// Colours.
		$this->start_controls_section(
			'section_style_colors',
			array(
				'label' => __( 'Färger', 'perla' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$colors = array(
			'color_heading' => array( __( 'Rubriker', 'perla' ), '--perla-color-heading', Global_Colors::COLOR_SECONDARY ),
			'color_text'    => array( __( 'Text', 'perla' ), '--perla-color-text', Global_Colors::COLOR_TEXT ),
			'color_primary' => array( __( 'Detaljer och ikoner', 'perla' ), '--perla-color-primary', Global_Colors::COLOR_PRIMARY ),
			'color_button'  => array( __( 'Knappar', 'perla' ), '--perla-color-primary-strong', Global_Colors::COLOR_ACCENT ),
			'color_surface' => array( __( 'Bakgrund på kort och rutor', 'perla' ), '--perla-color-surface', '' ),
			'color_border'  => array( __( 'Linjer och ramar', 'perla' ), '--perla-color-border', '' ),
		);
		foreach ( $colors as $id => list( $label, $var, $global ) ) {
			$args = array(
				'label'     => $label,
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => $var . ': {{VALUE}};' ),
			);
			if ( $global ) {
				$args['global'] = array( 'active' => true );
			}
			$this->add_control( $id, $args );
		}
		$this->end_controls_section();

		// Typography.
		$this->start_controls_section(
			'section_style_typography',
			array(
				'label' => __( 'Typografi', 'perla' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => __( 'Rubriker', 'perla' ),
				'global'   => array( 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ),
				'selector' => '{{WRAPPER}} h2, {{WRAPPER}} h3, {{WRAPPER}} .perla-card__title, {{WRAPPER}} summary',
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'body_typography',
				'label'    => __( 'Text', 'perla' ),
				'global'   => array( 'default' => Global_Typography::TYPOGRAPHY_TEXT ),
				'selector' => '{{WRAPPER}} p, {{WRAPPER}} li, {{WRAPPER}} dd, {{WRAPPER}} dt, {{WRAPPER}} td, {{WRAPPER}} th',
			)
		);
		$this->add_responsive_control(
			'align',
			array(
				'label'     => __( 'Justering av rubrik', 'perla' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => __( 'Vänster', 'perla' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => __( 'Centrerad', 'perla' ),
						'icon'  => 'eicon-text-align-center',
					),
				),
				'selectors' => array( '{{WRAPPER}} .perla-section-heading' => 'text-align: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();

		// Cards / boxes.
		$this->start_controls_section(
			'section_style_box',
			array(
				'label' => __( 'Kort, ramar och avstånd', 'perla' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_responsive_control(
			'radius',
			array(
				'label'      => __( 'Hörnradie', 'perla' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 48,
					),
				),
				'selectors'  => array( '{{WRAPPER}}' => '--perla-radius-card: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'gap',
			array(
				'label'      => __( 'Avstånd mellan kort', 'perla' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'selectors'  => array( '{{WRAPPER}}' => '--perla-gap: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'padding',
			array(
				'label'      => __( 'Inre luft i kort', 'perla' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'rem', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .perla-card__body, {{WRAPPER}} .perla-package, {{WRAPPER}} .perla-review, {{WRAPPER}} .perla-giftcard, {{WRAPPER}} .perla-facts-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .perla-card, {{WRAPPER}} .perla-package, {{WRAPPER}} .perla-review, {{WRAPPER}} .perla-giftcard',
			)
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .perla-card, {{WRAPPER}} .perla-package, {{WRAPPER}} .perla-review, {{WRAPPER}} .perla-giftcard',
			)
		);
		$this->add_control(
			'hover',
			array(
				'label'        => __( 'Hover-effekt', 'perla' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => array(
					'lift' => __( 'Lyft', 'perla' ),
					'zoom' => __( 'Zooma bild', 'perla' ),
					'none' => __( 'Ingen', 'perla' ),
				),
				'default'      => 'lift',
				'prefix_class' => 'perla-hover-',
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Renders the widget.
	 */
	protected function render() {
		$html = $this->component( $this->get_settings_for_display() );
		if ( '' === trim( $html ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			$html = '<p class="perla-empty">' . esc_html__( 'Inget att visa ännu – lägg till innehåll under Perla i adminmenyn.', 'perla' ) . '</p>';
		}
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Components escape their output.
	}

	/**
	 * Yes/no switcher helper.
	 *
	 * @param string $id      Control ID.
	 * @param string $label   Label.
	 * @param string $fallback Default value, "yes" or "".
	 */
	protected function switcher( $id, $label, $fallback = 'yes' ) {
		$this->add_control(
			$id,
			array(
				'label'        => $label,
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => $fallback,
			)
		);
	}
}
