<?php
/**
 * Elementor widget: Leaflet Locator.
 *
 * @package leaflet-locator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;

class Leaflet_Locator_Widget extends Widget_Base {

	public function get_name() {
		return 'leaflet_locator';
	}

	public function get_title() {
		return __( 'Leaflet Locator (Map)', 'leaflet-locator' );
	}

	public function get_icon() {
		return 'eicon-google-maps';
	}

	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Tell Elementor which scripts/styles this widget depends on, so they are
	 * only loaded on pages that actually use the widget.
	 */
	public function get_script_depends() {
		return array( 'maplibre-gl', 'llocator' );
	}

	public function get_style_depends() {
		return array( 'maplibre-gl', 'llocator' );
	}

	protected function register_controls() {

		// ---- Content: Locations ----
		$this->start_controls_section(
			'section_locations',
			array(
				'label' => __( 'Locations', 'leaflet-locator' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'name',
			array(
				'label'       => __( 'Business / Place name', 'leaflet-locator' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'My Business', 'leaflet-locator' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'address',
			array(
				'label'       => __( 'Address', 'leaflet-locator' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'placeholder' => __( '350 5th Ave, New York, NY 10118', 'leaflet-locator' ),
				'description' => __( 'Typed once — geocoded automatically and cached. The more complete the address, the more accurate the pin.', 'leaflet-locator' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'       => __( 'Popup text (optional)', 'leaflet-locator' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'description' => __( 'Shown inside the popup when the pin is clicked. Basic HTML allowed.', 'leaflet-locator' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => __( 'Link (optional)', 'leaflet-locator' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://example.com',
			)
		);

		// Optional manual override so a user can force exact coordinates and skip geocoding.
		$repeater->add_control(
			'lat',
			array(
				'label'       => __( 'Latitude (optional override)', 'leaflet-locator' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'Leave blank to auto-geocode the address.', 'leaflet-locator' ),
			)
		);

		$repeater->add_control(
			'lng',
			array(
				'label' => __( 'Longitude (optional override)', 'leaflet-locator' ),
				'type'  => Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'locations',
			array(
				'label'       => __( 'Locations', 'leaflet-locator' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				// 20 sample locations with preset coordinates (no geocoding needed)
				// so the widget demos the sidebar, pins and clusters out of the box.
				'default'     => array(
					array( 'name' => 'Empire State Building', 'address' => "350 5th Ave\nNew York NY 10118", 'lat' => '40.748441', 'lng' => '-73.985664' ),
					array( 'name' => 'Statue of Liberty', 'address' => "Liberty Island\nNew York NY 10004", 'lat' => '40.689247', 'lng' => '-74.044502' ),
					array( 'name' => 'Independence Hall', 'address' => "520 Chestnut St\nPhiladelphia PA 19106", 'lat' => '39.948889', 'lng' => '-75.150000' ),
					array( 'name' => 'Lincoln Memorial', 'address' => "2 Lincoln Memorial Cir NW\nWashington DC 20002", 'lat' => '38.889248', 'lng' => '-77.050636' ),
					array( 'name' => 'Fenway Park', 'address' => "4 Jersey St\nBoston MA 02215", 'lat' => '42.346268', 'lng' => '-71.095764' ),
					array( 'name' => 'Niagara Falls', 'address' => "Prospect St\nNiagara Falls NY 14303", 'lat' => '43.081528', 'lng' => '-79.074162' ),
					array( 'name' => 'Millennium Park', 'address' => "201 E Randolph St\nChicago IL 60602", 'lat' => '41.882702', 'lng' => '-87.619392' ),
					array( 'name' => 'Gateway Arch', 'address' => "100 Washington Ave\nSt. Louis MO 63102", 'lat' => '38.624691', 'lng' => '-90.184776' ),
					array( 'name' => 'French Quarter', 'address' => "700 Decatur St\nNew Orleans LA 70116", 'lat' => '29.957740', 'lng' => '-90.062942' ),
					array( 'name' => 'Space Needle', 'address' => "400 Broad St\nSeattle WA 98109", 'lat' => '47.620422', 'lng' => '-122.349358' ),
					array( 'name' => 'Golden Gate Bridge', 'address' => "Golden Gate Bridge\nSan Francisco CA 94129", 'lat' => '37.819929', 'lng' => '-122.478255' ),
					array( 'name' => 'Hollywood Sign', 'address' => "Mt Lee Dr\nLos Angeles CA 90068", 'lat' => '34.134115', 'lng' => '-118.321548' ),
					array( 'name' => 'Las Vegas Strip', 'address' => "3600 S Las Vegas Blvd\nLas Vegas NV 89109", 'lat' => '36.114647', 'lng' => '-115.172813' ),
					array( 'name' => 'Grand Canyon Village', 'address' => "Village Loop Dr\nGrand Canyon AZ 86023", 'lat' => '36.054445', 'lng' => '-112.140111' ),
					array( 'name' => 'Mount Rushmore', 'address' => "13000 SD-244\nKeystone SD 57751", 'lat' => '43.879102', 'lng' => '-103.459067' ),
					array( 'name' => 'Walt Disney World', 'address' => "World Drive\nOrlando FL 32830", 'lat' => '28.385233', 'lng' => '-81.563873' ),
					array( 'name' => 'Miami Beach', 'address' => "1100 Ocean Dr\nMiami Beach FL 33139", 'lat' => '25.781340', 'lng' => '-80.130450' ),
					array( 'name' => 'The Alamo', 'address' => "300 Alamo Plaza\nSan Antonio TX 78205", 'lat' => '29.425967', 'lng' => '-98.486142' ),
					array( 'name' => 'Denver Union Station', 'address' => "1701 Wynkoop St\nDenver CO 80202", 'lat' => '39.752508', 'lng' => '-105.000121' ),
					array( 'name' => 'Nashville Broadway', 'address' => "400 Broadway\nNashville TN 37203", 'lat' => '36.160785', 'lng' => '-86.778234' ),
				),
			)
		);

		$this->end_controls_section();

		// ---- Content: Sidebar (location list) ----
		$this->start_controls_section(
			'section_sidebar',
			array(
				'label' => __( 'Sidebar (location list)', 'leaflet-locator' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_sidebar',
			array(
				'label'        => __( 'Show sidebar', 'leaflet-locator' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'leaflet-locator' ),
				'label_off'    => __( 'No', 'leaflet-locator' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'sidebar_position',
			array(
				'label'     => __( 'Sidebar position', 'leaflet-locator' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'  => array( 'title' => __( 'Left', 'leaflet-locator' ), 'icon' => 'eicon-h-align-left' ),
					'right' => array( 'title' => __( 'Right', 'leaflet-locator' ), 'icon' => 'eicon-h-align-right' ),
				),
				'default'   => 'left',
				'toggle'    => false,
				'condition' => array( 'show_sidebar' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'sidebar_width',
			array(
				'label'      => __( 'Sidebar width (%)', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 20, 'max' => 60 ) ),
				'default'    => array( 'unit' => '%', 'size' => 33 ),
				'selectors'  => array(
					'{{WRAPPER}} .llocator-sidebar' => 'flex: 0 0 {{SIZE}}%; max-width: {{SIZE}}%;',
				),
				'condition'  => array( 'show_sidebar' => 'yes' ),
			)
		);

		$this->add_control(
			'sidebar_click_zoom',
			array(
				'label'       => __( 'Zoom when a list item is clicked', 'leaflet-locator' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 14,
				'min'         => 1,
				'max'         => 19,
				'condition'   => array( 'show_sidebar' => 'yes' ),
			)
		);

		$this->end_controls_section();

		// ---- Content: Map settings ----
		$this->start_controls_section(
			'section_map',
			array(
				'label' => __( 'Map settings', 'leaflet-locator' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'height',
			array(
				'label'      => __( 'Map height (px)', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 200, 'max' => 1000 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 500 ),
			)
		);

		$this->add_control(
			'cluster',
			array(
				'label'        => __( 'Group nearby pins (cluster)', 'leaflet-locator' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'leaflet-locator' ),
				'label_off'    => __( 'No', 'leaflet-locator' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'tiles',
			array(
				'label'       => __( 'Map style', 'leaflet-locator' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'liberty',
				'options'     => array(
					'liberty'  => __( 'Liberty (Google-like, colorful)', 'leaflet-locator' ),
					'bright'   => __( 'Bright', 'leaflet-locator' ),
					'positron' => __( 'Positron (light, minimal)', 'leaflet-locator' ),
				),
				'description' => __( 'Free vector maps via OpenFreeMap. Labels are always shown in English.', 'leaflet-locator' ),
			)
		);

		$this->add_control(
			'fallback_zoom',
			array(
				'label'   => __( 'Zoom when only one pin', 'leaflet-locator' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 13,
				'min'     => 1,
				'max'     => 19,
			)
		);

		$this->end_controls_section();

		// ================= STYLE TAB =================

		// ---- Style: Sidebar ----
		$this->start_controls_section(
			'section_style_sidebar',
			array(
				'label'     => __( 'Sidebar', 'leaflet-locator' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_sidebar' => 'yes' ),
			)
		);

		$this->add_control(
			'sidebar_bg',
			array(
				'label'     => __( 'Background', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .llocator-sidebar' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'sidebar_padding',
			array(
				'label'      => __( 'Padding', 'leaflet-locator' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .llocator-sidebar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'scrollbar_color',
			array(
				'label'       => __( 'Scrollbar color', 'leaflet-locator' ),
				'type'        => Controls_Manager::COLOR,
				'description' => __( 'Color of the sidebar scrollbar handle.', 'leaflet-locator' ),
				'selectors'   => array(
					'{{WRAPPER}} .llocator-sidebar' => 'scrollbar-color: {{VALUE}} rgba(128,128,128,0.12);',
					'{{WRAPPER}} .llocator-sidebar::-webkit-scrollbar-thumb' => 'background: {{VALUE}};',
					'{{WRAPPER}} .llocator-sidebar::-webkit-scrollbar-thumb:hover' => 'background: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_spacing',
			array(
				'label'      => __( 'Item vertical spacing', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 18 ),
				'selectors'  => array(
					'{{WRAPPER}} .llocator-item' => 'padding-top: {{SIZE}}{{UNIT}}; padding-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'divider_heading',
			array(
				'label'     => __( 'Divider between items', 'leaflet-locator' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'divider_style',
			array(
				'label'     => __( 'Divider style', 'leaflet-locator' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'dashed',
				'options'   => array(
					'dashed' => __( 'Dashed', 'leaflet-locator' ),
					'dotted' => __( 'Dotted', 'leaflet-locator' ),
					'solid'  => __( 'Solid', 'leaflet-locator' ),
					'none'   => __( 'None', 'leaflet-locator' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .llocator-item + .llocator-item' => 'border-top-style: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'divider_color',
			array(
				'label'     => __( 'Divider color', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .llocator-item + .llocator-item' => 'border-top-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'divider_weight',
			array(
				'label'      => __( 'Divider thickness', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 8 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .llocator-item + .llocator-item' => 'border-top-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'list_name_heading',
			array(
				'label'     => __( 'Location name', 'leaflet-locator' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'list_name_color',
			array(
				'label'     => __( 'Name color', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#d4b06a',
				'selectors' => array(
					'{{WRAPPER}} .llocator-item-name, {{WRAPPER}} .llocator-item-name a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'list_name_hover_color',
			array(
				'label'     => __( 'Name hover color', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .llocator-item:hover .llocator-item-name, {{WRAPPER}} .llocator-item-name a:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'list_name_typography',
				'selector' => '{{WRAPPER}} .llocator-item-name',
			)
		);

		$this->add_control(
			'list_addr_heading',
			array(
				'label'     => __( 'Address text', 'leaflet-locator' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'list_addr_color',
			array(
				'label'     => __( 'Address color', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#88806e',
				'selectors' => array(
					'{{WRAPPER}} .llocator-item-addr' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'list_addr_typography',
				'selector' => '{{WRAPPER}} .llocator-item-addr',
			)
		);

		$this->add_control(
			'item_states_heading',
			array(
				'label'     => __( 'Item hover / active', 'leaflet-locator' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'item_hover_bg',
			array(
				'label'     => __( 'Item hover background', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .llocator-item:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'item_active_bg',
			array(
				'label'       => __( 'Active item background', 'leaflet-locator' ),
				'type'        => Controls_Manager::COLOR,
				'description' => __( 'Highlight for the location currently selected on the map.', 'leaflet-locator' ),
				'selectors'   => array(
					'{{WRAPPER}} .llocator-item.is-active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// ---- Style: Map box ----
		$this->start_controls_section(
			'section_style_map',
			array(
				'label' => __( 'Map box', 'leaflet-locator' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'map_border_radius',
			array(
				'label'      => __( 'Border radius', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array(
					'{{WRAPPER}} .llocator-map' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'map_box_shadow',
				'selector' => '{{WRAPPER}} .llocator-map',
			)
		);

		$this->end_controls_section();

		// ---- Style: Markers (pins) ----
		$this->start_controls_section(
			'section_style_pins',
			array(
				'label' => __( 'Markers (pins)', 'leaflet-locator' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'pin_style',
			array(
				'label'   => __( 'Pin style', 'leaflet-locator' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'pin',
				'options' => array(
					'pin' => __( 'Map pin (teardrop)', 'leaflet-locator' ),
					'dot' => __( 'Dot (circle)', 'leaflet-locator' ),
				),
			)
		);

		$this->add_control(
			'pin_color',
			array(
				'label'   => __( 'Pin color', 'leaflet-locator' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#e23b3b',
			)
		);

		$this->add_control(
			'pin_height',
			array(
				'label'      => __( 'Pin size (height)', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 20, 'max' => 70 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 36 ),
				'condition'  => array( 'pin_style' => 'pin' ),
			)
		);

		$this->add_control(
			'pin_dot_color',
			array(
				'label'       => __( 'Pin inner dot color', 'leaflet-locator' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '#8c1c1c',
				'description' => __( 'The small circle inside the teardrop pin.', 'leaflet-locator' ),
				'condition'   => array( 'pin_style' => 'pin' ),
			)
		);

		$this->add_control(
			'pin_size',
			array(
				'label'      => __( 'Dot size', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 3, 'max' => 30 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 9 ),
				'condition'  => array( 'pin_style' => 'dot' ),
			)
		);

		$this->add_control(
			'pin_border_color',
			array(
				'label'   => __( 'Pin border color', 'leaflet-locator' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#ffffff',
			)
		);

		$this->add_control(
			'pin_border_width',
			array(
				'label'      => __( 'Pin border width', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2 ),
			)
		);

		$this->end_controls_section();

		// ---- Style: Clusters ----
		$this->start_controls_section(
			'section_style_clusters',
			array(
				'label'     => __( 'Clusters', 'leaflet-locator' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'cluster' => 'yes' ),
			)
		);

		$this->add_control(
			'cluster_color',
			array(
				'label'   => __( 'Cluster color (small)', 'leaflet-locator' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#2b7bff',
			)
		);

		$this->add_control(
			'cluster_color_large',
			array(
				'label'       => __( 'Cluster color (large)', 'leaflet-locator' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => '#e23b3b',
				'description' => __( 'Used when a cluster holds at least the number of pins set below (like Google\'s blue → red clusters).', 'leaflet-locator' ),
			)
		);

		$this->add_control(
			'cluster_threshold',
			array(
				'label'   => __( 'Large cluster from (pins)', 'leaflet-locator' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 10,
				'min'     => 2,
				'max'     => 500,
			)
		);

		$this->add_control(
			'cluster_opacity',
			array(
				'label'   => __( 'Cluster opacity', 'leaflet-locator' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 0,
				'max'     => 1,
				'step'    => 0.05,
				'default' => 0.9,
			)
		);

		$this->add_control(
			'cluster_size',
			array(
				'label'      => __( 'Cluster base size', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
			)
		);

		$this->add_control(
			'cluster_text_color',
			array(
				'label'   => __( 'Cluster number color', 'leaflet-locator' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#ffffff',
			)
		);

		$this->add_control(
			'cluster_text_size',
			array(
				'label'      => __( 'Cluster number size', 'leaflet-locator' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 24 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 13 ),
			)
		);

		$this->end_controls_section();

		// ---- Style: Map labels ----
		$this->start_controls_section(
			'section_style_labels',
			array(
				'label' => __( 'Map labels', 'leaflet-locator' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'label_font',
			array(
				'label'       => __( 'Label font / style', 'leaflet-locator' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => array(
					''                  => __( 'Default (per map style)', 'leaflet-locator' ),
					'Noto Sans Regular' => __( 'Noto Sans — Regular', 'leaflet-locator' ),
					'Noto Sans Bold'    => __( 'Noto Sans — Bold', 'leaflet-locator' ),
					'Noto Sans Italic'  => __( 'Noto Sans — Italic', 'leaflet-locator' ),
				),
				'description' => __( 'Map labels are drawn from a fixed glyph set, so only these fonts are available for the base map.', 'leaflet-locator' ),
			)
		);

		$this->add_control(
			'label_size_scale',
			array(
				'label'   => __( 'Label size scale', 'leaflet-locator' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0.5, 'max' => 2, 'step' => 0.1 ) ),
				'default' => array( 'size' => 1 ),
			)
		);

		$this->add_control(
			'label_color',
			array(
				'label'       => __( 'Label color (override)', 'leaflet-locator' ),
				'type'        => Controls_Manager::COLOR,
				'description' => __( 'Leave empty to keep the map style\'s natural label colors.', 'leaflet-locator' ),
			)
		);

		$this->add_control(
			'label_halo_color',
			array(
				'label'       => __( 'Label outline / halo (override)', 'leaflet-locator' ),
				'type'        => Controls_Manager::COLOR,
				'description' => __( 'The thin outline behind label text. Leave empty to keep default.', 'leaflet-locator' ),
			)
		);

		$this->end_controls_section();

		// ---- Style: Popup ----
		$this->start_controls_section(
			'section_style_popup',
			array(
				'label' => __( 'Popup', 'leaflet-locator' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'popup_bg',
			array(
				'label'     => __( 'Background', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .llocator-map .maplibregl-popup-content' => 'background: {{VALUE}};',
					'{{WRAPPER}} .llocator-map .maplibregl-popup-anchor-top .maplibregl-popup-tip'    => 'border-bottom-color: {{VALUE}};',
					'{{WRAPPER}} .llocator-map .maplibregl-popup-anchor-bottom .maplibregl-popup-tip' => 'border-top-color: {{VALUE}};',
					'{{WRAPPER}} .llocator-map .maplibregl-popup-anchor-left .maplibregl-popup-tip'   => 'border-right-color: {{VALUE}};',
					'{{WRAPPER}} .llocator-map .maplibregl-popup-anchor-right .maplibregl-popup-tip'  => 'border-left-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'popup_name_heading',
			array(
				'label'     => __( 'Title', 'leaflet-locator' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'popup_name_color',
			array(
				'label'     => __( 'Title color', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .llocator-pop-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'popup_name_typography',
				'selector' => '{{WRAPPER}} .llocator-pop-name',
			)
		);

		$this->add_control(
			'popup_text_heading',
			array(
				'label'     => __( 'Address & text', 'leaflet-locator' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'popup_text_color',
			array(
				'label'     => __( 'Text color', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .llocator-pop-addr, {{WRAPPER}} .llocator-pop-desc' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'popup_text_typography',
				'selector' => '{{WRAPPER}} .llocator-pop-addr, {{WRAPPER}} .llocator-pop-desc',
			)
		);

		$this->add_control(
			'popup_link_color',
			array(
				'label'     => __( 'Link color', 'leaflet-locator' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .llocator-pop-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build the resolved list of points (with lat/lng) for the current settings.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	protected function resolve_points( $settings ) {
		$points = array();

		if ( empty( $settings['locations'] ) || ! is_array( $settings['locations'] ) ) {
			return $points;
		}

		foreach ( $settings['locations'] as $loc ) {
			$lat = isset( $loc['lat'] ) ? trim( $loc['lat'] ) : '';
			$lng = isset( $loc['lng'] ) ? trim( $loc['lng'] ) : '';

			if ( '' !== $lat && '' !== $lng && is_numeric( $lat ) && is_numeric( $lng ) ) {
				// Manual override wins — no geocoding needed.
				$coords = array( 'lat' => (float) $lat, 'lng' => (float) $lng );
			} else {
				$coords = llocator_geocode( isset( $loc['address'] ) ? $loc['address'] : '' );
			}

			if ( ! $coords ) {
				continue; // Skip anything we couldn't place.
			}

			// Ignore placeholder links ('#', '#something' or empty) — rendering
			// them as anchors makes a click jump to the top of the page.
			$url = '';
			if ( ! empty( $loc['link']['url'] ) ) {
				$raw = trim( $loc['link']['url'] );
				if ( '' !== $raw && '#' !== substr( $raw, 0, 1 ) ) {
					$url = esc_url( $raw );
				}
			}

			$points[] = array(
				'name'    => isset( $loc['name'] ) ? wp_strip_all_tags( $loc['name'] ) : '',
				'address' => isset( $loc['address'] ) ? wp_strip_all_tags( $loc['address'] ) : '',
				'desc'    => isset( $loc['description'] ) ? wp_kses_post( $loc['description'] ) : '',
				'url'     => $url,
				'lat'     => $coords['lat'],
				'lng'     => $coords['lng'],
			);
		}

		return $points;
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$points = $this->resolve_points( $settings );

		$height  = isset( $settings['height']['size'] ) ? (int) $settings['height']['size'] : 500;
		$cluster = ( 'yes' === ( $settings['cluster'] ?? 'yes' ) );
		$tiles   = $settings['tiles'] ?? 'osm';
		$zoom    = isset( $settings['fallback_zoom'] ) ? (int) $settings['fallback_zoom'] : 13;

		$map_id = 'llocator-' . $this->get_id();

		if ( empty( $points ) ) {
			echo '<div class="llocator-empty">' . esc_html__( 'No mappable locations yet. Add a location with a valid address.', 'leaflet-locator' ) . '</div>';
			return;
		}

		$style = array(
			'pinStyle'          => ! empty( $settings['pin_style'] ) ? $settings['pin_style'] : 'pin',
			'pinColor'          => ! empty( $settings['pin_color'] ) ? $settings['pin_color'] : '#e23b3b',
			'pinHeight'         => isset( $settings['pin_height']['size'] ) ? (float) $settings['pin_height']['size'] : 36,
			'pinDotColor'       => ! empty( $settings['pin_dot_color'] ) ? $settings['pin_dot_color'] : '#8c1c1c',
			'pinSize'           => isset( $settings['pin_size']['size'] ) ? (float) $settings['pin_size']['size'] : 9,
			'pinBorderColor'    => ! empty( $settings['pin_border_color'] ) ? $settings['pin_border_color'] : '#ffffff',
			'pinBorderWidth'    => isset( $settings['pin_border_width']['size'] ) ? (float) $settings['pin_border_width']['size'] : 2,
			'clusterColor'      => ! empty( $settings['cluster_color'] ) ? $settings['cluster_color'] : '#2b7bff',
			'clusterColorLarge' => ! empty( $settings['cluster_color_large'] ) ? $settings['cluster_color_large'] : '#e23b3b',
			'clusterThreshold'  => ! empty( $settings['cluster_threshold'] ) ? (int) $settings['cluster_threshold'] : 10,
			'clusterOpacity'    => ( isset( $settings['cluster_opacity'] ) && '' !== $settings['cluster_opacity'] ) ? (float) $settings['cluster_opacity'] : 0.9,
			'clusterSize'       => isset( $settings['cluster_size']['size'] ) ? (float) $settings['cluster_size']['size'] : 16,
			'clusterTextColor'  => ! empty( $settings['cluster_text_color'] ) ? $settings['cluster_text_color'] : '#ffffff',
			'clusterTextSize'   => isset( $settings['cluster_text_size']['size'] ) ? (float) $settings['cluster_text_size']['size'] : 13,
			'labelFont'         => ! empty( $settings['label_font'] ) ? $settings['label_font'] : '',
			'labelSizeScale'    => isset( $settings['label_size_scale']['size'] ) ? (float) $settings['label_size_scale']['size'] : 1,
			'labelColor'        => ! empty( $settings['label_color'] ) ? $settings['label_color'] : '',
			'labelHalo'         => ! empty( $settings['label_halo_color'] ) ? $settings['label_halo_color'] : '',
		);

		$config = array(
			'points'    => $points,
			'cluster'   => $cluster,
			'tiles'     => $tiles,
			'zoom'      => $zoom,
			'clickZoom' => isset( $settings['sidebar_click_zoom'] ) ? (int) $settings['sidebar_click_zoom'] : 14,
			'style'     => $style,
		);

		$show_sidebar = ( 'yes' === ( $settings['show_sidebar'] ?? 'yes' ) );
		$sidebar_pos  = ! empty( $settings['sidebar_position'] ) ? $settings['sidebar_position'] : 'left';
		?>
		<div
			class="llocator-wrap llocator-pos-<?php echo esc_attr( $sidebar_pos ); ?><?php echo $show_sidebar ? ' llocator-has-sidebar' : ''; ?>"
			style="--llocator-h: <?php echo (int) $height; ?>px;">

			<?php if ( $show_sidebar ) : ?>
				<div class="llocator-sidebar">
					<?php foreach ( $points as $i => $p ) : ?>
						<div class="llocator-item" role="button" tabindex="0" data-llocator-idx="<?php echo (int) $i; ?>">
							<?php if ( '' !== $p['name'] ) : ?>
								<h4 class="llocator-item-name">
									<?php if ( '' !== $p['url'] ) : ?>
										<a href="<?php echo esc_url( $p['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $p['name'] ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $p['name'] ); ?>
									<?php endif; ?>
								</h4>
							<?php endif; ?>
							<?php if ( '' !== $p['address'] ) : ?>
								<div class="llocator-item-addr"><?php echo nl2br( esc_html( $p['address'] ) ); ?></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div
				id="<?php echo esc_attr( $map_id ); ?>"
				class="llocator-map"
				data-llocator="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			</div>
		</div>
		<?php
	}
}
