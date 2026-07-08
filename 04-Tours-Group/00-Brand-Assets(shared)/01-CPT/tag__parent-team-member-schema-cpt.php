<?php

/**
 * Team Member Schema
 */
/**
 * Native WordPress Section Tabs for Team Member CPT
 * CPT: team-member
 * Related CPT: our-brand
 * No ACF required.
 */

add_action('admin_enqueue_scripts', function ($hook) {
	global $post;

	if (
		($hook === 'post.php' || $hook === 'post-new.php')
		&& isset($post->post_type)
		&& $post->post_type === 'team-member'
	) {
		wp_enqueue_media();
	}
});

add_action('add_meta_boxes', function () {
	add_meta_box(
		'tg_team_member_fields',
		'Team Member Details',
		'tg_render_team_member_tabbed_metabox',
		'team-member',
		'normal',
		'high'
	);
});

function tg_team_member_field_groups() {
	return [
		'profile_details' => [
			'label' => 'Profile Details',
			'fields' => [
				'member_profile_photo' => [
					'label' => 'Profile Photo',
					'type'  => 'image',
				],
				'member_position_title' => [
					'label' => 'Position Title',
					'type'  => 'text',
				],
				'member_department' => [
					'label' => 'Department',
					'type'  => 'text',
				],
				'member_location' => [
					'label' => 'Location',
					'type'  => 'text',
				],
				'member_display_order' => [
					'label' => 'Display Order',
					'type'  => 'number',
				],
				'member_hide_from_directory' => [
					'label' => 'Hide From Team Directory',
					'type'  => 'checkbox',
				],
			],
		],

		'contact_details' => [
			'label' => 'Contact Details',
			'fields' => [
				'member_email_address' => [
					'label' => 'Email Address',
					'type'  => 'email',
				],
				'member_phone_number' => [
					'label' => 'Phone Number',
					'type'  => 'text',
				],
				'member_whatsapp_url' => [
					'label' => 'WhatsApp URL',
					'type'  => 'url',
				],
				'member_linkedin_url' => [
					'label' => 'LinkedIn URL',
					'type'  => 'url',
				],
			],
		],
		
		'social_qr_details' => [
			'label' => 'Social / QR Codes',
			'fields' => [
				'member_social_1_label' => [
					'label' => 'Social 1 Label',
					'type'  => 'text',
				],
				'member_social_1_url' => [
					'label' => 'Social 1 URL',
					'type'  => 'url',
				],
				'member_social_1_qr_image' => [
					'label' => 'Social 1 QR Code Image',
					'type'  => 'image',
				],

				'member_social_2_label' => [
					'label' => 'Social 2 Label',
					'type'  => 'text',
				],
				'member_social_2_url' => [
					'label' => 'Social 2 URL',
					'type'  => 'url',
				],
				'member_social_2_qr_image' => [
					'label' => 'Social 2 QR Code Image',
					'type'  => 'image',
				],

				'member_social_3_label' => [
					'label' => 'Social 3 Label',
					'type'  => 'text',
				],
				'member_social_3_url' => [
					'label' => 'Social 3 URL',
					'type'  => 'url',
				],
				'member_social_3_qr_image' => [
					'label' => 'Social 3 QR Code Image',
					'type'  => 'image',
				],
			],
		],

		'introduction_content' => [
			'label' => 'Introduction Content',
			'fields' => [
				'member_intro_heading' => [
					'label' => 'Introduction Heading',
					'type'  => 'text',
				],
				'member_intro_content' => [
					'label' => 'Introduction Content',
					'type'  => 'textarea_rich',
				],
				'member_related_brand_ids' => [
					'label' => 'Related Brands',
					'type'  => 'brand_checkboxes',
				],
			],
		],
	];
}

function tg_render_team_member_tabbed_metabox($post) {
	wp_nonce_field('tg_save_team_member_fields', 'tg_team_member_nonce');

	$groups = tg_team_member_field_groups();

	echo '<div class="tg-team-tabs-wrap">';

	echo '<div class="tg-team-tabs-nav">';

	$first = true;

	foreach ($groups as $group_key => $group) {
		echo '<button type="button" class="tg-team-tab-button ' . ($first ? 'is-active' : '') . '" data-tab="' . esc_attr($group_key) . '">';
		echo esc_html($group['label']);
		echo '</button>';

		$first = false;
	}

	echo '</div>';

	$first = true;

	foreach ($groups as $group_key => $group) {
		echo '<div class="tg-team-tab-panel ' . ($first ? 'is-active' : '') . '" data-panel="' . esc_attr($group_key) . '">';
		echo '<div class="tg-team-panel-inner">';

		foreach ($group['fields'] as $field_key => $field) {
			tg_render_team_member_field($post->ID, $field_key, $field);
		}

		echo '</div>';
		echo '</div>';

		$first = false;
	}

	echo '</div>';

	tg_team_member_admin_assets();
}

function tg_render_team_member_field($post_id, $field_key, $field) {
	$value = get_post_meta($post_id, $field_key, true);
	$type  = $field['type'];
	$label = $field['label'];

	echo '<div class="tg-team-field tg-team-field-' . esc_attr($type) . '">';

	if ($type === 'checkbox') {
		$checked = !empty($value) ? 'checked' : '';

		echo '<label class="tg-team-checkbox-label">';
		echo '<input type="checkbox" id="' . esc_attr($field_key) . '" name="tg_team_member_fields[' . esc_attr($field_key) . ']" value="1" ' . $checked . '>';
		echo '<span>' . esc_html($label) . '</span>';
		echo '</label>';

		echo '</div>';
		return;
	}

	echo '<label for="' . esc_attr($field_key) . '">' . esc_html($label) . '</label>';

	if ($type === 'textarea' || $type === 'textarea_raw' || $type === 'textarea_rich') {
		echo '<textarea id="' . esc_attr($field_key) . '" name="tg_team_member_fields[' . esc_attr($field_key) . ']">' . esc_textarea($value) . '</textarea>';

	} elseif ($type === 'image') {
		$image_id  = absint($value);
		$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';

		echo '<input type="hidden" id="' . esc_attr($field_key) . '" name="tg_team_member_fields[' . esc_attr($field_key) . ']" value="' . esc_attr($image_id) . '">';

		echo '<div class="tg-team-image-box">';
		echo '<img id="' . esc_attr($field_key) . '_preview" class="tg-team-image-preview" src="' . esc_url($image_url) . '" style="' . ($image_url ? '' : 'display:none;') . '" alt="">';

		echo '<div class="tg-team-image-actions">';
		echo '<button type="button" class="button tg-team-upload-image-button" data-target="' . esc_attr($field_key) . '" data-preview="' . esc_attr($field_key) . '_preview">Select Image</button>';
		echo '<button type="button" class="button tg-team-remove-image-button" data-target="' . esc_attr($field_key) . '" data-preview="' . esc_attr($field_key) . '_preview">Remove</button>';
		echo '</div>';

		echo '</div>';

	} elseif ($type === 'brand_checkboxes') {
		tg_render_team_member_brand_checkboxes($field_key, $value);

	} else {
		echo '<input type="' . esc_attr($type) . '" id="' . esc_attr($field_key) . '" name="tg_team_member_fields[' . esc_attr($field_key) . ']" value="' . esc_attr($value) . '">';
	}

	echo '</div>';
}

function tg_render_team_member_brand_checkboxes($field_key, $value) {
	$selected_ids = [];

	if (is_array($value)) {
		$selected_ids = array_map('absint', $value);
	} elseif (!empty($value)) {
		$selected_ids = array_filter(array_map('absint', explode(',', $value)));
	}

	$brands = get_posts([
		'post_type'      => 'our-brand',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	]);

	echo '<div class="tg-team-brand-checkboxes">';

	if (!empty($brands)) {
		foreach ($brands as $brand) {
			$brand_logo_id  = absint(get_post_meta($brand->ID, 'brand_logo', true));
			$brand_logo_url = $brand_logo_id ? wp_get_attachment_image_url($brand_logo_id, 'thumbnail') : '';

			echo '<label class="tg-team-brand-option">';

			echo '<input type="checkbox" name="tg_team_member_fields[' . esc_attr($field_key) . '][]" value="' . esc_attr($brand->ID) . '" ' . checked(in_array($brand->ID, $selected_ids, true), true, false) . '>';

			echo '<span class="tg-team-brand-option-content">';

			if ($brand_logo_url) {
				echo '<span class="tg-team-brand-logo">';
				echo '<img src="' . esc_url($brand_logo_url) . '" alt="">';
				echo '</span>';
			}

			echo '<span class="tg-team-brand-name">' . esc_html($brand->post_title) . '</span>';

			echo '</span>';
			echo '</label>';
		}
	} else {
		echo '<p>No brands found. Add brands under Our Brand first.</p>';
	}

	echo '</div>';
}

add_action('save_post_team-member', function ($post_id) {
	if (!isset($_POST['tg_team_member_nonce']) || !wp_verify_nonce($_POST['tg_team_member_nonce'], 'tg_save_team_member_fields')) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$allowed_fields = [];

	foreach (tg_team_member_field_groups() as $group) {
		foreach ($group['fields'] as $field_key => $field) {
			$allowed_fields[$field_key] = $field;
		}
	}

	$submitted_fields = isset($_POST['tg_team_member_fields']) && is_array($_POST['tg_team_member_fields'])
		? $_POST['tg_team_member_fields']
		: [];

	foreach ($allowed_fields as $field_key => $field) {
		$value = $submitted_fields[$field_key] ?? '';

		switch ($field['type']) {
			case 'email':
				$value = sanitize_email($value);
				break;

			case 'url':
				$value = esc_url_raw($value);
				break;

			case 'number':
				$value = is_numeric($value) ? $value : '';
				break;

			case 'image':
				$value = absint($value);
				break;

			case 'checkbox':
				$value = !empty($value) ? 1 : 0;
				break;

			case 'brand_checkboxes':
				if (is_array($value)) {
					$value = array_values(array_filter(array_map('absint', $value)));
				} else {
					$value = [];
				}
				break;

			case 'textarea_raw':
			case 'textarea_rich':
				$value = wp_kses_post($value);
				break;

			case 'textarea':
				$value = sanitize_textarea_field($value);
				break;

			default:
				$value = sanitize_text_field($value);
				break;
		}

		update_post_meta($post_id, $field_key, $value);
	}
});

function tg_team_member_admin_assets() {
	?>
	<style>
		#tg_team_member_fields .inside {
			margin: 0;
			padding: 0;
		}

		.tg-team-tabs-wrap {
			background: #fff;
		}

		.tg-team-tabs-nav {
			display: flex;
			flex-wrap: wrap;
			gap: 0;
			border-bottom: 1px solid #dcdcde;
			background: #f6f7f7;
			padding: 0 12px;
		}

		.tg-team-tab-button {
			appearance: none;
			border: 0;
			border-right: 1px solid #dcdcde;
			background: transparent;
			padding: 14px 18px;
			font-weight: 600;
			color: #1d2327;
			cursor: pointer;
		}

		.tg-team-tab-button:first-child {
			border-left: 1px solid #dcdcde;
		}

		.tg-team-tab-button.is-active {
			background: #fff;
			color: #2271b1;
			box-shadow: inset 0 3px 0 #2271b1;
		}

		.tg-team-tab-panel {
			display: none;
		}

		.tg-team-tab-panel.is-active {
			display: block;
		}

		.tg-team-panel-inner {
			padding: 22px;
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 18px 22px;
		}

		.tg-team-field {
			margin: 0;
		}

		.tg-team-field-textarea,
		.tg-team-field-textarea_raw,
		.tg-team-field-textarea_rich,
		.tg-team-field-brand_checkboxes {
			grid-column: 1 / -1;
		}

		.tg-team-field label {
			display: block;
			font-weight: 600;
			margin-bottom: 7px;
		}

		.tg-team-field input[type="text"],
		.tg-team-field input[type="url"],
		.tg-team-field input[type="email"],
		.tg-team-field input[type="number"],
		.tg-team-field textarea {
			width: 100%;
			max-width: 100%;
			border-radius: 6px;
		}

		.tg-team-field textarea {
			min-height: 180px;
		}

		.tg-team-checkbox-label {
			display: flex !important;
			align-items: center;
			gap: 8px;
			font-weight: 600;
			margin-top: 28px;
		}

		.tg-team-checkbox-label input {
			margin: 0;
		}

		.tg-team-image-box {
			border: 1px solid #dcdcde;
			border-radius: 8px;
			background: #f6f7f7;
			padding: 12px;
		}

		.tg-team-image-preview {
			display: block;
			max-width: 220px;
			height: auto;
			margin-bottom: 10px;
			border-radius: 6px;
			background: #fff;
			border: 1px solid #dcdcde;
		}

		.tg-team-image-actions {
			display: flex;
			gap: 8px;
			align-items: center;
		}

		.tg-team-brand-checkboxes {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 12px;
		}

		.tg-team-brand-option {
			display: flex !important;
			align-items: center;
			gap: 10px;
			margin: 0 !important;
			padding: 14px;
			border: 1px solid #dcdcde;
			border-radius: 8px;
			background: #f6f7f7;
			cursor: pointer;
		}

		.tg-team-brand-option input {
			margin: 0;
			flex: 0 0 auto;
		}

		.tg-team-brand-option-content {
			display: flex;
			align-items: center;
			gap: 12px;
			min-width: 0;
		}

		.tg-team-brand-logo {
			width: 70px;
			height: 46px;
			border: 1px solid #dcdcde;
			border-radius: 6px;
			background: #fff;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 6px;
			flex: 0 0 auto;
		}

		.tg-team-brand-logo img {
			display: block;
			max-width: 100%;
			max-height: 100%;
			object-fit: contain;
		}

		.tg-team-brand-name {
			font-weight: 600;
			color: #1d2327;
		}

		@media (max-width: 900px) {
			.tg-team-panel-inner,
			.tg-team-brand-checkboxes {
				grid-template-columns: 1fr;
			}
		}
		.tg-team-field-image {
			grid-column: span 1;
		}
	</style>

	<script>
		jQuery(document).ready(function ($) {

			$(document).on('click', '.tg-team-tab-button', function () {
				var tab = $(this).data('tab');

				$('.tg-team-tab-button').removeClass('is-active');
				$(this).addClass('is-active');

				$('.tg-team-tab-panel').removeClass('is-active');
				$('.tg-team-tab-panel[data-panel="' + tab + '"]').addClass('is-active');
			});

			$(document).on('click', '.tg-team-upload-image-button', function (e) {
				e.preventDefault();

				var button = $(this);
				var target = button.data('target');
				var preview = button.data('preview');

				var frame = wp.media({
					title: 'Select Image',
					button: {
						text: 'Use Image'
					},
					multiple: false,
					library: {
						type: 'image'
					}
				});

				frame.on('select', function () {
					var attachment = frame.state().get('selection').first().toJSON();

					$('#' + target).val(attachment.id);

					var imageUrl = attachment.sizes && attachment.sizes.medium
						? attachment.sizes.medium.url
						: attachment.url;

					$('#' + preview).attr('src', imageUrl).show();
				});

				frame.open();
			});

			$(document).on('click', '.tg-team-remove-image-button', function (e) {
				e.preventDefault();

				var target = $(this).data('target');
				var preview = $(this).data('preview');

				$('#' + target).val('');
				$('#' + preview).attr('src', '').hide();
			});

		});
	</script>
	<?php
}
