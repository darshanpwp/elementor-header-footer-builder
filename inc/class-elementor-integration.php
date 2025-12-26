<?php
/**
 * Elementor Integration Class
 *
 * @package EHFB
 */

namespace EHFB;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Elementor Integration Class
 */
class Elementor_Integration
{

    /**
     * Instance
     *
     * @var Elementor_Integration
     */
    private static $instance = null;

    /**
     * Get Instance
     *
     * @return Elementor_Integration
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
        add_action('elementor/documents/register_controls', array($this, 'register_document_controls'));
    }

    /**
     * Register custom controls in Elementor Document Settings
     *
     * @param \Elementor\Core\DocumentTypes\Document $document Document instance.
     */
    public function register_document_controls($document)
    {
        // Only for our template post type.
        if (!$document instanceof \Elementor\Core\DocumentTypes\PageBase || 'ehf_template' !== $document->get_main_post()->post_type) {
            return;
        }

        $document->start_controls_section(
            'ehfb_sticky_section',
            array(
                'label' => __('Sticky Settings', 'ehfb'),
                'tab' => \Elementor\Controls_Manager::TAB_SETTINGS,
            )
        );

        $document->add_control(
            'ehfb_sticky_header',
            array(
                'label' => __('Sticky Header', 'ehfb'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'ehfb'),
                'label_off' => __('No', 'ehfb'),
                'return_value' => 'yes',
                'default' => '',
            )
        );

        $document->add_control(
            'ehfb_sticky_shrink',
            array(
                'label' => __('Shrink Effect', 'ehfb'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'ehfb'),
                'label_off' => __('No', 'ehfb'),
                'return_value' => 'yes',
                'default' => '',
                'condition' => array(
                    'ehfb_sticky_header' => 'yes',
                ),
            )
        );

        $document->add_control(
            'ehfb_sticky_bg_color',
            array(
                'label' => __('Background Color', 'ehfb'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(255, 255, 255, 0.95)',
                'condition' => array(
                    'ehfb_sticky_header' => 'yes',
                ),
                'selectors' => array(
                    '.ehfb-sticky-active' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $document->add_control(
            'ehfb_sticky_text_color',
            array(
                'label' => __('Text Color', 'ehfb'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition' => array(
                    'ehfb_sticky_header' => 'yes',
                ),
                'selectors' => array(
                    '.ehfb-sticky-active, .ehfb-sticky-active a, .ehfb-sticky-active .ehfb-page-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $document->end_controls_section();
    }
}
