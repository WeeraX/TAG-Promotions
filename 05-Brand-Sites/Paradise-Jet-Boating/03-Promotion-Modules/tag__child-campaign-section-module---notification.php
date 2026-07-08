<?php

/**
 * TAG Campaign - Notification
 */
/**
 * TAG Promotions - Hardcoded Inactive Promotion Notice
 * Shortcode: [tag_promotion_inactive_notice]
 *
 * Scoped component build.
 * Uses the global TAG design system.
 * Uses global .tgAnimatedButton animation.
 *
 * Public behaviour:
 * - If promotion is active, this shortcode returns nothing.
 * - If promotion is inactive, it shows the notice and hides the other Elementor modules.
 *
 * Admin/editor behaviour:
 * - Full page remains visible.
 */

if (!defined('ABSPATH')) {
	exit;
}

/* =========================================================
   Helpers
========================================================= */

if (!function_exists('tag_promo_notification_resolve_post_id')) {
	function tag_promo_notification_resolve_post_id($atts) {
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

if (!function_exists('tag_promo_notification_meta')) {
	function tag_promo_notification_meta($post_id, $key, $fallback = '') {
		$value = get_post_meta($post_id, $key, true);

		if ($value === '' || $value === null) {
			return $fallback;
		}

		return $value;
	}
}

if (!function_exists('tag_promo_notification_user_can_preview')) {
	function tag_promo_notification_user_can_preview() {
		return current_user_can('edit_posts') || current_user_can('manage_options');
	}
}

if (!function_exists('tag_promo_notification_is_active')) {
	function tag_promo_notification_is_active($post_id) {
		$post_id = absint($post_id);

		if (!$post_id || get_post_type($post_id) !== 'tag_promotion') {
			return false;
		}

		$status = tag_promo_notification_meta($post_id, '_tag_promo_status', 'draft');

		if ($status !== 'live') {
			return false;
		}

		$today = current_time('Y-m-d');

		$display_start = tag_promo_notification_meta($post_id, '_tag_promo_display_start_date');

		if (!empty($display_start) && $today < $display_start) {
			return false;
		}

		$auto_hide = tag_promo_notification_meta($post_id, '_tag_promo_auto_hide_after_expiry', '1');

		if ($auto_hide === '1') {
			$display_end = tag_promo_notification_meta($post_id, '_tag_promo_display_end_date');

			if (!empty($display_end) && $today > $display_end) {
				return false;
			}
		}

		return true;
	}
}

if (!function_exists('tag_promo_notification_target_attr')) {
	function tag_promo_notification_target_attr($target) {
		$target = trim((string) $target);

		if ($target === '1' || $target === '_blank') {
			return ' target="_blank" rel="noopener"';
		}

		return '';
	}
}

if (!function_exists('tag_promo_notification_get_brand_key')) {
	function tag_promo_notification_get_brand_key($post_id) {
		$brands = tag_promo_notification_meta($post_id, '_tag_promo_brands_included', []);

		if (is_array($brands) && !empty($brands)) {
			return (string) $brands[0];
		}

		return '';
	}
}

if (!function_exists('tag_promo_notification_get_brand_colours')) {
	function tag_promo_notification_get_brand_colours($post_id) {
		$brand = tag_promo_notification_get_brand_key($post_id);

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

remove_shortcode('tag_promotion_inactive_notice');

add_shortcode('tag_promotion_inactive_notice', function ($atts) {
	$atts = shortcode_atts([
		'id'       => '',
		'slug'     => '',
		'home_url' => '/',
	], $atts, 'tag_promotion_inactive_notice');

	$post_id = tag_promo_notification_resolve_post_id($atts);

	if (!$post_id) {
		return '';
	}

	/*
	 * Admin/editor sees the page normally.
	 * Notification does not need to render for admins.
	 */
	if (tag_promo_notification_user_can_preview()) {
		return '';
	}

	/*
	 * If the promotion is live and inside its active display dates,
	 * do not output the notification and do not run the hide script.
	 */
	if (tag_promo_notification_is_active($post_id)) {
		return '';
	}

	$brand_colours = tag_promo_notification_get_brand_colours($post_id);

	$brand_accent = $brand_colours['accent'];
	$brand_text   = $brand_colours['text'];

	$contact_text   = tag_promo_notification_meta($post_id, '_tag_promo_secondary_cta_text', 'Contact Us');
	$contact_url    = tag_promo_notification_meta($post_id, '_tag_promo_secondary_cta_url', '/contact-us/');
	$contact_target = tag_promo_notification_meta($post_id, '_tag_promo_secondary_cta_target', '0');

	$section_id = 'tagPromoInactiveNotice_' . wp_rand(1000, 9999);

	ob_start();
	?>

	<style id="<?php echo esc_attr($section_id); ?>_styles">
		#<?php echo esc_attr($section_id); ?> {
			--tag-brand-current-accent: <?php echo esc_attr($brand_accent); ?>;
			--tag-brand-current-accent-text: <?php echo esc_attr($brand_text); ?>;

			--tg-brand-current-accent: var(--tag-brand-current-accent);
			--tg-brand-current-accent-text: var(--tag-brand-current-accent-text);

			--tag-button-bg: var(--tag-brand-current-accent);
			--tag-button-text: var(--tag-brand-current-accent-text);
			--tag-button-border: var(--tag-brand-current-accent);

			--tag-button-hover-bg: var(--tag-brand-current-accent-text);
			--tag-button-hover-text: var(--tag-brand-current-accent);
			--tag-button-hover-border: var(--tag-brand-current-accent);

			--tag-button-secondary-bg: transparent;
			--tag-button-secondary-text: #FFFFFF;
			--tag-button-secondary-border: rgba(255, 255, 255, 0.48);

			--tag-button-secondary-hover-bg: #FFFFFF;
			--tag-button-secondary-hover-text: var(--tag-brand-current-accent-text);
			--tag-button-secondary-hover-border: #FFFFFF;

			--tag-pill-bg: var(--tag-brand-current-accent);
			--tag-pill-text: var(--tag-brand-current-accent-text);
			--tag-pill-border: var(--tag-brand-current-accent);

			position: relative;
			width: 100%;
			min-height: 100svh;
			padding-top: var(--tg-section-padding-lg);
			padding-bottom: var(--tg-section-padding-lg);
			display: flex;
			flex-direction: row;
			align-items: center;
			background:
				radial-gradient(
					circle at 76% 24%,
					color-mix(in srgb, var(--tag-brand-current-accent) 22%, transparent),
					transparent 34%
				),
				linear-gradient(
					135deg,
					color-mix(in srgb, var(--tag-brand-current-accent) 7%, #1A1A1A),
					color-mix(in srgb, var(--tag-brand-current-accent) 14%, #333333)
				);
			color: #FFFFFF;
			overflow: hidden;
			isolation: isolate;
		}

		#<?php echo esc_attr($section_id); ?>,
		#<?php echo esc_attr($section_id); ?> * {
			box-sizing: border-box;
		}

		#<?php echo esc_attr($section_id); ?>::before {
			content: "";
			position: absolute;
			inset: 0;
			z-index: 0;
			background:
				linear-gradient(90deg, rgba(26, 26, 26, 0.99) 0%, rgba(26, 26, 26, 0.90) 46%, rgba(26, 26, 26, 0.76) 100%),
				linear-gradient(135deg, rgba(255, 255, 255, 0.07) 0 1px, transparent 1px 28px);
			pointer-events: none;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeInner {
			position: relative;
			z-index: 1;
			width: 100%;
			max-width: var(--tg-container-max);
			margin-left: auto;
			margin-right: auto;
			padding-left: var(--tg-page-margin);
			padding-right: var(--tg-page-margin);
			display: grid;
			grid-template-columns: minmax(0, 0.84fr) minmax(320px, 0.44fr);
			gap: clamp(var(--tg-space-5), 6vw, 88px);
			align-items: center;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeContent {
			max-width: 780px;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticePill {
			margin-bottom: var(--tg-space-4);
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeHeading {
			margin: 0;
			max-width: 820px;
			color: #FFFFFF;
			text-wrap: balance;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeText {
			margin-top: var(--tg-space-4);
			max-width: 690px;
			color: rgba(255, 255, 255, 0.84);
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeText p {
			margin: 0;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeActions {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: var(--tg-space-3);
			margin-top: var(--tg-space-5);
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeActions .tgAnimatedButton,
		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeActions a.tgAnimatedButton {
			min-width: 168px;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeCard {
			position: relative;
			padding: var(--tg-space-5);
			border-radius: var(--tg-radius-lg);
			background:
				radial-gradient(
					circle at 16% 16%,
					color-mix(in srgb, var(--tag-brand-current-accent) 22%, transparent),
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
			border: 1px solid var(--tag-brand-current-accent);
			box-shadow:
				0 24px 70px rgba(0, 0, 0, 0.34),
				inset 0 1px 0 rgba(255, 255, 255, 0.12);
			backdrop-filter: blur(18px);
			-webkit-backdrop-filter: blur(18px);
			color: #FFFFFF;
			overflow: hidden;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeCardInner {
			position: relative;
			z-index: 1;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeIcon {
			width: 54px;
			height: 54px;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			border-radius: var(--tg-radius-pill);
			background: var(--tag-brand-current-accent);
			color: var(--tag-brand-current-accent-text);
			border: 1px solid rgba(255, 255, 255, 0.84);
			margin-bottom: var(--tg-space-4);
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeIcon .tgMaterialIcon {
			font-size: 24px;
			line-height: 1;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeCardTitle {
			margin: 0;
			color: #FFFFFF;
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeCardText {
			margin-top: var(--tg-space-3);
			color: rgba(255, 255, 255, 0.84);
		}

		#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeCardText p {
			margin: 0;
		}

		@media (max-width: 900px) {
			#<?php echo esc_attr($section_id); ?> {
				padding-top: var(--tg-section-padding-lg);
				padding-bottom: var(--tg-section-padding-lg);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeInner {
				grid-template-columns: 1fr;
				gap: var(--tg-space-5);
			}
		}

		@media (max-width: 767px) {
			#<?php echo esc_attr($section_id); ?> {
				padding-top: var(--tg-section-padding-lg);
				padding-bottom: var(--tg-section-padding-lg);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeInner {
				grid-template-columns: 1fr;
				gap: var(--tg-space-5);
				padding-top: var(--tg-section-padding-md);
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeActions {
				align-items: stretch;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeActions .tgAnimatedButton,
			#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeActions a.tgAnimatedButton {
				width: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tagPromoInactiveNoticeCard {
				padding: var(--tg-space-4);
			}
		}
	</style>

	<section id="<?php echo esc_attr($section_id); ?>" class="tagPromoInactiveNotice tgPromotionNotification">
		<div class="tagPromoInactiveNoticeInner">
			<div class="tagPromoInactiveNoticeContent">
				<span class="tgTypeLabel tgLabelPill tagPromoInactiveNoticePill">
					Coming Soon
				</span>

				<h1 class="tgTypeHeadingLg tagPromoInactiveNoticeHeading">
					This promotion is not currently active.
				</h1>

				<div class="tgTypeHeadingLgParagraph tagPromoInactiveNoticeText">
					<p>
						We are preparing something special for this experience. Please check back soon, return to our homepage, or contact our team for help with current tours and activities.
					</p>
				</div>

				<div class="tagPromoInactiveNoticeActions">
					<a class="tgAnimatedButton" href="<?php echo esc_url($atts['home_url']); ?>">
						<span>Return Home</span>
					</a>

					<?php if (!empty($contact_text) && !empty($contact_url)) : ?>
						<a class="tgAnimatedButton tgAnimatedButtonSecondary" href="<?php echo esc_url($contact_url); ?>"<?php echo tag_promo_notification_target_attr($contact_target); ?>>
							<span><?php echo esc_html($contact_text); ?></span>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="tagPromoInactiveNoticeCard">
				<div class="tagPromoInactiveNoticeCardInner">
					<div class="tagPromoInactiveNoticeIcon" aria-hidden="true">
						<span class="tgMaterialIcon">celebration</span>
					</div>

					<h2 class="tgTypeComponentHeading tagPromoInactiveNoticeCardTitle">
						Something good is on the way.
					</h2>

					<div class="tgTypeComponentParagraph tagPromoInactiveNoticeCardText">
						<p>
							We’re getting this promotion ready, and this page will be updated once it is available.
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script>
		(function () {
			function tgPromotionNotificationOnly() {
				var notice = document.querySelector('.tgPromotionNotification');

				if (!notice) {
					return;
				}

				document.documentElement.classList.add('tgPromotionNotificationOnly');

				var noticeElementorItem = notice.closest('.elementor-element');

				if (!noticeElementorItem) {
					return;
				}

				var pageRoot = notice.closest('.elementor');

				if (!pageRoot) {
					return;
				}

				var elements = pageRoot.querySelectorAll('.elementor-element');

				elements.forEach(function (element) {
					if (element === noticeElementorItem) {
						return;
					}

					if (element.contains(notice)) {
						return;
					}

					if (noticeElementorItem.contains(element)) {
						return;
					}

					element.style.display = 'none';
					element.setAttribute('aria-hidden', 'true');
				});

				noticeElementorItem.style.display = '';
				noticeElementorItem.removeAttribute('aria-hidden');
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', tgPromotionNotificationOnly);
			} else {
				tgPromotionNotificationOnly();
			}
		})();
	</script>

	<?php

	return ob_get_clean();
});
