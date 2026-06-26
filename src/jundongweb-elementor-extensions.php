<?php
/*
Plugin Name: JunDongWeb Elementor Extensions
Description: Custom Elementor extensions for JunDongWeb.
Version: 0.1.1
Author: JunDongWeb
Author URI: https://www.jundongweb.com
Text Domain: jundongweb-elementor-extensions
Domain Path: /languages
Requires at least: 6.0
Requires PHP: 7.4
Elementor tested up to: 3.20.0
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JUNDONGWEB_EE_VERSION', '0.1.1' );
define( 'JUNDONGWEB_EE_FILE', __FILE__ );
define( 'JUNDONGWEB_EE_PATH', plugin_dir_path( __FILE__ ) );
define( 'JUNDONGWEB_EE_URL', plugin_dir_url( __FILE__ ) );
define( 'JUNDONGWEB_EE_TEXT_DOMAIN', 'jundongweb-elementor-extensions' );

spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix = 'JunDongWeb\\ElementorExtensions\\';

		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}

		$relative_class = substr( $class_name, strlen( $prefix ) );
		$relative_class = str_replace( '\\', '/', $relative_class );
		$relative_class = str_replace( '_', '-', $relative_class );
		$file_path      = JUNDONGWEB_EE_PATH . 'includes/' . strtolower( $relative_class ) . '.php';

		if ( is_readable( $file_path ) ) {
			require $file_path;
		}
	}
);

function jundongweb_ee_bootstrap(): void {
	\JunDongWeb\ElementorExtensions\Plugin::instance();
}

add_action( 'plugins_loaded', 'jundongweb_ee_bootstrap', 20 );
