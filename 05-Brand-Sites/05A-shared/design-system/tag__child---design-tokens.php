<?php

/**
 * TAG - Design Tokens
 */
/**
 * Tours Group / TAG - Shared Brand Modules Design System
 *
 * Function: tg_brand_modules_enqueue_design_system()
 *
 * Shared system for all TAG brand websites.
 * Uses TAG colour/layout tokens.
 * Uses Elementor typography tokens where supplied.
 * Prints once in wp_footer.
 */

if (!function_exists('tg_brand_modules_enqueue_design_system')) {
	function tg_brand_modules_enqueue_design_system() {
		static $printed = false;

		if ($printed) {
			return '';
		}

		$printed = true;

		ob_start();
		?>

		<style id="tg-brand-modules-design-system">
			/* =========================================================
			   TAG / Tours Group Shared Design System
			   Colours/layout from TAG.
			   Typography from Elementor global typography tokens.
			========================================================= */

			:root {
				/* =====================================================
				   Core colours
				===================================================== */
				--tag-color-primary: #0B0C10;
				--tag-color-secondary: #FDFDFD;
				--tag-color-white: #FFFFFF;
				--tag-color-black: #0F0F0F;

				--tag-color-text: #C5C6C7;
				--tag-color-body: #616060;
				--tag-color-body-dark: #333333;
				--tag-color-body-alt: #4B4B4B;

				--tag-color-border: #D7D7D7;
				--tag-color-bg-light: #F8F8F8;
				--tag-color-dark-soft: #1C1D1F;
				--tag-color-dark-overlay: rgba(25, 25, 25, 0.48);
				--tag-color-video-overlay: #201400;
				--tag-color-blue: #2A60BA;

				/* =====================================================
				   Main product brand colours
				===================================================== */
				--tag-brand-aqd-blue: #008CD7;
				--tag-brand-aqd-red: #EC2028;
				--tag-brand-aqd-yellow: #FFF500;

				--tag-brand-pjb-yellow: #EDF001;
				--tag-brand-pjb-black: #0F0F0F;

				--tag-brand-sct-green: #009444;
				--tag-brand-sct-blue: #2563EB;

				--tag-brand-qrd-orange: #EE3A10;

				--tag-brand-group-blue: #2A60BA;

				/* Current brand fallback */
				--tag-brand-current-accent: var(--tag-brand-group-blue);
				--tag-brand-current-accent-text: var(--tag-color-white);
				
				/* Current button fallback */
				--tag-button-bg: var(--tag-brand-current-accent);
				--tag-button-text: var(--tag-brand-current-accent-text);
				--tag-button-border: var(--tag-brand-current-accent);

				--tag-button-hover-bg: var(--tag-color-white);
				--tag-button-hover-text: var(--tag-brand-current-accent);
				--tag-button-hover-border: var(--tag-brand-current-accent);

				/* Current secondary button fallback */
				--tag-button-secondary-bg: transparent;
				--tag-button-secondary-text: var(--tag-color-secondary);
				--tag-button-secondary-border: rgba(253, 253, 253, 0.45);

				--tag-button-secondary-hover-bg: var(--tag-color-secondary);
				--tag-button-secondary-hover-text: var(--tag-color-primary);
				--tag-button-secondary-hover-border: var(--tag-color-secondary);

				/* Current pill fallback */
				--tag-pill-bg: var(--tag-brand-current-accent);
				--tag-pill-text: var(--tag-brand-current-accent-text);
				--tag-pill-border: var(--tag-brand-current-accent);

				/* =====================================================
				   Layout
				===================================================== */
				--tag-container-max: 1280px;
				--tag-page-margin: 24px;

				--tag-space-1: 4px;
				--tag-space-2: 8px;
				--tag-space-3: 16px;
				--tag-space-4: 24px;
				--tag-space-5: 32px;
				--tag-space-6: 40px;
				--tag-space-7: 48px;

				--tag-section-padding-lg: clamp(88px, 9vw, 140px);
				--tag-section-padding-md: clamp(64px, 7vw, 104px);
				--tag-section-padding-sm: clamp(44px, 5vw, 72px);

				/* Radius */
				--tag-radius-xs: 4px;
				--tag-radius-sm: 8px;
				--tag-radius-md: 16px;
				--tag-radius-lg: 24px;
				--tag-radius-xl: 32px;
				--tag-radius-pill: 999px;

				/* Shadows */
				--tag-shadow-soft: 0 18px 50px rgba(0, 0, 0, 0.10);
				--tag-shadow-medium: 0 24px 70px rgba(0, 0, 0, 0.16);
				--tag-shadow-dark: 0 30px 90px rgba(0, 0, 0, 0.32);

				/* Transitions */
				--tag-transition-fast: 0.22s ease;
				--tag-transition-default: 0.32s ease;
				--tag-transition-slow: 0.55s ease;

				/* =====================================================
				   Typography token map
				   Elementor typography values with safe fallbacks.
				===================================================== */

				/* Display heading */
				--tag-type-display-font-family: var(--e-global-typography-10faf04-font-family, "Poppins");
				--tag-type-display-size: var(--e-global-typography-10faf04-font-size, clamp(3rem, 6vw, 5.5rem));
				--tag-type-display-weight: var(--e-global-typography-10faf04-font-weight, 700);
				--tag-type-display-line-height: var(--e-global-typography-10faf04-line-height, 1);

				/* Display paragraph */
				--tag-type-display-paragraph-font-family: var(--e-global-typography-cabe9cd-font-family, "Poppins");
				--tag-type-display-paragraph-size: var(--e-global-typography-cabe9cd-font-size, clamp(1.05rem, 1.25vw, 1.15rem));
				--tag-type-display-paragraph-weight: var(--e-global-typography-cabe9cd-font-weight, 400);
				--tag-type-display-paragraph-line-height: var(--e-global-typography-cabe9cd-line-height, 1.25);
				--tag-type-display-paragraph-letter-spacing: var(--e-global-typography-cabe9cd-letter-spacing, 0);

				/* Heading large */
				--tag-type-heading-lg-font-family: var(--e-global-typography-primary-font-family, "Poppins");
				--tag-type-heading-lg-size: var(--e-global-typography-primary-font-size, clamp(2.1rem, 4vw, 4.2rem));
				--tag-type-heading-lg-weight: var(--e-global-typography-primary-font-weight, 700);
				--tag-type-heading-lg-line-height: var(--e-global-typography-primary-line-height, 1.02);

				/* Paragraph large */
				--tag-type-paragraph-lg-font-family: var(--e-global-typography-5387973-font-family, "Poppins");
				--tag-type-paragraph-lg-size: var(--e-global-typography-5387973-font-size, clamp(.9rem, 1.15vw, 1.05rem));
				--tag-type-paragraph-lg-weight: var(--e-global-typography-5387973-font-weight, 400);
				--tag-type-paragraph-lg-line-height: var(--e-global-typography-5387973-line-height, 1.5);
				--tag-type-paragraph-lg-letter-spacing: var(--e-global-typography-5387973-letter-spacing, 0);

				/* Default heading */
				--tag-type-default-heading-font-family: var(--e-global-typography-88305c8-font-family, "Poppins");
				--tag-type-default-heading-size: var(--e-global-typography-88305c8-font-size, clamp(1.8rem, 3vw, 3rem));
				--tag-type-default-heading-weight: var(--e-global-typography-88305c8-font-weight, 700);
				--tag-type-default-heading-line-height: var(--e-global-typography-88305c8-line-height, 1.15);

				/* Default paragraph */
				--tag-type-default-paragraph-font-family: var(--e-global-typography-4387043-font-family, "Poppins");
				--tag-type-default-paragraph-size: var(--e-global-typography-4387043-font-size, .9rem);
				--tag-type-default-paragraph-weight: var(--e-global-typography-4387043-font-weight, 400);
				--tag-type-default-paragraph-line-height: var(--e-global-typography-4387043-line-height, 1.5);
				--tag-type-default-paragraph-letter-spacing: var(--e-global-typography-4387043-letter-spacing, 0);

				/* Component heading */
				--tag-type-component-heading-font-family: var(--e-global-typography-e045711-font-family, "Poppins");
				--tag-type-component-heading-size: var(--e-global-typography-e045711-font-size, clamp(.9rem, 1.5vw, 1rem));
				--tag-type-component-heading-weight: var(--e-global-typography-e045711-font-weight, 700);
				--tag-type-component-heading-line-height: var(--e-global-typography-e045711-line-height, 1.15);

				/* Component paragraph */
				--tag-type-component-paragraph-font-family: var(--e-global-typography-4387043-font-family, "Poppins");
				--tag-type-component-paragraph-size: var(--e-global-typography-4387043-font-size, .75rem);
				--tag-type-component-paragraph-weight: var(--e-global-typography-4387043-font-weight, 600);
				--tag-type-component-paragraph-line-height: var(--e-global-typography-4387043-line-height, 1.7);
				--tag-type-component-paragraph-letter-spacing: var(--e-global-typography-4387043-letter-spacing, 0);

				/* Actions / buttons / links / navigation */
				--tag-type-action-font-family: var(--e-global-typography-b6194a1-font-family, "Raleway");
				--tag-type-action-size: var(--e-global-typography-b6194a1-font-size, 0.7rem);
				--tag-type-action-weight: var(--e-global-typography-b6194a1-font-weight, 700);
				--tag-type-action-line-height: var(--e-global-typography-b6194a1-line-height, 1.2);
				--tag-type-action-letter-spacing: var(--e-global-typography-b6194a1-letter-spacing, 0.12em);
				--tag-type-action-text-transform: var(--e-global-typography-b6194a1-text-transform, uppercase);

				/* Legacy font aliases */
				--tag-font-heading: var(--tag-type-default-heading-font-family), Arial, sans-serif;
				--tag-font-body: var(--tag-type-default-paragraph-font-family), Arial, sans-serif;
				--tag-font-button: var(--tag-type-action-font-family), Arial, sans-serif;
				--tag-font-menu: var(--tag-type-action-font-family), Arial, sans-serif;

				/* Legacy body/button aliases */
				--tag-type-body-size: var(--tag-type-default-paragraph-size);
				--tag-type-body-line-height: var(--tag-type-default-paragraph-line-height);
				--tag-type-body-weight: var(--tag-type-default-paragraph-weight);

				--tag-type-label-size: var(--tag-type-action-size);
				--tag-type-label-line-height: var(--tag-type-action-line-height);
				--tag-type-label-weight: var(--tag-type-action-weight);
				--tag-type-label-letter-spacing: var(--tag-type-action-letter-spacing);

				--tag-type-button-size: var(--tag-type-action-size);
				--tag-type-button-line-height: var(--tag-type-action-line-height);
				--tag-type-button-weight: var(--tag-type-action-weight);
				--tag-type-button-letter-spacing: var(--tag-type-action-letter-spacing);
			}

			@media (max-width: 767px) {
				:root {
					--tag-page-margin: 12px;
					--tag-section-padding-lg: 68px;
					--tag-section-padding-md: 56px;
					--tag-section-padding-sm: 42px;
					--tag-radius-lg: 20px;
					--tag-radius-xl: 24px;
				}
			}

			/* =========================================================
			   Backward compatibility aliases
			   Existing tg* modules can keep working.
			========================================================= */

			:root {
				--tg-color-primary: var(--tag-color-primary);
				--tg-color-secondary: var(--tag-color-secondary);
				--tg-color-white: var(--tag-color-white);
				--tg-color-black: var(--tag-color-black);
				--tg-color-text: var(--tag-color-text);
				--tg-color-body: var(--tag-color-body);
				--tg-color-body-dark: var(--tag-color-body-dark);
				--tg-color-body-alt: var(--tag-color-body-alt);
				--tg-color-border: var(--tag-color-border);
				--tg-color-bg-light: var(--tag-color-bg-light);
				--tg-color-dark-soft: var(--tag-color-dark-soft);
				--tg-color-dark-overlay: var(--tag-color-dark-overlay);
				--tg-color-video-overlay: var(--tag-color-video-overlay);
				--tg-color-blue: var(--tag-color-blue);

				--tg-brand-aquaduck-blue: var(--tag-brand-aqd-blue);
				--tg-brand-aquaduck-red: var(--tag-brand-aqd-red);
				--tg-brand-aquaduck-yellow: var(--tag-brand-aqd-yellow);

				--tg-brand-pjb-yellow: var(--tag-brand-pjb-yellow);
				--tg-brand-pjb-black: var(--tag-brand-pjb-black);

				--tg-brand-sct-green: var(--tag-brand-sct-green);
				--tg-brand-sct-blue: var(--tag-brand-sct-blue);

				--tg-brand-qrd-orange: var(--tag-brand-qrd-orange);

				--tg-brand-current-accent: var(--tag-brand-current-accent);
				--tg-brand-current-accent-text: var(--tag-brand-current-accent-text);
				
				--tg-button-bg: var(--tag-button-bg);
				--tg-button-text: var(--tag-button-text);
				--tg-button-border: var(--tag-button-border);

				--tg-button-hover-bg: var(--tag-button-hover-bg);
				--tg-button-hover-text: var(--tag-button-hover-text);
				--tg-button-hover-border: var(--tag-button-hover-border);

				--tg-pill-bg: var(--tag-pill-bg);
				--tg-pill-text: var(--tag-pill-text);
				--tg-pill-border: var(--tag-pill-border);

				--tg-container-max: var(--tag-container-max);
				--tg-page-margin: var(--tag-page-margin);

				--tg-space-1: var(--tag-space-1);
				--tg-space-2: var(--tag-space-2);
				--tg-space-3: var(--tag-space-3);
				--tg-space-4: var(--tag-space-4);
				--tg-space-5: var(--tag-space-5);
				--tg-space-6: var(--tag-space-6);
				--tg-space-7: var(--tag-space-7);

				--tg-section-padding-lg: var(--tag-section-padding-lg);
				--tg-section-padding-md: var(--tag-section-padding-md);
				--tg-section-padding-sm: var(--tag-section-padding-sm);

				--tg-radius-xs: var(--tag-radius-xs);
				--tg-radius-sm: var(--tag-radius-sm);
				--tg-radius-md: var(--tag-radius-md);
				--tg-radius-lg: var(--tag-radius-lg);
				--tg-radius-xl: var(--tag-radius-xl);
				--tg-radius-pill: var(--tag-radius-pill);

				--tg-shadow-soft: var(--tag-shadow-soft);
				--tg-shadow-medium: var(--tag-shadow-medium);
				--tg-shadow-dark: var(--tag-shadow-dark);

				--tg-transition-fast: var(--tag-transition-fast);
				--tg-transition-default: var(--tag-transition-default);
				--tg-transition-slow: var(--tag-transition-slow);
			}

			/* =========================================================
			   Typography classes
			   Single source of truth.
			========================================================= */

			.tgTypeDisplayHeading {
				font-family: var(--tag-type-display-font-family), Sans-serif !important;
				font-size: var(--tag-type-display-size) !important;
				font-weight: var(--tag-type-display-weight) !important;
				line-height: var(--tag-type-display-line-height) !important;
				text-transform: none !important;
				margin-top: 0 !important;
			}

			.tgTypeDisplayParagraph {
				font-family: var(--tag-type-display-paragraph-font-family), Sans-serif !important;
				font-size: var(--tag-type-display-paragraph-size) !important;
				font-weight: var(--tag-type-display-paragraph-weight) !important;
				line-height: var(--tag-type-display-paragraph-line-height) !important;
				letter-spacing: var(--tag-type-display-paragraph-letter-spacing) !important;
				text-transform: none !important;
			}

			.tgTypeHeadingLg {
				font-family: var(--tag-type-heading-lg-font-family), Sans-serif !important;
				font-size: var(--tag-type-heading-lg-size) !important;
				font-weight: var(--tag-type-heading-lg-weight) !important;
				line-height: var(--tag-type-heading-lg-line-height) !important;
				text-transform: none !important;
				margin-top: 0 !important;
			}

			.tgTypeHeadingLgParagraph {
				font-family: var(--tag-type-paragraph-lg-font-family), Sans-serif !important;
				font-size: var(--tag-type-paragraph-lg-size) !important;
				font-weight: var(--tag-type-paragraph-lg-weight) !important;
				line-height: var(--tag-type-paragraph-lg-line-height) !important;
				letter-spacing: var(--tag-type-paragraph-lg-letter-spacing) !important;
				text-transform: none !important;
			}

			.tgTypeDefaultHeading {
				font-family: var(--tag-type-default-heading-font-family), Sans-serif !important;
				font-size: var(--tag-type-default-heading-size) !important;
				font-weight: var(--tag-type-default-heading-weight) !important;
				line-height: var(--tag-type-default-heading-line-height) !important;
				text-transform: none !important;
				margin-top: 0 !important;
			}

			.tgTypeDefaultParagraph {
				font-family: var(--tag-type-default-paragraph-font-family), Sans-serif !important;
				font-size: var(--tag-type-default-paragraph-size) !important;
				font-weight: var(--tag-type-default-paragraph-weight) !important;
				line-height: var(--tag-type-default-paragraph-line-height) !important;
				letter-spacing: var(--tag-type-default-paragraph-letter-spacing) !important;
				text-transform: none !important;
			}

			.tgTypeComponentHeading {
				font-family: var(--tag-type-component-heading-font-family), Sans-serif !important;
				font-size: var(--tag-type-component-heading-size) !important;
				font-weight: var(--tag-type-component-heading-weight) !important;
				line-height: var(--tag-type-component-heading-line-height) !important;
				text-transform: none !important;
				margin-top: 0 !important;
			}

			.tgTypeComponentParagraph {
				font-family: var(--tag-type-component-paragraph-font-family), Sans-serif !important;
				font-size: var(--tag-type-component-paragraph-size) !important;
				font-weight: var(--tag-type-component-paragraph-weight) !important;
				line-height: var(--tag-type-component-paragraph-line-height) !important;
				letter-spacing: var(--tag-type-component-paragraph-letter-spacing) !important;
				text-transform: none !important;
			}

			.tgTypeLabel,
			.tgTypeSubLabel {
				font-family: var(--tag-type-action-font-family), Sans-serif !important;
				font-size: var(--tag-type-action-size) !important;
				font-weight: var(--tag-type-action-weight) !important;
				line-height: var(--tag-type-action-line-height) !important;
				letter-spacing: var(--tag-type-action-letter-spacing) !important;
				text-transform: var(--tag-type-action-text-transform) !important;
			}

			.tgTypeTextButton,
			.tgTypeActionText,
			.tgTypeMenuText {
				font-family: var(--tag-type-action-font-family), Sans-serif !important;
				font-size: var(--tag-type-action-size) !important;
				font-weight: var(--tag-type-action-weight) !important;
				line-height: var(--tag-type-action-line-height) !important;
				letter-spacing: var(--tag-type-action-letter-spacing) !important;
				text-transform: var(--tag-type-action-text-transform) !important;
			}

			.tgLabelPill {
				display: inline-flex !important;
				align-items: center !important;
				width: fit-content !important;

				background-color: var(--tag-pill-bg);
				color: var(--tag-pill-text);

				padding: 4px 8px !important;
				border-radius: var(--tag-radius-xs) !important;
				border: 1px solid var(--tag-pill-border);

				text-decoration: none !important;
			}
			/* =========================================================
			   Container / section helpers
			========================================================= */

			.tgBrandSectionInner,
			.tgBrandSectionInnerWide,
			.tgBrandHeroInner,
			.tgBrandHeroBarWrap {
				width: 100% !important;
				max-width: var(--tag-container-max) !important;
				margin-left: auto !important;
				margin-right: auto !important;
				padding-left: var(--tag-page-margin) !important;
				padding-right: var(--tag-page-margin) !important;
				box-sizing: border-box !important;
			}

			.tgBrandSection {
				position: relative !important;
				width: 100% !important;
				padding-top: var(--tag-section-padding-md) !important;
				padding-bottom: var(--tag-section-padding-md) !important;
				margin: 0 !important;
				box-sizing: border-box !important;
			}

			.tgBrandSection *,
			.tgBrandSection *::before,
			.tgBrandSection *::after {
				box-sizing: border-box !important;
			}

			.tgBrandSectionDark {
				background: var(--tag-color-primary) !important;
				color: var(--tag-color-secondary) !important;
			}

			.tgBrandSectionLight {
				background: var(--tag-color-bg-light) !important;
				color: var(--tag-color-primary) !important;
			}

			.tgBrandSectionWhite {
				background: var(--tag-color-secondary) !important;
				color: var(--tag-color-primary) !important;
			}

			.tgBrandSectionHeader {
				max-width: 780px !important;
				margin-bottom: var(--tag-space-5) !important;
			}

			.tgBrandSectionHeaderCenter {
				max-width: 860px !important;
				margin-left: auto !important;
				margin-right: auto !important;
				text-align: center !important;
				margin-bottom: var(--tag-space-5) !important;
			}

			.tgBrandSectionLabel {
				margin-bottom: var(--tag-space-3) !important;
			}

			.tgBrandSectionTitle {
				margin: 0 !important;
				color: inherit !important;
			}

			.tgBrandSectionText {
				margin-top: var(--tag-space-3) !important;
				color: var(--tag-color-body) !important;
			}

			.tgBrandSectionDark .tgBrandSectionText {
				color: var(--tag-color-text) !important;
			}

			.tgBrandSection a {
				text-decoration: none !important;
				text-decoration-line: none !important;
				box-shadow: none !important;
			}

			.tgBrandSection a:hover,
			.tgBrandSection a:focus,
			.tgBrandSection a:active {
				text-decoration: none !important;
				text-decoration-line: none !important;
				box-shadow: none !important;
			}

			/* =========================================================
			   Cards
			========================================================= */

			.tgBrandCard {
				position: relative !important;
				background: var(--tag-color-secondary) !important;
				border: 2px solid var(--tag-brand-current-accent) !important;
				border-radius: var(--tag-radius-sm) !important;
				box-shadow: var(--tag-shadow-soft) !important;
				overflow: hidden !important;
				color: var(--tag-color-primary) !important;
			}

			.tgBrandCardDark {
				background: var(--tag-color-dark-soft) !important;
				border-color: rgba(253, 253, 253, 0.12) !important;
				color: var(--tag-color-secondary) !important;
			}

			.tgBrandGlassCard {
				position: relative !important;
				background: rgba(253, 253, 253, 0.10) !important;
				border: 1px solid rgba(253, 253, 253, 0.22) !important;
				border-radius: var(--tag-radius-sm) !important;
				backdrop-filter: blur(18px) !important;
				-webkit-backdrop-filter: blur(18px) !important;
				box-shadow: var(--tag-shadow-dark) !important;
				color: var(--tag-color-secondary) !important;
			}

			/* =========================================================
			   Primary animated button
			   Single source of truth.
			========================================================= */

			.tgAnimatedButton,
			a.tgAnimatedButton {
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
				gap: var(--tag-space-2) !important;

				font-family: var(--tag-type-action-font-family), Sans-serif !important;
				font-size: var(--tag-type-action-size) !important;
				font-weight: var(--tag-type-action-weight) !important;
				line-height: var(--tag-type-action-line-height) !important;
				letter-spacing: var(--tag-type-action-letter-spacing) !important;
				text-transform: var(--tag-type-action-text-transform) !important;

				min-height: 44px !important;
				padding: 12px 24px !important;

				border-width: 1px;
				border-style: solid;
				border-color: var(--tag-button-border);
				border-radius: var(--tag-radius-xs) !important;

				background: var(--tag-button-bg);
				background-color: var(--tag-button-bg);
				background-image: none;

				color: var(--tag-button-text);

				text-decoration: none !important;
				text-decoration-line: none !important;
				text-shadow: none !important;
				box-shadow: none !important;

				position: relative !important;
				overflow: hidden !important;
				isolation: isolate !important;
				z-index: 0 !important;

				appearance: none !important;
				-webkit-appearance: none !important;
				cursor: pointer !important;

				transition:
					color 0.28s ease,
					border-color 0.28s ease,
					background-color 0.28s ease !important;
			}

			.tgAnimatedButton *,
			a.tgAnimatedButton * {
				color: inherit;
				text-decoration: none !important;
				text-decoration-line: none !important;
				box-shadow: none !important;
			}

			.tgAnimatedButton > span,
			a.tgAnimatedButton > span {
				position: relative !important;
				z-index: 2 !important;
				display: inline-flex !important;
				align-items: center !important;
				color: inherit;
				text-decoration: none !important;
				text-decoration-line: none !important;
			}

			.tgAnimatedButton::before,
			a.tgAnimatedButton::before {
				content: "" !important;
				position: absolute !important;
				inset: 0 !important;
				z-index: -1 !important;
				background: var(--tag-button-hover-bg);
				transform: scaleY(0) !important;
				transform-origin: bottom !important;
				transition: transform 0.42s ease !important;
				pointer-events: none !important;
			}

			.tgAnimatedButton::after,
			a.tgAnimatedButton::after,
			.tgAnimatedButton > span::before,
			.tgAnimatedButton > span::after,
			a.tgAnimatedButton > span::before,
			a.tgAnimatedButton > span::after {
				content: none !important;
				display: none !important;
			}

			.tgAnimatedButton:visited,
			a.tgAnimatedButton:visited {
				color: var(--tag-button-text);
				background: var(--tag-button-bg);
				background-color: var(--tag-button-bg);
				background-image: none;
				border-color: var(--tag-button-border);
				text-decoration: none !important;
				text-decoration-line: none !important;
				box-shadow: none !important;
			}

			.tgAnimatedButton:hover,
			.tgAnimatedButton:focus,
			.tgAnimatedButton:active,
			a.tgAnimatedButton:hover,
			a.tgAnimatedButton:focus,
			a.tgAnimatedButton:active {
				color: var(--tag-button-hover-text);
				background-image: none;
				border-color: var(--tag-button-hover-border);
				text-decoration: none !important;
				text-decoration-line: none !important;
				box-shadow: none !important;
			}

			.tgAnimatedButton:hover::before,
			.tgAnimatedButton:focus::before,
			.tgAnimatedButton:active::before,
			a.tgAnimatedButton:hover::before,
			a.tgAnimatedButton:focus::before,
			a.tgAnimatedButton:active::before {
				transform: scaleY(1) !important;
			}

			.tgAnimatedButtonSecondary,
			a.tgAnimatedButtonSecondary {
				background: var(--tag-button-secondary-bg);
				background-color: var(--tag-button-secondary-bg);
				background-image: none;
				color: var(--tag-button-secondary-text);
				border-color: var(--tag-button-secondary-border);
			}

			.tgAnimatedButtonSecondary::before,
			a.tgAnimatedButtonSecondary::before {
				background: var(--tag-button-secondary-hover-bg);
			}

			.tgAnimatedButtonSecondary:visited,
			a.tgAnimatedButtonSecondary:visited {
				color: var(--tag-button-secondary-text);
				background: var(--tag-button-secondary-bg);
				background-color: var(--tag-button-secondary-bg);
				background-image: none;
				border-color: var(--tag-button-secondary-border);
				text-decoration: none !important;
				text-decoration-line: none !important;
				box-shadow: none !important;
			}

			.tgAnimatedButtonSecondary:hover,
			.tgAnimatedButtonSecondary:focus,
			.tgAnimatedButtonSecondary:active,
			a.tgAnimatedButtonSecondary:hover,
			a.tgAnimatedButtonSecondary:focus,
			a.tgAnimatedButtonSecondary:active {
				color: var(--tag-button-secondary-hover-text);
				background: var(--tag-button-secondary-hover-bg);
				background-color: var(--tag-button-secondary-hover-bg);
				background-image: none;
				border-color: var(--tag-button-secondary-hover-border);
				text-decoration: none !important;
				text-decoration-line: none !important;
				box-shadow: none !important;
			}

			@media (max-width: 767px) {
				.tgAnimatedButton,
				a.tgAnimatedButton {
					width: 100% !important;
				}
			}
			/* =========================================================
			   Text action links
			========================================================= */

			.tgActionLinkItem {
				display: inline-flex !important;
				flex-direction: row-reverse !important;
				justify-content: space-between !important;
				align-items: center !important;
				gap: var(--tag-space-2) !important;
				width: fit-content !important;
				text-decoration: none !important;
				color: inherit !important;
			}

			.tgActionLinkText {
				position: relative !important;
				display: inline-block !important;
				overflow: hidden !important;
				text-decoration: none !important;
			}

			.tgActionLinkText::after {
				content: "" !important;
				position: absolute !important;
				left: 0 !important;
				bottom: 0 !important;
				width: 100% !important;
				height: 2px !important;
				background: currentColor !important;
				transform: translateX(0) !important;
			}

			.tgActionLinkIcon {
				display: inline-flex !important;
				transition: transform 0.28s ease !important;
				transform-origin: center !important;
			}

			.tgActionLinkItem:hover .tgActionLinkText::after,
			.tgActionLinkItem:focus .tgActionLinkText::after {
				animation: tgUnderlineTrainSlide 0.78s ease forwards !important;
			}

			.tgActionLinkItem:hover .tgActionLinkIcon,
			.tgActionLinkItem:focus .tgActionLinkIcon,
			.tgActionLinkItem:active .tgActionLinkIcon {
				transform: rotate(-45deg) !important;
			}

			@keyframes tgUnderlineTrainSlide {
				0% { transform: translateX(0); }
				38% { transform: translateX(-100%); }
				55% { transform: translateX(-100%); }
				56% { transform: translateX(100%); }
				100% { transform: translateX(0); }
			}

			/* =========================================================
			   Material icons helper
			========================================================= */

			.tgMaterialIcon {
				font-family: "Material Symbols Rounded" !important;
				font-weight: normal !important;
				font-style: normal !important;
				font-size: 22px !important;
				line-height: 1 !important;
				letter-spacing: normal !important;
				text-transform: none !important;
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
				white-space: nowrap !important;
				word-wrap: normal !important;
				direction: ltr !important;
				-webkit-font-feature-settings: "liga" !important;
				-webkit-font-smoothing: antialiased !important;
				font-feature-settings: "liga" !important;
			}

			/* =========================================================
			   Media helpers
			========================================================= */

			.tgMediaFill,
			.tgMediaFill img {
				width: 100% !important;
				height: 100% !important;
				display: block !important;
			}

			.tgMediaFill img {
				object-fit: cover !important;
				object-position: center !important;
				max-width: none !important;
				border: 0 !important;
				box-shadow: none !important;
			}

			.tgImageRounded {
				border-radius: var(--tag-radius-sm) !important;
				overflow: hidden !important;
			}

			.tgImageSoftShadow {
				box-shadow: var(--tag-shadow-soft) !important;
			}

			/* =========================================================
			   Brand accent helpers
			========================================================= */

			.tgBrandAccentAquaduck,
			.tgBrandAccentAQDGC,
			.tgBrandAccentAQDSC {
				--tag-brand-current-accent: var(--tag-brand-aqd-blue);
				--tag-brand-current-accent-text: var(--tag-color-white);
				--tg-brand-current-accent: var(--tag-brand-current-accent);
				--tg-brand-current-accent-text: var(--tag-brand-current-accent-text);
			}

			.tgBrandAccentPjb,
			.tgBrandAccentPJB {
				--tag-brand-current-accent: var(--tag-brand-pjb-yellow);
				--tag-brand-current-accent-text: var(--tag-brand-pjb-black);
				--tg-brand-current-accent: var(--tag-brand-current-accent);
				--tg-brand-current-accent-text: var(--tag-brand-current-accent-text);
			}

			.tgBrandAccentSct,
			.tgBrandAccentSCT {
				--tag-brand-current-accent: var(--tag-brand-sct-green);
				--tag-brand-current-accent-text: var(--tag-color-white);
				--tg-brand-current-accent: var(--tag-brand-current-accent);
				--tg-brand-current-accent-text: var(--tag-brand-current-accent-text);
			}

			.tgBrandAccentQrd,
			.tgBrandAccentQRD {
				--tag-brand-current-accent: var(--tag-brand-qrd-orange);
				--tag-brand-current-accent-text: var(--tag-color-white);
				--tg-brand-current-accent: var(--tag-brand-current-accent);
				--tg-brand-current-accent-text: var(--tag-brand-current-accent-text);
			}

			.tgBrandAccentGroup,
			.tgBrandAccentTAG,
			.tgBrandAccentPWS,
			.tgBrandAccentPWD,
			.tgBrandAccentOZTX,
			.tgBrandAccentWaterbikes,
			.tgBrandAccentParadiseWaterbikes,
			.tgBrandAccentParadiseWatersports {
				--tag-brand-current-accent: var(--tag-brand-group-blue);
				--tag-brand-current-accent-text: var(--tag-color-white);
				--tg-brand-current-accent: var(--tag-brand-current-accent);
				--tg-brand-current-accent-text: var(--tag-brand-current-accent-text);
			}

			/* =========================================================
			   Reusable reveal animation
			========================================================= */

			.tgReveal .tgRevealKicker,
			.tgReveal .tgRevealTitle,
			.tgReveal .tgRevealText,
			.tgReveal .tgRevealAction {
				opacity: 0;
				will-change: opacity, transform;
			}

			.tgReveal .tgRevealKicker,
			.tgReveal .tgRevealTitle,
			.tgReveal .tgRevealText {
				transform: translateY(-24px);
			}

			.tgReveal .tgRevealAction {
				transform: translateY(24px);
			}

			.tgReveal.tgRevealActive .tgRevealKicker,
			.tgReveal.tgRevealActive .tgRevealTitle,
			.tgReveal.tgRevealActive .tgRevealText {
				animation: tgRevealDropIn 0.7s ease forwards;
			}

			.tgReveal.tgRevealActive .tgRevealAction {
				animation: tgRevealRiseIn 0.9s ease forwards;
			}

			.tgReveal.tgRevealActive .tgRevealKicker { animation-delay: 0.1s; }
			.tgReveal.tgRevealActive .tgRevealTitle { animation-delay: 0.3s; }
			.tgReveal.tgRevealActive .tgRevealText { animation-delay: 0.5s; }
			.tgReveal.tgRevealActive .tgRevealAction { animation-delay: 0.85s; }

			.tgReveal .tgRevealUnderline {
				position: relative;
				display: inline-block;
				overflow: hidden;
			}

			.tgReveal .tgRevealUnderline::after {
				content: "";
				position: absolute;
				left: 0;
				bottom: 0;
				width: 100%;
				height: 2px;
				background: currentColor;
				transform: scaleX(0);
				transform-origin: left center;
			}

			.tgReveal.tgRevealActive .tgRevealUnderline::after {
				animation: tgRevealUnderlineLoad 0.65s ease forwards;
				animation-delay: 1.65s;
			}

			.tgReveal a:hover .tgRevealUnderline::after,
			.tgReveal a:focus .tgRevealUnderline::after {
				animation: tgRevealUnderlineTrainSlide 0.78s ease forwards;
			}

			@keyframes tgRevealDropIn {
				from { opacity: 0; transform: translateY(-24px); }
				to { opacity: 1; transform: translateY(0); }
			}

			@keyframes tgRevealRiseIn {
				from { opacity: 0; transform: translateY(24px); }
				to { opacity: 1; transform: translateY(0); }
			}

			@keyframes tgRevealUnderlineLoad {
				from { transform: scaleX(0); }
				to { transform: scaleX(1); }
			}

			@keyframes tgRevealUnderlineTrainSlide {
				0% { transform: translateX(0); }
				38% { transform: translateX(-100%); }
				55% { transform: translateX(-100%); }
				56% { transform: translateX(100%); }
				100% { transform: translateX(0); }
			}

			@media (prefers-reduced-motion: reduce) {
				.tgReveal .tgRevealKicker,
				.tgReveal .tgRevealTitle,
				.tgReveal .tgRevealText,
				.tgReveal .tgRevealAction {
					opacity: 1 !important;
					transform: none !important;
					animation: none !important;
				}

				.tgReveal .tgRevealUnderline::after {
					transform: scaleX(1) !important;
					animation: none !important;
				}
			}
		</style>

		<script>
			document.addEventListener("DOMContentLoaded", function () {
				const revealSections = document.querySelectorAll(".tgReveal");

				if (!revealSections.length) {
					return;
				}

				const observer = new IntersectionObserver(function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							entry.target.classList.add("tgRevealActive");
							observer.unobserve(entry.target);
						}
					});
				}, {
					threshold: 0.25
				});

				revealSections.forEach(function (section) {
					observer.observe(section);
				});
			});
		</script>

		<?php
		return ob_get_clean();
	}
}

add_action('wp_footer', function () {
	if (function_exists('tg_brand_modules_enqueue_design_system')) {
		echo tg_brand_modules_enqueue_design_system();
	}
}, 9999);

add_action('wp_enqueue_scripts', function () {

	wp_enqueue_style(
		'tg-google-fonts-poppins',
		'https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'tg-material-symbols-rounded',
		'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,0,0',
		[],
		null
	);

}, 20);
