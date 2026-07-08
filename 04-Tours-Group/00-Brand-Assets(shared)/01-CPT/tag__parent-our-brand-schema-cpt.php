<?php

/**
 * Our Brand Schema
 */
/**
 * Native WordPress Section Tabs for Our Brand CPT
 * CPT: our-brand
 * No ACF required.
 *
 * Updated:
 * - Replaces person-based Brand Contacts repeater with Business Contact fields.
 * - Adds:
 *   business_website_url
 *   business_email_address
 *   business_contact_number
 *   business_media_library_url
 */

add_action('admin_enqueue_scripts', function ($hook) {
	global $post;

	if (($hook === 'post.php' || $hook === 'post-new.php') && isset($post->post_type) && $post->post_type === 'our-brand') {
		wp_enqueue_media();
	}
});

add_action('add_meta_boxes', function () {
	add_meta_box(
		'tg_our_brand_fields',
		'Our Brand Details',
		'tg_render_our_brand_tabbed_metabox',
		'our-brand',
		'normal',
		'high'
	);
});

function tg_our_brand_groups() {
	return [
		'branding' => [
			'label' => 'Branding',
			'fields' => [
				'tour_slogan' => ['label' => 'Slogan', 'type' => 'text'],
				'company_overview' => ['label' => 'Company Overview', 'type' => 'textarea'],
				'short_intro' => ['label' => 'Short Intro', 'type' => 'textarea'],
			],
		],

		'media' => [
			'label' => 'Media',
			'fields' => [
				'brand_logo' => ['label' => 'Brand Logo', 'type' => 'image'],
				'brand_logo_light' => ['label' => 'Brand Logo Light', 'type' => 'image'],
				'hero_image' => ['label' => 'Hero Image', 'type' => 'image'],
				'brand_gallery' => ['label' => 'Image Gallery', 'type' => 'gallery'],
				'video_url' => ['label' => 'Video URL', 'type' => 'url'],
			],
		],

		'experience' => [
			'label' => 'Experience',
			'fields' => [
				'tour_fleet' => ['label' => 'Our Fleet', 'type' => 'textarea'],
				'tour_highlights' => ['label' => 'Tour Highlights', 'type' => 'textarea'],
				'family_features' => ['label' => 'Family Features', 'type' => 'textarea'],
				'market_leadership' => ['label' => 'Market Leadership', 'type' => 'textarea'],
			],
		],

		'sustainability' => [
			'label' => 'Sustainability',
			'fields' => [
				'sustainability_info' => ['label' => 'Sustainability Info', 'type' => 'textarea'],
				'sustainability_partner_link' => ['label' => 'Partner Link', 'type' => 'url'],
				'sustainability_cta_label' => ['label' => 'Sustainability CTA Label', 'type' => 'text'],
				'booking_partnerships' => ['label' => 'Booking & Partnerships', 'type' => 'textarea'],
			],
		],

		'location' => [
			'label' => 'Location',
			'fields' => [
				'tour_address' => ['label' => 'Street Address', 'type' => 'text'],
				'tour_map' => ['label' => 'Map Embed Code', 'type' => 'textarea_raw'],
				'map_latitude' => ['label' => 'Map Latitude', 'type' => 'text'],
				'map_longitude' => ['label' => 'Map Longitude', 'type' => 'text'],
				'location_context' => ['label' => 'Location Context Info', 'type' => 'textarea_rich'],
			],
		],

		'reviews' => [
			'label' => 'Reviews',
			'fields' => [
				'review_rating' => ['label' => 'Review Rating', 'type' => 'number'],
				'review_count' => ['label' => 'Review Count', 'type' => 'number'],
				'review_source' => ['label' => 'Review Source', 'type' => 'text'],
				'review_embed' => ['label' => 'Review Embed Code', 'type' => 'textarea_raw'],
			],
		],
		
		'brand_resources' => [
			'label' => 'Brand Resources',
			'fields' => [
				'brand_resources_intro' => [
					'label' => 'Resources Intro',
					'type'  => 'textarea',
				],

				'brand_about_short' => [
					'label' => 'Short About Copy',
					'type'  => 'textarea',
				],

				'brand_about_long' => [
					'label' => 'Long About Copy',
					'type'  => 'textarea_rich',
				],

				'brand_public_website_url' => [
					'label' => 'Public Website URL',
					'type'  => 'url',
				],

				'brand_booking_url' => [
					'label' => 'Booking URL',
					'type'  => 'url',
				],

				'brand_media_kit_url' => [
					'label' => 'Media Kit URL',
					'type'  => 'url',
				],

				'social_facebook_url' => [
					'label' => 'Facebook URL',
					'type'  => 'url',
				],

				'social_instagram_url' => [
					'label' => 'Instagram URL',
					'type'  => 'url',
				],

				'social_youtube_url' => [
					'label' => 'YouTube URL',
					'type'  => 'url',
				],

				'social_tiktok_url' => [
					'label' => 'TikTok URL',
					'type'  => 'url',
				],

				'social_linkedin_url' => [
					'label' => 'LinkedIn URL',
					'type'  => 'url',
				],

				'social_tripadvisor_url' => [
					'label' => 'Tripadvisor URL',
					'type'  => 'url',
				],

				'social_google_review_url' => [
					'label' => 'Google Review URL',
					'type'  => 'url',
				],

				'instagram_handle' => [
					'label' => 'Instagram Handle',
					'type'  => 'text',
				],

				'tiktok_handle' => [
					'label' => 'TikTok Handle',
					'type'  => 'text',
				],

				'facebook_handle' => [
					'label' => 'Facebook Handle',
					'type'  => 'text',
				],

				'brand_mention_instructions' => [
					'label' => 'Brand Mention Instructions',
					'type'  => 'textarea',
				],

				'preferred_hyperlink_label' => [
					'label' => 'Preferred Hyperlink Label',
					'type'  => 'text',
				],

				'preferred_hyperlink_url' => [
					'label' => 'Preferred Hyperlink URL',
					'type'  => 'url',
				],

				'preferred_hashtags' => [
					'label' => 'Preferred Hashtags',
					'type'  => 'textarea',
				],

				'media_usage_notes' => [
					'label' => 'Media Usage Notes',
					'type'  => 'textarea',
				],
			],
		],

		'business_contact' => [
			'label' => 'Business Contact',
			'fields' => [
				'business_website_url' => [
					'label' => 'Website URL',
					'type'  => 'url',
				],
				'business_email_address' => [
					'label' => 'Business Email Address',
					'type'  => 'email',
				],
				'business_contact_number' => [
					'label' => 'Business Contact Number',
					'type'  => 'text',
				],
				'business_media_library_url' => [
					'label' => 'Media Library URL',
					'type'  => 'url',
				],
			],
		],
	];
}

function tg_get_our_brand_gallery_ids($post_id) {
	$gallery_value = get_post_meta($post_id, 'brand_gallery', true);

	$gallery_ids = [];

	if (!empty($gallery_value)) {
		if (is_array($gallery_value)) {
			$gallery_ids = $gallery_value;
		} else {
			$gallery_ids = explode(',', $gallery_value);
		}
	}

	$gallery_ids = array_filter(array_map('absint', $gallery_ids));

	if (empty($gallery_ids)) {
		for ($i = 1; $i <= 6; $i++) {
			$legacy_id = absint(get_post_meta($post_id, 'gallery_image_' . $i, true));

			if ($legacy_id) {
				$gallery_ids[] = $legacy_id;
			}
		}
	}

	return array_values(array_unique($gallery_ids));
}

function tg_render_our_brand_tabbed_metabox($post) {
	wp_nonce_field('tg_save_our_brand_fields', 'tg_our_brand_nonce');

	$groups = tg_our_brand_groups();

	echo '<div class="tg-brand-tabs-wrap">';

	echo '<div class="tg-brand-tabs-nav">';
	$first = true;

	foreach ($groups as $group_key => $group) {
		echo '<button type="button" class="tg-brand-tab-button ' . ($first ? 'is-active' : '') . '" data-tab="' . esc_attr($group_key) . '">';
		echo esc_html($group['label']);
		echo '</button>';
		$first = false;
	}

	echo '</div>';

	$first = true;

	foreach ($groups as $group_key => $group) {
		echo '<div class="tg-brand-tab-panel ' . ($first ? 'is-active' : '') . '" data-panel="' . esc_attr($group_key) . '">';
		echo '<div class="tg-brand-panel-inner">';

		foreach ($group['fields'] as $field_key => $field) {
			tg_render_our_brand_field($post->ID, $field_key, $field);
		}

		echo '</div>';
		echo '</div>';

		$first = false;
	}

	echo '</div>';

	tg_our_brand_admin_assets();
}

function tg_render_our_brand_field($post_id, $field_key, $field) {
	$value = get_post_meta($post_id, $field_key, true);
	$type  = $field['type'];
	$label = $field['label'];

	echo '<div class="tg-brand-field tg-brand-field-' . esc_attr($type) . '">';
	echo '<label for="' . esc_attr($field_key) . '">' . esc_html($label) . '</label>';

	if ($type === 'textarea' || $type === 'textarea_raw' || $type === 'textarea_rich') {

		echo '<textarea id="' . esc_attr($field_key) . '" name="tg_our_brand_fields[' . esc_attr($field_key) . ']">' . esc_textarea($value) . '</textarea>';

	} elseif ($type === 'image') {

		$image_id  = absint($value);
		$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';

		echo '<input type="hidden" id="' . esc_attr($field_key) . '" name="tg_our_brand_fields[' . esc_attr($field_key) . ']" value="' . esc_attr($image_id) . '">';

		echo '<div class="tg-image-box">';
		echo '<img id="' . esc_attr($field_key) . '_preview" class="tg-image-preview" src="' . esc_url($image_url) . '" style="' . ($image_url ? '' : 'display:none;') . '" alt="">';

		echo '<div class="tg-image-actions">';
		echo '<button type="button" class="button tg-upload-image-button" data-target="' . esc_attr($field_key) . '" data-preview="' . esc_attr($field_key) . '_preview">Select Image</button>';
		echo '<button type="button" class="button tg-remove-image-button" data-target="' . esc_attr($field_key) . '" data-preview="' . esc_attr($field_key) . '_preview">Remove</button>';
		echo '</div>';

		echo '</div>';

	} elseif ($type === 'gallery') {

		$gallery_ids   = tg_get_our_brand_gallery_ids($post_id);
		$gallery_value = implode(',', $gallery_ids);

		echo '<input type="hidden" id="' . esc_attr($field_key) . '" name="tg_our_brand_fields[' . esc_attr($field_key) . ']" value="' . esc_attr($gallery_value) . '">';

		echo '<div class="tg-gallery-box">';
		echo '<div id="' . esc_attr($field_key) . '_preview" class="tg-gallery-preview">';

		foreach ($gallery_ids as $image_id) {
			$image_url = wp_get_attachment_image_url($image_id, 'thumbnail');

			if ($image_url) {
				echo '<div class="tg-gallery-thumb" data-id="' . esc_attr($image_id) . '">';
				echo '<img src="' . esc_url($image_url) . '" alt="">';
				echo '</div>';
			}
		}

		echo '</div>';

		echo '<div class="tg-image-actions">';
		echo '<button type="button" class="button tg-upload-gallery-button" data-target="' . esc_attr($field_key) . '" data-preview="' . esc_attr($field_key) . '_preview">Select Gallery Images</button>';
		echo '<button type="button" class="button tg-remove-gallery-button" data-target="' . esc_attr($field_key) . '" data-preview="' . esc_attr($field_key) . '_preview">Clear Gallery</button>';
		echo '</div>';

		echo '</div>';

	} else {

		echo '<input type="' . esc_attr($type) . '" id="' . esc_attr($field_key) . '" name="tg_our_brand_fields[' . esc_attr($field_key) . ']" value="' . esc_attr($value) . '">';

	}

	echo '</div>';
}

add_action('save_post_our-brand', function ($post_id) {
	if (!isset($_POST['tg_our_brand_nonce']) || !wp_verify_nonce($_POST['tg_our_brand_nonce'], 'tg_save_our_brand_fields')) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$allowed_fields = [];

	foreach (tg_our_brand_groups() as $group) {
		foreach ($group['fields'] as $field_key => $field) {
			$allowed_fields[$field_key] = $field;
		}
	}

	$submitted_fields = isset($_POST['tg_our_brand_fields']) && is_array($_POST['tg_our_brand_fields'])
		? $_POST['tg_our_brand_fields']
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

			case 'gallery':
				$ids = explode(',', $value);
				$ids = array_filter(array_map('absint', $ids));
				$value = implode(',', $ids);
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

function tg_our_brand_admin_assets() {
	?>
	<style>
		#tg_our_brand_fields .inside {
			margin: 0;
			padding: 0;
		}

		.tg-brand-tabs-wrap {
			background: #fff;
		}

		.tg-brand-tabs-nav {
			display: flex;
			flex-wrap: wrap;
			gap: 0;
			border-bottom: 1px solid #dcdcde;
			background: #f6f7f7;
			padding: 0 12px;
		}

		.tg-brand-tab-button {
			appearance: none;
			border: 0;
			border-right: 1px solid #dcdcde;
			background: transparent;
			padding: 14px 18px;
			font-weight: 600;
			color: #1d2327;
			cursor: pointer;
		}

		.tg-brand-tab-button:first-child {
			border-left: 1px solid #dcdcde;
		}

		.tg-brand-tab-button.is-active {
			background: #fff;
			color: #2271b1;
			box-shadow: inset 0 3px 0 #2271b1;
		}

		.tg-brand-tab-panel {
			display: none;
		}

		.tg-brand-tab-panel.is-active {
			display: block;
		}

		.tg-brand-panel-inner {
			padding: 22px;
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 18px 22px;
		}

		.tg-brand-field {
			margin: 0;
		}

		.tg-brand-field-textarea,
		.tg-brand-field-textarea_raw,
		.tg-brand-field-textarea_rich,
		.tg-brand-field-gallery {
			grid-column: 1 / -1;
		}

		.tg-brand-field label {
			display: block;
			font-weight: 600;
			margin-bottom: 7px;
		}

		.tg-brand-field input[type="text"],
		.tg-brand-field input[type="url"],
		.tg-brand-field input[type="email"],
		.tg-brand-field input[type="number"],
		.tg-brand-field textarea {
			width: 100%;
			max-width: 100%;
			border-radius: 6px;
		}

		.tg-brand-field textarea {
			min-height: 120px;
		}

		.tg-image-box,
		.tg-gallery-box {
			border: 1px solid #dcdcde;
			border-radius: 8px;
			background: #f6f7f7;
			padding: 12px;
		}

		.tg-image-preview {
			display: block;
			max-width: 220px;
			height: auto;
			margin-bottom: 10px;
			border-radius: 6px;
			background: #fff;
			border: 1px solid #dcdcde;
		}

		.tg-image-actions {
			display: flex;
			gap: 8px;
			align-items: center;
		}

		.tg-gallery-preview {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
			gap: 10px;
			margin-bottom: 12px;
		}

		.tg-gallery-thumb {
			background: #fff;
			border: 1px solid #dcdcde;
			border-radius: 6px;
			overflow: hidden;
			aspect-ratio: 1 / 1;
		}

		.tg-gallery-thumb img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}

		@media (max-width: 900px) {
			.tg-brand-panel-inner {
				grid-template-columns: 1fr;
			}
		}
	</style>

	<script>
		jQuery(document).ready(function ($) {

			$(document).on('click', '.tg-brand-tab-button', function () {
				var tab = $(this).data('tab');

				$('.tg-brand-tab-button').removeClass('is-active');
				$(this).addClass('is-active');

				$('.tg-brand-tab-panel').removeClass('is-active');
				$('.tg-brand-tab-panel[data-panel="' + tab + '"]').addClass('is-active');
			});

			$(document).on('click', '.tg-upload-image-button', function (e) {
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

			$(document).on('click', '.tg-remove-image-button', function (e) {
				e.preventDefault();

				var target = $(this).data('target');
				var preview = $(this).data('preview');

				$('#' + target).val('');
				$('#' + preview).attr('src', '').hide();
			});

			$(document).on('click', '.tg-upload-gallery-button', function (e) {
				e.preventDefault();

				var button = $(this);
				var target = button.data('target');
				var preview = button.data('preview');

				var currentIds = $('#' + target).val()
					? $('#' + target).val().split(',').map(function (id) {
						return parseInt(id, 10);
					}).filter(Boolean)
					: [];

				var frame = wp.media({
					title: 'Select Gallery Images',
					button: {
						text: 'Use Gallery Images'
					},
					multiple: true,
					library: {
						type: 'image'
					}
				});

				frame.on('open', function () {
					var selection = frame.state().get('selection');

					currentIds.forEach(function (id) {
						var attachment = wp.media.attachment(id);

						if (attachment) {
							attachment.fetch();
							selection.add(attachment);
						}
					});
				});

				frame.on('select', function () {
					var selection = frame.state().get('selection');
					var ids = [];
					var html = '';

					selection.each(function (attachment) {
						var item = attachment.toJSON();

						if (!item.id) {
							return;
						}

						ids.push(item.id);

						var imageUrl = item.sizes && item.sizes.thumbnail
							? item.sizes.thumbnail.url
							: item.url;

						html += '<div class="tg-gallery-thumb" data-id="' + item.id + '">';
						html += '<img src="' + imageUrl + '" alt="">';
						html += '</div>';
					});

					$('#' + target).val(ids.join(','));
					$('#' + preview).html(html);
				});

				frame.open();
			});

			$(document).on('click', '.tg-remove-gallery-button', function (e) {
				e.preventDefault();

				var target = $(this).data('target');
				var preview = $(this).data('preview');

				$('#' + target).val('');
				$('#' + preview).html('');
			});

		});
	</script>
	<?php
}
