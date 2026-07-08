<?php

/**
 * TAG Campaign Section Module - Snapshot Strip
 */
/**
 * TAG Promotions - Snapshot Strip Section V1
 * Shortcode: [tag_promotion_snapshot_strip]
 *
 * Compact strip:
 * Logo | Offer | Price | Starts | Ends | Book button
 *
 * Pulls from TAG Promotion CPT:
 * - _tag_promo_logo_override
 * - _tag_promo_offer_label
 * - _tag_promo_price_display
 * - _tag_promo_discount_value
 * - _tag_promo_sale_price
 * - _tag_promo_travel_start_date
 * - _tag_promo_travel_end_date
 * - _tag_promo_campaign_start_date
 * - _tag_promo_campaign_end_date
 * - _tag_promo_brands_included
 * - _tag_promo_campaign_colour
 * - _tag_promo_campaign_theme
 *
 * Usage:
 * [tag_promotion_snapshot_strip]
 * [tag_promotion_snapshot_strip id="123"]
 * [tag_promotion_snapshot_strip slug="schoolies-special"]
 * [tag_promotion_snapshot_strip target="#tagPromoCampaignBooking"]
 * [tag_promotion_snapshot_strip button_text="Book Now"]
 */

if (!defined('ABSPATH')) {
	exit;
}

/* =========================================================
   Helpers
========================================================= */

if (!function_exists('tag_promo_snapshot_strip_v1_resolve_post_id')) {
	function tag_promo_snapshot_strip_v1_resolve_post_id($atts) {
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

if (!function_exists('tag_promo_snapshot_strip_v1_meta')) {
	function tag_promo_snapshot_strip_v1_meta($post_id, $key, $fallback = '') {
		$value = get_post_meta($post_id, $key, true);

		if ($value === '' || $value === null) {
			return $fallback;
		}

		return $value;
	}
}

if (!function_exists('tag_promo_snapshot_strip_v1_get_brand_key')) {
	function tag_promo_snapshot_strip_v1_get_brand_key($post_id) {
		$brands = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_brands_included', []);

		if (is_array($brands) && !empty($brands)) {
			return (string) $brands[0];
		}

		return '';
	}
}

if (!function_exists('tag_promo_snapshot_strip_v1_get_brand_colours')) {
	function tag_promo_snapshot_strip_v1_get_brand_colours($post_id) {
		$brand = tag_promo_snapshot_strip_v1_get_brand_key($post_id);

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

if (!function_exists('tag_promo_snapshot_strip_v1_format_date')) {
	function tag_promo_snapshot_strip_v1_format_date($date) {
		$date = trim((string) $date);

		if ($date === '') {
			return '';
		}

		$timestamp = strtotime($date);

		if (!$timestamp) {
			return $date;
		}

		return date_i18n('j M Y', $timestamp);
	}
}

if (!function_exists('tag_promo_snapshot_strip_v1_anchor_url')) {
	function tag_promo_snapshot_strip_v1_anchor_url($target) {
		$target = trim((string) $target);

		if ($target === '') {
			return '#';
		}

		if (strpos($target, '#') !== 0) {
			$target = '#' . ltrim($target, '#');
		}

		return $target;
	}
}

/* =========================================================
   Shortcode
========================================================= */

remove_shortcode('tag_promotion_snapshot_strip');

if (!function_exists('tag_promo_snapshot_strip_v1_shortcode')) {
	function tag_promo_snapshot_strip_v1_shortcode($atts) {
		$atts = shortcode_atts([
			'id'          => '',
			'slug'        => '',
			'target'      => '#tagPromoCampaignBooking',
			'button_text' => 'Book Now',
			'offer_label' => '',
			'price_label' => '',
			'start_label' => 'Starts',
			'end_label'   => 'Ends',
		], $atts, 'tag_promotion_snapshot_strip');

		$post_id = tag_promo_snapshot_strip_v1_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title = get_the_title($post_id);

		$logo_id       = absint(tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_logo_override'));
		$logo_html     = $logo_id ? wp_get_attachment_image($logo_id, 'medium', false, ['class' => 'tagPromoSnapshotStripLogoImage']) : '';
		$theme         = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_campaign_theme');
		$offer_label   = trim((string) $atts['offer_label']);
		$price_label   = trim((string) $atts['price_label']);

		if ($offer_label === '') {
			$offer_label = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_offer_label');
		}

		if ($price_label === '') {
			$price_label = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_price_display');
		}

		if ($price_label === '') {
			$price_label = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_discount_value');
		}

		if ($price_label === '') {
			$sale_price = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_sale_price');

			if ($sale_price !== '') {
				$price_label = '$' . $sale_price;
			}
		}

		$start_date = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_travel_start_date');
		$end_date   = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_travel_end_date');

		if ($start_date === '') {
			$start_date = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_campaign_start_date');
		}

		if ($end_date === '') {
			$end_date = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_campaign_end_date');
		}

		$start_date = tag_promo_snapshot_strip_v1_format_date($start_date);
		$end_date   = tag_promo_snapshot_strip_v1_format_date($end_date);

		$button_text = trim((string) $atts['button_text']);
		$target      = tag_promo_snapshot_strip_v1_anchor_url($atts['target']);

		$campaign_colour_raw = tag_promo_snapshot_strip_v1_meta($post_id, '_tag_promo_campaign_colour');
		$campaign_colour     = sanitize_hex_color($campaign_colour_raw);

		if (in_array(strtolower((string) $campaign_colour), ['#000', '#000000'], true)) {
			$campaign_colour = '';
		}

		$brand_colours = tag_promo_snapshot_strip_v1_get_brand_colours($post_id);
		$brand_accent  = $brand_colours['accent'];
		$brand_text    = $brand_colours['text'];

		$is_schoolies = false;
		$schoolies_check = sanitize_title($title . ' ' . $theme . ' ' . $offer_label);

		if (strpos($schoolies_check, 'schoolies') !== false) {
			$is_schoolies = true;
		}

		$campaign_accent = $campaign_colour ? $campaign_colour : ($is_schoolies ? '#DA3177' : $brand_accent);

		if (empty($logo_html) && empty($offer_label) && empty($price_label) && empty($start_date) && empty($end_date)) {
			return '';
		}

		$section_id = 'tagPromoSnapshotStrip_' . wp_rand(1000, 9999);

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

				--tag-section-bg: var(--tg-color-primary);
				--tag-section-bg-soft: var(--tg-color-dark-soft);

				position: relative;
				width: 100%;
				padding-top: 140px;
				padding-bottom: 140px;
				background:
					radial-gradient(
						circle at 12% 12%,
						color-mix(in srgb, var(--tag-brand-current-accent) 16%, transparent) 0%,
						transparent 32%
					),
					linear-gradient(
						135deg,
						var(--tag-section-bg) 0%,
						var(--tag-section-bg-soft) 100%
					);
				color: var(--tg-color-secondary);
				overflow: hidden;
				border-bottom: 4px solid var(--tag-brand-current-accent);
			}

			#<?php echo esc_attr($section_id); ?>,
			#<?php echo esc_attr($section_id); ?> * {
				box-sizing: border-box;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripInner {
				position: relative;
				z-index: 2;
				width: 100%;
				max-width: var(--tg-container-max);
				margin-left: auto;
				margin-right: auto;
				padding-left: var(--tg-page-margin);
				padding-right: var(--tg-page-margin);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripCard {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(0, 1fr));
				align-items: stretch;
				width: 100%;
				border-radius: var(--tg-radius-lg);
				background: var(--tg-color-secondary);
				color: var(--tg-color-primary);
				border: 1px solid var(--tg-color-border);
				box-shadow: var(--tg-shadow-soft);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem {
				position: relative;
				min-width: 0;
				min-height: 92px;
				display: flex;
				align-items: center;
				gap: var(--tg-space-3);
				padding: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem + .tagPromoSnapshotStripItem {
				border-left: 1px solid var(--tg-color-border);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripLogo {
				justify-content: center;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripLogoImage {
				display: block;
				width: auto;
				max-width: 190px;
				max-height: 64px;
				height: auto;
				object-fit: contain;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripLogoFallback {
				display: block;
				color: var(--tg-color-primary);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripIcon {
				flex: 0 0 auto;
				width: 42px;
				height: 42px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				color: var(--tag-campaign-current-accent);
				background: color-mix(in srgb, var(--tag-campaign-current-accent) 14%, var(--tg-color-white));
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripText {
				min-width: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripLabel {
				display: block;
				margin-bottom: var(--tg-space-1);
				color: color-mix(in srgb, var(--tg-color-primary) 68%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripValue {
				display: block;
				color: var(--tg-color-primary);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripAction {
				justify-content: center;
				padding-right: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripAction .tgAnimatedButton,
			#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripAction a.tgAnimatedButton {
				white-space: nowrap;
				min-width: 148px;
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripCard {
					grid-template-columns: repeat(3, minmax(0, 1fr));
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripAction {
					justify-content: flex-start;
					padding-right: var(--tg-space-4);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem:nth-child(4) {
					border-left: 0;
					border-top: 1px solid var(--tg-color-border);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem:nth-child(5),
				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem:nth-child(6) {
					border-top: 1px solid var(--tg-color-border);
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> {
					padding-top: var(--tg-section-padding-lg);
					padding-bottom: var(--tg-section-padding-lg);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripCard {
					grid-template-columns: 1fr;
					border-radius: var(--tg-radius-md);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem {
					min-height: auto;
					padding: var(--tg-space-4);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem + .tagPromoSnapshotStripItem,
				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem:nth-child(4),
				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem:nth-child(5),
				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripItem:nth-child(6) {
					border-left: 0;
					border-top: 1px solid var(--tg-color-border);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripLogo {
					justify-content: flex-start;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripAction .tgAnimatedButton,
				#<?php echo esc_attr($section_id); ?> .tagPromoSnapshotStripAction a.tgAnimatedButton {
					width: 100%;
				}
			}
		
			#<?php echo esc_attr($section_id); ?> .tgModuleShape {
				position: absolute;
				left: 0;
				width: 100%;
				line-height: 0;
				overflow: hidden;
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgModuleShapeTop {
				top: 0;
				z-index: 4;
				margin: 0;
				padding: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgModuleShapeTop svg {
				display: block;
				position: relative;
				left: 50%;
				width: calc(100% + 1.3px);
				height: clamp(48px, 6vw, 96px);
				transform: translateX(-50%);
			}

			#<?php echo esc_attr($section_id); ?> .tgModuleShapeTop .tgModuleShapeFill {
				fill: var(--tag-campaign-current-accent);
			}
		
		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tagPromoSnapshotStrip tgReveal">
			<div class="tgModuleShape tgModuleShapeTop" aria-hidden="true">
				<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
					<path class="tgModuleShapeFill" d="M0,0H1000V92C760,66 240,66 0,92Z"></path>
				</svg>
			</div>

			<div class="tagPromoSnapshotStripInner tgRevealKicker">

				<div class="tagPromoSnapshotStripCard">

					<div class="tagPromoSnapshotStripItem tagPromoSnapshotStripLogo">
						<?php if (!empty($logo_html)) : ?>
							<?php echo wp_kses_post($logo_html); ?>
						<?php else : ?>
							<span class="tagPromoSnapshotStripLogoFallback tgTypeComponentHeading">
								<?php echo esc_html($title); ?>
							</span>
						<?php endif; ?>
					</div>

					<?php if (!empty($offer_label)) : ?>
						<div class="tagPromoSnapshotStripItem">
							<span class="tagPromoSnapshotStripIcon">
								<span class="tgMaterialIcon" aria-hidden="true">local_offer</span>
							</span>

							<span class="tagPromoSnapshotStripText">
								<span class="tagPromoSnapshotStripLabel tgTypeLabel">Offer</span>
								<span class="tagPromoSnapshotStripValue tgTypeComponentHeading"><?php echo esc_html($offer_label); ?></span>
							</span>
						</div>
					<?php endif; ?>

					<?php if (!empty($price_label)) : ?>
						<div class="tagPromoSnapshotStripItem">
							<span class="tagPromoSnapshotStripIcon">
								<span class="tgMaterialIcon" aria-hidden="true">payments</span>
							</span>

							<span class="tagPromoSnapshotStripText">
								<span class="tagPromoSnapshotStripLabel tgTypeLabel">Price</span>
								<span class="tagPromoSnapshotStripValue tgTypeComponentHeading"><?php echo esc_html($price_label); ?></span>
							</span>
						</div>
					<?php endif; ?>

					<?php if (!empty($start_date)) : ?>
						<div class="tagPromoSnapshotStripItem">
							<span class="tagPromoSnapshotStripIcon">
								<span class="tgMaterialIcon" aria-hidden="true">event_available</span>
							</span>

							<span class="tagPromoSnapshotStripText">
								<span class="tagPromoSnapshotStripLabel tgTypeLabel"><?php echo esc_html($atts['start_label']); ?></span>
								<span class="tagPromoSnapshotStripValue tgTypeComponentHeading"><?php echo esc_html($start_date); ?></span>
							</span>
						</div>
					<?php endif; ?>

					<?php if (!empty($end_date)) : ?>
						<div class="tagPromoSnapshotStripItem">
							<span class="tagPromoSnapshotStripIcon">
								<span class="tgMaterialIcon" aria-hidden="true">event_busy</span>
							</span>

							<span class="tagPromoSnapshotStripText">
								<span class="tagPromoSnapshotStripLabel tgTypeLabel"><?php echo esc_html($atts['end_label']); ?></span>
								<span class="tagPromoSnapshotStripValue tgTypeComponentHeading"><?php echo esc_html($end_date); ?></span>
							</span>
						</div>
					<?php endif; ?>

					<?php if (!empty($button_text)) : ?>
						<div class="tagPromoSnapshotStripItem tagPromoSnapshotStripAction">
							<a class="tgAnimatedButton" href="<?php echo esc_url($target); ?>">
								<span><?php echo esc_html($button_text); ?></span>
							</a>
						</div>
					<?php endif; ?>

				</div>

			</div>
		</section>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tag_promotion_snapshot_strip', 'tag_promo_snapshot_strip_v1_shortcode');
