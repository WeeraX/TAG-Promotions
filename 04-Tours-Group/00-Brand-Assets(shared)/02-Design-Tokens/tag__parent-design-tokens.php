<?php

/**
 * Design Tokens - Modules
 */
/**
 * Tours Group Brand Modules - Shared Design System
 *
 * Uses Elementor global CSS variables only.
 * Does NOT use Elementor HTML/widget classes.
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
			   Tours Group Brand Modules Design System
			   Elementor global values only
			   No Elementor HTML/widget classes
			========================================================= */

			:root {
				/* Core colours */
				--tg-color-primary: var(--e-global-color-primary, #0B0C10);
				--tg-color-secondary: var(--e-global-color-secondary, #FDFDFD);
				--tg-color-text: var(--e-global-color-text, #C5C6C7);
				--tg-color-accent: var(--e-global-color-accent, #0B0C10);

				--tg-color-body-dark: var(--e-global-color-d6e4d68, #333333);
				--tg-color-border: var(--e-global-color-fa3648d, #D7D7D7);
				--tg-color-bg-light: var(--e-global-color-b9b33ee, #F8F8F8);
				--tg-color-dark-overlay: var(--e-global-color-d64b5e4, #1919197A);
				--tg-color-primary-overlay: var(--e-global-color-7b3c481, #66FCF14D);
				--tg-color-dark-soft: var(--e-global-color-ab1800e, #1C1D1F);
				--tg-color-body: var(--e-global-color-49ad587, #616060);
				--tg-color-video-overlay: var(--e-global-color-78cafd8, #201400);
				--tg-color-body-alt: var(--e-global-color-ca3ed1f, #4B4B4B);
				--tg-color-blue: var(--e-global-color-dc434e0, #2A60BA);
				--tg-color-white: var(--e-global-color-7f28063, #FFFFFF);
									  
				/* Team accent colours */
				--tg-color-team-accent: var(--e-global-color-f554441, #2563EB);
				--tg-color-team-accent-text: var(--tg-color-secondary);

				/* Brand colours */
				--tg-brand-aquaduck-blue: var(--e-global-color-58de140, #008CD7);
				--tg-brand-aquaduck-red: var(--e-global-color-83cdced, #EC2028);
				--tg-brand-aquaduck-yellow: var(--e-global-color-249d4eb, #FFF500);
				--tg-brand-pjb-yellow: var(--e-global-color-bc14c96, #EDF001);
				--tg-brand-pjb-black: var(--e-global-color-ad99383, #0F0F0F);
				--tg-brand-sct-green: var(--e-global-color-bc48f81, #009444);
				--tg-brand-sct-blue: var(--e-global-color-f554441, #2563EB);
				--tg-brand-qrd-orange: var(--e-global-color-091e6db, #EE3A10);

				--tg-brand-current-accent: var(--tg-color-blue);

				/* Layout */
				--tg-container-max: 1280px;
				--tg-page-margin: 24px;

				/* 4px rhythm */
				--tg-space-1: 4px;
				--tg-space-2: 8px;
				--tg-space-3: 16px;
				--tg-space-4: 24px;
				--tg-space-5: 32px;

				/* Vertical section spacing - case based */
				--tg-section-padding-lg: clamp(88px, 9vw, 140px);
				--tg-section-padding-md: clamp(64px, 7vw, 104px);
				--tg-section-padding-sm: clamp(44px, 5vw, 72px);

				/* Radius */
				--tg-radius-xs: 4px;
				--tg-radius-sm: 8px;
				--tg-radius-md: 16px;
				--tg-radius-lg: 24px;
				--tg-radius-xl: 32px;
				--tg-radius-pill: 999px;

				/* Shadows */
				--tg-shadow-soft: 0 18px 50px rgba(0, 0, 0, 0.10);
				--tg-shadow-medium: 0 24px 70px rgba(0, 0, 0, 0.16);
				--tg-shadow-dark: 0 30px 90px rgba(0, 0, 0, 0.32);

				/* Transitions */
				--tg-transition-fast: 0.22s ease;
				--tg-transition-default: 0.32s ease;
				--tg-transition-slow: 0.55s ease;
			}

			@media (max-width: 767px) {
				:root {
					--tg-page-margin: 12px;
					--tg-section-padding-lg: 68px;
					--tg-section-padding-md: 56px;
					--tg-section-padding-sm: 42px;
					--tg-radius-lg: 20px;
					--tg-radius-xl: 24px;
				}
			}

			/* =========================================================
			   Typography System
			========================================================= */

			.tgTypeDisplayHeading {
				font-family: var(--e-global-typography-3351793-font-family), Sans-serif;
				font-size: var(--e-global-typography-3351793-font-size);
				font-weight: var(--e-global-typography-3351793-font-weight);
				line-height: var(--e-global-typography-3351793-line-height);
			}

			.tgTypeDisplayParagraph {
				font-family: var(--e-global-typography-8351b0a-font-family), Sans-serif;
				font-size: var(--e-global-typography-8351b0a-font-size);
				font-weight: var(--e-global-typography-8351b0a-font-weight);
				line-height: var(--e-global-typography-8351b0a-line-height);
				letter-spacing: var(--e-global-typography-8351b0a-letter-spacing);
			}

			.tgTypeLabel {
				font-family: var(--e-global-typography-a38914c-font-family), Sans-serif;
				font-size: var(--e-global-typography-a38914c-font-size);
				font-weight: var(--e-global-typography-a38914c-font-weight);
				line-height: var(--e-global-typography-a38914c-line-height);
				letter-spacing: var(--e-global-typography-a38914c-letter-spacing);
			}

			.tgLabelPill {
				display: inline-flex;
				align-items: center;
				width: fit-content;
				background-color: var(--tg-brand-current-accent);
				color: var(--tg-brand-current-accent-text, var(--tg-color-secondary));
				padding: 1px 8px;
				border-radius: 4px;
			}
										   
			/* =========================================================
			   Pill accent colours
			========================================================= */
			.tgAccentPill {
				--tg-brand-current-accent: var(--tg-color-team-accent);
				--tg-brand-current-accent-text: var(--tg-color-team-accent-text);
			}
										   
			.tgTypeSubLabel {
				font-family: var(--e-global-typography-b00ccc9-font-family), Sans-serif;
				font-size: var(--e-global-typography-b00ccc9-font-size);
				font-weight: var(--e-global-typography-b00ccc9-font-weight);
				text-transform: var(--e-global-typography-b00ccc9-text-transform);
				line-height: var(--e-global-typography-b00ccc9-line-height);
			}

			.tgTypeHeadingLg {
				font-family: var(--e-global-typography-eb3c280-font-family), Sans-serif;
				font-size: var(--e-global-typography-eb3c280-font-size);
				font-weight: var(--e-global-typography-eb3c280-font-weight);
				line-height: var(--e-global-typography-eb3c280-line-height);
			}

			.tgTypeHeadingLgParagraph {
				font-family: var(--e-global-typography-d3c3127-font-family), Sans-serif;
				font-size: var(--e-global-typography-d3c3127-font-size);
				font-weight: var(--e-global-typography-d3c3127-font-weight);
				line-height: var(--e-global-typography-d3c3127-line-height);
				letter-spacing: var(--e-global-typography-d3c3127-letter-spacing);
			}

			.tgTypeComponentHeading {
				font-family: var(--e-global-typography-ca90539-font-family), Sans-serif;
				font-size: var(--e-global-typography-ca90539-font-size);
				font-weight: var(--e-global-typography-ca90539-font-weight);
				line-height: var(--e-global-typography-ca90539-line-height);
			}

			.tgTypeComponentParagraph {
				font-family: var(--e-global-typography-3914a7e-font-family), Sans-serif;
				font-size: var(--e-global-typography-3914a7e-font-size);
				font-weight: var(--e-global-typography-3914a7e-font-weight);
				line-height: var(--e-global-typography-3914a7e-line-height);
				letter-spacing: var(--e-global-typography-3914a7e-letter-spacing);
				color: var(--tg-color-body-dark);
			}

			.tgTypeTextButton {
				font-family: var(--e-global-typography-6df9ee9-font-family), Sans-serif;
				font-size: var(--e-global-typography-6df9ee9-font-size);
				font-weight: var(--e-global-typography-6df9ee9-font-weight);
				text-transform: var(--e-global-typography-6df9ee9-text-transform);
				line-height: var(--e-global-typography-6df9ee9-line-height);
				letter-spacing: var(--e-global-typography-6df9ee9-letter-spacing);
			}

			.tgTypeMenuText {
				font-family: "Fredoka", Sans-serif;
				font-weight: 500;
				text-transform: uppercase;
				letter-spacing: 1px;
				font-size: var(--n-menu-title-font-size);
				line-height: var(--n-menu-title-line-height);
			}

			/* =========================================================
			   Page Margin / Container System
			========================================================= */

			.tgBrandSectionInner,
			.tgBrandSectionInnerWide,
			.tgBrandHeroInner,
			.tgBrandHeroBarWrap {
				width: 100%;
				max-width: var(--tg-container-max);
				margin-left: auto;
				margin-right: auto;
				padding-left: var(--tg-page-margin);
				padding-right: var(--tg-page-margin);
			}

			.tgBrandSection {
				position: relative;
				width: 100%;
				padding-top: var(--tg-section-padding-md);
				padding-bottom: var(--tg-section-padding-md);
			}

			.tgBrandSectionDark {
				background: var(--tg-color-primary);
				color: var(--tg-color-secondary);
			}

			.tgBrandSectionLight {
				background: var(--tg-color-bg-light);
				color: var(--tg-color-primary);
			}

			.tgBrandSectionWhite {
				background: var(--tg-color-secondary);
				color: var(--tg-color-primary);
			}

			.tgBrandSectionHeader {
				max-width: 780px;
				margin-bottom: var(--tg-space-5);
			}

			.tgBrandSectionHeaderCenter {
				max-width: 860px;
				margin-left: auto;
				margin-right: auto;
				text-align: center;
				margin-bottom: var(--tg-space-5);
			}

			.tgBrandSectionLabel {
				margin-bottom: var(--tg-space-3);
			}

			.tgBrandSectionTitle {
				margin: 0;
				color: inherit;
			}

			.tgBrandSectionText {
				margin-top: var(--tg-space-3);
				color: var(--tg-color-body);
			}

			.tgBrandSectionDark .tgBrandSectionText {
				color: var(--tg-color-text);
			}

			/* =========================================================
			   Cards
			========================================================= */

			.tgBrandCard {
				position: relative;
				background: var(--tg-color-secondary);
				border: 2px solid var(--tg-brand-current-accent);
				border-radius: var(--tg-radius-sm);
				box-shadow: var(--tg-shadow-soft);
				overflow: hidden;
			}

			.tgBrandCardDark {
				background: var(--tg-color-dark-soft);
				border-color: rgba(253, 253, 253, 0.12);
				color: var(--tg-color-secondary);
			}

			.tgBrandGlassCard {
				position: relative;
				background: rgba(253, 253, 253, 0.10);
				border: 1px solid rgba(253, 253, 253, 0.22);
				border-radius: var(--tg-radius-sm);
				backdrop-filter: blur(18px);
				-webkit-backdrop-filter: blur(18px);
				box-shadow: var(--tg-shadow-dark);
				color: var(--tg-color-secondary);
			}

			/* =========================================================
			   Primary Animated Button
			   Hero and CTA modules only
			========================================================= */

			.tgAnimatedButton,
			a.tgAnimatedButton {
				display: inline-flex !important;
				align-items: center;
				justify-content: center;
				font-family: var(--e-global-typography-6df9ee9-font-family), "Raleway", Sans-serif !important;
				font-size: var(--e-global-typography-6df9ee9-font-size, .7rem) !important;
				font-weight: var(--e-global-typography-6df9ee9-font-weight, 600) !important;
				text-transform: var(--e-global-typography-6df9ee9-text-transform, uppercase) !important;
				line-height: var(--e-global-typography-6df9ee9-line-height, 1.2) !important;
				letter-spacing: var(--e-global-typography-6df9ee9-letter-spacing, 1.5px) !important;
				padding: 12px 24px !important;
				border-radius: 4px !important;
				border: 1px solid var(--tg-brand-sct-blue) !important;
				background-color: var(--tg-brand-sct-blue) !important;
				color: var(--tg-color-white) !important;
				text-decoration: none !important;
				position: relative;
				overflow: hidden;
				isolation: isolate;
				z-index: 0;
				transition:
					color 0.28s ease,
					border-color 0.28s ease,
					background-color 0.28s ease;
			}

			.tgAnimatedButton::before,
			a.tgAnimatedButton::before {
				content: "";
				position: absolute;
				inset: 0;
				z-index: -1;
				background: var(--tg-color-white);
				transform: scaleY(0);
				transform-origin: bottom;
				transition: transform 0.42s ease;
			}

			.tgAnimatedButton:hover,
			.tgAnimatedButton:focus,
			.tgAnimatedButton:active,
			a.tgAnimatedButton:hover,
			a.tgAnimatedButton:focus,
			a.tgAnimatedButton:active {
				color: var(--tg-brand-sct-blue) !important;
				background-color: var(--tg-color-white) !important;
				border-color: var(--tg-brand-sct-blue) !important;
				text-decoration: none !important;
			}

			.tgAnimatedButton:hover::before,
			.tgAnimatedButton:focus::before,
			.tgAnimatedButton:active::before,
			a.tgAnimatedButton:hover::before,
			a.tgAnimatedButton:focus::before,
			a.tgAnimatedButton:active::before {
				transform: scaleY(1);
			}

			.tgAnimatedButtonSecondary,
			a.tgAnimatedButtonSecondary {
				background-color: transparent !important;
				color: var(--tg-color-secondary) !important;
				border-color: rgba(253, 253, 253, 0.45) !important;
			}

			.tgAnimatedButtonSecondary::before,
			a.tgAnimatedButtonSecondary::before {
				background: var(--tg-color-secondary);
			}

			.tgAnimatedButtonSecondary:hover,
			.tgAnimatedButtonSecondary:focus,
			.tgAnimatedButtonSecondary:active,
			a.tgAnimatedButtonSecondary:hover,
			a.tgAnimatedButtonSecondary:focus,
			a.tgAnimatedButtonSecondary:active {
				color: var(--tg-color-primary) !important;
				background-color: var(--tg-color-secondary) !important;
				border-color: var(--tg-color-secondary) !important;
			}

			/* =========================================================
			   Text Action Links
			========================================================= */

			.tgActionLinkItem {
				display: inline-flex;
				flex-direction: row-reverse;
				justify-content: space-between;
				align-items: center;
				gap: var(--tg-space-2);
				width: fit-content;
				text-decoration: none !important;
				color: inherit;
			}

			.tgActionLinkText {
				position: relative;
				display: inline-block;
				overflow: hidden;
			}

			.tgActionLinkText::after {
				content: "";
				position: absolute;
				left: 0;
				bottom: 0;
				width: 100%;
				height: 2px;
				background: currentColor;
				transform: translateX(0);
			}

			.tgActionLinkIcon {
				display: inline-flex;
				transition: transform 0.28s ease;
				transform-origin: center;
			}

			.tgActionLinkItem:hover .tgActionLinkText::after,
			.tgActionLinkItem:focus .tgActionLinkText::after {
				animation: tgUnderlineTrainSlide 0.78s ease forwards;
			}

			.tgActionLinkItem:hover .tgActionLinkIcon,
			.tgActionLinkItem:focus .tgActionLinkIcon,
			.tgActionLinkItem:active .tgActionLinkIcon {
				transform: rotate(-45deg);
			}

			@keyframes tgUnderlineTrainSlide {
				0% {
					transform: translateX(0);
				}

				38% {
					transform: translateX(-100%);
				}

				55% {
					transform: translateX(-100%);
				}

				56% {
					transform: translateX(100%);
				}

				100% {
					transform: translateX(0);
				}
			}
						
			/* =========================================================
			   Material Icons
			========================================================= */

			.tgMaterialIcon {
				font-family: "Material Symbols Rounded";
				font-weight: normal;
				font-style: normal;
				font-size: 22px;
				line-height: 1;
				letter-spacing: normal;
				text-transform: none;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				white-space: nowrap;
				word-wrap: normal;
				direction: ltr;
				-webkit-font-feature-settings: "liga";
				-webkit-font-smoothing: antialiased;
				font-feature-settings: "liga";
			}

			/* =========================================================
			   Media Helpers
			========================================================= */

			.tgMediaFill,
			.tgMediaFill img {
				width: 100%;
				height: 100%;
				display: block;
			}

			.tgMediaFill img {
				object-fit: cover;
			}

			.tgImageRounded {
				border-radius: var(--tg-radius-sm);
				overflow: hidden;
			}

			.tgImageSoftShadow {
				box-shadow: var(--tg-shadow-soft);
			}

			/* =========================================================
			   Brand Accent Helpers
			========================================================= */

			.tgBrandAccentAquaduck {
				--tg-brand-current-accent: var(--tg-brand-aquaduck-blue);
			}

			.tgBrandAccentPjb {
				--tg-brand-current-accent: var(--tg-brand-pjb-yellow);
				--tg-brand-current-accent-text: var(--tg-brand-pjb-black);
			}

			.tgBrandAccentSct {
				--tg-brand-current-accent: var(--tg-brand-sct-green);
			}

			.tgBrandAccentQrd {
				--tg-brand-current-accent: var(--tg-brand-qrd-orange);
			}

			.tgBrandAccentGroup {
				--tg-brand-current-accent: var(--tg-color-blue);
			}
										   
		    /* =========================================================
			   Team colours
			========================================================= */
										   
			.tgAccentTeam {
				--tg-brand-current-accent: var(--tg-color-team-accent);
				--tg-brand-current-accent-text: var(--tg-color-team-accent-text);
			}

			/* =========================================================
			   Our Brand Hero Module Layout
			========================================================= */

			.tgBrandHero {
				position: relative;
				width: 100%;
				background: var(--tg-color-secondary);
				color: var(--tg-color-secondary);
			}

			.tgBrandHeroStage {
				position: relative;
				min-height: var(--tg-brand-hero-height, 82vh);
				overflow: hidden;
				background: var(--tg-color-primary);
				display: flex;
				align-items: flex-end;
				isolation: isolate;
			}

			.tgBrandHeroMedia {
				position: absolute;
				inset: 0;
				z-index: 1;
			}

			.tgBrandHeroMedia img {
				width: 100%;
				height: 100%;
				display: block;
				object-fit: cover;
				object-position: center;
				filter: saturate(1.04) contrast(1.03);
			}

			.tgBrandHeroOverlay {
				position: absolute;
				inset: 0;
				z-index: 2;
				background:
					radial-gradient(circle at 72% 28%, color-mix(in srgb, var(--tg-brand-current-accent) 30%, transparent) 0%, transparent 34%),
					linear-gradient(90deg, rgba(11, 12, 16, 0.96) 0%, rgba(11, 12, 16, 0.78) 42%, rgba(11, 12, 16, 0.18) 100%),
					linear-gradient(0deg, rgba(11, 12, 16, 0.90) 0%, rgba(11, 12, 16, 0.08) 64%);
			}

			.tgBrandHeroInner {
				position: relative;
				z-index: 3;
				padding-top: clamp(150px, 17vw, 210px);
				padding-bottom: clamp(76px, 9vw, 120px);
			}

			.tgBrandHeroContent {
				max-width: 760px;
			}

			.tgBrandHeroKicker {
				margin-bottom: var(--tg-space-4);
			}

			.tgBrandHeroLogo {
				width: fit-content;
				max-width: 270px;
				margin-bottom: var(--tg-space-4);
			}

			.tgBrandHeroLogo img {
				width: auto;
				max-width: 100%;
				max-height: 96px;
				display: block;
				object-fit: contain;
			}

			.tgBrandHeroTitle {
				margin: 0;
				color: var(--tg-color-secondary);
				max-width: 820px;
			}

			.tgBrandHeroTagline {
				margin-bottom: var(--tg-space-4);
			}

			.tgBrandHeroTitle {
				margin: 0;
				color: var(--tg-color-secondary);
				max-width: 820px;
			}

			.tgBrandHeroIntro {
				margin-top: var(--tg-space-4);
				max-width: 720px;
			}

			.tgBrandHeroIntro p {
				margin: 0;
			}

			.tgBrandHeroActions {
				display: flex;
				flex-wrap: wrap;
				gap: var(--tg-space-3);
				margin-top: var(--tg-space-5);
			}

			.tgBrandHeroBarWrap {
				position: relative;
				z-index: 5;
				transform: translateY(-50%);
				margin-bottom: -34px;
			}

			.tgBrandHeroBar {
				display: grid;
				align-items: center;
				gap: 0;
				padding: var(--tg-space-4) var(--tg-space-5);
				background: var(--tg-color-secondary);
				color: var(--tg-color-primary);
				border: 1px solid rgba(215, 215, 215, 0.9);
				border-radius: var(--tg-radius-sm);
				box-shadow: var(--tg-shadow-soft);
				overflow: hidden;
			}

			.tgBrandHeroBarHasLogo {
				grid-template-columns: 0.85fr 1fr 1.35fr 1fr;
			}

			.tgBrandHeroBarNoLogo {
				grid-template-columns: repeat(3, minmax(0, 1fr));
			}

			.tgBrandHeroBarLogo {
				display: flex;
				align-items: center;
				min-width: 0;
				padding-right: var(--tg-space-4);
				margin-right: 0;
				border-right: 1px solid var(--tg-color-border);
			}

			.tgBrandHeroBarLogo img {
				width: auto;
				max-width: 170px;
				max-height: 64px;
				object-fit: contain;
				display: block;
			}

			.tgBrandHeroBarItem {
				display: grid;
				grid-template-columns: auto minmax(0, 1fr);
				align-items: center;
				gap: var(--tg-space-3);
				min-width: 0;
				padding: 0 var(--tg-space-4);
				border-left: 1px solid var(--tg-color-border);
			}

			.tgBrandHeroBarLogo + .tgBrandHeroBarItem {
				border-left: 0;
			}

			.tgBrandHeroBar > .tgBrandHeroBarItem:last-child {
				padding-right: 0;
			}

			.tgBrandHeroBarNoLogo > .tgBrandHeroBarItem:first-child {
				padding-left: 0;
				border-left: 0;
			}

			.tgBrandHeroBarIcon {
				width: 42px;
				height: 42px;
				border-radius: var(--tg-radius-pill);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				background: color-mix(in srgb, var(--tg-brand-current-accent) 12%, var(--tg-color-secondary));
				color: var(--tg-brand-current-accent);
				font-weight: 700;
				line-height: 1;
				flex-shrink: 0;
			}

			.tgBrandHeroBarTitle {
				color: var(--tg-color-primary);
				margin: 0;
			}

			.tgBrandHeroBarCopy {
				min-width: 0;
				overflow: hidden;
			}

			.tgBrandHeroBarText {
				margin-top: var(--tg-space-1);
				color: var(--tg-color-body);
				max-width: 100%;
				min-width: 0;
				overflow: visible;
				white-space: normal;
				word-break: normal;
				overflow-wrap: anywhere;
			}

			.tgBrandHeroBarTextWebsite {
				overflow: visible;
				text-overflow: unset;
				white-space: normal;
				word-break: normal;
				overflow-wrap: anywhere;
			}

			@media (max-width: 1024px) {
				.tgBrandHeroStage {
					min-height: 760px;
				}

				.tgBrandHeroOverlay {
					background:
						radial-gradient(circle at 82% 26%, color-mix(in srgb, var(--tg-brand-current-accent) 24%, transparent) 0%, transparent 38%),
						linear-gradient(90deg, rgba(11, 12, 16, 0.96) 0%, rgba(11, 12, 16, 0.82) 58%, rgba(11, 12, 16, 0.24) 100%),
						linear-gradient(0deg, rgba(11, 12, 16, 0.94) 0%, rgba(11, 12, 16, 0.16) 66%);
				}

				.tgBrandHeroInner {
					padding-top: 150px;
					padding-bottom: 96px;
				}

				.tgBrandHeroBar {
					grid-template-columns: 1fr 1fr;
					gap: var(--tg-space-4);
				}

				.tgBrandHeroBarLogo {
					grid-column: 1 / -1;
					padding-right: 0;
					margin-right: 0;
					padding-bottom: var(--tg-space-4);
					border-right: 0;
					border-bottom: 1px solid var(--tg-color-border);
				}

				.tgBrandHeroBarItem {
					border-left: 0;
					padding: 0;
				}
			}
			@media (max-width: 1024px) {
				.tgBrandHeroBarWrap {
					position: relative;
					z-index: 5;
					transform: none;
					margin-bottom: 0px;
				}
			}

			@media (max-width: 767px) {
				.tgBrandHeroStage {
					min-height: 720px;
				}

				.tgBrandHeroInner {
					padding-top: 132px;
					padding-bottom: 78px;
				}

				.tgBrandHeroLogo {
					max-width: 200px;
				}

				.tgBrandHeroActions {
					flex-direction: column;
					align-items: stretch;
					margin-top: var(--tg-space-5);
				}

				.tgAnimatedButton,
				a.tgAnimatedButton {
					width: 100%;
				}

				.tgBrandHeroBarWrap {
					transform: none;
					margin-top: -34px;
					margin-bottom: 0;
					padding-bottom: 42px;
				}

				.tgBrandHeroBar {
					grid-template-columns: 1fr;
					border-radius: var(--tg-radius-lg);
				}

				.tgBrandHeroBarLogo {
					justify-content: flex-start;
				}

				.tgBrandHeroBarLogo img {
					max-width: 190px;
				}

				.tgBrandHeroBarItem {
					grid-template-columns: 40px 1fr;
				}

				.tgBrandHeroBarIcon {
					width: 40px;
					height: 40px;
				}
			}
										   							   

		</style>
										   
		<style>
			/* =========================================================
			   TOURS GROUP - REUSABLE TEXT REVEAL ANIMATION
			   Usage:
			   Parent: .tgReveal
			   Children:
			   - .tgRevealKicker
			   - .tgRevealTitle
			   - .tgRevealText
			   - .tgRevealAction
			========================================================= */

			/* Hide before reveal */
			.tgReveal .tgRevealKicker,
			.tgReveal .tgRevealTitle,
			.tgReveal .tgRevealText,
			.tgReveal .tgRevealAction {
				opacity: 0;
				will-change: opacity, transform;
			}

			/* Text drops from top */
			.tgReveal .tgRevealKicker,
			.tgReveal .tgRevealTitle,
			.tgReveal .tgRevealText {
				transform: translateY(-24px);
			}

			/* Action/button rises from bottom */
			.tgReveal .tgRevealAction {
				transform: translateY(24px);
			}

			/* Reveal text */
			.tgReveal.tgRevealActive .tgRevealKicker,
			.tgReveal.tgRevealActive .tgRevealTitle,
			.tgReveal.tgRevealActive .tgRevealText {
				animation: tgRevealDropIn 0.7s ease forwards;
			}

			/* Reveal action */
			.tgReveal.tgRevealActive .tgRevealAction {
				animation: tgRevealRiseIn 0.9s ease forwards;
			}

			/* Stagger timing */
			.tgReveal.tgRevealActive .tgRevealKicker {
				animation-delay: 0.1s;
			}

			.tgReveal.tgRevealActive .tgRevealTitle {
				animation-delay: 0.3s;
			}

			.tgReveal.tgRevealActive .tgRevealText {
				animation-delay: 0.5s;
			}

			.tgReveal.tgRevealActive .tgRevealAction {
				animation-delay: 0.85s;
			}

			/* =========================================================
			   OPTIONAL UNDERLINE ACTION LINK
			   Add .tgRevealUnderline to the text inside the link
			========================================================= */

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

			/* Underline loads after action appears */
			.tgReveal.tgRevealActive .tgRevealUnderline::after {
				animation: tgRevealUnderlineLoad 0.65s ease forwards;
				animation-delay: 1.65s;
			}

			/* Hover train-slide underline */
			.tgReveal a:hover .tgRevealUnderline::after,
			.tgReveal a:focus .tgRevealUnderline::after {
				animation: tgRevealUnderlineTrainSlide 0.78s ease forwards;
			}

			/* =========================================================
			   KEYFRAMES
			========================================================= */

			@keyframes tgRevealDropIn {
				from {
					opacity: 0;
					transform: translateY(-24px);
				}

				to {
					opacity: 1;
					transform: translateY(0);
				}
			}

			@keyframes tgRevealRiseIn {
				from {
					opacity: 0;
					transform: translateY(24px);
				}

				to {
					opacity: 1;
					transform: translateY(0);
				}
			}

			@keyframes tgRevealUnderlineLoad {
				from {
					transform: scaleX(0);
				}

				to {
					transform: scaleX(1);
				}
			}

			@keyframes tgRevealUnderlineTrainSlide {
				0% {
					transform: translateX(0);
				}

				38% {
					transform: translateX(-100%);
				}

				55% {
					transform: translateX(-100%);
				}

				56% {
					transform: translateX(100%);
				}

				100% {
					transform: translateX(0);
				}
			}

			/* =========================================================
			   ACCESSIBILITY
			========================================================= */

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

				if (!revealSections.length) return;

				const observer = new IntersectionObserver(
					function (entries) {
						entries.forEach(function (entry) {
							if (entry.isIntersecting) {
								entry.target.classList.add("tgRevealActive");
								observer.unobserve(entry.target);
							}
						});
					},
					{
						threshold: 0.25
					}
				);

				revealSections.forEach(function (section) {
					observer.observe(section);
				});
			});
			</script>
			<style>						   
			/* =========================================================
			   Global Section Image Reveal
			========================================================= */

			.tgSectionImageReveal {
				overflow: hidden;
				border-radius: var(--tg-radius-sm);
			}

			.tgSectionImageReveal img {
				display: block;
				width: 100%;
				height: 115%;
				object-fit: cover;
				transform: translateY(-12%);
				transition: transform 2s cubic-bezier(.22, .61, .36, 1);
				border-radius: var(--tg-radius-xs);
			}

			.tgSectionImageReveal.is-visible img {
				transform: translateY(0);
			}
			</style>						   
			<script>
			document.addEventListener("DOMContentLoaded", function () {
				const sectionImages = document.querySelectorAll(".tgSectionImageReveal");

				if (!sectionImages.length) return;

				const observer = new IntersectionObserver(function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							entry.target.classList.add("is-visible");
							observer.unobserve(entry.target);
						}
					});
				}, {
					threshold: 0.35
				});

				sectionImages.forEach(function (image) {
					observer.observe(image);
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
}, 20);
										   
add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'tg-material-symbols',
		'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,500,0,0',
		[],
		null
	);
}, 20);
