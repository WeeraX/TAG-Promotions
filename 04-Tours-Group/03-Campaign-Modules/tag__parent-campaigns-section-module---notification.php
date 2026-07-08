<?php

/**
 * TAG Campaigns Notification Module
 */
/**
 * TAG Campaigns - Empty Campaign Notification
 * Shortcode: [tg_campaign_empty_notice]
 *
 * Shows a notification only when [tg_campaign_cards] would return empty.
 * Works with the existing tg_campaign remote card logic.
 */

if (!defined('ABSPATH')) {
	exit;
}

remove_shortcode('tg_campaign_empty_notice');

if (!function_exists('tg_campaign_empty_notice_resolve_campaign_post_id')) {
	function tg_campaign_empty_notice_resolve_campaign_post_id($atts) {
		if (!empty($atts['id'])) {
			$post_id = absint($atts['id']);

			if ($post_id && get_post_type($post_id) === 'tg_campaign') {
				return $post_id;
			}
		}

		if (is_singular('tg_campaign')) {
			$current_id = get_the_ID();

			if ($current_id && get_post_type($current_id) === 'tg_campaign') {
				return absint($current_id);
			}
		}

		$campaign_code = !empty($atts['code']) ? strtoupper(trim((string) $atts['code'])) : '';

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

if (!function_exists('tg_campaign_empty_notice_get_cards')) {
	function tg_campaign_empty_notice_get_cards($post_id, $campaign_code = '') {
		$post_id = absint($post_id);

		if (
			!function_exists('tg_campaign_remote_sources') ||
			!function_exists('tg_campaign_get_selected_sources') ||
			!function_exists('tg_campaign_fetch_cards')
		) {
			return [];
		}

		if (!$campaign_code && $post_id) {
			$campaign_code = get_post_meta($post_id, '_tg_campaign_code', true);
		}

		$campaign_code = strtoupper(trim((string) $campaign_code));

		if (!$campaign_code) {
			return [];
		}

		$sources = $post_id
			? tg_campaign_get_selected_sources($post_id)
			: tg_campaign_remote_sources();

		if (!is_array($sources) || empty($sources)) {
			return [];
		}

		$cards = [];

		foreach ($sources as $source_key => $source) {
			if (empty($source['site'])) {
				continue;
			}

			$remote_cards = tg_campaign_fetch_cards($source['site'], $campaign_code);

			if (!is_array($remote_cards) || empty($remote_cards)) {
				continue;
			}

			foreach ($remote_cards as $card) {
				$card['sourceKey']   = sanitize_key($source_key);
				$card['sourceSite']  = $source['site'];
				$card['sourceLabel'] = !empty($source['label']) ? $source['label'] : ucwords(str_replace('_', ' ', $source_key));
				$cards[] = $card;
			}
		}

		return $cards;
	}
}

add_shortcode('tg_campaign_empty_notice', function ($atts) {
	$atts = shortcode_atts([
		'id'           => '',
		'code'         => '',
		'home_url'     => '/',
		'contact_url'  => '/contact-us/',
		'contact_text' => 'Contact Us',
		'label'        => 'Coming Soon',
		'heading'      => 'There are no active promotions showing right now.',
		'intro'        => 'We are preparing new offers across participating Tours Group experiences. Please check back soon, return to our homepage, or contact our team for help with current tours and activities.',
		'card_heading' => 'Worth checking back for.',
		'card_text'    => 'This page will be updated once new promotions are available.',
	], $atts, 'tg_campaign_empty_notice');

	$post_id = tg_campaign_empty_notice_resolve_campaign_post_id($atts);

	$campaign_code = strtoupper(trim((string) $atts['code']));

	if (!$campaign_code && $post_id) {
		$campaign_code = get_post_meta($post_id, '_tg_campaign_code', true);
	}

	$cards = tg_campaign_empty_notice_get_cards($post_id, $campaign_code);

	if (!empty($cards)) {
		return '';
	}

	$section_id = 'tgCampaignEmptyNotice_' . wp_rand(1000, 9999);

	ob_start();

	if (function_exists('tg_brand_modules_enqueue_design_system')) {
		echo tg_brand_modules_enqueue_design_system();
	}
	?>

	<style id="<?php echo esc_attr($section_id); ?>_styles">
		#<?php echo esc_attr($section_id); ?> {

			--tag-brand-current-accent: var(--tg-brand-current-accent);
			--tag-brand-current-accent-text: var(--tg-brand-current-accent-text);

			--tag-button-bg: var(--tg-brand-current-accent);
			--tag-button-text: var(--tg-brand-current-accent-text);
			--tag-button-border: var(--tg-brand-current-accent);

			--tag-button-hover-bg: var(--tg-brand-current-accent-text);
			--tag-button-hover-text: var(--tg-brand-current-accent);
			--tag-button-hover-border: var(--tg-brand-current-accent);

			--tag-button-secondary-bg: transparent;
			--tag-button-secondary-text: #FFFFFF;
			--tag-button-secondary-border: rgba(255, 255, 255, 0.48);

			--tag-button-secondary-hover-bg: #FFFFFF;
			--tag-button-secondary-hover-text: var(--tg-brand-current-accent-text);
			--tag-button-secondary-hover-border: #FFFFFF;

			--tag-pill-bg: var(--tg-brand-current-accent);
			--tag-pill-text: var(--tg-brand-current-accent-text);
			--tag-pill-border: var(--tg-brand-current-accent);

			position: relative;
			width: 100%;
			min-height: 100svh;
			padding-top: var(--tg-section-padding-lg);
			padding-bottom: var(--tg-section-padding-lg);
			display: flex;
			align-items: center;
			background:
				radial-gradient(
					circle at 76% 24%,
					color-mix(in srgb, var(--tg-brand-current-accent) 22%, transparent),
					transparent 34%
				),
				linear-gradient(
					135deg,
					color-mix(in srgb, var(--tg-brand-current-accent) 7%, #1A1A1A),
					color-mix(in srgb, var(--tg-brand-current-accent) 14%, #333333)
				);
			color: #FFFFFF;
			overflow: hidden;
			isolation: isolate;
			background: transparent;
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

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeInner {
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

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeContent {
			max-width: 780px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticePill {
			margin-bottom: var(--tg-space-4);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeHeading {
			margin: 0;
			max-width: 820px;
			color: #FFFFFF;
			text-wrap: balance;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeText {
			margin-top: var(--tg-space-4);
			max-width: 690px;
			color: rgba(255, 255, 255, 0.84);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeText p {
			margin: 0;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeActions {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: var(--tg-space-3);
			margin-top: var(--tg-space-5);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeActions .tgAnimatedButton {
			min-width: 168px;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeCard {
			position: relative;
			padding: var(--tg-space-5);
			border-radius: var(--tg-radius-lg);
			background:
				radial-gradient(
					circle at 16% 16%,
					color-mix(in srgb, var(--tg-brand-current-accent) 22%, transparent),
					transparent 34%
				),
				linear-gradient(
					135deg,
					rgba(18, 18, 18, 0.88),
					rgba(26, 26, 26, 0.72)
				);
			border: 1px solid var(--tg-brand-current-accent);
			box-shadow:
				0 24px 70px rgba(0, 0, 0, 0.34),
				inset 0 1px 0 rgba(255, 255, 255, 0.12);
			backdrop-filter: blur(18px);
			-webkit-backdrop-filter: blur(18px);
			color: #FFFFFF;
			overflow: hidden;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeIcon {
			width: 54px;
			height: 54px;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			border-radius: var(--tg-radius-pill);
			background: var(--tg-brand-current-accent);
			color: var(--tg-brand-current-accent-text);
			border: 1px solid rgba(255, 255, 255, 0.84);
			margin-bottom: var(--tg-space-4);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeCardTitle {
			margin: 0;
			color: #FFFFFF;
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeCardText {
			margin-top: var(--tg-space-3);
			color: rgba(255, 255, 255, 0.84);
		}

		#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeCardText p {
			margin: 0;
		}

		@media (max-width: 900px) {
			#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeInner {
				grid-template-columns: 1fr;
				gap: var(--tg-space-5);
			}
		}

		@media (max-width: 767px) {
			#<?php echo esc_attr($section_id); ?> {
				padding-top: var(--tg-section-padding-lg);
				padding-bottom: var(--tg-section-padding-lg);
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeInner {
				gap: var(--tg-space-5);
				padding-top: var(--tg-section-padding-md);
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeActions {
				align-items: stretch;
				flex-direction: column;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeActions .tgAnimatedButton {
				width: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tgCampaignEmptyNoticeCard {
				padding: var(--tg-space-4);
			}
		}
	</style>

	<section id="<?php echo esc_attr($section_id); ?>" class="tgCampaignEmptyNotice tgCampaignNotification">
		<div class="tgCampaignEmptyNoticeInner">
			<div class="tgCampaignEmptyNoticeContent">
				<span class="tgTypeLabel tgLabelPill tgAccentPill tgCampaignEmptyNoticePill">
					<?php echo esc_html($atts['label']); ?>
				</span>

				<h1 class="tgTypeHeadingLg tgCampaignEmptyNoticeHeading">
					<?php echo esc_html($atts['heading']); ?>
				</h1>

				<div class="tgTypeHeadingLgParagraph tgCampaignEmptyNoticeText">
					<?php echo wp_kses_post(wpautop($atts['intro'])); ?>
				</div>

				<div class="tgCampaignEmptyNoticeActions">
					<a class="tgAnimatedButton" href="<?php echo esc_url($atts['home_url']); ?>">
						<span>Return Home</span>
					</a>

					<a class="tgAnimatedButton tgAnimatedButtonSecondary" href="<?php echo esc_url($atts['contact_url']); ?>">
						<span><?php echo esc_html($atts['contact_text']); ?></span>
					</a>
				</div>
			</div>

			<div class="tgCampaignEmptyNoticeCard">
				<div class="tgCampaignEmptyNoticeIcon" aria-hidden="true">
					<span class="tgMaterialIcon">celebration</span>
				</div>

				<h2 class="tgTypeComponentHeading tgCampaignEmptyNoticeCardTitle">
					<?php echo esc_html($atts['card_heading']); ?>
				</h2>

				<div class="tgTypeComponentParagraph tgCampaignEmptyNoticeCardText">
					<?php echo wp_kses_post(wpautop($atts['card_text'])); ?>
				</div>
			</div>
		</div>
	</section>

	<script>
		(function () {
			function tgCampaignNotificationOnly() {
				var notice = document.querySelector('.tgCampaignNotification');

				if (!notice) {
					return;
				}

				document.documentElement.classList.add('tgCampaignNotificationOnly');

				var noticeModule =
					notice.closest('.elementor-element') ||
					notice.closest('.et_pb_module') ||
					notice.closest('.et_pb_section') ||
					notice.parentElement;

				if (!noticeModule) {
					return;
				}

				var pageRoot =
					notice.closest('.elementor') ||
					notice.closest('.et_builder_inner_content') ||
					notice.closest('#et-boc') ||
					notice.closest('main') ||
					document.body;

				if (!pageRoot) {
					return;
				}

				var items = pageRoot.querySelectorAll(
					'.elementor-element, .et_pb_section, .et_pb_row, .et_pb_column, .et_pb_module'
				);

				items.forEach(function (item) {
					if (item === noticeModule) {
						return;
					}

					if (item.contains(notice)) {
						return;
					}

					if (noticeModule.contains(item)) {
						return;
					}

					item.style.display = 'none';
					item.setAttribute('aria-hidden', 'true');
				});

				noticeModule.style.display = '';
				noticeModule.removeAttribute('aria-hidden');

				var parent = noticeModule.parentElement;

				while (parent && parent !== pageRoot && parent !== document.body) {
					parent.style.display = '';
					parent.removeAttribute('aria-hidden');
					parent = parent.parentElement;
				}
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', tgCampaignNotificationOnly);
			} else {
				tgCampaignNotificationOnly();
			}
		})();
	</script>

	<?php

	return ob_get_clean();
});
