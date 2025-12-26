<?php
/**
 * Frontend Display Manager
 *
 * @package EHFB
 */

namespace EHFB;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Frontend Display Manager
 */
class Frontend
{

    /**
     * Instance
     *
     * @var Frontend
     */
    private static $instance = null;

    /**
     * Get Instance
     *
     * @return Frontend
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
        add_action('get_header', array($this, 'override_header'));
        add_action('get_footer', array($this, 'override_footer'));
        add_action('wp_head', array($this, 'inject_custom_css'), 999);
        add_action('wp_footer', array($this, 'inject_custom_js'), 999);
        add_filter('template_include', array($this, 'template_include'), 99);
        add_filter('body_class', array($this, 'add_body_classes'));

        // Register Elementor Locations.
        add_action('elementor/theme/register_locations', array($this, 'register_locations'));
    }

    /**
     * Add body classes when header or footer is active
     *
     * @param array $classes Body classes.
     * @return array
     */
    public function add_body_classes($classes)
    {
        if (Conditions::instance()->get_template_id('header')) {
            $classes[] = 'ehfb-header-active';
        }
        if (Conditions::instance()->get_template_id('footer')) {
            $classes[] = 'ehfb-footer-active';
        }
        return $classes;
    }

    /**
     * Override template includes for the CPT
     *
     * @param string $template Template path.
     * @return string
     */
    public function template_include($template)
    {
        if (is_singular('ehf_template')) {
            return $template;
        }
        return $template;
    }

    /**
     * Inject layout and sticky header CSS
     */
    public function inject_custom_css()
    {
        ?>
        <style id="ehfb-custom-css">
            #ehfb-header-wrap,
            #ehfb-footer-wrap {
                width: 100%;
                position: relative;
                z-index: 9999;
            }

            .ehfb-content {
                overflow: hidden;
            }

            /* Advanced Sticky Header Styles */
            .ehfb-sticky {
                position: fixed !important;
                top: 0;
                left: 0;
                width: 100%;
                transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
                z-index: 99999 !important;
            }

            /* Handle WP Admin Bar */
            .admin-bar .ehfb-sticky {
                top: 32px !important;
            }

            @media screen and (max-width: 782px) {
                .admin-bar .ehfb-sticky {
                    top: 46px !important;
                }
            }

            @media screen and (max-width: 600px) {
                .admin-bar .ehfb-sticky {
                    top: 0 !important;
                }
            }

            .ehfb-sticky-active {
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            }

            /* Shrink Effect */
            .ehfb-sticky-active[data-shrink="yes"] {
                padding-top: 10px !important;
                padding-bottom: 10px !important;
            }

            .ehfb-sticky-active[data-shrink="yes"] img,
            .ehfb-sticky-active[data-shrink="yes"] svg {
                max-height: 50px !important;
                width: auto !important;
                transition: all 0.4s ease;
            }

            /* Hide theme header/footers when our templates are active */
            .ehfb-header-active header#masthead,
            .ehfb-header-active .site-header,
            .ehfb-header-active #header,
            .ehfb-header-active .header-wrapper,
            .ehfb-header-active .site-header-active {
                display: none !important;
            }

            .ehfb-footer-active footer#colophon,
            .ehfb-footer-active .site-footer,
            .ehfb-footer-active #footer,
            .ehfb-footer-active .footer-wrapper,
            .ehfb-footer-active .site-footer-active {
                display: none !important;
            }
        </style>
        <?php
    }

    /**
     * Inject sticky header JS
     */
    public function inject_custom_js()
    {
        ?>
        <script id="ehfb-custom-js">
            jQuery(document).ready(function ($) {
                $(window).on("scroll", function () {
                    var scroll = $(window).scrollTop();
                    var header = $(".ehfb-sticky");
                    if (header.length > 0) {
                        if (scroll >= 50) {
                            header.addClass("ehfb-sticky-active");
                        } else {
                            header.removeClass("ehfb-sticky-active");
                        }
                    }
                });
            });
        </script>
        <?php
    }

    /**
     * Action hooked to get_header
     *
     * @param string $name Header name.
     */
    public function override_header($name)
    {
        $template_id = Conditions::instance()->get_template_id('header');

        if ($template_id) {
            $this->render_template($template_id, 'header');
            if (!defined('EHFB_HEADER_ACTIVE')) {
                define('EHFB_HEADER_ACTIVE', true);
            }
        }
    }

    /**
     * Action hooked to get_footer
     *
     * @param string $name Footer name.
     */
    public function override_footer($name)
    {
        $template_id = Conditions::instance()->get_template_id('footer');

        if ($template_id) {
            $this->render_template($template_id, 'footer');
            if (!defined('EHFB_FOOTER_ACTIVE')) {
                define('EHFB_FOOTER_ACTIVE', true);
            }
        }
    }

    /**
     * Render the template content
     *
     * @param int    $template_id Post ID of the template.
     * @param string $type        Type (header/footer).
     */
    private function render_template($template_id, $type)
    {
        if (!class_exists('\Elementor\Plugin')) {
            return;
        }

        $elementor_settings = get_post_meta($template_id, '_elementor_settings', true);
        $page_settings = get_post_meta($template_id, '_elementor_page_settings', true);

        // Merge settings for easier lookup.
        $final_settings = array();
        if (is_array($elementor_settings)) {
            $final_settings = array_merge($final_settings, $elementor_settings);
        }
        if (is_array($page_settings)) {
            $final_settings = array_merge($final_settings, $page_settings);
        }

        $sticky = isset($final_settings['ehfb_sticky_header']) ? $final_settings['ehfb_sticky_header'] : '';
        $shrink = isset($final_settings['ehfb_sticky_shrink']) ? $final_settings['ehfb_sticky_shrink'] : '';

        $classes = array('ehfb-wrap');
        if ('yes' === $sticky && 'header' === $type) {
            $classes[] = 'ehfb-sticky';
        }

        echo '<div id="ehfb-' . esc_attr($type) . '-wrap" class="' . esc_attr(implode(' ', $classes)) . '" data-shrink="' . esc_attr($shrink) . '">';
        echo '<div class="ehfb-content">';
        // We trust Elementor's get_builder_content output as it is processed and sanitized by Elementor's engine.
        echo \Elementor\Plugin::$instance->frontend->get_builder_content($template_id); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo '</div>';
        echo '</div>';
    }

    /**
     * Register Elementor Locations
     *
     * @param \Elementor\Modules\ThemeBuilder\Module $elementor_theme_manager Theme Manager.
     */
    public function register_locations($elementor_theme_manager)
    {
        $elementor_theme_manager->register_location('header');
        $elementor_theme_manager->register_location('footer');
    }
}
