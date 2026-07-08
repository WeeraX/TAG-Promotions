<?php

/**
 * TAG Campaign Section Module - Booking CTA
 */
/**
 * TAG Promotions - Campaign Booking CTA Section V2
 * Shortcode: [tag_promotion_campaign_booking]
 *
 * Use after:
 * [tag_promotion_campaign_gallery]
 *
 * Pulls from TAG Promotion CPT:
 * - _tag_promo_campaign_headline
 * - _tag_promo_campaign_intro
 * - _tag_promo_campaign_theme
 * - _tag_promo_offer_label
 * - _tag_promo_price_display
 * - _tag_promo_promo_code
 * - _tag_promo_offer_terms_short
 * - _tag_promo_terms_conditions
 * - _tag_promo_cancellation_policy
 * - _tag_promo_schoolies_id_required
 * - _tag_promo_meeting_pickup
 * - _tag_promo_travel_start_date
 * - _tag_promo_travel_end_date
 * - _tag_promo_main_cta_text
 * - _tag_promo_main_cta_url
 * - _tag_promo_main_cta_target
 * - _tag_promo_secondary_cta_text
 * - _tag_promo_secondary_cta_url
 * - _tag_promo_secondary_cta_target
 * - _tag_promo_booking_system
 * - _tag_promo_rezdy_account
 * - _tag_promo_rezdy_product_code
 * - _tag_promo_rezdy_product_code_alt
 * - _tag_promo_brands_included
 * - _tag_promo_campaign_colour
 *
 * Usage:
 * [tag_promotion_campaign_booking]
 * [tag_promotion_campaign_booking id="123"]
 * [tag_promotion_campaign_booking slug="schoolies-special"]
 * [tag_promotion_campaign_booking heading="Ready to Book?"]
 * [tag_promotion_campaign_booking label="Book Direct"]
 */

if (!defined('ABSPATH')) {
	exit;
}

/* =========================================================
   Helpers
========================================================= */

if (!function_exists('tag_promo_campaign_booking_v2_resolve_post_id')) {
	function tag_promo_campaign_booking_v2_resolve_post_id($atts) {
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

if (!function_exists('tag_promo_campaign_booking_v2_meta')) {
	function tag_promo_campaign_booking_v2_meta($post_id, $key, $fallback = '') {
		$value = get_post_meta($post_id, $key, true);

		if ($value === '' || $value === null) {
			return $fallback;
		}

		return $value;
	}
}

if (!function_exists('tag_promo_campaign_booking_v2_get_brand_key')) {
	function tag_promo_campaign_booking_v2_get_brand_key($post_id) {
		$brands = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_brands_included', []);

		if (is_array($brands) && !empty($brands)) {
			return (string) $brands[0];
		}

		return '';
	}
}

if (!function_exists('tag_promo_campaign_booking_v2_get_brand_colours')) {
	function tag_promo_campaign_booking_v2_get_brand_colours($post_id) {
		$brand = tag_promo_campaign_booking_v2_get_brand_key($post_id);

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

if (!function_exists('tag_promo_campaign_booking_v2_target_attr')) {
	function tag_promo_campaign_booking_v2_target_attr($enabled) {
		return !empty($enabled) && $enabled === '1' ? ' target="_blank" rel="noopener"' : '';
	}
}

if (!function_exists('tag_promo_campaign_booking_v2_date_range')) {
	function tag_promo_campaign_booking_v2_date_range($start, $end) {
		$start = trim((string) $start);
		$end   = trim((string) $end);

		if (empty($start) && empty($end)) {
			return '';
		}

		$start_label = '';
		$end_label   = '';

		if (!empty($start)) {
			$start_label = date_i18n('j M Y', strtotime($start));
		}

		if (!empty($end)) {
			$end_label = date_i18n('j M Y', strtotime($end));
		}

		if (!empty($start_label) && !empty($end_label)) {
			return $start_label . ' - ' . $end_label;
		}

		return $start_label ? $start_label : $end_label;
	}
}

if (!function_exists('tag_promo_campaign_booking_v2_calendar_widget')) {
	function tag_promo_campaign_booking_v2_calendar_widget($account, $product_code, $product_code_alt = '') {
		$account          = preg_replace('~[^a-z0-9\-]~i', '', (string) $account);
		$product_code     = trim((string) $product_code);
		$product_code_alt = trim((string) $product_code_alt);

		if (empty($account) || empty($product_code)) {
			return '';
		}

		if (function_exists('ride_enqueue_rezdy_js')) {
			ride_enqueue_rezdy_js($account);
		}

		$primary_src = sprintf(
			'https://%s.rezdy.com/calendarWidget/%s?iframe=true',
			rawurlencode($account),
			rawurlencode($product_code)
		);

		$alt_src = '';

		if (!empty($product_code_alt) && $product_code_alt !== $product_code) {
			$alt_src = sprintf(
				'https://%s.rezdy.com/calendarWidget/%s?iframe=true',
				rawurlencode($account),
				rawurlencode($product_code_alt)
			);
		}

		ob_start();
		?>

		<div class="tagPromoRezdyCalendar" data-tag-promo-rezdy-calendar>

			<?php if (!empty($alt_src)) : ?>
				<div class="tagPromoRezdyCalendarTabs" role="tablist" aria-label="Booking options">
					<button type="button" class="tagPromoRezdyCalendarTab is-active" data-calendar-tab="primary">
						Single
					</button>

					<button type="button" class="tagPromoRezdyCalendarTab" data-calendar-tab="alt">
						Double
					</button>
				</div>
			<?php endif; ?>

			<div class="tagPromoRezdyCalendarPanels">

				<div class="tagPromoRezdyCalendarPanel is-active" data-calendar-panel="primary">
					<iframe
						loading="lazy"
						width="100%"
						height="600"
						frameborder="0"
						class="rezdy tagPromoRezdyCalendarIframe"
						src="<?php echo esc_url($primary_src); ?>"
					></iframe>
				</div>

				<?php if (!empty($alt_src)) : ?>
					<div class="tagPromoRezdyCalendarPanel" data-calendar-panel="alt">
						<iframe
							loading="lazy"
							width="100%"
							height="600"
							frameborder="0"
							class="rezdy tagPromoRezdyCalendarIframe"
							src="<?php echo esc_url($alt_src); ?>"
						></iframe>
					</div>
				<?php endif; ?>

			</div>

		</div>

		<script>
			(function () {
				var calendars = document.querySelectorAll('[data-tag-promo-rezdy-calendar]');

				calendars.forEach(function (calendar) {
					var tabs = calendar.querySelectorAll('.tagPromoRezdyCalendarTab');
					var panels = calendar.querySelectorAll('.tagPromoRezdyCalendarPanel');

					tabs.forEach(function (tab) {
						tab.addEventListener('click', function () {
							var target = tab.getAttribute('data-calendar-tab');

							tabs.forEach(function (item) {
								item.classList.toggle('is-active', item === tab);
							});

							panels.forEach(function (panel) {
								panel.classList.toggle('is-active', panel.getAttribute('data-calendar-panel') === target);
							});
						});
					});
				});
			})();
		</script>

		<?php
		return ob_get_clean();
	}
}

/* =========================================================
   Shortcode
========================================================= */

remove_shortcode('tag_promotion_campaign_booking');

if (!function_exists('tag_promo_campaign_booking_v2_shortcode')) {
	function tag_promo_campaign_booking_v2_shortcode($atts) {
		$atts = shortcode_atts([
			'id'      => '',
			'slug'    => '',
			'label'   => 'Book Direct',
			'heading' => 'Ready to Lock It In?',
			'intro'   => '',
		], $atts, 'tag_promotion_campaign_booking');

		$post_id = tag_promo_campaign_booking_v2_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title = get_the_title($post_id);

		$headline       = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_campaign_headline', $title);
		$campaign_intro = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_campaign_intro');
		$theme          = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_campaign_theme');
		$offer_label    = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_offer_label');

		$price_display            = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_price_display');
		$promo_code               = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_promo_code');
		$short_terms              = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_offer_terms_short');
		$full_terms               = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_terms_conditions');
		$cancellation_policy      = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_cancellation_policy');
		$schoolies_id_required    = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_schoolies_id_required') === '1';
		$meeting_pickup           = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_meeting_pickup');

		$travel_start = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_travel_start_date');
		$travel_end   = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_travel_end_date');
		$travel_range = tag_promo_campaign_booking_v2_date_range($travel_start, $travel_end);

		$main_cta_text = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_main_cta_text', 'Book Now');
		$main_cta_url  = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_main_cta_url');
		$main_cta_new  = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_main_cta_target', '0');

		$secondary_cta_text = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_secondary_cta_text');
		$secondary_cta_url  = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_secondary_cta_url');
		$secondary_cta_new  = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_secondary_cta_target', '0');

		$booking_system = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_booking_system', 'rezdy');
		$rezdy_account  = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_rezdy_account', 'paradisewaterbikes');
		$rezdy_code     = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_rezdy_product_code');
		$rezdy_code_alt = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_rezdy_product_code_alt');

		$booking_widget = '';

		if ($booking_system === 'rezdy') {
			$booking_widget = tag_promo_campaign_booking_v2_calendar_widget($rezdy_account, $rezdy_code, $rezdy_code_alt);
		}

		$campaign_colour_raw = tag_promo_campaign_booking_v2_meta($post_id, '_tag_promo_campaign_colour');
		$campaign_colour     = sanitize_hex_color($campaign_colour_raw);

		if (in_array(strtolower((string) $campaign_colour), ['#000', '#000000'], true)) {
			$campaign_colour = '';
		}

		$brand_colours = tag_promo_campaign_booking_v2_get_brand_colours($post_id);
		$brand_accent  = $brand_colours['accent'];
		$brand_text    = $brand_colours['text'];

		$is_schoolies = false;
		$schoolies_check = sanitize_title($title . ' ' . $headline . ' ' . $theme . ' ' . $offer_label);

		if (strpos($schoolies_check, 'schoolies') !== false) {
			$is_schoolies = true;
		}

		$campaign_accent = $campaign_colour ? $campaign_colour : ($is_schoolies ? '#DA3177' : $brand_accent);

		$label   = trim((string) $atts['label']);
		$heading = trim((string) $atts['heading']);
		$intro   = trim((string) $atts['intro']);

		if (empty($intro)) {
			$intro = $campaign_intro;
		}

		if (empty($heading)) {
			$heading = 'Ready to Lock It In?';
		}

		if (empty($label) && !empty($offer_label)) {
			$label = $offer_label;
		}

		if (
			empty($price_display) &&
			empty($promo_code) &&
			empty($short_terms) &&
			empty($full_terms) &&
			empty($cancellation_policy) &&
			!$schoolies_id_required &&
			empty($meeting_pickup) &&
			empty($travel_range) &&
			empty($main_cta_url) &&
			empty($secondary_cta_url) &&
			empty($booking_widget)
		) {
			return '';
		}

		$section_id = 'tagPromoCampaignBooking_' . wp_rand(1000, 9999);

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

				--tag-button-hover-bg: var(--tg-color-white);
				--tag-button-hover-text: var(--tag-brand-current-accent);
				--tag-button-hover-border: var(--tag-brand-current-accent);

				--tag-pill-bg: var(--tag-campaign-current-accent);
				--tag-pill-text: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				--tag-pill-border: var(--tag-campaign-current-accent);

				position: relative;
				width: 100%;
				padding-top: var(--tg-section-padding-md);
				padding-bottom: var(--tg-section-padding-md);
				color: var(--tg-color-primary);
				overflow: clip;
				background-color: transparent;
				background-image: linear-gradient(
					360deg,
					var(--tag-campaign-current-accent) 0%,
					var(--tg-color-secondary) 40%
				);
			}

			#<?php echo esc_attr($section_id); ?>,
			#<?php echo esc_attr($section_id); ?> * {
				box-sizing: border-box;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingInner {
				width: 100%;
				max-width: var(--tg-container-max);
				margin-left: auto;
				margin-right: auto;
				padding-left: var(--tg-page-margin);
				padding-right: var(--tg-page-margin);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingGrid {
				display: grid;
				grid-template-columns: minmax(0, 0.92fr) minmax(360px, 0.58fr);
				gap: clamp(var(--tg-space-5), 6vw, var(--tg-space-7));
				align-items: start;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingPanel {
				position: sticky;
				top: calc(var(--tg-header-height, 96px) + var(--tg-space-4));
				align-self: start;
				height: fit-content;
				display: flex;
				flex-direction: column;
				gap: var(--tg-space-4);
				padding: var(--tg-space-5);
				border-radius: var(--tg-radius-lg);
				background:
					radial-gradient(circle at 85% 0%, color-mix(in srgb, var(--tag-campaign-current-accent) 22%, transparent), transparent 42%),
					var(--tg-color-primary);
				color: var(--tg-color-secondary);
				box-shadow: var(--tg-shadow-dark);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingPanelTop {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingPanelIcon {
				width: 54px;
				height: 54px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				flex: 0 0 auto;
				background: var(--tag-campaign-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				border: 1px solid rgba(255, 255, 255, 0.84);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingPrice {
				display: inline-flex;
				width: fit-content;
				margin: 0;
				background: var(--tag-campaign-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				padding: var(--tg-space-1) var(--tg-space-2);
				border-radius: var(--tg-radius-xs);
				text-transform: uppercase;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingRows {
				display: grid;
				gap: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingRow {
				display: grid;
				gap: var(--tg-space-1);
				padding-top: var(--tg-space-3);
				border-top: 1px solid rgba(255, 255, 255, 0.16);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingRow:first-child {
				padding-top: 0;
				border-top: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingRowLabel {
				color: rgba(255, 255, 255, 0.68);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingRowValue {
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingRowValue p {
				margin-top: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingRowValue p:last-child {
				margin-bottom: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingCode {
				display: inline-flex;
				width: fit-content;
				background: rgba(255, 255, 255, 0.08);
				color: var(--tag-campaign-current-accent);
				border: 1px solid var(--tag-campaign-current-accent);
				border-radius: var(--tg-radius-sm);
				padding: var(--tg-space-2) var(--tg-space-3);
			}
		
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingNotice {
				display: grid;
				grid-template-columns: auto minmax(0, 1fr);
				align-items: start;
				gap: var(--tg-space-2);
				margin-top: var(--tg-space-3);
				padding: var(--tg-space-3);
				border-radius: var(--tg-radius-sm);
				background: rgba(255, 255, 255, 0.08);
				border: 1px solid color-mix(in srgb, var(--tag-campaign-current-accent) 76%, transparent);
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingNotice .tgMaterialIcon {
				font-size: 20px;
				line-height: 1;
				color: var(--tag-campaign-current-accent);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingNoticeText {
				color: var(--tg-color-secondary);
			}
		
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingTermsList {
				position: relative;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingTermsList.is-collapsed li:nth-child(n+6) {
				display: none;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingTermsToggle {
				display: none;
				width: fit-content;
				margin-top: var(--tg-space-3);
				padding: 0;
				border: 0;
				background: transparent;
				color: var(--tag-campaign-current-accent);
				cursor: pointer;
				text-decoration: underline;
				text-underline-offset: 4px;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingTermsList.has-read-toggle .tagPromoCampaignBookingTermsToggle {
				display: inline-flex;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingContent {
				position: relative;
				padding: var(--tg-space-6);
				border-radius: var(--tg-radius-lg);
				background:
					radial-gradient(circle at 0% 0%, color-mix(in srgb, var(--tag-campaign-current-accent) 12%, transparent), transparent 42%),
					var(--tg-color-white);
				border: 1px solid var(--tg-color-border);
				box-shadow: var(--tg-shadow-soft);
				max-height: fit-content;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingLabel {
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingTitle {
				margin: 0;
				color: var(--tg-color-primary);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingIntro {
				margin-top: var(--tg-space-4);
				color: var(--tg-color-body);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingIntro p {
				margin-top: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingIntro p:last-child {
				margin-bottom: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingCalendar {
				margin-top: var(--tg-space-5);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingCalendar .ride-booking-ui {
				width: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingCalendar .ride-booking-ui__tabs {
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingCalendar .ride-booking-ui__tab.is-active {
				border-color: var(--tag-campaign-current-accent) !important;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingCalendar .rezdy-shell {
				border-color: var(--tag-campaign-current-accent);
				border-radius: var(--tg-radius-sm);
				min-height: 600px;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingActions {
				display: flex;
				flex-wrap: wrap;
				align-items: center;
				gap: var(--tg-space-3);
				margin-top: var(--tg-space-5);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingActions .tgAnimatedButton,
			#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingActions a.tgAnimatedButton {
				min-width: 168px;
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingGrid {
					grid-template-columns: 1fr;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingPanel {
					position: relative;
					top: auto;
					align-self: auto;
					height: auto;
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> {
					padding-top: var(--tg-section-padding-sm);
					padding-bottom: var(--tg-section-padding-sm);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingContent,
				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingPanel {
					padding: var(--tg-space-4);
					border-radius: var(--tg-radius-md);
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingActions {
					flex-direction: column;
					align-items: stretch;
				}

				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingActions .tgAnimatedButton,
				#<?php echo esc_attr($section_id); ?> .tagPromoCampaignBookingActions a.tgAnimatedButton {
					width: 100%;
				}
			}
		
			#<?php echo esc_attr($section_id); ?> .tagPromoRezdyCalendar {
				width: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoRezdyCalendarTabs {
				display: inline-flex;
				gap: var(--tg-space-2);
				padding: var(--tg-space-1);
				margin-bottom: var(--tg-space-3);
				border: 1px solid var(--tg-color-border);
				border-radius: var(--tg-radius-pill);
				background: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoRezdyCalendarTab {
				border: 1px solid var(--tg-color-border) !important;
				background: var(--tg-color-white) !important;
				color: var(--tg-color-primary) !important;
				padding: var(--tg-space-2) var(--tg-space-4) !important;
				border-radius: var(--tg-radius-pill) !important;
				cursor: pointer;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoRezdyCalendarTab.is-active {
				border-color: var(--tag-campaign-current-accent) !important;
				background: var(--tag-campaign-current-accent) !important;
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary)) !important;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoRezdyCalendarPanel {
				display: none;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoRezdyCalendarPanel.is-active {
				display: block;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoRezdyCalendarIframe {
				display: block;
				width: 100%;
				min-height: 600px;
				border: 2px solid var(--tag-campaign-current-accent);
				border-radius: var(--tg-radius-sm);
				background: var(--tg-color-white);
			}
		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tagPromoCampaignBooking tgReveal">

			<div class="tagPromoCampaignBookingInner">

				<div class="tagPromoCampaignBookingGrid">

					<aside class="tagPromoCampaignBookingPanel tgRevealKicker">

						<div class="tagPromoCampaignBookingPanelTop">

							<?php if (!empty($price_display)) : ?>
								<div class="tagPromoCampaignBookingPrice tgTypeComponentHeading">
									<?php echo esc_html($price_display); ?>
								</div>
							<?php endif; ?>

							<div class="tagPromoCampaignBookingPanelIcon">
								<span class="tgMaterialIcon" aria-hidden="true">confirmation_number</span>
							</div>

						</div>

						<div class="tagPromoCampaignBookingRows">

							<?php if (!empty($promo_code)) : ?>
								<div class="tagPromoCampaignBookingRow">
									<span class="tagPromoCampaignBookingRowLabel tgTypeLabel">Promo Code</span>
									<span class="tagPromoCampaignBookingCode tgTypeComponentHeading"><?php echo esc_html($promo_code); ?></span>
								</div>
							<?php endif; ?>

							<?php if (!empty($travel_range)) : ?>
								<div class="tagPromoCampaignBookingRow">
									<span class="tagPromoCampaignBookingRowLabel tgTypeLabel">Travel Dates</span>
									<span class="tagPromoCampaignBookingRowValue tgTypeComponentParagraph"><?php echo esc_html($travel_range); ?></span>
								</div>
							<?php endif; ?>

							<?php if (!empty($meeting_pickup)) : ?>
								<div class="tagPromoCampaignBookingRow">
									<span class="tagPromoCampaignBookingRowLabel tgTypeLabel">Meeting / Pickup</span>
									<div class="tagPromoCampaignBookingRowValue tgTypeComponentParagraph">
										<?php echo wp_kses_post(wpautop($meeting_pickup)); ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if (!empty($short_terms) || $schoolies_id_required) : ?>
								<div class="tagPromoCampaignBookingRow">
									<span class="tagPromoCampaignBookingRowLabel tgTypeLabel">Offer Terms</span>
									<div class="tagPromoCampaignBookingRowValue tgTypeComponentParagraph">

										<?php if (!empty($short_terms)) : ?>
											<?php echo wp_kses_post(wpautop($short_terms)); ?>
										<?php endif; ?>

										<?php if ($schoolies_id_required) : ?>
											<div class="tagPromoCampaignBookingNotice">
												<span class="tgMaterialIcon" aria-hidden="true">badge</span>
												<span class="tagPromoCampaignBookingNoticeText">
													A valid Schoolies ID must be shown when redeeming this offer.
												</span>
											</div>
										<?php endif; ?>

									</div>
								</div>
							<?php endif; ?>

							<?php if (!empty($full_terms)) : ?>
								<div class="tagPromoCampaignBookingRow">
									<span class="tagPromoCampaignBookingRowLabel tgTypeLabel">Full Terms</span>

									<div class="tagPromoCampaignBookingRowValue tgTypeComponentParagraph">
										<div class="tagPromoCampaignBookingTermsList is-collapsed" data-tag-promo-terms-list>
											<div class="tagPromoCampaignBookingTermsContent">
												<?php echo wp_kses_post(wpautop($full_terms)); ?>
											</div>

											<button type="button" class="tagPromoCampaignBookingTermsToggle tgTypeLabel" data-tag-promo-terms-toggle>
												Read more
											</button>
										</div>
									</div>
								</div>
							<?php endif; ?>

							<?php if (!empty($cancellation_policy)) : ?>
								<div class="tagPromoCampaignBookingRow">
									<span class="tagPromoCampaignBookingRowLabel tgTypeLabel">Cancellation Terms</span>
									<div class="tagPromoCampaignBookingRowValue tgTypeComponentParagraph">
										<?php echo wp_kses_post(wpautop($cancellation_policy)); ?>
									</div>
								</div>
							<?php endif; ?>

						</div>

					</aside>

					<div id="tagPromoCampaignBooking" class="tagPromoCampaignBookingContent tgReveal">

						<?php if (!empty($label)) : ?>
							<div class="tagPromoCampaignBookingLabel tgRevealKicker">
								<span class="tgLabelPill tgTypeLabel">
									<?php echo esc_html($label); ?>
								</span>
							</div>
						<?php endif; ?>

						<h2 class="tagPromoCampaignBookingTitle tgTypeHeadingLg tgRevealTitle">
							<?php echo esc_html($heading); ?>
						</h2>

						<?php if (!empty($intro)) : ?>
							<div class="tagPromoCampaignBookingIntro tgTypeHeadingLgParagraph tgRevealText">
								<?php echo wp_kses_post(wpautop($intro)); ?>
							</div>
						<?php endif; ?>

						<?php if (!empty($booking_widget)) : ?>
							<div class="tagPromoCampaignBookingCalendar">
								<?php echo $booking_widget; ?>
							</div>
						<?php elseif (!empty($main_cta_url) || !empty($secondary_cta_url)) : ?>
							<div class="tagPromoCampaignBookingActions">

								<?php if (!empty($main_cta_text) && !empty($main_cta_url)) : ?>
									<a class="tgAnimatedButton" href="<?php echo esc_url($main_cta_url); ?>"<?php echo tag_promo_campaign_booking_v2_target_attr($main_cta_new); ?>>
										<span><?php echo esc_html($main_cta_text); ?></span>
									</a>
								<?php endif; ?>

								<?php if (!empty($secondary_cta_text) && !empty($secondary_cta_url)) : ?>
									<a class="tgAnimatedButton tgAnimatedButtonSecondary" href="<?php echo esc_url($secondary_cta_url); ?>"<?php echo tag_promo_campaign_booking_v2_target_attr($secondary_cta_new); ?>>
										<span><?php echo esc_html($secondary_cta_text); ?></span>
									</a>
								<?php endif; ?>

							</div>
						<?php endif; ?>

					</div>
				</div>
			</div>
		</section>
		<script>
			(function () {
				var section = document.getElementById('<?php echo esc_js($section_id); ?>');

				if (!section) {
					return;
				}

				var termsLists = section.querySelectorAll('[data-tag-promo-terms-list]');

				termsLists.forEach(function (termsList) {
					var items = termsList.querySelectorAll('li');
					var toggle = termsList.querySelector('[data-tag-promo-terms-toggle]');

					if (!toggle || items.length <= 5) {
						termsList.classList.remove('is-collapsed');
						return;
					}

					termsList.classList.add('has-read-toggle');

					toggle.addEventListener('click', function () {
						var isCollapsed = termsList.classList.toggle('is-collapsed');

						toggle.textContent = isCollapsed ? 'Read more' : 'Read less';
					});
				});
			})();
		</script>
		<?php
		return ob_get_clean();
	}
}

add_shortcode('tag_promotion_campaign_booking', 'tag_promo_campaign_booking_v2_shortcode');
