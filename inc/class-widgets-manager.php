<?php
/**
 * Widgets Manager Class
 *
 * @package EHFB
 */

namespace EHFB;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Widgets Manager Class
 */
class Widgets_Manager
{

    /**
     * Instance
     *
     * @var Widgets_Manager
     */
    private static $instance = null;

    /**
     * Get Instance
     *
     * @return Widgets_Manager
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
        add_action('elementor/widgets/register', array($this, 'register_widgets'));
        add_action('elementor/elements/categories_registered', array($this, 'register_widget_categories'));
    }

    /**
     * Register Widget Categories
     *
     * @param \Elementor\Elements_Manager $elements_manager Elements manager instance.
     */
    public function register_widget_categories($elements_manager)
    {
        $elements_manager->add_category(
            'ehfb-widgets',
            array(
                'title' => __('EHF Builder', 'ehfb'),
                'icon' => 'fa fa-plug',
            )
        );
    }

    /**
     * Register Widgets
     *
     * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager instance.
     */
    public function register_widgets($widgets_manager)
    {
        // Include widget files.
        require_once EHFB_PATH . 'inc/widgets/class-widget-site-logo.php';
        require_once EHFB_PATH . 'inc/widgets/class-widget-nav-menu.php';
        require_once EHFB_PATH . 'inc/widgets/class-widget-page-title.php';

        // Register widgets.
        $widgets_manager->register(new \EHFB\Widgets\Site_Logo());
        $widgets_manager->register(new \EHFB\Widgets\Nav_Menu());
        $widgets_manager->register(new \EHFB\Widgets\Page_Title());
    }
}
