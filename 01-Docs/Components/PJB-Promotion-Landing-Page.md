# Paradise Jet Boating Promotion Landing Page

## Purpose and Independence

PJB renders each Promotion on its own `/promotion/{slug}/` page using the same
`tag_promotion` record that can supply Tours Group’s cards API. The local page does
not request data back from Tours Group and does not depend on a `tg_campaign`
record. Its PHP modules read local post meta directly.

| Layer | Evidence |
| --- | --- |
| Data | [`tag_promotion` CPT](PJB-Promotion-CPT.md) |
| Template | [`tag__child-promotion__elementor-single-post-template.json`](../../05-Brand-Sites/Paradise-Jet-Boating/04-Elementor/single-templates/tag__child-promotion__elementor-single-post-template.json) |
| PHP modules | [`03-Promotion-Modules`](../../05-Brand-Sites/Paradise-Jet-Boating/03-Promotion-Modules) |
| Child design system | [`tag__child---design-tokens.php`](../../05-Brand-Sites/05A-shared/design-system/tag__child---design-tokens.php) |

The design-system file is the child-site system used across TAG child brands. It
is separate from the Tours Group parent-site design system.

## Elementor Assembly

The export identifies itself as **TAG - promotions Single Template**, uses
`elementor_canvas`, and defines six full-width shortcode sections:

```text
Hero
  [tag_promotion_hero button_target="#tagPromoCampaignBooking"]
Gallery
  [tag_promotion_campaign_gallery]
Booking
  [tag_promotion_campaign_booking]
Snapshot
  [tag_promotion_snapshot_strip]
ResponsiveCta
  [tag_promotion_mobile_cta
    target="#tagPromoCampaignBooking"
    hide_selectors=".tagPromoHeroV4,#tagPromoCampaignBooking,.tagPromoSnapshotStrip"]
Notifications (.tgPromotionNotification)
  [tag_promotion_inactive_notice]
```

Each shortcode resolves an explicit `id`, an explicit `slug`, or the current
singular `tag_promotion`. In the captured template no ID/slug is supplied, so all
modules read the current Promotion.

The JSON does not contain Theme Builder display conditions or a preview post ID.
Those live assignments must be verified in Elementor.

## Module-to-CPT Dependencies

### Promotion Hero

Source: [`tag__childcampaign-section-module---hero.php`](../../05-Brand-Sites/Paradise-Jet-Boating/03-Promotion-Modules/tag__childcampaign-section-module---hero.php)

The hero owns the local page-level headline, offer, imagery, features, and primary
scroll action. It consumes Campaign headline/intro/theme, offer label/price/promo
code/short terms, hero feature fields, CTA values, hero/mobile/logo media, brand,
Campaign colour, and lifecycle fields.

It is the only main content module that directly refuses normal output when the
Promotion is not locally active. `show_status="1"` bypasses that check, but the
captured Elementor shortcode does not enable it.

Image fallback is hero image, then featured image; the mobile image is optional.
Campaign colour overrides brand colour except black is treated as empty. Content
identified as Schoolies receives a pink fallback accent when no Campaign colour
is set.

### Campaign Gallery

Source: [`tag__child-campaign-section-module---gallery.php`](../../05-Brand-Sites/Paradise-Jet-Boating/03-Promotion-Modules/tag__child-campaign-section-module---gallery.php)

The gallery combines its gallery attachment list with optional hero, mobile hero,
and card images, removes duplicate IDs, and skips attachments without usable image
URLs. If no images survive, the shortcode returns no output.

Label, heading, and intro can be supplied as attributes, then fall back to gallery
meta and generated copy. It does not enforce Promotion status or dates.

### Campaign Booking

Source: [`tag__child-campaign-section-module---booking-cta.php`](../../05-Brand-Sites/Paradise-Jet-Boating/03-Promotion-Modules/tag__child-campaign-section-module---booking-cta.php)

The booking section is the local conversion endpoint. It reads offer copy, promo
code, terms, cancellation, Schoolies-ID requirement, meeting/pickup, travel dates,
primary/secondary CTAs, booking system, Rezdy account/product codes, brand, and
Campaign colour.

For `rezdy`, it builds one or two calendar iframe URLs. If
`ride_enqueue_rezdy_js()` exists, it calls that optional integration helper. The
module contains direct iframe construction, so the helper is enrichment rather
than the only evidenced calendar path.

It does not enforce Promotion status or dates itself.

### Snapshot Strip

Source: [`tag__child-campaign-section-module---snapshot-strip.php`](../../05-Brand-Sites/Paradise-Jet-Boating/03-Promotion-Modules/tag__child-campaign-section-module---snapshot-strip.php)

The snapshot summarizes logo, offer, price/discount/sale price, and dates. Date
display prefers travel dates and falls back to internal Campaign dates. These are
informational values, not the display dates used for eligibility.

Its action scrolls to the booking section. It does not enforce active status.

### Responsive Mobile CTA

Source: [`tag__child-campaign-section-module---responsive-sticky-cta.php`](../../05-Brand-Sites/Paradise-Jet-Boating/03-Promotion-Modules/tag__child-campaign-section-module---responsive-sticky-cta.php)

This module renders a mobile/tablet sticky action, using logo override, theme,
offer label, brand, and Campaign colour. Its JavaScript observes the template’s
configured hide selectors so the sticky CTA can disappear around the hero,
booking, and snapshot sections. It does not read the record’s main CTA text/URL;
the captured template supplies an anchor target and uses the shortcode’s default
`Book Now` text.

It does not enforce active status.

### Inactive Notice

Source: [`tag__child-campaign-section-module---notification.php`](../../05-Brand-Sites/Paradise-Jet-Boating/03-Promotion-Modules/tag__child-campaign-section-module---notification.php)

For public visitors, the notice renders when status is not `live`, today is before
display start, or—when auto-hide is enabled—today is after display end. It uses
secondary CTA data for the contact action.

Editors with `edit_posts`/`manage_options` never receive the notice. When it does
render, JavaScript finds `.tgPromotionNotification` and hides all other Elementor
elements within the nearest `.elementor` root.

## Local Active-State Control

The local page’s inactive behavior is distributed:

- hero independently returns empty when inactive;
- inactive notice independently decides whether to render;
- gallery, booking, snapshot, and mobile CTA do not check active state;
- notice JavaScript hides those other modules for public visitors.

Therefore inactive-page protection is partly client-side. With JavaScript disabled
or the expected Elementor DOM/class missing, local booking/gallery content may
remain visible even though the hero is absent and the inactive notice is present.

Editors bypass the notice but not the hero’s default active check. On an inactive
Promotion, an editor can see the remaining modules without the hero unless the
hero shortcode is changed to `show_status="1"` or Elementor preview behavior
supplies another context.

## Module Field-Consumption Matrix

This matrix records direct reads in the captured PHP. A blank cell means the
module does not read that field; it does not mean the field is unused elsewhere.

| CPT data group | Hero | Gallery | Booking | Snapshot | Mobile CTA | Notice |
| --- | --- | --- | --- | --- | --- | --- |
| Status/display dates/auto-hide | Active check | — | — | — | — | Active check |
| Headline/intro/theme | Display | Heading/style | Intro/style | Theme/style | Theme/style | — |
| Offer label | Display | Copy/style | Copy/style | Display | Style | — |
| Price/promo code | Display | — | Display | Price fallback | — | — |
| Short/full terms | Short terms | — | Both | — | — | — |
| Schoolies requirement | — | — | Display | — | — | — |
| Hero feature fields | Display/replace/append defaults | — | — | — | — | — |
| Main CTA fields | Text only; URL replaced by shortcode target | — | Text/URL/target fallback | — | — | — |
| Secondary CTA | Text/URL/target | — | Text/URL/target | — | — | Contact action |
| Travel dates | — | — | Display | Preferred date display | — | — |
| Campaign dates | — | — | — | Date fallback | — | — |
| Meeting/cancellation | — | — | Display | — | — | — |
| Booking/Rezdy settings | — | — | Calendar/fallback decision | — | — | — |
| Hero/mobile/card media | Hero/mobile | Included in image pool | — | — | — | — |
| Logo override | Display | — | — | Display | Display | — |
| Gallery IDs/copy | — | Display | — | — | — | — |
| Brand and Campaign colour | Style | Style | Style | Style | Style | Style |

Notably, the local template’s hero main button always uses the shortcode
`button_target="#tagPromoCampaignBooking"`. The module reads the record’s main CTA
text but not its stored main CTA URL/target for this hero action. The booking
module is where the stored main CTA URL can be used as a fallback when no calendar
widget is available.

The mobile CTA similarly uses shortcode `button_text` and `target`; it does not
read the Promotion’s main CTA fields.

## Module Fallback and Suppression Summary

| Module | Returns no output when | Important fallback |
| --- | --- | --- |
| Hero | No Promotion resolves, or local active check fails | Post title for headline; featured image for hero; theme for kicker; default features |
| Gallery | No record, no IDs, or no valid attachment URLs | Adds hero/mobile/card media; generated label/heading |
| Booking | No record, or every offer/detail/action/calendar value is empty | Rezdy iframe when configured; otherwise stored CTA links |
| Snapshot | No record, or logo/offer/price/start/end are all empty | Offer → price → discount → sale price; travel dates → Campaign dates |
| Mobile CTA | No record, or both logo and button text are empty | Default `Book Now` and booking-section anchor |
| Inactive notice | No record, privileged preview user, or locally active | Secondary CTA for contact; default contact path/copy |

All six files remove an existing shortcode of the same name before registering
their version. If duplicate versions are active, execution/load order determines
which implementation survives.

## Local Page Versus Tours Group API

| Behavior | PJB local page | Tours Group cards path |
| --- | --- | --- |
| Data source | Current local `tag_promotion` | PJB public cards endpoint |
| Primary output | Full landing/booking experience | Summary card linking back to PJB |
| Status | Local hero/notice require `live` | API requires `live` and WP publish |
| Display start | Enforced | Enforced |
| Display end | Enforced only when auto-hide is `1` | Always enforced |
| Booking/terms/gallery | Remain local | Not exposed |
| Data movement | No external request required | Tours Group pulls eligible summary |

This explains how one PJB record can continue serving a local landing page while
no longer appearing in Tours Group.

## Design-System Dependency

The child design-system snippet defines shared `--tag-*`/`--tg-*` variables,
typography, layout, buttons, icons, and other common classes, and prints once via
the footer. The modules add substantial component CSS but depend on those common
tokens/classes for intended styling.

The captured PHP modules do not call the enqueue helper directly. The child
design-system source’s global footer hook and Material Symbols enqueue therefore
need to be active independently. This is separate from the Tours Group parent
design-system dependency.

## Failure States and Troubleshooting

### Default WordPress layout appears instead of the Promotion page

Confirm the Elementor template is imported and its Theme Builder condition targets
all/specific `tag_promotion` posts. Display conditions are missing from the JSON.

### Raw shortcode or empty section appears

Confirm the corresponding PHP module is active. Every module removes any existing
registration before adding its version, so duplicate snippet activation order can
replace behavior.

### Inactive Promotion still exposes booking/gallery content

Check JavaScript, `.tgPromotionNotification`, and the Elementor root/containers.
Only hero and notice perform server-side active checks; other sections rely on the
notice script to be hidden.

### Promotion is visible locally but absent on Tours Group

Check display end and auto-hide first. Local code may ignore an elapsed end date;
the API never does. Then check WordPress publish status and Product Code.

### Gallery is missing

Verify attachment IDs/files. The module returns nothing when no valid image URL
survives. The WXR does not include most referenced attachments.

### Booking calendar is wrong or empty

Verify booking system, Rezdy account, and product codes on the exact Promotion.
Do not rely on the schema default account. The captured GCTP PJB record contains
`paradisewaterbikes`; repository evidence cannot confirm whether that is intended.

### Sticky CTA never appears or hides at the wrong time

Verify viewport breakpoint, anchor target, configured selectors, and the actual
rendered class/ID names. Its behavior depends on JavaScript and template/module
markup staying aligned.

### Child page styling/icons fail

Confirm the child design-system snippet and its footer output are active, and that
the Material Symbols font request succeeds. Do not substitute the Tours Group
parent design system as if it were the same site-level dependency.

## Missing Evidence

- Elementor display conditions and preview context are absent.
- The repository does not show how Code Snippets/WPCode activation and ordering
  are configured.
- The implementation source for `ride_enqueue_rezdy_js()` is not present.
- Several schema content/design fields have no consumer in the captured module
  set; no output should be assumed for them.
- Live theme headers/footers are excluded by `elementor_canvas` and are not
  represented in the template export.

## Related Documentation

- [PJB Promotion CPT](PJB-Promotion-CPT.md)
- [PJB Promotion Design-System Dependency](PJB-Promotion-Design-System-Dependency.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
- [Child Promotion Lifecycle: Local and Tours Group Paths](../Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md)
- [TAG Promotions System Architecture](../Architecture/01-System-Overview.md)
