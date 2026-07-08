<?php

/**
 * Section Module - Brand Hero 
 */
/**
 * Tours Group - Our Brand Hero Module
 * Shortcode: [tg_brand_hero]
 *
 * Structure:
 * Tagline
 * Heading
 * Intro
 * Buttons
 *
 * Usage:
 * [tg_brand_hero]
 * [tg_brand_hero id="123"]
 * [tg_brand_hero slug="aquaduck-gold-coast"]
 * [tg_brand_hero height="82vh"]
 * [tg_brand_hero show_bar="no"]
 */


if (!function_exists('tg_brand_hero_resolve_post_id')) {
	function tg_brand_hero_resolve_post_id($atts) {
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

if (!function_exists('tg_brand_hero_get_accent_colour')) {
	function tg_brand_hero_get_accent_colour($post_id) {
		$slug  = strtolower((string) get_post_field('post_name', $post_id));
		$title = strtolower((string) get_the_title($post_id));
		$text  = $slug . ' ' . $title;

		if (strpos($text, 'aquaduck') !== false) {
			return [
				'accent' => 'var(--tg-brand-aquaduck-red)',
				'text'   => 'var(--tg-color-secondary)',
			];
		}

		if (
			strpos($text, 'paradise-jet') !== false ||
			strpos($text, 'paradise jet') !== false ||
			strpos($text, 'pjb') !== false
		) {
			return [
				'accent' => 'var(--tg-brand-pjb-yellow)',
				'text'   => 'var(--tg-brand-pjb-black)',
			];
		}

		if (
			strpos($text, 'southern-cross') !== false ||
			strpos($text, 'southern cross') !== false ||
			strpos($text, 'sct') !== false
		) {
			return [
				'accent' => 'var(--tg-brand-sct-green)',
				'text'   => 'var(--tg-color-secondary)',
			];
		}

		if (
			strpos($text, 'quack') !== false ||
			strpos($text, 'qrd') !== false
		) {
			return [
				'accent' => 'var(--tg-brand-qrd-orange)',
				'text'   => 'var(--tg-color-secondary)',
			];
		}

		return [
			'accent' => 'var(--tg-color-blue)',
			'text'   => 'var(--tg-color-secondary)',
		];
	}
}

if (!function_exists('tg_brand_hero_shortcode')) {
	function tg_brand_hero_shortcode($atts) {
		$atts = shortcode_atts([
			'id'            => '',
			'slug'          => '',
			'height'        => '82vh',
			'show_buttons'  => 'yes',
			'show_bar'      => 'yes',
			'website_label' => 'Visit Website',
			'media_label'   => 'Media Library',
		], $atts, 'tg_brand_hero');

		$post_id = tg_brand_hero_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title       = get_the_title($post_id);
		$slogan      = get_post_meta($post_id, 'tour_slogan', true);
		$short_intro = get_post_meta($post_id, 'short_intro', true);

		$hero_image_id = absint(get_post_meta($post_id, 'hero_image', true));
		$logo_id       = absint(get_post_meta($post_id, 'brand_logo', true));
		$logo_light_id = absint(get_post_meta($post_id, 'brand_logo_light', true));

		$website_url = get_post_meta($post_id, 'business_website_url', true);
		$media_url   = get_post_meta($post_id, 'business_media_library_url', true);

		$tour_address  = get_post_meta($post_id, 'tour_address', true);
		$review_rating = get_post_meta($post_id, 'review_rating', true);
		$review_count  = get_post_meta($post_id, 'review_count', true);
		$review_source = get_post_meta($post_id, 'review_source', true);

		$hero_image_url = $hero_image_id ? wp_get_attachment_image_url($hero_image_id, 'full') : '';

		$logo_use_id = $logo_light_id ? $logo_light_id : $logo_id;
		$logo_url    = $logo_use_id ? wp_get_attachment_image_url($logo_use_id, 'medium') : '';

		$brand_colours = tg_brand_hero_get_accent_colour($post_id);
		$accent_colour = $brand_colours['accent'];
		$accent_text   = $brand_colours['text'];

		$show_buttons = strtolower($atts['show_buttons']) !== 'no';
		$show_bar     = strtolower($atts['show_bar']) !== 'no';

		$has_buttons = $show_buttons && (!empty($website_url) || !empty($media_url));
		$has_bar     = $show_bar && ($logo_url || $tour_address || $review_rating || $review_count || $review_source);

		ob_start();
		?>

		<section
			class="tgBrandHero"
			style="--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>; --tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>; --tg-brand-hero-height: <?php echo esc_attr($atts['height']); ?>;"
		>

			<div class="tgBrandHeroStage">

				<?php if ($hero_image_url) : ?>
					<div class="tgBrandHeroMedia tgMediaFill">
						<img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr($title); ?>">
					</div>
				<?php endif; ?>

				<div class="tgBrandHeroOverlay"></div>

				<div class="tgBrandHeroInner">

					<div class="tgBrandHeroContent tgReveal">

						<?php if (!empty($slogan)) : ?>
							<div class="tgBrandHeroTagline tgTypeLabel tgLabelPill tgRevealKicker">
								<?php echo esc_html($slogan); ?>
							</div>
						<?php endif; ?>

						<h1 class="tgBrandHeroTitle tgTypeDisplayHeading tgRevealTitle">
							<?php echo esc_html($title); ?>
						</h1>

						<?php if (!empty($short_intro)) : ?>
							<div class="tgBrandHeroIntro tgTypeDisplayParagraph tgRevealText">
								<?php echo wp_kses_post(wpautop($short_intro)); ?>
							</div>
						<?php endif; ?>

						<?php if ($has_buttons) : ?>
							<div class="tgBrandHeroActions tgRevealAction">

								<?php if (!empty($website_url)) : ?>
									<a class="tgAnimatedButton" href="<?php echo esc_url($website_url); ?>" target="_blank" rel="noopener">
										<span><?php echo esc_html($atts['website_label']); ?></span>
									</a>
								<?php endif; ?>

								<?php if (!empty($media_url)) : ?>
									<a class="tgAnimatedButton tgAnimatedButtonSecondary" href="<?php echo esc_url($media_url); ?>" target="_blank" rel="noopener">
										<span><?php echo esc_html($atts['media_label']); ?></span>
									</a>
								<?php endif; ?>

							</div>
						<?php endif; ?>

					</div>

				</div>

			</div>

			<?php if ($has_bar) : ?>
				<div class="tgBrandHeroBarWrap">
					<div class="tgBrandHeroBar <?php echo $logo_url ? 'tgBrandHeroBarHasLogo' : 'tgBrandHeroBarNoLogo'; ?>">

						<?php if ($logo_url) : ?>
							<div class="tgBrandHeroBarLogo">
								<img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($title); ?>">
							</div>
						<?php endif; ?>

						<?php if ($review_rating || $review_count || $review_source) : ?>
							<div class="tgBrandHeroBarItem">
								<div class="tgBrandHeroBarIcon">
									<span class="tgMaterialIcon" aria-hidden="true">star</span>
								</div>

								<div class="tgBrandHeroBarCopy">
									<div class="tgBrandHeroBarTitle tgTypeComponentHeading">
										<?php echo esc_html($review_rating ? $review_rating : 'Reviews'); ?>
									</div>

									<div class="tgBrandHeroBarText tgTypeComponentParagraph">
										<?php
										$review_parts = [];

										if ($review_count) {
											$review_parts[] = number_format_i18n(absint($review_count)) . ' reviews';
										}

										if ($review_source) {
											$review_parts[] = $review_source;
										}

										echo esc_html(!empty($review_parts) ? implode(' · ', $review_parts) : 'Guest feedback');
										?>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($tour_address) : ?>
							<div class="tgBrandHeroBarItem">
								<div class="tgBrandHeroBarIcon">
									<span class="tgMaterialIcon" aria-hidden="true">location_on</span>
								</div>

								<div class="tgBrandHeroBarCopy">
									<div class="tgBrandHeroBarTitle tgTypeComponentHeading">
										Location
									</div>

									<div class="tgBrandHeroBarText tgTypeComponentParagraph">
										<?php echo esc_html($tour_address); ?>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($website_url) : ?>
							<div class="tgBrandHeroBarItem tgBrandHeroBarItemWebsite">
								<div class="tgBrandHeroBarIcon">
									<span class="tgMaterialIcon" aria-hidden="true">open_in_new</span>
								</div>

								<div class="tgBrandHeroBarCopy">
									<div class="tgBrandHeroBarTitle tgTypeComponentHeading">
										Official Website
									</div>

									<div class="tgBrandHeroBarText tgBrandHeroBarTextWebsite tgTypeComponentParagraph">
										<?php
										$website_host = wp_parse_url($website_url, PHP_URL_HOST);
										$website_host = preg_replace('/^www\./i', '', (string) $website_host);

										echo esc_html($website_host);
										?>
									</div>
								</div>
							</div>
						<?php endif; ?>

					</div>
				</div>
			<?php endif; ?>

		</section>

		<?php
		return ob_get_clean();
	}

	add_shortcode('tg_brand_hero', 'tg_brand_hero_shortcode');
}
