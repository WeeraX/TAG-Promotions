<?php

/**
 * Section Module - Our Brand Resources
 */
/**
 * Tours Group - Our Brand Resources Section
 * Shortcode: [tg_brand_resources]
 *
 * Pulls from Our Brand CPT:
 * - brand_resources_intro
 * - brand_about_short
 * - brand_about_long
 * - brand_public_website_url
 * - brand_booking_url
 * - brand_media_kit_url
 * - social_facebook_url
 * - social_instagram_url
 * - social_youtube_url
 * - social_tiktok_url
 * - social_linkedin_url
 * - social_tripadvisor_url
 * - social_google_review_url
 * - instagram_handle
 * - tiktok_handle
 * - facebook_handle
 * - brand_mention_instructions
 * - preferred_hyperlink_label
 * - preferred_hyperlink_url
 * - preferred_hashtags
 * - media_usage_notes
 *
 * Usage:
 * [tg_brand_resources]
 * [tg_brand_resources id="123"]
 * [tg_brand_resources slug="aquaduck-gold-coast"]
 * [tg_brand_resources heading="Aquaduck Gold Coast Media Resources"]
 * [tg_brand_resources label="Brand Resources"]
 */

if (!function_exists('tg_brand_resources_resolve_post_id')) {
	function tg_brand_resources_resolve_post_id($atts) {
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

if (!function_exists('tg_brand_resources_normalise_meta_value')) {
	function tg_brand_resources_normalise_meta_value($value) {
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

if (!function_exists('tg_brand_resources_get_meta')) {
	function tg_brand_resources_get_meta($post_id, $key) {
		return tg_brand_resources_normalise_meta_value(get_post_meta($post_id, $key, true));
	}
}

if (!function_exists('tg_brand_resources_get_accent_colour')) {
	function tg_brand_resources_get_accent_colour($post_id) {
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

if (!function_exists('tg_brand_resources_hashtags_to_array')) {
	function tg_brand_resources_hashtags_to_array($value) {
		$value = trim((string) $value);

		if ($value === '') {
			return [];
		}

		$parts = preg_split('/[\r\n,]+/', $value);
		$tags  = [];

		foreach ($parts as $part) {
			$part = trim((string) $part);

			if ($part !== '') {
				$tags[] = $part;
			}
		}

		return array_values(array_unique($tags));
	}
}

if (!function_exists('tg_brand_resources_render_link')) {
	function tg_brand_resources_render_link($url, $label, $icon = 'open_in_new') {
		if (empty($url)) {
			return;
		}
		?>
		<a class="tgBrandResourcesLink" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">
			<span class="tgBrandResourcesLinkIcon tgMaterialIcon" aria-hidden="true"><?php echo esc_html($icon); ?></span>
			<span class="tgBrandResourcesLinkText"><?php echo esc_html($label); ?></span>
		</a>
		<?php
	}
}

if (!function_exists('tg_brand_resources_shortcode')) {
	function tg_brand_resources_shortcode($atts) {
		$atts = shortcode_atts([
			'id'      => '',
			'slug'    => '',
			'label'   => 'Brand Resources',
			'heading' => '',
		], $atts, 'tg_brand_resources');

		$post_id = tg_brand_resources_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title = get_the_title($post_id);

		$label = trim((string) $atts['label']);

		$heading = trim((string) $atts['heading']);

		if ($heading === '') {
			$heading = $title . ' Media Resources';
		}

		$intro                  = tg_brand_resources_get_meta($post_id, 'brand_resources_intro');
		$brand_about_short      = tg_brand_resources_get_meta($post_id, 'brand_about_short');
		$brand_about_long       = tg_brand_resources_get_meta($post_id, 'brand_about_long');
		$public_website_url     = tg_brand_resources_get_meta($post_id, 'brand_public_website_url');
		$booking_url            = tg_brand_resources_get_meta($post_id, 'brand_booking_url');
		$media_kit_url          = tg_brand_resources_get_meta($post_id, 'brand_media_kit_url');
		$facebook_url           = tg_brand_resources_get_meta($post_id, 'social_facebook_url');
		$instagram_url          = tg_brand_resources_get_meta($post_id, 'social_instagram_url');
		$youtube_url            = tg_brand_resources_get_meta($post_id, 'social_youtube_url');
		$tiktok_url             = tg_brand_resources_get_meta($post_id, 'social_tiktok_url');
		$linkedin_url           = tg_brand_resources_get_meta($post_id, 'social_linkedin_url');
		$tripadvisor_url        = tg_brand_resources_get_meta($post_id, 'social_tripadvisor_url');
		$google_review_url      = tg_brand_resources_get_meta($post_id, 'social_google_review_url');
		$instagram_handle       = tg_brand_resources_get_meta($post_id, 'instagram_handle');
		$tiktok_handle          = tg_brand_resources_get_meta($post_id, 'tiktok_handle');
		$facebook_handle        = tg_brand_resources_get_meta($post_id, 'facebook_handle');
		$mention_instructions   = tg_brand_resources_get_meta($post_id, 'brand_mention_instructions');
		$preferred_link_label   = tg_brand_resources_get_meta($post_id, 'preferred_hyperlink_label');
		$preferred_link_url     = tg_brand_resources_get_meta($post_id, 'preferred_hyperlink_url');
		$preferred_hashtags_raw = tg_brand_resources_get_meta($post_id, 'preferred_hashtags');
		$media_usage_notes      = tg_brand_resources_get_meta($post_id, 'media_usage_notes');

		$hashtags = tg_brand_resources_hashtags_to_array($preferred_hashtags_raw);

		$has_links = (
			$public_website_url ||
			$booking_url ||
			$media_kit_url ||
			$facebook_url ||
			$instagram_url ||
			$youtube_url ||
			$tiktok_url ||
			$linkedin_url ||
			$tripadvisor_url ||
			$google_review_url
		);

		$has_handles = (
			$instagram_handle ||
			$tiktok_handle ||
			$facebook_handle
		);

		$has_content = (
			$intro ||
			$brand_about_short ||
			$brand_about_long ||
			$has_links ||
			$has_handles ||
			$mention_instructions ||
			$preferred_link_label ||
			$preferred_link_url ||
			!empty($hashtags) ||
			$media_usage_notes
		);

		if (!$has_content) {
			return '';
		}

		$brand_colours = tg_brand_resources_get_accent_colour($post_id);
		$accent_colour = $brand_colours['accent'];
		$accent_text   = $brand_colours['text'];

		$section_id = 'tgBrandResources_' . wp_rand(1000, 9999);

		ob_start();
		?>

		<style id="<?php echo esc_attr($section_id); ?>_styles">
			#<?php echo esc_attr($section_id); ?> {
				--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>;
				--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
				background: var(--tg-color-primary);
				color: var(--tg-color-secondary);
				overflow: hidden;
				color: var(--tg-color-secondary);

			}
			
			#<?php echo esc_attr($section_id); ?> {
			position: relative;
			--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>;
			--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
			background: var(--tg-color-primary);
			color: var(--tg-color-secondary);
			overflow: hidden;
				background:
					radial-gradient(
						circle at 0% 88%,
						color-mix(in srgb, var(--tg-brand-current-accent) 16%, transparent) 0%,
						transparent 32%
					),
					linear-gradient(
						45deg,
						var(--tg-color-primary) 0%,
						#0c0c12 100%
					);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesShapeTop {
				position: absolute;
				top: -1px;
				left: 0;
				width: 100%;
				line-height: 0;
				overflow: hidden;
				transform: rotate(180deg);
				z-index: 1;
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesShapeTop svg {
				position: relative;
				display: block;
				left: 50%;
				width: calc(242% + 1.3px);
				transform: translateX(-50%);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesShapeTop .tgBrandResourcesShapeFill {
				fill: var(--tg-brand-current-accent);
				transform-origin: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandSectionInner {
				position: relative;
				z-index: 2;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHeader {
				max-width: 780px;
				margin-bottom: clamp(36px, 5vw, 64px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesTitle {
				margin: 0;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesIntro {
				margin-top: var(--tg-space-3);
				max-width: 680px;
				color: color-mix(in srgb, var(--tg-color-secondary) 78%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesIntro p {
				margin-top: 0;
				margin-bottom: 0;
			}
		
			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesGrid {
				display: grid;
				grid-template-columns: repeat(2, minmax(0, 1fr));
				gap: var(--tg-space-4);
				align-items: start;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCard {
				min-height: 100%;
				align-self: start;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCardFull {
				grid-column: 1 / -1;
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandResourcesGrid {
					grid-template-columns: 1fr;
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandResourcesGrid {
					gap: var(--tg-space-3);
				}
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCard {
				height: auto;
				align-self: start;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCardFull {
				grid-column: 1 / -1;
			}
			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCard {
				position: relative;
				border-radius: var(--tg-radius-sm);
				border: 1px solid color-mix(in srgb, var(--tg-brand-current-accent) 36%, rgba(253, 253, 253, 0.14));
				background:
					linear-gradient(
						135deg,
						color-mix(in srgb, var(--tg-brand-current-accent) 10%, transparent) 0%,
						transparent 48%
					),
					var(--tg-color-dark-soft);
				padding: clamp(28px, 4vw, 48px);
				min-width: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCardCompact {
				padding: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCardHeader {
				display: flex;
				align-items: center;
				gap: var(--tg-space-3);
				margin-bottom: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesIcon {
				width: 48px;
				height: 48px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text);
				flex-shrink: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesIcon .tgMaterialIcon {
				font-size: 26px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCardTitle {
				margin: 0;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesText {
				color: color-mix(in srgb, var(--tg-color-secondary) 78%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesText p {
				margin-top: 0;
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesText p:last-child {
				margin-bottom: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesShort {
				margin-bottom: var(--tg-space-4);
				padding-bottom: var(--tg-space-4);
				border-bottom: 1px solid color-mix(in srgb, var(--tg-color-secondary) 14%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesLinks {
				display: grid;
				gap: 10px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesLink {
				display: flex;
				align-items: center;
				gap: 12px;
				min-height: 48px;
				padding: 12px 14px;
				border-radius: var(--tg-radius-md);
				background: color-mix(in srgb, var(--tg-color-secondary) 7%, transparent);
				border: 1px solid color-mix(in srgb, var(--tg-color-secondary) 10%, transparent);
				color: var(--tg-color-secondary);
				text-decoration: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesLinkIcon {
				width: 28px;
				height: 28px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text);
				font-size: 18px;
				flex-shrink: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesLinkText {
				font-weight: 700;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHandleList {
				display: grid;
				gap: 10px;
				margin-top: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHandle {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: var(--tg-space-3);
				padding: 12px 0;
				border-top: 1px solid color-mix(in srgb, var(--tg-color-secondary) 12%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHandle:first-child {
				border-top: 0;
				padding-top: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHandleLabel {
				color: color-mix(in srgb, var(--tg-color-secondary) 64%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHandleValue {
				color: var(--tg-color-secondary);
				font-weight: 800;
				text-align: right;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesGuideBlock {
				margin-top: var(--tg-space-4);
				padding-top: var(--tg-space-4);
				border-top: 1px solid color-mix(in srgb, var(--tg-color-secondary) 12%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesGuideBlock:first-child {
				margin-top: 0;
				padding-top: 0;
				border-top: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesGuideLabel {
				margin: 0 0 var(--tg-space-2);
				color: var(--tg-brand-current-accent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesGuideText {
				color: color-mix(in srgb, var(--tg-color-secondary) 78%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesGuideText p {
				margin-top: 0;
				margin-bottom: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHyperlink {
				display: grid;
				gap: 6px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHyperlink a {
				color: var(--tg-color-secondary);
				text-decoration: underline;
				text-decoration-color: var(--tg-brand-current-accent);
				text-underline-offset: 4px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHashtags {
				display: flex;
				flex-wrap: wrap;
				gap: 8px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHashtag {
				display: inline-flex;
				align-items: center;
				min-height: 34px;
				padding: 7px 12px;
				border-radius: var(--tg-radius-pill);
				background: color-mix(in srgb, var(--tg-brand-current-accent) 18%, transparent);
				border: 1px solid color-mix(in srgb, var(--tg-brand-current-accent) 42%, transparent);
				color: var(--tg-color-secondary);
				font-weight: 700;
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHeader {
					margin-bottom: var(--tg-space-5);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCard,
				#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCardCompact {
					padding: var(--tg-space-4);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandResourcesCardHeader {
					align-items: flex-start;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHandle {
					align-items: flex-start;
					flex-direction: column;
					gap: 4px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandResourcesHandleValue {
					text-align: left;
				}
			}
			.tgBrandResourcesHyperlink strong {
				color: var(--tg-color-secondary);
			}
		</style>

			<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tgBrandSectionDark tgBrandResources">

				<div class="tgBrandResourcesShapeTop" aria-hidden="true">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
						<path class="tgBrandResourcesShapeFill" d="M500,97C126.7,96.3,0.8,19.8,0,0v100l1000,0V1C1000,19.4,873.3,97.8,500,97z"></path>
					</svg>
				</div>

				<div class="tgBrandSectionInner">

					<header class="tgBrandSectionHeader tgBrandResourcesHeader tgReveal">

						<?php if (!empty($label)) : ?>
							<div class="tgBrandSectionLabel tgRevealKicker">
								<span class="tgTypeLabel tgLabelPill">
									<?php echo esc_html($label); ?>
								</span>
							</div>
						<?php endif; ?>

						<h2 class="tgBrandResourcesTitle tgTypeHeadingLg tgRevealTitle">
							<?php echo esc_html($heading); ?>
						</h2>

						<?php if (!empty($intro)) : ?>
							<div class="tgBrandResourcesIntro tgTypeHeadingLgParagraph tgRevealText">
								<?php echo wp_kses_post(wpautop($intro)); ?>
							</div>
						<?php endif; ?>

					</header>

				<div class="tgBrandResourcesGrid">

					<?php if (!empty($brand_about_short) || !empty($brand_about_long)) : ?>
						<article class="tgBrandResourcesCard tgBrandResourcesCardFull">

							<div class="tgBrandResourcesCardHeader">
								<span class="tgBrandResourcesIcon" aria-hidden="true">
									<span class="tgMaterialIcon">article</span>
								</span>

								<h3 class="tgBrandResourcesCardTitle tgTypeComponentHeading">
									About <?php echo esc_html($title); ?>
								</h3>
							</div>

							<?php if (!empty($brand_about_short)) : ?>
								<div class="tgBrandResourcesText tgTypeComponentParagraph tgBrandResourcesShort">
									<?php echo wp_kses_post(wpautop($brand_about_short)); ?>
								</div>
							<?php endif; ?>

							<?php if (!empty($brand_about_long)) : ?>
								<div class="tgBrandResourcesText tgTypeComponentParagraph">
									<?php echo wp_kses_post(wpautop($brand_about_long)); ?>
								</div>
							<?php endif; ?>

						</article>
					<?php endif; ?>

					<?php if ($has_links || $has_handles) : ?>
						<article class="tgBrandResourcesCard tgBrandResourcesCardCompact">

							<div class="tgBrandResourcesCardHeader">
								<span class="tgBrandResourcesIcon" aria-hidden="true">
									<span class="tgMaterialIcon">share</span>
								</span>

								<h3 class="tgBrandResourcesCardTitle tgTypeComponentHeading">
									Links & Socials
								</h3>
							</div>

							<?php if ($has_links) : ?>
								<div class="tgBrandResourcesLinks">
									<?php
									tg_brand_resources_render_link($public_website_url, 'Website', 'language');
									tg_brand_resources_render_link($booking_url, 'Book Now', 'confirmation_number');
									tg_brand_resources_render_link($media_kit_url, 'Media Kit', 'folder_open');
									tg_brand_resources_render_link($facebook_url, 'Facebook', 'thumb_up');
									tg_brand_resources_render_link($instagram_url, 'Instagram', 'photo_camera');
									tg_brand_resources_render_link($youtube_url, 'YouTube', 'smart_display');
									tg_brand_resources_render_link($tiktok_url, 'TikTok', 'music_note');
									tg_brand_resources_render_link($linkedin_url, 'LinkedIn', 'business');
									tg_brand_resources_render_link($tripadvisor_url, 'Tripadvisor', 'reviews');
									tg_brand_resources_render_link($google_review_url, 'Google Reviews', 'star');
									?>
								</div>
							<?php endif; ?>

							<?php if ($has_handles) : ?>
								<div class="tgBrandResourcesHandleList">

									<?php if (!empty($instagram_handle)) : ?>
										<div class="tgBrandResourcesHandle tgTypeSmall">
											<span class="tgBrandResourcesHandleLabel">Instagram</span>
											<span class="tgBrandResourcesHandleValue"><?php echo esc_html($instagram_handle); ?></span>
										</div>
									<?php endif; ?>

									<?php if (!empty($tiktok_handle)) : ?>
										<div class="tgBrandResourcesHandle tgTypeSmall">
											<span class="tgBrandResourcesHandleLabel">TikTok</span>
											<span class="tgBrandResourcesHandleValue"><?php echo esc_html($tiktok_handle); ?></span>
										</div>
									<?php endif; ?>

									<?php if (!empty($facebook_handle)) : ?>
										<div class="tgBrandResourcesHandle tgTypeSmall">
											<span class="tgBrandResourcesHandleLabel">Facebook</span>
											<span class="tgBrandResourcesHandleValue"><?php echo esc_html($facebook_handle); ?></span>
										</div>
									<?php endif; ?>

								</div>
							<?php endif; ?>

						</article>
					<?php endif; ?>

					<?php if (!empty($mention_instructions) || !empty($preferred_link_label) || !empty($preferred_link_url) || !empty($hashtags) || !empty($media_usage_notes)) : ?>
						<article class="tgBrandResourcesCard tgBrandResourcesCardCompact">

							<div class="tgBrandResourcesCardHeader">
								<span class="tgBrandResourcesIcon" aria-hidden="true">
									<span class="tgMaterialIcon">campaign</span>
								</span>

								<h3 class="tgBrandResourcesCardTitle tgTypeComponentHeading">
									How to Mention Us
								</h3>
							</div>

							<?php if (!empty($mention_instructions)) : ?>
								<div class="tgBrandResourcesGuideBlock">
									<h4 class="tgBrandResourcesGuideLabel tgTypeLabel">
										Mention Instructions
									</h4>

									<div class="tgBrandResourcesGuideText tgTypeComponentParagraph">
										<?php echo wp_kses_post(wpautop($mention_instructions)); ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if (!empty($preferred_link_label) || !empty($preferred_link_url)) : ?>
								<div class="tgBrandResourcesGuideBlock">
									<h4 class="tgBrandResourcesGuideLabel tgTypeLabel">
										Preferred Hyperlink
									</h4>

									<div class="tgBrandResourcesHyperlink tgTypeComponentParagraph">
										<?php if (!empty($preferred_link_label)) : ?>
											<strong><?php echo esc_html($preferred_link_label); ?></strong>
										<?php endif; ?>

										<?php if (!empty($preferred_link_url)) : ?>
											<a href="<?php echo esc_url($preferred_link_url); ?>" target="_blank" rel="noopener">
												<?php echo esc_html($preferred_link_url); ?>
											</a>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if (!empty($hashtags)) : ?>
								<div class="tgBrandResourcesGuideBlock">
									<h4 class="tgBrandResourcesGuideLabel tgTypeLabel">
										Preferred Hashtags
									</h4>

									<div class="tgBrandResourcesHashtags">
										<?php foreach ($hashtags as $hashtag) : ?>
											<span class="tgBrandResourcesHashtag tgTypeSmall">
												<?php echo esc_html($hashtag); ?>
											</span>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if (!empty($media_usage_notes)) : ?>
								<div class="tgBrandResourcesGuideBlock">
									<h4 class="tgBrandResourcesGuideLabel tgTypeLabel">
										Media Usage Notes
									</h4>

									<div class="tgBrandResourcesGuideText tgTypeComponentParagraph">
										<?php echo wp_kses_post(wpautop($media_usage_notes)); ?>
									</div>
								</div>
							<?php endif; ?>

						</article>
					<?php endif; ?>

				</div>

			</div>
		</section>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tg_brand_resources', 'tg_brand_resources_shortcode');
