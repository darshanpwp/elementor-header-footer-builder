<?php
/**
 * Site Logo Widget
 *
 * @package EHFB
 */

namespace EHFB\Widgets;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Site Logo Widget
 */
class Site_Logo extends \Elementor\Widget_Base
{

    /**
     * Get Widget Name
     *
     * @return string
     */
    public function get_name()
    {
        return 'ehfb-site-logo';
    }

    /**
     * Get Widget Title
     *
     * @return string
     */
    public function get_title()
    {
        return __('Site Logo', 'ehfb');
    }

    /**
     * Get Widget Icon
     *
     * @return string
     */
    public function get_icon()
    {
        return 'eicon-site-logo';
    }

    /**
     * Get Widget Categories
     *
     * @return array
     */
    public function get_categories()
    {
        return array('ehfb-widgets');
    }

    /**
     * Register Widget Controls
     */
    protected function register_controls()
    {
        $this->start_controls_section(
            'content_section',
            array(
                'label' => __('Content', 'ehfb'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_responsive_control(
            'logo_width',
            array(
                'label' => __('Width', 'ehfb'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array('px', '%', 'vw'),
                'range' => array(
                    'px' => array(
                        'min' => 0,
                        'max' => 500,
                    ),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .ehfb-site-logo img' => 'width: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'alignment',
            array(
                'label' => __('Alignment', 'ehfb'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => array(
                    'left' => array(
                        'title' => __('Left', 'ehfb'),
                        'icon' => 'eicon-text-align-left',
                    ),
                    'center' => array(
                        'title' => __('Center', 'ehfb'),
                        'icon' => 'eicon-text-align-center',
                    ),
                    'right' => array(
                        'title' => __('Right', 'ehfb'),
                        'icon' => 'eicon-text-align-right',
                    ),
                ),
                'selectors' => array(
                    '{{WRAPPER}} .ehfb-site-logo' => 'text-align: {{VALUE}};',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * Render Widget Output
     */
    protected function render()
    {
        $custom_logo_id = get_theme_mod('custom_logo');
        $logo = wp_get_attachment_image_src($custom_logo_id, 'full');

        echo '<div class="ehfb-site-logo">';
        if (has_custom_logo()) {
            echo '<a href="' . esc_url(home_url('/')) . '"><img src="' . esc_url($logo[0]) . '" alt="' . esc_attr(get_bloginfo('name')) . '"></a>';
        } else {
            echo '<h1><a href="' . esc_url(home_url('/')) . '">' . esc_html(get_bloginfo('name')) . '</a></h1>';
        }
        echo '</div>';
    }
}
