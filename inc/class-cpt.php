<?php
/**
 * Custom Post Type Registration
 *
 * @package EHFB
 */

namespace EHFB;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Custom Post Type Registration
 */
class CPT
{

    /**
     * Instance
     *
     * @var CPT
     */
    private static $instance = null;

    /**
     * Get Instance
     *
     * @return CPT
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
        add_action('init', array($this, 'register_cpt'), 0); // Register early.
        add_filter('single_template', array($this, 'load_elementor_canvas_for_cpt'));
    }

    /**
     * Register 'ehf_template' Custom Post Type
     */
    public function register_cpt()
    {
        $labels = array(
            'name' => _x('Header & Footer Templates', 'post type general name', 'ehfb'),
            'singular_name' => _x('Template', 'post type singular name', 'ehfb'),
            'menu_name' => _x('EHF Builder', 'admin menu', 'ehfb'),
            'name_admin_bar' => _x('EHF Template', 'add new on admin bar', 'ehfb'),
            'add_new' => _x('Add New', 'template', 'ehfb'),
            'add_new_item' => __('Add New Template', 'ehfb'),
            'new_item' => __('New Template', 'ehfb'),
            'edit_item' => __('Edit Template', 'ehfb'),
            'view_item' => __('View Template', 'ehfb'),
            'all_items' => __('All Templates', 'ehfb'),
            'search_items' => __('Search Templates', 'ehfb'),
            'not_found' => __('No templates found.', 'ehfb'),
            'not_found_in_trash' => __('No templates found in Trash.', 'ehfb'),
        );

        $args = array(
            'labels' => $labels,
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true, // Top-level menu.
            'show_in_rest' => true, // Required for Elementor & Block Editor.
            'query_var' => true,
            'rewrite' => array('slug' => 'ehf_template'),
            'capability_type' => 'post',
            'has_archive' => false,
            'hierarchical' => false,
            'menu_position' => 25, // Below Comments.
            'menu_icon' => 'dashicons-layout', // Layout icon.
            'supports' => array('title', 'editor', 'elementor'),
        );

        register_post_type('ehf_template', $args);
    }

    /**
     * Use Elementor Canvas for the template CPT and enable "Edit with Elementor"
     *
     * @param string $template Template path.
     * @return string
     */
    public function load_elementor_canvas_for_cpt($template)
    {
        if (is_singular('ehf_template')) {
            if (defined('ELEMENTOR_PATH')) {
                $canvas_template = ELEMENTOR_PATH . '/modules/page-templates/templates/canvas.php';
                if (file_exists($canvas_template)) {
                    return $canvas_template;
                }
            }
        }
        return $template;
    }
}
