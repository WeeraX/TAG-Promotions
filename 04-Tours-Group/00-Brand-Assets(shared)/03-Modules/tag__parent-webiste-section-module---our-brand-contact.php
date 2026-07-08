<?php

/**
 * Section Module - Our Brand Contact
 */
/**
 * Tours Group - Our Brand Contact Section
 * Shortcode: [tg_brand_contact]
 *
 * Pulls from:
 * - Current Our Brand CPT
 * - Team Member CPT IDs 10354 and 10350 by default
 *
 * Usage:
 * [tg_brand_contact]
 * [tg_brand_contact id="123"]
 * [tg_brand_contact slug="aquaduck-gold-coast"]
 * [tg_brand_contact team_ids="10354,10350"]
 */

if (!function_exists('tg_brand_contact_resolve_post_id')) {
	function tg_brand_contact_resolve_post_id($atts) {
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

if (!function_exists('tg_brand_contact_get_first_meta')) {
	function tg_brand_contact_get_first_meta($post_id, $keys) {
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

		$contact_meta_keys = [
			'brand_contacts',
			'brand_contact_details',
			'business_contacts',
			'contact_details',
			'contacts',
		];

		$contact_field_keys = [];

		foreach ((array) $keys as $key) {
			$contact_field_keys[] = $key;
			$contact_field_keys[] = str_replace('brand_', '', $key);
			$contact_field_keys[] = str_replace('business_', '', $key);
			$contact_field_keys[] = str_replace('contact_', '', $key);
		}

		$contact_field_keys = array_values(array_unique(array_filter($contact_field_keys)));

		foreach ($contact_meta_keys as $contact_meta_key) {
			$rows = get_post_meta($post_id, $contact_meta_key, true);

			if (empty($rows)) {
				continue;
			}

			$rows = maybe_unserialize($rows);

			if (!is_array($rows)) {
				continue;
			}

			foreach ($rows as $row) {
				if (!is_array($row)) {
					continue;
				}

				foreach ($contact_field_keys as $field_key) {
					if (!empty($row[$field_key]) && is_scalar($row[$field_key])) {
						return trim((string) $row[$field_key]);
					}
				}
			}
		}

		return '';
	}
}

if (!function_exists('tg_brand_contact_get_accent_colour')) {
	function tg_brand_contact_get_accent_colour($post_id) {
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

if (!function_exists('tg_brand_contact_get_team_members')) {
	function tg_brand_contact_get_team_members($team_ids) {
		$members = [];

		foreach ($team_ids as $team_id) {
			$team_id = absint($team_id);

			if (!$team_id || get_post_type($team_id) !== 'team-member') {
				continue;
			}

			$photo_id  = absint(get_post_meta($team_id, 'member_profile_photo', true));
			$photo_url = $photo_id ? wp_get_attachment_image_url($photo_id, 'medium_large') : '';

			$display_order = get_post_meta($team_id, 'member_display_order', true);

			$members[] = [
				'id'            => $team_id,
				'name'          => get_the_title($team_id),
				'position'      => get_post_meta($team_id, 'member_position_title', true),
				'department'    => get_post_meta($team_id, 'member_department', true),
				'email'         => get_post_meta($team_id, 'member_email_address', true),
				'phone'         => get_post_meta($team_id, 'member_phone_number', true),
				'photo'         => $photo_url,
				'display_order' => is_numeric($display_order) ? (int) $display_order : 999,
			];
		}

		usort($members, function ($a, $b) {
			if ($a['display_order'] === $b['display_order']) {
				return strcasecmp($a['name'], $b['name']);
			}

			return $a['display_order'] <=> $b['display_order'];
		});

		return $members;
	}
}

if (!function_exists('tg_brand_contact_get_form_action')) {
	function tg_brand_contact_get_form_action() {
		return esc_url(admin_url('admin-post.php'));
	}
}

if (!function_exists('tg_brand_contact_handle_form')) {
	function tg_brand_contact_handle_form() {
		if (
			empty($_POST['tg_brand_contact_nonce']) ||
			!wp_verify_nonce($_POST['tg_brand_contact_nonce'], 'tg_brand_contact_submit')
		) {
			wp_safe_redirect(wp_get_referer() ? wp_get_referer() : home_url('/'));
			exit;
		}

		$brand_id = !empty($_POST['brand_id']) ? absint($_POST['brand_id']) : 0;

		$name    = !empty($_POST['contact_name']) ? sanitize_text_field($_POST['contact_name']) : '';
		$email   = !empty($_POST['contact_email']) ? sanitize_email($_POST['contact_email']) : '';
		$phone   = !empty($_POST['contact_phone']) ? sanitize_text_field($_POST['contact_phone']) : '';
		$message = !empty($_POST['contact_message']) ? sanitize_textarea_field($_POST['contact_message']) : '';

		$brand_title = $brand_id ? get_the_title($brand_id) : 'Brand enquiry';

		$to = $brand_id
			? tg_brand_contact_get_first_meta($brand_id, [
				'business_email',
				'brand_email',
				'contact_email',
				'email',
				'enquiry_email',
				'booking_email',
			])
			: '';

		if (!$to) {
			$to = get_option('admin_email');
		}

		$subject = 'Website enquiry - ' . $brand_title;

		$body = "New website enquiry\n\n";
		$body .= "Brand: " . $brand_title . "\n";
		$body .= "Name: " . $name . "\n";
		$body .= "Email: " . $email . "\n";
		$body .= "Phone: " . $phone . "\n\n";
		$body .= "Message:\n" . $message . "\n";

		$headers = [];

		if ($email) {
			$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
		}

		wp_mail($to, $subject, $body, $headers);

		$redirect = wp_get_referer() ? wp_get_referer() : get_permalink($brand_id);

		$redirect = add_query_arg('tg_contact_sent', '1', $redirect);

		wp_safe_redirect($redirect);
		exit;
	}
}

add_action('admin_post_tg_brand_contact_submit', 'tg_brand_contact_handle_form');
add_action('admin_post_nopriv_tg_brand_contact_submit', 'tg_brand_contact_handle_form');

if (!function_exists('tg_brand_contact_shortcode')) {
	function tg_brand_contact_shortcode($atts) {
		$atts = shortcode_atts([
			'id'       => '',
			'slug'     => '',
			'label'    => 'Get In Touch',
			'heading'  => 'Brand Enquiries',
			'team_ids' => '10354,10350',
		], $atts, 'tg_brand_contact');

		$post_id = tg_brand_contact_resolve_post_id($atts);

		if (!$post_id) {
			return '';
		}

		$brand_title = get_the_title($post_id);

		$team_ids = array_filter(array_map('absint', explode(',', $atts['team_ids'])));
		$members  = tg_brand_contact_get_team_members($team_ids);

		$website = tg_brand_contact_get_first_meta($post_id, [
			'brand_website',
			'brand_website_url',
			'website',
			'website_url',
			'business_website',
			'business_website_url',
			'contact_website',
			'contact_website_url',
			'booking_url',
			'brand_booking_url',
		]);

		$email = tg_brand_contact_get_first_meta($post_id, [
			'brand_email',
			'brand_email_address',
			'business_email',
			'business_email_address',
			'contact_email',
			'contact_email_address',
			'enquiry_email',
			'booking_email',
			'email',
		]);

		$phone = tg_brand_contact_get_first_meta($post_id, [
			'brand_phone',
			'brand_phone_number',
			'business_phone',
			'business_phone_number',
			'contact_phone',
			'contact_phone_number',
			'booking_phone',
			'phone',
			'phone_number',
		]);

		$brand_colours = tg_brand_contact_get_accent_colour($post_id);
		$accent_colour = $brand_colours['accent'];
		$accent_text   = $brand_colours['text'];

		$section_id = 'tgBrandContact_' . wp_rand(1000, 9999);
		$sent       = !empty($_GET['tg_contact_sent']);

		ob_start();
		?>

		<style id="<?php echo esc_attr($section_id); ?>_styles">
			#<?php echo esc_attr($section_id); ?> {
				--tg-brand-current-accent: <?php echo esc_attr($accent_colour); ?>;
				--tg-brand-current-accent-text: <?php echo esc_attr($accent_text); ?>;
				background:
					radial-gradient(circle at 0% 12%, color-mix(in srgb, var(--tg-brand-current-accent) 16%, transparent) 0%, transparent 32%),
					linear-gradient(135deg, var(--tg-color-primary) 0%, #0c0c12 100%);
				color: var(--tg-color-secondary);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactShell {
				display: grid;
				grid-template-columns: minmax(280px, 0.95fr) minmax(320px, 1.05fr) minmax(260px, 0.85fr);
				gap: 0;
				border: 1px solid rgba(253, 253, 253, 0.14);
				border-radius: var(--tg-radius-md);
				background: rgba(253, 253, 253, 0.04);
				box-shadow: var(--tg-shadow-dark);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactColumn {
				min-width: 0;
				padding: clamp(28px, 4vw, 56px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactColumn + .tgBrandContactColumn {
				border-left: 1px solid rgba(253, 253, 253, 0.14);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactTitle {
				margin: 0;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactSectionLabel {
				margin-bottom: var(--tg-space-3);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactCards {
				display: grid;
				gap: var(--tg-space-3);
				margin-top: clamp(28px, 4vw, 56px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactCard {
				position: relative;
				display: grid;
				grid-template-columns: minmax(0, 1fr) 112px;
				gap: var(--tg-space-3);
				align-items: stretch;
				padding: var(--tg-space-3);
				border-radius: var(--tg-radius-md);
				background: rgba(253, 253, 253, 0.10);
				border: 1px solid rgba(253, 253, 253, 0.12);
				overflow: hidden;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactCardInfo {
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				min-width: 0;
				padding: var(--tg-space-1) 0;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactName {
				margin: 0;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactPosition {
				margin-top: var(--tg-space-1);
				color: color-mix(in srgb, var(--tg-color-secondary) 72%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactLinks {
				display: grid;
				gap: var(--tg-space-1);
				margin-top: var(--tg-space-4);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactLink {
				color: color-mix(in srgb, var(--tg-color-secondary) 86%, transparent);
				text-decoration: underline;
				text-underline-offset: 3px;
				word-break: break-word;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactPhoto {
				position: relative;
				min-height: 146px;
				border-radius: var(--tg-radius-sm);
				overflow: hidden;
				background: rgba(253, 253, 253, 0.12);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactPhoto img {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: cover;
				object-position: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactPhotoFallback {
				width: 100%;
				height: 100%;
				min-height: 146px;
				display: flex;
				align-items: center;
				justify-content: center;
				background: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactFormIntro {
				margin-top: var(--tg-space-3);
				color: color-mix(in srgb, var(--tg-color-secondary) 78%, transparent);
				max-width: 460px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactForm {
				display: grid;
				gap: var(--tg-space-4);
				margin-top: clamp(28px, 4vw, 56px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactField {
				position: relative;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactField label {
				display: block;
				margin-bottom: var(--tg-space-2);
				color: color-mix(in srgb, var(--tg-color-secondary) 62%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactInput,
			#<?php echo esc_attr($section_id); ?> .tgBrandContactTextarea {
				width: 100%;
				border: 0;
				border-bottom: 1px solid rgba(253, 253, 253, 0.28);
				border-radius: 0;
				background: transparent;
				color: var(--tg-color-secondary);
				padding: 0 0 var(--tg-space-2);
				outline: none;
				box-shadow: none;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactInput:focus,
			#<?php echo esc_attr($section_id); ?> .tgBrandContactTextarea:focus {
				border-bottom-color: var(--tg-brand-current-accent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactTextarea {
				min-height: 132px;
				resize: vertical;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactSubmit {
				width: fit-content;
				border: 1px solid var(--tg-brand-current-accent);
				border-radius: var(--tg-radius-xs);
				background: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				padding: 13px 24px;
				cursor: pointer;
				transition:
					background var(--tg-transition-fast),
					color var(--tg-transition-fast),
					transform var(--tg-transition-fast);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactSubmit:hover,
			#<?php echo esc_attr($section_id); ?> .tgBrandContactSubmit:focus {
				transform: translateY(-2px);
				background: transparent;
				color: var(--tg-color-secondary);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactSent {
				margin-top: var(--tg-space-4);
				padding: var(--tg-space-3);
				border-radius: var(--tg-radius-sm);
				background: color-mix(in srgb, var(--tg-brand-current-accent) 16%, transparent);
				color: var(--tg-color-secondary);
				border: 1px solid color-mix(in srgb, var(--tg-brand-current-accent) 38%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessIntro {
				margin-top: var(--tg-space-3);
				color: color-mix(in srgb, var(--tg-color-secondary) 78%, transparent);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessList {
				display: grid;
				gap: var(--tg-space-4);
				margin-top: clamp(28px, 4vw, 56px);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessIcon {
				width: 42px;
				height: 42px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: rgba(253, 253, 253, 0.92);
				color: var(--tg-color-primary);
				flex-shrink: 0;
				width: 32px;
    			height: 32px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessIcon .tgMaterialIcon {
				font-size: 20px;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessItem {
				display: grid;
				grid-template-columns: 32px minmax(0, 1fr);
				gap: var(--tg-space-3);
				align-items: center;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactPhotoFallback .tgMaterialIcon {
				font-size: 28px;
			}
			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessLabel {
				color: var(--tg-color-secondary);
				margin-bottom: var(--tg-space-1);
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessValue,
			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessValue a {
				color: color-mix(in srgb, var(--tg-color-secondary) 78%, transparent);
				text-decoration: none;
				word-break: break-word;
			}

			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessValue a:hover,
			#<?php echo esc_attr($section_id); ?> .tgBrandContactBusinessValue a:focus {
				color: var(--tg-brand-current-accent);
			}

			@media (max-width: 1100px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandContactShell {
					grid-template-columns: 1fr;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandContactColumn + .tgBrandContactColumn {
					border-left: 0;
					border-top: 1px solid rgba(253, 253, 253, 0.14);
				}
			}

			@media (max-width: 767px) {
				#<?php echo esc_attr($section_id); ?> .tgBrandContactColumn {
					padding: var(--tg-space-4);
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandContactCard {
					grid-template-columns: 1fr;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandContactPhoto {
					min-height: 240px;
				}

				#<?php echo esc_attr($section_id); ?> .tgBrandContactPhotoFallback {
					min-height: 240px;
				}
			}
		</style>

		<section id="<?php echo esc_attr($section_id); ?>" class="tgBrandSection tgBrandContact">
			<div class="tgBrandSectionInner">

				<div class="tgBrandContactShell">

					<div class="tgBrandContactColumn">
						<div class="tgBrandContactSectionLabel">
							<span class="tgTypeLabel tgLabelPill">
								Key Contacts
							</span>
						</div>

						<h2 class="tgBrandContactTitle tgTypeHeadingLg">
							People You Can Reach
						</h2>

						<div class="tgBrandContactCards">
							<?php foreach ($members as $member) : ?>
								<article class="tgBrandContactCard">
									<div class="tgBrandContactCardInfo">
										<div>
											<h3 class="tgBrandContactName tgTypeComponentHeading">
												<?php echo esc_html($member['name']); ?>
											</h3>

											<?php if (!empty($member['position']) || !empty($member['department'])) : ?>
												<div class="tgBrandContactPosition tgTypeSubLabel">
													<?php echo esc_html($member['position'] ? $member['position'] : $member['department']); ?>
												</div>
											<?php endif; ?>
										</div>

										<div class="tgBrandContactLinks tgTypeComponentParagraph">
											<?php if (!empty($member['phone'])) : ?>
												<a class="tgBrandContactLink" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $member['phone'])); ?>">
													<?php echo esc_html($member['phone']); ?>
												</a>
											<?php endif; ?>

											<?php if (!empty($member['email'])) : ?>
												<a class="tgBrandContactLink" href="mailto:<?php echo esc_attr($member['email']); ?>">
													<?php echo esc_html($member['email']); ?>
												</a>
											<?php endif; ?>
										</div>
									</div>

									<div class="tgBrandContactPhoto">
										<?php if (!empty($member['photo'])) : ?>
											<img src="<?php echo esc_url($member['photo']); ?>" alt="<?php echo esc_attr($member['name']); ?>" loading="lazy" decoding="async">
										<?php else : ?>
											<div class="tgBrandContactPhotoFallback">
												<span class="tgMaterialIcon" aria-hidden="true">person</span>
											</div>
										<?php endif; ?>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="tgBrandContactColumn">
						<div class="tgBrandContactSectionLabel">
							<span class="tgTypeLabel tgLabelPill">
								<?php echo esc_html($atts['label']); ?>
							</span>
						</div>

						<h2 class="tgBrandContactTitle tgTypeHeadingLg">
							<?php echo esc_html($atts['heading']); ?>
						</h2>

						<div class="tgTypeComponentParagraph tgBrandContactFormIntro">
							Send an enquiry about <?php echo esc_html($brand_title); ?> and our team will get back to you.
						</div>

						<?php if ($sent) : ?>
							<div class="tgTypeComponentParagraph tgBrandContactSent">
								Thanks, your enquiry has been sent.
							</div>
						<?php endif; ?>

						<form class="tgBrandContactForm" method="post" action="<?php echo tg_brand_contact_get_form_action(); ?>">
							<input type="hidden" name="action" value="tg_brand_contact_submit">
							<input type="hidden" name="brand_id" value="<?php echo esc_attr($post_id); ?>">
							<?php wp_nonce_field('tg_brand_contact_submit', 'tg_brand_contact_nonce'); ?>

							<div class="tgBrandContactField">
								<label class="tgTypeSubLabel" for="<?php echo esc_attr($section_id); ?>_name">Name</label>
								<input class="tgBrandContactInput tgTypeComponentParagraph" id="<?php echo esc_attr($section_id); ?>_name" type="text" name="contact_name" required>
							</div>

							<div class="tgBrandContactField">
								<label class="tgTypeSubLabel" for="<?php echo esc_attr($section_id); ?>_email">Email address</label>
								<input class="tgBrandContactInput tgTypeComponentParagraph" id="<?php echo esc_attr($section_id); ?>_email" type="email" name="contact_email" required>
							</div>

							<div class="tgBrandContactField">
								<label class="tgTypeSubLabel" for="<?php echo esc_attr($section_id); ?>_phone">Phone number</label>
								<input class="tgBrandContactInput tgTypeComponentParagraph" id="<?php echo esc_attr($section_id); ?>_phone" type="text" name="contact_phone">
							</div>

							<div class="tgBrandContactField">
								<label class="tgTypeSubLabel" for="<?php echo esc_attr($section_id); ?>_message">Message</label>
								<textarea class="tgBrandContactTextarea tgTypeComponentParagraph" id="<?php echo esc_attr($section_id); ?>_message" name="contact_message" required>Hello, I am looking for more information about <?php echo esc_html($brand_title); ?>.</textarea>
							</div>

							<button class="tgBrandContactSubmit tgTypeTextButton" type="submit">
								Send
							</button>
						</form>
					</div>

					<div class="tgBrandContactColumn">
						<div class="tgBrandContactSectionLabel">
							<span class="tgTypeLabel tgLabelPill">
								Business Contact
							</span>
						</div>

						<h2 class="tgBrandContactTitle tgTypeHeadingLg">
							General Business Enquiries
						</h2>

						<div class="tgTypeComponentParagraph tgBrandContactBusinessIntro">
							For bookings, partnerships or general business enquiries, contact <?php echo esc_html($brand_title); ?> directly.
						</div>

						<div class="tgBrandContactBusinessList">

							<?php if (!empty($website)) : ?>
								<div class="tgBrandContactBusinessItem">
									<span class="tgBrandContactBusinessIcon" aria-hidden="true">
										<span class="tgMaterialIcon">language</span>
									</span>

									<div>
										<div class="tgTypeSubLabel tgBrandContactBusinessLabel">Website</div>
										<div class="tgTypeComponentParagraph tgBrandContactBusinessValue">
											<a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener">
												<?php echo esc_html(preg_replace('#^https?://#', '', untrailingslashit($website))); ?>
											</a>
										</div>
									</div>
								</div>
							<?php endif; ?>

							<?php if (!empty($email)) : ?>
								<div class="tgBrandContactBusinessItem">
									<span class="tgBrandContactBusinessIcon" aria-hidden="true">
										<span class="tgMaterialIcon">mail</span>
									</span>

									<div>
										<div class="tgTypeSubLabel tgBrandContactBusinessLabel">Email</div>
										<div class="tgTypeComponentParagraph tgBrandContactBusinessValue">
											<a href="mailto:<?php echo esc_attr($email); ?>">
												<?php echo esc_html($email); ?>
											</a>
										</div>
									</div>
								</div>
							<?php endif; ?>

							<?php if (!empty($phone)) : ?>
								<div class="tgBrandContactBusinessItem">
									<span class="tgBrandContactBusinessIcon" aria-hidden="true">
										<span class="tgMaterialIcon">call</span>
									</span>

									<div>
										<div class="tgTypeSubLabel tgBrandContactBusinessLabel">Phone</div>
										<div class="tgTypeComponentParagraph tgBrandContactBusinessValue">
											<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
												<?php echo esc_html($phone); ?>
											</a>
										</div>
									</div>
								</div>
							<?php endif; ?>

						</div>
					</div>

				</div>

			</div>
		</section>

		<?php
		return ob_get_clean();
	}
}

add_shortcode('tg_brand_contact', 'tg_brand_contact_shortcode');
