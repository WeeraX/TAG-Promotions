<?php

/**
 * TAG Campaigns - CPT 
 */
/**
 * Tours Group - Campaign Promotion Pages
 *
 * CPT:
 * - tg_campaign
 *
 * URL:
 * - /promotions/tag-schoolies/
 */

if (!defined('ABSPATH')) exit;


/* =========================================================
   1. Register Campaign CPT
========================================================= */

add_action('init', function () {

	$labels = [
		'name'               => 'Promotion Campaigns',
		'singular_name'      => 'Promotion Campaign',
		'menu_name'          => 'Promotion Campaigns',
		'name_admin_bar'     => 'Promotion Campaign',
		'add_new'            => 'Add New',
		'add_new_item'       => 'Add New Promotion Campaign',
		'edit_item'          => 'Edit Promotion Campaign',
		'new_item'           => 'New Promotion Campaign',
		'view_item'          => 'View Promotion Campaign',
		'all_items'          => 'All Promotion Campaigns',
		'search_items'       => 'Search Promotion Campaigns',
		'not_found'          => 'No promotion campaigns found',
		'not_found_in_trash' => 'No promotion campaigns found in Trash',
	];

	register_post_type('tg_campaign', [
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'menu_position'      => 25,
		'menu_icon'          => 'dashicons-megaphone',
		'query_var'          => true,
		'capability_type'    => 'post',
		'map_meta_cap'       => true,
		'has_archive'        => false,
		'hierarchical'       => false,
		'rewrite'            => [
			'slug'       => 'promotions',
			'with_front' => false,
		],
		'supports'           => [
			'title',
			'editor',
			'thumbnail',
			'excerpt',
			'revisions',
		],
	]);

	if (get_option('tg_campaign_rewrite_flushed') !== '1') {
		flush_rewrite_rules(false);
		update_option('tg_campaign_rewrite_flushed', '1');
	}
});


/* =========================================================
   2. Admin Assets
========================================================= */

add_action('admin_enqueue_scripts', function ($hook) {
	global $post;

	if (
		($hook === 'post.php' || $hook === 'post-new.php') &&
		isset($post->post_type) &&
		$post->post_type === 'tg_campaign'
	) {
		wp_enqueue_media();
	}
});


/* =========================================================
   3. Admin Columns
========================================================= */

add_filter('manage_tg_campaign_posts_columns', function ($columns) {
	$new_columns = [];

	$new_columns['cb']                  = $columns['cb'];
	$new_columns['title']               = 'Campaign';
	$new_columns['tg_campaign_code']    = 'Campaign Code';
	$new_columns['tg_campaign_sources'] = 'Brand Websites';
	$new_columns['date']                = $columns['date'];

	return $new_columns;
});

add_action('manage_tg_campaign_posts_custom_column', function ($column, $post_id) {
	if ($column === 'tg_campaign_code') {
		echo esc_html(get_post_meta($post_id, '_tg_campaign_code', true));
	}

	if ($column === 'tg_campaign_sources') {
		$sources          = tg_campaign_remote_sources();
		$selected_sources = get_post_meta($post_id, '_tg_campaign_sources', true);

		if (!is_array($selected_sources) || empty($selected_sources)) {
			echo esc_html('All');
			return;
		}

		$labels = [];

		foreach ($selected_sources as $source_key) {
			if (isset($sources[$source_key]['label'])) {
				$labels[] = $sources[$source_key]['label'];
			}
		}

		echo esc_html(!empty($labels) ? implode(', ', $labels) : 'All');
	}
}, 10, 2);


/* =========================================================
   4. Remote Sources
========================================================= */

if (!function_exists('tg_campaign_remote_sources')) {
	function tg_campaign_remote_sources() {
		return [
			'aquaduck' => [
				'label' => 'Aquaduck',
				'site'  => 'https://www.aquaduck.com.au',
			],
			'paradise_jet_boating' => [
				'label' => 'Paradise Jet Boating',
				'site'  => 'https://www.paradisejetboating.com.au',
			],
			'southern_cross_tours' => [
				'label' => 'Southern Cross Tours',
				'site'  => 'https://southerncrosstours.com.au',
			],
			'quackrduck' => [
				'label' => 'Quack’R’Duck',
				'site'  => 'https://quackrduck.com.au',
			],
			'paradise_waterbikes' => [
				'label' => 'Paradise Waterbikes',
				'site'  => 'https://paradisewaterbikes.com.au',
			],
		];
	}
}

if (!function_exists('tg_campaign_get_selected_sources')) {
	function tg_campaign_get_selected_sources($post_id) {
		$all_sources = tg_campaign_remote_sources();

		$selected_sources = get_post_meta($post_id, '_tg_campaign_sources', true);

		if (!is_array($selected_sources)) {
			$selected_sources = [];
		}

		$selected_sources = array_values(array_filter(array_map('sanitize_key', $selected_sources)));

		if (empty($selected_sources)) {
			return $all_sources;
		}

		return array_intersect_key($all_sources, array_flip($selected_sources));
	}
}

if (!function_exists('tg_campaign_get_source_logos')) {
	function tg_campaign_get_source_logos($post_id) {
		$saved_logos    = get_post_meta($post_id, '_tg_campaign_source_logos', true);
		$remembered     = get_option('tg_campaign_remembered_source_logos', []);
		$available_keys = array_keys(tg_campaign_remote_sources());

		if (!is_array($saved_logos)) {
			$saved_logos = [];
		}

		if (!is_array($remembered)) {
			$remembered = [];
		}

		$clean = [];

		foreach ($available_keys as $source_key) {
			$source_key = sanitize_key($source_key);

			$saved_id    = !empty($saved_logos[$source_key]) ? absint($saved_logos[$source_key]) : 0;
			$remember_id = !empty($remembered[$source_key]) ? absint($remembered[$source_key]) : 0;

			if ($saved_id) {
				$clean[$source_key] = $saved_id;
				continue;
			}

			if ($remember_id) {
				$clean[$source_key] = $remember_id;
			}
		}

		return $clean;
	}
}

if (!function_exists('tg_campaign_get_source_logo_url')) {
	function tg_campaign_get_source_logo_url($post_id, $source_key, $size = 'medium') {
		$source_logos = tg_campaign_get_source_logos($post_id);
		$source_key   = sanitize_key($source_key);

		if (empty($source_logos[$source_key])) {
			return '';
		}

		$url = wp_get_attachment_image_url(absint($source_logos[$source_key]), $size);

		return $url ? $url : '';
	}
}


/* =========================================================
   5. Meta Box
========================================================= */

add_action('add_meta_boxes', function () {
	add_meta_box(
		'tg_campaign_details',
		'Promotion Campaign Details',
		'tg_campaign_render_meta_box',
		'tg_campaign',
		'normal',
		'high'
	);
});

if (!function_exists('tg_campaign_render_meta_box')) {
	function tg_campaign_render_meta_box($post) {
		wp_nonce_field('tg_campaign_save_meta', 'tg_campaign_nonce');

		$campaign_code    = get_post_meta($post->ID, '_tg_campaign_code', true);
		$label            = get_post_meta($post->ID, '_tg_campaign_label', true);
		$heading          = get_post_meta($post->ID, '_tg_campaign_heading', true);
		$intro            = get_post_meta($post->ID, '_tg_campaign_intro', true);
		$selected_sources = get_post_meta($post->ID, '_tg_campaign_sources', true);
		$source_logos     = tg_campaign_get_source_logos($post->ID);

		if (!is_array($selected_sources)) {
			$selected_sources = [];
		}
		?>

		<style>
			.tgCampaignAdminField {
				margin: 0 0 18px;
			}

			.tgCampaignAdminField label {
				display: block;
				font-weight: 700;
				margin-bottom: 6px;
			}

			.tgCampaignAdminField input[type="text"],
			.tgCampaignAdminField textarea {
				width: 100%;
				max-width: 760px;
			}

			.tgCampaignAdminField textarea {
				min-height: 90px;
			}

			.tgCampaignAdminField .description {
				margin-top: 6px;
			}

			.tgCampaignSourceOptions {
				display: grid;
				grid-template-columns: 1fr;
				gap: 10px;
				max-width: 860px;
				padding: 12px;
				background: #fff;
				border: 1px solid #dcdcde;
			}

			.tgCampaignSourceOption {
				display: grid;
				grid-template-columns: minmax(220px, 0.7fr) minmax(280px, 1fr);
				gap: 12px;
				align-items: center;
				padding: 10px;
				background: #f6f7f7;
				border: 1px solid #dcdcde;
			}

			.tgCampaignSourceOptionCheck {
				display: flex !important;
				align-items: center;
				gap: 8px;
				margin: 0 !important;
				font-weight: 600 !important;
			}

			.tgCampaignSourceOptionCheck input {
				margin: 0;
			}

			.tgCampaignSourceLogo {
				display: grid;
				grid-template-columns: 92px 1fr;
				gap: 10px;
				align-items: center;
			}

			.tgCampaignSourceLogoPreview {
				width: 92px;
				height: 54px;
				display: flex;
				align-items: center;
				justify-content: center;
				background: #fff;
				border: 1px solid #dcdcde;
				border-radius: 6px;
				overflow: hidden;
			}

			.tgCampaignSourceLogoPreview img {
				width: 100%;
				height: 100%;
				object-fit: contain;
				display: block;
				padding: 6px;
			}

			.tgCampaignSourceLogoActions {
				display: flex;
				gap: 8px;
				align-items: center;
				flex-wrap: wrap;
			}

			@media (max-width: 782px) {
				.tgCampaignSourceOption,
				.tgCampaignSourceLogo {
					grid-template-columns: 1fr;
				}
			}
		</style>

		<div class="tgCampaignAdminField">
			<label for="_tg_campaign_code">Campaign code</label>
			<input
				type="text"
				id="_tg_campaign_code"
				name="_tg_campaign_code"
				value="<?php echo esc_attr($campaign_code); ?>"
				placeholder="TAG-SCHOOLIES"
			>
			<p class="description">Example: TAG-SCHOOLIES, TAG-GCTP.</p>
		</div>

		<div class="tgCampaignAdminField">
			<label>Brand websites to call</label>

			<div class="tgCampaignSourceOptions">
				<?php foreach (tg_campaign_remote_sources() as $source_key => $source) : ?>
					<?php
					$logo_id  = !empty($source_logos[$source_key]) ? absint($source_logos[$source_key]) : 0;
					$logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'medium') : '';
					?>

					<div class="tgCampaignSourceOption">
						<label class="tgCampaignSourceOptionCheck">
							<input
								type="checkbox"
								name="_tg_campaign_sources[]"
								value="<?php echo esc_attr($source_key); ?>"
								<?php checked(in_array($source_key, $selected_sources, true)); ?>
							>
							<span><?php echo esc_html($source['label']); ?></span>
						</label>

						<div class="tgCampaignSourceLogo">
							<div class="tgCampaignSourceLogoPreview" data-preview="<?php echo esc_attr($source_key); ?>">
								<?php if ($logo_url) : ?>
									<img src="<?php echo esc_url($logo_url); ?>" alt="">
								<?php endif; ?>
							</div>

							<div class="tgCampaignSourceLogoActions">
								<input
									type="hidden"
									name="_tg_campaign_source_logos[<?php echo esc_attr($source_key); ?>]"
									value="<?php echo esc_attr($logo_id); ?>"
									data-input="<?php echo esc_attr($source_key); ?>"
								>

								<button type="button" class="button tgCampaignUploadSourceLogo" data-source="<?php echo esc_attr($source_key); ?>">
									Choose Logo
								</button>

								<button type="button" class="button tgCampaignRemoveSourceLogo" data-source="<?php echo esc_attr($source_key); ?>">
									Remove
								</button>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<p class="description">Leave empty to call all brand websites.</p>
		</div>

		<div class="tgCampaignAdminField">
			<label for="_tg_campaign_label">Small label</label>
			<input
				type="text"
				id="_tg_campaign_label"
				name="_tg_campaign_label"
				value="<?php echo esc_attr($label); ?>"
				placeholder="Current Offers"
			>
		</div>
		
		<div class="tgCampaignAdminField">
			<label for="_tg_campaign_hero_pill_text">Hero card pill text</label>
			<input
				type="text"
				id="_tg_campaign_hero_pill_text"
				name="_tg_campaign_hero_pill_text"
				value="<?php echo esc_attr(get_post_meta($post->ID, '_tg_campaign_hero_pill_text', true)); ?>"
				placeholder="2 FOR 1 OFFER"
			>
			<p class="description">Optional. If filled, this shows in the hero right card pill instead of the small label.</p>
		</div>

		<div class="tgCampaignAdminField">
			<label for="_tg_campaign_heading">Page heading</label>
			<input
				type="text"
				id="_tg_campaign_heading"
				name="_tg_campaign_heading"
				value="<?php echo esc_attr($heading); ?>"
				placeholder="Schoolies Promotions"
			>
		</div>

		<div class="tgCampaignAdminField">
			<label for="_tg_campaign_intro">Page intro</label>
			<textarea
				id="_tg_campaign_intro"
				name="_tg_campaign_intro"
				placeholder="Explore current offers across participating Tours Group experiences."
			><?php echo esc_textarea($intro); ?></textarea>
		</div>

		<script>
			jQuery(function($) {
				$(document).on('click', '.tgCampaignUploadSourceLogo', function(e) {
					e.preventDefault();

					var source = $(this).data('source');
					var input = $('[data-input="' + source + '"]');
					var preview = $('[data-preview="' + source + '"]');

					var frame = wp.media({
						title: 'Choose Brand Logo',
						button: {
							text: 'Use Logo'
						},
						library: {
							type: 'image'
						},
						multiple: false
					});

					frame.on('select', function() {
						var attachment = frame.state().get('selection').first().toJSON();

						input.val(attachment.id);

						var imageUrl = attachment.sizes && attachment.sizes.medium
							? attachment.sizes.medium.url
							: attachment.url;

						preview.html('<img src="' + imageUrl + '" alt="">');
					});

					frame.open();
				});

				$(document).on('click', '.tgCampaignRemoveSourceLogo', function(e) {
					e.preventDefault();

					var source = $(this).data('source');

					$('[data-input="' + source + '"]').val('');
					$('[data-preview="' + source + '"]').empty();
				});
			});
		</script>

		<?php
	}
}


/* =========================================================
   6. Save Meta
========================================================= */

add_action('save_post_tg_campaign', function ($post_id) {

	if (
		!isset($_POST['tg_campaign_nonce']) ||
		!wp_verify_nonce($_POST['tg_campaign_nonce'], 'tg_campaign_save_meta')
	) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$fields = [
		'_tg_campaign_code',
		'_tg_campaign_label',
		'_tg_campaign_hero_pill_text',
		'_tg_campaign_heading',
		'_tg_campaign_intro',
	];

	foreach ($fields as $field) {
		$value = isset($_POST[$field]) ? wp_unslash($_POST[$field]) : '';

		if ($field === '_tg_campaign_code') {
			$value = strtoupper(trim((string) $value));
			update_post_meta($post_id, $field, sanitize_text_field($value));
			continue;
		}

		if ($field === '_tg_campaign_intro') {
			update_post_meta($post_id, $field, sanitize_textarea_field($value));
			continue;
		}

		update_post_meta($post_id, $field, sanitize_text_field($value));
	}

	$available_sources = array_keys(tg_campaign_remote_sources());

	$selected_sources = isset($_POST['_tg_campaign_sources']) && is_array($_POST['_tg_campaign_sources'])
		? wp_unslash($_POST['_tg_campaign_sources'])
		: [];

	$selected_sources = array_values(array_filter(array_map('sanitize_key', $selected_sources)));
	$selected_sources = array_values(array_intersect($selected_sources, $available_sources));

	update_post_meta($post_id, '_tg_campaign_sources', $selected_sources);

	$source_logos_raw = isset($_POST['_tg_campaign_source_logos']) && is_array($_POST['_tg_campaign_source_logos'])
		? wp_unslash($_POST['_tg_campaign_source_logos'])
		: [];

	$source_logos = [];

	foreach ($available_sources as $source_key) {
		$source_key = sanitize_key($source_key);
		$logo_id    = !empty($source_logos_raw[$source_key]) ? absint($source_logos_raw[$source_key]) : 0;

		if ($logo_id) {
			$source_logos[$source_key] = $logo_id;
		}
	}

	update_post_meta($post_id, '_tg_campaign_source_logos', $source_logos);

	if (!empty($source_logos)) {
		$remembered_logos = get_option('tg_campaign_remembered_source_logos', []);

		if (!is_array($remembered_logos)) {
			$remembered_logos = [];
		}

		foreach ($source_logos as $source_key => $logo_id) {
			$remembered_logos[sanitize_key($source_key)] = absint($logo_id);
		}

		update_option('tg_campaign_remembered_source_logos', $remembered_logos, false);
	}

}, 10, 1);


/* =========================================================
   7. Fetch Remote Cards
========================================================= */

if (!function_exists('tg_campaign_fetch_cards')) {
	function tg_campaign_fetch_cards($site_url, $campaign_code) {
		$site_url      = untrailingslashit(esc_url_raw($site_url));
		$campaign_code = sanitize_text_field($campaign_code);

		if (!$site_url || !$campaign_code) {
			return [];
		}

		$cache_key = 'tg_campaign_cards_' . md5($site_url . '|' . $campaign_code);
		$cached    = get_transient($cache_key);

		if ($cached !== false) {
			return is_array($cached) ? $cached : [];
		}

		$endpoint = $site_url . '/wp-json/tag-promos/v1/cards/' . rawurlencode($campaign_code);

		$response = wp_remote_get($endpoint, [
			'timeout'     => 8,
			'redirection' => 3,
			'sslverify'   => true,
		]);

		if (is_wp_error($response)) {
			set_transient($cache_key, [], 10 * MINUTE_IN_SECONDS);
			return [];
		}

		$response_code = (int) wp_remote_retrieve_response_code($response);

		if ($response_code !== 200) {
			set_transient($cache_key, [], 10 * MINUTE_IN_SECONDS);
			return [];
		}

		$body = wp_remote_retrieve_body($response);
		$data = json_decode($body, true);

		if (!is_array($data) || empty($data['cards']) || !is_array($data['cards'])) {
			set_transient($cache_key, [], 10 * MINUTE_IN_SECONDS);
			return [];
		}

		set_transient($cache_key, $data['cards'], HOUR_IN_SECONDS);

		return $data['cards'];
	}
}


/* =========================================================
   8. Render Single Campaign Page
========================================================= */

add_filter('the_content', function ($content) {

	if (!is_singular('tg_campaign') || !in_the_loop() || !is_main_query()) {
		return $content;
	}

	$post_id       = get_the_ID();
	$campaign_code = get_post_meta($post_id, '_tg_campaign_code', true);

	if (!$campaign_code) {
		return $content . '<section class="tgCampaignPromos"><div class="tgCampaignPromosInner"><div class="tgCampaignPromosEmpty"><h2 class="tgTypeComponentHeading">Campaign code missing</h2><p class="tgTypeParagraph">Add a campaign code to this Promotion Campaign post.</p></div></div></section>';
	}

	$label   = get_post_meta($post_id, '_tg_campaign_label', true);
	$heading = get_post_meta($post_id, '_tg_campaign_heading', true);
	$intro   = get_post_meta($post_id, '_tg_campaign_intro', true);

	if (!$label) {
		$label = 'Current Promotions';
	}

	if (!$heading) {
		$heading = get_the_title($post_id);
	}

	if (!$intro) {
		$intro = 'Explore current offers across participating Tours Group experiences.';
	}

	$cards   = [];
	$sources = tg_campaign_get_selected_sources($post_id);

	foreach ($sources as $source_key => $source) {
		$remote_cards = tg_campaign_fetch_cards($source['site'], $campaign_code);

		foreach ($remote_cards as $card) {
			$card['sourceKey']  = $source_key;
			$card['sourceSite'] = $source['site'];
			$cards[] = $card;
		}
	}

	usort($cards, function ($a, $b) {
		$a_priority = !empty($a['priority']) ? (int) $a['priority'] : 999;
		$b_priority = !empty($b['priority']) ? (int) $b['priority'] : 999;

		if ($a_priority === $b_priority) {
			return strcmp($a['title'] ?? '', $b['title'] ?? '');
		}

		return $a_priority <=> $b_priority;
	});

	ob_start();
	?>

	<section class="tgCampaignPromos">
		<div class="tgCampaignPromosInner">

			<div class="tgCampaignPromosHeader">
				<span class="tgTypeLabel tgLabelPill"><?php echo esc_html($label); ?></span>
				<h1 class="tgTypeHeadingLarge"><?php echo esc_html($heading); ?></h1>
				<p class="tgTypeParagraphLarge"><?php echo esc_html($intro); ?></p>
			</div>

			<?php if (!empty(trim(wp_strip_all_tags($content)))) : ?>
				<div class="tgCampaignPromosContent tgTypeParagraph">
					<?php echo wp_kses_post($content); ?>
				</div>
			<?php endif; ?>

			<?php if (!empty($cards)) : ?>
				<div class="tgCampaignPromosGrid">
					<?php foreach ($cards as $card) : ?>
						<?php
						$title       = !empty($card['headline']) ? $card['headline'] : ($card['title'] ?? '');
						$intro_text  = $card['intro'] ?? '';
						$brand       = $card['brand'] ?? '';
						$offer       = $card['offer'] ?? '';
						$promo_code  = $card['promoCode'] ?? '';
						$image       = $card['image'] ?? '';
						$url         = $card['url'] ?? '';
						$products    = !empty($card['products']) && is_array($card['products']) ? $card['products'] : [];
						$button_text = !empty($card['buttonText']) ? $card['buttonText'] : 'View Promotion';
						?>

						<article class="tgCampaignPromoCard">
							<?php if ($image && $url) : ?>
								<a class="tgCampaignPromoMedia" href="<?php echo esc_url($url); ?>">
									<img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
								</a>
							<?php elseif ($image) : ?>
								<div class="tgCampaignPromoMedia">
									<img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
								</div>
							<?php endif; ?>

							<div class="tgCampaignPromoBody">
								<div class="tgCampaignPromoBadges">
									<?php if ($offer) : ?>
										<span class="tgCampaignPromoOffer"><?php echo esc_html($offer); ?></span>
									<?php endif; ?>

									<?php if ($promo_code) : ?>
										<span class="tgCampaignPromoCode"><?php echo esc_html($promo_code); ?></span>
									<?php endif; ?>
								</div>

								<?php if ($brand) : ?>
									<span class="tgTypeLabel"><?php echo esc_html($brand); ?></span>
								<?php endif; ?>

								<?php if ($title) : ?>
									<h2 class="tgTypeComponentHeading"><?php echo esc_html($title); ?></h2>
								<?php endif; ?>

								<?php if ($intro_text) : ?>
									<p class="tgTypeParagraph"><?php echo esc_html($intro_text); ?></p>
								<?php endif; ?>

								<?php if (!empty($products)) : ?>
									<ul class="tgCampaignPromoProducts tgTypeParagraph">
										<?php foreach ($products as $product) : ?>
											<?php if (trim((string) $product) !== '') : ?>
												<li><?php echo esc_html($product); ?></li>
											<?php endif; ?>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<?php if ($url) : ?>
									<div class="tgCampaignPromoAction">
										<a class="tgButton tgButtonPrimary" href="<?php echo esc_url($url); ?>">
											<?php echo esc_html($button_text); ?>
										</a>
									</div>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="tgCampaignPromosEmpty">
					<h2 class="tgTypeComponentHeading">No active promotions available</h2>
					<p class="tgTypeParagraph">There are no active promotions showing for this campaign right now.</p>
				</div>
			<?php endif; ?>

		</div>
	</section>

	<?php
	return ob_get_clean();

}, 20);


/* =========================================================
   9. Frontend CSS
========================================================= */

add_action('wp_head', function () {
	?>
	<style>
		.single-tg_campaign .entry-title {
			display: none;
		}

		.tgCampaignPromos {
			padding: var(--tg-section-padding-lg, 96px) 0;
			background: var(--tg-color-bg-light, #F7F8FA);
		}

		.tgCampaignPromosInner {
			width: min(var(--tg-container, 1280px), calc(100% - 48px));
			margin: 0 auto;
		}

		.tgCampaignPromosHeader {
			max-width: 820px;
			margin: 0 0 var(--tg-spacing-5, 40px);
		}

		.tgCampaignPromosHeader .tgTypeHeadingLarge {
			margin-top: 14px;
		}

		.tgCampaignPromosContent {
			max-width: 820px;
			margin: 0 0 var(--tg-spacing-5, 40px);
		}

		.tgCampaignPromosGrid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: var(--tg-spacing-4, 24px);
		}

		.tgCampaignPromoCard {
			display: flex;
			flex-direction: column;
			background: var(--tg-color-white, #fff);
			border: 1px solid var(--tg-color-border, rgba(15, 23, 42, .12));
			border-radius: var(--tg-radius-lg, 24px);
			overflow: hidden;
			box-shadow: var(--tg-shadow-soft, 0 16px 40px rgba(15, 23, 42, .08));
		}

		.tgCampaignPromoMedia {
			display: block;
			position: relative;
			aspect-ratio: 16 / 10;
			background: var(--tg-color-dark-soft, #111827);
			overflow: hidden;
		}

		.tgCampaignPromoMedia img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
			transition: transform .45s ease;
		}

		.tgCampaignPromoCard:hover .tgCampaignPromoMedia img {
			transform: scale(1.04);
		}

		.tgCampaignPromoBody {
			display: flex;
			flex-direction: column;
			gap: 14px;
			padding: var(--tg-spacing-4, 24px);
			flex: 1;
		}

		.tgCampaignPromoBadges {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
			align-items: center;
		}

		.tgCampaignPromoOffer,
		.tgCampaignPromoCode {
			display: inline-flex;
			align-items: center;
			width: fit-content;
			padding: 4px 10px;
			border-radius: var(--tg-radius-pill, 999px);
			font-size: 12px;
			font-weight: 800;
			letter-spacing: .04em;
			text-transform: uppercase;
		}

		.tgCampaignPromoOffer {
			background: var(--tg-brand-current-accent, var(--tg-color-primary, #0B4F9C));
			color: var(--tg-brand-current-accent-text, var(--tg-color-white, #fff));
		}

		.tgCampaignPromoCode {
			background: var(--tg-color-bg-light, #F7F8FA);
			color: var(--tg-color-secondary, #111827);
			border: 1px solid var(--tg-color-border, rgba(15, 23, 42, .12));
		}

		.tgCampaignPromoProducts {
			margin: 0;
			padding-left: 18px;
		}

		.tgCampaignPromoAction {
			margin-top: auto;
		}

		.tgCampaignPromosEmpty {
			padding: var(--tg-spacing-5, 40px);
			background: var(--tg-color-white, #fff);
			border-radius: var(--tg-radius-lg, 24px);
			border: 1px solid var(--tg-color-border, rgba(15, 23, 42, .12));
		}

		@media (max-width: 1024px) {
			.tgCampaignPromosGrid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
		}

		@media (max-width: 767px) {
			.tgCampaignPromos {
				padding: var(--tg-section-padding-md, 72px) 0;
			}

			.tgCampaignPromosInner {
				width: min(var(--tg-container, 1280px), calc(100% - 24px));
			}

			.tgCampaignPromosGrid {
				grid-template-columns: 1fr;
			}
		}
	</style>
	<?php
}, 40);
