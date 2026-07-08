# Child Promotion Lifecycle: Local and Tours Group Paths

## Purpose

This document traces the two evidenced consumers of one child-owned PJB
`tag_promotion` record:

- **Path A:** PJB’s local Promotion landing page.
- **Path B:** Tours Group’s central Campaign aggregation.

PJB is the reference child implementation. Other child sites share the core
architecture but own different records, products, media, and brand content.

## Shared Origin, Separate Outcomes

```text
PJB WordPress admin
  creates/updates tag_promotion + post meta
                  |
          +-------+----------------------+
          |                              |
          v                              v
PATH A: LOCAL PJB                  PATH B: TOURS GROUP

/promotion/{slug}/                GET /wp-json/tag-promos/v1/
          |                       cards/{Campaign code}
          v                              |
Elementor single template                v
          |                       PJB API eligibility query
          v                              |
Six local shortcodes                     v
read the current post             Curated card JSON response
          |                              |
          v                              v
PJB landing/booking page          Tours Group fetch + transient
                                         |
                                         v
                                  Campaign hero/cards/notice
```

The child never pushes data. Tours Group initiates Path B and PJB responds.

## Record Creation and State

An editor creates `tag_promotion`, enters metadata, and separately controls:

1. WordPress post status.
2. Promotion `_tag_promo_status`.
3. Display start/end dates.
4. Local `_tag_promo_auto_hide_after_expiry` behavior.

No captured code advances `scheduled` to `live` or `live` to `expired`. Those
status labels are manual. Display dates are evaluated at read/render time using
the child site’s current date.

For automatic appearance on a future display start date, the record must already
be WordPress-published and have Promotion status `live`. Leaving it as
`scheduled` prevents API inclusion and local hero output after the date arrives.

## Path A: Local PJB Rendering

1. WordPress resolves the public `/promotion/{slug}/` singular request.
2. Elementor applies the child single Promotion template.
3. Shortcode widgets invoke hero, gallery, booking, snapshot, mobile CTA, and
   inactive notice modules.
4. Every module resolves the current local `tag_promotion` and reads its post meta
   directly—no API request is involved.
5. Hero and inactive notice independently calculate local active state.
6. Gallery, booking, snapshot, and mobile CTA render without their own active
   checks.
7. If inactive for a public visitor, notice JavaScript hides other Elementor
   elements inside the page root.

The local end-date check only runs when auto-hide is `1`. Local conversion and
detailed content remain private to this page path and are not sent to Tours Group.

## Path B: Tours Group Aggregation

1. A Tours Group `tg_campaign` supplies `_tg_campaign_code` and selected child
   source URLs.
2. Tours Group requests each child’s public cards endpoint using that code.
3. PJB queries up to 50 published `tag_promotion` records with matching
   `_tag_promo_promotion_product_code`.
4. PJB excludes anything not `live`, before display start, or after display end.
5. PJB returns a curated summary array; booking, full content, design, and most
   lifecycle metadata remain local.
6. Tours Group caches the successful cards for one hour, or an empty/failure state
   for ten minutes.
7. Tours Group modules aggregate and render cards, or their empty state.

The API always enforces display end, regardless of the child auto-hide value.

## Eligibility Comparison

| Condition | Local PJB public path | Child cards API | Tours Group consequence |
| --- | --- | --- | --- |
| WordPress post is draft/private | Normally no public singular page | Excluded | No card |
| Promotion status `draft`/`scheduled`/`expired`/`archived` | Hero absent; notice shown and JS hides other modules | Excluded | No card |
| Promotion status `live` | Eligible for further local checks | Eligible for further API checks | Candidate card |
| Before display start | Locally inactive | Excluded | No card |
| After display end; auto-hide `1` | Locally inactive | Excluded | No card |
| After display end; auto-hide `0` | Locally active | Excluded | Local page may remain live; no card |
| Campaign start/end elapsed | Does not control active check | Ignored | No eligibility effect |
| Travel dates elapsed | Display information only | Ignored | No eligibility effect |
| `site_visibility` excludes Tours Group | No active-check effect | Ignored by current API | Can still be returned |
| `brands_included` differs | Controls local styling identity | Not an eligibility filter | Can still be returned |
| Product/Campaign code mismatch | No local-page effect | Query does not match | No Tours Group card |

## Visibility Is Not One Field

Operational visibility is the combined result of multiple layers:

- WordPress publish/routing;
- child Promotion status and dates;
- local auto-hide and JavaScript;
- public API query rules;
- Tours Group selected sources;
- parent Campaign code;
- parent transient cache;
- Elementor/template/module activation on each site.

`_tag_promo_site_visibility` looks like a cross-site control but is not read by
the captured public cards endpoint. It must not be used as proof that a Promotion
will or will not reach Tours Group.

## Field Movement Boundary

### Moves through the public API

Promotion ID/title/permalink, Product Code, operator/brand, Campaign
headline/intro, offer label/display price/promo code, included product lines,
selected card image URL, and priority.

### Remains on the child site

Full terms/content, CTAs, booking system/account/product codes, travel/Campaign
dates, Schoolies requirements, detailed information, gallery, logo override,
mobile image, design/layout values, visibility selections, and internal Campaign
name.

Tours Group’s card always links back to PJB’s local Promotion permalink, keeping
the detailed booking/conversion experience under child ownership.

## Fallback Differences

| Concern | Local PJB | Tours Group/API path |
| --- | --- | --- |
| Image | Module-specific hero/mobile/gallery/featured fallbacks | API: card → hero → featured; parent may add brand fallback |
| Heading | Local headline → post title | API sends both; parent modules choose their own fallbacks |
| Booking | Rezdy iframe when configured, otherwise stored CTAs | Never transferred; parent links to child permalink |
| No matching data | Individual local modules may suppress themselves | API returns `cards: []`; parent treats failures the same as empty |
| Inactive state | Child inactive notice plus JS page hiding | Parent Campaign empty notice if no source returns cards |
| Cache | No local response cache evidenced in modules | Parent transients: one-hour success, ten-minute empty/failure |

## WordPress Export Evidence

The captured PJB WXR validates two published/live records:

- Schoolies (`TAG-SCHOOLIES`) with a display window ending 12 December 2026,
  PJB brand/site selections, a PJB Rezdy account, media/gallery IDs, and one
  included logo attachment.
- GCTP (`TAG-GCTP`) with no display boundaries, PJB brand/site selections, a
  `paradisewaterbikes` Rezdy account, two product codes, and many media IDs not
  included as attachments.

The matching Tours Group WXR contains Campaign records using `TAG-SCHOOLIES` and
`TAG-GCTP`. This confirms the code-based relationship in the captured data. It
does not imply that their post IDs or full content are shared.

The PJB Elementor template contains no hardcoded Promotion ID/code, so its module
relationship is contextual rather than record-specific. The export does not
include Theme Builder display conditions.

## Incident Diagnosis by Symptom

### Local page works; Tours Group card is absent

1. Test the exact PJB endpoint and Campaign code.
2. Check WordPress publish state, `live` status, and display end regardless of
   auto-hide.
3. Check Product Code equality; ignore local page success as evidence of a match.
4. Check Tours Group source selection and transient age.

### API returns the card; Tours Group does not show it

Check parent selected sources, exact Campaign code, cached empty response,
transport/JSON behavior, and the parent cards/Elementor snippets.

### Tours Group card exists; PJB landing page is broken

The API proves only summary eligibility. Check PJB Elementor display condition,
shortcode modules, child design-system footer, media attachment IDs, booking data,
and local JavaScript independently.

### Inactive PJB page still reveals booking content

The non-hero modules do not enforce lifecycle. Check the inactive-notice shortcode,
visitor permissions, `.tgPromotionNotification`, JavaScript, and Elementor DOM.

### PJB page remains visible after the card disappears

This is possible when display end has passed and auto-hide is `0`. Decide whether
local continued visibility is intentional before changing status or dates.

### Promotion expected to start automatically but does not

Check that Promotion status was set to `live`; `scheduled` is not advanced by
source code. Also check WordPress publication scheduling separately.

### Record says Tours Group is not visible but appears there

The API does not read `_tag_promo_site_visibility`. Product Code and eligibility
currently control API inclusion.

## Optional and Unresolved Dependencies

The booking module optionally calls `ride_enqueue_rezdy_js()` when available, but
its implementation is absent. The core source also constructs Rezdy iframe URLs
directly. This helper remains unresolved and is not treated as a core lifecycle
requirement without further evidence.

## Related Documentation

- [PJB Promotion CPT](../Components/PJB-Promotion-CPT.md)
- [PJB Promotion Landing Page](../Components/PJB-Promotion-Landing-Page.md)
- [PJB Promotion Design-System Dependency](../Components/PJB-Promotion-Design-System-Dependency.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
- [Tours Group Campaign CPT](../Components/Tours-Group-Campaign-CPT.md)

