<?php
// Minimal Elementor stand-in: records controls and renders each Perla widget with defaults.
namespace Elementor {
	class Controls_Manager { const TAB_CONTENT='content'; const TAB_STYLE='style'; const TEXT='text'; const TEXTAREA='textarea'; const SELECT='select'; const SELECT2='select2'; const NUMBER='number'; const SWITCHER='switcher'; const COLOR='color'; const SLIDER='slider'; const DIMENSIONS='dimensions'; const CHOOSE='choose'; const MEDIA='media'; const URL='url'; const GALLERY='gallery'; const REPEATER='repeater'; const RAW_HTML='raw_html'; }
	class Group_Control_Typography { static function get_type(){ return 'typography'; } }
	class Group_Control_Border { static function get_type(){ return 'border'; } }
	class Group_Control_Box_Shadow { static function get_type(){ return 'box-shadow'; } }
	class Repeater { public $c=[]; function add_control($id,$a){ $this->c[$id]=$a; } function get_controls(){ return $this->c; } }
	class Plugin { public static $instance; public $editor; }
	abstract class Widget_Base {
		public $controls = [];
		function start_controls_section($id,$a){} function end_controls_section(){}
		function add_control($id,$a){ $this->controls[$id]=$a; }
		function add_responsive_control($id,$a){ $this->controls[$id]=$a; }
		function add_group_control($t,$a){}
		function update_control($id,$a){ $this->controls[$id]=array_merge($this->controls[$id]??[],$a); }
		function get_settings_for_display(){ $s=[]; foreach($this->controls as $k=>$c){ $s[$k]=$c['default']??''; } return $s; }
		function boot(){ $this->register_controls(); }
		function out(){ ob_start(); $this->render(); return ob_get_clean(); }
	}
}
namespace Elementor\Core\Kits\Documents\Tabs {
	class Global_Colors { const COLOR_PRIMARY='p'; const COLOR_SECONDARY='s'; const COLOR_TEXT='t'; const COLOR_ACCENT='a'; }
	class Global_Typography { const TYPOGRAPHY_PRIMARY='p'; const TYPOGRAPHY_TEXT='t'; }
}
namespace {
	\Elementor\Plugin::$instance = new \Elementor\Plugin();
	\Elementor\Plugin::$instance->editor = new class { function is_edit_mode(){ return false; } };
	require_once get_template_directory() . '/inc/elementor/class-perla-widget.php';
	$GLOBALS['post'] = get_page_by_path('fodelsedag'); setup_postdata($GLOBALS['post']);
	$fail = 0;
	foreach ( perla_elementor_widgets() as $file => $class ) {
		require_once get_template_directory() . '/inc/elementor/widgets/class-perla-widget-' . $file . '.php';
		$w = new $class(); $w->boot();
		$html = $w->out();
		printf( "%-30s %-22s controls=%2d html=%6d %s\n", $class, $w->get_name(), count($w->controls), strlen($html), $html === '' ? '(empty)' : '' );
		if ( $html === '' && ! in_array( $file, array( 'reviews', 'gallery', 'instagram' ), true ) ) { $fail++; }
	}
	echo $fail ? "FAIL $fail\n" : "ALL OK\n";
}
