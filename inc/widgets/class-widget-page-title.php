<?php
/**
 * Page Title Widget
 *
 * @package EHFB
 */

namespace EHFB\Widgets;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Page Title Widget
 */
class Page_Title extends \Elementor\Widget_Base
{

    /**
     * Get Widget Name
     *
     * @return string
     */
    public function get_name()
    {
        return 'ehfb-page-title';
    }

    /**
     * Get Widget Title
     *
     * @return string
     */
    public function get_title()
    {
        return __('Page Title', 'ehfb');
    }

    /**
     * Get Widget Icon
     *
     * @return string
     */
    public function get_icon()
    {
        return 'eicon-t-letter';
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
                'label' => __('Style', 'ehfb'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'title_color',
            array(
                'label' => __('Color', 'ehfb'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .ehfb-page-title' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .ehfb-page-title',
            )
        );

        $this->end_controls_section();
    }

    /**
     * Render Widget Output
     */
    protected function render()
    {
        echo '<h2 class="ehfb-page-title">' . esc_html(get_the_title()) . '</h2>';
    }
}
