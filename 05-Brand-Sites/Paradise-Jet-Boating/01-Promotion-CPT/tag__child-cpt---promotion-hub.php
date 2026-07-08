<?php

/**
 * TAG - Promotion Hub
 */
/**
 * TAG Promotions - CPT + Meta Fields
 *
 * CPT:
 * - tag_promotion
 *
 * Purpose:
 * Single promotion/campaign CPT for TAG brand campaign pages, promo cards,
 * banners, schoolies offers, seasonal campaigns and landing pages.
 *
 * Use with Code Snippets / WPCode.
 */

if (!defined('ABSPATH')) {
	exit;
}

/* =========================================================
   1. Register CPT
========================================================= */

add_action('init', function () {

	$labels = [
		'name'                  => 'TAG Promotions',
		'singular_name'         => 'TAG Promotion',
		'menu_name'             => 'TAG Promotions',
		'name_admin_bar'        => 'TAG Promotion',
		'add_new'               => 'Add New',
		'add_new_item'          => 'Add New Promotion',
		'new_item'              => 'New Promotion',
		'edit_item'             => 'Edit Promotion',
		'view_item'             => 'View Promotion',
		'all_items'             => 'All Promotions',
		'search_items'          => 'Search Promotions',
		'not_found'             => 'No promotions found',
		'not_found_in_trash'    => 'No promotions found in Trash',
		'featured_image'        => 'Promotion Featured Image',
		'set_featured_image'    => 'Set promotion image',
		'remove_featured_image' => 'Remove promotion image',
		'use_featured_image'    => 'Use as promotion image',
	];

	$args = [
		'labels'              => $labels,
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => true,
		'rest_base'           => 'tag-promotions',
		'menu_position'       => 24,
		'menu_icon'           => 'dashicons-megaphone',
		'query_var'           => true,
		'rewrite'             => [
			'slug'       => 'promotion',
			'with_front' => false,
		],
		'capability_type'     => 'post',
		'has_archive'         => false,
		'hierarchical'        => false,
		'exclude_from_search' => false,
		'supports'            => [
			'title',
			'editor',
			'thumbnail',
			'excerpt',
			'revisions',
		],
	];

	register_post_type('tag_promotion', $args);
});


/* =========================================================
   2. Field Schema
========================================================= */

if (!function_exists('tag_promotions_get_meta_fields')) {
	function tag_promotions_get_meta_fields() {
		return [

			/* Campaign */
			'_tag_promo_campaign_name' => [
				'label'       => 'Campaign name',
				'type'        => 'text',
				'tab'         => 'campaign',
				'description' => 'Internal/admin campaign name.',
				'sanitize'    => 'text',
			],
			'_tag_promo_campaign_headline' => [
				'label'       => 'Campaign headline',
				'type'        => 'text',
				'tab'         => 'campaign',
				'description' => 'Main public-facing headline.',
				'sanitize'    => 'text',
			],
			'_tag_promo_campaign_intro' => [
				'label'       => 'Campaign intro',
				'type'        => 'textarea',
				'tab'         => 'campaign',
				'description' => 'Short intro used under the headline.',
				'sanitize'    => 'textarea',
			],
			'_tag_promo_campaign_theme' => [
				'label'       => 'Campaign theme',
				'type'        => 'select',
				'tab'         => 'campaign',
				'description' => 'Used for filtering and styling.',
				'options'     => [
					''                 => 'Select theme',
					'schoolies'         => 'Schoolies',
					'school_holidays'   => 'School Holidays',
					'family'            => 'Family',
					'locals'            => 'Locals',
					'seasonal'          => 'Seasonal',
					'gift_voucher'      => 'Gift Voucher',
					'partner'           => 'Partner',
					'trade'             => 'Trade',
					'package'           => 'Package',
					'last_minute'       => 'Last Minute',
					'general_campaign'  => 'General Campaign',
				],
				'sanitize'    => 'key',
			],
			'_tag_promo_status' => [
				'label'       => 'Status',
				'type'        => 'select',
				'tab'         => 'campaign',
				'description' => 'Frontend display status.',
				'options'     => [
					'draft'     => 'Draft',
					'scheduled' => 'Scheduled',
					'live'      => 'Live',
					'expired'   => 'Expired',
					'archived'  => 'Archived',
				],
				'default'     => 'draft',
				'sanitize'    => 'key',
			],
			'_tag_promo_display_priority' => [
				'label'       => 'Display priority',
				'type'        => 'number',
				'tab'         => 'campaign',
				'description' => 'Lower numbers can display first. Example: 1, 5, 10.',
				'default'     => '10',
				'sanitize'    => 'number',
			],

			/* Brand & Product */
			'_tag_promo_brands_included' => [
				'label'       => 'Brands included',
				'type'        => 'checkboxes',
				'tab'         => 'brand_product',
				'description' => 'Select which TAG brands this promotion belongs to.',
				'options'     => [
					'tours_group'              => 'Tours Group',
					'aquaduck_gold_coast'      => 'Aquaduck Gold Coast',
					'aquaduck_sunshine_coast'  => 'Aquaduck Sunshine Coast',
					'paradise_jet_boating'     => 'Paradise Jet Boating',
					'paradise_waterbikes'      => 'Paradise Waterbikes',
					'southern_cross_tours'     => 'Southern Cross Tours',
					'quackrduck_gold_coast'    => 'Quack’R’Duck Gold Coast',
				],
				'sanitize'    => 'array_keys',
			],
			'_tag_promo_products_included' => [
				'label'       => 'Products included',
				'type'        => 'textarea',
				'tab'         => 'brand_product',
				'description' => 'One product per line. Example: 40min JetBlast Ride.',
				'sanitize'    => 'textarea',
			],
			
			'_tag_promo_promotion_product_code' => [
				'label'       => 'Promotion product code',
				'type'        => 'text',
				'tab'         => 'brand_product',
				'description' => 'Unique campaign lookup code used for TAG cross-site promotion cards and API mapping. Example: TAG-GCTP, TAG-SCHOOLIES, TAG-SUMMER.',
				'sanitize'    => 'text',
			],
			
			'_tag_promo_destinations_included' => [
				'label'       => 'Destinations included',
				'type'        => 'checkboxes',
				'tab'         => 'brand_product',
				'description' => 'Select relevant destinations.',
				'options'     => [
					'gold_coast'             => 'Gold Coast',
					'surfers_paradise'       => 'Surfers Paradise',
					'broadwater'             => 'Broadwater',
					'mooloolaba'             => 'Mooloolaba',
					'sunshine_coast'         => 'Sunshine Coast',
					'tamborine_mountain'     => 'Tamborine Mountain',
					'lamington_national_park'=> 'Lamington National Park',
					'springbrook'            => 'Springbrook',
					'brisbane'               => 'Brisbane',
				],
				'sanitize'    => 'array_keys',
			],
			'_tag_promo_site_visibility' => [
				'label'       => 'Site visibility',
				'type'        => 'checkboxes',
				'tab'         => 'brand_product',
				'description' => 'Select which websites this promotion should be allowed to show on.',
				'options'     => [
					'tours_group'             => 'Tours Group website',
					'aquaduck'                => 'Aquaduck website',
					'paradise_jet_boating'    => 'Paradise Jet Boating website',
					'paradise_waterbikes'     => 'Paradise Waterbikes website',
					'southern_cross_tours'    => 'Southern Cross Tours website',
					'quackrduck'              => 'Quack’R’Duck website',
				],
				'sanitize'    => 'array_keys',
			],

			/* Dates */
			'_tag_promo_campaign_start_date' => [
				'label'       => 'Campaign start date',
				'type'        => 'date',
				'tab'         => 'dates',
				'description' => 'Internal campaign start date.',
				'sanitize'    => 'date',
			],
			'_tag_promo_campaign_end_date' => [
				'label'       => 'Campaign end date',
				'type'        => 'date',
				'tab'         => 'dates',
				'description' => 'Internal campaign end date.',
				'sanitize'    => 'date',
			],
			'_tag_promo_display_start_date' => [
				'label'       => 'Display start date',
				'type'        => 'date',
				'tab'         => 'dates',
				'description' => 'Date promotion should start showing on the website.',
				'sanitize'    => 'date',
			],
			'_tag_promo_display_end_date' => [
				'label'       => 'Display end date',
				'type'        => 'date',
				'tab'         => 'dates',
				'description' => 'Date promotion should stop showing on the website.',
				'sanitize'    => 'date',
			],
			'_tag_promo_travel_start_date' => [
				'label'       => 'Travel valid from',
				'type'        => 'date',
				'tab'         => 'dates',
				'description' => 'First travel/use date.',
				'sanitize'    => 'date',
			],
			'_tag_promo_travel_end_date' => [
				'label'       => 'Travel valid to',
				'type'        => 'date',
				'tab'         => 'dates',
				'description' => 'Last travel/use date.',
				'sanitize'    => 'date',
			],
			'_tag_promo_auto_hide_after_expiry' => [
				'label'       => 'Auto-hide after expiry',
				'type'        => 'toggle',
				'tab'         => 'dates',
				'description' => 'Hide promotion automatically after display end date.',
				'default'     => '1',
				'sanitize'    => 'bool',
			],

			/* Offer */
			'_tag_promo_offer_type' => [
				'label'       => 'Offer type',
				'type'        => 'select',
				'tab'         => 'offer',
				'description' => 'Main offer format.',
				'options'     => [
					''               => 'Select offer type',
					'fixed_price'    => 'Fixed price',
					'two_for_one'    => '2 for 1',
					'percentage_off' => 'Percentage off',
					'dollar_off'     => 'Dollar off',
					'package'        => 'Package',
					'value_add'      => 'Value add',
					'promo_code'     => 'Promo code',
					'other'          => 'Other',
				],
				'sanitize'    => 'key',
			],
			'_tag_promo_offer_label' => [
				'label'       => 'Offer label',
				'type'        => 'text',
				'tab'         => 'offer',
				'description' => 'Short label. Example: Schoolies Special.',
				'sanitize'    => 'text',
			],
			'_tag_promo_price_display' => [
				'label'       => 'Price display',
				'type'        => 'text',
				'tab'         => 'offer',
				'description' => 'Frontend price text. Example: ONLY $40 or 2 FOR A$60.',
				'sanitize'    => 'text',
			],
			'_tag_promo_original_price' => [
				'label'       => 'Original price',
				'type'        => 'number',
				'tab'         => 'offer',
				'description' => 'Original price, numbers only.',
				'sanitize'    => 'number',
			],
			'_tag_promo_sale_price' => [
				'label'       => 'Sale price',
				'type'        => 'number',
				'tab'         => 'offer',
				'description' => 'Sale price, numbers only.',
				'sanitize'    => 'number',
			],
			'_tag_promo_discount_value' => [
				'label'       => 'Discount value',
				'type'        => 'text',
				'tab'         => 'offer',
				'description' => 'Example: 50% off, $20 off, 2 for 1.',
				'sanitize'    => 'text',
			],
			'_tag_promo_promo_code' => [
				'label'       => 'Promo code',
				'type'        => 'text',
				'tab'         => 'offer',
				'description' => 'Example: SCHOOLIES25.',
				'sanitize'    => 'text',
			],
			'_tag_promo_schoolies_id_required' => [
				'label'       => 'Schoolies ID required',
				'type'        => 'toggle',
				'tab'         => 'offer',
				'description' => 'Turn on if the guest must show Schoolies ID.',
				'default'     => '0',
				'sanitize'    => 'bool',
			],
			'_tag_promo_offer_terms_short' => [
				'label'       => 'Short offer terms',
				'type'        => 'textarea',
				'tab'         => 'offer',
				'description' => 'Short terms displayed near the CTA.',
				'sanitize'    => 'textarea',
			],
			'_tag_promo_hero_feature_title' => [
				'label'       => 'Hero feature title',
				'type'        => 'text',
				'tab'         => 'offer',
				'description' => 'Optional extra hero feature title. Example: Buy 1 Get 1 Free!',
				'sanitize'    => 'text',
			],
			'_tag_promo_hero_feature_text' => [
				'label'       => 'Hero feature text',
				'type'        => 'text',
				'tab'         => 'offer',
				'description' => 'Optional extra hero feature text. Example: Official Schoolies activity partner.',
				'sanitize'    => 'text',
			],
			'_tag_promo_hero_feature_mode' => [
				'label'       => 'Hero feature display',
				'type'        => 'select',
				'tab'         => 'offer',
				'description' => 'Choose whether to add this as a fourth feature or replace an existing hero feature.',
				'options'     => [
					'append'    => 'Add as fourth feature',
					'replace_1' => 'Replace first feature',
					'replace_2' => 'Replace second feature',
					'replace_3' => 'Replace third feature',
				],
				'default'     => 'append',
				'sanitize'    => 'key',
			],
			
			'_tag_promo_terms_conditions' => [
				'label'       => 'Full terms & conditions',
				'type'        => 'wysiwyg',
				'tab'         => 'offer',
				'description' => 'Full campaign terms.',
				'sanitize'    => 'html',
			],

			/* CTAs */
			'_tag_promo_main_cta_text' => [
				'label'       => 'Main CTA text',
				'type'        => 'text',
				'tab'         => 'ctas',
				'description' => 'Example: Book Now.',
				'default'     => 'Book Now',
				'sanitize'    => 'text',
			],
			'_tag_promo_main_cta_url' => [
				'label'       => 'Main CTA URL',
				'type'        => 'url',
				'tab'         => 'ctas',
				'description' => 'Booking or landing URL.',
				'sanitize'    => 'url',
			],
			'_tag_promo_main_cta_target' => [
				'label'       => 'Main CTA opens in new tab',
				'type'        => 'toggle',
				'tab'         => 'ctas',
				'description' => 'Open main CTA in a new browser tab.',
				'default'     => '0',
				'sanitize'    => 'bool',
			],
			'_tag_promo_secondary_cta_text' => [
				'label'       => 'Secondary CTA text',
				'type'        => 'text',
				'tab'         => 'ctas',
				'description' => 'Example: Call Us.',
				'sanitize'    => 'text',
			],
			'_tag_promo_secondary_cta_url' => [
				'label'       => 'Secondary CTA URL',
				'type'        => 'url',
				'tab'         => 'ctas',
				'description' => 'Example: tel:+61700000000.',
				'sanitize'    => 'url_or_tel',
			],
			'_tag_promo_secondary_cta_target' => [
				'label'       => 'Secondary CTA opens in new tab',
				'type'        => 'toggle',
				'tab'         => 'ctas',
				'description' => 'Open secondary CTA in a new browser tab.',
				'default'     => '0',
				'sanitize'    => 'bool',
			],
			
			/* Booking Calendar */
			'_tag_promo_booking_system' => [
				'label'       => 'Booking system',
				'type'        => 'select',
				'tab'         => 'booking',
				'description' => 'Select the booking calendar system for this promotion.',
				'options'     => [
					''      => 'None',
					'rezdy' => 'Rezdy',
				],
				'default'     => 'rezdy',
				'sanitize'    => 'key',
			],
			'_tag_promo_rezdy_account' => [
				'label'       => 'Rezdy account',
				'type'        => 'text',
				'tab'         => 'booking',
				'description' => 'Rezdy account name. Example: paradisewaterbikes.',
				'default'     => 'paradisewaterbikes',
				'sanitize'    => 'text',
			],
			'_tag_promo_rezdy_product_code' => [
				'label'       => 'Rezdy product code',
				'type'        => 'text',
				'tab'         => 'booking',
				'description' => 'Primary Rezdy product code for the booking calendar.',
				'sanitize'    => 'text',
			],
			'_tag_promo_rezdy_product_code_alt' => [
				'label'       => 'Rezdy product code alt',
				'type'        => 'text',
				'tab'         => 'booking',
				'description' => 'Optional alternate Rezdy product code. Used for second tab/product option.',
				'sanitize'    => 'text',
			],

			/* Media */
			'_tag_promo_hero_image' => [
				'label'       => 'Hero image',
				'type'        => 'image',
				'tab'         => 'media',
				'description' => 'Main desktop hero image.',
				'sanitize'    => 'absint',
			],
			'_tag_promo_mobile_hero_image' => [
				'label'       => 'Mobile hero image',
				'type'        => 'image',
				'tab'         => 'media',
				'description' => 'Optional mobile-specific hero image.',
				'sanitize'    => 'absint',
			],
			'_tag_promo_card_image' => [
				'label'       => 'Card image',
				'type'        => 'image',
				'tab'         => 'media',
				'description' => 'Image used for promo cards and grids.',
				'sanitize'    => 'absint',
			],
			'_tag_promo_logo_override' => [
				'label'       => 'Logo override',
				'type'        => 'image',
				'tab'         => 'media',
				'description' => 'Optional campaign/brand logo override.',
				'sanitize'    => 'absint',
			],
			'_tag_promo_gallery_images' => [
				'label'       => 'Gallery images',
				'type'        => 'gallery',
				'tab'         => 'media',
				'description' => 'Select gallery images from the Media Library. Used by the campaign gallery section.',
				'sanitize'    => 'csv_ids',
			],
			'_tag_promo_gallery_label' => [
				'label'       => 'Gallery label',
				'type'        => 'text',
				'tab'         => 'media',
				'description' => 'Optional gallery pill label. Falls back to The Gallery.',
				'sanitize'    => 'text',
			],
			'_tag_promo_gallery_heading' => [
				'label'       => 'Gallery heading',
				'type'        => 'text',
				'tab'         => 'media',
				'description' => 'Optional gallery heading. Falls back to See [campaign headline] in Action.',
				'sanitize'    => 'text',
			],
			'_tag_promo_gallery_intro' => [
				'label'       => 'Gallery intro',
				'type'        => 'textarea',
				'tab'         => 'media',
				'description' => 'Optional short intro below the gallery heading.',
				'sanitize'    => 'textarea',
			],

			/* Design */
			'_tag_promo_campaign_colour' => [
				'label'       => 'Campaign colour',
				'type'        => 'color',
				'tab'         => 'design',
				'description' => 'Main campaign colour. Leave blank to use brand default later.',
				'sanitize'    => 'hex',
			],
			'_tag_promo_text_colour' => [
				'label'       => 'Text colour',
				'type'        => 'color',
				'tab'         => 'design',
				'description' => 'Optional text colour.',
				'sanitize'    => 'hex',
			],
			'_tag_promo_button_colour' => [
				'label'       => 'Button colour',
				'type'        => 'color',
				'tab'         => 'design',
				'description' => 'Optional button colour.',
				'sanitize'    => 'hex',
			],
			'_tag_promo_button_text_colour' => [
				'label'       => 'Button text colour',
				'type'        => 'color',
				'tab'         => 'design',
				'description' => 'Optional button text colour.',
				'sanitize'    => 'hex',
			],
			'_tag_promo_accent_colour' => [
				'label'       => 'Accent colour',
				'type'        => 'color',
				'tab'         => 'design',
				'description' => 'Optional accent colour.',
				'sanitize'    => 'hex',
			],
			'_tag_promo_layout_style' => [
				'label'       => 'Layout style',
				'type'        => 'select',
				'tab'         => 'design',
				'description' => 'Frontend layout style.',
				'options'     => [
					'hero_landing'  => 'Hero landing page',
					'compact_offer' => 'Compact offer',
					'card_grid'     => 'Card grid',
					'banner'        => 'Banner',
				],
				'default'     => 'hero_landing',
				'sanitize'    => 'key',
			],

			/* Landing Content */
			'_tag_promo_landing_intro_content' => [
				'label'       => 'Landing intro content',
				'type'        => 'wysiwyg',
				'tab'         => 'content',
				'description' => 'Opening content for the landing page.',
				'sanitize'    => 'html',
			],
			'_tag_promo_overview_content' => [
				'label'       => 'Overview content',
				'type'        => 'wysiwyg',
				'tab'         => 'content',
				'description' => 'Campaign or experience overview.',
				'sanitize'    => 'html',
			],
			'_tag_promo_highlights' => [
				'label'       => 'Highlights',
				'type'        => 'textarea',
				'tab'         => 'content',
				'description' => 'One highlight per line.',
				'sanitize'    => 'textarea',
			],
			'_tag_promo_inclusions' => [
				'label'       => 'Inclusions',
				'type'        => 'textarea',
				'tab'         => 'content',
				'description' => 'One inclusion per line.',
				'sanitize'    => 'textarea',
			],
			'_tag_promo_meeting_pickup' => [
				'label'       => 'Meeting & pickup',
				'type'        => 'wysiwyg',
				'tab'         => 'content',
				'description' => 'Meeting point, check-in and pickup details.',
				'sanitize'    => 'html',
			],
			'_tag_promo_what_to_expect' => [
				'label'       => 'What to expect',
				'type'        => 'wysiwyg',
				'tab'         => 'content',
				'description' => 'Experience flow or guest expectations.',
				'sanitize'    => 'html',
			],
			'_tag_promo_things_to_see' => [
				'label'       => 'Things to see',
				'type'        => 'wysiwyg',
				'tab'         => 'content',
				'description' => 'Optional sightseeing/experience details.',
				'sanitize'    => 'html',
			],
			'_tag_promo_important_info' => [
				'label'       => 'Important info',
				'type'        => 'wysiwyg',
				'tab'         => 'content',
				'description' => 'Restrictions, safety, what to bring, age limits, ID requirements.',
				'sanitize'    => 'html',
			],
			'_tag_promo_booking_info' => [
				'label'       => 'Booking info',
				'type'        => 'wysiwyg',
				'tab'         => 'content',
				'description' => 'Booking instructions or promo code usage.',
				'sanitize'    => 'html',
			],
			'_tag_promo_cancellation_policy' => [
				'label'       => 'Cancellation policy',
				'type'        => 'wysiwyg',
				'tab'         => 'content',
				'description' => 'Cancellation policy for this promotion.',
				'sanitize'    => 'html',
			],
			'_tag_promo_operator' => [
				'label'       => 'Operator',
				'type'        => 'text',
				'tab'         => 'content',
				'description' => 'Example: Paradise Jet Boating.',
				'sanitize'    => 'text',
			],
			'_tag_promo_content_blocks' => [
				'label'       => 'Flexible content blocks',
				'type'        => 'textarea',
				'tab'         => 'content',
				'description' => 'Optional JSON content blocks for future flexible sections.',
				'sanitize'    => 'textarea',
			],
		];
	}
}


/* =========================================================
   3. Sanitise Helpers
========================================================= */

if (!function_exists('tag_promotions_sanitize_value')) {
	function tag_promotions_sanitize_value($value, $field) {
		$sanitize = isset($field['sanitize']) ? $field['sanitize'] : 'text';

		switch ($sanitize) {
			case 'textarea':
				return sanitize_textarea_field($value);

			case 'html':
				return wp_kses_post($value);

			case 'url':
				return esc_url_raw($value);

			case 'url_or_tel':
				$value = trim((string) $value);

				if (strpos($value, 'tel:') === 0 || strpos($value, 'mailto:') === 0) {
					return sanitize_text_field($value);
				}

				return esc_url_raw($value);

			case 'number':
				return is_numeric($value) ? (string) $value : '';

			case 'absint':
				return absint($value);

			case 'bool':
				return !empty($value) ? '1' : '0';

			case 'date':
				$value = sanitize_text_field($value);
				return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : '';

			case 'key':
				return sanitize_key($value);

			case 'hex':
				return sanitize_hex_color($value);

			case 'csv_ids':
				$ids = array_filter(array_map('absint', explode(',', (string) $value)));
				return implode(',', $ids);

			case 'array_keys':
				if (!is_array($value)) {
					return [];
				}

				return array_values(array_filter(array_map('sanitize_key', $value)));

			case 'text':
			default:
				return sanitize_text_field($value);
		}
	}
}


/* =========================================================
   4. Register Meta for REST/API Future Use
========================================================= */

add_action('init', function () {
	$fields = tag_promotions_get_meta_fields();

	foreach ($fields as $meta_key => $field) {
		$type = 'string';

		if (isset($field['type']) && $field['type'] === 'checkboxes') {
			$type = 'array';
		}

		register_post_meta('tag_promotion', $meta_key, [
			'type'              => $type,
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => function () {
				return current_user_can('edit_posts');
			},
			'sanitize_callback' => function ($value) use ($field) {
				return tag_promotions_sanitize_value($value, $field);
			},
		]);
	}
});


/* =========================================================
   5. Add Meta Box
========================================================= */

add_action('add_meta_boxes', function () {
	add_meta_box(
		'tag_promotion_details',
		'TAG Promotion Details',
		'tag_promotions_render_meta_box',
		'tag_promotion',
		'normal',
		'high'
	);
});


/* =========================================================
   6. Render Admin UI
========================================================= */

if (!function_exists('tag_promotions_render_meta_box')) {
	function tag_promotions_render_meta_box($post) {
		wp_nonce_field('tag_promotions_save_meta', 'tag_promotions_meta_nonce');

		$fields = tag_promotions_get_meta_fields();

		$tabs = [
			'campaign'      => 'Campaign',
			'brand_product' => 'Brands & Products',
			'dates'         => 'Dates',
			'offer'         => 'Offer',
			'ctas'          => 'CTAs',
			'booking'       => 'Booking Calendar',
			'media'         => 'Media',
			'design'        => 'Design',
			'content'       => 'Landing Content',
		];

		echo '<div class="tag-promo-admin">';

		echo '<nav class="tag-promo-tabs">';
		$first_tab = true;

		foreach ($tabs as $tab_key => $tab_label) {
			echo '<button type="button" class="tag-promo-tab' . ($first_tab ? ' is-active' : '') . '" data-tab="' . esc_attr($tab_key) . '">';
			echo esc_html($tab_label);
			echo '</button>';
			$first_tab = false;
		}

		echo '</nav>';

		$first_panel = true;

		foreach ($tabs as $tab_key => $tab_label) {
			echo '<section class="tag-promo-panel' . ($first_panel ? ' is-active' : '') . '" data-panel="' . esc_attr($tab_key) . '">';
			echo '<h3>' . esc_html($tab_label) . '</h3>';

			foreach ($fields as $meta_key => $field) {
				if ($field['tab'] !== $tab_key) {
					continue;
				}

				$value = get_post_meta($post->ID, $meta_key, true);

				if ($value === '' && isset($field['default'])) {
					$value = $field['default'];
				}

				tag_promotions_render_field($post->ID, $meta_key, $field, $value);
			}

			echo '</section>';
			$first_panel = false;
		}

		echo '</div>';
	}
}


if (!function_exists('tag_promotions_render_field')) {
	function tag_promotions_render_field($post_id, $meta_key, $field, $value) {
		$type        = isset($field['type']) ? $field['type'] : 'text';
		$label       = isset($field['label']) ? $field['label'] : $meta_key;
		$description = isset($field['description']) ? $field['description'] : '';
		$name        = 'tag_promotions_meta[' . esc_attr($meta_key) . ']';

		echo '<div class="tag-promo-field tag-promo-field-' . esc_attr($type) . '">';
		echo '<label for="' . esc_attr($meta_key) . '"><strong>' . esc_html($label) . '</strong></label>';

		switch ($type) {
			case 'textarea':
				echo '<textarea id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '" rows="5">' . esc_textarea($value) . '</textarea>';
				break;

			case 'wysiwyg':
				wp_editor(
					$value,
					'tag_editor_' . md5($meta_key),
					[
						'textarea_name' => 'tag_promotions_meta[' . esc_attr($meta_key) . ']',
						'textarea_rows' => 7,
						'media_buttons' => true,
						'teeny'         => false,
						'quicktags'     => true,
					]
				);
				break;

			case 'select':
				echo '<select id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '">';

				foreach ($field['options'] as $option_value => $option_label) {
					echo '<option value="' . esc_attr($option_value) . '"' . selected($value, $option_value, false) . '>';
					echo esc_html($option_label);
					echo '</option>';
				}

				echo '</select>';
				break;

			case 'checkboxes':
				$selected_values = is_array($value) ? $value : [];

				echo '<div class="tag-promo-checkboxes">';

				foreach ($field['options'] as $option_value => $option_label) {
					$checked = in_array($option_value, $selected_values, true);

					echo '<label>';
					echo '<input type="checkbox" name="' . esc_attr($name) . '[]" value="' . esc_attr($option_value) . '"' . checked($checked, true, false) . '>';
					echo '<span>' . esc_html($option_label) . '</span>';
					echo '</label>';
				}

				echo '</div>';
				break;

			case 'toggle':
				echo '<label class="tag-promo-toggle">';
				echo '<input type="checkbox" id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '" value="1"' . checked($value, '1', false) . '>';
				echo '<span>Enabled</span>';
				echo '</label>';
				break;

			case 'image':
				$image_id  = absint($value);
				$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';

				echo '<div class="tag-promo-image-field">';
				echo '<input type="hidden" id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '" value="' . esc_attr($image_id) . '">';

				echo '<div class="tag-promo-image-preview">';
				if ($image_url) {
					echo '<img src="' . esc_url($image_url) . '" alt="">';
				}
				echo '</div>';

				echo '<button type="button" class="button tag-promo-upload-image" data-target="' . esc_attr($meta_key) . '">Choose Image</button> ';
				echo '<button type="button" class="button tag-promo-remove-image" data-target="' . esc_attr($meta_key) . '">Remove</button>';
				echo '</div>';
				break;
			
			case 'gallery':
				$gallery_ids = array_values(array_unique(array_filter(array_map('absint', explode(',', (string) $value)))));

				echo '<div class="tag-promo-gallery-field" data-gallery-field="' . esc_attr($meta_key) . '">';
				echo '<input type="hidden" id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '" value="' . esc_attr(implode(',', $gallery_ids)) . '">';

				echo '<div class="tag-promo-gallery-actions">';
				echo '<button type="button" class="button button-primary tag-promo-upload-gallery" data-target="' . esc_attr($meta_key) . '">Choose Gallery Images</button> ';
				echo '<button type="button" class="button tag-promo-clear-gallery" data-target="' . esc_attr($meta_key) . '">Clear Gallery</button>';
				echo '</div>';

				echo '<div class="tag-promo-gallery-preview">';

				foreach ($gallery_ids as $image_id) {
					$image_url = wp_get_attachment_image_url($image_id, 'thumbnail');

					if (!$image_url) {
						continue;
					}

					echo '<div class="tag-promo-gallery-item" data-id="' . esc_attr($image_id) . '">';
					echo '<img src="' . esc_url($image_url) . '" alt="">';
					echo '<button type="button" class="tag-promo-gallery-remove" aria-label="Remove image">×</button>';
					echo '<span>ID: ' . esc_html($image_id) . '</span>';
					echo '</div>';
				}

				echo '</div>';
				echo '</div>';
				break;

			case 'color':
				echo '<input type="color" id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '">';
				break;

			case 'date':
				echo '<input type="date" id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '">';
				break;

			case 'number':
				echo '<input type="number" id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" step="0.01">';
				break;

			case 'url':
			case 'text':
			default:
				echo '<input type="text" id="' . esc_attr($meta_key) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '">';
				break;
		}

		if (!empty($description)) {
			echo '<p class="description">' . esc_html($description) . '</p>';
		}

		echo '</div>';
	}
}


/* =========================================================
   7. Save Meta
========================================================= */

add_action('save_post_tag_promotion', function ($post_id) {

	if (
		!isset($_POST['tag_promotions_meta_nonce']) ||
		!wp_verify_nonce($_POST['tag_promotions_meta_nonce'], 'tag_promotions_save_meta')
	) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$fields = tag_promotions_get_meta_fields();
	$posted = isset($_POST['tag_promotions_meta']) && is_array($_POST['tag_promotions_meta'])
		? wp_unslash($_POST['tag_promotions_meta'])
		: [];

	foreach ($fields as $meta_key => $field) {
		$type = isset($field['type']) ? $field['type'] : 'text';

		if ($type === 'checkboxes') {
			$raw_value = isset($posted[$meta_key]) && is_array($posted[$meta_key]) ? $posted[$meta_key] : [];
		} elseif ($type === 'toggle') {
			$raw_value = isset($posted[$meta_key]) ? '1' : '0';
		} else {
			$raw_value = isset($posted[$meta_key]) ? $posted[$meta_key] : '';
		}

		$clean_value = tag_promotions_sanitize_value($raw_value, $field);

		update_post_meta($post_id, $meta_key, $clean_value);
	}

}, 10, 1);


/* =========================================================
   8. Admin Columns
========================================================= */

add_filter('manage_tag_promotion_posts_columns', function ($columns) {
	$new_columns = [];

	$new_columns['cb']                     = $columns['cb'];
	$new_columns['title']                  = 'Promotion';
	$new_columns['tag_promo_status']       = 'Status';
	$new_columns['tag_promo_theme']        = 'Theme';
	$new_columns['tag_promo_display_dates']= 'Display Dates';
	$new_columns['tag_promo_priority']     = 'Priority';
	$new_columns['date']                   = $columns['date'];

	return $new_columns;
});

add_action('manage_tag_promotion_posts_custom_column', function ($column, $post_id) {
	switch ($column) {
		case 'tag_promo_status':
			echo esc_html(get_post_meta($post_id, '_tag_promo_status', true));
			break;

		case 'tag_promo_theme':
			echo esc_html(get_post_meta($post_id, '_tag_promo_campaign_theme', true));
			break;

		case 'tag_promo_display_dates':
			$start = get_post_meta($post_id, '_tag_promo_display_start_date', true);
			$end   = get_post_meta($post_id, '_tag_promo_display_end_date', true);

			echo esc_html(trim($start . ' → ' . $end));
			break;

		case 'tag_promo_priority':
			echo esc_html(get_post_meta($post_id, '_tag_promo_display_priority', true));
			break;
	}
}, 10, 2);


/* =========================================================
   9. Admin CSS/JS
========================================================= */

add_action('admin_enqueue_scripts', function ($hook) {
	global $post_type;

	if ($post_type !== 'tag_promotion') {
		return;
	}

	wp_enqueue_media();
});

add_action('admin_footer', function () {
	global $post_type;

	if ($post_type !== 'tag_promotion') {
		return;
	}
	?>

	<style>
		.tag-promo-admin {
			margin-top: 12px;
		}

		.tag-promo-tabs {
			display: flex;
			flex-wrap: wrap;
			gap: 6px;
			margin: 0 0 18px;
			border-bottom: 1px solid #ccd0d4;
		}

		.tag-promo-tab {
			appearance: none;
			border: 1px solid #ccd0d4;
			border-bottom: none;
			background: #f6f7f7;
			padding: 10px 14px;
			cursor: pointer;
			font-weight: 600;
			border-radius: 6px 6px 0 0;
		}

		.tag-promo-tab.is-active {
			background: #ffffff;
			color: #1d2327;
		}

		.tag-promo-panel {
			display: none;
			max-width: 980px;
		}

		.tag-promo-panel.is-active {
			display: block;
		}

		.tag-promo-panel h3 {
			margin: 0 0 18px;
			font-size: 18px;
		}

		.tag-promo-field {
			margin: 0 0 22px;
		}

		.tag-promo-field label strong {
			display: block;
			margin-bottom: 6px;
		}

		.tag-promo-field input[type="text"],
		.tag-promo-field input[type="number"],
		.tag-promo-field input[type="date"],
		.tag-promo-field select,
		.tag-promo-field textarea {
			width: 100%;
			max-width: 760px;
		}

		.tag-promo-field textarea {
			min-height: 110px;
		}

		.tag-promo-checkboxes {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
			gap: 8px 16px;
			max-width: 860px;
			padding: 10px 12px;
			border: 1px solid #dcdcde;
			background: #fff;
		}

		.tag-promo-checkboxes label {
			display: flex;
			gap: 8px;
			align-items: center;
		}

		.tag-promo-toggle {
			display: inline-flex;
			gap: 8px;
			align-items: center;
		}

		.tag-promo-image-preview {
			margin-bottom: 10px;
			min-height: 20px;
		}

		.tag-promo-image-preview img {
			display: block;
			max-width: 260px;
			height: auto;
			border: 1px solid #dcdcde;
			background: #fff;
			padding: 4px;
		}
		
		.tag-promo-gallery-actions {
			display: flex;
			gap: 8px;
			align-items: center;
			margin-bottom: 12px;
		}

		.tag-promo-gallery-preview {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
			gap: 12px;
			max-width: 860px;
			margin-top: 12px;
		}

		.tag-promo-gallery-item {
			position: relative;
			background: #fff;
			border: 1px solid #dcdcde;
			border-radius: 6px;
			overflow: hidden;
		}

		.tag-promo-gallery-item img {
			display: block;
			width: 100%;
			height: 110px;
			object-fit: cover;
		}

		.tag-promo-gallery-item span {
			display: block;
			padding: 5px 6px;
			font-size: 11px;
			color: #50575e;
			background: #f6f7f7;
		}

		.tag-promo-gallery-remove {
			position: absolute;
			top: 5px;
			right: 5px;
			width: 24px;
			height: 24px;
			border: 0;
			border-radius: 50%;
			background: #d63638;
			color: #fff;
			cursor: pointer;
			font-size: 18px;
			line-height: 22px;
			padding: 0;
		}
	</style>

	<script>
		(function($) {
			$(document).on('click', '.tag-promo-tab', function() {
				var tab = $(this).data('tab');

				$('.tag-promo-tab').removeClass('is-active');
				$(this).addClass('is-active');

				$('.tag-promo-panel').removeClass('is-active');
				$('.tag-promo-panel[data-panel="' + tab + '"]').addClass('is-active');
			});

			$(document).on('click', '.tag-promo-upload-image', function(e) {
				e.preventDefault();

				var button = $(this);
				var target = button.data('target');
				var input = $('#' + target);
				var preview = button.closest('.tag-promo-image-field').find('.tag-promo-image-preview');

				var frame = wp.media({
					title: 'Choose Image',
					button: {
						text: 'Use Image'
					},
					multiple: false
				});

				frame.on('select', function() {
					var attachment = frame.state().get('selection').first().toJSON();

					input.val(attachment.id);

					var imageUrl = attachment.sizes && attachment.sizes.medium
						? attachment.sizes.medium.url
						: attachment.url;

					preview.html('<img src="' + imageUrl + '" alt="">');
				});

				frame.open();
			});

			$(document).on('click', '.tag-promo-remove-image', function(e) {
				e.preventDefault();

				var button = $(this);
				var target = button.data('target');

				$('#' + target).val('');
				button.closest('.tag-promo-image-field').find('.tag-promo-image-preview').empty();
			});
			
			$(document).on('click', '.tag-promo-upload-gallery', function(e) {
				e.preventDefault();

				var button = $(this);
				var target = button.data('target');
				var input = $('#' + target);
				var wrapper = button.closest('.tag-promo-gallery-field');
				var preview = wrapper.find('.tag-promo-gallery-preview');

				var frame = wp.media({
					title: 'Choose Gallery Images',
					button: {
						text: 'Use Gallery Images'
					},
					library: {
						type: 'image'
					},
					multiple: true
				});

				frame.on('open', function() {
					var selection = frame.state().get('selection');
					var ids = (input.val() || '').split(',').map(function(id) {
						return parseInt(id, 10);
					}).filter(function(id) {
						return id > 0;
					});

					ids.forEach(function(id) {
						var attachment = wp.media.attachment(id);
						attachment.fetch();
						selection.add(attachment ? [attachment] : []);
					});
				});

				frame.on('select', function() {
					var ids = [];
					preview.empty();

					frame.state().get('selection').each(function(attachment) {
						var data = attachment.toJSON();

						ids.push(data.id);

						var imageUrl = data.sizes && data.sizes.thumbnail
							? data.sizes.thumbnail.url
							: data.url;

						preview.append(
							'<div class="tag-promo-gallery-item" data-id="' + data.id + '">' +
								'<img src="' + imageUrl + '" alt="">' +
								'<button type="button" class="tag-promo-gallery-remove" aria-label="Remove image">×</button>' +
								'<span>ID: ' + data.id + '</span>' +
							'</div>'
						);
					});

					input.val(ids.join(','));
				});

				frame.open();
			});

			$(document).on('click', '.tag-promo-clear-gallery', function(e) {
				e.preventDefault();

				var button = $(this);
				var target = button.data('target');

				$('#' + target).val('');
				button.closest('.tag-promo-gallery-field').find('.tag-promo-gallery-preview').empty();
			});

			$(document).on('click', '.tag-promo-gallery-remove', function(e) {
				e.preventDefault();

				var item = $(this).closest('.tag-promo-gallery-item');
				var wrapper = item.closest('.tag-promo-gallery-field');
				var input = wrapper.find('input[type="hidden"]');
				var removeId = parseInt(item.data('id'), 10);

				var ids = (input.val() || '').split(',').map(function(id) {
					return parseInt(id, 10);
				}).filter(function(id) {
					return id > 0 && id !== removeId;
				});

				input.val(ids.join(','));
				item.remove();
			});
		})(jQuery);
	</script>

	<?php
});
