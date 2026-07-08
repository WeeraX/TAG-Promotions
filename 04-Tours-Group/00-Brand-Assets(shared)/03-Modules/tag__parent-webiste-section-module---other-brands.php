<?php

/**
 * Section Module - Other Brands
 */
/**
 * Tours Group - Other Brands Showcase Section
 * Shortcode: [tg_brand_other_brands]
 *
 * Shows other Our Brand CPT entries so users can jump between brand showcase pages.
 *
 * Usage:
 * [tg_brand_other_brands]
 * [tg_brand_other_brands id="123"]
 * [tg_brand_other_brands slug="southern-cross-tours"]
 * [tg_brand_other_brands heading="Explore Our Other Brands"]
 * [tg_brand_other_brands limit="4"]
 */

if (!function_exists('tg_brand_other_brands_resolve_post_id')) {
	function tg_brand_other_brands_resolve_post_id($atts) {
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

if (!function_exists('tg_brand_other_brands_get_first_meta')) {
	function tg_brand_other_brands_get_first_meta($post_id, $keys) {
		foreach ((array) $keys as $key) {
			$value = get_post_meta($post_id, $key, true);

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

				$value = !empty($flat) ? reset($flat) : '';
			}

			$value = trim((string) $value);

			if ($value !== '') {
				return $value;
			}
		}

		return '';
	}
}

if (!function_exists('tg_brand_other_brands_get_image_url')) {
	function tg_brand_other_brands_get_image_url($post_id, $keys, $size = 'large') {
		foreach ((array) $keys as $key) {
			$value = get_post_meta($post_id, $key, true);

			if (is_array($value)) {
				if (!empty($value['ID'])) {
					$value = $value['ID'];
				} elseif (!empty($value['id'])) {
					$value = $value['id'];
				} elseif (!empty($value['url'])) {
					return esc_url_raw($value['url']);
				} else {
					$value = reset($value);
				}
			}

			if (is_numeric($value)) {
				$url = wp_get_attachment_image_url(absint($value), $size);

				if ($url) {
					return $url;
				}
			}

			if (is_string($value) && filter_var($value, FILTER_VALIDATE_URL)) {
				return esc_url_raw($value);
			}
		}

		$featured = get_the_post_thumbnail_url($post_id, $size);

		return $featured ? $featured : '';
	}
}

if (!function_exists('tg_brand_other_brands_get_accent_colour')) {
	function tg_brand_other_brands_get_accent_colour($post_id) {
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

if (!function_exists('tg_brand_other_brands_get_brands')) {
	function tg_brand_other_brands_get_brands($current_id, $limit) {
		$query = new WP_Query([
			'post_type'      => 'our-brand',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'post__not_in'   => [$current_id],
			'orderby'        => [
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			],
		]);

		$brands = [];

		if ($query->have_posts()) {
			foreach ($query->posts as $post) {
				$post_id = absint($post->ID);

				$intro = tg_brand_other_brands_get_first_meta($post_id, [
					'brand_short_intro',
					'short_intro',
					'brand_intro',
					'brand_overview',
					'overview',
				]);

				$slogan = tg_brand_other_brands_get_first_meta($post_id, [
					'brand_slogan',
					'slogan',
					'tagline',
					'brand_tagline',
				]);

				$image = tg_brand_other_brands_get_image_url($post_id, [
					'hero_image',
					'brand_hero_image',
					'brand_image',
					'featured_image',
				], 'large');

				$logo = tg_brand_other_brands_get_image_url($post_id, [
					'brand_logo_light',
					'logo_light',
					'brand_logo',
					'logo',
				], 'medium');

				$colours = tg_brand_other_brands_get_accent_colour($post_id);

				$slug  = !empty($post->post_name) ? strtolower($post->post_name) : '';
				$title = !empty($post->post_title) ? strtolower($post->post_title) : '';
				$match = $slug . ' ' . $title;

				$is_sunshine_coast = (
					strpos($match, 'sunshine-coast') !== false ||
					strpos($match, 'sunshine coast') !== false ||
					strpos($match, 'mooloolaba') !== false
				);

				$is_quackduck = (
					strpos($match, 'quack') !== false ||
					strpos($match, 'qrd') !== false
				);

				$brands[] = [
					'id'                => $post_id,
					'title'             => get_the_title($post_id),
					'url'               => get_permalink($post_id),
					'intro'             => $intro,
					'slogan'            => $slogan,
					'image'             => $image,
					'logo'              => $logo,
					'accent'            => $colours['accent'],
					'text'              => $colours['text'],
					'is_sunshine_coast' => $is_sunshine_coast,
					'is_quackduck'      => $is_quackduck,
				];
			}
		}

		wp_reset_postdata();

		usort($brands, function ($a, $b) {
			if ($a['is_sunshine_coast'] && !$b['is_sunshine_coast']) {
				return 1;
			}

			if (!$a['is_sunshine_coast'] && $b['is_sunshine_coast']) {
				return -1;
			}

			return 0;
		});

		$limit = absint($limit);

		if ($limit > 0) {
			$brands = array_slice($brands, 0, $limit);
		}

		return $brands;
	}
}

if (!function_exists('tg_brand_other_brands_shortcode')) {
	function tg_brand_other_brands_shortcode($atts) {
		$atts = shortcode_atts([
			'id'          => '',
			'slug'        => '',
			'label'       => 'Explore More',
			'heading'     => 'Explore the Tours Group Family',
			'intro'       => 'One group, many ways to experience South East Queensland. Discover our other brands across sightseeing, adventure, nature and family-friendly tours.',
			'limit'       => '4',
			'button_text' => 'View Brand',
		], $atts, 'tg_brand_other_brands');

		$current_id = tg_brand_other_brands_resolve_post_id($atts);

		if (!$current_id) {
			return '';
		}

		$brands = tg_brand_other_brands_get_brands($current_id, $atts['limit']);

		if (empty($brands)) {
			return '';
		}

		$current_colours = tg_brand_other_brands_get_accent_colour($current_id);
		$accent_colour   = $current_colours['accent'];
		$accent_text     = $current_colours['text'];

		$section_id = 'tgBrandOtherBrands_' . wp_rand(1000, 9999);

		ob_start();
		?>

		<style id="<?php echo esc_attr($section_id); ?>_styles">
			#<?php echo esc_attr($section_id); ?> {
				--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>;
				--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
				position: relative;
				background:
					radial-gradient(circle at 88% 12%, color-mix(in srgb, var(--tg-brand-current-accent) 16%, transparent) 0%, transparent 34%),
					linear-gradient(180deg, var(--tg-color-primary) 0%, var(--tg-color-dark-soft) 100%);
				color: var(--tg-color-secondary);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?>::before {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				top: 0;
				height: 1px;
				background: linear-gradient(90deg, transparent, color-mix(in srgb, var(--tg-brand-current-accent) 56%, transparent), transparent);
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandsHeader {
				margin-bottom: clamp(32px, 5vw, 72px);
				display: flex;
				flex-direction: column;
				align-items: flex-start;
				justify-content: flex-start;
				gap: 12px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandsLabel {
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandsTitle {
				margin: 0;
				color: var(--tg-color-secondary);
				max-width: 720px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandsIntro {
				color: color-mix(in srgb, var(--tg-color-secondary) 76%, transparent);
				max-width: 460px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandsGrid {
				display: grid;
				grid-template-columns: repeat(2, minmax(0, 1fr));
				gap: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:first-child {
				grid-column: auto;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard {
				--tg-card-accent: var(--tg-brand-current-accent);
				--tg-card-accent-text: var(--tg-brand-current-accent-text);
				position: relative;
				min-height: 420px;
				display: flex;
				align-items: flex-end;
				border-radius: var(--tg-radius-sm);
				overflow: hidden;
				background: var(--tg-color-primary);
				border: 1px solid var(--tg-brand-current-accent);
				box-shadow: var(--tg-shadow-dark);
				text-decoration: none;
				isolation: isolate;
				transition:
					border-color var(--tg-transition-fast),
					box-shadow var(--tg-transition-fast);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:hover,
			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:focus {
				border-color: var(--tg-card-accent);
				box-shadow: 0 30px 90px color-mix(in srgb, var(--tg-card-accent) 24%, rgba(0, 0, 0, 0.32));
			}
		
			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandMedia {
				position: absolute;
				inset: 0;
				z-index: 1;
				background: rgba(253, 253, 253, 0.08);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandMedia img {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: cover;
				object-position: center;
				transform: scale(1.01);
				transition:
					transform var(--tg-transition-slow),
					filter var(--tg-transition-slow);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:hover .tgBrandOtherBrandMedia img,
			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:focus .tgBrandOtherBrandMedia img {
				transform: scale(1.07);
				filter: saturate(1.08);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandOverlay {
				position: absolute;
				inset: 0;
				z-index: 2;
				background:
					linear-gradient(180deg, rgba(0, 0, 0, 0.10) 0%, rgba(0, 0, 0, 0.42) 42%, rgba(0, 0, 0, 0.90) 100%),
					linear-gradient(135deg, color-mix(in srgb, var(--tg-card-accent) 18%, transparent) 0%, transparent 46%);
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandContent {
				position: relative;
				z-index: 3;
				width: 100%;
				min-height: 420px;
				padding: clamp(22px, 3vw, 36px);
				display: flex;
				flex-direction: column;
				justify-content: space-between;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandTop {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: var(--tg-space-3);
				margin-bottom: var(--tg-space-5);
			}
		
			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandBody {
				width: 100%;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandLogo {
				width: auto;
				max-width: 148px;
				max-height: 46px;
				display: block;
				object-fit: contain;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandMark {
				width: 42px;
				height: 42px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: color-mix(in srgb, var(--tg-color-secondary) 18%, transparent);
				color: var(--tg-color-secondary);
				border: 1px solid color-mix(in srgb, var(--tg-color-secondary) 28%, transparent);
				backdrop-filter: blur(14px);
				-webkit-backdrop-filter: blur(14px);
				box-shadow: 0 16px 34px rgba(0, 0, 0, 0.22);
				flex-shrink: 0;
				transform: translateX(0);
				transition:
					transform var(--tg-transition-fast),
					background var(--tg-transition-fast),
					color var(--tg-transition-fast),
					border-color var(--tg-transition-fast),
					box-shadow var(--tg-transition-fast);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandMark .tgMaterialIcon {
				font-size: 22px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:hover .tgBrandOtherBrandMark,
			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:focus .tgBrandOtherBrandMark {
				transform: translateX(4px);
				background: var(--tg-card-accent);
				color: var(--tg-card-accent-text, var(--tg-color-secondary));
				border-color: var(--tg-card-accent);
				box-shadow: 0 18px 38px color-mix(in srgb, var(--tg-card-accent) 32%, transparent);
			}
		
			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandPill {
				display: inline-flex;
				align-items: center;
				width: fit-content;
				margin-bottom: var(--tg-space-3);
				padding: 4px 8px;
				border-radius: var(--tg-radius-sm);
				background: var(--tg-card-accent);
				color: var(--tg-card-accent-text, var(--tg-color-secondary));
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandTitle {
				margin: 0;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandIntro {
				margin-top: var(--tg-space-3);
				color: color-mix(in srgb, var(--tg-color-secondary) 76%, transparent);
				max-width: 520px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandAction {
				margin-top: var(--tg-space-4);
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandAction {
				margin-top: var(--tg-space-4);
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:hover .tgBrandOtherBrandAction,
			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:focus .tgBrandOtherBrandAction {
				color: var(--tg-card-accent);
			}
		
			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandFallback {
				width: 100%;
				height: 100%;
				display: flex;
				align-items: center;
				justify-content: center;
				background:
					radial-gradient(circle at 20% 20%, color-mix(in srgb, var(--tg-card-accent) 24%, transparent) 0%, transparent 34%),
					linear-gradient(135deg, rgba(253, 253, 253, 0.10), rgba(253, 253, 253, 0.02));
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandFallback .tgMaterialIcon {
				font-size: 52px;
				color: color-mix(in srgb, var(--tg-color-secondary) 40%, transparent);
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandsHeader {
					grid-template-columns: 1fr;
					gap: var(--tg-space-4);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandsGrid {
					grid-template-columns: repeat(2, minmax(0, 1fr));
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:first-child {
					grid-column: auto;
				}
			}
			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandsGrid {
					grid-template-columns: 1fr;
					gap: var(--tg-space-3);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard,
				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandCard:first-child {
					grid-column: auto;
					min-height: 380px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandTop {
					margin-bottom: 72px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandContent {
					padding: var(--tg-space-4);
				}
				#<?php echo esc_attr($section_id); ?> .tgBrandOtherBrandContent {
					min-height: 380px;
				}
			}
		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tgBrandOtherBrands">
			<div class="tgBrandSectionInner">

				<header class="tgBrandOtherBrandsHeader tgReveal">
					<div>
						<?php if (!empty($atts['label'])) : ?>
							<div class="tgBrandOtherBrandsLabel tgRevealKicker">
								<span class="tgTypeLabel tgLabelPill">
									<?php echo esc_html($atts['label']); ?>
								</span>
							</div>
						<?php endif; ?>

						<h2 class="tgBrandOtherBrandsTitle tgTypeHeadingLg tgRevealTitle">
							<?php echo esc_html($atts['heading']); ?>
						</h2>
					</div>

					<?php if (!empty($atts['intro'])) : ?>
						<div class="tgBrandOtherBrandsIntro tgTypeHeadingLgParagraph tgRevealText">
							<?php echo wp_kses_post(wpautop($atts['intro'])); ?>
						</div>
					<?php endif; ?>
				</header>
				<div class="tgBrandOtherBrandsGrid">
					<?php foreach ($brands as $brand) : ?>
						<a
							class="tgBrandOtherBrandCard"
							href="<?php echo esc_url($brand['url']); ?>"
							style="--tg-card-accent: <?php echo esc_attr($brand['accent']); ?>; --tg-card-accent-text: <?php echo esc_attr($brand['text']); ?>;"
							aria-label="<?php echo esc_attr('View ' . $brand['title']); ?>"
						>
							<div class="tgBrandOtherBrandMedia" aria-hidden="true">
								<?php if (!empty($brand['image'])) : ?>
									<img src="<?php echo esc_url($brand['image']); ?>" alt="" loading="lazy" decoding="async">
								<?php else : ?>
									<div class="tgBrandOtherBrandFallback">
										<span class="tgMaterialIcon">travel_explore</span>
									</div>
								<?php endif; ?>
							</div>

							<div class="tgBrandOtherBrandOverlay" aria-hidden="true"></div>

							<div class="tgBrandOtherBrandContent">
								<div class="tgBrandOtherBrandTop">
									<?php if (!empty($brand['logo'])) : ?>
										<img class="tgBrandOtherBrandLogo" src="<?php echo esc_url($brand['logo']); ?>" alt="<?php echo esc_attr($brand['title']); ?>" loading="lazy" decoding="async">
									<?php else : ?>
										<span class="tgBrandOtherBrandPill tgTypeLabel">
											<?php echo esc_html($brand['title']); ?>
										</span>
									<?php endif; ?>

									<span class="tgBrandOtherBrandMark" aria-hidden="true">
										<span class="tgMaterialIcon">arrow_forward</span>
									</span>
								</div>

								<div class="tgBrandOtherBrandBody">
									<?php if (!empty($brand['is_quackduck'])) : ?>
										<div class="tgBrandOtherBrandPill tgTypeLabel">
											New to the Family
										</div>
									<?php elseif (!empty($brand['slogan'])) : ?>
										<div class="tgBrandOtherBrandPill tgTypeLabel">
											<?php echo esc_html($brand['slogan']); ?>
										</div>
									<?php endif; ?>

									<h3 class="tgBrandOtherBrandTitle tgTypeComponentHeading">
										<?php echo esc_html($brand['title']); ?>
									</h3>

									<?php if (!empty($brand['intro'])) : ?>
										<div class="tgBrandOtherBrandIntro tgTypeComponentParagraph">
											<?php echo esc_html(wp_trim_words($brand['intro'], 24)); ?>
										</div>
									<?php endif; ?>

									<span class="tgBrandOtherBrandAction tgActionLinkItem tgTypeTextButton">
										<span class="tgActionLinkText">
											<?php echo esc_html($atts['button_text']); ?>
										</span>
									</span>
								</div>
							</div>
						</a>
					<?php endforeach; ?>
				</div>

			</div>
		</section>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tg_brand_other_brands', 'tg_brand_other_brands_shortcode');
