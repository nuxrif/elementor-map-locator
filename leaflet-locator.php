<?php
/**
 * Plugin Name: Map Locator (No-API-Key Map for Elementor)
 * Description: Show multiple business addresses as clustered points on a free, Google-style map (MapLibre GL + OpenFreeMap vector tiles) with always-English labels. Fully customizable pins, clusters, labels and popups. No Google/paid map API key required. Addresses are geocoded once via Nominatim and cached.
 * Version: 1.3.6
 * Plugin URI: https://adash.io/
 * Author: adash.io
 * Author URI: https://adash.io/
 * Text Domain: leaflet-locator
 * Requires Plugins: elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'LLOCATOR_VERSION', '1.3.6' );
define( 'LLOCATOR_PATH', plugin_dir_path( __FILE__ ) );
define( 'LLOCATOR_URL', plugin_dir_url( __FILE__ ) );

/**
 * Geocode an address string to lat/lng using the free Nominatim (OpenStreetMap)
 * service. The result is cached in a WordPress transient so each unique address
 * is only ever requested once — this keeps us well within Nominatim's usage
 * policy (max 1 request/second, no bulk geocoding).
 *
 * @param string $address Human address or business name + address.
 * @return array|false ['lat' => float, 'lng' => float] or false on failure.
 */
function llocator_geocode( $address ) {
	$address = trim( wp_strip_all_tags( (string) $address ) );
	if ( '' === $address ) {
		return false;
	}

	$cache_key = 'llocator_geo_' . md5( $address );
	$cached    = get_transient( $cache_key );

	if ( false !== $cached ) {
		// 'none' marks a previously-failed lookup so we don't retry constantly.
		return is_array( $cached ) ? $cached : false;
	}

	$url = add_query_arg(
		array(
			'q'      => rawurlencode( $address ),
			'format' => 'json',
			'limit'  => 1,
		),
		'https://nominatim.openstreetmap.org/search'
	);

	$response = wp_remote_get(
		$url,
		array(
			'timeout' => 15,
			'headers' => array(
				// Nominatim requires an identifying User-Agent / Referer.
				'User-Agent' => 'LeafletLocatorWP/' . LLOCATOR_VERSION . ' (' . home_url() . ')',
				'Referer'    => home_url(),
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return false; // Network error: don't cache, allow a retry next load.
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( ! empty( $body[0]['lat'] ) && ! empty( $body[0]['lon'] ) ) {
		$coords = array(
			'lat' => (float) $body[0]['lat'],
			'lng' => (float) $body[0]['lon'],
		);
		// Cache successful lookups for 6 months.
		set_transient( $cache_key, $coords, 6 * MONTH_IN_SECONDS );
		return $coords;
	}

	// Cache the miss for a day to avoid hammering on a bad address.
	set_transient( $cache_key, 'none', DAY_IN_SECONDS );
	return false;
}

/**
 * Register frontend assets (Leaflet + MarkerCluster from CDN + our glue code).
 */
function llocator_register_assets() {
	// MapLibre GL JS — free, open-source vector map engine (no API key).
	wp_register_style( 'maplibre-gl', 'https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css', array(), '4.7.1' );
	wp_register_script( 'maplibre-gl', 'https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js', array(), '4.7.1', true );

	// Default sidebar typography: Cormorant Garamond (titles) + Baskervville (body).
	wp_register_style(
		'llocator-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Baskervville&display=swap',
		array(),
		LLOCATOR_VERSION
	);

	// Our widget glue code + styles.
	wp_register_style( 'llocator', LLOCATOR_URL . 'assets/css/leaflet-locator.css', array( 'maplibre-gl', 'llocator-fonts' ), LLOCATOR_VERSION );
	wp_register_script( 'llocator', LLOCATOR_URL . 'assets/js/leaflet-locator.js', array( 'maplibre-gl' ), LLOCATOR_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'llocator_register_assets' );

/**
 * In the Elementor editor preview, widgets are rendered by the editor's JS,
 * so get_script_depends() never gets a chance to load our assets. Enqueue
 * them directly so the map is live while editing. 'llocator' pulls in
 * MapLibre and the fonts via its dependency chain.
 */
function llocator_preview_enqueue_assets() {
	llocator_register_assets();
	wp_enqueue_style( 'llocator' );
	wp_enqueue_script( 'llocator' );
}
add_action( 'elementor/preview/enqueue_styles', 'llocator_preview_enqueue_assets' );
add_action( 'elementor/preview/enqueue_scripts', 'llocator_preview_enqueue_assets' );

/**
 * Fallback for the same problem: if the preview-specific hooks above don't
 * fire (varies between Elementor versions/setups), detect preview mode
 * directly during the normal wp_enqueue_scripts pass.
 */
function llocator_maybe_enqueue_preview() {
	if ( class_exists( '\Elementor\Plugin' )
		&& \Elementor\Plugin::$instance->preview
		&& \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		llocator_preview_enqueue_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'llocator_maybe_enqueue_preview', 20 );

/**
 * Register the Elementor widget.
 */
function llocator_register_widget( $widgets_manager ) {
	require_once LLOCATOR_PATH . 'widgets/class-leaflet-locator-widget.php';
	$widgets_manager->register( new \Leaflet_Locator_Widget() );
}
add_action( 'elementor/widgets/register', 'llocator_register_widget' );

/**
 * Friendly admin notice if Elementor is not active.
 */
function llocator_check_elementor() {
	if ( did_action( 'elementor/loaded' ) ) {
		return;
	}
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-warning"><p><strong>Leaflet Locator</strong> needs the <strong>Elementor</strong> plugin to be installed and active.</p></div>';
		}
	);
}
add_action( 'plugins_loaded', 'llocator_check_elementor' );
