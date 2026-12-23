<?php
/**
 * Plugin Name:       Fasetka 3D Viewer
 * Plugin URI:        https://fasetka.com/embed
 * Description:       Shows STL, STEP, OBJ, GLB, FBX and other 3D files on your pages and in WooCommerce products. Pick a file in the media library, no code.
 * Version:           1.0.3
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Fasetka
 * Author URI:        https://fasetka.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       fasetka-3d-viewer
 * Domain Path:       /languages
 *
 * @package Fasetka3DViewer
 */

defined( 'ABSPATH' ) || exit;

const FASETKA_3D_VERSION = '1.0.0';

/** Extension => type. Text formats that start with "<" are left out on purpose, see fasetka_3d_check_file(). */
function fasetka_3d_types() {
	return array(
		'stl'     => 'model/stl',
		'step'    => 'model/step',
		'stp'     => 'model/step',
		'igs'     => 'model/iges',
		'iges'    => 'model/iges',
		'obj'     => 'model/obj',
		'mtl'     => 'model/mtl',
		'ply'     => 'application/x-ply',
		'glb'     => 'model/gltf-binary',
		'3mf'     => 'model/3mf',
		'fbx'     => 'application/x-fbx',
		'3ds'     => 'application/x-3ds',
		'fasetka' => 'application/x-fasetka',
	);
}

/** What browsers call the same files: they ask the visitor's system. The editor compares these before it uploads. */
function fasetka_3d_other_types() {
	return array(
		'application/vnd.ms-pki.stl',
		'application/sla',
		'model/x.stl-binary',
		'model/x.stl-ascii',
		'application/step',
		'application/iges',
		'application/x-tgif',
		'image/x-3ds',
		'application/vnd.ms-package.3dmanufacturing-3dmodel+xml',
		'application/octet-stream',
	);
}

add_action(
	'init',
	function () {
		load_plugin_textdomain( 'fasetka-3d-viewer', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

		/**
		 * The address of the viewer's script.
		 *
		 * @param string $url https://embed.fasetka.com/v1/embed.js
		 */
		$script = apply_filters( 'fasetka_3d_viewer_script', 'https://embed.fasetka.com/v1/embed.js' );
		// No ?ver=: the address already carries the version, /v1/.
		wp_register_script( 'fasetka-3d-viewer', $script, array(), null, array( 'strategy' => 'async' ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_register_script(
			'fasetka-3d-viewer-block',
			plugins_url( 'block/editor.js', __FILE__ ),
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
			FASETKA_3D_VERSION,
			true
		);
		wp_localize_script(
			'fasetka-3d-viewer-block',
			'fasetka3dViewer',
			array(
				'types'   => array_values( array_unique( array_merge( array_diff_key( fasetka_3d_types(), array( 'mtl' => 1 ) ), fasetka_3d_other_types() ) ) ),
				'accept'  => '.' . implode( ',.', array_keys( fasetka_3d_types() ) ),
				'buttons' => fasetka_3d_buttons(),
				'text'    => array(
					'buttons'    => __( 'Buttons', 'fasetka-3d-viewer' ),
					'title'      => __( '3D model', 'fasetka-3d-viewer' ),
					'intro'      => __( 'Upload a 3D file or choose one from the media library: STL, STEP, OBJ, GLB, FBX, 3MF, PLY.', 'fasetka-3d-viewer' ),
					'replace'    => __( 'Replace', 'fasetka-3d-viewer' ),
					'view'       => __( 'View', 'fasetka-3d-viewer' ),
					'popup'      => __( 'Show a link that opens the model over the page', 'fasetka-3d-viewer' ),
					'linkText'   => __( 'Link text', 'fasetka-3d-viewer' ),
					'theme'      => __( 'Theme', 'fasetka-3d-viewer' ),
					'auto'       => __( 'As on the visitor\'s device', 'fasetka-3d-viewer' ),
					'light'      => __( 'Light', 'fasetka-3d-viewer' ),
					'dark'       => __( 'Dark', 'fasetka-3d-viewer' ),
					'height'     => __( 'Height in pixels (0 = by the width)', 'fasetka-3d-viewer' ),
					'autorotate' => __( 'Turn by itself', 'fasetka-3d-viewer' ),
					'grid'       => __( 'Grid with sizes', 'fasetka-3d-viewer' ),
					'load'       => __( 'Load only after a click', 'fasetka-3d-viewer' ),
					'color'      => __( 'Colours', 'fasetka-3d-viewer' ),
					'model'      => __( 'Model without its own colours', 'fasetka-3d-viewer' ),
					'background' => __( 'Background', 'fasetka-3d-viewer' ),
					'clear'      => __( 'Transparent: no background, the page shows through', 'fasetka-3d-viewer' ),
					'default'    => fasetka_3d_link_text(),
				),
			)
		);
		register_block_type( __DIR__ . '/block', array( 'render_callback' => 'fasetka_3d_html' ) );
		add_shortcode( 'fasetka', 'fasetka_3d_shortcode' );
	}
);

/** The buttons an owner can choose, in the viewer's order. */
function fasetka_3d_buttons() {
	return array(
		'views'      => __( 'Sides', 'fasetka-3d-viewer' ),
		'modes'      => __( 'Look: solid, wireframe, X-ray', 'fasetka-3d-viewer' ),
		'color'      => __( 'Colour', 'fasetka-3d-viewer' ),
		'material'   => __( 'Material: metal, plastic, glass, rubber', 'fasetka-3d-viewer' ),
		'section'    => __( 'Section', 'fasetka-3d-viewer' ),
		'explode'    => __( 'Take apart', 'fasetka-3d-viewer' ),
		'measure'    => __( 'Measure', 'fasetka-3d-viewer' ),
		'grid'       => __( 'Grid', 'fasetka-3d-viewer' ),
		'turn'       => __( 'Turning', 'fasetka-3d-viewer' ),
		'zoom'       => __( 'Zoom', 'fasetka-3d-viewer' ),
		'shot'       => __( 'Screenshot', 'fasetka-3d-viewer' ),
		'download'   => __( 'Download the file', 'fasetka-3d-viewer' ),
		'ar'         => __( 'In your room (AR, on a phone)', 'fasetka-3d-viewer' ),
		'info'       => __( 'About the model', 'fasetka-3d-viewer' ),
		'reset'      => __( 'First view', 'fasetka-3d-viewer' ),
		'full'       => __( 'Full screen', 'fasetka-3d-viewer' ),
	);
}

function fasetka_3d_link_text() {
	return __( 'View in 3D', 'fasetka-3d-viewer' );
}

/**
 * The viewer or the link. Same names as in the block (block.json).
 *
 * @param array $a url, id, popup, linkText, theme, color, background, transparent, height, autorotate, grid, planes (a list of x, y, z), loadOnClick, controls (a list).
 * @return string HTML
 */
function fasetka_3d_html( $a ) {
	$url = ! empty( $a['id'] ) ? wp_get_attachment_url( (int) $a['id'] ) : '';   // follows a file after the site moved
	if ( ! $url ) {
		$url = isset( $a['url'] ) ? $a['url'] : '';
	}
	$url = esc_url( $url, array( 'http', 'https' ) );
	if ( ! $url ) {
		return '';
	}
	$options = array();
	if ( isset( $a['theme'] ) && in_array( $a['theme'], array( 'dark', 'auto' ), true ) ) {
		$options['theme'] = $a['theme'];
	}
	foreach ( array( 'color', 'background' ) as $name ) {
		$value = isset( $a[ $name ] ) ? sanitize_hex_color( $a[ $name ] ) : '';
		if ( $value ) {
			$options[ $name ] = $value;
		}
	}
	if ( ! empty( $a['transparent'] ) ) {
		$options['background'] = 'transparent';
	}
	foreach ( array( 'autorotate', 'grid' ) as $name ) {
		if ( ! empty( $a[ $name ] ) ) {
			$options[ $name ] = '1';
		}
	}
	if ( isset( $options['grid'], $a['planes'] ) && is_array( $a['planes'] ) ) {
		$planes = array_intersect( array( 'x', 'y', 'z' ), $a['planes'] );
		if ( $planes ) {
			$options['grid'] = implode( ' ', $planes );
		} else {
			unset( $options['grid'] );
		}
	}
	// Not set: the viewer's usual three. An empty list: no buttons.
	if ( isset( $a['controls'] ) && is_array( $a['controls'] ) ) {
		$names               = array_intersect( array_keys( fasetka_3d_buttons() ), $a['controls'] );
		$options['controls'] = $names ? implode( ' ', $names ) : 'false';
	}
	$options['lang'] = str_replace( '_', '-', determine_locale() );
	wp_enqueue_script( 'fasetka-3d-viewer' );

	$popup = ! empty( $a['popup'] );
	$attrs = '';
	foreach ( $options as $name => $value ) {
		$attrs .= sprintf( ' %s%s="%s"', $popup ? 'data-' : '', $name, esc_attr( $value ) );
	}
	$text = isset( $a['linkText'] ) && '' !== trim( $a['linkText'] ) ? $a['linkText'] : fasetka_3d_link_text();
	if ( $popup ) {
		return sprintf( '<p class="fasetka-3d-link"><a href="%s" data-fasetka%s>%s</a></p>', $url, $attrs, esc_html( $text ) );
	}
	$height = isset( $a['height'] ) ? min( 2000, absint( $a['height'] ) ) : 0;
	if ( $height ) {
		$attrs .= sprintf( ' style="height:%dpx;aspect-ratio:auto"', $height );
	}
	if ( ! empty( $a['loadOnClick'] ) ) {
		$attrs .= ' load="click"';
	}
	// The link between the tags is what a visitor without JavaScript gets.
	return sprintf( '<fasetka-viewer%s><a href="%s">%s</a></fasetka-viewer>', $attrs, $url, esc_html( $text ) );
}

/** [fasetka src="…" popup text="…" theme="dark" color="#E0763A" background="#fff" height="400" autorotate grid="x y z" controls="views modes full"] */
function fasetka_3d_shortcode( $atts ) {
	$atts = (array) $atts;
	foreach ( array( 'popup', 'autorotate', 'grid' ) as $name ) {   // written without a value
		$at = array_search( $name, $atts, true );
		if ( is_int( $at ) ) {
			$atts[ $name ] = '1';
		}
	}
	$a             = shortcode_atts(
		array(
			'src'        => '',
			'id'         => 0,
			'popup'      => '',
			'text'       => '',
			'theme'      => '',
			'color'      => '',
			'background' => '',
			'height'     => 0,
			'autorotate' => '',
			'grid'       => '',
			'load'       => '',
			'controls'   => '',
		),
		$atts,
		'fasetka'
	);
	$a['url']      = $a['src'];
	$a['linkText'] = $a['text'];
	$planes = array_intersect( array( 'x', 'y', 'z' ), wp_parse_list( strtolower( 'all' === $a['grid'] ? 'x y z' : $a['grid'] ) ) );
	if ( $planes ) {   // grid without them: the viewer's own two
		$a['planes'] = $planes;
	}
	foreach ( array( 'popup', 'autorotate', 'grid' ) as $name ) {
		$a[ $name ] = wp_validate_boolean( $a[ $name ] );
	}
	$a['loadOnClick'] = 'click' === $a['load'];
	$a['transparent'] = 'transparent' === strtolower( trim( $a['background'] ) );
	$names            = wp_parse_list( strtolower( $a['controls'] ) );
	if ( in_array( 'all', $names, true ) ) {
		$names = array_keys( fasetka_3d_buttons() );
	}
	$a['controls'] = $names ? $names : null;   // "false" is not a button, so it leaves none
	return fasetka_3d_html( $a );
}

// ---- 3D files in the media library ----

add_filter(
	'upload_mimes',
	function ( $mimes ) {
		return $mimes + fasetka_3d_types();
	}
);

add_filter(
	'block_editor_settings_all',
	function ( $settings ) {
		if ( ! empty( $settings['allowedMimeTypes'] ) ) {
			foreach ( fasetka_3d_other_types() as $i => $type ) {
				$settings['allowedMimeTypes'][ 'fasetka-' . $i ] = $type;   // only the editor's own check; the server has the last word
			}
		}
		return $settings;
	}
);

/**
 * WordPress compares a file's extension with what PHP takes its content for, and PHP does not know 3D files.
 * So they are let in by extension, except a page in disguise: many servers send these files without a type, and a
 * browser would then run it as HTML on this site. None of the listed formats starts with "<".
 */
function fasetka_3d_check_file( $data, $file, $filename, $mimes ) {
	$ext   = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
	$types = fasetka_3d_types();
	if ( ! isset( $types[ $ext ] ) || ( is_array( $mimes ) && ! isset( $mimes[ $ext ] ) ) ) {
		return $data;
	}
	$head = is_readable( $file ) ? (string) file_get_contents( $file, false, null, 0, 1024 ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$head = ltrim( str_replace( "\0", '', $head ), "\xEF\xBB\xBF\xFE\xFF \t\r\n\x0B\x0C" );
	if ( '' === $head || '<' === $head[0] ) {
		return array( 'ext' => false, 'type' => false, 'proper_filename' => false );
	}
	return array( 'ext' => $ext, 'type' => $types[ $ext ], 'proper_filename' => false );
}
add_filter( 'wp_check_filetype_and_ext', 'fasetka_3d_check_file', 10, 4 );

// ---- WooCommerce: a "3D" tab on the product's page ----

add_action(
	'woocommerce_product_options_general_product_data',
	function () {
		wp_enqueue_media();
		echo '<div class="options_group show_if_simple show_if_variable show_if_external show_if_grouped">';
		woocommerce_wp_text_input(
			array(
				'id'          => '_fasetka_3d_model',
				'label'       => __( '3D model', 'fasetka-3d-viewer' ),
				'placeholder' => 'https://',
				'data_type'   => 'url',
				'description' => __( 'The file opens in a "3D model" tab on the product\'s page.', 'fasetka-3d-viewer' ),
				'desc_tip'    => true,
			)
		);
		printf( '<p class="form-field"><button type="button" class="button" id="fasetka-3d-pick">%s</button></p></div>', esc_html__( 'Choose a 3D file', 'fasetka-3d-viewer' ) );
		wp_print_inline_script_tag(
			'document.getElementById("fasetka-3d-pick").addEventListener("click", function () {
				var frame = wp.media({ multiple: false });
				frame.on("select", function () {
					var input = document.getElementById("_fasetka_3d_model");
					input.value = frame.state().get("selection").first().toJSON().url;
					input.dispatchEvent(new Event("change", { bubbles: true }));
				});
				frame.open();
			});'
		);
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		// WooCommerce has checked the nonce and the right to edit the product before this action.
		if ( isset( $_POST['_fasetka_3d_model'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$product->update_meta_data( '_fasetka_3d_model', esc_url_raw( wp_unslash( $_POST['_fasetka_3d_model'] ), array( 'http', 'https' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}
	}
);

add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		global $product;
		$url = $product instanceof WC_Product ? $product->get_meta( '_fasetka_3d_model' ) : '';
		if ( $url ) {
			$tabs['fasetka_3d'] = array(
				'title'    => __( '3D model', 'fasetka-3d-viewer' ),
				'priority' => 15,
				'callback' => function () use ( $url ) {
					echo fasetka_3d_html( array( 'url' => $url ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
				},
			);
		}
		return $tabs;
	}
);
