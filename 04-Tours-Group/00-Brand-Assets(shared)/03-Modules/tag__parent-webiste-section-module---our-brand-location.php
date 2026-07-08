<?php

/**
 * Section Module - Our Brand Location
 */
/**
 * Tours Group - Our Brand Location Section
 * Shortcode: [tg_brand_location]
 *
 * Pulls from Our Brand CPT:
 * - tour_address
 * - tour_map
 * - map_latitude
 * - map_longitude
 * - location_context
 * - review_rating
 * - review_count
 * - hero_image
 *
 * Usage:
 * [tg_brand_location]
 * [tg_brand_location id="123"]
 * [tg_brand_location slug="aquaduck-gold-coast"]
 * [tg_brand_location heading="Where Our Journey Begins"]
 * [tg_brand_location label="Our Location"]
 */

if (!function_exists('tg_brand_location_resolve_post_id')) {
	function tg_brand_location_resolve_post_id($atts) {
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

if (!function_exists('tg_brand_location_normalise_meta_value')) {
	function tg_brand_location_normalise_meta_value($value) {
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

if (!function_exists('tg_brand_location_get_first_meta')) {
	function tg_brand_location_get_first_meta($post_id, $keys) {
		foreach ((array) $keys as $key) {
			$value = tg_brand_location_normalise_meta_value(get_post_meta($post_id, $key, true));

			if ($value !== '') {
				return $value;
			}
		}

		return '';
	}
}

if (!function_exists('tg_brand_location_get_accent_colour')) {
	function tg_brand_location_get_accent_colour($post_id) {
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

if (!function_exists('tg_brand_location_extract_iframe_src')) {
	function tg_brand_location_extract_iframe_src($embed) {
		if (empty($embed)) {
			return '';
		}

		if (preg_match('/src=["\']([^"\']+)["\']/i', $embed, $matches)) {
			return esc_url_raw($matches[1]);
		}

		if (filter_var($embed, FILTER_VALIDATE_URL)) {
			return esc_url_raw($embed);
		}

		return '';
	}
}

if (!function_exists('tg_brand_location_format_review_count')) {
	function tg_brand_location_format_review_count($count) {
		$count = trim((string) $count);

		if ($count === '' || !is_numeric($count)) {
			return '';
		}

		return number_format_i18n((float) $count, 0);
	}
}

if (!function_exists('tg_brand_location_shortcode')) {
	function tg_brand_location_shortcode($atts) {
		$atts = shortcode_atts([
			'id'      => '',
			'slug'    => '',
			'label'   => 'Location',
			'heading' => 'Where the Journey Begins',
			'intro'   => '',
			'height'  => '520px',
		], $atts, 'tg_brand_location');

		$post_id = tg_brand_location_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title = get_the_title($post_id);

		$address = tg_brand_location_get_first_meta($post_id, [
			'tour_address',
			'address',
			'brand_address',
			'location_address',
			'business_address',
		]);

		$latitude = tg_brand_location_get_first_meta($post_id, [
			'map_latitude',
			'latitude',
			'lat',
			'brand_latitude',
			'location_latitude',
		]);

		$longitude = tg_brand_location_get_first_meta($post_id, [
			'map_longitude',
			'longitude',
			'lng',
			'long',
			'brand_longitude',
			'location_longitude',
		]);

		$intro = trim((string) $atts['intro']);

		if ($intro === '') {
			$intro = tg_brand_location_get_first_meta($post_id, [
				'location_context',
				'brand_location_context',
				'location_intro',
				'location_description',
				'map_context',
			]);
		}

		$map_embed = tg_brand_location_get_first_meta($post_id, [
			'tour_map',
			'map_embed',
			'google_map_embed',
			'google_maps_embed',
			'location_map_embed',
			'map_iframe',
		]);

		$map_src = tg_brand_location_extract_iframe_src($map_embed);

		if (!$map_src && $latitude !== '' && $longitude !== '') {
			$map_src = 'https://www.google.com/maps?q=' . rawurlencode($latitude . ',' . $longitude) . '&output=embed';
		}

		if (!$map_src && $address !== '') {
			$map_src = 'https://www.google.com/maps?q=' . rawurlencode($address) . '&output=embed';
		}

		$map_link = '';

		if ($latitude !== '' && $longitude !== '') {
			$map_link = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($latitude . ',' . $longitude);
		} elseif ($address !== '') {
			$map_link = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address);
		}

		$review_rating = tg_brand_location_get_first_meta($post_id, [
			'review_rating',
			'rating',
			'brand_rating',
		]);

		$review_count = tg_brand_location_format_review_count(tg_brand_location_get_first_meta($post_id, [
			'review_count',
			'rating_count',
			'brand_review_count',
		]));

		$hero_image_id  = absint(get_post_meta($post_id, 'hero_image', true));
		$hero_image_url = $hero_image_id ? wp_get_attachment_image_url($hero_image_id, 'medium_large') : '';

		if ($address === '' && $latitude === '' && $longitude === '' && $map_src === '' && $intro === '') {
			return '';
		}

		$brand_colours = tg_brand_location_get_accent_colour($post_id);
		$accent_colour = $brand_colours['accent'];
		$accent_text   = $brand_colours['text'];

		$section_id = 'tgBrandLocation_' . wp_rand(1000, 9999);
		$map_height = preg_match('/^\d+(px|vh|vw|%)$/', $atts['height']) ? $atts['height'] : '520px';

		ob_start();
		?>

		<style id="<?php echo esc_attr($section_id); ?>_styles">
			#<?php echo esc_attr($section_id); ?> {
				--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>;
				--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
				position: relative;
				background: transparent;
				color: var(--tg-color-primary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationLayout {
				display: grid;
				grid-template-columns: minmax(280px, 0.78fr) minmax(0, 1.22fr);
				gap: clamp(36px, 6vw, 84px);
				align-items: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationContent {
				display: flex;
				flex-direction: column;
				align-items: flex-start;
				min-width: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandSectionLabel {
				margin-bottom: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationTitle {
				margin: 0;
				max-width: 560px;
				color: var(--tg-color-primary);
				line-height: 1.02;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationDetails {
				display: grid;
				gap: var(--tg-space-3);
				margin-top: var(--tg-space-4);
				width: 100%;
				max-width: 560px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationDetail {
				display: grid;
				grid-template-columns: 54px minmax(0, 1fr);
				gap: var(--tg-space-3);
				align-items: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationIcon {
				width: 54px;
				height: 54px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: color-mix(in srgb, var(--tg-brand-current-accent) 13%, var(--tg-color-secondary));
				color: var(--tg-brand-current-accent);
				flex-shrink: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationIcon .tgMaterialIcon {
				font-size: 27px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationDetailText {
				color: var(--tg-color-body);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationDetailText p {
				margin: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationIntro {
				margin-top: var(--tg-space-4);
				max-width: 560px;
				color: var(--tg-color-body);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationIntro p {
				margin-top: 0;
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationIntro p:last-child {
				margin-bottom: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationAction {
				margin-top: var(--tg-space-5);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapWrap {
				position: relative;
				min-width: 0;
				padding-bottom: 58px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapCard {
				position: relative;
				min-height: <?php echo esc_attr($map_height); ?>;
				border-radius: var(--tg-radius-sm);
				overflow: hidden;
				background: var(--tg-color-bg-light);
				border: 2px solid var(--tg-color-border);
				box-shadow:
					0 26px 70px rgba(0, 0, 0, 0.12),
					0 0 0 8px rgba(255, 255, 255, 0.78);
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapCard iframe {
				position: absolute;
				inset: 0;
				width: 100%;
				height: 100%;
				border: 0;
				display: block;
				filter: saturate(0.92) contrast(0.98);
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapFallback {
				position: absolute;
				inset: 0;
				display: flex;
				align-items: center;
				justify-content: center;
				padding: var(--tg-space-5);
				background: var(--tg-color-bg-light);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapFallbackInner {
				max-width: 420px;
				text-align: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapFallbackInner .tgBrandLocationIcon {
				margin: 0 auto var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingCard {
				position: absolute;
				left: clamp(20px, 3vw, 42px);
				bottom: 0;
				z-index: 5;
				width: min(470px, calc(100% - 40px));
				padding: 24px 28px;
				border-radius: var(--tg-radius-sm);
				background: rgba(255, 255, 255, 0.96);
				border: 1px solid rgba(255, 255, 255, 0.85);
				box-shadow: 0 22px 52px rgba(0, 0, 0, 0.15);
				backdrop-filter: blur(14px);
				-webkit-backdrop-filter: blur(14px);
				left: -24px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingInner {
				display: grid;
				grid-template-columns: 92px minmax(0, 1fr);
				gap: 18px;
				align-items: start;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingMedia {
				width: 92px;
				height: 92px;
				border-radius: 999px;
				overflow: hidden;
				background: color-mix(in srgb, var(--tg-brand-current-accent) 10%, var(--tg-color-bg-light));
				flex-shrink: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingMedia img {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: cover;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingMediaFallback {
				width: 100%;
				height: 100%;
				display: flex;
				align-items: center;
				justify-content: center;
				color: var(--tg-brand-current-accent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingMediaFallback .tgMaterialIcon {
				font-size: 34px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingTitle {
				margin: 0 0 8px;
				color: var(--tg-color-primary);
				line-height: 1.2;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingAddress {
				color: var(--tg-color-body);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingAddress p {
				margin: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationReviewLine {
				display: flex;
				flex-wrap: wrap;
				align-items: center;
				gap: 8px;
				margin-top: 12px;
				color: var(--tg-color-primary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationReviewRating {
				font-weight: 600;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationReviewStars {
				display: inline-flex;
				align-items: center;
				gap: 1px;
				color: #f5a623;
				line-height: 1;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationReviewStars span {
				font-size: 18px;
				line-height: 1;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationReviewCount {
				color: var(--tg-brand-current-accent);
				font-weight: 700;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationReviewInfo {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				margin-left: 2px;
				color: var(--tg-color-body);
				opacity: 0.85;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandLocationReviewInfo .tgMaterialIcon {
				font-size: 20px;
				line-height: 1;
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandLocationLayout {
					grid-template-columns: 1fr;
					gap: var(--tg-space-6);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationContent {
					max-width: 760px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapCard {
					min-height: 430px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapWrap {
					padding-bottom: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingCard {
					position: relative;
					left: auto;
					bottom: auto;
					margin: -72px var(--tg-space-4) 0;
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandLocationLayout {
					gap: var(--tg-space-5);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationTitle {
					line-height: 1.05;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationDetail {
					grid-template-columns: 46px minmax(0, 1fr);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationIcon {
					width: 46px;
					height: 46px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationMapCard {
					min-height: 330px;
					border-radius: var(--tg-radius-lg);
					box-shadow:
						0 18px 48px rgba(0, 0, 0, 0.10),
						0 0 0 5px rgba(255, 255, 255, 0.76);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingCard {
					width: auto;
					margin: -44px var(--tg-space-3) 0;
					padding: 18px;
					border-radius: 20px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingInner {
					grid-template-columns: 76px minmax(0, 1fr);
					gap: 14px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandLocationFloatingMedia {
					width: 76px;
					height: 76px;
				}
			}
		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tgBrandLocation">
			<div class="tgBrandSectionInner">

				<div class="tgBrandLocationLayout">

					<div class="tgBrandLocationContent tgReveal">

						<?php if (!empty($atts['label'])) : ?>
							<div class="tgBrandSectionLabel tgRevealKicker">
								<span class="tgTypeLabel tgLabelPill">
									<?php echo esc_html($atts['label']); ?>
								</span>
							</div>
						<?php endif; ?>

						<?php if (!empty($atts['heading'])) : ?>
							<h2 class="tgBrandLocationTitle tgTypeHeadingLg tgRevealTitle">
								<?php echo esc_html($atts['heading']); ?>
							</h2>
						<?php endif; ?>

						<?php if (!empty($address)) : ?>
							<div class="tgBrandLocationDetails tgRevealText">
								<div class="tgBrandLocationDetail">
									<span class="tgBrandLocationIcon" aria-hidden="true">
										<span class="tgMaterialIcon">location_on</span>
									</span>

									<div class="tgTypeComponentParagraph tgBrandLocationDetailText">
										<?php echo wp_kses_post(wpautop($address)); ?>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if (!empty($intro)) : ?>
							<div class="tgTypeComponentParagraph tgBrandLocationIntro tgRevealText">
								<?php echo wp_kses_post(wpautop($intro)); ?>
							</div>
						<?php endif; ?>

						<?php if (!empty($map_link)) : ?>
							<div class="tgBrandLocationAction tgRevealAction">
								<a class="tgActionLinkItem tgTypeTextButton" href="<?php echo esc_url($map_link); ?>" target="_blank" rel="noopener">
									<span class="tgActionLinkIcon tgMaterialIcon" aria-hidden="true">arrow_forward</span>
									<span class="tgActionLinkText">View Map</span>
								</a>
							</div>
						<?php endif; ?>

					</div>

					<div class="tgBrandLocationMapWrap">

						<div class="tgBrandLocationMapCard" aria-label="<?php echo esc_attr($title . ' location map'); ?>">
							<?php if (!empty($map_src)) : ?>
								<iframe
									src="<?php echo esc_url($map_src); ?>"
									loading="lazy"
									referrerpolicy="no-referrer-when-downgrade"
									allowfullscreen
									title="<?php echo esc_attr($title . ' location map'); ?>"
								></iframe>
							<?php else : ?>
								<div class="tgBrandLocationMapFallback">
									<div class="tgBrandLocationMapFallbackInner">
										<span class="tgBrandLocationIcon" aria-hidden="true">
											<span class="tgMaterialIcon">location_on</span>
										</span>

										<h3 class="tgTypeComponentHeading">
											<?php echo esc_html($title); ?>
										</h3>

										<?php if (!empty($address)) : ?>
											<div class="tgTypeComponentParagraph tgBrandLocationDetailText">
												<?php echo wp_kses_post(wpautop($address)); ?>
											</div>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="tgBrandLocationFloatingCard">
							<div class="tgBrandLocationFloatingInner">

								<div class="tgBrandLocationFloatingMedia">
									<?php if (!empty($hero_image_url)) : ?>
										<img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr($title); ?>">
									<?php else : ?>
										<div class="tgBrandLocationFloatingMediaFallback" aria-hidden="true">
											<span class="tgMaterialIcon">directions_boat</span>
										</div>
									<?php endif; ?>
								</div>

								<div>
									<h3 class="tgBrandLocationFloatingTitle tgTypeComponentHeading">
										<?php echo esc_html($title); ?>
									</h3>

									<?php if (!empty($address)) : ?>
										<div class="tgTypeComponentParagraph tgBrandLocationFloatingAddress">
											<?php echo wp_kses_post(wpautop($address)); ?>
										</div>
									<?php endif; ?>

									<?php if ($review_rating !== '' || $review_count !== '') : ?>
										<div class="tgTypeSmall tgBrandLocationReviewLine">
											<?php if ($review_rating !== '') : ?>
												<span class="tgBrandLocationReviewRating"><?php echo esc_html($review_rating); ?></span>
												<span class="tgBrandLocationReviewStars" aria-hidden="true">
													<span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
												</span>
											<?php endif; ?>

											<?php if ($review_count !== '') : ?>
												<span class="tgBrandLocationReviewCount">
													(<?php echo esc_html($review_count); ?>)
												</span>
											<?php endif; ?>

											<span class="tgBrandLocationReviewInfo" aria-hidden="true">
												<span class="tgMaterialIcon">info</span>
											</span>
										</div>
									<?php endif; ?>
								</div>

							</div>
						</div>

					</div>

				</div>

			</div>
		</section>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tg_brand_location', 'tg_brand_location_shortcode');
