<?php

/**
 * TAG Campaigns Section Module - Cards 	
 */
/**
 * Tours Group - Campaign Cards Shortcode
 *
 * Shortcode:
 * [tg_campaign_cards]
 * [tg_campaign_cards code="TAG-SCHOOLIES"]
 * [tg_campaign_cards id="123"]
 */

if (!defined('ABSPATH')) exit;

remove_shortcode('tg_campaign_cards');

if (!function_exists('tg_campaign_cards_v2_normalise')) {
	function tg_campaign_cards_v2_normalise($value) {
		$value = strtolower(trim((string) $value));
		$value = preg_replace('/[^a-z0-9]+/', '', $value);
		return $value ? $value : '';
	}
}

if (!function_exists('tg_campaign_cards_v2_get_image_url')) {
	function tg_campaign_cards_v2_get_image_url($post_id, $keys, $size = 'large') {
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

if (!function_exists('tg_campaign_cards_v2_get_source_logo_url')) {
	function tg_campaign_cards_v2_get_source_logo_url($campaign_post_id, $source_key, $size = 'medium') {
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

if (!function_exists('tg_campaign_cards_v2_get_remote_logo')) {
	function tg_campaign_cards_v2_get_remote_logo($card) {
		foreach (['brandLogoLight', 'brand_logo_light', 'brandLogo', 'brand_logo', 'logoUrl', 'logo_url', 'logo'] as $key) {
			if (!empty($card[$key]) && filter_var($card[$key], FILTER_VALIDATE_URL)) {
				return esc_url_raw($card[$key]);
			}
		}

		return '';
	}
}

if (!function_exists('tg_campaign_cards_v2_get_source_aliases')) {
	function tg_campaign_cards_v2_get_source_aliases($source_key, $brand_name = '') {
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

if (!function_exists('tg_campaign_cards_v2_resolve_brand_post')) {
	function tg_campaign_cards_v2_resolve_brand_post($source_key, $brand_name = '') {
		$aliases = tg_campaign_cards_v2_get_source_aliases($source_key, $brand_name);

		if (empty($aliases)) {
			return 0;
		}

		$normalised_aliases = array_map('tg_campaign_cards_v2_normalise', $aliases);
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

			$title_normal = tg_campaign_cards_v2_normalise($post->post_title);
			$slug_normal  = tg_campaign_cards_v2_normalise($post->post_name);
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

if (!function_exists('tg_campaign_cards_v2_get_source_accent')) {
	function tg_campaign_cards_v2_get_source_accent($source_key) {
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

if (!function_exists('tg_campaign_cards_v2_get_brand_profile')) {
	function tg_campaign_cards_v2_get_brand_profile($campaign_post_id, $source_key, $brand_name = '', $card = []) {
		$source_key    = sanitize_key($source_key);
		$source_accent = tg_campaign_cards_v2_get_source_accent($source_key);

		$profile = [
			'title'  => trim((string) $brand_name),
			'logo'   => '',
			'image'  => '',
			'accent' => $source_accent['accent'],
			'text'   => $source_accent['text'],
		];

		$source_logo = tg_campaign_cards_v2_get_source_logo_url($campaign_post_id, $source_key, 'medium');

		if ($source_logo) {
			$profile['logo'] = $source_logo;
		}

		if (!$profile['logo']) {
			$remote_logo = tg_campaign_cards_v2_get_remote_logo($card);

			if ($remote_logo) {
				$profile['logo'] = $remote_logo;
			}
		}

		$brand_post_id = tg_campaign_cards_v2_resolve_brand_post($source_key, $brand_name);

		if ($brand_post_id) {
			$profile['title'] = get_the_title($brand_post_id);

			if (!$profile['logo']) {
				$profile['logo'] = tg_campaign_cards_v2_get_image_url($brand_post_id, [
					'brand_logo_light',
					'logo_light',
					'brand_logo',
					'logo',
				], 'medium');
			}

			$profile['image'] = tg_campaign_cards_v2_get_image_url($brand_post_id, [
				'hero_image',
				'brand_hero_image',
				'brand_image',
				'featured_image',
			], 'large');

			if (function_exists('tg_brand_other_brands_get_accent_colour')) {
				$colours = tg_brand_other_brands_get_accent_colour($brand_post_id);

				if (
					is_array($colours) &&
					!empty($colours['accent']) &&
					!empty($colours['text'])
				) {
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

add_shortcode('tg_campaign_cards', function ($atts) {
	if (
		!function_exists('tg_campaign_remote_sources') ||
		!function_exists('tg_campaign_get_selected_sources') ||
		!function_exists('tg_campaign_fetch_cards')
	) {
		return '';
	}

$atts = shortcode_atts([
	'id'              => '',
	'code'            => '',
	'section_label'   => 'Current Offers',
	'section_heading' => 'Choose Your Experience',
	'section_intro'   => 'Browse the current campaign offers available across participating Tours Group brands.',
	'button_text'     => 'View Promotion',
], $atts, 'tg_campaign_cards');

	$post_id = absint($atts['id']);

	if (!$post_id && is_singular('tg_campaign')) {
		$post_id = get_the_ID();
	}

	$campaign_code = sanitize_text_field($atts['code']);

	if (!$campaign_code && $post_id) {
		$campaign_code = get_post_meta($post_id, '_tg_campaign_code', true);
	}

	$campaign_code = strtoupper(trim((string) $campaign_code));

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

	if (empty($cards)) {
		return '';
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

	$section_id = 'tgCampaignCards_' . wp_rand(1000, 9999);

	ob_start();

	if (function_exists('tg_brand_modules_enqueue_design_system')) {
		echo tg_brand_modules_enqueue_design_system();
	}
	?>

	<style id="<?php echo esc_attr($section_id); ?>_styles">
		#<?php echo esc_attr($section_id); ?> {
			--tg-brand-current-accent: var(--tg-color-blue);
			--tg-brand-current-accent-text: var(--tg-color-secondary);
			position: relative;
			width: 100%;
			background: var(--tg-color-primary);
			color: var(--tg-color-secondary);
			overflow: visible;
		}

		#<?php echo esc_attr($section_id); ?>,
		#<?php echo esc_attr($section_id); ?> * {
			box-sizing: border-box;
		}
	
		#<?php echo esc_attr($section_id); ?> .tgCampaignCardsHeader {
			max-width: 780px;
			margin-bottom: var(--tg-space-5);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardsGrid {
			display: flex;
			flex-wrap: wrap;
			gap: var(--tg-space-4);
			align-items: stretch;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCard {
			flex: 1 1 calc((100% - (var(--tg-space-4) * 2)) / 3);
			min-width: 280px;
		}
		#<?php echo esc_attr($section_id); ?> .tgCampaignCard {
			--tg-card-accent: var(--tg-brand-current-accent);
			--tg-card-accent-text: var(--tg-brand-current-accent-text);
			position: relative;
			min-height: 480px;
			display: flex;
			align-items: flex-end;
			border-radius: var(--tg-radius-sm);
			overflow: hidden;
			background: var(--tg-color-primary);
			border: 1px solid var(--tg-card-accent);
			box-shadow: var(--tg-shadow-dark);
			text-decoration: none !important;
			isolation: isolate;
			transition:
				border-color var(--tg-transition-fast),
				box-shadow var(--tg-transition-fast);
		}
	
		#<?php echo esc_attr($section_id); ?> .tgCampaignCard {
			scroll-margin-top: 120px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCard:hover,
		#<?php echo esc_attr($section_id); ?> .tgCampaignCard:focus {
			border-color: var(--tg-card-accent);
			box-shadow: 0 30px 90px color-mix(in srgb, var(--tg-card-accent) 24%, rgba(0, 0, 0, 0.32));
			text-decoration: none !important;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardMedia {
			position: absolute;
			inset: 0;
			z-index: 1;
			background: rgba(253, 253, 253, 0.08);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardMedia img {
			width: 100%;
			height: 100%;
			display: block;
			object-fit: cover;
			object-position: center;
			transform: scale(1.01);
			transition:
				transform var(--tg-transition-slow),
				filter var(--tg-transition-slow);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCard:hover .tgCampaignCardMedia img,
		#<?php echo esc_attr($section_id); ?> .tgCampaignCard:focus .tgCampaignCardMedia img {
			transform: scale(1.07);
			filter: saturate(1.08);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardOverlay {
			position: absolute;
			inset: 0;
			z-index: 2;
			background:
				linear-gradient(180deg, rgba(0, 0, 0, 0.12) 0%, rgba(0, 0, 0, 0.48) 45%, rgba(0, 0, 0, 0.92) 100%),
				linear-gradient(135deg, color-mix(in srgb, var(--tg-card-accent) 18%, transparent) 0%, transparent 46%);
			pointer-events: none;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardContent {
			position: relative;
			z-index: 3;
			width: 100%;
			min-height: 480px;
			padding: clamp(22px, 3vw, 36px);
			display: flex;
			flex-direction: column;
			justify-content: space-between;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardTop {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: var(--tg-space-3);
			padding-bottom: var(--tg-space-4);
			border-bottom: 1px solid color-mix(in srgb, var(--tg-color-secondary) 22%, transparent);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignBrandLogo {
			width: auto;
			max-width: 152px;
			max-height: 52px;
			display: block;
			object-fit: contain;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignBrandNameTop {
			color: var(--tg-color-secondary);
			max-width: 220px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardMark {
			width: 42px;
			height: 42px;
			border-radius: var(--tg-radius-pill);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			background: color-mix(in srgb, var(--tg-color-secondary) 18%, transparent);
			color: var(--tg-color-secondary);
			border: 1px solid color-mix(in srgb, var(--tg-color-secondary) 28%, transparent);
			backdrop-filter: blur(14px);
			-webkit-backdrop-filter: blur(14px);
			box-shadow: 0 16px 34px rgba(0, 0, 0, 0.22);
			flex-shrink: 0;
			transform: translateX(0);
			transition:
				transform var(--tg-transition-fast),
				background var(--tg-transition-fast),
				color var(--tg-transition-fast),
				border-color var(--tg-transition-fast),
				box-shadow var(--tg-transition-fast);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardMark .tgMaterialIcon {
			font-size: 22px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCard:hover .tgCampaignCardMark,
		#<?php echo esc_attr($section_id); ?> .tgCampaignCard:focus .tgCampaignCardMark {
			transform: translateX(4px);
			background: var(--tg-card-accent);
			color: var(--tg-card-accent-text, var(--tg-color-secondary));
			border-color: var(--tg-card-accent);
			box-shadow: 0 18px 38px color-mix(in srgb, var(--tg-card-accent) 32%, transparent);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardMiddle {
			width: 100%;
			padding-top: var(--tg-space-4);
			padding-bottom: var(--tg-space-4);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardOfferPill {
			display: inline-flex;
			align-items: center;
			width: fit-content;
			margin-bottom: var(--tg-space-3);
			padding: 4px 8px;
			border-radius: var(--tg-radius-sm);
			background: var(--tg-card-accent);
			color: var(--tg-card-accent-text, var(--tg-color-secondary));
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardBrandName {
			margin: 0;
			color: var(--tg-color-secondary);
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardIntro {
			margin-top: var(--tg-space-3);
			color: color-mix(in srgb, var(--tg-color-secondary) 76%, transparent);
			max-width: 520px;
			display: -webkit-box;
			-webkit-line-clamp: 3;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardBottom {
			width: 100%;
			padding-top: var(--tg-space-4);
			border-top: 1px solid color-mix(in srgb, var(--tg-color-secondary) 22%, transparent);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardPrice {
			margin: 0 0 var(--tg-space-3);
			color: var(--tg-color-secondary);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardAction {
			color: var(--tg-color-secondary);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCard:hover .tgCampaignCardAction,
		#<?php echo esc_attr($section_id); ?> .tgCampaignCard:focus .tgCampaignCardAction {
			color: var(--tg-card-accent);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardFallback {
			width: 100%;
			height: 100%;
			display: flex;
			align-items: center;
			justify-content: center;
			background:
				radial-gradient(circle at 20% 20%, color-mix(in srgb, var(--tg-card-accent) 24%, transparent) 0%, transparent 34%),
				linear-gradient(135deg, rgba(253, 253, 253, 0.10), rgba(253, 253, 253, 0.02));
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignCardFallback .tgMaterialIcon {
			font-size: 52px;
			color: color-mix(in srgb, var(--tg-color-secondary) 40%, transparent);
		}
	
		.tgCampaignOtherLabel {
			display: none;
		}

		@media (max-width: 1024px) {
			#<?php echo esc_attr($section_id); ?> .tgCampaignCard {
				flex-basis: calc((100% - var(--tg-space-4)) / 2);
			}
		}

		@media (max-width: 767px) {
		#<?php echo esc_attr($section_id); ?> .tgCampaignCard {
				flex-basis: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignCard {
				min-height: 440px;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignCardContent {
				min-height: 440px;
				padding: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignCardTop,
			#<?php echo esc_attr($section_id); ?> .tgCampaignCardMiddle,
			#<?php echo esc_attr($section_id); ?> .tgCampaignCardBottom {
				padding-top: var(--tg-space-3);
				padding-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignCardTop {
				padding-top: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignCardBottom {
				padding-bottom: 0;
			}
		}
	</style>

	<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tgBrandSectionDark tgCampaignCards">
		<div class="tgBrandSectionInner">

			<div class="tgCampaignCardsHeader">
				<?php if (!empty($atts['section_label'])) : ?>
					<div class="tgBrandSectionLabel">
						<span class="tgTypeLabel tgLabelPill tgAccentTeam">
							<?php echo esc_html($atts['section_label']); ?>
						</span>
					</div>
				<?php endif; ?>

				<?php if (!empty($atts['section_heading'])) : ?>
					<h2 class="tgBrandSectionTitle tgTypeHeadingLg">
						<?php echo esc_html($atts['section_heading']); ?>
					</h2>
				<?php endif; ?>

				<?php if (!empty($atts['section_intro'])) : ?>
					<div class="tgBrandSectionText tgTypeHeadingLgParagraph">
						<?php echo wp_kses_post(wpautop($atts['section_intro'])); ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="tgCampaignCardsGrid">
				<?php foreach ($cards as $card) : ?>
					<?php
					$brand      = $card['brand'] ?? '';
					$intro      = $card['intro'] ?? '';
					$image      = $card['image'] ?? '';
					$url        = $card['url'] ?? '';
					$source_key = !empty($card['sourceKey']) ? sanitize_key($card['sourceKey']) : '';
					$card_anchor_id = 'tgCampaignCard-' . sanitize_title($campaign_code . '-' . $source_key);

					$brand_profile = tg_campaign_cards_v2_get_brand_profile($post_id, $source_key, $brand, $card);

					$brand_logo  = $brand_profile['logo'];
					$brand_title = !empty($brand_profile['title']) ? $brand_profile['title'] : $brand;
					$brand_image = $brand_profile['image'];
					$accent      = $brand_profile['accent'];
					$accent_text = $brand_profile['text'];

					$offer_label = '';
					if (!empty($card['offerLabel'])) {
						$offer_label = $card['offerLabel'];
					} elseif (!empty($card['offer_label'])) {
						$offer_label = $card['offer_label'];
					} elseif (!empty($card['label'])) {
						$offer_label = $card['label'];
					}

					$price_display = '';
					if (!empty($card['priceDisplay'])) {
						$price_display = $card['priceDisplay'];
					} elseif (!empty($card['price_display'])) {
						$price_display = $card['price_display'];
					} elseif (!empty($card['price'])) {
						$price_display = $card['price'];
					} elseif (!empty($card['offer'])) {
						$price_display = $card['offer'];
					}

					if (!$image && $brand_image) {
						$image = $brand_image;
					}

					$button_text = $atts['button_text'];
					$card_url    = $url ? $url : '#';
					?>

					<a
						id="<?php echo esc_attr($card_anchor_id); ?>"
						class="tgCampaignCard"
						href="<?php echo esc_url($card_url); ?>"
						target="_blank"
						rel="noopener noreferrer"
						style="--tg-card-accent: <?php echo esc_attr($accent); ?>; --tg-card-accent-text: <?php echo esc_attr($accent_text); ?>;"
						aria-label="<?php echo esc_attr($button_text . ': ' . $brand_title); ?>"
					>
						<div class="tgCampaignCardMedia" aria-hidden="true">
							<?php if (!empty($image)) : ?>
								<img src="<?php echo esc_url($image); ?>" alt="" loading="lazy" decoding="async">
							<?php else : ?>
								<div class="tgCampaignCardFallback">
									<span class="tgMaterialIcon">local_activity</span>
								</div>
							<?php endif; ?>
						</div>

						<div class="tgCampaignCardOverlay" aria-hidden="true"></div>

						<div class="tgCampaignCardContent">
							<div class="tgCampaignCardTop">
								<?php if (!empty($brand_logo)) : ?>
									<img
										class="tgCampaignBrandLogo"
										src="<?php echo esc_url($brand_logo); ?>"
										alt="<?php echo esc_attr($brand_title); ?>"
										loading="lazy"
										decoding="async"
									>
								<?php elseif (!empty($brand_title)) : ?>
									<span class="tgCampaignBrandNameTop tgTypeLabel">
										<?php echo esc_html($brand_title); ?>
									</span>
								<?php endif; ?>

								<span class="tgCampaignCardMark" aria-hidden="true">
									<span class="tgMaterialIcon">arrow_forward</span>
								</span>
							</div>

							<div class="tgCampaignCardMiddle">
								<?php if (!empty($offer_label)) : ?>
									<div class="tgCampaignCardOfferPill tgTypeLabel">
										<?php echo esc_html($offer_label); ?>
									</div>
								<?php endif; ?>

								<?php if (!empty($brand_title)) : ?>
									<h3 class="tgCampaignCardBrandName tgTypeComponentHeading">
										<?php echo esc_html($brand_title); ?>
									</h3>
								<?php endif; ?>

								<?php if (!empty($intro)) : ?>
									<div class="tgCampaignCardIntro tgTypeComponentParagraph">
										<?php echo esc_html(wp_trim_words(wp_strip_all_tags($intro), 24)); ?>
									</div>
								<?php endif; ?>
							</div>

							<div class="tgCampaignCardBottom">
								<?php if (!empty($price_display)) : ?>
									<div class="tgCampaignCardPrice tgTypeComponentHeading">
										<?php echo esc_html($price_display); ?>
									</div>
								<?php endif; ?>

								<span class="tgCampaignCardAction tgActionLinkItem tgTypeTextButton">
									<span class="tgActionLinkText">
										<?php echo esc_html($button_text); ?>
									</span>
								</span>
							</div>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php
	return ob_get_clean();
});
