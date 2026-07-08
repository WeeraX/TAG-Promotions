# Tours Group Campaign Design-System Dependency

## Scope

This document covers only the parent-site design-system pieces consumed by the
Campaign hero, cards, and empty-notice modules. It is not documentation for the
entire Tours Group design system.

The design system belongs to the **Tours Group parent site**. Its location under
`04-Tours-Group/00-Brand-Assets(shared)` indicates reuse among Tours Group
components; it does not mean the file is shared with child brand sites. Child
sites have separate site-level design systems.

| Item | Value |
| --- | --- |
| Source | [`tag__parent-design-tokens.php`](../../04-Tours-Group/00-Brand-Assets(shared)/02-Design-Tokens/tag__parent-design-tokens.php) |
| Entry function | `tg_brand_modules_enqueue_design_system()` |
| Consumers | Campaign hero, cards, and empty notice |
| Classification | Optional in PHP control flow; required for intended Campaign presentation |

## Why Campaign Uses It

The Campaign modules contain component-specific inline CSS, but intentionally
delegate common foundations to the Tours Group design system:

- root colour and brand variables;
- spacing, container, radius, shadow, and transition tokens;
- typography classes mapped to Elementor global typography;
- section/container classes used by the cards module;
- animated buttons and text action links;
- Material Symbols styling and font loading;
- hero reveal animation and its JavaScript activation.

This avoids repeating the full parent-site visual language inside each Campaign
module.

## Loading Behaviour

Each Campaign module conditionally calls and echoes
`tg_brand_modules_enqueue_design_system()` before its own markup. The function
uses a static `$printed` flag, so only the first call in a request returns the CSS
and JavaScript; later calls return an empty string.

The design-system source also calls the function from `wp_footer` at priority 20.
Whichever call occurs first prints the system and marks it printed. This means the
Campaign modules do not depend on a particular one of themselves being first, but
they do depend on the design-system snippet being active for the function and
footer hook to exist.

The same source globally enqueues Google’s Material Symbols Rounded stylesheet
from `fonts.googleapis.com` on `wp_enqueue_scripts`.

## Campaign Tokens Consumed

The Campaign hero/cards directly reference these parent tokens:

- core colours: `--tg-color-primary`, `--tg-color-secondary`,
  `--tg-color-dark-soft`, and `--tg-color-blue`;
- brand colours: Aquaduck blue, PJB yellow/black, SCT green, and QRD orange;
- layout: `--tg-container-max`, `--tg-page-margin`, and section padding;
- spacing: `--tg-space-2` through `--tg-space-5`;
- shapes/effects: small/large/pill radii and dark shadow;
- motion: fast and slow transitions.

The root tokens map many values to Elementor `--e-global-*` variables with local
fallbacks. Typography classes map to Elementor global typography variables, but
most typography declarations do not provide individual fallback sizes/weights.
Consequently, missing or changed Elementor globals can alter or invalidate parts
of Campaign typography even when the design-system snippet is active.

## Campaign Classes Consumed

| Area | Classes evidenced in Campaign modules |
| --- | --- |
| Typography | `tgTypeDisplayHeading`, `tgTypeDisplayParagraph`, `tgTypeLabel`, `tgTypeHeadingLg`, `tgTypeHeadingLgParagraph`, `tgTypeComponentHeading`, `tgTypeComponentParagraph`, `tgTypeTextButton` |
| Pills/accents | `tgLabelPill`, `tgAccentTeam`, `tgAccentPill` |
| Cards section | `tgBrandSection`, `tgBrandSectionDark`, `tgBrandSectionInner`, `tgBrandSectionLabel`, `tgBrandSectionTitle`, `tgBrandSectionText` |
| Actions | `tgAnimatedButton`, `tgAnimatedButtonSecondary`, `tgActionLinkItem`, `tgActionLinkText` |
| Icons | `tgMaterialIcon` |
| Hero reveal | `tgReveal`, `tgRevealKicker`, `tgRevealTitle`, `tgRevealText`, `tgRevealAction` |

The hero uses reveal classes. Design-system CSS initially hides their child
elements, and an `IntersectionObserver` adds `tgRevealActive` at a 0.25 visibility
threshold. Reduced-motion CSS makes the content visible without animation for
users requesting reduced motion.

## Hard Dependency Versus Graceful Degradation

The PHP checks `function_exists()` and continues rendering when the design-system
function is absent. Therefore it is **not a hard dependency for Campaign data
fetching or HTML generation**.

It is a practical dependency for the intended live presentation. Without it:

- shared typography and section classes have no definitions from this source;
- many `--tg-*` references in module CSS are undefined;
- buttons and action-link styling degrade;
- Material Symbol text may appear as words instead of icons unless another source
  loads the font;
- hero reveal classes no longer receive the shared reveal behavior.

Some local module declarations still render, and browser defaults may keep content
usable. The exact degraded result depends on other live theme/Elementor CSS and is
not established by repository evidence.

## Diagnostic Findings

### Campaign layout or typography suddenly changes

1. Confirm the parent design-system snippet is active.
2. Confirm `tg_brand_modules_enqueue_design_system()` exists in the rendered
   request.
3. Inspect for `<style id="tg-brand-modules-design-system">`.
4. Inspect the Elementor global colour and typography variables referenced by the
   affected class.
5. Check whether another stylesheet overrides the shared class after it prints.

### Hero copy is invisible

When design-system CSS loads, `.tgReveal` children start at `opacity: 0`. Confirm
the reveal JavaScript ran, `IntersectionObserver` is available, and
`tgRevealActive` was added when the hero entered the viewport. A JavaScript error
before observer setup can leave hero copy hidden. Reduced-motion mode should force
it visible.

### Icons appear as `celebration`, `arrow_forward`, or `local_activity`

Those strings rely on the Material Symbols font ligature behavior. Confirm the
Google Fonts stylesheet loaded and was not blocked by policy, consent controls,
network failure, or security headers. The repository contains no local font
fallback asset.

### Styles appear twice or in an unexpected location

The static guard should emit the returned design system once per PHP request, but
it may be printed by the first Campaign/brand module call rather than the footer.
Inspect the actual response before assuming the footer is its only location.

### Brand colour differs between pages or environments

The base tokens depend on Elementor global variable IDs. Campaign modules can
also replace per-brand values through `our-brand` accent helpers. Check both the
token values and the optional enrichment path documented separately.

## Missing Evidence

- The repository does not include the live Elementor Site Settings values behind
  every referenced global variable.
- It does not show consent, CSP, caching, or optimization behavior affecting the
  external Material Symbols request.
- It does not prove where/how this PHP is activated on the live site.
- Child-site design systems are outside this dependency and must not be inferred
  from the Tours Group implementation.

## Related Documentation

- [Tours Group Campaign Hero](Tours-Group-Campaign-Hero.md)
- [Tours Group Campaign Cards](Tours-Group-Campaign-Cards.md)
- [Tours Group Campaign Empty Notice](Tours-Group-Campaign-Empty-Notice.md)
- [Tours Group Campaign Elementor Template](Tours-Group-Campaign-Elementor-Template.md)
- [Tours Group Campaign `our-brand` Enrichment](Tours-Group-Campaign-Our-Brand-Enrichment.md)

