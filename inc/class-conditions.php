<?php
/**
 * Condition Logic to determine which template to show
 *
 * @package EHFB
 */

namespace EHFB;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Condition Logic to determine which template to show
 */
class Conditions
{

    /**
     * Instance
     *
     * @var Conditions
     */
    private static $instance = null;

    /**
     * Get Instance
     *
     * @return Conditions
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
    }

    /**
     * Get Template ID by type (header/footer)
     *
     * Logic Rank:
     * 1. Specific Page ID (Highest Rank: 100)
     * 2. Homepage (Rank: 90)
     * 3. Singular (Rank: 50)
     * 4. Archive (Rank: 40)
     * 5. Entire Site (Rank: 10)
     *
     * @param string $type Template type (header/footer).
     * @return int|bool Template ID or false.
     */
    public function get_template_id($type)
    {
        $templates = get_posts(
            array(
                'post_type' => 'ehf_template',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'meta_query' => array(
                    array(
                        'key' => '_ehfb_template_type',
                        'value' => $type,
                    ),
                ),
            )
        );

        if (empty($templates)) {
            return false;
        }

        $matched_templates = array();

        foreach ($templates as $template) {
            $conditions = get_post_meta($template->ID, '_ehfb_conditions', true);
            $user_role = get_post_meta($template->ID, '_ehfb_user_role', true);

            if (!is_array($conditions)) {
                continue;
            }

            // Check User Role.
            if (!$this->check_user_role($user_role)) {
                continue;
            }

            $max_rank = 0;
            $is_excluded = false;
            $match_found = false;

            foreach ($conditions as $condition) {
                $condition_type = isset($condition['type']) ? $condition['type'] : 'include';
                $rule = $condition['rule'];
                $id = $condition['id'];
                $rank = 0;

                $is_match = false;
                if ('specific_page' === $rule && is_page($id)) {
                    $rank = 100;
                    $is_match = true;
                } elseif ('homepage' === $rule && is_front_page()) {
                    $rank = 90;
                    $is_match = true;
                } elseif ('singular' === $rule && is_singular()) {
                    $rank = 50;
                    $is_match = true;
                } elseif ('archive' === $rule && is_archive()) {
                    $rank = 40;
                    $is_match = true;
                } elseif ('entire_site' === $rule) {
                    $rank = 10;
                    $is_match = true;
                }

                if ($is_match) {
                    if ('exclude' === $condition_type) {
                        $is_excluded = true;
                        break;
                    } else {
                        $match_found = true;
                        if ($rank > $max_rank) {
                            $max_rank = $rank;
                        }
                    }
                }
            }

            if (!$is_excluded && $match_found) {
                $matched_templates[$template->ID] = $max_rank;
            }
        }

        if (empty($matched_templates)) {
            return false;
        }

        // Sort by rank descending.
        arsort($matched_templates);

        reset($matched_templates);
        return key($matched_templates);
    }

    /**
     * Check if the template matches the user's logged-in status
     *
     * @param string $role User role requirement.
     * @return bool
     */
    private function check_user_role($role)
    {
        if ('all' === $role) {
            return true;
        }

        if ('logged_in' === $role && is_user_logged_in()) {
            return true;
        }

        if ('logged_out' === $role && !is_user_logged_in()) {
            return true;
        }

        return false;
    }
}
