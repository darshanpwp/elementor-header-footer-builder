<?php
/**
 * Nav Menu Widget
 *
 * @package EHFB
 */

namespace EHFB\Widgets;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Nav Menu Widget
 */
class Nav_Menu extends \Elementor\Widget_Base
{

    /**
     * Get Widget Name
     *
     * @return string
     */
    public function get_name()
    {
        return 'ehfb-nav-menu';
    }

    /**
     * Get Widget Title
     *
     * @return string
     */
    public function get_title()
    {
        return __('Navigation Menu', 'ehfb');
    }

    /**
     * Get Widget Icon
     *
     * @return string
     */
    public function get_icon()
    {
        return 'eicon-nav-menu';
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

        $menus = wp_get_nav_menus();
        $options = array();
        foreach ($menus as $menu) {
            $options[$menu->slug] = $menu->name;
        }

        $this->add_control(
            'menu',
            array(
                'label' => __('Select Menu', 'ehfb'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $options,
            )
        );

        $this->add_control(
            'layout',
            array(
                'label' => __('Layout', 'ehfb'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => array(
                    'horizontal' => __('Horizontal', 'ehfb'),
                    'vertical' => __('Vertical', 'ehfb'),
                ),
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            array(
                'label' => __('Style', 'ehfb'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'menu_color',
            array(
                'label' => __('Color', 'ehfb'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ehfb-nav-menu ul li a' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name' => 'menu_typography',
                'selector' => '{{WRAPPER}} .ehfb-nav-menu ul li a',
            )
        );

        $this->end_controls_section();
    }

    /**
     * Render Widget Output
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        if (empty($settings['menu'])) {
            return;
        }

        echo '<div class="ehfb-nav-menu ehfb-layout-' . esc_attr($settings['layout']) . '">';
        wp_nav_menu(
            array(
                'menu' => $settings['menu'],
                'container' => false,
                'menu_class' => 'ehfb-menu-list',
            )
        );
        echo '</div>';
        ?>
        <style>
            .ehfb-menu-list {
                list-style: none;
                padding: 0;
                margin: 0;
                display: flex;
                gap: 20px;
            }

            .ehfb-layout-vertical .ehfb-menu-list {
                flex-direction: column;
            }

            .ehfb-menu-list a {
                text-decoration: none;
            }
        </style>
        <?php
    }
}
