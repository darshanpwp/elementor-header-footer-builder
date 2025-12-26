<?php
/**
 * Plugin Name: Elementor Header & Footer Builder
 * Plugin URI: https://github.com/darshanpandya/elementor-header-footer-builder
 * Description: A powerful tool to create custom headers and footers for the Free version of Elementor.
 * Version: 1.0.0
 * Author: Darshan Pandya
 * Author URI: https://yourwebsite.com
 * Text Domain: ehfb
 * Domain Path: /languages
 * License: GPL-2.0+
 *
 * @package EHFB
 */

namespace EHFB;

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Main Plugin Class
 */
final class Plugin
{

	/**
	 * Instance
	 *
	 * @var Plugin
	 */
	private static $instance = null;

	/**
	 * Get Instance
	 *
	 * @return Plugin
	 */
	public static function instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	private function __construct()
	{
		$this->define_constants();
		$this->init_components();
	}

	/**
	 * Define Constants
	 */
	private function define_constants()
	{
		define('EHFB_VERSION', '1.0.0');
		define('EHFB_FILE', __FILE__);
		define('EHFB_PATH', plugin_dir_path(EHFB_FILE));
		define('EHFB_URL', plugin_dir_url(EHFB_FILE));
		define('EHFB_BASENAME', plugin_basename(EHFB_FILE));
	}

	/**
	 * Initialize Components
	 */
	private function init_components()
	{
		add_action('plugins_loaded', array($this, 'on_plugins_loaded'));
		add_filter('plugin_action_links_' . EHFB_BASENAME, array($this, 'add_action_links'));

		// Activation and Deactivation hooks.
		register_activation_hook(EHFB_FILE, array($this, 'activate'));
		register_deactivation_hook(EHFB_FILE, array($this, 'deactivate'));

		// Prevent Elementor deactivation if this plugin is active.
		add_action('admin_init', array($this, 'prevent_elementor_deactivation'));
	}

	/**
	 * Activate Plugin
	 */
	public function activate()
	{
		// Strict activation check: Only allow activation if Elementor is already active.
		if (!did_action('elementor/loaded') && !function_exists('elementor_load_plugin_textdomain')) {
			// Deactivate self.
			deactivate_plugins(EHFB_BASENAME);

			// Show clear error message.
			$message = sprintf(
				/* translators: 1: Plugin name 2: Elementor */
				__('Activation failed. "%1$s" requires "%2$s" to be installed and activated first.', 'ehfb'),
				'<strong>' . __('Elementor Header & Footer Builder', 'ehfb') . '</strong>',
				'<strong>' . __('Elementor', 'ehfb') . '</strong>'
			);

			wp_die(wp_kses_post($message), __('Dependency Missing', 'ehfb'), array('back_link' => true));
		}

		// Register CPT inside activation to allow flushing.
		require_once EHFB_PATH . 'inc/class-cpt.php';
		CPT::instance()->register_cpt();

		flush_rewrite_rules();
	}

	/**
	 * Prevent Elementor from being deactivated if this plugin is current active.
	 */
	public function prevent_elementor_deactivation()
	{
		if (!is_admin() || !current_user_can('activate_plugins')) {
			return;
		}

		// Check if we are on the plugins page and an action is being performed.
		if (isset($_GET['action']) && 'deactivate' === $_GET['action'] && isset($_GET['plugin'])) {
			$deactivating_plugin = sanitize_text_field(wp_unslash($_GET['plugin']));

			// If the user is trying to deactivate Elementor.
			if ('elementor/elementor.php' === $deactivating_plugin) {
				// Prevent it by dying with a message.
				$message = sprintf(
					/* translators: 1: Elementor 2: This plugin name */
					__('You cannot deactivate "%1$s" while "%2$s" is active. Please deactivate "%2$s" first.', 'ehfb'),
					'<strong>' . __('Elementor', 'ehfb') . '</strong>',
					'<strong>' . __('Elementor Header & Footer Builder', 'ehfb') . '</strong>'
				);

				wp_die(wp_kses_post($message), __('Required Dependency', 'ehfb'), array('back_link' => true));
			}
		}

		// Handle bulk deactivation.
		if (isset($_POST['action']) && 'bulk-deactivate' === $_POST['action'] && isset($_POST['checked']) && is_array($_POST['checked'])) {
			if (in_array('elementor/elementor.php', $_POST['checked'], true)) {
				$message = sprintf(
					/* translators: 1: Elementor 2: This plugin name */
					__('Bulk deactivation failed. You cannot deactivate "%1$s" while "%2$s" is active. Please deactivate "%2$s" first.', 'ehfb'),
					'<strong>' . __('Elementor', 'ehfb') . '</strong>',
					'<strong>' . __('Elementor Header & Footer Builder', 'ehfb') . '</strong>'
				);

				wp_die(wp_kses_post($message), __('Required Dependency', 'ehfb'), array('back_link' => true));
			}
		}
	}

	/**
	 * Deactivate Plugin
	 */
	public function deactivate()
	{
		flush_rewrite_rules();
	}

	/**
	 * Add action links in plugin page
	 *
	 * @param array $links Plugin links.
	 * @return array
	 */
	public function add_action_links($links)
	{
		$settings_link = '<a href="' . admin_url('edit.php?post_type=ehf_template') . '">' . __('Settings', 'ehfb') . '</a>';
		array_unshift($links, $settings_link);
		return $links;
	}

	/**
	 * On Plugins Loaded
	 */
	public function on_plugins_loaded()
	{
		// Check if Elementor is active.
		if (!did_action('elementor/loaded')) {
			add_action('admin_notices', array($this, 'admin_notice_missing_elementor'));
			return;
		}

		$this->includes();
	}

	/**
	 * Include necessary files and initialize classes
	 */
	private function includes()
	{
		require_once EHFB_PATH . 'inc/class-cpt.php';
		require_once EHFB_PATH . 'inc/class-admin.php';
		require_once EHFB_PATH . 'inc/class-conditions.php';
		require_once EHFB_PATH . 'inc/class-frontend.php';
		require_once EHFB_PATH . 'inc/class-elementor-integration.php';
		require_once EHFB_PATH . 'inc/class-widgets-manager.php';

		// Initialize Classes.
		CPT::instance();
		Admin::instance();
		Conditions::instance();
		Frontend::instance();
		Elementor_Integration::instance();
		Widgets_Manager::instance();
	}

	/**
	 * Admin Notice for missing Elementor
	 */
	public function admin_notice_missing_elementor()
	{
		if (isset($_GET['activate'])) {
			unset($_GET['activate']);
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'ehfb'),
			'<strong>' . esc_html__('Elementor Header & Footer Builder', 'ehfb') . '</strong>',
			'<strong>' . esc_html__('Elementor', 'ehfb') . '</strong>'
		);

		printf('<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post($message));
	}
}

// Initialize the plugin.
Plugin::instance();
