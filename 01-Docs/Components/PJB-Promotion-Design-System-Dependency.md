# PJB Promotion Design-System Dependency

## Scope and Ownership

This document covers only the child design-system features directly used by the
PJB Promotion modules. It does not document the complete child brand design
system.

| Item | Value |
| --- | --- |
| Source | [`tag__child---design-tokens.php`](../../05-Brand-Sites/05A-shared/design-system/tag__child---design-tokens.php) |
| Loader | `tg_brand_modules_enqueue_design_system()` |
| Consumers | PJB Promotion hero, gallery, booking, snapshot, mobile CTA, inactive notice |
| Ownership | Child brand-site architecture, deployed at child-site level |

This is not the Tours Group parent design system. The two sources use a similarly
named loader and related class/token conventions, but they belong to different
site-level systems.

## Why the Promotion System Depends on It

Each Promotion module emits substantial component-specific CSS. The child design
system supplies the common layer those modules assume:

- core and brand colour variables;
- current brand, Campaign, button, and pill variables;
- container width, page margins, spacing, section padding, radii, shadows, and
  transitions;
- typography classes;
- shared section/container classes;
- animated primary/secondary buttons;
- Material Symbol styling and font loading;
- reveal animation styling and activation JavaScript.

The modules override `--tag-brand-current-*`, `--tag-campaign-current-accent`, and
button/pill variables at section level using Promotion metadata and selected
brand. The child design system converts those values into consistent shared
components.

## Loading Model

`tg_brand_modules_enqueue_design_system()` returns the complete shared style and
reveal-script block once per PHP request, guarded by a static `$printed` flag.
Unlike the Tours Group Campaign modules, the PJB Promotion modules do not call the
loader themselves. The child design-system source prints it globally from
`wp_footer` at priority `9999`.

The source also enqueues two external Google font stylesheets:

- Poppins;
- Material Symbols Rounded.

Therefore intended Promotion styling depends on the design-system snippet being
active independently of the shortcode snippets.

## Promotion Tokens and Classes Used

### Tokens

The Promotion modules use core colours, child brand colours, container/page
layout, seven spacing steps, section padding, radii, shadows, transitions, header
and shape dimensions, plus dynamic variables for:

- current brand accent/text;
- current Campaign accent;
- primary/secondary button states;
- pill background/text/border;
- section backgrounds.

The design source defines canonical `--tag-*` tokens and compatibility `--tg-*`
aliases. Promotion module CSS uses both forms. Removing those aliases is therefore
a direct Campaign-page compatibility risk.

### Classes

The modules rely on shared typography (`tgType*`), label/pill, section/container,
animated button, Material Icon, shape-divider, and reveal classes. The hero and
other sections use `tgReveal*`; the shared script adds `tgRevealActive` through an
`IntersectionObserver` when content enters the viewport.

Reduced-motion CSS disables the reveal transitions and makes content visible.

## Hard Dependency Versus Degraded Output

This dependency is not checked by module PHP before HTML generation. A shortcode
can still return markup if the design-system source is inactive. However, intended
layout and usability are not guaranteed because shared classes and many variables
will be undefined.

Likely evidence-based degradation includes:

- missing shared typography, spacing, section, button, and shape styling;
- invalid CSS declarations where a referenced variable has no fallback;
- icon names displayed as text when Material Symbols fails;
- reveal behavior absent or inconsistent;
- child brand colours falling back only where a module provides a direct value.

The exact visual result also depends on live Elementor/theme CSS and cannot be
fully determined from the repository.

## Diagnostic Findings

### All Promotion modules look structurally wrong

Confirm the child design-system snippet is active, inspect the footer for
`#tg-brand-modules-design-system`, and verify root `--tag-*` and `--tg-*` values.
Do not use the Tours Group parent snippet as a substitute.

### Headings or body text use unexpected typography

Inspect the child `--tag-type-*` values and shared `tgType*` classes. The design
system establishes its own child typography layer, including Poppins loading.

### Icons display literal words

Confirm the Material Symbols Rounded request succeeds. Network policy, consent,
CSP, or optimization can block the external stylesheet; no local icon-font asset
is present in the repository.

### Reveal content remains invisible

Inspect for the shared footer script, browser errors, `IntersectionObserver`, and
the `tgRevealActive` class. Confirm the footer is present: Elementor Canvas still
runs WordPress footer hooks, but a live theme/plugin customization could alter
that and is not captured here.

### Styles load too late or flash

The shared block prints at footer priority `9999`, while module markup and inline
component CSS appear earlier. A flash of partially styled content is possible.
The source does not include an earlier enqueue/preload mechanism for this block.

### Child brand accent is wrong

Check the Promotion’s first `_tag_promo_brands_included` value and
`_tag_promo_campaign_colour`. Modules generally use Campaign colour first, then a
Schoolies pink fallback, then brand mapping. The shared design system provides the
tokens but does not choose the record’s brand.

## Missing Evidence

- Live child-site CSS optimization/caching order is not captured.
- CSP, consent, and external font availability are not captured.
- The source comment describes a shared child-brand system, but this repository
  contains only the reference file—not each child site’s deployed copy/version.
- No automated check verifies that every module token/class remains defined.

## Related Documentation

- [PJB Promotion CPT](PJB-Promotion-CPT.md)
- [PJB Promotion Landing Page](PJB-Promotion-Landing-Page.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
- [Child Promotion Lifecycle: Local and Tours Group Paths](../Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md)

