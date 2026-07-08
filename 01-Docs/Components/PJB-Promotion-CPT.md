# Paradise Jet Boating Promotion CPT

## Role and Architecture Boundary

| Item | Value |
| --- | --- |
| Child system | Paradise Jet Boating reference implementation |
| Post type | `tag_promotion` |
| Admin name | TAG Promotions |
| Public URL | `/promotion/{post-slug}/` |
| REST base | `tag-promotions` |
| Source | [`tag__child-cpt---promotion-hub.php`](../../05-Brand-Sites/Paradise-Jet-Boating/01-Promotion-CPT/tag__child-cpt---promotion-hub.php) |

PJB owns and manages these Promotion records. The same record supplies PJB’s
local landing page and, when eligible, a public Promotion card requested by Tours
Group. It is not a Tours Group Campaign record and has no shared WordPress post ID
with `tg_campaign`.

The cross-system relationship is the text value:

```text
PJB tag_promotion._tag_promo_promotion_product_code
                         =
Tours Group tg_campaign._tg_campaign_code
```

PJB does not push data. Tours Group makes a GET request; PJB evaluates its own
records and responds.

PJB is the reference for the shared child Promotion architecture. Other child
sites can have different Promotions, products, media, operators, booking values,
and live records.

## CPT Registration

`tag_promotion` is public, publicly queryable, searchable, visible in admin, and
available through WordPress REST under `tag-promotions`. It is non-hierarchical,
has no archive, uses normal post capabilities, and supports title, editor,
featured image, excerpt, and revisions.

The captured source does not flush rewrite rules. A new deployment or changed
rewrite slug may require saving WordPress permalinks.

All schema fields are registered as single post meta with `show_in_rest`. The
registration uses `edit_posts` as its authorization callback. The separate cards
API is the explicitly public, curated interface and exposes only a subset.

## Creation and Administration

One tabbed meta box groups fields into Campaign, Brands & Products, Dates, Offer,
CTAs, Booking Calendar, Media, Design, and Landing Content. Media-library controls
manage individual images and a comma-separated gallery attachment list.

Saving requires a valid nonce, rejects autosaves, checks `edit_post`, sanitizes
every schema field, and updates every key. Missing checkbox/toggle inputs are
stored as empty arrays or `0`; other missing inputs become empty strings.

Defaults are applied when the admin form renders an empty field. They are not a
database-default mechanism for records created by imports or other code paths.

## Metadata Model

### Identity, selection, and lifecycle

| Meta key | Purpose | API relevance |
| --- | --- | --- |
| `_tag_promo_campaign_name` | Internal/admin name | Not exposed |
| `_tag_promo_campaign_headline` | Public headline | Exposed as `headline` |
| `_tag_promo_campaign_intro` | Public introduction | Exposed as `intro` |
| `_tag_promo_campaign_theme` | Theme/filter/style key | Local only |
| `_tag_promo_status` | Manual frontend state: draft, scheduled, live, expired, archived | Must equal `live` |
| `_tag_promo_display_priority` | Lower-first ordering | Exposed as `priority` |
| `_tag_promo_promotion_product_code` | Cross-site Campaign lookup key | Query key and `promotionProductCode` |
| `_tag_promo_brands_included` | Brand ownership/presentation selection | Not an API eligibility filter |
| `_tag_promo_products_included` | One product per line | Exposed as `products` |
| `_tag_promo_destinations_included` | Child taxonomy-like metadata | Not exposed |
| `_tag_promo_site_visibility` | Intended site visibility selection | Not enforced by the cards API |

### Dates

| Meta key | Meaning | Enforcement evidenced |
| --- | --- | --- |
| `_tag_promo_campaign_start_date` / `_end_date` | Internal Campaign period | Displayed by snapshot fallback; not API eligibility |
| `_tag_promo_display_start_date` | First public display date | API and local active checks |
| `_tag_promo_display_end_date` | Last public display date | Always API; local only when auto-hide is `1` |
| `_tag_promo_travel_start_date` / `_end_date` | Guest travel/use validity | Local booking/snapshot content only |
| `_tag_promo_auto_hide_after_expiry` | Controls local end-date hiding | Ignored by API |

Dates are sanitized as `YYYY-MM-DD` and compared with the child WordPress site’s
current date.

### Offer and CTA data

Offer fields include type, label, display price, original/sale price, discount,
promo code, Schoolies-ID requirement, short/full terms, and optional hero feature
content. The API exposes offer label, display price, and promo code only.

Main/secondary CTA text, URLs, target flags, full terms, meeting/pickup,
cancellation and booking information remain local to PJB. Tours Group links to
the Promotion permalink rather than receiving PJB booking configuration.

### Booking data

The schema supports a booking-system key plus Rezdy account, primary product code,
and alternate product code. These values are consumed by PJB’s booking module and
are never included in the cards API.

The schema default Rezdy account is `paradisewaterbikes`, even in the PJB reference
file. Editors must verify the record-level account rather than trusting that
default to be PJB-specific.

### Media and design data

Hero, mobile hero, card image, logo override, gallery IDs/copy, Campaign colour,
text/button/accent colours, and layout style support the local landing page. The
cards API exposes one image URL selected from card image, hero image, then featured
image. It does not expose mobile hero, logo override, gallery, or design settings.

### Landing content

The schema also stores intro/overview HTML, highlights, inclusions, meeting and
pickup, what to expect, things to see, important information, booking information,
cancellation policy, operator, and future flexible content blocks.

Only `operator` is included in the cards API (`brand`). The captured local module
set consumes meeting/pickup and cancellation policy in the booking section, but
does not reference every available landing-content field. Those unreferenced
fields are schema capability, not proof of current page output.

## Lifecycle: Draft, Scheduled, Live, and Expired

WordPress publication state and `_tag_promo_status` are separate controls.

### Creating a Promotion

Create a `tag_promotion`, complete the relevant metadata, and publish the WordPress
post when a public permalink/API candidate is required. A published post whose
Promotion status is not `live` remains ineligible for the cards API.

### Scheduling

The value `scheduled` is a manual Promotion status; no cron or automatic status
transition is present. A future display start date also makes a `live` record
temporarily ineligible without changing its stored status.

To become eligible automatically on the display date, the record must already be
WordPress-published and have Promotion status `live`. A record left as
`scheduled` will not switch itself to `live` in the captured implementation.

### Going live

API eligibility requires all of:

- WordPress post status `publish`;
- Promotion status exactly `live`;
- matching Promotion Product Code;
- today on/after display start when set;
- today on/before display end when set.

Local hero eligibility uses the Promotion status and display dates, but does not
explicitly test WordPress post status inside its helper. Normal public routing
still prevents a draft post from being an ordinary public singular page.

### Expiry

No code automatically changes status to `expired`. The API excludes a record after
its display end date regardless of `_tag_promo_auto_hide_after_expiry`.

The local PJB hero and inactive notice enforce the display end only when auto-hide
is `1`. With auto-hide `0`, a `live` Promotion can remain visible locally after its
end date while disappearing from Tours Group. This is an evidenced cross-system
behavior difference.

Campaign start/end and travel start/end dates do not expire the API record.

## What the API Exposes Versus Keeps Local

The public cards API exposes post ID/title/permalink plus operator, Campaign
headline/intro, offer label/display price/promo code, included products, selected
image, priority, and requested Promotion Product Code.

It keeps all other schema fields local, including booking credentials/config,
full terms, CTAs, detailed content, design values, gallery, travel dates, visibility
selections, internal Campaign name, and audience-specific requirements.

See [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md) for the
canonical response mapping and transport diagnostics.

## Captured PJB Export Evidence

[`tag__child-campaigns-data(pjb).xml`](../../05-Brand-Sites/Paradise-Jet-Boating/09-WordPress-Exports/tag__child-campaigns-data(pjb).xml)
contains two published PJB Promotion records:

| Field | Schoolies (`33578`) | GCTP (`33660`) |
| --- | --- | --- |
| Product code | `TAG-SCHOOLIES` | `TAG-GCTP` |
| WordPress / Promotion status | `publish` / `live` | `publish` / `live` |
| Display window | 29 June–12 December 2026 | No display boundaries |
| Operator | Paradise Jet Boating | Paradise Jet Boating |
| Offer display | `2 FOR A$63.00` | `20% OFF` |
| Promo code | Empty | `GCTP20` |
| Rezdy account | `paradisejetboating` | `paradisewaterbikes` |
| Rezdy products | `PKFQ29` | `PCBSUM`, alternate `PYJYWT` |

It also contains attachment `33583`, the Schoolies logo override. Many other media
IDs referenced by hero/card/gallery fields are not included as attachment items,
so this WXR is not a complete media backup.

The GCTP record is branded as Paradise Jet Boating but stores Rezdy account
`paradisewaterbikes` with two product codes. This may be intentional shared booking
configuration or a data issue; the repository does not resolve it. Verify the live
booking destination before changing it.

## Failure States and Troubleshooting

### Promotion exists locally but not on Tours Group

Check WordPress publish status, Promotion status, display dates, exact Product
Code, and the child endpoint. Do not rely on `site_visibility`,
`brands_included`, Campaign dates, travel dates, or auto-hide: the API does not use
those fields for selection.

### Promotion remains absent after its start date

Confirm its metadata status is `live`, not `scheduled`, and its WordPress post is
published. Dates do not perform status transitions.

### Promotion remains locally visible after API expiry

Check `_tag_promo_auto_hide_after_expiry`. Local visibility can ignore display end
when it is `0`; API visibility cannot.

### Public URL returns 404

Confirm the post is published, CPT snippet active, slug correct, and permalink
rules flushed. The CPT source has no one-time rewrite flush.

### Fields disappear after saving through a partial form/integration

The save handler updates every schema key and substitutes empty values for absent
inputs. A custom submission that passes the valid nonce but omits fields can clear
them.

### Media breaks after import

Verify attachment IDs and files. The captured WXR includes only one attachment
while records reference many others.

## Related Documentation

- [PJB Promotion Landing Page](PJB-Promotion-Landing-Page.md)
- [PJB Promotion Design-System Dependency](PJB-Promotion-Design-System-Dependency.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
- [Child Promotion Lifecycle: Local and Tours Group Paths](../Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md)
- [Tours Group Campaign CPT](Tours-Group-Campaign-CPT.md)
- [TAG Promotions System Architecture](../Architecture/01-System-Overview.md)
