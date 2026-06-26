<?php
/**
 * Main plugin class.
 *
 * @package JunDongWeb_Elementor_Extensions
 */

namespace JunDongWeb\ElementorExtensions;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {
	private const MINIMUM_ELEMENTOR_VERSION = '3.20.0';
	private const MINIMUM_PHP_VERSION = '7.4';
	private const MINIMUM_WORDPRESS_VERSION = '6.0';
	private const WIDGET_CATEGORY = 'jundongweb';
	private const FRONTEND_STYLE_HANDLE = 'jundongweb-ee-frontend';
	private const WIDGET_CLASSES = [
		'JunDongWeb\\ElementorExtensions\\Widgets\\Brand_Card',
	];

	private static ?self $instance = null;

	private function render_admin_notice( string $message ): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			wp_kses( $message, [ 'strong' => [] ] )
		);
	}

	private function __construct() {
		add_action( 'init', [ $this, 'load_textdomain' ] );

		if ( $this->is_compatible() ) {
			add_action( 'elementor/init', [ $this, 'init' ] );
		}
	}

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function load_textdomain(): void {
		load_plugin_textdomain(
			'jundongweb-elementor-extensions',
			false,
			dirname( plugin_basename( JUNDONGWEB_EE_FILE ) ) . '/languages'
		);
	}

	public function is_compatible(): bool {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_elementor' ] );
			return false;
		}

		if ( ! defined( 'ELEMENTOR_VERSION' ) || ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return false;
		}

		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return false;
		}

		if ( version_compare( get_bloginfo( 'version' ), self::MINIMUM_WORDPRESS_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_wordpress_version' ] );
			return false;
		}

		return true;
	}

	public function init(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'register_widget_assets' ] );
		add_action( 'elementor/elements/categories_registered', [ $this, 'register_widget_categories' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	public function register_widget_assets(): void {
		wp_register_style(
			self::FRONTEND_STYLE_HANDLE,
			JUNDONGWEB_EE_URL . 'assets/css/frontend.css',
			[],
			JUNDONGWEB_EE_VERSION
		);
	}

	public function register_widget_categories( $elements_manager ): void {
		$elements_manager->add_category(
			self::WIDGET_CATEGORY,
			[
				'title' => esc_html__( 'JunDongWeb', 'jundongweb-elementor-extensions' ),
				'icon'  => 'fa fa-plug',
			]
		);
	}

	public function register_widgets( $widgets_manager ): void {
		foreach ( self::WIDGET_CLASSES as $widget_class ) {
			if ( ! class_exists( $widget_class ) ) {
				continue;
			}

			$widgets_manager->register( new $widget_class() );
		}
	}

	public function admin_notice_missing_elementor(): void {
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'jundongweb-elementor-extensions' ),
			'<strong>' . esc_html__( 'JunDongWeb Elementor Extensions', 'jundongweb-elementor-extensions' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'jundongweb-elementor-extensions' ) . '</strong>'
		);

		$this->render_admin_notice( $message );
	}

	public function admin_notice_minimum_elementor_version(): void {
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'jundongweb-elementor-extensions' ),
			'<strong>' . esc_html__( 'JunDongWeb Elementor Extensions', 'jundongweb-elementor-extensions' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'jundongweb-elementor-extensions' ) . '</strong>',
			self::MINIMUM_ELEMENTOR_VERSION
		);

		$this->render_admin_notice( $message );
	}

	public function admin_notice_minimum_php_version(): void {
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'jundongweb-elementor-extensions' ),
			'<strong>' . esc_html__( 'JunDongWeb Elementor Extensions', 'jundongweb-elementor-extensions' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'jundongweb-elementor-extensions' ) . '</strong>',
			self::MINIMUM_PHP_VERSION
		);

		$this->render_admin_notice( $message );
	}

	public function admin_notice_minimum_wordpress_version(): void {
		$message = sprintf(
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'jundongweb-elementor-extensions' ),
			'<strong>' . esc_html__( 'JunDongWeb Elementor Extensions', 'jundongweb-elementor-extensions' ) . '</strong>',
			'<strong>' . esc_html__( 'WordPress', 'jundongweb-elementor-extensions' ) . '</strong>',
			self::MINIMUM_WORDPRESS_VERSION
		);

		$this->render_admin_notice( $message );
	}
}
