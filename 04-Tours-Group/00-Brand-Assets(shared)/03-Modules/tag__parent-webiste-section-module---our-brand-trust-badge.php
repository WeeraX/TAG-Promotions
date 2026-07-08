<?php

/**
 * Section Module - Our Brand Trust Badge
 */
/**
 * Tours Group - Our Brand Trust Badge Section
 * Shortcode: [tg_brand_trust_badge]
 *
 * Pulls from Our Brand CPT:
 * - review_rating
 * - review_count
 * - review_source
 * - review_quote
 * - review_author
 * - brand_gallery
 *
 * Usage:
 * [tg_brand_trust_badge]
 * [tg_brand_trust_badge id="123"]
 * [tg_brand_trust_badge slug="aquaduck-gold-coast"]
 * [tg_brand_trust_badge label="Trusted By Travellers"]
 */

if (!function_exists('tg_brand_trust_badge_resolve_post_id')) {
	function tg_brand_trust_badge_resolve_post_id($atts) {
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

if (!function_exists('tg_brand_trust_badge_normalise_meta_value')) {
	function tg_brand_trust_badge_normalise_meta_value($value) {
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

if (!function_exists('tg_brand_trust_badge_get_first_meta')) {
	function tg_brand_trust_badge_get_first_meta($post_id, $keys) {
		foreach ((array) $keys as $key) {
			$value = tg_brand_trust_badge_normalise_meta_value(get_post_meta($post_id, $key, true));

			if ($value !== '') {
				return $value;
			}
		}

		return '';
	}
}

if (!function_exists('tg_brand_trust_badge_get_accent_colour')) {
	function tg_brand_trust_badge_get_accent_colour($post_id) {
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

if (!function_exists('tg_brand_trust_badge_get_gallery_ids')) {
	function tg_brand_trust_badge_get_gallery_ids($post_id) {
		if (function_exists('tg_get_our_brand_gallery_ids')) {
			return tg_get_our_brand_gallery_ids($post_id);
		}

		$gallery_value = get_post_meta($post_id, 'brand_gallery', true);
		$gallery_ids   = [];

		if (!empty($gallery_value)) {
			if (is_array($gallery_value)) {
				$gallery_ids = $gallery_value;
			} else {
				$gallery_ids = explode(',', $gallery_value);
			}
		}

		$gallery_ids = array_filter(array_map('absint', $gallery_ids));

		return array_values(array_unique($gallery_ids));
	}
}

if (!function_exists('tg_brand_trust_badge_shortcode')) {
	function tg_brand_trust_badge_shortcode($atts) {
		$atts = shortcode_atts([
			'id'              => '',
			'slug'            => '',
			'label'           => 'Trusted By Travellers',
			'rating'          => '',
			'review_count'    => '',
			'review_source'   => '',
			'quote'           => '',
			'author'          => '',
			'customer_count'  => '',
		], $atts, 'tg_brand_trust_badge');

		$post_id = tg_brand_trust_badge_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title = get_the_title($post_id);

		$rating = trim((string) $atts['rating']);

		if ($rating === '') {
			$rating = tg_brand_trust_badge_get_first_meta($post_id, [
				'review_rating',
				'rating',
				'google_rating',
				'tripadvisor_rating',
				'average_rating',
			]);
		}

		$review_count = trim((string) $atts['review_count']);

		if ($review_count === '') {
			$review_count = tg_brand_trust_badge_get_first_meta($post_id, [
				'review_count',
				'reviews_count',
				'rating_count',
				'google_review_count',
				'tripadvisor_review_count',
			]);
		}

		$review_source = trim((string) $atts['review_source']);

		if ($review_source === '') {
			$review_source = tg_brand_trust_badge_get_first_meta($post_id, [
				'review_source',
				'reviews_source',
				'rating_source',
				'google_review_source',
			]);
		}

		if ($review_source === '') {
			$review_source = 'Google Reviews';
		}

		$quote = trim((string) $atts['quote']);

		if ($quote === '') {
			$quote = tg_brand_trust_badge_get_first_meta($post_id, [
				'review_quote',
				'testimonial_quote',
				'featured_review',
				'review_text',
				'customer_quote',
			]);
		}

		$author = trim((string) $atts['author']);

		if ($author === '') {
			$author = tg_brand_trust_badge_get_first_meta($post_id, [
				'review_author',
				'testimonial_author',
				'customer_name',
				'reviewer_name',
			]);
		}

		$customer_count = trim((string) $atts['customer_count']);

		if ($customer_count === '') {
			$customer_count = tg_brand_trust_badge_get_first_meta($post_id, [
				'customer_count',
				'happy_customers',
				'traveller_count',
				'happy_travellers',
				'guest_count',
				'passenger_count',
			]);
		}

		if ($customer_count === '' && $review_count !== '') {
			$customer_count = $review_count;
		}

		$customer_count_display = '';

		if ($customer_count !== '') {
			$customer_count_display = trim($customer_count);

			if (substr($customer_count_display, -1) !== '+') {
				$customer_count_display .= '+';
			}
		}

		if ($rating === '' && $review_count === '' && $quote === '' && $customer_count === '') {
			return '';
		}

		$gallery_ids   = tg_brand_trust_badge_get_gallery_ids($post_id);
		$hero_image_id = absint(get_post_meta($post_id, 'hero_image', true));

		if ($hero_image_id) {
			array_unshift($gallery_ids, $hero_image_id);
		}

		$gallery_ids = array_values(array_unique(array_filter(array_map('absint', $gallery_ids))));
		$gallery_ids = array_slice($gallery_ids, 0, 4);

		$gallery_images = [];

		foreach ($gallery_ids as $image_id) {
			$image_url = wp_get_attachment_image_url($image_id, 'medium_large');

			if (!$image_url) {
				continue;
			}

			$image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);

			if (!$image_alt) {
				$image_alt = $title;
			}

			$gallery_images[] = [
				'url' => $image_url,
				'alt' => $image_alt,
			];
		}

		$brand_colours = tg_brand_trust_badge_get_accent_colour($post_id);
		$accent_colour = $brand_colours['accent'];
		$accent_text   = $brand_colours['text'];

		$section_id = 'tgBrandTrustBadge_' . wp_rand(1000, 9999);
		$has_quote_class = !empty($quote) ? ' tgBrandTrustBadgeHasQuote' : ' tgBrandTrustBadgeNoQuote';

		ob_start();
		?>

		<style id="<?php echo esc_attr($section_id); ?>_styles">
			#<?php echo esc_attr($section_id); ?> {
				--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>;
				--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
				background: var(--tg-color-secondary);
				color: var(--tg-color-primary);
				overflow: hidden;
				background-color: transparent;
    			background-image: linear-gradient(360deg, var(--tg-brand-current-accent) 0%, var(--e-global-color-7f28063) 40%);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeCard {
				position: relative;
				display: grid;
				align-items: stretch;
				gap: 0;
				background: var(--tg-color-secondary);
				border: 1px solid var(--tg-color-border);
				border-radius: var(--tg-radius-sm);
				box-shadow: var(--tg-shadow-soft);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?>.tgBrandTrustBadgeHasQuote .tgBrandTrustBadgeCard {
				grid-template-columns: minmax(190px, 0.62fr) minmax(220px, 0.78fr) minmax(280px, 1.08fr) minmax(280px, 0.98fr);
			}

			#<?php echo esc_attr($section_id); ?>.tgBrandTrustBadgeNoQuote .tgBrandTrustBadgeCard {
				grid-template-columns: minmax(190px, 0.68fr) minmax(240px, 0.92fr) minmax(320px, 1.08fr);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgePanel {
				position: relative;
				min-width: 0;
				min-height: 250px;
				padding: clamp(24px, 3vw, 40px);
				display: flex;
				flex-direction: column;
				justify-content: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgePanel + .tgBrandTrustBadgePanel,
			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGallery {
				border-left: 1px solid var(--tg-color-border);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeLabel {
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeRatingValue {
				margin: 0;
				color: var(--tg-color-primary);
				font-size: clamp(46px, 5vw, 70px);
				line-height: 0.9;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeStars {
				display: flex;
				align-items: center;
				gap: 3px;
				margin-top: var(--tg-space-3);
				color: var(--tg-brand-current-accent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeStars .tgMaterialIcon {
				font-size: 24px;
				font-variation-settings: "FILL" 1, "wght" 600, "GRAD" 0, "opsz" 24;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeReviewCount {
				margin-top: var(--tg-space-2);
				color: var(--tg-color-body);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeSource {
				display: flex;
				align-items: center;
				gap: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeSourceIcon {
				width: 52px;
				height: 52px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: color-mix(in srgb, var(--tg-brand-current-accent) 14%, var(--tg-color-secondary));
				color: var(--tg-brand-current-accent);
				flex-shrink: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeSourceIcon .tgMaterialIcon {
				font-size: 28px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeSourceTitle {
				margin: 0;
				color: var(--tg-color-primary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeSourceText {
				margin-top: var(--tg-space-1);
				color: var(--tg-color-body);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeQuote {
				display: grid;
				grid-template-columns: 46px minmax(0, 1fr);
				gap: var(--tg-space-3);
				align-items: start;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeQuoteMark {
				width: 46px;
				height: 46px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				flex-shrink: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeQuoteMark .tgMaterialIcon {
				font-size: 26px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeQuoteText {
				color: var(--tg-color-body-dark);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeQuoteText p {
				margin-top: 0;
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeQuoteText p:last-child {
				margin-bottom: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeAuthor {
				margin-top: var(--tg-space-3);
				color: var(--tg-color-primary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGallery {
				position: relative;
				min-height: 250px;
				padding: var(--tg-space-3);
				display: grid;
				grid-template-columns: repeat(2, minmax(0, 1fr));
				grid-template-rows: repeat(2, minmax(0, 1fr));
				gap: var(--tg-space-2);
				background:
					radial-gradient(circle at 78% 22%, color-mix(in srgb, var(--tg-brand-current-accent) 14%, transparent) 0%, transparent 34%),
					var(--tg-color-bg-light);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGalleryImage {
				position: relative;
				border-radius: var(--tg-radius-sm);
				overflow: hidden;
				background: var(--tg-color-primary);
				min-width: 0;
				min-height: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGalleryImage img {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: cover;
				object-position: center;
				filter: saturate(1.04) contrast(1.02);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGalleryOverlay {
				position: absolute;
				inset: 0;
				background:
					linear-gradient(180deg, rgba(11, 12, 16, 0.02), rgba(11, 12, 16, 0.16));
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeCountBubble {
				position: absolute;
				left: 50%;
				top: 50%;
				z-index: 5;
				transform: translate(-50%, -50%);
				min-width: 132px;
				padding: var(--tg-space-3);
				border-radius: var(--tg-radius-md);
				background: var(--tg-color-secondary);
				color: var(--tg-color-primary);
				box-shadow: var(--tg-shadow-soft);
				text-align: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeCountBubble strong {
				display: block;
				color: var(--tg-color-primary);
				line-height: 1;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeCountBubble span {
				display: block;
				margin-top: var(--tg-space-1);
				color: var(--tg-color-body);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGalleryFallback {
				position: relative;
				grid-column: 1 / -1;
				grid-row: 1 / -1;
				display: flex;
				align-items: center;
				justify-content: center;
				padding: var(--tg-space-5);
				text-align: center;
				background:
					radial-gradient(circle at 30% 30%, color-mix(in srgb, var(--tg-brand-current-accent) 18%, transparent) 0%, transparent 34%),
					linear-gradient(135deg, var(--tg-color-bg-light), var(--tg-color-secondary));
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeFallbackIcon {
				width: 68px;
				height: 68px;
				margin: 0 auto var(--tg-space-3);
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeFallbackIcon .tgMaterialIcon {
				font-size: 34px;
			}

			@media (max-width: 1100px) {
				#<?php echo esc_attr($section_id); ?>.tgBrandTrustBadgeHasQuote .tgBrandTrustBadgeCard,
				#<?php echo esc_attr($section_id); ?>.tgBrandTrustBadgeNoQuote .tgBrandTrustBadgeCard {
					grid-template-columns: repeat(2, minmax(0, 1fr));
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgePanel:nth-child(3),
				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGallery {
					grid-column: 1 / -1;
					border-left: 0;
					border-top: 1px solid var(--tg-color-border);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGallery {
					min-height: 340px;
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?>.tgBrandTrustBadgeHasQuote .tgBrandTrustBadgeCard,
				#<?php echo esc_attr($section_id); ?>.tgBrandTrustBadgeNoQuote .tgBrandTrustBadgeCard {
					grid-template-columns: 1fr;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgePanel {
					min-height: auto;
					padding: var(--tg-space-4);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgePanel + .tgBrandTrustBadgePanel,
				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgePanel:nth-child(3),
				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGallery {
					border-left: 0;
					border-top: 1px solid var(--tg-color-border);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeQuote {
					grid-template-columns: 1fr;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeGallery {
					min-height: 360px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandTrustBadgeCountBubble {
					min-width: 118px;
				}
			}

		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tgBrandTrustBadge<?php echo esc_attr($has_quote_class); ?>">
			<div class="tgBrandSectionInner">

				<div class="tgBrandTrustBadgeCard">

					<div class="tgBrandTrustBadgePanel">
						<?php if (!empty($atts['label'])) : ?>
							<div class="tgBrandTrustBadgeLabel">
								<span class="tgTypeLabel tgLabelPill">
									<?php echo esc_html($atts['label']); ?>
								</span>
							</div>
						<?php endif; ?>

						<?php if (!empty($rating)) : ?>
							<h2 class="tgTypeHeadingLg tgBrandTrustBadgeRatingValue">
								<?php echo esc_html($rating); ?>
							</h2>
						<?php endif; ?>

						<div class="tgBrandTrustBadgeStars" aria-label="<?php echo esc_attr($rating ? $rating . ' star rating' : 'Star rating'); ?>">
							<span class="tgMaterialIcon" aria-hidden="true">star</span>
							<span class="tgMaterialIcon" aria-hidden="true">star</span>
							<span class="tgMaterialIcon" aria-hidden="true">star</span>
							<span class="tgMaterialIcon" aria-hidden="true">star</span>
							<span class="tgMaterialIcon" aria-hidden="true">star</span>
						</div>

						<?php if (!empty($review_count)) : ?>
							<div class="tgTypeComponentParagraph tgBrandTrustBadgeReviewCount">
								<?php echo esc_html('(' . $review_count . ' Reviews)'); ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="tgBrandTrustBadgePanel">
						<div class="tgBrandTrustBadgeSource">
							<span class="tgBrandTrustBadgeSourceIcon" aria-hidden="true">
								<span class="tgMaterialIcon">verified</span>
							</span>

							<div>
								<h3 class="tgTypeComponentHeading tgBrandTrustBadgeSourceTitle">
									<?php echo esc_html($review_source); ?>
								</h3>

								<div class="tgTypeComponentParagraph tgBrandTrustBadgeSourceText">
									Verified reviews from real customers.
								</div>
							</div>
						</div>
					</div>

					<?php if (!empty($quote)) : ?>
						<div class="tgBrandTrustBadgePanel">
							<div class="tgBrandTrustBadgeQuote">
								<span class="tgBrandTrustBadgeQuoteMark" aria-hidden="true">
									<span class="tgMaterialIcon">format_quote</span>
								</span>

								<div>
									<div class="tgTypeComponentParagraph tgBrandTrustBadgeQuoteText">
										<?php echo wp_kses_post(wpautop($quote)); ?>
									</div>

									<?php if (!empty($author)) : ?>
										<div class="tgTypeSubLabel tgBrandTrustBadgeAuthor">
											— <?php echo esc_html($author); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endif; ?>

					<div class="tgBrandTrustBadgeGallery">
						<?php if (!empty($gallery_images)) : ?>
							<?php foreach ($gallery_images as $image) : ?>
								<div class="tgBrandTrustBadgeGalleryImage">
									<img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" loading="lazy" decoding="async">
									<span class="tgBrandTrustBadgeGalleryOverlay" aria-hidden="true"></span>
								</div>
							<?php endforeach; ?>

							<?php if (!empty($customer_count_display)) : ?>
								<div class="tgBrandTrustBadgeCountBubble">
									<strong class="tgTypeComponentHeading">
										<?php echo esc_html($customer_count_display); ?>
									</strong>
									<span class="tgTypeSubLabel">
										Happy customers
									</span>
								</div>
							<?php endif; ?>
						<?php else : ?>
							<div class="tgBrandTrustBadgeGalleryFallback">
								<div>
									<span class="tgBrandTrustBadgeFallbackIcon" aria-hidden="true">
										<span class="tgMaterialIcon">diversity_1</span>
									</span>

									<h3 class="tgTypeComponentHeading">
										Trusted by customers
									</h3>

									<?php if (!empty($customer_count_display)) : ?>
										<div class="tgTypeComponentParagraph">
											<?php echo esc_html($customer_count_display); ?> happy customers and counting.
										</div>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>

				</div>

			</div>
		</section>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tg_brand_trust_badge', 'tg_brand_trust_badge_shortcode');
add_shortcode('tg_brand_trust_badges', 'tg_brand_trust_badge_shortcode');
