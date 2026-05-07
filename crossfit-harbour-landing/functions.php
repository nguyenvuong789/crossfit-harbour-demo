<?php
/**
 * CrossFit Harbour Landing theme bootstrap.
 *
 * @package CrossFitHarbourLanding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CFH_THEME_VERSION', '1.0.0' );
define( 'CFH_THEME_URI', get_template_directory_uri() );
define( 'CFH_THEME_DIR', get_template_directory() );

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Landing Navigation', 'crossfit-harbour-landing' ),
			)
		);
	}
);

/**
 * Whether the current request is rendering the landing surface.
 */
function cfh_is_landing_request() {
	return is_front_page() || is_page_template( 'page-crossfit-harbour-landing.php' );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! cfh_is_landing_request() ) {
			return;
		}

		wp_enqueue_style(
			'cfh-fonts',
			'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Barlow:wght@400;500;600;700&display=swap',
			array(),
			null
		);

		wp_enqueue_style(
			'cfh-landing',
			CFH_THEME_URI . '/assets/css/landing.css',
			array( 'cfh-fonts' ),
			CFH_THEME_VERSION
		);

		wp_enqueue_script(
			'cfh-landing',
			CFH_THEME_URI . '/assets/js/landing.js',
			array(),
			CFH_THEME_VERSION,
			true
		);
	}
);

add_filter(
	'show_admin_bar',
	function ( $show ) {
		if ( cfh_is_landing_request() ) {
			return false;
		}

		return $show;
	}
);

add_filter(
	'use_block_editor_for_post',
	function ( $use, $post ) {
		if ( $post && 'page-crossfit-harbour-landing.php' === get_page_template_slug( $post ) ) {
			return false;
		}

		return $use;
	},
	10,
	2
);

require_once CFH_THEME_DIR . '/inc/acf-fields.php';
