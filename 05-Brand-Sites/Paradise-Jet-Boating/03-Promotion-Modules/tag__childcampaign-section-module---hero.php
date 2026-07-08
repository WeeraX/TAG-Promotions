<?php

/**
 * TAG Campaign Section Module - Hero
 */
/**
 * TAG Promotions - Hero Section V4
 * Shortcode: [tag_promotion_hero]
 *
 * Scoped component build.
 * Uses the global TAG design system.
 * Uses global .tgAnimatedButton animation.
 */

if (!defined('ABSPATH')) {
	exit;
}

/* =========================================================
   Helpers
========================================================= */

if (!function_exists('tag_promo_hero_v4_resolve_post_id')) {
	function tag_promo_hero_v4_resolve_post_id($atts) {
		if (!empty($atts['id'])) {
			$post_id = absint($atts['id']);

			if ($post_id && get_post_type($post_id) === 'tag_promotion') {
				return $post_id;
			}
		}

		if (!empty($atts['slug'])) {
			$post = get_page_by_path(sanitize_title($atts['slug']), OBJECT, 'tag_promotion');

			if ($post && !empty($post->ID)) {
				return absint($post->ID);
			}
		}

		$current_id = get_the_ID();

		if ($current_id && get_post_type($current_id) === 'tag_promotion') {
			return absint($current_id);
		}

		return 0;
	}
}

if (!function_exists('tag_promo_hero_v4_meta')) {
	function tag_promo_hero_v4_meta($post_id, $key, $fallback = '') {
		$value = get_post_meta($post_id, $key, true);

		if ($value === '' || $value === null) {
			return $fallback;
		}

		return $value;
	}
}

if (!function_exists('tag_promo_hero_v4_image_url')) {
	function tag_promo_hero_v4_image_url($image_id, $size = 'full') {
		$image_id = absint($image_id);

		if (!$image_id) {
			return '';
		}

		$url = wp_get_attachment_image_url($image_id, $size);

		return $url ? $url : '';
	}
}

if (!function_exists('tag_promo_hero_v4_target_attr')) {
	function tag_promo_hero_v4_target_attr($enabled) {
		return !empty($enabled) && $enabled === '1' ? ' target="_blank" rel="noopener"' : '';
	}
}

if (!function_exists('tag_promo_hero_v4_button_target')) {
	function tag_promo_hero_v4_button_target($target) {
		$target = trim(sanitize_text_field((string) $target));

		if ($target === '') {
			return '#';
		}

		if (strpos($target, '#') !== 0) {
			$target = '#' . ltrim($target, '#');
		}

		return $target;
	}
}

if (!function_exists('tag_promo_hero_v4_is_active')) {
	function tag_promo_hero_v4_is_active($post_id) {
		$status = tag_promo_hero_v4_meta($post_id, '_tag_promo_status', 'draft');

		if ($status !== 'live') {
			return false;
		}

		$today = current_time('Y-m-d');

		$display_start = tag_promo_hero_v4_meta($post_id, '_tag_promo_display_start_date');

		if (!empty($display_start) && $today < $display_start) {
			return false;
		}

		$auto_hide = tag_promo_hero_v4_meta($post_id, '_tag_promo_auto_hide_after_expiry', '1');

		if ($auto_hide === '1') {
			$display_end = tag_promo_hero_v4_meta($post_id, '_tag_promo_display_end_date');

			if (!empty($display_end) && $today > $display_end) {
				return false;
			}
		}

		return true;
	}
}

if (!function_exists('tag_promo_hero_v4_get_brand_key')) {
	function tag_promo_hero_v4_get_brand_key($post_id) {
		$brands = tag_promo_hero_v4_meta($post_id, '_tag_promo_brands_included', []);

		if (is_array($brands) && !empty($brands)) {
			return (string) $brands[0];
		}

		return '';
	}
}

if (!function_exists('tag_promo_hero_v4_get_brand_colours')) {
	function tag_promo_hero_v4_get_brand_colours($post_id) {
		$brand = tag_promo_hero_v4_get_brand_key($post_id);

		switch ($brand) {
			case 'aquaduck_gold_coast':
			case 'aquaduck_sunshine_coast':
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

			case 'quackrduck_gold_coast':
				return [
					'accent' => 'var(--tg-brand-qrd-orange)',
					'text'   => 'var(--tg-color-secondary)',
				];

			case 'paradise_waterbikes':
				return [
					'accent' => '#0077B6',
					'text'   => '#FFFFFF',
				];

			case 'tours_group':
			default:
				return [
					'accent' => 'var(--tg-color-blue)',
					'text'   => 'var(--tg-color-secondary)',
				];
		}
	}
}

/* =========================================================
   Shortcode
========================================================= */

remove_shortcode('tag_promotion_hero');

if (!function_exists('tag_promo_hero_v4_shortcode')) {
	function tag_promo_hero_v4_shortcode($atts) {
		$atts = shortcode_atts([
			'id'            => '',
			'slug'          => '',
			'show_status'   => '0',
			'show_features' => '1',
			'button_target' => '#tagPromoCampaignBooking',

			'feature_1_title' => 'High-Speed Thrills',
			'feature_1_text'  => 'Spins, Slides & Splashes',
			'feature_1_icon'  => 'waves',

			'feature_2_title' => 'Experienced Skippers',
			'feature_2_text'  => 'Ride With The Experts',
			'feature_2_icon'  => 'emoji_people',

			'feature_3_title' => 'Surfers Paradise',
			'feature_3_text'  => 'GC Broadwater',
			'feature_3_icon'  => 'location_on',
		], $atts, 'tag_promotion_hero');

		$post_id = tag_promo_hero_v4_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		if ($atts['show_status'] !== '1' && !tag_promo_hero_v4_is_active($post_id)) {
			return '';
		}

		$title = get_the_title($post_id);

		$headline      = tag_promo_hero_v4_meta($post_id, '_tag_promo_campaign_headline', $title);
		$intro         = tag_promo_hero_v4_meta($post_id, '_tag_promo_campaign_intro');
		$theme         = tag_promo_hero_v4_meta($post_id, '_tag_promo_campaign_theme');
		$offer_label   = tag_promo_hero_v4_meta($post_id, '_tag_promo_offer_label');
		$price_display = tag_promo_hero_v4_meta($post_id, '_tag_promo_price_display');
		$promo_code    = tag_promo_hero_v4_meta($post_id, '_tag_promo_promo_code');
		$short_terms   = tag_promo_hero_v4_meta($post_id, '_tag_promo_offer_terms_short');
		
		$hero_feature_title = tag_promo_hero_v4_meta($post_id, '_tag_promo_hero_feature_title');
		$hero_feature_text  = tag_promo_hero_v4_meta($post_id, '_tag_promo_hero_feature_text');
		$hero_feature_mode  = tag_promo_hero_v4_meta($post_id, '_tag_promo_hero_feature_mode', 'append');

		$main_cta_text = tag_promo_hero_v4_meta($post_id, '_tag_promo_main_cta_text', 'Book Now');
		$main_cta_url  = tag_promo_hero_v4_button_target($atts['button_target']);
		$main_cta_new  = '0';

		$secondary_cta_text = tag_promo_hero_v4_meta($post_id, '_tag_promo_secondary_cta_text');
		$secondary_cta_url  = tag_promo_hero_v4_meta($post_id, '_tag_promo_secondary_cta_url');
		$secondary_cta_new  = tag_promo_hero_v4_meta($post_id, '_tag_promo_secondary_cta_target', '0');

		$hero_image_id   = tag_promo_hero_v4_meta($post_id, '_tag_promo_hero_image');
		$mobile_image_id = tag_promo_hero_v4_meta($post_id, '_tag_promo_mobile_hero_image');
		$logo_id         = tag_promo_hero_v4_meta($post_id, '_tag_promo_logo_override');

		$hero_image_url   = tag_promo_hero_v4_image_url($hero_image_id, 'full');
		$mobile_image_url = tag_promo_hero_v4_image_url($mobile_image_id, 'full');
		$logo_url         = tag_promo_hero_v4_image_url($logo_id, 'medium');

		$campaign_colour_raw = tag_promo_hero_v4_meta($post_id, '_tag_promo_campaign_colour');
		$campaign_colour     = sanitize_hex_color($campaign_colour_raw);

		if (in_array(strtolower((string) $campaign_colour), ['#000', '#000000'], true)) {
			$campaign_colour = '';
		}

		$brand_colours = tag_promo_hero_v4_get_brand_colours($post_id);

		$brand_accent = $brand_colours['accent'];
		$brand_text   = $brand_colours['text'];

		$is_schoolies = false;
		$schoolies_check = sanitize_title($title . ' ' . $headline . ' ' . $theme . ' ' . $offer_label);

		if (strpos($schoolies_check, 'schoolies') !== false) {
			$is_schoolies = true;
		}

		$campaign_accent = $campaign_colour ? $campaign_colour : ($is_schoolies ? '#DA3177' : $brand_accent);

		$kicker = $offer_label;

		if (!$kicker && $theme) {
			$kicker = ucwords(str_replace('_', ' ', $theme));
		}

		$show_features = $atts['show_features'] !== '0';

		$features = [
			[
				'icon'  => sanitize_text_field($atts['feature_1_icon']),
				'title' => sanitize_text_field($atts['feature_1_title']),
				'text'  => sanitize_text_field($atts['feature_1_text']),
			],
			[
				'icon'  => sanitize_text_field($atts['feature_2_icon']),
				'title' => sanitize_text_field($atts['feature_2_title']),
				'text'  => sanitize_text_field($atts['feature_2_text']),
			],
			[
				'icon'  => sanitize_text_field($atts['feature_3_icon']),
				'title' => sanitize_text_field($atts['feature_3_title']),
				'text'  => sanitize_text_field($atts['feature_3_text']),
			],
		];

		if (!empty($hero_feature_title) || !empty($hero_feature_text)) {
			$promo_feature = [
				'icon'  => 'local_activity',
				'title' => sanitize_text_field($hero_feature_title),
				'text'  => sanitize_text_field($hero_feature_text),
			];

			if ($hero_feature_mode === 'replace_1') {
				$features[0] = $promo_feature;
			} elseif ($hero_feature_mode === 'replace_2') {
				$features[1] = $promo_feature;
			} elseif ($hero_feature_mode === 'replace_3') {
				$features[2] = $promo_feature;
			} else {
				$features[] = $promo_feature;
			}
		}
		
		$section_id = 'tagPromoHeroV4_' . wp_rand(1000, 9999);

		ob_start();
		?>

		<style id="<?php echo esc_attr($section_id); ?>_styles">
			#<?php echo esc_attr($section_id); ?> {
				--tag-brand-current-accent: <?php echo esc_attr($brand_accent); ?>;
				--tag-brand-current-accent-text: <?php echo esc_attr($brand_text); ?>;

				--tg-brand-current-accent: var(--tag-brand-current-accent);
				--tg-brand-current-accent-text: var(--tag-brand-current-accent-text);

				--tag-campaign-current-accent: <?php echo esc_attr($campaign_accent); ?>;
				--tg-campaign-current-accent: var(--tag-campaign-current-accent);

				--tag-button-bg: var(--tag-brand-current-accent);
				--tag-button-text: var(--tag-brand-current-accent-text);
				--tag-button-border: var(--tag-brand-current-accent);

				--tag-button-hover-bg: var(--tag-brand-current-accent-text);
				--tag-button-hover-text: var(--tag-brand-current-accent);
				--tag-button-hover-border: var(--tag-brand-current-accent);

				--tag-pill-bg: var(--tag-campaign-current-accent);
				--tag-pill-text: #FFFFFF;
				--tag-pill-border: var(--tag-campaign-current-accent);

				position: relative;
				width: 100%;
				min-height: clamp(760px, 92vh, 980px);
				overflow: hidden;
				isolation: isolate;
				background: #333333;
				color: #FFFFFF;
			}

			#<?php echo esc_attr($section_id); ?>,
			#<?php echo esc_attr($section_id); ?> * {
				box-sizing: border-box;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Media {
				position: absolute;
				inset: 0;
				z-index: 0;
				background:
					radial-gradient(
						circle at 76% 34%,
						color-mix(in srgb, var(--tag-brand-current-accent) 28%, transparent),
						transparent 36%
					),
					linear-gradient(
						135deg,
						color-mix(in srgb, var(--tag-brand-current-accent) 8%, #1A1A1A),
						color-mix(in srgb, var(--tag-brand-current-accent) 14%, #333333)
					);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Media picture,
			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Media img {
				width: 100%;
				height: 100%;
				display: block;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Media img {
				object-fit: cover;
				object-position: center right;
				max-width: none;
				border: 0;
				box-shadow: none;
				filter: saturate(1.04) contrast(1.03);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Shade {
				position: absolute;
				inset: 0;
				z-index: 1;
				background:
					linear-gradient(90deg, rgba(26, 26, 26, 0.99) 0%, rgba(26, 26, 26, 0.94) 32%, rgba(26, 26, 26, 0.72) 54%, rgba(26, 26, 26, 0.28) 78%, rgba(26, 26, 26, 0.18) 100%),
					linear-gradient(0deg, rgba(26, 26, 26, 0.96) 0%, rgba(26, 26, 26, 0.48) 48%, rgba(26, 26, 26, 0.12) 100%);
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Wash {
				position: absolute;
				inset: 0;
				z-index: 2;
				background:
					radial-gradient(
						circle at 18% 18%,
						color-mix(in srgb, var(--tag-brand-current-accent) 18%, transparent),
						transparent 32%
					),
					linear-gradient(135deg, rgba(255,255,255,0.07) 0 1px, transparent 1px 28px);
				opacity: 0.8;
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Inner {
				position: relative;
				z-index: 3;
				width: 100%;
				max-width: var(--tg-container-max);
				min-height: inherit;
				margin-left: auto;
				margin-right: auto;
				padding-left: var(--tg-page-margin);
				padding-right: var(--tg-page-margin);
				padding-top: clamp(132px, 13vw, 190px);
				padding-bottom: clamp(76px, 8vw, 120px);
				display: grid;
				grid-template-columns: minmax(0, 1.1fr) minmax(390px, 0.62fr);
				gap: clamp(36px, 6vw, 88px);
				align-items: end;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Content {
				max-width: 780px;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Logo {
				margin-bottom: var(--tg-space-5);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Logo img {
				width: auto;
				max-width: min(260px, 72vw);
				max-height: 90px;
				height: auto;
				display: block;
				object-fit: contain;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Kicker {
				margin-bottom: var(--tg-space-4);
				color: var(--tag-campaign-current-accent);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Title {
				margin: 0;
				max-width: 820px;
				color: #FFFFFF;
				text-wrap: balance;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Intro {
				margin-top: var(--tg-space-4);
				max-width: 690px;
				color: #FFFFFF;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Intro p {
				margin: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Actions {
				display: flex;
				flex-wrap: wrap;
				align-items: center;
				gap: var(--tg-space-3);
				margin-top: var(--tg-space-5);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Actions .tgAnimatedButton,
			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Actions a.tgAnimatedButton {
				min-width: 168px;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Features {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
				max-width: 940px;
				margin-top: var(--tg-space-7);
			}
			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Feature {
				display: grid;
				grid-template-columns: auto minmax(0, 1fr);
				align-items: center;
				gap: var(--tg-space-3);
				padding-right: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Feature + .tagPromoHeroV4Feature {
				padding-left: var(--tg-space-4);
				border-left: 1px solid rgba(255, 255, 255, 0.22);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4FeatureIcon {
				width: 44px;
				height: 44px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				color: var(--tag-brand-current-accent);
				background: rgba(255, 255, 255, 0.08);
				border: 1px solid color-mix(in srgb, var(--tag-brand-current-accent) 42%, rgba(255, 255, 255, 0.22));
				box-shadow:
					0 0 0 4px color-mix(in srgb, var(--tag-brand-current-accent) 10%, transparent),
					0 8px 18px rgba(0, 0, 0, 0.22);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4FeatureTitle {
				display: block;
				margin: 0;
				color: #FFFFFF;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4FeatureText {
				display: block;
				margin-top: 2px;
				color: var(--tag-brand-current-accent);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferWrap {
				position: relative;
				width: 100%;
				max-width: 560px;
				justify-self: end;
				margin-bottom: clamp(12px, 3vw, 44px);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferCard {
				position: relative;
				display: flex;
				flex-direction: column;
				align-items: flex-start;
				gap: var(--tg-space-5);
				padding: clamp(28px, 4vw, 42px);
				border-radius: var(--tg-radius-lg);
				background:
					radial-gradient(
						circle at 16% 16%,
						color-mix(in srgb, var(--tag-campaign-current-accent) 28%, transparent),
						transparent 34%
					),
					radial-gradient(
						circle at 86% 18%,
						color-mix(in srgb, var(--tag-brand-current-accent) 10%, transparent),
						transparent 42%
					),
					linear-gradient(
						135deg,
						rgba(18, 18, 18, 0.88),
						rgba(26, 26, 26, 0.72)
					);
				border: 1px solid var(--tag-campaign-current-accent);
				backdrop-filter: blur(18px);
				-webkit-backdrop-filter: blur(18px);
				overflow: hidden;
				box-shadow:
					0 24px 70px rgba(0, 0, 0, 0.34),
					inset 0 1px 0 rgba(255, 255, 255, 0.12);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferMain,
			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferCopy {
				position: relative;
				z-index: 2;
				width: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferMain {
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
				align-items: center;
				gap: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferCopy {
				padding-top: var(--tg-space-5);
				border-top: 1px solid var(--tag-campaign-current-accent);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferIcon {
				width: 54px;
				height: 54px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				background: var(--tag-campaign-current-accent);
				border: 1px solid rgba(255, 255, 255, 0.84);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Price {
				margin: 0;
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				text-transform: uppercase;
				background: var(--tag-campaign-current-accent);
				padding: var(--tg-space-1) var(--tg-space-2);
				border-radius: var(--tg-radius-xs);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferLabel {
				margin-bottom: var(--tg-space-3);
				color: #FFFFFF;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferText {
				color: rgba(255, 255, 255, 0.84);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferText p {
				margin: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Code {
				display: inline-flex;
				flex-direction: column;
				gap: 2px;
				padding: 12px 16px;
				border-radius: var(--tg-radius-sm);
				background: var(--tag-campaign-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Code span {
				color: inherit;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4CodeValue {
				line-height: 1;
				letter-spacing: 0.04em;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Terms {
				margin-top: var(--tg-space-3);
				max-width: 680px;
				color: rgba(255, 255, 255, 0.72);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Terms p {
				margin: 0;
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> {
					min-height: auto;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Shade {
					background:
						linear-gradient(90deg, rgba(26, 26, 26, 0.98) 0%, rgba(26, 26, 26, 0.88) 58%, rgba(26, 26, 26, 0.48) 100%),
						linear-gradient(0deg, rgba(26, 26, 26, 0.94) 0%, rgba(26, 26, 26, 0.30) 100%);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Inner {
					grid-template-columns: 1fr;
					padding-top: 134px;
					padding-bottom: 78px;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferWrap {
					justify-self: start;
					max-width: 680px;
					margin-bottom: 0;
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Media img {
					object-position: center;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Shade {
					background:
						linear-gradient(90deg, rgba(26, 26, 26, 0.96) 0%, rgba(26, 26, 26, 0.88) 100%),
						linear-gradient(0deg, rgba(26, 26, 26, 0.96) 0%, rgba(26, 26, 26, 0.42) 100%);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Inner {
					padding-top: 124px;
					padding-bottom: 58px;
					gap: var(--tg-space-6);
					display: flex;
					flex-direction: column-reverse;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Actions {
					flex-direction: column;
					align-items: stretch;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Actions .tgAnimatedButton,
				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Actions a.tgAnimatedButton {
					width: 100%;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Features {
					grid-template-columns: 1fr;
					gap: var(--tg-space-3);
					margin-top: var(--tg-space-5);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Feature,
				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4Feature + .tagPromoHeroV4Feature {
					padding-left: 0;
					padding-right: 0;
					border-left: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoHeroV4OfferCard {
					gap: var(--tg-space-4);
					padding: var(--tg-space-4);
				}
			}
		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tagPromoHeroV4">

			<div class="tagPromoHeroV4Media" aria-hidden="true">
				<?php if ($hero_image_url) : ?>
					<picture>
						<?php if ($mobile_image_url) : ?>
							<source media="(max-width: 767px)" srcset="<?php echo esc_url($mobile_image_url); ?>">
						<?php endif; ?>

						<img src="<?php echo esc_url($hero_image_url); ?>" alt="">
					</picture>
				<?php endif; ?>
			</div>

			<div class="tagPromoHeroV4Shade" aria-hidden="true"></div>
			<div class="tagPromoHeroV4Wash" aria-hidden="true"></div>

			<div class="tagPromoHeroV4Inner">

				<div class="tagPromoHeroV4Content tgReveal">

					<?php if ($logo_url) : ?>
						<div class="tagPromoHeroV4Logo tgRevealKicker">
							<img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($title); ?>">
						</div>
					<?php elseif (!empty($kicker)) : ?>
						<div class="tagPromoHeroV4Kicker tgTypeLabel tgRevealKicker">
							<?php echo esc_html($kicker); ?>
						</div>
					<?php endif; ?>

					<?php if (!empty($headline)) : ?>
						<h1 class="tagPromoHeroV4Title tgTypeDisplayHeading tgRevealTitle">
							<?php echo esc_html($headline); ?>
						</h1>
					<?php endif; ?>

					<?php if (!empty($intro)) : ?>
						<div class="tagPromoHeroV4Intro tgTypeDisplayParagraph tgRevealText">
							<?php echo wp_kses_post(wpautop($intro)); ?>
						</div>
					<?php endif; ?>

					<?php if (!empty($main_cta_url) || !empty($secondary_cta_url)) : ?>
						<div class="tagPromoHeroV4Actions tgRevealAction">

							<?php if (!empty($main_cta_text) && !empty($main_cta_url)) : ?>
								<a class="tgAnimatedButton" href="<?php echo esc_url($main_cta_url); ?>">
									<span><?php echo esc_html($main_cta_text); ?></span>
								</a>
							<?php endif; ?>

							<?php if (!empty($secondary_cta_text) && !empty($secondary_cta_url)) : ?>
								<a class="tgAnimatedButton tgAnimatedButtonSecondary" href="<?php echo esc_url($secondary_cta_url); ?>"<?php echo tag_promo_hero_v4_target_attr($secondary_cta_new); ?>>
									<span><?php echo esc_html($secondary_cta_text); ?></span>
								</a>
							<?php endif; ?>

						</div>
					<?php endif; ?>

					<?php if ($show_features) : ?>
						<div class="tagPromoHeroV4Features tgRevealText">
							<?php foreach ($features as $feature) : ?>
								<div class="tagPromoHeroV4Feature">
									<div class="tagPromoHeroV4FeatureIcon">
										<span class="tgMaterialIcon" aria-hidden="true"><?php echo esc_html($feature['icon']); ?></span>
									</div>

									<div class="tagPromoHeroV4FeatureCopy">
										<span class="tagPromoHeroV4FeatureTitle tgTypeComponentHeading">
											<?php echo esc_html($feature['title']); ?>
										</span>

										<span class="tagPromoHeroV4FeatureText tgTypeComponentParagraph">
											<?php echo esc_html($feature['text']); ?>
										</span>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if (!empty($short_terms) && empty($price_display) && empty($promo_code)) : ?>
						<div class="tagPromoHeroV4Terms tgTypeComponentParagraph tgRevealText">
							<?php echo wp_kses_post(wpautop($short_terms)); ?>
						</div>
					<?php endif; ?>

				</div>

				<?php if (!empty($price_display) || !empty($promo_code) || !empty($short_terms)) : ?>
					<div class="tagPromoHeroV4OfferWrap tgReveal">
						<div class="tagPromoHeroV4OfferCard">

							<div class="tagPromoHeroV4OfferMain tgRevealTitle">
								<div class="tagPromoHeroV4OfferIcon">
									<span class="tgMaterialIcon" aria-hidden="true">celebration</span>
								</div>

								<?php if (!empty($price_display) && empty($promo_code)) : ?>
									<div class="tagPromoHeroV4Price tgTypeComponentHeading">
										<?php echo esc_html($price_display); ?>
									</div>
								<?php endif; ?>

								<?php if (!empty($promo_code)) : ?>
									<div class="tagPromoHeroV4Code">
										<span class="tagPromoHeroV4CodeLabel tgTypeLabel">Use Code</span>
										<span class="tagPromoHeroV4CodeValue tgTypeComponentHeading"><?php echo esc_html($promo_code); ?></span>
									</div>
								<?php endif; ?>
							</div>

							<div class="tagPromoHeroV4OfferCopy">
								<?php if (!empty($offer_label)) : ?>
									<div class="tagPromoHeroV4OfferLabel tgTypeComponentHeading tgRevealTitle">
										<?php echo esc_html($offer_label); ?>
									</div>
								<?php endif; ?>

								<?php if (!empty($short_terms)) : ?>
									<div class="tagPromoHeroV4OfferText tgTypeComponentParagraph tgRevealText">
										<?php echo wp_kses_post(wpautop($short_terms)); ?>
									</div>
								<?php endif; ?>
							</div>

						</div>
					</div>
				<?php endif; ?>

			</div>
		</section>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tag_promotion_hero', 'tag_promo_hero_v4_shortcode');
