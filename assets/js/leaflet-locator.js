/* Map Locator — frontend glue.
 * Renders a free, Google-style vector map (MapLibre GL + OpenFreeMap tiles, no
 * API key) with clustered points and always-English labels. Reads JSON config
 * from each .llocator-map[data-llocator] element.
 */
( function () {
	'use strict';

	// Free OpenFreeMap vector styles — no API key, no usage limits.
	var STYLES = {
		liberty: 'https://tiles.openfreemap.org/styles/liberty',
		bright: 'https://tiles.openfreemap.org/styles/bright',
		positron: 'https://tiles.openfreemap.org/styles/positron'
	};

	function escapeHtml( str ) {
		return String( str == null ? '' : str ).replace( /[&<>"']/g, function ( c ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
		} );
	}

	function buildPopup( p ) {
		var html = '';
		if ( p.name ) {
			html += '<strong class="llocator-pop-name">' + escapeHtml( p.name ) + '</strong>';
		}
		if ( p.address ) {
			html += '<div class="llocator-pop-addr">' + escapeHtml( p.address ) + '</div>';
		}
		if ( p.desc ) {
			// desc is already sanitized server-side (wp_kses_post).
			html += '<div class="llocator-pop-desc">' + p.desc + '</div>';
		}
		if ( p.url ) {
			html += '<a class="llocator-pop-link" href="' + escapeHtml( p.url ) + '" target="_blank" rel="noopener">View more &rarr;</a>';
		}
		return html || '&nbsp;';
	}

	// Force every label layer to render in English (falls back to romanized /
	// local name only when an English name is unavailable), and apply the
	// user's label font / size / color / halo customizations.
	function styleLabels( map, s ) {
		var layers = ( map.getStyle() && map.getStyle().layers ) || [];
		var english = [ 'coalesce', [ 'get', 'name:en' ], [ 'get', 'name:latin' ], [ 'get', 'name_int' ], [ 'get', 'name' ] ];
		layers.forEach( function ( layer ) {
			if ( ! ( layer.layout && layer.layout['text-field'] ) ) {
				return;
			}
			// Only touch layers whose text comes from a place/street name.
			// Skipping e.g. highway shields ('ref') keeps them from turning
			// into empty white pills.
			var tf = layer.layout['text-field'];
			var tfStr = ( typeof tf === 'string' ) ? tf : JSON.stringify( tf );
			if ( tfStr.indexOf( 'name' ) === -1 ) {
				return;
			}
			var id = layer.id;
			try { map.setLayoutProperty( id, 'text-field', english ); } catch ( e ) {}

			if ( s.labelFont ) {
				try { map.setLayoutProperty( id, 'text-font', [ s.labelFont ] ); } catch ( e ) {}
			}
			if ( s.labelSizeScale && s.labelSizeScale !== 1 ) {
				var ts = layer.layout['text-size'];
				if ( ts === undefined ) { ts = 16; }
				try { map.setLayoutProperty( id, 'text-size', [ '*', s.labelSizeScale, ts ] ); } catch ( e ) {}
			}
			if ( s.labelColor ) {
				try { map.setPaintProperty( id, 'text-color', s.labelColor ); } catch ( e ) {}
			}
			if ( s.labelHalo ) {
				try { map.setPaintProperty( id, 'text-halo-color', s.labelHalo ); } catch ( e ) {}
			}
		} );
	}

	// Google-style teardrop pin as an SVG image (drawn at 2x for retina).
	function pinSvg( color, dotColor, stroke, strokeW, size ) {
		var px = size * 2;
		return '<svg xmlns="http://www.w3.org/2000/svg" width="' + px + '" height="' + px + '" viewBox="0 0 24 24">' +
			'<path d="M12 1.5C7.6 1.5 4 5.1 4 9.5c0 5.9 8 13 8 13s8-7.1 8-13c0-4.4-3.6-8-8-8z" fill="' + color + '"' +
			( strokeW > 0 ? ' stroke="' + stroke + '" stroke-width="' + ( strokeW * 0.7 ) + '"' : '' ) + '/>' +
			'<circle cx="12" cy="9.5" r="3" fill="' + dotColor + '"/>' +
			'</svg>';
	}

	function initMap( el ) {
		if ( el.dataset.llocatorReady === '1' ) {
			return;
		}
		var cfg;
		try {
			cfg = JSON.parse( el.getAttribute( 'data-llocator' ) );
		} catch ( e ) {
			return;
		}
		// Use the maplibregl instance from the element's own window. In the
		// Elementor editor this code can run in the editor window while the
		// element lives in the preview iframe — a cross-realm mix that makes
		// MapLibre's instanceof checks fail ("Invalid type: 'container'").
		var win = ( el.ownerDocument && el.ownerDocument.defaultView ) || window;
		var GL = win.maplibregl || window.maplibregl;
		if ( ! cfg || ! cfg.points || ! cfg.points.length || ! GL ) {
			return;
		}
		el.dataset.llocatorReady = '1';

		var features = cfg.points.map( function ( p ) {
			return {
				type: 'Feature',
				geometry: { type: 'Point', coordinates: [ p.lng, p.lat ] },
				properties: p
			};
		} );

		var map = new GL.Map( {
			container: el,
			style: STYLES[ cfg.tiles ] || STYLES.liberty,
			center: features[0].geometry.coordinates,
			zoom: 2,
			attributionControl: true
		} );

		map.addControl( new GL.NavigationControl( { showCompass: false } ), 'top-left' );
		// Don't hijack page scroll; user can still drag/zoom with controls.
		map.scrollZoom.disable();

		var s = cfg.style || {};
		var pinStyle = s.pinStyle || 'pin';
		var pinColor = s.pinColor || '#e23b3b';
		var pinHeight = ( s.pinHeight != null ) ? s.pinHeight : 36;
		var pinDotColor = s.pinDotColor || '#8c1c1c';
		var pinSize = ( s.pinSize != null ) ? s.pinSize : 9;
		var pinBorderColor = s.pinBorderColor || '#ffffff';
		var pinBorderWidth = ( s.pinBorderWidth != null ) ? s.pinBorderWidth : 2;
		var clusterColor = s.clusterColor || '#2b7bff';
		var clusterColorLarge = s.clusterColorLarge || '#e23b3b';
		var clusterThreshold = ( s.clusterThreshold != null && s.clusterThreshold > 1 ) ? s.clusterThreshold : 10;
		var clusterOpacity = ( s.clusterOpacity != null ) ? s.clusterOpacity : 0.9;
		var clusterBase = ( s.clusterSize != null ) ? s.clusterSize : 16;
		var clusterTextColor = s.clusterTextColor || '#ffffff';
		var clusterTextSize = ( s.clusterTextSize != null ) ? s.clusterTextSize : 13;

		// Small clusters one color, big clusters another (Google-style blue → red).
		var clusterColorExpr = [ 'step', [ 'get', 'point_count' ], clusterColor, clusterThreshold, clusterColorLarge ];

		// Popup helper reused by marker clicks and sidebar clicks.
		var activePopup = null;
		function openPopup( lngLat, props ) {
			if ( activePopup ) {
				activePopup.remove();
			}
			activePopup = new GL.Popup( {
				maxWidth: '280px',
				offset: ( pinStyle === 'pin' ) ? [ 0, -pinHeight ] : 12,
				// Don't focus the close button on open — the browser scrolls
				// focused elements into view, which jolts the page.
				focusAfterOpen: false
			} )
				.setLngLat( lngLat )
				.setHTML( buildPopup( props ) )
				.addTo( map );
			return activePopup;
		}

		map.on( 'load', function () {
			styleLabels( map, s );

			map.addSource( 'llocator-pts', {
				type: 'geojson',
				data: { type: 'FeatureCollection', features: features },
				cluster: !! cfg.cluster,
				clusterRadius: 50,
				clusterMaxZoom: 14
			} );

			// Cluster bubbles (the numbered circles with a soft halo ring).
			map.addLayer( {
				id: 'llocator-clusters',
				type: 'circle',
				source: 'llocator-pts',
				filter: [ 'has', 'point_count' ],
				paint: {
					'circle-color': clusterColorExpr,
					'circle-opacity': clusterOpacity,
					'circle-radius': [ 'step', [ 'get', 'point_count' ], clusterBase, 10, clusterBase + 6, 50, clusterBase + 14 ],
					'circle-stroke-width': 6,
					'circle-stroke-color': clusterColorExpr,
					'circle-stroke-opacity': 0.3
				}
			} );

			map.addLayer( {
				id: 'llocator-cluster-count',
				type: 'symbol',
				source: 'llocator-pts',
				filter: [ 'has', 'point_count' ],
				layout: {
					'text-field': [ 'get', 'point_count_abbreviated' ],
					'text-font': [ 'Noto Sans Bold' ],
					'text-size': clusterTextSize
				},
				paint: { 'text-color': clusterTextColor }
			} );

			// Individual (unclustered) points — teardrop pin image or plain dot.
			if ( pinStyle === 'pin' ) {
				// Create the image in the element's own document so it belongs
				// to the same realm as the map (editor iframe safety).
				var img = el.ownerDocument.createElement( 'img' );
				img.width = pinHeight * 2;
				img.height = pinHeight * 2;
				img.onload = function () {
					if ( ! map.hasImage( 'llocator-pin' ) ) {
						map.addImage( 'llocator-pin', img, { pixelRatio: 2 } );
					}
					map.addLayer( {
						id: 'llocator-unclustered',
						type: 'symbol',
						source: 'llocator-pts',
						filter: [ '!', [ 'has', 'point_count' ] ],
						layout: {
							'icon-image': 'llocator-pin',
							'icon-size': 1,
							'icon-anchor': 'bottom',
							'icon-allow-overlap': true
						}
					} );
					bindPointEvents();
				};
				img.src = 'data:image/svg+xml;charset=utf-8,' +
					encodeURIComponent( pinSvg( pinColor, pinDotColor, pinBorderColor, pinBorderWidth, pinHeight ) );
			} else {
				map.addLayer( {
					id: 'llocator-unclustered',
					type: 'circle',
					source: 'llocator-pts',
					filter: [ '!', [ 'has', 'point_count' ] ],
					paint: {
						'circle-color': pinColor,
						'circle-radius': pinSize,
						'circle-stroke-width': pinBorderWidth,
						'circle-stroke-color': pinBorderColor
					}
				} );
				bindPointEvents();
			}

			// Fit the view to all points.
			if ( features.length === 1 ) {
				map.setCenter( features[0].geometry.coordinates );
				map.setZoom( cfg.zoom || 13 );
			} else {
				var bounds = new GL.LngLatBounds();
				features.forEach( function ( f ) { bounds.extend( f.geometry.coordinates ); } );
				map.fitBounds( bounds, { padding: 60, maxZoom: 14, duration: 0 } );
			}

			// Click a cluster -> zoom in to expand it.
			map.on( 'click', 'llocator-clusters', function ( e ) {
				var feats = map.queryRenderedFeatures( e.point, { layers: [ 'llocator-clusters' ] } );
				if ( ! feats.length ) { return; }
				var clusterId = feats[0].properties.cluster_id;
				map.getSource( 'llocator-pts' ).getClusterExpansionZoom( clusterId ).then( function ( zoom ) {
					map.easeTo( { center: feats[0].geometry.coordinates, zoom: zoom } );
				} );
			} );

			map.on( 'mouseenter', 'llocator-clusters', function () { map.getCanvas().style.cursor = 'pointer'; } );
			map.on( 'mouseleave', 'llocator-clusters', function () { map.getCanvas().style.cursor = ''; } );

			// Point layer events are bound once the layer exists (the teardrop
			// image loads asynchronously).
			function bindPointEvents() {
				map.on( 'click', 'llocator-unclustered', function ( e ) {
					var f = e.features[0];
					var coords = f.geometry.coordinates.slice();
					// Keep popup anchored when the map wraps across the antimeridian.
					while ( Math.abs( e.lngLat.lng - coords[0] ) > 180 ) {
						coords[0] += e.lngLat.lng > coords[0] ? 360 : -360;
					}
					openPopup( coords, f.properties );
				} );
				map.on( 'mouseenter', 'llocator-unclustered', function () { map.getCanvas().style.cursor = 'pointer'; } );
				map.on( 'mouseleave', 'llocator-unclustered', function () { map.getCanvas().style.cursor = ''; } );
			}
			// Fix sizing if the map started hidden (tabs/accordions/editor).
			setTimeout( function () { map.resize(); }, 250 );
		} );

		// ---- Sidebar (location list) interaction ----
		var wrap = el.closest( '.llocator-wrap' );
		if ( wrap ) {
			wrap.querySelectorAll( '.llocator-item' ).forEach( function ( item ) {
				function activate() {
					var idx = parseInt( item.getAttribute( 'data-llocator-idx' ), 10 );
					var p = cfg.points[ idx ];
					if ( ! p ) { return; }
					wrap.querySelectorAll( '.llocator-item.is-active' ).forEach( function ( n ) {
						n.classList.remove( 'is-active' );
					} );
					item.classList.add( 'is-active' );
					map.flyTo( {
						center: [ p.lng, p.lat ],
						zoom: Math.max( map.getZoom(), cfg.clickZoom || 14 )
					} );
					openPopup( [ p.lng, p.lat ], p );
				}
				item.addEventListener( 'click', function ( e ) {
					var a = e.target.closest( 'a' );
					if ( a ) {
						var href = a.getAttribute( 'href' );
						// Real links work normally; '#' placeholders would
						// jump to the top of the page, so treat those clicks
						// as a normal item click instead.
						if ( href && href.charAt( 0 ) !== '#' ) { return; }
						e.preventDefault();
					}
					activate();
				} );
				item.addEventListener( 'keydown', function ( e ) {
					if ( e.key === 'Enter' || e.key === ' ' ) {
						e.preventDefault();
						activate();
					}
				} );
			} );
		}
	}

	function initAll() {
		document.querySelectorAll( '.llocator-map[data-llocator]' ).forEach( initMap );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}

	// Elementor editor + frontend: (re)initialize each time a widget is rendered.
	function bindElementor() {
		if ( ! window.elementorFrontend || ! elementorFrontend.hooks ) {
			return false;
		}
		elementorFrontend.hooks.addAction( 'frontend/element_ready/leaflet_locator.default', function ( $scope ) {
			var root = ( $scope && $scope[0] ) ? $scope[0] : document;
			root.querySelectorAll( '.llocator-map[data-llocator]' ).forEach( initMap );
		} );
		return true;
	}

	// If Elementor already finished initializing before this script ran, bind
	// immediately; otherwise wait for its init event. (The old code only waited
	// for the event, which is often missed in the editor.)
	if ( ! bindElementor() && window.jQuery ) {
		jQuery( window ).on( 'elementor/frontend/init', bindElementor );
	}
} )();
