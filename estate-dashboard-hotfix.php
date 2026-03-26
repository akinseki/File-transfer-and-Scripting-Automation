<?php
/**
 * Estate API hotfix for admin dashboard script loading.
 *
 * Drop this into your plugin and include it, or merge the functions into
 * your dashboard endpoint file.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Find admin-dashboard.js whether this file is in plugin root or /endpoints.
 *
 * @return array{path:string,url:string,ver:int}|null
 */
function estate_api_find_dashboard_js_asset() {
	$candidates = array(
		array(
			'path' => plugin_dir_path( __FILE__ ) . 'js/admin-dashboard.js',
			'url'  => plugin_dir_url( __FILE__ ) . 'js/admin-dashboard.js',
		),
		array(
			'path' => plugin_dir_path( dirname( __FILE__ ) ) . 'js/admin-dashboard.js',
			'url'  => plugin_dir_url( dirname( __FILE__ ) ) . 'js/admin-dashboard.js',
		),
	);

	foreach ( $candidates as $candidate ) {
		if ( file_exists( $candidate['path'] ) ) {
			return array(
				'path' => $candidate['path'],
				'url'  => $candidate['url'],
				'ver'  => (int) filemtime( $candidate['path'] ),
			);
		}
	}

	return null;
}

/**
 * Common config passed to JS.
 *
 * @return array<string,string>
 */
function estate_api_dashboard_js_config() {
	return array(
		'nonce'   => wp_create_nonce( 'wp_rest' ),
		'siteUrl' => untrailingslashit( get_site_url() ),
		'restUrl' => untrailingslashit( rest_url( 'estate/v1' ) ),
	);
}

/**
 * Enqueue dashboard JS on front-end dashboard page only when file exists.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_page( 'admin-dashboard' ) ) {
			return;
		}

		$asset = estate_api_find_dashboard_js_asset();
		if ( ! $asset ) {
			// No external file available: inline script can still run via wp_head bootstrap.
			return;
		}

		wp_enqueue_script(
			'estate-admin-js',
			$asset['url'],
			array( 'jquery' ),
			$asset['ver'],
			true
		);

		wp_localize_script( 'estate-admin-js', 'estateApi', estate_api_dashboard_js_config() );
	}
);

/**
 * Enqueue dashboard JS for wp-admin screens only when file exists.
 */
add_action(
	'admin_enqueue_scripts',
	function () {
		$asset = estate_api_find_dashboard_js_asset();
		if ( ! $asset ) {
			return;
		}

		wp_enqueue_script(
			'estate-admin-js',
			$asset['url'],
			array( 'jquery' ),
			$asset['ver'],
			true
		);

		wp_localize_script( 'estate-admin-js', 'estateApi', estate_api_dashboard_js_config() );
	}
);

/**
 * Guarantee window.estateApi exists before inline dashboard script executes.
 *
 * This prevents:
 * "Cannot read properties of undefined (reading 'siteUrl')".
 */
add_action(
	'wp_head',
	function () {
		if ( ! is_page( 'admin-dashboard' ) ) {
			return;
		}

		$config = estate_api_dashboard_js_config();
		?>
		<script id="estate-api-bootstrap">
			window.estateApi = Object.assign(
				{
					nonce: <?php echo wp_json_encode( $config['nonce'] ); ?>,
					siteUrl: <?php echo wp_json_encode( $config['siteUrl'] ); ?>,
					restUrl: <?php echo wp_json_encode( $config['restUrl'] ); ?>
				},
				window.estateApi || {}
			);
		</script>
		<?php
	},
	1
);

/**
 * Inline JS change to apply in your template:
 *
 * Replace:
 *   const API   = window.estateApi.siteUrl + '/wp-json/estate/v1';
 *   const NONCE = window.estateApi?.nonce || '';
 *
 * With:
 *   const cfg = window.estateApi || {};
 *   const API = (cfg.restUrl || `${window.location.origin}/wp-json/estate/v1`).replace(/\/$/, '');
 *   const NONCE = cfg.nonce || '';
 */
