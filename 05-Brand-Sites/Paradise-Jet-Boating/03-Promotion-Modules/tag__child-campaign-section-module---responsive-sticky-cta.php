<?php

/**
 * TAG Campaign Section Module - Responsive Sticky CTA
 */
/**
 * TAG Promotions - Responsive Sticky CTA V1
 * Shortcode: [tag_promotion_mobile_cta]
 *
 * Responsive sticky top CTA:
 * Logo override | Book Now
 *
 * Shows on responsive devices.
 * Hides when booking module / selected sections are in view.
 * Does not use CTA URL meta. Button target is passed through shortcode.
 *
 * Pulls from TAG Promotion CPT:
 * - _tag_promo_logo_override
 * - _tag_promo_brands_included
 * - _tag_promo_campaign_colour
 * - _tag_promo_campaign_theme
 * - _tag_promo_offer_label
 *
 * Usage:
 * [tag_promotion_mobile_cta]
 * [tag_promotion_mobile_cta id="123"]
 * [tag_promotion_mobile_cta slug="schoolies-special"]
 * [tag_promotion_mobile_cta target="#tagPromoCampaignBooking"]
 * [tag_promotion_mobile_cta target="#tagPromoCampaignBooking" hide_selectors="#tagPromoCampaignBooking,.tagPromoSnapshotStrip"]
 */

if (!defined('ABSPATH')) {
	exit;
}

/* =========================================================
   Helpers
========================================================= */

if (!function_exists('tag_promo_mobile_cta_v1_resolve_post_id')) {
	function tag_promo_mobile_cta_v1_resolve_post_id($atts) {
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

if (!function_exists('tag_promo_mobile_cta_v1_meta')) {
	function tag_promo_mobile_cta_v1_meta($post_id, $key, $fallback = '') {
		$value = get_post_meta($post_id, $key, true);

		if ($value === '' || $value === null) {
			return $fallback;
		}

		return $value;
	}
}

if (!function_exists('tag_promo_mobile_cta_v1_image_url')) {
	function tag_promo_mobile_cta_v1_image_url($image_id, $size = 'medium') {
		$image_id = absint($image_id);

		if (!$image_id) {
			return '';
		}

		$url = wp_get_attachment_image_url($image_id, $size);

		return $url ? $url : '';
	}
}

if (!function_exists('tag_promo_mobile_cta_v1_get_brand_key')) {
	function tag_promo_mobile_cta_v1_get_brand_key($post_id) {
		$brands = tag_promo_mobile_cta_v1_meta($post_id, '_tag_promo_brands_included', []);

		if (is_array($brands) && !empty($brands)) {
			return (string) $brands[0];
		}

		return '';
	}
}

if (!function_exists('tag_promo_mobile_cta_v1_get_brand_colours')) {
	function tag_promo_mobile_cta_v1_get_brand_colours($post_id) {
		$brand = tag_promo_mobile_cta_v1_get_brand_key($post_id);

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

if (!function_exists('tag_promo_mobile_cta_v1_anchor_url')) {
	function tag_promo_mobile_cta_v1_anchor_url($target) {
		$target = trim(sanitize_text_field((string) $target));

		if ($target === '') {
			return '#tagPromoCampaignBooking';
		}

		if (strpos($target, '#') !== 0) {
			$target = '#' . ltrim($target, '#');
		}

		return $target;
	}
}

if (!function_exists('tag_promo_mobile_cta_v1_selector_list')) {
	function tag_promo_mobile_cta_v1_selector_list($selectors) {
		$selectors = explode(',', (string) $selectors);
		$output    = [];

		foreach ($selectors as $selector) {
			$selector = trim($selector);

			if ($selector === '') {
				continue;
			}

			$output[] = sanitize_text_field($selector);
		}

		return implode(',', $output);
	}
}

/* =========================================================
   Shortcode
========================================================= */

remove_shortcode('tag_promotion_mobile_cta');

if (!function_exists('tag_promo_mobile_cta_v1_shortcode')) {
	function tag_promo_mobile_cta_v1_shortcode($atts) {
		$atts = shortcode_atts([
			'id'             => '',
			'slug'           => '',
			'target'         => '#tagPromoCampaignBooking',
			'button_text'    => 'Book Now',
			'hide_selectors' => '#tagPromoCampaignBooking,.tagPromoSnapshotStrip',
			'breakpoint'     => '1024',
		], $atts, 'tag_promotion_mobile_cta');

		$post_id = tag_promo_mobile_cta_v1_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title       = get_the_title($post_id);
		$theme       = tag_promo_mobile_cta_v1_meta($post_id, '_tag_promo_campaign_theme');
		$offer_label = tag_promo_mobile_cta_v1_meta($post_id, '_tag_promo_offer_label');

		$logo_id  = tag_promo_mobile_cta_v1_meta($post_id, '_tag_promo_logo_override');
		$logo_url = tag_promo_mobile_cta_v1_image_url($logo_id, 'medium');

		$target         = tag_promo_mobile_cta_v1_anchor_url($atts['target']);
		$button_text    = trim((string) $atts['button_text']);
		$hide_selectors = tag_promo_mobile_cta_v1_selector_list($atts['hide_selectors']);
		$breakpoint     = absint($atts['breakpoint']);

		if (!$breakpoint) {
			$breakpoint = 1024;
		}

		$campaign_colour_raw = tag_promo_mobile_cta_v1_meta($post_id, '_tag_promo_campaign_colour');
		$campaign_colour     = sanitize_hex_color($campaign_colour_raw);

		if (in_array(strtolower((string) $campaign_colour), ['#000', '#000000'], true)) {
			$campaign_colour = '';
		}

		$brand_colours = tag_promo_mobile_cta_v1_get_brand_colours($post_id);
		$brand_accent  = $brand_colours['accent'];
		$brand_text    = $brand_colours['text'];

		$is_schoolies = false;
		$schoolies_check = sanitize_title($title . ' ' . $theme . ' ' . $offer_label);

		if (strpos($schoolies_check, 'schoolies') !== false) {
			$is_schoolies = true;
		}

		$campaign_accent = $campaign_colour ? $campaign_colour : ($is_schoolies ? '#DA3177' : $brand_accent);

		if (empty($logo_url) && empty($button_text)) {
			return '';
		}

		$section_id = 'tagPromoMobileCta_' . wp_rand(1000, 9999);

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

				display: none;
			}

			#<?php echo esc_attr($section_id); ?>,
			#<?php echo esc_attr($section_id); ?> * {
				box-sizing: border-box;
			}

			@media (min-width: 0px) {
				#<?php echo esc_attr($section_id); ?> {
					position: fixed;
					top: 0;
					left: 0;
					right: 0;
					z-index: 9999;
					display: block;
					width: 100%;
					padding: var(--tg-space-2) var(--tg-page-margin);
					background: color-mix(in srgb, var(--tg-color-primary) 92%, transparent);
					box-shadow: var(--tg-shadow-dark);
					backdrop-filter: blur(18px);
					-webkit-backdrop-filter: blur(18px);
					transform: translate3d(0, 0, 0);
					opacity: 1;
					visibility: visible;
					pointer-events: auto;
					will-change: transform, opacity;
					transition:
						transform var(--tg-transition-medium, 320ms ease),
						opacity var(--tg-transition-medium, 320ms ease),
						visibility 0s linear 0s;
				}

				#<?php echo esc_attr($section_id); ?>.is-hidden {
					transform: translate3d(0, -120%, 0);
					opacity: 0;
					visibility: hidden;
					pointer-events: none;
					transition:
						transform var(--tg-transition-medium, 320ms ease),
						opacity var(--tg-transition-medium, 320ms ease),
						visibility 0s linear var(--tg-transition-medium, 320ms);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaInner {
					width: 100%;
					max-width: var(--tg-container-max);
					margin-left: auto;
					margin-right: auto;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaBar {
					display: grid;
					grid-template-columns: minmax(0, 1fr) auto;
					align-items: center;
					gap: var(--tg-space-3);
					width: 100%;
					min-height: 62px;
					border-radius: var(--tg-radius-pill);
					background: transparent;
					box-shadow: var(--tg-shadow-soft);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaLogo {
					min-width: 0;
					display: flex;
					align-items: center;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaLogo img {
					display: block;
					width: auto;
					max-width: min(190px, 44vw);
					max-height: 42px;
					height: auto;
					object-fit: contain;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaLogoFallback {
					display: block;
					color: var(--tg-color-primary);
					white-space: nowrap;
					overflow: hidden;
					text-overflow: ellipsis;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaAction {
					display: flex;
					align-items: center;
					justify-content: flex-end;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaAction .tgAnimatedButton,
				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaAction a.tgAnimatedButton {
					min-width: 132px;
					white-space: nowrap;
				}
			}
		
			@media (min-width: 0px) {
				#<?php echo esc_attr($section_id); ?> {
					top: auto;
					bottom: 0;
					padding-top: var(--tg-space-3);
					padding-bottom: var(--tg-space-3);
				}

				#<?php echo esc_attr($section_id); ?>.is-hidden {
					transform: translate3d(0, 120%, 0);
				}
			}

			@media (max-width: 420px) {
				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaBar {
					border-radius: var(--tg-radius-lg);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaAction .tgAnimatedButton,
				#<?php echo esc_attr($section_id); ?> .tagPromoMobileCtaAction a.tgAnimatedButton {
					min-width: 118px;
					padding-left: var(--tg-space-3);
					padding-right: var(--tg-space-3);
				}
			}
		</style>

		<div
			id="<?php echo esc_attr($section_id); ?>"
			class="tagPromoMobileCta is-hidden"
			data-hide-selectors="<?php echo esc_attr($hide_selectors); ?>"
		>
			<div class="tagPromoMobileCtaInner">
				<div class="tagPromoMobileCtaBar">

					<div class="tagPromoMobileCtaLogo">
						<?php if (!empty($logo_url)) : ?>
							<img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($title); ?>">
						<?php else : ?>
							<span class="tagPromoMobileCtaLogoFallback tgTypeComponentHeading">
								<?php echo esc_html($title); ?>
							</span>
						<?php endif; ?>
					</div>

					<?php if (!empty($button_text)) : ?>
						<div class="tagPromoMobileCtaAction">
							<a class="tgAnimatedButton" href="<?php echo esc_url($target); ?>">
								<span><?php echo esc_html($button_text); ?></span>
							</a>
						</div>
					<?php endif; ?>

				</div>
			</div>
		</div>

		<script>
			(function() {
				var bar = document.getElementById('<?php echo esc_js($section_id); ?>');

				if (!bar) {
					return;
				}

				var selectors = bar.getAttribute('data-hide-selectors') || '';
				var targets = [];

				selectors.split(',').forEach(function(selector) {
					selector = selector.trim();

					if (!selector) {
						return;
					}

					document.querySelectorAll(selector).forEach(function(element) {
						targets.push(element);
					});
				});

				function isResponsive() {
					return true;
				}

				function isTargetInView(element) {
					var rect = element.getBoundingClientRect();
					var viewportHeight = window.innerHeight || document.documentElement.clientHeight;

					return rect.top < viewportHeight && rect.bottom > 0;
				}

				function updateBar() {
					if (!isResponsive()) {
						bar.classList.add('is-hidden');
						return;
					}

					var shouldHide = false;

					targets.forEach(function(element) {
						if (isTargetInView(element)) {
							shouldHide = true;
						}
					});

					if (shouldHide) {
						bar.classList.add('is-hidden');
					} else {
						bar.classList.remove('is-hidden');
					}
				}

				window.requestAnimationFrame(function() {
					window.requestAnimationFrame(function() {
						updateBar();
					});
				});

				window.addEventListener('scroll', updateBar, { passive: true });
				window.addEventListener('resize', updateBar);
				window.addEventListener('load', updateBar);
			})();
		</script>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tag_promotion_mobile_cta', 'tag_promo_mobile_cta_v1_shortcode');
