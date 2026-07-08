<?php

/**
 * TAG Campaign Section Module - Gallery
 */
/**
 * TAG Promotions - Campaign Gallery Motion Section V5
 * Shortcode: [tag_promotion_campaign_gallery]
 *
 * Pulls from TAG Promotion CPT:
 * - _tag_promo_campaign_headline
 * - _tag_promo_campaign_theme
 * - _tag_promo_offer_label
 * - _tag_promo_card_image
 * - _tag_promo_hero_image
 * - _tag_promo_mobile_hero_image
 * - _tag_promo_gallery_images
 * - _tag_promo_brands_included
 * - _tag_promo_campaign_colour
 *
 * Usage:
 * [tag_promotion_campaign_gallery]
 * [tag_promotion_campaign_gallery id="123"]
 * [tag_promotion_campaign_gallery slug="schoolies-special"]
 * [tag_promotion_campaign_gallery limit="10"]
 * [tag_promotion_campaign_gallery include_hero="no"]
 */

if (!defined('ABSPATH')) {
	exit;
}

/* =========================================================
   Helpers
========================================================= */

if (!function_exists('tag_promo_campaign_gallery_v5_resolve_post_id')) {
	function tag_promo_campaign_gallery_v5_resolve_post_id($atts) {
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

if (!function_exists('tag_promo_campaign_gallery_v5_meta')) {
	function tag_promo_campaign_gallery_v5_meta($post_id, $key, $fallback = '') {
		$value = get_post_meta($post_id, $key, true);

		if ($value === '' || $value === null) {
			return $fallback;
		}

		return $value;
	}
}

if (!function_exists('tag_promo_campaign_gallery_v5_get_brand_key')) {
	function tag_promo_campaign_gallery_v5_get_brand_key($post_id) {
		$brands = tag_promo_campaign_gallery_v5_meta($post_id, '_tag_promo_brands_included', []);

		if (is_array($brands) && !empty($brands)) {
			return (string) $brands[0];
		}

		return '';
	}
}

if (!function_exists('tag_promo_campaign_gallery_v5_get_brand_colours')) {
	function tag_promo_campaign_gallery_v5_get_brand_colours($post_id) {
		$brand = tag_promo_campaign_gallery_v5_get_brand_key($post_id);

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

if (!function_exists('tag_promo_campaign_gallery_v5_normalise_ids')) {
	function tag_promo_campaign_gallery_v5_normalise_ids($value) {
		$ids = [];

		if (is_array($value)) {
			foreach ($value as $item) {
				if (is_array($item) && isset($item['ID'])) {
					$ids[] = absint($item['ID']);
				} elseif (is_array($item) && isset($item['id'])) {
					$ids[] = absint($item['id']);
				} elseif (is_object($item) && isset($item->ID)) {
					$ids[] = absint($item->ID);
				} else {
					$ids[] = absint($item);
				}
			}
		} else {
			$value = str_replace(['[', ']', '"', "'"], '', (string) $value);
			$parts = preg_split('/,|\r\n|\r|\n|\s+/', $value);

			foreach ($parts as $part) {
				$ids[] = absint(trim($part));
			}
		}

		return array_values(array_unique(array_filter(array_map('absint', $ids))));
	}
}

if (!function_exists('tag_promo_campaign_gallery_v5_get_gallery_ids')) {
	function tag_promo_campaign_gallery_v5_get_gallery_ids($post_id, $include_hero = true) {
		$gallery_value = get_post_meta($post_id, '_tag_promo_gallery_images', true);
		$gallery_ids   = tag_promo_campaign_gallery_v5_normalise_ids($gallery_value);

		if (!empty($gallery_ids)) {
			return $gallery_ids;
		}

		$hero_image_id   = absint(get_post_meta($post_id, '_tag_promo_hero_image', true));
		$mobile_image_id = absint(get_post_meta($post_id, '_tag_promo_mobile_hero_image', true));
		$card_image_id   = absint(get_post_meta($post_id, '_tag_promo_card_image', true));

		$fallback_ids = [];

		if ($include_hero && $hero_image_id) {
			$fallback_ids[] = $hero_image_id;
		}

		if ($card_image_id) {
			$fallback_ids[] = $card_image_id;
		}

		if ($mobile_image_id) {
			$fallback_ids[] = $mobile_image_id;
		}

		return array_values(array_unique(array_filter(array_map('absint', $fallback_ids))));
	}
}

/* =========================================================
   Shortcode
========================================================= */

remove_shortcode('tag_promotion_campaign_gallery');

if (!function_exists('tag_promo_campaign_gallery_v5_shortcode')) {
	function tag_promo_campaign_gallery_v5_shortcode($atts) {
		$atts = shortcode_atts([
			'id'           => '',
			'slug'         => '',
			'label'        => '',
			'heading'      => '',
			'intro'        => '',
			'limit'        => '0',
			'include_hero' => 'yes',
		], $atts, 'tag_promotion_campaign_gallery');

		$post_id = tag_promo_campaign_gallery_v5_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title       = get_the_title($post_id);
		$headline    = tag_promo_campaign_gallery_v5_meta($post_id, '_tag_promo_campaign_headline', $title);
		$theme       = tag_promo_campaign_gallery_v5_meta($post_id, '_tag_promo_campaign_theme');
		$offer_label = tag_promo_campaign_gallery_v5_meta($post_id, '_tag_promo_offer_label');

		$include_hero = strtolower((string) $atts['include_hero']) !== 'no';
		$gallery_ids  = tag_promo_campaign_gallery_v5_get_gallery_ids($post_id, $include_hero);

		$limit = absint($atts['limit']);

		if (!empty($gallery_ids) && $limit > 0) {
			$gallery_ids = array_slice($gallery_ids, 0, $limit);
		}

		if (empty($gallery_ids)) {
			return '';
		}

		$images = [];

		foreach ($gallery_ids as $image_id) {
			$large_url = wp_get_attachment_image_url($image_id, 'large');
			$full_url  = wp_get_attachment_image_url($image_id, 'full');

			if (!$large_url && !$full_url) {
				continue;
			}

			$image_title = get_the_title($image_id);
			$image_alt   = get_post_meta($image_id, '_wp_attachment_image_alt', true);
			$caption     = wp_get_attachment_caption($image_id);

			if (!$image_alt) {
				$image_alt = $image_title ? $image_title : $headline;
			}

			$images[] = [
				'id'      => $image_id,
				'large'   => $large_url ? $large_url : $full_url,
				'full'    => $full_url ? $full_url : $large_url,
				'alt'     => $image_alt,
				'caption' => $caption ? wp_strip_all_tags($caption) : '',
			];
		}

		if (empty($images)) {
			return '';
		}

		$label_text = trim((string) $atts['label']);

		if ($label_text === '') {
			$label_text = trim((string) tag_promo_campaign_gallery_v5_meta($post_id, '_tag_promo_gallery_label'));
		}

		if ($label_text === '') {
			$label_text = 'The Gallery';
		}

		$heading = trim((string) $atts['heading']);

		if ($heading === '') {
			$heading = trim((string) tag_promo_campaign_gallery_v5_meta($post_id, '_tag_promo_gallery_heading'));
		}

		if ($heading === '') {
			$heading = 'See ' . $headline . ' in Action';
		}

		$intro = trim((string) $atts['intro']);

		if ($intro === '') {
			$intro = trim((string) tag_promo_campaign_gallery_v5_meta($post_id, '_tag_promo_gallery_intro'));
		}

		$campaign_colour_raw = tag_promo_campaign_gallery_v5_meta($post_id, '_tag_promo_campaign_colour');
		$campaign_colour     = sanitize_hex_color($campaign_colour_raw);

		if (in_array(strtolower((string) $campaign_colour), ['#000', '#000000'], true)) {
			$campaign_colour = '';
		}

		$brand_colours = tag_promo_campaign_gallery_v5_get_brand_colours($post_id);
		$brand_accent  = $brand_colours['accent'];
		$brand_text    = $brand_colours['text'];

		$is_schoolies = false;
		$schoolies_check = sanitize_title($title . ' ' . $headline . ' ' . $theme . ' ' . $offer_label);

		if (strpos($schoolies_check, 'schoolies') !== false) {
			$is_schoolies = true;
		}

		$campaign_accent = $campaign_colour ? $campaign_colour : ($is_schoolies ? '#DA3177' : $brand_accent);

		$section_id = 'tagPromoCampaignMotionGallery_' . wp_rand(1000, 9999);

		$modal_images = array_map(function ($image) {
			return [
				'full' => $image['full'],
				'alt'  => $image['alt'],
			];
		}, $images);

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

				--tag-pill-bg: var(--tag-campaign-current-accent);
				--tag-pill-text: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				--tag-pill-border: var(--tag-campaign-current-accent);

				background: var(--tg-color-secondary);
				color: var(--tg-color-primary);
				overflow: hidden;
				background-color: transparent;
				background-image: linear-gradient(
					180deg,
					#1B1B1B 50%,
					color-mix(in srgb, var(--tag-brand-current-accent) 72%, #1B1B1B) 100%);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryHeader {
				max-width: 760px;
				margin-left: auto;
				margin-right: auto;
				margin-bottom: clamp(var(--tg-space-5), 5vw, var(--tg-space-7));
				text-align: center;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryHeader .tgBrandSectionLabel {
				display: flex;
				justify-content: center;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryIntro {
				max-width: 620px;
				margin-left: auto;
				margin-right: auto;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryIntro p {
				margin: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryStage {
				position: relative;
				width: 100%;
				height: clamp(300px, 38vw, 520px);
				margin-left: auto;
				margin-right: auto;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryCarousel {
				position: relative;
				width: 100%;
				height: 100%;
				perspective: 1200px;
				user-select: none;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem {
				position: absolute;
				top: 50%;
				left: 50%;
				width: clamp(220px, 32vw, 430px);
				height: clamp(240px, 34vw, 460px);
				padding: 0;
				border: 2px solid var(--tag-campaign-current-accent);
				border-radius: var(--tg-radius-sm);
				background: var(--tg-color-primary);
				box-shadow: var(--tg-shadow-dark);
				overflow: hidden;
				cursor: pointer;
				transform: translate(-50%, -50%) scale(0.55);
				opacity: 0;
				pointer-events: none;
				z-index: 1;
				transition:
					transform var(--tg-transition-slow),
					opacity var(--tg-transition-slow),
					filter var(--tg-transition-slow),
					box-shadow var(--tg-transition-slow);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-active {
				transform: translate(-50%, -50%) scale(1);
				opacity: 1;
				pointer-events: auto;
				z-index: 6;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-prev {
				transform: translate(calc(-50% - clamp(150px, 21vw, 285px)), -50%) scale(0.82);
				opacity: 1;
				pointer-events: auto;
				z-index: 5;
				filter: saturate(0.98) brightness(0.98);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-next {
				transform: translate(calc(-50% + clamp(150px, 21vw, 285px)), -50%) scale(0.82);
				opacity: 1;
				pointer-events: auto;
				z-index: 5;
				filter: saturate(0.98) brightness(0.98);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-far-prev {
				transform: translate(calc(-50% - clamp(280px, 38vw, 520px)), -50%) scale(0.62);
				opacity: 0.72;
				pointer-events: auto;
				z-index: 3;
				filter: saturate(0.9) brightness(1.02);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-far-next {
				transform: translate(calc(-50% + clamp(280px, 38vw, 520px)), -50%) scale(0.62);
				opacity: 0.72;
				pointer-events: auto;
				z-index: 3;
				filter: saturate(0.9) brightness(1.02);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem img {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: cover;
				object-position: center;
				transform: scale(1.001);
				transition: transform var(--tg-transition-slow), filter var(--tg-transition-default);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem:hover img,
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem:focus img {
				transform: scale(1.045);
				filter: saturate(1.04) contrast(1.03);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryShade {
				position: absolute;
				inset: 0;
				z-index: 2;
				background:
					linear-gradient(180deg, rgba(11, 12, 16, 0.02) 0%, rgba(11, 12, 16, 0.16) 100%),
					radial-gradient(circle at 78% 22%, color-mix(in srgb, var(--tag-campaign-current-accent) 18%, transparent) 0%, transparent 34%);
				opacity: 0.78;
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryControls {
				display: flex;
				align-items: center;
				justify-content: center;
				gap: var(--tg-space-3);
				margin-top: clamp(var(--tg-space-4), 4vw, var(--tg-space-6));
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryArrow,
			#<?php echo esc_attr($section_id); ?> button.tagPromoCampaignMotionGalleryArrow {
				width: 46px !important;
				height: 46px !important;
				min-width: 46px !important;
				max-width: 46px !important;
				aspect-ratio: 1 / 1;
				padding: 0 !important;
				border-radius: 50% !important;
				border: 1px solid var(--tag-campaign-current-accent) !important;
				background: transparent !important;
				color: var(--tag-campaign-current-accent) !important;
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
				cursor: pointer;
				box-sizing: border-box;
				line-height: 1 !important;
				flex: 0 0 46px;
				transition:
					background var(--tg-transition-fast),
					color var(--tg-transition-fast),
					border-color var(--tg-transition-fast),
					transform var(--tg-transition-fast);
			}
		
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryArrow .tgMaterialIcon {
				font-size: 22px;
				line-height: 1;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryArrow:hover,
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryArrow:focus {
				background: var(--tag-campaign-current-accent) !important;
				border-color: var(--tag-campaign-current-accent) !important;
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary)) !important;
				transform: translateY(-2px);
			}
		
			button.tagPromoCampaignMotionGalleryModalButton {
				border: 1px solid var(--tag-campaign-current-accent) !important;
				background: color-mix(in srgb, var(--tag-brand-current-accent) 20%, rgba(11, 12, 16, 0.78)) !important;
				color: var(--tag-campaign-current-accent) !important;
				backdrop-filter: blur(14px) saturate(1.25);
				-webkit-backdrop-filter: blur(14px) saturate(1.25);
				box-shadow:
					inset 0 1px 0 rgba(255, 255, 255, 0.16),
					0 14px 34px rgba(11, 12, 16, 0.22);
			}

			button.tagPromoCampaignMotionGalleryModalButton:hover,
			button.tagPromoCampaignMotionGalleryModalButton:focus {
				border-color: var(--tag-campaign-current-accent) !important;
				background: color-mix(in srgb, var(--tag-campaign-current-accent) 22%, rgba(11, 12, 16, 0.82)) !important;
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary)) !important;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModal {
				position: fixed;
				inset: 0;
				z-index: 9999;
				display: none;
				align-items: center;
				justify-content: center;
				padding: var(--tg-space-4);
				background: rgba(11, 12, 16, 0.92);
				backdrop-filter: blur(14px);
				-webkit-backdrop-filter: blur(14px);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModal.is-open {
				display: flex;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalFrame {
				position: relative;
				width: min(1180px, calc(100vw - 48px));
				height: min(820px, calc(100vh - 120px));
				display: flex;
				align-items: center;
				justify-content: center;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalImage {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: contain;
				border-radius: var(--tg-radius-lg);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalCaption {
				position: absolute;
				left: auto;
				bottom: calc(var(--tg-space-6) * -1);
				display: flex;
				justify-content: flex-end;
				gap: var(--tg-space-3);
				color: var(--tg-color-white);
				bottom: -24px;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalText {
				display: none !important;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalButton {
				position: absolute;
				z-index: 5;
				width: 46px;
				height: 46px;
				border-radius: var(--tg-radius-pill);
				border: 1px solid rgba(253, 253, 253, 0.24);
				background: rgba(253, 253, 253, 0.12);
				color: var(--tg-color-secondary);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				cursor: pointer;
				backdrop-filter: blur(10px);
				-webkit-backdrop-filter: blur(10px);
				transition:
					background var(--tg-transition-fast),
					color var(--tg-transition-fast),
					transform var(--tg-transition-fast);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalButton:hover,
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalButton:focus {
				background: var(--tag-campaign-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				transform: scale(1.04);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalClose {
				top: var(--tg-space-4);
				right: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalPrev {
				left: var(--tg-space-4);
				top: 50%;
				transform: translateY(-50%);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalNext {
				right: var(--tg-space-4);
				top: 50%;
				transform: translateY(-50%);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalPrev:hover,
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalPrev:focus,
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalNext:hover,
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalNext:focus {
				transform: translateY(-50%) scale(1.04);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModal.is-open button {
				max-width: 24px !important;
    			height: 50px !important;
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryStage {
					height: clamp(300px, 48vw, 470px);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem {
					width: clamp(220px, 44vw, 390px);
					height: clamp(240px, 46vw, 420px);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-prev {
					transform: translate(calc(-50% - clamp(120px, 24vw, 230px)), -50%) scale(0.78);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-next {
					transform: translate(calc(-50% + clamp(120px, 24vw, 230px)), -50%) scale(0.78);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-far-prev,
				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-far-next {
					opacity: 0;
					pointer-events: none;
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryHeader {
					text-align: left;
					margin-left: 0;
					margin-right: 0;
					margin-bottom: var(--tg-space-5);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryHeader .tgBrandSectionLabel {
					justify-content: flex-start;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryIntro {
					margin-left: 0;
					margin-right: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryStage {
					height: 360px;
					margin-left: 0;
					margin-right: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryCarousel {
					transform: translateX(-8vw);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem {
					width: min(82vw, 330px);
					height: 330px;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-prev {
					transform: translate(calc(-50% - 46vw), -50%) scale(0.72);
					opacity: 0.45;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryItem.is-next {
					transform: translate(calc(-50% + 46vw), -50%) scale(0.72);
					opacity: 0.45;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryControls {
					justify-content: flex-start;
					margin-left: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalFrame {
					width: calc(100vw - 24px);
					height: calc(100vh - 132px);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalPrev {
					left: var(--tg-space-2);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignMotionGalleryModalNext {
					right: var(--tg-space-2);
				}
			}
			// CONTAINER SHAPES
			#<?php echo esc_attr($section_id); ?> {
				position: relative;
				overflow: hidden;
				isolation: isolate;
				--tg-module-shape-height: clamp(48px, 6vw, 96px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandSectionInner {
				position: relative;
				z-index: 3;
			}

			#<?php echo esc_attr($section_id); ?> .tgModuleShape {
				position: absolute;
				left: 0;
				width: 100%;
				line-height: 0;
				overflow: hidden;
				pointer-events: none;
				z-index: 4;
			}

			#<?php echo esc_attr($section_id); ?> .tgModuleShapeTop {
				top: -1px;
				transform: rotate(180deg);
			}

			#<?php echo esc_attr($section_id); ?> .tgModuleShapeBottom {
				bottom: -1px;
			}

			#<?php echo esc_attr($section_id); ?> .tgModuleShape svg {
				display: block;
				position: relative;
				left: 50%;
				width: calc(242% + 1.3px);
				height: var(--tg-module-shape-height);
				transform: translateX(-50%);
			}

			#<?php echo esc_attr($section_id); ?> .tgModuleShapeFill {
				fill: var(--tg-shape-fill, #FFFFFF);
				transform: rotateY(0deg);
				transform-origin: center;
			}
		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tagPromoCampaignMotionGallery">
			<div class="tgBrandSectionInner">

				<?php if (!empty($label_text) || !empty($heading) || !empty($intro)) : ?>
					<header class="tagPromoCampaignMotionGalleryHeader tgReveal">

						<?php if (!empty($label_text)) : ?>
							<div class="tgBrandSectionLabel tgRevealKicker">
								<span class="tgTypeLabel tgLabelPill">
									<?php echo esc_html($label_text); ?>
								</span>
							</div>
						<?php endif; ?>

						<?php if (!empty($heading)) : ?>
							<h2 class="tgBrandSectionTitle tgTypeHeadingLg tgRevealTitle">
								<?php echo esc_html($heading); ?>
							</h2>
						<?php endif; ?>

						<?php if (!empty($intro)) : ?>
							<div class="tgBrandSectionText tgTypeComponentParagraph tagPromoCampaignMotionGalleryIntro tgRevealText">
								<?php echo wp_kses_post(wpautop($intro)); ?>
							</div>
						<?php endif; ?>

					</header>
				<?php endif; ?>

				<div class="tagPromoCampaignMotionGalleryStage">
					<div class="tagPromoCampaignMotionGalleryCarousel" aria-label="<?php echo esc_attr($headline . ' image gallery carousel'); ?>">

						<?php foreach ($images as $index => $image) : ?>
							<button
								type="button"
								class="tagPromoCampaignMotionGalleryItem"
								data-index="<?php echo esc_attr($index); ?>"
								aria-label="<?php echo esc_attr('Open image ' . ($index + 1)); ?>"
							>
								<img
									src="<?php echo esc_url($image['large']); ?>"
									alt="<?php echo esc_attr($image['alt']); ?>"
									loading="lazy"
									decoding="async"
								>

								<span class="tagPromoCampaignMotionGalleryShade" aria-hidden="true"></span>

								<?php if (!empty($image['caption'])) : ?>
									<span class="tagPromoCampaignMotionGalleryCaption tgTypeSubLabel">
										<?php echo esc_html($image['caption']); ?>
									</span>
								<?php endif; ?>
							</button>
						<?php endforeach; ?>

					</div>
				</div>

				<?php if (count($images) > 1) : ?>
					<div class="tagPromoCampaignMotionGalleryControls">
						<button type="button" class="tagPromoCampaignMotionGalleryArrow tagPromoCampaignMotionGalleryPrev" aria-label="Previous image">
							<span class="tgMaterialIcon" aria-hidden="true">arrow_back</span>
						</button>

						<button type="button" class="tagPromoCampaignMotionGalleryArrow tagPromoCampaignMotionGalleryNext" aria-label="Next image">
							<span class="tgMaterialIcon" aria-hidden="true">arrow_forward</span>
						</button>
					</div>
				<?php endif; ?>

			</div>

			<div class="tagPromoCampaignMotionGalleryModal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr($headline . ' image gallery viewer'); ?>">
				<button type="button" class="tagPromoCampaignMotionGalleryModalButton tagPromoCampaignMotionGalleryModalClose" aria-label="Close gallery">
					<span class="tgMaterialIcon" aria-hidden="true">close</span>
				</button>

				<button type="button" class="tagPromoCampaignMotionGalleryModalButton tagPromoCampaignMotionGalleryModalPrev" aria-label="Previous image">
					<span class="tgMaterialIcon" aria-hidden="true">chevron_left</span>
				</button>

				<div class="tagPromoCampaignMotionGalleryModalFrame">
					<img class="tagPromoCampaignMotionGalleryModalImage" src="" alt="">

					<div class="tagPromoCampaignMotionGalleryModalCaption">
						<span class="tgTypeComponentParagraph tagPromoCampaignMotionGalleryModalText"></span>
						<span class="tgTypeSubLabel tagPromoCampaignMotionGalleryModalCount"></span>
					</div>
				</div>

				<button type="button" class="tagPromoCampaignMotionGalleryModalButton tagPromoCampaignMotionGalleryModalNext" aria-label="Next image">
					<span class="tgMaterialIcon" aria-hidden="true">chevron_right</span>
				</button>
			</div>
			<div class="tgModuleShape tgModuleShapeBottom" aria-hidden="true">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
					<path class="tgModuleShapeFill" d="M500,97C126.7,96.3,0.8,19.8,0,0v100l1000,0V1C1000,19.4,873.3,97.8,500,97z"></path>
				</svg>
			</div>
		</section>

		<script>
			(function () {
				var section = document.getElementById('<?php echo esc_js($section_id); ?>');

				if (!section) {
					return;
				}

				var images = <?php echo wp_json_encode($modal_images); ?>;
				var items = Array.prototype.slice.call(section.querySelectorAll('.tagPromoCampaignMotionGalleryItem'));

				if (!images || !images.length || !items.length) {
					return;
				}

				var activeIndex = 0;
				var modal = section.querySelector('.tagPromoCampaignMotionGalleryModal');
				var modalImage = section.querySelector('.tagPromoCampaignMotionGalleryModalImage');
				var modalText = section.querySelector('.tagPromoCampaignMotionGalleryModalText');
				var modalCount = section.querySelector('.tagPromoCampaignMotionGalleryModalCount');
				var closeButton = section.querySelector('.tagPromoCampaignMotionGalleryModalClose');
				var previousButton = section.querySelector('.tagPromoCampaignMotionGalleryPrev');
				var nextButton = section.querySelector('.tagPromoCampaignMotionGalleryNext');
				var currentModalIndex = 0;
				var previousFocus = null;
				var previousBodyOverflow = '';
				var touchStartX = null;

				function wrap(index) {
					return (index + items.length) % items.length;
				}

				function getDistance(index) {
					var distance = index - activeIndex;
					var half = items.length / 2;

					if (distance > half) {
						distance -= items.length;
					}

					if (distance < -half) {
						distance += items.length;
					}

					return distance;
				}

				function updateCarousel() {
					items.forEach(function (item, index) {
						var distance = getDistance(index);

						item.classList.remove(
							'is-active',
							'is-prev',
							'is-next',
							'is-far-prev',
							'is-far-next',
							'is-hidden'
						);

						item.setAttribute('aria-hidden', 'true');
						item.setAttribute('tabindex', '-1');

						if (distance === 0) {
							item.classList.add('is-active');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else if (distance === -1) {
							item.classList.add('is-prev');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else if (distance === 1) {
							item.classList.add('is-next');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else if (distance === -2) {
							item.classList.add('is-far-prev');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else if (distance === 2) {
							item.classList.add('is-far-next');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else {
							item.classList.add('is-hidden');
						}
					});
				}

				function moveCarousel(direction) {
					activeIndex = wrap(activeIndex + direction);
					updateCarousel();
				}

				function renderModalImage() {
					var image = images[currentModalIndex];

					if (!image) {
						return;
					}

					modalImage.src = image.full;
					modalImage.alt = image.alt || '';

					if (modalText) {
						modalText.textContent = '';
					}

					if (modalCount) {
						modalCount.textContent = (currentModalIndex + 1) + ' / ' + images.length;
					}
				}

				function openGallery(index) {
					currentModalIndex = wrap(index);
					previousFocus = document.activeElement;
					previousBodyOverflow = document.body.style.overflow;

					renderModalImage();

					modal.classList.add('is-open');
					modal.setAttribute('aria-hidden', 'false');
					document.body.style.overflow = 'hidden';

					if (closeButton) {
						closeButton.focus();
					}
				}

				function closeGallery() {
					modal.classList.remove('is-open');
					modal.setAttribute('aria-hidden', 'true');
					document.body.style.overflow = previousBodyOverflow;

					if (previousFocus && typeof previousFocus.focus === 'function') {
						previousFocus.focus();
					}
				}

				function moveGallery(direction) {
					currentModalIndex = wrap(currentModalIndex + direction);
					renderModalImage();
				}

				items.forEach(function (item) {
					item.addEventListener('click', function () {
						var index = parseInt(item.getAttribute('data-index'), 10) || 0;

						if (index !== activeIndex) {
							activeIndex = index;
							updateCarousel();
							return;
						}

						openGallery(index);
					});
				});

				if (previousButton) {
					previousButton.addEventListener('click', function () {
						moveCarousel(-1);
					});
				}

				if (nextButton) {
					nextButton.addEventListener('click', function () {
						moveCarousel(1);
					});
				}

				section.addEventListener('click', function (event) {
					if (event.target.closest('.tagPromoCampaignMotionGalleryModalClose')) {
						event.preventDefault();
						closeGallery();
						return;
					}

					if (event.target.closest('.tagPromoCampaignMotionGalleryModalPrev')) {
						event.preventDefault();
						moveGallery(-1);
						return;
					}

					if (event.target.closest('.tagPromoCampaignMotionGalleryModalNext')) {
						event.preventDefault();
						moveGallery(1);
						return;
					}

					if (event.target === modal) {
						closeGallery();
					}
				});

				section.addEventListener('touchstart', function (event) {
					if (!event.touches || !event.touches.length) {
						return;
					}

					touchStartX = event.touches[0].clientX;
				}, { passive: true });

				section.addEventListener('touchend', function (event) {
					if (touchStartX === null || !event.changedTouches || !event.changedTouches.length) {
						return;
					}

					var touchEndX = event.changedTouches[0].clientX;
					var delta = touchEndX - touchStartX;

					if (Math.abs(delta) > 48 && (!modal || modal.getAttribute('aria-hidden') === 'true')) {
						moveCarousel(delta > 0 ? -1 : 1);
					}

					touchStartX = null;
				}, { passive: true });

				document.addEventListener('keydown', function (event) {
					var modalOpen = modal && modal.getAttribute('aria-hidden') === 'false';

					if (modalOpen) {
						if (event.key === 'Escape') {
							closeGallery();
						}

						if (event.key === 'ArrowLeft') {
							moveGallery(-1);
						}

						if (event.key === 'ArrowRight') {
							moveGallery(1);
						}

						return;
					}

					if (!section.contains(document.activeElement)) {
						return;
					}

					if (event.key === 'ArrowLeft') {
						moveCarousel(-1);
					}

					if (event.key === 'ArrowRight') {
						moveCarousel(1);
					}
				});

				updateCarousel();
			})();
		</script>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tag_promotion_campaign_gallery', 'tag_promo_campaign_gallery_v5_shortcode');
