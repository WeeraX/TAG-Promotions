<?php

/**
 * TAG Campaign API
 */
/**
 * TAG Promotions - Public Campaign Cards API
 * Endpoint: /wp-json/tag-promos/v1/cards/TAG-SCHOOLIES
 */

if (!defined('ABSPATH')) exit;

add_action('rest_api_init', function () {
	register_rest_route('tag-promos/v1', '/cards/(?P<code>[A-Za-z0-9_-]+)', [
		'methods'             => 'GET',
		'callback'            => 'tag_promos_public_cards_by_campaign_code',
		'permission_callback' => '__return_true',
	]);
});

if (!function_exists('tag_promos_public_lines_to_array')) {
	function tag_promos_public_lines_to_array($value) {
		$lines = preg_split('/\r\n|\r|\n/', (string) $value);

		return array_values(array_filter(array_map(function ($line) {
			return trim(wp_strip_all_tags($line));
		}, $lines)));
	}
}

if (!function_exists('tag_promos_public_get_image_url')) {
	function tag_promos_public_get_image_url($post_id) {
		$card_image_id = absint(get_post_meta($post_id, '_tag_promo_card_image', true));
		$hero_image_id = absint(get_post_meta($post_id, '_tag_promo_hero_image', true));

		if ($card_image_id) {
			$image = wp_get_attachment_image_url($card_image_id, 'large');

			if ($image) {
				return $image;
			}
		}

		if ($hero_image_id) {
			$image = wp_get_attachment_image_url($hero_image_id, 'large');

			if ($image) {
				return $image;
			}
		}

		$image = get_the_post_thumbnail_url($post_id, 'large');

		return $image ? $image : '';
	}
}

if (!function_exists('tag_promos_public_is_active')) {
	function tag_promos_public_is_active($post_id) {
		if (get_post_type($post_id) !== 'tag_promotion') {
			return false;
		}

		if (get_post_status($post_id) !== 'publish') {
			return false;
		}

		$status = get_post_meta($post_id, '_tag_promo_status', true);

		if ($status !== 'live') {
			return false;
		}

		$today         = current_time('Y-m-d');
		$display_start = get_post_meta($post_id, '_tag_promo_display_start_date', true);
		$display_end   = get_post_meta($post_id, '_tag_promo_display_end_date', true);

		if ($display_start && $today < $display_start) {
			return false;
		}

		if ($display_end && $today > $display_end) {
			return false;
		}

		return true;
	}
}

function tag_promos_public_cards_by_campaign_code($request) {
	$campaign_code = sanitize_text_field($request['code']);

	if ($campaign_code === '') {
		return new WP_Error('tag_promo_missing_code', 'Campaign code missing.', ['status' => 400]);
	}

	$query = new WP_Query([
		'post_type'      => 'tag_promotion',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'no_found_rows'  => true,
		'meta_query'     => [
			[
				'key'     => '_tag_promo_promotion_product_code',
				'value'   => $campaign_code,
				'compare' => '=',
			],
		],
	]);

	$cards = [];

	if ($query->have_posts()) {
		foreach ($query->posts as $post) {
			$post_id = (int) $post->ID;

			if (!tag_promos_public_is_active($post_id)) {
				continue;
			}

			$cards[] = [
				'id'                   => $post_id,
				'promotionProductCode' => $campaign_code,
				'title'                => get_the_title($post_id),
				'brand'                => get_post_meta($post_id, '_tag_promo_operator', true),
				'headline'             => get_post_meta($post_id, '_tag_promo_campaign_headline', true),
				'intro'                => get_post_meta($post_id, '_tag_promo_campaign_intro', true),
				'offerLabel'           => get_post_meta($post_id, '_tag_promo_offer_label', true),
				'offer'                => get_post_meta($post_id, '_tag_promo_price_display', true),
				'promoCode'            => get_post_meta($post_id, '_tag_promo_promo_code', true),
				'products'             => tag_promos_public_lines_to_array(get_post_meta($post_id, '_tag_promo_products_included', true)),
				'image'                => tag_promos_public_get_image_url($post_id),
				'url'                  => get_permalink($post_id),
				'priority'             => absint(get_post_meta($post_id, '_tag_promo_display_priority', true)),
			];
		}
	}

	wp_reset_postdata();

	usort($cards, function ($a, $b) {
		$a_priority = !empty($a['priority']) ? (int) $a['priority'] : 999;
		$b_priority = !empty($b['priority']) ? (int) $b['priority'] : 999;

		if ($a_priority === $b_priority) {
			return strcmp($a['title'], $b['title']);
		}

		return $a_priority <=> $b_priority;
	});

	return rest_ensure_response([
		'campaignCode' => $campaign_code,
		'count'        => count($cards),
		'cards'        => $cards,
	]);
}
