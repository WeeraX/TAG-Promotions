<?php

/**
 * Section Module - Our Brand Difference Cards
 */
/**
 * Tours Group - Our Brand Difference Cards Section
 * Shortcode: [tg_brand_difference]
 *
 * Usage:
 * [tg_brand_difference]
 * [tg_brand_difference id="123"]
 * [tg_brand_difference slug="aquaduck-gold-coast"]
 * [tg_brand_difference heading="What Makes Us Different"]
 */

if (!function_exists('tg_brand_difference_v2_resolve_post_id')) {
	function tg_brand_difference_v2_resolve_post_id($atts) {
		if (!empty($atts['id'])) {
			$post_id = absint($atts['id']);

			if ($post_id && get_post_type($post_id) === 'our-brand') {
				return $post_id;
			}
		}

		if (!empty($atts['slug'])) {
			$post = get_page_by_path(sanitize_title($atts['slug']), OBJECT, 'our-brand');

			if ($post && !empty($post->ID)) {
				return absint($post->ID);
			}
		}

		$current_id = get_the_ID();

		if ($current_id && get_post_type($current_id) === 'our-brand') {
			return absint($current_id);
		}

		return 0;
	}
}

if (!function_exists('tg_brand_difference_v2_normalise_meta_value')) {
	function tg_brand_difference_v2_normalise_meta_value($value) {
		if (is_array($value)) {
			$flat = [];

			array_walk_recursive($value, function ($item) use (&$flat) {
				if (is_scalar($item)) {
					$item = trim((string) $item);

					if ($item !== '') {
						$flat[] = $item;
					}
				}
			});

			return trim(implode("\n", $flat));
		}

		if (is_scalar($value)) {
			return trim((string) $value);
		}

		return '';
	}
}

if (!function_exists('tg_brand_difference_v2_get_first_meta')) {
	function tg_brand_difference_v2_get_first_meta($post_id, $keys) {
		foreach ((array) $keys as $key) {
			$value = tg_brand_difference_v2_normalise_meta_value(get_post_meta($post_id, $key, true));

			if ($value !== '') {
				return $value;
			}
		}

		return '';
	}
}

if (!function_exists('tg_brand_difference_v2_get_accent_colour')) {
	function tg_brand_difference_v2_get_accent_colour($post_id) {
		if (function_exists('tg_brand_hero_get_accent_colour')) {
			$colours = tg_brand_hero_get_accent_colour($post_id);

			if (
				is_array($colours) &&
				!empty($colours['accent']) &&
				!empty($colours['text'])
			) {
				return [
					'accent' => $colours['accent'],
					'text'   => $colours['text'],
				];
			}
		}

		$post = get_post($post_id);

		$slug  = $post && !empty($post->post_name) ? strtolower($post->post_name) : '';
		$title = $post && !empty($post->post_title) ? strtolower($post->post_title) : '';
		$match = $slug . ' ' . $title;

		if (strpos($match, 'paradise-jet') !== false || strpos($match, 'pjb') !== false || strpos($match, 'jet-boating') !== false) {
			return [
				'accent' => 'var(--tg-brand-pjb-yellow)',
				'text'   => 'var(--tg-brand-pjb-black)',
			];
		}

		if (strpos($match, 'southern-cross') !== false || strpos($match, 'sct') !== false) {
			return [
				'accent' => 'var(--tg-brand-sct-green)',
				'text'   => 'var(--tg-color-secondary)',
			];
		}

		if (strpos($match, 'quack') !== false || strpos($match, 'qrd') !== false) {
			return [
				'accent' => 'var(--tg-brand-qrd-orange)',
				'text'   => 'var(--tg-color-secondary)',
			];
		}

		if (strpos($match, 'aquaduck') !== false) {
			return [
				'accent' => 'var(--tg-brand-aquaduck-blue)',
				'text'   => 'var(--tg-color-secondary)',
			];
		}

		return [
			'accent' => 'var(--tg-color-blue)',
			'text'   => 'var(--tg-color-secondary)',
		];
	}
}

if (!function_exists('tg_brand_difference_v2_extract_image_urls')) {
	function tg_brand_difference_v2_extract_image_urls($value) {
		$urls = [];
		$value = maybe_unserialize($value);

		if (empty($value)) {
			return $urls;
		}

		if (is_numeric($value)) {
			$url = wp_get_attachment_image_url(absint($value), 'large');

			if ($url) {
				$urls[] = $url;
			}

			return $urls;
		}

		if (is_string($value)) {
			$value = trim($value);

			if ($value === '') {
				return $urls;
			}

			if (filter_var($value, FILTER_VALIDATE_URL)) {
				$urls[] = esc_url_raw($value);
				return $urls;
			}

			if (strpos($value, ',') !== false) {
				$parts = array_filter(array_map('trim', explode(',', $value)));

				foreach ($parts as $part) {
					if (is_numeric($part)) {
						$url = wp_get_attachment_image_url(absint($part), 'large');

						if ($url) {
							$urls[] = $url;
						}
					}
				}
			}

			return $urls;
		}

		if (is_array($value)) {
			if (!empty($value['ID']) && is_numeric($value['ID'])) {
				$url = wp_get_attachment_image_url(absint($value['ID']), 'large');

				if ($url) {
					$urls[] = $url;
				}
			}

			if (!empty($value['id']) && is_numeric($value['id'])) {
				$url = wp_get_attachment_image_url(absint($value['id']), 'large');

				if ($url) {
					$urls[] = $url;
				}
			}

			if (!empty($value['url']) && filter_var($value['url'], FILTER_VALIDATE_URL)) {
				$urls[] = esc_url_raw($value['url']);
			}

			foreach ($value as $child) {
				$child_urls = tg_brand_difference_v2_extract_image_urls($child);

				if (!empty($child_urls)) {
					$urls = array_merge($urls, $child_urls);
				}
			}
		}

		return array_values(array_unique(array_filter($urls)));
	}
}

if (!function_exists('tg_brand_difference_v2_get_media_urls')) {
	function tg_brand_difference_v2_get_media_urls($post_id) {
		$urls = [];

		$keys = [
			'hero_image',
			'brand_hero_image',
			'brand_gallery',
			'gallery',
			'image_gallery',
		];

		foreach ($keys as $key) {
			$value = get_post_meta($post_id, $key, true);
			$found = tg_brand_difference_v2_extract_image_urls($value);

			if (!empty($found)) {
				$urls = array_merge($urls, $found);
			}
		}

		$featured_id = get_post_thumbnail_id($post_id);

		if ($featured_id) {
			$featured_url = wp_get_attachment_image_url($featured_id, 'large');

			if ($featured_url) {
				array_unshift($urls, $featured_url);
			}
		}

		return array_values(array_unique(array_filter($urls)));
	}
}

if (!function_exists('tg_brand_difference_v2_shortcode')) {
	function tg_brand_difference_v2_shortcode($atts) {
		$atts = shortcode_atts([
			'id'      => '',
			'slug'    => '',
			'label'   => '',
			'heading' => '',
			'intro'   => '',
		], $atts, 'tg_brand_difference');

		$post_id = tg_brand_difference_v2_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$post_title = get_the_title($post_id);

		$brand_colours = tg_brand_difference_v2_get_accent_colour($post_id);
		$accent_colour = $brand_colours['accent'];
		$accent_text   = $brand_colours['text'];

		$label = trim((string) $atts['label']);

		if ($label === '') {
			$label = 'The Experience';
		}
		
		$heading = trim((string) $atts['heading']);

		if ($heading === '') {
			$heading = 'What Makes ' . $post_title . ' Different';
		}
		
		$intro = trim((string) $atts['intro']);

		if ($intro === '') {
			$intro = tg_brand_difference_v2_get_first_meta($post_id, [
				'short_intro',
				'brand_short_intro',
				'overview',
				'brand_overview',
				'tour_intro',
				'introduction',
			]);
		}

		$media_urls = tg_brand_difference_v2_get_media_urls($post_id);

		$items = [
			[
				'title' => 'The Fleet',
				'icon'  => 'directions_bus',
				'text'  => tg_brand_difference_v2_get_first_meta($post_id, [
					'fleet',
					'our_fleet',
					'brand_fleet',
					'tour_fleet',
					'business_fleet',
					'fleet_info',
					'fleet_description',
				]),
			],
			[
				'title' => 'Tour Highlights',
				'icon'  => 'landscape',
				'text'  => tg_brand_difference_v2_get_first_meta($post_id, [
					'tour_highlights',
					'highlights',
					'brand_highlights',
					'experience_highlights',
					'tour_highlights_text',
				]),
			],
			[
				'title' => 'Family Friendly',
				'icon'  => 'groups',
				'text'  => tg_brand_difference_v2_get_first_meta($post_id, [
					'family_features',
					'family_friendly',
					'brand_family_features',
					'family_features_text',
					'family_friendly_text',
				]),
			],
			[
				'title' => 'Market Leadership',
				'icon'  => 'emoji_events',
				'text'  => tg_brand_difference_v2_get_first_meta($post_id, [
					'market_leadership',
					'leadership',
					'brand_market_leadership',
					'business_market_leadership',
					'market_leadership_text',
				]),
			],
		];

		foreach ($items as $index => $item) {
			$items[$index]['image'] = !empty($media_urls[$index]) ? $media_urls[$index] : '';
		}

		$section_id = 'tgBrandDifference_' . wp_rand(1000, 9999);

		ob_start();
		?>

		<style id="<?php echo esc_attr($section_id); ?>_styles">
			#<?php echo esc_attr($section_id); ?> {
				--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>;
				--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
				background: var(--tg-color-primary);
				color: var(--tg-color-secondary);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceHeader {
				max-width: 620px;
				margin-bottom: clamp(40px, 5vw, 64px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandSectionTitle {
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceIntroText {
				max-width: 720px;
				width: 100%;
				color: var(--tg-color-secondary) !important;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceIntroText p {
				margin: 0;
			}

			/* =========================================================
			   Difference Cards Layout
			   Desktop: 2 x 2 stacked cards
			========================================================= */

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceGrid {
				display: grid;
				grid-template-columns: repeat(2, minmax(0, 1fr));
				grid-auto-rows: 1fr;
				gap: var(--tg-space-4);
				align-items: stretch;
				width: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(1),
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(2),
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(3),
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(4) {
				position: relative;
				grid-column: auto;
				grid-row: auto;
				display: flex;
				flex-direction: column;
				height: 100%;
				min-height: 680px;
				border-radius: var(--tg-radius-md);
				border: 2px solid color-mix(in srgb, var(--tg-brand-current-accent) 42%, rgba(253, 253, 253, 0.18));
				background:
					linear-gradient(135deg,
						color-mix(in srgb, var(--tg-brand-current-accent) 18%, var(--tg-color-dark-soft)) 0%,
						var(--tg-color-dark-soft) 100%
					);
				box-shadow: none;
				overflow: hidden;
				isolation: isolate;
			}

			/* =========================================================
			   Image Area
			========================================================= */

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceVisual,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(1) .tgBrandDifferenceVisual,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(2) .tgBrandDifferenceVisual,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(3) .tgBrandDifferenceVisual,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(4) .tgBrandDifferenceVisual {
				position: relative;
				inset: auto;
				z-index: 1;
				width: 100%;
				height: 320px;
				min-height: 320px;
				flex: 0 0 320px;
				order: 1;
				overflow: hidden;
				background:
					linear-gradient(135deg,
						color-mix(in srgb, var(--tg-brand-current-accent) 30%, var(--tg-color-primary)) 0%,
						color-mix(in srgb, var(--tg-brand-current-accent) 10%, var(--tg-color-dark-soft)) 100%
					);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceVisual::before,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(1) .tgBrandDifferenceVisual::before,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(2) .tgBrandDifferenceVisual::before,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(3) .tgBrandDifferenceVisual::before,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(4) .tgBrandDifferenceVisual::before {
				content: "";
				position: absolute;
				inset: 0;
				z-index: 2;
				background:
					linear-gradient(180deg,
						rgba(11, 12, 16, 0.08) 0%,
						rgba(11, 12, 16, 0.12) 50%,
						rgba(11, 12, 16, 0.38) 100%
					),
					linear-gradient(135deg,
						color-mix(in srgb, var(--tg-brand-current-accent) 10%, transparent) 0%,
						transparent 58%
					);
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceVisual img {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: cover;
				object-position: center;
				filter: saturate(1.04) contrast(1.02);
				transform: scale(1.02);
			}

			/* =========================================================
			   Content Area
			========================================================= */

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCardContent,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(1) .tgBrandDifferenceCardContent,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(2) .tgBrandDifferenceCardContent,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(3) .tgBrandDifferenceCardContent,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(4) .tgBrandDifferenceCardContent {
				position: relative;
				z-index: 3;
				width: 100%;
				min-height: 0;
				height: auto;
				margin-left: 0;
				order: 2;
				flex: 1 1 auto;
				padding: clamp(32px, 4vw, 56px);
				display: flex;
				flex-direction: column;
				justify-content: flex-start;
				align-items: flex-start;
				background:
					linear-gradient(135deg,
						color-mix(in srgb, var(--tg-brand-current-accent) 14%, transparent) 0%,
						transparent 56%
					),
					linear-gradient(135deg,
						rgba(28, 29, 31, 0.84) 0%,
						rgba(28, 29, 31, 0.72) 52%,
						rgba(28, 29, 31, 0.88) 100%
					);
				backdrop-filter: none;
				-webkit-backdrop-filter: none;
				min-width: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceIconBadge {
				width: 52px;
				height: 52px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				margin-bottom: var(--tg-space-4);
				background: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				box-shadow: 0 14px 34px rgba(0, 0, 0, 0.24);
				flex-shrink: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceIconBadge .tgMaterialIcon {
				font-size: 28px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCardTitle {
				margin: 0;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCardText {
				margin-top: var(--tg-space-3);
				max-width: 720px;
				color: color-mix(in srgb, var(--tg-color-secondary) 78%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCardText p {
				margin-top: 0;
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCardText p:last-child {
				margin-bottom: 0;
			}

			/* =========================================================
			   Fallback Scenic Graphic
			========================================================= */

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceScene {
				position: absolute;
				inset: 0;
				z-index: 1;
				overflow: hidden;
				background:
					radial-gradient(circle at 72% 24%, color-mix(in srgb, var(--tg-brand-current-accent) 50%, transparent) 0 9%, transparent 10%),
					linear-gradient(180deg,
						color-mix(in srgb, var(--tg-brand-current-accent) 22%, var(--tg-color-dark-soft)) 0%,
						var(--tg-color-dark-soft) 100%
					);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceScene::before {
				content: "";
				position: absolute;
				left: -12%;
				right: -12%;
				bottom: 22%;
				height: 44%;
				background:
					linear-gradient(145deg, transparent 0 42%, color-mix(in srgb, var(--tg-brand-current-accent) 38%, transparent) 43% 57%, transparent 58%),
					linear-gradient(35deg, transparent 0 44%, color-mix(in srgb, var(--tg-color-secondary) 18%, transparent) 45% 56%, transparent 57%);
				clip-path: polygon(0 62%, 16% 36%, 29% 57%, 43% 24%, 57% 55%, 70% 30%, 83% 58%, 100% 34%, 100% 100%, 0 100%);
				opacity: 0.78;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceScene::after {
				content: "";
				position: absolute;
				left: -16%;
				right: -16%;
				bottom: -8%;
				height: 34%;
				background:
					repeating-radial-gradient(ellipse at center,
						color-mix(in srgb, var(--tg-brand-current-accent) 52%, transparent) 0 2px,
						transparent 3px 18px
					);
				border-radius: 50% 50% 0 0;
				opacity: 0.38;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceRoute {
				position: absolute;
				left: 14%;
				right: 14%;
				bottom: 24%;
				height: 46px;
				z-index: 3;
				border-bottom: 2px dashed color-mix(in srgb, var(--tg-color-secondary) 60%, transparent);
				border-radius: 50%;
				transform: rotate(-8deg);
				opacity: 0.8;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceRoute::before,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceRoute::after {
				content: "";
				position: absolute;
				bottom: -7px;
				width: 12px;
				height: 12px;
				border-radius: var(--tg-radius-pill);
				background: var(--tg-brand-current-accent);
				box-shadow: 0 0 0 5px rgba(255, 255, 255, 0.12);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceRoute::before {
				left: 4%;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceRoute::after {
				right: 4%;
			}

			/* =========================================================
			   Responsive
			========================================================= */

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceGrid {
					grid-template-columns: 1fr;
					grid-auto-rows: auto;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(1),
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(2),
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(3),
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(4) {
					min-height: auto;
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceHeader {
					margin-bottom: var(--tg-space-5);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceGrid {
					gap: var(--tg-space-3);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceVisual,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(1) .tgBrandDifferenceVisual,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(2) .tgBrandDifferenceVisual,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(3) .tgBrandDifferenceVisual,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(4) .tgBrandDifferenceVisual {
					height: 240px;
					min-height: 240px;
					flex-basis: 240px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCardContent,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(1) .tgBrandDifferenceCardContent,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(2) .tgBrandDifferenceCardContent,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(3) .tgBrandDifferenceCardContent,
				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:nth-child(4) .tgBrandDifferenceCardContent {
					padding: var(--tg-space-4);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceIconBadge {
					width: 48px;
					height: 48px;
					margin-bottom: var(--tg-space-3);
				}
			}
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard::after {
				content: "";
				position: absolute;
				inset: -45%;
				z-index: 8;
				pointer-events: none;
				background:
					linear-gradient(
						135deg,
						transparent 0%,
						transparent 42%,
						color-mix(in srgb, var(--tg-brand-current-accent) 12%, transparent) 48%,
						rgba(255, 255, 255, 0.12) 50%,
						color-mix(in srgb, var(--tg-brand-current-accent) 8%, transparent) 52%,
						transparent 58%,
						transparent 100%
					);
				transform: translate(-38%, -38%);
				opacity: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:hover::after,
			#<?php echo esc_attr($section_id); ?> .tgBrandDifferenceCard:focus-within::after {
				animation: tgBrandDifferenceShimmer_<?php echo esc_attr($section_id); ?> 1s ease-out 1;
			}

			@keyframes tgBrandDifferenceShimmer_<?php echo esc_attr($section_id); ?> {
				0% {
					transform: translate(-38%, -38%);
					opacity: 0;
				}

				18% {
					opacity: 0.55;
				}

				100% {
					transform: translate(38%, 38%);
					opacity: 0;
				}
			}
		    .tgBrandDifferenceCardText p {
				color:  var(--tg-color-secondary);
			}
		</style>
		<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tgBrandSectionDark tgBrandDifference">
			<div class="tgBrandSectionInner">

				<header class="tgBrandSectionHeader tgBrandDifferenceHeader tgReveal">

					<?php if (!empty($label)) : ?>
						<div class="tgBrandSectionLabel tgRevealKicker">
							<span class="tgTypeLabel tgLabelPill">
								<?php echo esc_html($label); ?>
							</span>
						</div>
					<?php endif; ?>

					<?php if (!empty($heading)) : ?>
						<h2 class="tgBrandSectionTitle tgTypeHeadingLg tgRevealTitle">
							<?php echo esc_html($heading); ?>
						</h2>
					<?php endif; ?>

					<?php if (!empty($intro)) : ?>
						<div class="tgBrandSectionText tgTypeHeadingLgParagraph tgBrandDifferenceIntroText tgRevealText">
							<?php echo wp_kses_post(wpautop($intro)); ?>
						</div>
					<?php endif; ?>

				</header>

				<div class="tgBrandDifferenceGrid">

					<?php foreach ($items as $item) : ?>
						<article class="tgBrandCard tgBrandCardDark tgBrandDifferenceCard">

							<div class="tgBrandDifferenceCardContent">

								<div class="tgBrandDifferenceIconBadge" aria-hidden="true">
									<span class="tgMaterialIcon">
										<?php echo esc_html($item['icon']); ?>
									</span>
								</div>

								<h3 class="tgTypeComponentHeading tgBrandDifferenceCardTitle">
									<?php echo esc_html($item['title']); ?>
								</h3>

								<?php if (!empty($item['text'])) : ?>
									<div class="tgTypeComponentParagraph tgBrandDifferenceCardText">
										<?php echo wp_kses_post(wpautop($item['text'])); ?>
									</div>
								<?php endif; ?>

							</div>

							<div class="tgBrandDifferenceVisual" aria-hidden="true">
								<?php if (!empty($item['image'])) : ?>
									<img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($post_title . ' - ' . $item['title']); ?>">
								<?php else : ?>
									<div class="tgBrandDifferenceScene">
										<span class="tgBrandDifferenceRoute"></span>
									</div>
								<?php endif; ?>
							</div>

						</article>
					<?php endforeach; ?>

				</div>

			</div>
		</section>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tg_brand_difference', 'tg_brand_difference_v2_shortcode');
