<?php

/**
 * Section Module - Our Brand Intro / Video 
 */
/**
 * Tours Group - Our Brand Intro / Video Section
 * Shortcode: [tg_brand_intro_video]
 *
 * Use after:
 * [tg_brand_hero]
 *
 * Usage:
 * [tg_brand_intro_video]
 * [tg_brand_intro_video id="123"]
 * [tg_brand_intro_video slug="aquaduck-gold-coast"]
 */

if (!function_exists('tg_brand_intro_video_resolve_post_id')) {
	function tg_brand_intro_video_resolve_post_id($atts) {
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

if (!function_exists('tg_brand_intro_video_get_gallery_ids')) {
	function tg_brand_intro_video_get_gallery_ids($post_id) {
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

if (!function_exists('tg_brand_intro_video_embed_url')) {
	function tg_brand_intro_video_embed_url($url) {
		$url = trim((string) $url);

		if ($url === '') {
			return '';
		}

		if (preg_match('/youtube\.com\/watch\?v=([^&]+)/', $url, $matches)) {
			return 'https://www.youtube.com/embed/' . sanitize_text_field($matches[1]) . '?autoplay=1&rel=0&modestbranding=1';
		}

		if (preg_match('/youtu\.be\/([^?&]+)/', $url, $matches)) {
			return 'https://www.youtube.com/embed/' . sanitize_text_field($matches[1]) . '?autoplay=1&rel=0&modestbranding=1';
		}

		if (preg_match('/youtube\.com\/shorts\/([^?&]+)/', $url, $matches)) {
			return 'https://www.youtube.com/embed/' . sanitize_text_field($matches[1]) . '?autoplay=1&rel=0&modestbranding=1';
		}

		if (preg_match('/vimeo\.com\/([0-9]+)/', $url, $matches)) {
			return 'https://player.vimeo.com/video/' . sanitize_text_field($matches[1]) . '?autoplay=1';
		}

		if (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $url)) {
			return esc_url_raw($url);
		}

		return '';
	}
}

if (!function_exists('tg_brand_intro_video_shortcode')) {
	function tg_brand_intro_video_shortcode($atts) {
		$atts = shortcode_atts([
			'id'      => '',
			'slug'    => '',
			'label'   => '',
			'heading' => 'Crafting Meaningful Travel Experiences',
		], $atts, 'tg_brand_intro_video');

		$post_id = tg_brand_intro_video_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$title            = get_the_title($post_id);
		$company_overview = get_post_meta($post_id, 'company_overview', true);
		$short_intro      = get_post_meta($post_id, 'short_intro', true);
		$video_url        = get_post_meta($post_id, 'video_url', true);

		$hero_image_id  = absint(get_post_meta($post_id, 'hero_image', true));
		$hero_image_url = $hero_image_id ? wp_get_attachment_image_url($hero_image_id, 'large') : '';

		$gallery_ids = tg_brand_intro_video_get_gallery_ids($post_id);

		$video_image_url = '';

		if (!empty($gallery_ids[0])) {
			$video_image_url = wp_get_attachment_image_url(absint($gallery_ids[0]), 'large');
		}

		if (!$video_image_url) {
			$video_image_url = $hero_image_url;
		}

		$embed_url       = tg_brand_intro_video_embed_url($video_url);
		$is_direct_video = $embed_url && preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $embed_url);

		if (empty($company_overview) && empty($short_intro) && empty($video_image_url) && empty($embed_url)) {
			return '';
		}

		$brand_colours = function_exists('tg_brand_hero_get_accent_colour')
			? tg_brand_hero_get_accent_colour($post_id)
			: [
				'accent' => 'var(--tg-color-blue)',
				'text'   => 'var(--tg-color-secondary)',
			];

		$accent_colour = $brand_colours['accent'];
		$accent_text   = $brand_colours['text'];

		$section_id = 'tgBrandIntroVideo_' . wp_rand(1000, 9999);

		ob_start();
		?>
		<style>
			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoLayout {
				display: grid;
				grid-template-columns: minmax(0, 0.8fr) minmax(0, 1.2fr);
				gap: clamp(32px, 6vw, 88px);
				align-items: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoText {
				max-width: 520px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoQuote {
				display: grid;
				grid-template-columns: 34px minmax(0, 1fr);
				gap: var(--tg-space-3);
				align-items: start;
				margin-top: var(--tg-space-5);
				max-width: 520px;
				padding: 12px;
				border-left: 4px solid var(--tg-brand-current-accent);
				background: color-mix(in srgb, var(--tg-brand-current-accent) 8%, transparent);
				display: block;
				border-radius: 0px 8px 8px 0px;
				box-shadow: 2px 0px 10px 0px rgba(74.79999999999998, 74.79999999999998, 74.79999999999998, 0.1);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoQuoteMark {
				font-family: Georgia, serif;
				font-size: 62px;
				line-height: 0.75;
				color: color-mix(in srgb, var(--tg-brand-current-accent) 90%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoQuoteText {
				color: var(--tg-color-body-alt);
				font-style: italic;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoCard {
				position: relative;
				min-height: 330px;
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoImage {
				width: 100%;
				height: 100%;
				min-height: 330px;
				display: block;
				object-fit: cover;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoPlay {
				position: absolute;
				inset: 0;
				z-index: 3;
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				gap: var(--tg-space-3);
				width: 100%;
				height: 100%;
				padding: 0;
				border: 0;
				background: linear-gradient(180deg, rgba(0,0,0,0.04), rgba(0,0,0,0.28));
				color: var(--tg-color-secondary);
				cursor: pointer;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoPlayIcon {
				width: 68px;
				height: 68px;
				border-radius: var(--tg-radius-pill);
				border: 2px solid var(--tg-brand-current-accent);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: rgba(0,0,0,0.12);
				backdrop-filter: blur(6px);
				-webkit-backdrop-filter: blur(6px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoPlayIcon .tgMaterialIcon {
				font-size: 34px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoEmbed {
				position: absolute;
				inset: 0;
				z-index: 4;
				display: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoPlayer {
				width: 100%;
				height: 100%;
				display: block;
				border: 0;
				object-fit: cover;
			}

			@media (max-width: 1024px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandIntroVideoLayout {
					grid-template-columns: 1fr;
				}
			}
		</style>

		<section
			id="<?php echo esc_attr($section_id); ?>"
			class="tgBrandSection tgBrandSectionWhite tgBrandIntroVideo"
			style="--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>; --tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;"
		>
			<div class="tgBrandSectionInner">

				<div class="tgBrandIntroVideoLayout">

					<div class="tgBrandIntroVideoContent tgReveal">

						<?php
						$label_text = trim((string) $atts['label']);

						if ($label_text === '') {
							$label_text = 'Inside ' . $title;
						}
						?>

						<?php if (!empty($label_text)) : ?>
							<div class="tgBrandSectionLabel tgRevealKicker">
								<div class="tgBrandIntroVideoLabel tgTypeLabel tgLabelPill">
									<?php echo esc_html($label_text); ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if (!empty($atts['heading'])) : ?>
							<h2 class="tgBrandSectionTitle tgTypeHeadingLg tgRevealTitle">
								<?php echo esc_html($atts['heading']); ?>
							</h2>
						<?php endif; ?>

						<?php if (!empty($company_overview)) : ?>
							<div class="tgBrandSectionText tgTypeHeadingLgParagraph tgBrandIntroVideoText tgRevealText">
								<?php echo wp_kses_post(wpautop($company_overview)); ?>
							</div>
						<?php endif; ?>

						<?php if (!empty($short_intro)) : ?>
							<div class="tgBrandIntroVideoQuote tgRevealAction">
								<div class="tgBrandIntroVideoQuoteMark" aria-hidden="true">
									“
								</div>

								<div class="tgTypeComponentParagraph tgBrandIntroVideoQuoteText">
									<?php echo wp_kses_post(wpautop($short_intro)); ?>
								</div>
							</div>
						<?php endif; ?>

					</div>

					<div class="tgBrandCard tgImageRounded tgImageSoftShadow tgBrandIntroVideoCard">

						<?php if (!empty($video_image_url)) : ?>
							<img
								class="tgBrandIntroVideoImage"
								src="<?php echo esc_url($video_image_url); ?>"
								alt="<?php echo esc_attr($title); ?>"
							>
						<?php endif; ?>

						<?php if (!empty($embed_url)) : ?>
							<button
								type="button"
								class="tgBrandIntroVideoPlay"
								data-video-url="<?php echo esc_url($embed_url); ?>"
								data-direct-video="<?php echo $is_direct_video ? 'yes' : 'no'; ?>"
								aria-label="Play video"
							>
								<span class="tgBrandIntroVideoPlayIcon">
									<span class="tgMaterialIcon" aria-hidden="true">play_arrow</span>
								</span>

								<span class="tgTypeTextButton">
									Watch Our Story
								</span>
							</button>

							<div class="tgBrandIntroVideoEmbed"></div>
						<?php endif; ?>

					</div>

				</div>

			</div>
		</section>

		<script>
			document.addEventListener('click', function (event) {
				var button = event.target.closest('#<?php echo esc_js($section_id); ?> .tgBrandIntroVideoPlay');

				if (!button) {
					return;
				}

				event.preventDefault();

				var card = button.closest('.tgBrandIntroVideoCard');
				var embed = card.querySelector('.tgBrandIntroVideoEmbed');

				if (!embed || embed.dataset.loaded === 'yes') {
					return;
				}

				var videoUrl = button.getAttribute('data-video-url');
				var isDirectVideo = button.getAttribute('data-direct-video') === 'yes';

				if (!videoUrl) {
					return;
				}

				if (isDirectVideo) {
					embed.innerHTML = '<video src="' + videoUrl + '" controls autoplay playsinline class="tgBrandIntroVideoPlayer"></video>';
				} else {
					embed.innerHTML = '<iframe src="' + videoUrl + '" title="Brand video" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen class="tgBrandIntroVideoPlayer"></iframe>';
				}

				embed.dataset.loaded = 'yes';
				embed.style.display = 'block';
				button.style.display = 'none';
			});
		</script>

		<?php
		return ob_get_clean();
	}

	add_shortcode('tg_brand_intro_video', 'tg_brand_intro_video_shortcode');
}
