<?php

/**
 * TAG Campaigns Section Module - Hero
 */
/**
 * Tours Group - Dynamic Campaign Hero
 *
 * Shortcode:
 * [tg_campaign_hero]
 * [tg_campaign_hero code="TAG-SCHOOLIES"]
 * [tg_campaign_hero id="123"]
 */

if (!defined('ABSPATH')) exit;

remove_shortcode('tg_campaign_hero');

if (!function_exists('tg_campaign_hero_v4_normalise')) {
	function tg_campaign_hero_v4_normalise($value) {
		$value = strtolower(trim((string) $value));
		$value = preg_replace('/[^a-z0-9]+/', '', $value);
		return $value ? $value : '';
	}
}

if (!function_exists('tg_campaign_hero_v4_resolve_campaign_post_id')) {
	function tg_campaign_hero_v4_resolve_campaign_post_id($post_id = 0, $campaign_code = '') {
		$post_id = absint($post_id);

		if ($post_id && get_post_type($post_id) === 'tg_campaign') {
			return $post_id;
		}

		if (is_singular('tg_campaign')) {
			return absint(get_the_ID());
		}

		$campaign_code = strtoupper(trim((string) $campaign_code));

		if (!$campaign_code) {
			return 0;
		}

		$query = new WP_Query([
			'post_type'      => 'tg_campaign',
			'post_status'    => ['publish', 'draft', 'pending', 'future', 'private'],
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => [
				[
					'key'     => '_tg_campaign_code',
					'value'   => $campaign_code,
					'compare' => '=',
				],
			],
		]);

		$resolved_id = !empty($query->posts[0]) ? absint($query->posts[0]) : 0;

		wp_reset_postdata();

		return $resolved_id;
	}
}

if (!function_exists('tg_campaign_hero_v4_get_image_url')) {
	function tg_campaign_hero_v4_get_image_url($post_id, $keys, $size = 'large') {
		foreach ((array) $keys as $key) {
			$value = get_post_meta($post_id, $key, true);

			if (is_array($value)) {
				if (!empty($value['ID'])) {
					$value = $value['ID'];
				} elseif (!empty($value['id'])) {
					$value = $value['id'];
				} elseif (!empty($value['url'])) {
					return esc_url_raw($value['url']);
				} else {
					$value = reset($value);
				}
			}

			if (is_numeric($value)) {
				$url = wp_get_attachment_image_url(absint($value), $size);

				if ($url) {
					return $url;
				}
			}

			if (is_string($value) && filter_var($value, FILTER_VALIDATE_URL)) {
				return esc_url_raw($value);
			}
		}

		$featured = get_the_post_thumbnail_url($post_id, $size);

		return $featured ? $featured : '';
	}
}

if (!function_exists('tg_campaign_hero_v4_get_source_logo_url')) {
	function tg_campaign_hero_v4_get_source_logo_url($campaign_post_id, $source_key, $size = 'medium') {
		$campaign_post_id = absint($campaign_post_id);
		$source_key       = sanitize_key($source_key);

		if (!$campaign_post_id || !$source_key) {
			return '';
		}

		if (function_exists('tg_campaign_get_source_logo_url')) {
			$url = tg_campaign_get_source_logo_url($campaign_post_id, $source_key, $size);

			if ($url) {
				return $url;
			}
		}

		$saved_logos = get_post_meta($campaign_post_id, '_tg_campaign_source_logos', true);

		if (is_array($saved_logos) && !empty($saved_logos[$source_key])) {
			$url = wp_get_attachment_image_url(absint($saved_logos[$source_key]), $size);

			if ($url) {
				return $url;
			}
		}

		$remembered_logos = get_option('tg_campaign_remembered_source_logos', []);

		if (is_array($remembered_logos) && !empty($remembered_logos[$source_key])) {
			$url = wp_get_attachment_image_url(absint($remembered_logos[$source_key]), $size);

			if ($url) {
				return $url;
			}
		}

		return '';
	}
}

if (!function_exists('tg_campaign_hero_v4_get_source_aliases')) {
	function tg_campaign_hero_v4_get_source_aliases($source_key, $brand_name = '') {
		$source_key = sanitize_key($source_key);

		$aliases = [
			'aquaduck' => [
				'aquaduck',
				'aquaduck gold coast',
				'aquaduck sunshine coast',
			],
			'paradise_jet_boating' => [
				'paradise jet boating',
				'paradise jetboat',
				'jet boating',
				'pjb',
			],
			'southern_cross_tours' => [
				'southern cross tours',
				'southern cross',
				'sct',
			],
			'quackrduck' => [
				'quackrduck',
				'quack r duck',
				'quack’ r duck',
				'quack’R’duck',
				'quack duck',
			],
			'paradise_waterbikes' => [
				'paradise waterbikes',
				'paradise water bikes',
				'waterbikes',
				'water bikes',
			],
		];

		$list = $aliases[$source_key] ?? [];

		if (!empty($brand_name)) {
			array_unshift($list, $brand_name);
		}

		return array_values(array_filter(array_unique(array_map('trim', $list))));
	}
}

if (!function_exists('tg_campaign_hero_v4_resolve_brand_post')) {
	function tg_campaign_hero_v4_resolve_brand_post($source_key, $brand_name = '') {
		$aliases = tg_campaign_hero_v4_get_source_aliases($source_key, $brand_name);

		if (empty($aliases)) {
			return 0;
		}

		$normalised_aliases = array_map('tg_campaign_hero_v4_normalise', $aliases);
		$normalised_aliases = array_values(array_filter(array_unique($normalised_aliases)));

		$query = new WP_Query([
			'post_type'      => 'our-brand',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => [
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			],
		]);

		if (!$query->have_posts()) {
			wp_reset_postdata();
			return 0;
		}

		$best_post_id = 0;
		$best_score   = 0;

		foreach ($query->posts as $post) {
			$post_id = absint($post->ID);

			$title_normal = tg_campaign_hero_v4_normalise($post->post_title);
			$slug_normal  = tg_campaign_hero_v4_normalise($post->post_name);
			$match_text   = $title_normal . ' ' . $slug_normal;

			foreach ($normalised_aliases as $alias) {
				$score = 0;

				if ($title_normal === $alias) {
					$score = 100;
				} elseif ($slug_normal === $alias) {
					$score = 95;
				} elseif (strpos($title_normal, $alias) !== false) {
					$score = 80;
				} elseif (strpos($slug_normal, $alias) !== false) {
					$score = 75;
				} elseif (strpos($match_text, $alias) !== false) {
					$score = 65;
				} elseif (strpos($alias, $title_normal) !== false && strlen($title_normal) > 5) {
					$score = 55;
				}

				if ($score > $best_score) {
					$best_score   = $score;
					$best_post_id = $post_id;
				}
			}
		}

		wp_reset_postdata();

		return $best_post_id;
	}
}

if (!function_exists('tg_campaign_hero_v4_get_source_accent')) {
	function tg_campaign_hero_v4_get_source_accent($source_key) {
		$source_key = sanitize_key($source_key);

		switch ($source_key) {
			case 'aquaduck':
				return [
					'accent' => 'var(--tg-brand-aquaduck-blue)',
					'text'   => 'var(--tg-color-secondary)',
				];

			case 'paradise_jet_boating':
				return [
					'accent' => 'var(--tg-brand-pjb-yellow)',
					'text'   => 'var(--tg-brand-pjb-black)',
				];

			case 'southern_cross_tours':
				return [
					'accent' => 'var(--tg-brand-sct-green)',
					'text'   => 'var(--tg-color-secondary)',
				];

			case 'quackrduck':
				return [
					'accent' => 'var(--tg-brand-qrd-orange)',
					'text'   => 'var(--tg-color-secondary)',
				];

			case 'paradise_waterbikes':
				return [
					'accent' => 'var(--tg-color-blue)',
					'text'   => 'var(--tg-color-secondary)',
				];

			default:
				return [
					'accent' => 'var(--tg-color-blue)',
					'text'   => 'var(--tg-color-secondary)',
				];
		}
	}
}

if (!function_exists('tg_campaign_hero_v4_get_card_offer_label')) {
	function tg_campaign_hero_v4_get_card_offer_label($card) {
		foreach (['offerLabel', 'offer_label', 'label', 'offer'] as $key) {
			if (!empty($card[$key])) {
				return trim((string) $card[$key]);
			}
		}

		return '';
	}
}

if (!function_exists('tg_campaign_hero_v4_get_card_promo_code')) {
	function tg_campaign_hero_v4_get_card_promo_code($card) {
		foreach (['promoCode', 'promo_code'] as $key) {
			if (!empty($card[$key])) {
				return trim((string) $card[$key]);
			}
		}

		return '';
	}
}

if (!function_exists('tg_campaign_hero_v4_get_remote_logo')) {
	function tg_campaign_hero_v4_get_remote_logo($card) {
		foreach (['brandLogoLight', 'brand_logo_light', 'brandLogo', 'brand_logo', 'logoUrl', 'logo_url', 'logo'] as $key) {
			if (!empty($card[$key]) && filter_var($card[$key], FILTER_VALIDATE_URL)) {
				return esc_url_raw($card[$key]);
			}
		}

		return '';
	}
}

if (!function_exists('tg_campaign_hero_v4_get_profile')) {
	function tg_campaign_hero_v4_get_profile($campaign_post_id, $source_key, $brand_name = '', $card = []) {
		$source_key    = sanitize_key($source_key);
		$source_accent = tg_campaign_hero_v4_get_source_accent($source_key);

		$profile = [
			'title'  => trim((string) $brand_name),
			'logo'   => '',
			'image'  => '',
			'accent' => $source_accent['accent'],
			'text'   => $source_accent['text'],
		];

		$source_logo = tg_campaign_hero_v4_get_source_logo_url($campaign_post_id, $source_key, 'medium');

		if ($source_logo) {
			$profile['logo'] = $source_logo;
		}

		if (!$profile['logo']) {
			$remote_logo = tg_campaign_hero_v4_get_remote_logo($card);

			if ($remote_logo) {
				$profile['logo'] = $remote_logo;
			}
		}

		if (!empty($card['image']) && filter_var($card['image'], FILTER_VALIDATE_URL)) {
			$profile['image'] = esc_url_raw($card['image']);
		}

		$brand_post_id = tg_campaign_hero_v4_resolve_brand_post($source_key, $brand_name);

		if ($brand_post_id) {
			$profile['title'] = get_the_title($brand_post_id);

			if (!$profile['logo']) {
				$profile['logo'] = tg_campaign_hero_v4_get_image_url($brand_post_id, [
					'brand_logo_light',
					'brand_logo',
				], 'medium');
			}

			if (!$profile['image']) {
				$profile['image'] = tg_campaign_hero_v4_get_image_url($brand_post_id, [
					'hero_image',
				], 'large');
			}

			if (function_exists('tg_brand_other_brands_get_accent_colour')) {
				$colours = tg_brand_other_brands_get_accent_colour($brand_post_id);

				if (is_array($colours) && !empty($colours['accent']) && !empty($colours['text'])) {
					$profile['accent'] = $colours['accent'];
					$profile['text']   = $colours['text'];
				}
			}
		}

		if (!$profile['title'] && !empty($card['brand'])) {
			$profile['title'] = trim((string) $card['brand']);
		}

		if (!$profile['title'] && !empty($card['sourceLabel'])) {
			$profile['title'] = trim((string) $card['sourceLabel']);
		}

		return $profile;
	}
}

add_shortcode('tg_campaign_hero', function ($atts) {
	if (
		!function_exists('tg_campaign_remote_sources') ||
		!function_exists('tg_campaign_get_selected_sources') ||
		!function_exists('tg_campaign_fetch_cards')
	) {
		return '';
	}

	$atts = shortcode_atts([
		'id'          => '',
		'code'        => '',
		'button_text' => 'View Promotions',
		'target'      => '#tgCampaignCardsSection',
		'icon'        => 'celebration',
	], $atts, 'tg_campaign_hero');

	$campaign_code = sanitize_text_field($atts['code']);
	$campaign_code = strtoupper(trim((string) $campaign_code));

	$post_id = tg_campaign_hero_v4_resolve_campaign_post_id($atts['id'], $campaign_code);

	if (!$campaign_code && $post_id) {
		$campaign_code = strtoupper(trim((string) get_post_meta($post_id, '_tg_campaign_code', true)));
	}

	if (!$campaign_code) {
		return '';
	}

	$cards = [];

	$sources = $post_id
		? tg_campaign_get_selected_sources($post_id)
		: tg_campaign_remote_sources();

	foreach ($sources as $source_key => $source) {
		$remote_cards = tg_campaign_fetch_cards($source['site'], $campaign_code);

		foreach ($remote_cards as $card) {
			$card['sourceKey']   = $source_key;
			$card['sourceSite']  = $source['site'];
			$card['sourceLabel'] = $source['label'];
			$cards[] = $card;
		}
	}

	usort($cards, function ($a, $b) {
		$a_priority = !empty($a['priority']) ? (int) $a['priority'] : 999;
		$b_priority = !empty($b['priority']) ? (int) $b['priority'] : 999;

		if ($a_priority !== $b_priority) {
			return $a_priority <=> $b_priority;
		}

		$preferred_order = [
			'paradise_jet_boating' => 1,
			'paradise_waterbikes'  => 2,
			'aquaduck'             => 3,
		];

		$a_source = sanitize_key($a['sourceKey'] ?? '');
		$b_source = sanitize_key($b['sourceKey'] ?? '');

		$a_order = $preferred_order[$a_source] ?? 999;
		$b_order = $preferred_order[$b_source] ?? 999;

		if ($a_order !== $b_order) {
			return $a_order <=> $b_order;
		}

		return strcmp($a['title'] ?? '', $b['title'] ?? '');
	});

	$first_card = !empty($cards) ? $cards[0] : [];

	$campaign_label   = $post_id ? get_post_meta($post_id, '_tg_campaign_label', true) : '';
	$campaign_heading = $post_id ? get_post_meta($post_id, '_tg_campaign_heading', true) : '';
	$campaign_intro   = $post_id ? get_post_meta($post_id, '_tg_campaign_intro', true) : '';

	$first_offer_label = !empty($first_card) ? tg_campaign_hero_v4_get_card_offer_label($first_card) : '';

	if (!$campaign_label && $first_offer_label) {
		$campaign_label = $first_offer_label;
	}

	if (!$campaign_label) {
		$campaign_label = 'Current Promotion';
	}

	if (!$campaign_heading && !empty($first_card['headline'])) {
		$campaign_heading = $first_card['headline'];
	}

	if (!$campaign_heading && !empty($first_card['title'])) {
		$campaign_heading = $first_card['title'];
	}

	if (!$campaign_heading && $post_id) {
		$campaign_heading = get_the_title($post_id);
	}

	if (!$campaign_intro && !empty($first_card['intro'])) {
		$campaign_intro = $first_card['intro'];
	}

	$hero_pill_text = $post_id ? get_post_meta($post_id, '_tg_campaign_hero_pill_text', true) : '';
	$hero_pill_text = trim((string) $hero_pill_text);

	$offer_label = $hero_pill_text ? $hero_pill_text : ($first_offer_label ? $first_offer_label : $campaign_label);

	$promo_codes = [];

	foreach ($cards as $card) {
		$code = tg_campaign_hero_v4_get_card_promo_code($card);

		if ($code !== '') {
			$promo_codes[] = strtoupper($code);
		}
	}

	$promo_codes = array_values(array_unique($promo_codes));
	$promo_code  = count($promo_codes) === 1 ? $promo_codes[0] : '';

	$brand_profiles = [];

	foreach ($cards as $card) {
		$source_key = !empty($card['sourceKey']) ? sanitize_key($card['sourceKey']) : '';
		$brand_name = !empty($card['brand']) ? $card['brand'] : '';

		if (!$source_key) {
			continue;
		}

		if (!isset($brand_profiles[$source_key])) {
			$brand_profiles[$source_key] = tg_campaign_hero_v4_get_profile($post_id, $source_key, $brand_name, $card);
		} elseif (empty($brand_profiles[$source_key]['image']) && !empty($card['image']) && filter_var($card['image'], FILTER_VALIDATE_URL)) {
			$brand_profiles[$source_key]['image'] = esc_url_raw($card['image']);
		}
	}

	$fallback_hero_image = '';

	if (!empty($first_card['image'])) {
		$fallback_hero_image = $first_card['image'];
	}

	if (!$fallback_hero_image && $post_id) {
		$fallback_hero_image = get_the_post_thumbnail_url($post_id, 'full');
	}

	$hero_slides = [];

	foreach ($brand_profiles as $source_key => $profile) {
		$slide_image = !empty($profile['image']) ? $profile['image'] : $fallback_hero_image;

		$hero_slides[] = [
			'source' => sanitize_key($source_key),
			'title'  => !empty($profile['title']) ? $profile['title'] : '',
			'image'  => $slide_image,
			'accent' => !empty($profile['accent']) ? $profile['accent'] : 'var(--tg-color-blue)',
			'text'   => !empty($profile['text']) ? $profile['text'] : 'var(--tg-color-secondary)',
		];
	}

	if (empty($hero_slides)) {
		$hero_slides[] = [
			'source' => 'fallback',
			'title'  => '',
			'image'  => $fallback_hero_image,
			'accent' => 'var(--tg-color-blue)',
			'text'   => 'var(--tg-color-secondary)',
		];
	}

	$first_slide = $hero_slides[0];

	$accent      = !empty($first_slide['accent']) ? $first_slide['accent'] : 'var(--tg-color-blue)';
	$accent_text = !empty($first_slide['text']) ? $first_slide['text'] : 'var(--tg-color-secondary)';

	$target = trim((string) $atts['target']);

	if ($target === '') {
		$target = '#tgCampaignCardsSection';
	}

	if (strpos($target, '#') !== 0) {
		$target = '#' . ltrim($target, '#');
	}

	$button_text = trim((string) $atts['button_text']);
	$icon        = sanitize_text_field($atts['icon']);
	$section_id  = 'tgCampaignHero_' . wp_rand(1000, 9999);

	ob_start();

	if (function_exists('tg_brand_modules_enqueue_design_system')) {
		echo tg_brand_modules_enqueue_design_system();
	}
	?>

	<style id="<?php echo esc_attr($section_id); ?>_styles">
		#<?php echo esc_attr($section_id); ?> {
			--tg-brand-current-accent: <?php echo esc_attr($accent); ?>;
			--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
			position: relative;
			width: 100%;
			min-height: clamp(720px, 100vh, 960px);
			background: var(--tg-color-primary);
			color: var(--tg-color-secondary);
			overflow: hidden;
			isolation: isolate;
			transition:
				background-color 0.8s ease,
				color 0.8s ease;
			display: flex;
			align-items: center;
		}

		#<?php echo esc_attr($section_id); ?>,
		#<?php echo esc_attr($section_id); ?> * {
			box-sizing: border-box;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroMedia {
			position: absolute;
			inset: 0;
			z-index: 1;
			background:
				radial-gradient(circle at 76% 28%, color-mix(in srgb, var(--tg-brand-current-accent) 24%, transparent) 0%, transparent 36%),
				linear-gradient(135deg, var(--tg-color-primary) 0%, var(--tg-color-dark-soft) 100%);
			transition: background 0.8s ease;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroMediaSlide {
			position: absolute;
			inset: 0;
			opacity: 0;
			transition: opacity 1.2s ease-in-out;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroMediaSlide.is-active {
			opacity: 1;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroMediaSlide img {
			width: 100%;
			height: 100%;
			display: block;
			object-fit: cover;
			object-position: center;
			filter: saturate(1.04) contrast(1.03);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroMediaFallback {
			width: 100%;
			height: 100%;
			background:
				radial-gradient(circle at 76% 28%, color-mix(in srgb, var(--tg-brand-current-accent) 24%, transparent) 0%, transparent 36%),
				linear-gradient(135deg, var(--tg-color-primary) 0%, var(--tg-color-dark-soft) 100%);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroShade {
			position: absolute;
			inset: 0;
			z-index: 2;
			background:
				linear-gradient(90deg, rgba(11, 12, 16, 0.98) 0%, rgba(11, 12, 16, 0.88) 42%, rgba(11, 12, 16, 0.42) 100%),
				linear-gradient(0deg, rgba(11, 12, 16, 0.96) 0%, rgba(11, 12, 16, 0.32) 62%, rgba(11, 12, 16, 0.18) 100%);
			pointer-events: none;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroWash {
			position: absolute;
			inset: 0;
			z-index: 3;
			background:
				radial-gradient(circle at 18% 20%, color-mix(in srgb, var(--tg-brand-current-accent) 18%, transparent) 0%, transparent 34%),
				linear-gradient(135deg, rgba(255,255,255,0.07) 0 1px, transparent 1px 28px);
			opacity: 0.82;
			pointer-events: none;
			transition: background 0.8s ease;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroInner {
			position: relative;
			z-index: 3;
			width: 100%;
			max-width: var(--tg-container-max);
			margin-left: auto;
			margin-right: auto;
			padding-left: var(--tg-page-margin);
			padding-right: var(--tg-page-margin);
			padding-top: clamp(132px, 13vw, 190px);
			padding-bottom: clamp(76px, 8vw, 120px);
			display: grid;
			grid-template-columns: minmax(0, 0.88fr) minmax(390px, 0.62fr);
			gap: clamp(36px, 6vw, 88px);
			align-items: center;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroContent {
			max-width: 800px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLabel {
			margin-bottom: var(--tg-space-4);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLabel .tgLabelPill {
			background-color: var(--tg-brand-current-accent);
			color: var(--tg-brand-current-accent-text);
			transition:
				background-color 0.8s ease,
				color 0.8s ease;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroTitle {
			margin: 0;
			color: var(--tg-color-secondary);
			max-width: 880px;
			text-wrap: balance;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroIntro {
			margin-top: var(--tg-space-4);
			max-width: 720px;
			color: color-mix(in srgb, var(--tg-color-secondary) 82%, transparent);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroIntro p {
			margin: 0;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroAction {
			margin-top: var(--tg-space-5);
			display: flex;
			flex-wrap: wrap;
			gap: var(--tg-space-3);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroAction .tgAnimatedButton {
			min-width: 176px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroOfferWrap {
			width: 100%;
			max-width: 560px;
			justify-self: end;
			margin-bottom: clamp(12px, 3vw, 44px);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroOfferCard {
			position: relative;
			display: flex;
			flex-direction: column;
			gap: var(--tg-space-5);
			padding: clamp(28px, 4vw, 42px);
			border-radius: var(--tg-radius-lg);
			background:
				radial-gradient(circle at 16% 16%, color-mix(in srgb, var(--tg-brand-current-accent) 28%, transparent) 0%, transparent 34%),
				linear-gradient(135deg, rgba(18, 18, 18, 0.88), rgba(26, 26, 26, 0.72));
			border: 1px solid var(--tg-brand-current-accent);
			backdrop-filter: blur(18px);
			-webkit-backdrop-filter: blur(18px);
			box-shadow:
				0 24px 70px rgba(0, 0, 0, 0.34),
				inset 0 1px 0 rgba(255, 255, 255, 0.12);
			overflow: hidden;
			transition:
				border-color 0.8s ease,
				background 0.8s ease;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroOfferTop {
			display: grid;
			grid-template-columns: 58px minmax(0, 1fr);
			gap: var(--tg-space-4);
			align-items: center;
			padding-bottom: var(--tg-space-5);
			border-bottom: 1px solid var(--tg-brand-current-accent);
			transition: border-color 0.8s ease;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroIcon {
			width: 58px;
			height: 58px;
			border-radius: var(--tg-radius-pill);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			color: var(--tg-brand-current-accent-text);
			background: var(--tg-brand-current-accent);
			border: 1px solid rgba(255, 255, 255, 0.84);
			box-shadow: 0 16px 34px rgba(0, 0, 0, 0.22);
			transition:
				background-color 0.8s ease,
				color 0.8s ease;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroIcon .tgMaterialIcon {
			font-size: 26px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroOfferMeta {
			display: flex;
			flex-direction: column;
			align-items: flex-end;
			gap: var(--tg-space-2);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroOfferPill {
			display: inline-flex;
			align-items: center;
			width: fit-content;
			padding: 8px 16px;
			border-radius: var(--tg-radius-sm);
			border-radius: var(--tg-radius-sm);
			background: var(--tg-brand-current-accent);
			color: var(--tg-brand-current-accent-text);
			transition:
				background-color 0.8s ease,
				color 0.8s ease;
			border: 1px solid var(--tg-brand-current-accent-text);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroPromoCode {
			display: inline-flex;
			align-items: center;
			width: fit-content;
			color: var(--tg-brand-current-accent-text);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoGrid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: var(--tg-space-3);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem {
			position: relative;
			min-height: 110px;
			display: flex;
			flex-direction: column;
			align-items: flex-end;
    		justify-content: flex-end;
			gap: var(--tg-space-2);
			padding: var(--tg-space-3);
			border-radius: var(--tg-radius-sm);
			border: 1px solid var(--tg-brand-current-accent);
			background-color: var(--tg-color-primary);
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
			overflow: hidden;
			text-align: center;
			text-decoration: none;
			isolation: isolate;
			transition:
				border-color var(--tg-transition-fast),
				transform var(--tg-transition-fast);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem::before {
			content: "";
			position: absolute;
			inset: 0;
			background:
				linear-gradient(
					180deg,
					rgba(0,0,0,.15) 0%,
					rgba(0,0,0,.80) 100%
				);
			z-index: 1;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem > * {
			position: relative;
			z-index: 2;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem:hover {
			transform: translateY(-2px);
			border-color: var(--tg-brand-current-accent);
		}
	
		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem {
			text-decoration: none;
			cursor: pointer;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem:hover,
		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem:focus {
			border-color: var(--tg-brand-current-accent);
			text-decoration: none;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem:nth-last-child(1):nth-child(odd) {
			grid-column: 1 / -1;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroBrandMark {
			width: auto;
			max-width: calc(var(--tg-space-5) * 2);
			max-height: var(--tg-space-4);
			display: block;
			object-fit: contain;
			opacity: 0.82;
			background: #fff;
			padding: 4px 8px;
			border: 1px solid var(--tg-brand-current-accent);
			border-radius: 24px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroBrandName {
			color: var(--tg-color-secondary);
			font-size: .75rem ;
		}
		
		#<?php echo esc_attr($section_id); ?> .tgCampaignHeroColourDissolve {
			position: absolute;
			inset: 0;
			z-index: 3;
			background: var(--tg-dissolve-accent, transparent);
			opacity: 0;
			mix-blend-mode: soft-light;
			pointer-events: none;
			transition: opacity 0.9s ease;
		}

		#<?php echo esc_attr($section_id); ?>.is-colour-dissolving .tgCampaignHeroColourDissolve {
			opacity: 0.42;
		}

		@media (max-width: 1024px) {
			#<?php echo esc_attr($section_id); ?> {
				min-height: auto;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroInner {
				grid-template-columns: 1fr;
				padding-top: 134px;
				padding-bottom: 78px;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroOfferWrap {
				justify-self: start;
				max-width: 680px;
				margin-bottom: 0;
			}
		}

		@media (max-width: 767px) {
			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroShade {
				background:
					linear-gradient(90deg, rgba(11, 12, 16, 0.96) 0%, rgba(11, 12, 16, 0.88) 100%),
					linear-gradient(0deg, rgba(11, 12, 16, 0.96) 0%, rgba(11, 12, 16, 0.42) 100%);
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroInner {
				display: flex;
				flex-direction: column;
				gap: var(--tg-space-5);
				padding-top: 124px;
				padding-bottom: 58px;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroAction {
				flex-direction: column;
				align-items: stretch;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroAction .tgAnimatedButton {
				width: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroOfferCard {
				padding: var(--tg-space-4);
				gap: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroOfferTop {
				grid-template-columns: 48px minmax(0, 1fr);
				gap: var(--tg-space-3);
				padding-bottom: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroIcon {
				width: 48px;
				height: 48px;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoGrid {
				grid-template-columns: 1fr;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignHeroLogoItem:nth-last-child(1):nth-child(odd) {
				grid-column: auto;
			}
		}
	</style>

	<section
		id="<?php echo esc_attr($section_id); ?>"
		class="tgCampaignHero"
		data-tg-campaign-hero
		data-slides="<?php echo esc_attr(wp_json_encode($hero_slides)); ?>"
	>
		<div class="tgCampaignHeroMedia" aria-hidden="true">
			<?php foreach ($hero_slides as $index => $slide) : ?>
				<div class="tgCampaignHeroMediaSlide <?php echo $index === 0 ? 'is-active' : ''; ?>" data-slide-index="<?php echo esc_attr($index); ?>">
					<?php if (!empty($slide['image'])) : ?>
						<img src="<?php echo esc_url($slide['image']); ?>" alt="" <?php echo $index === 0 ? '' : 'loading="lazy"'; ?> decoding="async">
					<?php else : ?>
						<div class="tgCampaignHeroMediaFallback"></div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="tgCampaignHeroShade" aria-hidden="true"></div>
		<div class="tgCampaignHeroWash" aria-hidden="true"></div>
		<div class="tgCampaignHeroColourDissolve" aria-hidden="true"></div>

		<div class="tgCampaignHeroInner">
			<div class="tgCampaignHeroContent tgReveal">
				<?php if (!empty($campaign_label)) : ?>
					<div class="tgCampaignHeroLabel tgRevealKicker">
						<span class="tgTypeLabel tgLabelPill">
							<?php echo esc_html($campaign_label); ?>
						</span>
					</div>
				<?php endif; ?>

				<?php if (!empty($campaign_heading)) : ?>
					<h1 class="tgCampaignHeroTitle tgTypeDisplayHeading tgRevealTitle">
						<?php echo esc_html($campaign_heading); ?>
					</h1>
				<?php endif; ?>

				<?php if (!empty($campaign_intro)) : ?>
					<div class="tgCampaignHeroIntro tgTypeDisplayParagraph tgRevealText">
						<?php echo wp_kses_post(wpautop($campaign_intro)); ?>
					</div>
				<?php endif; ?>

				<?php if (!empty($button_text)) : ?>
					<div class="tgCampaignHeroAction tgRevealAction">
						<a class="tgAnimatedButton" href="<?php echo esc_url($target); ?>">
							<span><?php echo esc_html($button_text); ?></span>
						</a>
					</div>
				<?php endif; ?>
			</div>

			<div class="tgCampaignHeroOfferWrap tgReveal">
				<div class="tgCampaignHeroOfferCard">
					<div class="tgCampaignHeroOfferTop tgRevealTitle">
						<div class="tgCampaignHeroIcon">
							<span class="tgMaterialIcon" aria-hidden="true"><?php echo esc_html($icon); ?></span>
						</div>

						<div class="tgCampaignHeroOfferMeta">
							<?php if (!empty($offer_label) && empty($promo_code)) : ?>
								<div class="tgCampaignHeroOfferPill tgTypeLabel">
									<?php echo esc_html($offer_label); ?>
								</div>
							<?php endif; ?>

							<?php if (!empty($promo_code)) : ?>
								<div class="tgCampaignHeroPromoCode tgCampaignHeroOfferPill tgTypeLabel">
									PROMO CODE:&nbsp;<span class="tgTypeComponentHeading"><?php echo esc_html($promo_code); ?></span>
								</div>
							<?php endif; ?>
						</div>
					</div>

					<?php if (!empty($brand_profiles)) : ?>
						<div class="tgCampaignHeroLogoGrid tgRevealText">
							<?php foreach ($brand_profiles as $source_key => $profile) : ?>
								<?php
								$logo_anchor_id = 'tgCampaignCard-' . sanitize_title($campaign_code . '-' . $source_key);
								?>

									<a
										class="tgCampaignHeroLogoItem"
										href="#<?php echo esc_attr($logo_anchor_id); ?>"
										<?php if (!empty($profile['image'])) : ?>
											style="background-image:url('<?php echo esc_url($profile['image']); ?>');"
										<?php endif; ?>
									>
									<?php if (!empty($profile['logo'])) : ?>
										<img
											class="tgCampaignHeroBrandMark"
											src="<?php echo esc_url($profile['logo']); ?>"
											alt=""
											loading="lazy"
											decoding="async"
											aria-hidden="true"
										>
									<?php endif; ?>

									<?php if (!empty($profile['title'])) : ?>
										<span class="tgCampaignHeroBrandName tgTypeComponentHeading">
											<?php echo esc_html($profile['title']); ?>
										</span>
									<?php endif; ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<span id="tgCampaignCardsSection" aria-hidden="true"></span>

	<script>
	document.addEventListener("DOMContentLoaded", function () {
		const hero = document.getElementById("<?php echo esc_js($section_id); ?>");

		if (!hero) return;

		const slides = hero.querySelectorAll(".tgCampaignHeroMediaSlide");
		const dissolve = hero.querySelector(".tgCampaignHeroColourDissolve");

		let data = [];

		try {
			data = JSON.parse(hero.getAttribute("data-slides") || "[]");
		} catch (error) {
			data = [];
		}

		if (!slides.length || data.length <= 1) return;

		let activeIndex = 0;

		function setActiveSlide(index) {
			const slideData = data[index] || {};

			slides.forEach(function (slide, slideIndex) {
				slide.classList.toggle("is-active", slideIndex === index);
			});

			if (slideData.accent) {
				if (dissolve) {
					dissolve.style.setProperty("--tg-dissolve-accent", slideData.accent);
					hero.classList.add("is-colour-dissolving");

					window.setTimeout(function () {
						hero.style.setProperty("--tg-brand-current-accent", slideData.accent);
						hero.classList.remove("is-colour-dissolving");
					}, 520);
				} else {
					hero.style.setProperty("--tg-brand-current-accent", slideData.accent);
				}
			}

			if (slideData.text) {
				hero.style.setProperty("--tg-brand-current-accent-text", slideData.text);
			}
		}

		window.setInterval(function () {
			activeIndex = (activeIndex + 1) % slides.length;
			setActiveSlide(activeIndex);
		}, 5200);
	});
	</script>
	<?php
	return ob_get_clean();
});
