<?php

/**
 * Section Module - Our Brand Product Images Gallery
 */
/**
 * Tours Group - Our Brand Product Images Gallery Section
 * Shortcode: [tg_brand_product_gallery]
 *
 * Pulls from Our Brand CPT:
 * - hero_image
 * - brand_gallery
 *
 * Usage:
 * [tg_brand_product_gallery]
 * [tg_brand_product_gallery id="123"]
 * [tg_brand_product_gallery slug="aquaduck-gold-coast"]
 * [tg_brand_product_gallery limit="8"]
 * [tg_brand_product_gallery include_hero="no"]
 */

if (!function_exists('tg_brand_product_gallery_resolve_post_id')) {
	function tg_brand_product_gallery_resolve_post_id($atts) {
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

if (!function_exists('tg_brand_product_gallery_get_gallery_ids')) {
	function tg_brand_product_gallery_get_gallery_ids($post_id) {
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

if (!function_exists('tg_brand_product_gallery_get_accent_colour')) {
	function tg_brand_product_gallery_get_accent_colour($post_id) {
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

if (!function_exists('tg_brand_product_gallery_shortcode')) {
	function tg_brand_product_gallery_shortcode($atts) {
		$atts = shortcode_atts([
			'id'           => '',
			'slug'         => '',
			'label'        => '',
			'heading'      => '',
			'intro'        => '',
			'limit'        => '10',
			'include_hero' => 'yes',
		], $atts, 'tg_brand_product_gallery');

		$post_id = tg_brand_product_gallery_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title  = get_the_title($post_id);
		$slogan = get_post_meta($post_id, 'tour_slogan', true);

		$hero_image_id = absint(get_post_meta($post_id, 'hero_image', true));
		$gallery_ids   = tg_brand_product_gallery_get_gallery_ids($post_id);

		if (strtolower($atts['include_hero']) !== 'no' && $hero_image_id) {
			array_unshift($gallery_ids, $hero_image_id);
		}

		$gallery_ids = array_values(array_unique(array_filter(array_map('absint', $gallery_ids))));
		$limit       = max(1, min(14, absint($atts['limit'])));

		if (!empty($gallery_ids)) {
			$gallery_ids = array_slice($gallery_ids, 0, $limit);
		}

		if (empty($gallery_ids)) {
			return '';
		}

		$images = [];

		foreach ($gallery_ids as $image_id) {
			$large_url = wp_get_attachment_image_url($image_id, 'large');
			$full_url  = wp_get_attachment_image_url($image_id, 'full');

			if (!$large_url && !$full_url) {
				continue;
			}

			$image_title = get_the_title($image_id);
			$image_alt   = get_post_meta($image_id, '_wp_attachment_image_alt', true);
			$caption     = wp_get_attachment_caption($image_id);

			if (!$image_alt) {
				$image_alt = $image_title ? $image_title : $title;
			}

			$images[] = [
				'id'      => $image_id,
				'large'   => $large_url ? $large_url : $full_url,
				'full'    => $full_url ? $full_url : $large_url,
				'alt'     => $image_alt,
				'caption' => $caption ? wp_strip_all_tags($caption) : '',
			];
		}

		if (empty($images)) {
			return '';
		}

		$label_text = trim((string) $atts['label']);

		if ($label_text === '') {
			$label_text = 'The Gallery';
		}

		$heading = trim((string) $atts['heading']);

		if ($heading === '') {
			$heading = 'See ' . $title . ' in Action';
		}
		$intro      = $atts['intro'];

		$brand_colours = tg_brand_product_gallery_get_accent_colour($post_id);
		$accent_colour = $brand_colours['accent'];
		$accent_text   = $brand_colours['text'];

		$section_id = 'tgBrandProductGallery_' . wp_rand(1000, 9999);

		$modal_images = array_map(function ($image) {
			return [
				'full' => $image['full'],
				'alt'  => $image['alt'],
			];
		}, $images);

		ob_start();
		?>

		<style id="<?php echo esc_attr($section_id); ?>_styles">
			#<?php echo esc_attr($section_id); ?> {
				--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>;
				--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
				background: var(--tg-color-secondary);
				color: var(--tg-color-primary);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryHeader {
				max-width: 760px;
				margin-left: auto;
				margin-right: auto;
				margin-bottom: clamp(32px, 5vw, 64px);
				text-align: center;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryHeader .tgBrandSectionLabel {
				display: flex;
				justify-content: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryIntro {
				max-width: 620px;
				margin-left: auto;
				margin-right: auto;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryIntro p {
				margin: 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryStage {
				position: relative;
				width: 100%;
				height: clamp(300px, 38vw, 520px);
				margin-left: auto;
				margin-right: auto;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryCarousel {
				position: relative;
				width: 100%;
				height: 100%;
				perspective: 1200px;
				user-select: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem {
				position: absolute;
				top: 50%;
				left: 50%;
				width: clamp(220px, 32vw, 430px);
				height: clamp(240px, 34vw, 460px);
				padding: 0;
				border: 2px solid var(--tg-brand-current-accent);
				border-radius: var(--tg-radius-sm);
				background: var(--tg-color-primary);
				box-shadow: 0 26px 70px rgba(0, 0, 0, 0.18);
				overflow: hidden;
				cursor: pointer;
				transform: translate(-50%, -50%) scale(0.55);
				opacity: 0;
				pointer-events: none;
				z-index: 1;
				transition:
					transform 0.58s ease,
					opacity 0.58s ease,
					filter 0.58s ease,
					box-shadow 0.58s ease;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-active {
				transform: translate(-50%, -50%) scale(1);
				opacity: 1;
				pointer-events: auto;
				z-index: 6;
				box-shadow: 0 34px 90px rgba(0, 0, 0, 0.24);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-prev {
				transform: translate(calc(-50% - clamp(150px, 21vw, 285px)), -50%) scale(0.82);
				opacity: 1;
				pointer-events: auto;
				z-index: 5;
				filter: saturate(0.98) brightness(0.98);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-next {
				transform: translate(calc(-50% + clamp(150px, 21vw, 285px)), -50%) scale(0.82);
				opacity: 1;
				pointer-events: auto;
				z-index: 5;
				filter: saturate(0.98) brightness(0.98);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-far-prev {
				transform: translate(calc(-50% - clamp(280px, 38vw, 520px)), -50%) scale(0.62);
				opacity: 0.72;
				pointer-events: auto;
				z-index: 3;
				filter: saturate(0.9) brightness(1.02);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-far-next {
				transform: translate(calc(-50% + clamp(280px, 38vw, 520px)), -50%) scale(0.62);
				opacity: 0.72;
				pointer-events: auto;
				z-index: 3;
				filter: saturate(0.9) brightness(1.02);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem img {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: cover;
				object-position: center;
				transform: scale(1.001);
				transition: transform var(--tg-transition-slow), filter var(--tg-transition-default);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem:hover img,
			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem:focus img {
				transform: scale(1.045);
				filter: saturate(1.04) contrast(1.03);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryShade {
				position: absolute;
				inset: 0;
				z-index: 2;
				background:
					linear-gradient(180deg, rgba(11, 12, 16, 0.02) 0%, rgba(11, 12, 16, 0.16) 100%),
					radial-gradient(circle at 78% 22%, color-mix(in srgb, var(--tg-brand-current-accent) 18%, transparent) 0%, transparent 34%);
				opacity: 0.78;
				pointer-events: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryControls {
				display: flex;
				align-items: center;
				justify-content: center;
				gap: var(--tg-space-3);
				margin-top: clamp(20px, 4vw, 40px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryArrow,
			#<?php echo esc_attr($section_id); ?> button.tgBrandProductGalleryArrow {
				width: 46px !important;
				height: 46px !important;
				min-width: 46px !important;
				max-width: 46px !important;
				aspect-ratio: 1 / 1;
				padding: 0 !important;
				border-radius: 50% !important;
				border: 1px solid var(--tg-brand-current-accent) !important;
				background: transparent !important;
				color: var(--tg-brand-current-accent) !important;
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
				cursor: pointer;
				box-sizing: border-box;
				line-height: 1 !important;
				flex: 0 0 46px;
				transition:
					background var(--tg-transition-fast),
					color var(--tg-transition-fast),
					border-color var(--tg-transition-fast),
					transform var(--tg-transition-fast);
				width: 24px !important;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryArrow .tgMaterialIcon {
				font-size: 22px;
				line-height: 1;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryArrow:hover,
			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryArrow:focus {
				background: var(--tg-brand-current-accent) !important;
				border-color: var(--tg-brand-current-accent) !important;
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary)) !important;
				transform: translateY(-2px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModal {
				position: fixed;
				inset: 0;
				z-index: 9999;
				display: none;
				align-items: center;
				justify-content: center;
				padding: var(--tg-space-4);
				background: rgba(11, 12, 16, 0.92);
				backdrop-filter: blur(14px);
				-webkit-backdrop-filter: blur(14px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModal.is-open {
				display: flex;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalFrame {
				position: relative;
				width: min(1180px, calc(100vw - 48px));
				height: min(820px, calc(100vh - 120px));
				display: flex;
				align-items: center;
				justify-content: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalImage {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: contain;
				border-radius: var(--tg-radius-lg);
			}
		
			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalCaption {
				position: absolute;
				left: auto;
				bottom: calc(var(--tg-space-6) * -1);
				display: flex;
				justify-content: flex-end;
				gap: var(--tg-space-3);
				color: var(--tg-color-white);
				bottom: -24px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalText {
				display: none !important;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalButton {
				position: absolute;
				z-index: 5;
				width: 46px;
				height: 46px;
				border-radius: var(--tg-radius-pill);
				border: 1px solid rgba(253, 253, 253, 0.24);
				background: rgba(253, 253, 253, 0.12);
				color: var(--tg-color-secondary);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				cursor: pointer;
				backdrop-filter: blur(10px);
				-webkit-backdrop-filter: blur(10px);
				transition:
					background var(--tg-transition-fast),
					color var(--tg-transition-fast),
					transform var(--tg-transition-fast);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalButton:hover,
			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalButton:focus {
				background: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				transform: scale(1.04);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalClose {
				top: var(--tg-space-4);
				right: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalPrev {
				left: var(--tg-space-4);
				top: 50%;
				transform: translateY(-50%);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalNext {
				right: var(--tg-space-4);
				top: 50%;
				transform: translateY(-50%);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalPrev:hover,
			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalPrev:focus,
			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalNext:hover,
			#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalNext:focus {
				transform: translateY(-50%) scale(1.04);
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryStage {
					height: clamp(300px, 48vw, 470px);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem {
					width: clamp(220px, 44vw, 390px);
					height: clamp(240px, 46vw, 420px);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-prev {
					transform: translate(calc(-50% - clamp(120px, 24vw, 230px)), -50%) scale(0.78);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-next {
					transform: translate(calc(-50% + clamp(120px, 24vw, 230px)), -50%) scale(0.78);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-far-prev,
				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-far-next {
					opacity: 0;
					pointer-events: none;
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryHeader {
					text-align: left;
					margin-bottom: var(--tg-space-5);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryHeader .tgBrandSectionLabel {
					justify-content: flex-start;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryIntro {
					margin-left: 0;
					margin-right: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryStage {
					height: 360px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem {
					width: min(82vw, 330px);
					height: 330px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-prev {
					transform: translate(calc(-50% - 46vw), -50%) scale(0.72);
					opacity: 0.45;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryItem.is-next {
					transform: translate(calc(-50% + 46vw), -50%) scale(0.72);
					opacity: 0.45;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalFrame {
					width: calc(100vw - 24px);
					height: calc(100vh - 132px);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalPrev {
					left: var(--tg-space-2);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryModalNext {
					right: var(--tg-space-2);
				}
				
				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryHeader {
					text-align: left;
					margin-left: 0;
					margin-right: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryHeader .tgBrandSectionLabel {
					justify-content: flex-start;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryIntro {
					margin-left: 0;
					margin-right: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryStage {
					margin-left: 0;
					margin-right: 0;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryCarousel {
					transform: translateX(-8vw);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandProductGalleryControls {
					justify-content: flex-start;
					margin-left: 0;
				}
			}
			.tgBrandProductGalleryModal.is-open button {
				max-width: 24px !important;
				height: 50px !important;
			}
		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tgBrandProductGallery">
			<div class="tgBrandSectionInner">

				<?php if (!empty($label_text) || !empty($heading) || !empty($intro)) : ?>
					<header class="tgBrandProductGalleryHeader tgReveal">

						<?php if (!empty($label_text)) : ?>
							<div class="tgBrandSectionLabel tgRevealKicker">
								<span class="tgTypeLabel tgLabelPill">
									<?php echo esc_html($label_text); ?>
								</span>
							</div>
						<?php endif; ?>

						<?php if (!empty($heading)) : ?>
							<h2 class="tgBrandSectionTitle tgTypeHeadingLg tgRevealTitle">
								<?php echo esc_html($heading); ?>
							</h2>
						<?php endif; ?>

						<?php if (!empty($intro)) : ?>
							<div class="tgBrandSectionText tgTypeComponentParagraph tgBrandProductGalleryIntro tgRevealText">
								<?php echo wp_kses_post(wpautop($intro)); ?>
							</div>
						<?php endif; ?>

					</header>
				<?php endif; ?>

				<div class="tgBrandProductGalleryStage">
					<div class="tgBrandProductGalleryCarousel" aria-label="<?php echo esc_attr($title . ' image gallery carousel'); ?>">

						<?php foreach ($images as $index => $image) : ?>
							<button
								type="button"
								class="tgBrandProductGalleryItem"
								data-index="<?php echo esc_attr($index); ?>"
								aria-label="<?php echo esc_attr('Open image: ' . $image['alt']); ?>"
							>
								<img
									src="<?php echo esc_url($image['large']); ?>"
									alt="<?php echo esc_attr($image['alt']); ?>"
									loading="lazy"
									decoding="async"
								>

								<span class="tgBrandProductGalleryShade" aria-hidden="true"></span>

								<?php if (!empty($image['caption'])) : ?>
									<span class="tgBrandProductGalleryCaption tgTypeSubLabel">
										<?php echo esc_html($image['caption']); ?>
									</span>
								<?php endif; ?>
							</button>
						<?php endforeach; ?>

					</div>
				</div>

				<?php if (count($images) > 1) : ?>
					<div class="tgBrandProductGalleryControls">
						<button type="button" class="tgBrandProductGalleryArrow tgBrandProductGalleryPrev" aria-label="Previous image">
							<span class="tgMaterialIcon" aria-hidden="true">arrow_back</span>
						</button>

						<button type="button" class="tgBrandProductGalleryArrow tgBrandProductGalleryNext" aria-label="Next image">
							<span class="tgMaterialIcon" aria-hidden="true">arrow_forward</span>
						</button>
					</div>
				<?php endif; ?>

			</div>

			<div class="tgBrandProductGalleryModal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr($title . ' image gallery viewer'); ?>">
				<button type="button" class="tgBrandProductGalleryModalButton tgBrandProductGalleryModalClose" aria-label="Close gallery">
					<span class="tgMaterialIcon" aria-hidden="true">close</span>
				</button>

				<button type="button" class="tgBrandProductGalleryModalButton tgBrandProductGalleryModalPrev" aria-label="Previous image">
					<span class="tgMaterialIcon" aria-hidden="true">chevron_left</span>
				</button>

				<div class="tgBrandProductGalleryModalFrame">
					<img class="tgBrandProductGalleryModalImage" src="" alt="">

					<div class="tgBrandProductGalleryModalCaption">
						<span class="tgTypeComponentParagraph tgBrandProductGalleryModalText"></span>
						<span class="tgTypeSubLabel tgBrandProductGalleryModalCount"></span>
					</div>
				</div>

				<button type="button" class="tgBrandProductGalleryModalButton tgBrandProductGalleryModalNext" aria-label="Next image">
					<span class="tgMaterialIcon" aria-hidden="true">chevron_right</span>
				</button>
			</div>
		</section>

		<script>
			(function () {
				var section = document.getElementById('<?php echo esc_js($section_id); ?>');

				if (!section) {
					return;
				}

				var images = <?php echo wp_json_encode($modal_images); ?>;
				var items = Array.prototype.slice.call(section.querySelectorAll('.tgBrandProductGalleryItem'));

				if (!images || !images.length || !items.length) {
					return;
				}

				var activeIndex = 0;

				var modal = section.querySelector('.tgBrandProductGalleryModal');
				var modalImage = section.querySelector('.tgBrandProductGalleryModalImage');
				var modalText = section.querySelector('.tgBrandProductGalleryModalText');
				var modalCount = section.querySelector('.tgBrandProductGalleryModalCount');
				var closeButton = section.querySelector('.tgBrandProductGalleryModalClose');
				var previousButton = section.querySelector('.tgBrandProductGalleryPrev');
				var nextButton = section.querySelector('.tgBrandProductGalleryNext');
				var currentModalIndex = 0;
				var previousFocus = null;
				var previousBodyOverflow = '';
				var touchStartX = null;

				function wrap(index) {
					return (index + items.length) % items.length;
				}

				function getDistance(index) {
					var distance = index - activeIndex;
					var half = items.length / 2;

					if (distance > half) {
						distance -= items.length;
					}

					if (distance < -half) {
						distance += items.length;
					}

					return distance;
				}

				function updateCarousel() {
					items.forEach(function (item, index) {
						var distance = getDistance(index);

						item.classList.remove(
							'is-active',
							'is-prev',
							'is-next',
							'is-far-prev',
							'is-far-next',
							'is-hidden'
						);

						item.setAttribute('aria-hidden', 'true');
						item.setAttribute('tabindex', '-1');

						if (distance === 0) {
							item.classList.add('is-active');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else if (distance === -1) {
							item.classList.add('is-prev');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else if (distance === 1) {
							item.classList.add('is-next');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else if (distance === -2) {
							item.classList.add('is-far-prev');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else if (distance === 2) {
							item.classList.add('is-far-next');
							item.setAttribute('aria-hidden', 'false');
							item.setAttribute('tabindex', '0');
						} else {
							item.classList.add('is-hidden');
						}
					});
				}

				function moveCarousel(direction) {
					activeIndex = wrap(activeIndex + direction);
					updateCarousel();
				}

				function renderModalImage() {
					var image = images[currentModalIndex];

					if (!image) {
						return;
					}

					modalImage.src = image.full;
					modalImage.alt = image.alt || '';

					if (modalText) {
						modalText.textContent = '';
					}

					if (modalCount) {
						modalCount.textContent = (currentModalIndex + 1) + ' / ' + images.length;
					}
				}

				function openGallery(index) {
					currentModalIndex = wrap(index);
					previousFocus = document.activeElement;
					previousBodyOverflow = document.body.style.overflow;

					renderModalImage();

					modal.classList.add('is-open');
					modal.setAttribute('aria-hidden', 'false');
					document.body.style.overflow = 'hidden';

					if (closeButton) {
						closeButton.focus();
					}
				}

				function closeGallery() {
					modal.classList.remove('is-open');
					modal.setAttribute('aria-hidden', 'true');
					document.body.style.overflow = previousBodyOverflow;

					if (previousFocus && typeof previousFocus.focus === 'function') {
						previousFocus.focus();
					}
				}

				function moveGallery(direction) {
					currentModalIndex = wrap(currentModalIndex + direction);
					renderModalImage();
				}

				items.forEach(function (item) {
					item.addEventListener('click', function () {
						var index = parseInt(item.getAttribute('data-index'), 10) || 0;

						if (index !== activeIndex) {
							activeIndex = index;
							updateCarousel();
							return;
						}

						openGallery(index);
					});
				});

				if (previousButton) {
					previousButton.addEventListener('click', function () {
						moveCarousel(-1);
					});
				}

				if (nextButton) {
					nextButton.addEventListener('click', function () {
						moveCarousel(1);
					});
				}

				section.addEventListener('click', function (event) {
					if (event.target.closest('.tgBrandProductGalleryModalClose')) {
						event.preventDefault();
						closeGallery();
						return;
					}

					if (event.target.closest('.tgBrandProductGalleryModalPrev')) {
						event.preventDefault();
						moveGallery(-1);
						return;
					}

					if (event.target.closest('.tgBrandProductGalleryModalNext')) {
						event.preventDefault();
						moveGallery(1);
						return;
					}

					if (event.target === modal) {
						closeGallery();
					}
				});

				section.addEventListener('touchstart', function (event) {
					if (!event.touches || !event.touches.length) {
						return;
					}

					touchStartX = event.touches[0].clientX;
				}, { passive: true });

				section.addEventListener('touchend', function (event) {
					if (touchStartX === null || !event.changedTouches || !event.changedTouches.length) {
						return;
					}

					var touchEndX = event.changedTouches[0].clientX;
					var delta = touchEndX - touchStartX;

					if (Math.abs(delta) > 48 && (!modal || modal.getAttribute('aria-hidden') === 'true')) {
						moveCarousel(delta > 0 ? -1 : 1);
					}

					touchStartX = null;
				}, { passive: true });

				document.addEventListener('keydown', function (event) {
					var modalOpen = modal && modal.getAttribute('aria-hidden') === 'false';

					if (modalOpen) {
						if (event.key === 'Escape') {
							closeGallery();
						}

						if (event.key === 'ArrowLeft') {
							moveGallery(-1);
						}

						if (event.key === 'ArrowRight') {
							moveGallery(1);
						}

						return;
					}

					if (!section.contains(document.activeElement)) {
						return;
					}

					if (event.key === 'ArrowLeft') {
						moveCarousel(-1);
					}

					if (event.key === 'ArrowRight') {
						moveCarousel(1);
					}
				});

				updateCarousel();
			})();
		</script>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tg_brand_product_gallery', 'tg_brand_product_gallery_shortcode');
