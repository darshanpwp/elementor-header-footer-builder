<?php
/**
 * Admin Manager for Settings and Meta Boxes
 *
 * @package EHFB
 */

namespace EHFB;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Admin Manager for Settings and Meta Boxes
 */
class Admin
{

	/**
	 * Instance
	 *
	 * @var Admin
	 */
	private static $instance = null;

	/**
	 * Get Instance
	 *
	 * @return Admin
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
		add_action('add_meta_boxes', array($this, 'register_meta_boxes'));
		add_action('save_post', array($this, 'save_meta_box_data'));
	}

	/**
	 * Register Meta Boxes
	 */
	public function register_meta_boxes()
	{
		add_meta_box(
			'ehfb-settings',
			__('Template Settings', 'ehfb'),
			array($this, 'render_settings_meta_box'),
			'ehf_template',
			'normal',
			'high'
		);
	}

	/**
	 * Render Settings Meta Box
	 *
	 * @param \WP_Post $post Post object.
	 */
	public function render_settings_meta_box($post)
	{
		wp_nonce_field('ehfb_settings_nonce', 'ehfb_settings_nonce_field');

		$template_type = get_post_meta($post->ID, '_ehfb_template_type', true);
		$conditions = get_post_meta($post->ID, '_ehfb_conditions', true);
		$user_role = get_post_meta($post->ID, '_ehfb_user_role', true);

		if (!is_array($conditions)) {
			$conditions = array(array('type' => 'include', 'rule' => 'entire_site', 'id' => ''));
		}

		$pages = get_pages();

		// Get conflicts for all types for dynamic JS switching.
		$all_conflicts = array(
			'header' => $this->get_conflicting_templates($post->ID, 'header'),
			'footer' => $this->get_conflicting_templates($post->ID, 'footer'),
			'custom' => $this->get_conflicting_templates($post->ID, 'custom'),
		);
		?>
		<div class="ehfb-meta-box-wrapper" data-conflicts='<?php echo esc_attr(wp_json_encode($all_conflicts)); ?>'>
			<div id="ehfb-conflict-warning-container"></div>
			<table class="form-table">
				<tr>
					<th><label for="ehfb_template_type"><?php esc_html_e('Template Type', 'ehfb'); ?></label></th>
					<td>
						<select name="ehfb_template_type" id="ehfb_template_type" class="widefat">
							<option value="header" <?php selected($template_type, 'header'); ?>>
								<?php esc_html_e('Header', 'ehfb'); ?>
							</option>
							<option value="footer" <?php selected($template_type, 'footer'); ?>>
								<?php esc_html_e('Footer', 'ehfb'); ?>
							</option>
							<option value="custom" <?php selected($template_type, 'custom'); ?>>
								<?php esc_html_e('Custom Block', 'ehfb'); ?>
							</option>
						</select>
					</td>
				</tr>

				<tr>
					<th><?php esc_html_e('Display Conditions', 'ehfb'); ?></th>
					<td>
						<div id="ehfb-conditions-repeater">
							<?php foreach ($conditions as $index => $condition): ?>
								<div class="ehfb-condition-row"
									style="margin-bottom: 10px; display: flex; gap: 10px; align-items: center;">
									<select name="ehfb_conditions[<?php echo esc_attr($index); ?>][type]" class="condition-type">
										<option value="include" <?php selected(isset($condition['type']) ? $condition['type'] : 'include', 'include'); ?>>
											<?php esc_html_e('Include', 'ehfb'); ?>
										</option>
										<option value="exclude" <?php selected(isset($condition['type']) ? $condition['type'] : '', 'exclude'); ?>>
											<?php esc_html_e('Exclude', 'ehfb'); ?>
										</option>
									</select>
									<select name="ehfb_conditions[<?php echo esc_attr($index); ?>][rule]" class="condition-rule">
										<option value="entire_site" <?php selected($condition['rule'], 'entire_site'); ?>>
											<?php esc_html_e('Entire Site', 'ehfb'); ?>
										</option>
										<option value="homepage" <?php selected($condition['rule'], 'homepage'); ?>>
											<?php esc_html_e('Home Page', 'ehfb'); ?>
										</option>
										<option value="singular" <?php selected($condition['rule'], 'singular'); ?>>
											<?php esc_html_e('Singular', 'ehfb'); ?>
										</option>
										<option value="archive" <?php selected($condition['rule'], 'archive'); ?>>
											<?php esc_html_e('Archive', 'ehfb'); ?>
										</option>
										<option value="specific_page" <?php selected($condition['rule'], 'specific_page'); ?>>
											<?php esc_html_e('Specific Page', 'ehfb'); ?>
										</option>
									</select>
									<select name="ehfb_conditions[<?php echo esc_attr($index); ?>][id]" class="condition-id"
										style="<?php echo ('specific_page' === $condition['rule']) ? '' : 'display:none;'; ?> min-width: 150px;">
										<option value=""><?php esc_html_e('Select Page', 'ehfb'); ?></option>
										<?php foreach ($pages as $page): ?>
											<option value="<?php echo esc_attr($page->ID); ?>" <?php selected($condition['id'], $page->ID); ?>>
												<?php echo esc_html($page->post_title); ?>
											</option>
										<?php endforeach; ?>
									</select>
									<button type="button" class="button remove-condition">×</button>
								</div>
							<?php endforeach; ?>
						</div>
						<button type="button"
							class="button add-condition"><?php esc_html_e('Add Condition', 'ehfb'); ?></button>
					</td>
				</tr>

				<tr>
					<th><label for="ehfb_user_role"><?php esc_html_e('User Roles', 'ehfb'); ?></label></th>
					<td>
						<select name="ehfb_user_role" id="ehfb_user_role" class="widefat">
							<option value="all" <?php selected($user_role, 'all'); ?>>
								<?php esc_html_e('All Users', 'ehfb'); ?>
							</option>
							<option value="logged_in" <?php selected($user_role, 'logged_in'); ?>>
								<?php esc_html_e('Logged-in Users', 'ehfb'); ?>
							</option>
							<option value="logged_out" <?php selected($user_role, 'logged_out'); ?>>
								<?php esc_html_e('Logged-out Users', 'ehfb'); ?>
							</option>
						</select>
					</td>
				</tr>
			</table>

			<div class="ehfb-priority-guide"
				style="margin-top: 20px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
				<h4 style="margin-top: 0;"><?php esc_html_e('Display Condition Priority', 'ehfb'); ?></h4>
				<p style="font-size: 13px; margin-bottom: 5px;">
					<?php esc_html_e('If multiple templates match a page, the most specific one wins:', 'ehfb'); ?>
				</p>
				<ul style="margin: 0; font-size: 13px; color: #666;">
					<li><strong>1. <?php esc_html_e('Exclusions', 'ehfb'); ?>:</strong>
						<?php esc_html_e('Higher than any inclusion.', 'ehfb'); ?></li>
					<li><strong>2. <?php esc_html_e('Specific Page', 'ehfb'); ?>:</strong>
						<?php esc_html_e('Highest rank (100).', 'ehfb'); ?></li>
					<li><strong>3. <?php esc_html_e('Home Page', 'ehfb'); ?>:</strong>
						<?php esc_html_e('Rank (90).', 'ehfb'); ?></li>
					<li><strong>4. <?php esc_html_e('Singular/Archive', 'ehfb'); ?>:</strong>
						<?php esc_html_e('Rank (40-50).', 'ehfb'); ?></li>
					<li><strong>5. <?php esc_html_e('Entire Site', 'ehfb'); ?>:</strong>
						<?php esc_html_e('Lowest rank (10).', 'ehfb'); ?></li>
				</ul>
			</div>
		</div>

		<script>
			jQuery(document).ready(function ($) {
				// Toggle Page ID field
				$(document).on('change', '.condition-rule', function () {
					if ($(this).val() === 'specific_page') {
						$(this).siblings('.condition-id').show();
					} else {
						$(this).siblings('.condition-id').hide();
					}
				});

				// Add Row
				$('.add-condition').on('click', function () {
					var index = $('.ehfb-condition-row').length;
					var row = $('.ehfb-condition-row').first().clone();
					row.find('.condition-type').attr('name', 'ehfb_conditions[' + index + '][type]').val('include');
					row.find('.condition-rule').attr('name', 'ehfb_conditions[' + index + '][rule]').val('entire_site');
					row.find('.condition-id').attr('name', 'ehfb_conditions[' + index + '][id]').val('').hide();
					$('#ehfb-conditions-repeater').append(row);
				});

				// Remove Row
				$(document).on('click', '.remove-condition', function () {
					if ($('.ehfb-condition-row').length > 1) {
						$(this).parent().remove();
					}
				});

				// Dynamic Conflict Warning
				function updateConflictWarning() {
					var type = $('#ehfb_template_type').val();
					var conflictsData = $('.ehfb-meta-box-wrapper').data('conflicts');
					var conflicts = conflictsData[type] || [];
					var container = $('#ehfb-conflict-warning-container');

					if (conflicts.length > 0) {
						var message = '<?php echo esc_js(__('The following templates are also assigned to "Entire Site": ', 'ehfb')); ?>';
						var warningHtml = '<div class="ehfb-conflict-warning" style="background: #fff8e1; border-left: 4px solid #ffc107; padding: 10px; margin-bottom: 20px;">' +
							'<p style="margin: 0;"><strong><?php echo esc_js(__('Notice:', 'ehfb')); ?></strong> ' +
							message + '<strong>' + conflicts.join(', ') + '</strong>. ' +
							'<?php echo esc_js(__('Only one template of the same type can be active for the entire site at once.', 'ehfb')); ?>' +
							'</p></div>';
						container.html(warningHtml);
					} else {
						container.empty();
					}
				}

				$('#ehfb_template_type').on('change', updateConflictWarning);
				updateConflictWarning(); // Run on load
			});
		</script>
		<?php
	}

	/**
	 * Save Meta Box Data
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_meta_box_data($post_id)
	{
		if (!isset($_POST['ehfb_settings_nonce_field']) || !wp_verify_nonce(sanitize_key($_POST['ehfb_settings_nonce_field']), 'ehfb_settings_nonce')) {
			return;
		}

		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
			return;
		}

		if (!current_user_can('edit_post', $post_id)) {
			return;
		}

		// Save Template Type with allowlist.
		if (isset($_POST['ehfb_template_type'])) {
			$type = sanitize_text_field(wp_unslash($_POST['ehfb_template_type']));
			$allowed_types = array('header', 'footer', 'custom');
			if (in_array($type, $allowed_types, true)) {
				update_post_meta($post_id, '_ehfb_template_type', $type);
			}
		}

		// Save User Role with allowlist.
		if (isset($_POST['ehfb_user_role'])) {
			$role = sanitize_text_field(wp_unslash($_POST['ehfb_user_role']));
			$allowed_roles = array('all', 'logged_in', 'logged_out');
			if (in_array($role, $allowed_roles, true)) {
				update_post_meta($post_id, '_ehfb_user_role', $role);
			}
		}

		// Save Conditions with strict sanitization and allowlists.
		if (isset($_POST['ehfb_conditions']) && is_array($_POST['ehfb_conditions'])) {
			$sanitized_conditions = array();
			$allowed_types = array('include', 'exclude');
			$allowed_rules = array('entire_site', 'homepage', 'singular', 'archive', 'specific_page');

			foreach ($_POST['ehfb_conditions'] as $condition) {
				$type = isset($condition['type']) ? $condition['type'] : 'include';
				$rule = isset($condition['rule']) ? $condition['rule'] : '';
				$id = isset($condition['id']) ? $condition['id'] : '';

				if (in_array($type, $allowed_types, true) && in_array($rule, $allowed_rules, true)) {
					$sanitized_conditions[] = array(
						'type' => $type,
						'rule' => $rule,
						'id' => absint($id),
					);
				}
			}
			update_post_meta($post_id, '_ehfb_conditions', $sanitized_conditions);
		}
	}

	/**
	 * Get templates that might conflict with the current one
	 *
	 * @param int    $post_id       Current Post ID.
	 * @param string $template_type Template Type (header/footer).
	 * @return array List of conflicting template titles.
	 */
	private function get_conflicting_templates($post_id, $template_type)
	{
		if (empty($template_type)) {
			return array();
		}

		$args = array(
			'post_type' => 'ehf_template',
			'post_status' => 'publish',
			'posts_per_page' => -1,
			'post__not_in' => array($post_id),
			'meta_query' => array(
				'relation' => 'AND',
				array(
					'key' => '_ehfb_template_type',
					'value' => $template_type,
				),
			),
		);

		$templates = get_posts($args);
		$conflicting = array();

		foreach ($templates as $template) {
			$conditions = get_post_meta($template->ID, '_ehfb_conditions', true);

			if (is_array($conditions)) {
				foreach ($conditions as $condition) {
					if ('include' === (isset($condition['type']) ? $condition['type'] : 'include') && 'entire_site' === $condition['rule']) {
						$conflicting[] = $template->post_title;
						break;
					}
				}
			}
		}

		return $conflicting;
	}
}
