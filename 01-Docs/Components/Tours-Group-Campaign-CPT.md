# Tours Group Campaign CPT

## Component Summary

| Item | Value |
| --- | --- |
| System | Tours Group parent site |
| WordPress post type | `tg_campaign` |
| Admin name | Promotion Campaigns |
| Public URL base | `/promotions/{post-slug}/` |
| Archive | Disabled |
| Primary implementation | [`04-Tours-Group/01-Campaign-CPT/tag__parent-campaigns---cpt.php`](../../04-Tours-Group/01-Campaign-CPT/tag__parent-campaigns---cpt.php) |
| Captured records | [`04-Tours-Group/10-WordPress-Exports/tag__parent-campaigns-data.xml`](../../04-Tours-Group/10-WordPress-Exports/tag__parent-campaigns-data.xml) |
| Status | Verified from repository source and export |

The Campaign CPT is the parent-site record for one cross-brand campaign. It
stores the Campaign identity and Tours Group presentation copy, determines which
brand sites are queried, and provides the shared functions that retrieve matching
Promotion cards from those sites.

It does **not** own the child-site Promotion records. A `tg_campaign` record and a
child `tag_promotion` record are related by the Campaign code, not by a WordPress
post relationship or shared database ID.

## Dependency Summary

The Campaign CPT directly depends on WordPress post types, post meta, HTTP,
transient, media, rewrite, and content-filter APIs. Its remote data also depends
on each configured child site exposing the expected public Promotion cards route.

The following repository components depend on it:

- Campaign hero, cards, and empty-notice modules depend on its post type, metadata,
  source registry, and fetch helpers.
- The Tours Group Elementor Campaign template depends on those modules and uses a
  `tg_campaign` record as its preview context.
- Campaign public URLs depend on the CPT registration and rewrite rule.
- Administrators depend on its meta box to set the cross-system Campaign code,
  participating sites, page copy, and logo overrides.

## Why It Exists

Tours Group needs one public landing page that can aggregate independently owned
Promotions from participating child sites. The CPT gives administrators a single
parent-site record for that page while allowing each child site to retain control
of its Promotion content, dates, products, links, and live status.

The implementation combines five responsibilities in one source file:

1. Registering and administering `tg_campaign` posts.
2. Storing Campaign metadata and participating brand selections.
3. Defining the known child-site API sources.
4. Fetching and caching remote Promotion cards.
5. Providing a built-in single-page rendering fallback and its CSS.

## Registration and WordPress Behaviour

The CPT is public, publicly queryable, visible in the WordPress admin, and exposed
through the WordPress REST API by `show_in_rest`. It supports:

- title;
- editor content;
- featured image;
- excerpt;
- revisions.

It uses normal post capabilities, is non-hierarchical, and has no archive. Its
rewrite slug is `promotions` with `with_front` disabled.

On first execution, the snippet flushes rewrite rules and stores the option
`tg_campaign_rewrite_flushed = 1`. This is intended to make the public URL work
without a manual permalink save.

**Important boundary:** the CPT is REST-visible, but this source does not call
`register_post_meta` for its custom fields. The repository therefore does not
establish that Campaign metadata is available through the standard REST post
response.

## Campaign Metadata

| Meta key | Stored value | Purpose | Fallback or special behaviour |
| --- | --- | --- | --- |
| `_tg_campaign_code` | Uppercase text | Cross-system join key sent to child Promotion APIs | Required for data retrieval; save logic uppercases it |
| `_tg_campaign_sources` | Array of source keys | Limits which child sites are queried | An empty or invalid value means **all configured sources**, not none |
| `_tg_campaign_source_logos` | Map of source key to attachment ID | Campaign-specific brand logos | Falls back to remembered global logo IDs |
| `_tg_campaign_label` | Text | Small Campaign label | Built-in renderer uses `Current Promotions`; hero module has its own fallback chain |
| `_tg_campaign_hero_pill_text` | Text | Overrides the hero card pill text | Optional; used by the hero shortcode |
| `_tg_campaign_heading` | Text | Campaign page heading | Built-in renderer falls back to the post title |
| `_tg_campaign_intro` | Plain textarea text | Campaign introduction | Built-in renderer supplies default copy |

The WordPress title supplies the post’s admin identity and URL slug. The standard
editor content can also be included by the CPT’s built-in renderer. Featured
image and excerpt are registered as supported fields, but no Campaign component
in the current repository was found reading them directly.

The admin list adds Campaign Code and Brand Websites columns. When no sources are
selected, the Brand Websites column displays `All`, matching the fetch behaviour.

## Configured Child Sources

The function `tg_campaign_remote_sources()` hardcodes five source keys and base
URLs:

| Source key | Label | Base URL |
| --- | --- | --- |
| `aquaduck` | Aquaduck | `https://www.aquaduck.com.au` |
| `paradise_jet_boating` | Paradise Jet Boating | `https://www.paradisejetboating.com.au` |
| `southern_cross_tours` | Southern Cross Tours | `https://southerncrosstours.com.au` |
| `quackrduck` | Quack’R’Duck | `https://quackrduck.com.au` |
| `paradise_waterbikes` | Paradise Waterbikes | `https://paradisewaterbikes.com.au` |

Adding, removing, renaming, or changing the domain of a child site currently
requires changing this source list. Source keys are also used in saved metadata,
logo maps, module sorting, and brand-profile resolution, so a key change has a
wider impact than a label change.

## Campaign-to-Promotion Relationship

The Campaign code is the data contract between systems:

```text
Tours Group tg_campaign
  _tg_campaign_code = TAG-SCHOOLIES
            |
            | GET {child-site}/wp-json/tag-promos/v1/cards/TAG-SCHOOLIES
            v
Child site tag_promotion records
  _tag_promo_promotion_product_code = TAG-SCHOOLIES
```

`tg_campaign_fetch_cards()` constructs this endpoint for each selected child
site:

```text
{child-base-url}/wp-json/tag-promos/v1/cards/{campaign-code}
```

The captured Paradise Jet Boating API is evidence for the expected contract. It
returns a top-level `cards` array containing active, published child Promotion
records whose Promotion Product Code exactly equals the requested Campaign code.
The CPT fetcher only validates that `cards` exists and is an array; presentation
modules interpret individual fields.

The observed card fields are:

- `id`
- `promotionProductCode`
- `title`
- `brand`
- `headline`
- `intro`
- `offerLabel`
- `offer`
- `promoCode`
- `products`
- `image`
- `url`
- `priority`

The Tours Group fetcher adds `sourceKey` and `sourceSite` before rendering. The
shortcode modules also add `sourceLabel`.

## Remote Fetching and Cache Behaviour

Requests use WordPress `wp_remote_get()` with:

- an eight-second timeout per child site;
- up to three redirects;
- SSL verification enabled.

The transient key is derived from the child base URL and Campaign code. Successful
card arrays are cached for one hour. Transport errors, non-200 responses, invalid
JSON, missing `cards`, and empty `cards` are all cached as an empty result for ten
minutes.

There is no logging or error object returned to callers. Every failure mode above
therefore appears to the page modules as “no cards.” There is also no manual cache
invalidation hook in the captured source. A child Promotion change may take up to
one hour to appear on Tours Group if a successful response is already cached.

Requests are made sequentially. With five selected sources and an uncached outage,
the configured timeout permits a substantial cumulative page delay. The exact
runtime depends on how quickly each request fails.

## Functions Other Components Depend On

| Function | Responsibility | Known consumers |
| --- | --- | --- |
| `tg_campaign_remote_sources()` | Returns all configured child sites | Campaign meta box; hero, cards, and empty-notice modules |
| `tg_campaign_get_selected_sources($post_id)` | Resolves saved sources, with empty meaning all | Built-in renderer; hero, cards, and empty-notice modules |
| `tg_campaign_get_source_logos($post_id)` | Resolves per-Campaign and remembered logo attachment IDs | Admin meta box; logo URL helper |
| `tg_campaign_get_source_logo_url(...)` | Converts a source logo attachment ID to a URL | Hero and cards modules |
| `tg_campaign_fetch_cards($site_url, $campaign_code)` | Calls and caches one child API response | Built-in renderer; hero, cards, and empty-notice modules |

The three Campaign modules explicitly return no output when the source-list,
selected-source, or fetch functions are unavailable. This makes the Campaign CPT
snippet a runtime prerequisite for the Elementor page modules, not merely an admin
feature.

## Shortcodes That Depend on the CPT

The CPT file does not register a shortcode. Three separate Tours Group module
files consume its post type, metadata, and helper functions:

| Shortcode | Purpose | Source |
| --- | --- | --- |
| `[tg_campaign_hero]` | Builds Campaign hero content and brand navigation from the Campaign and fetched cards | [`tag__parent-campaigns-section-module---hero.php`](../../04-Tours-Group/03-Campaign-Modules/tag__parent-campaigns-section-module---hero.php) |
| `[tg_campaign_cards]` | Fetches and presents the aggregated Promotion cards | [`tag__parent-campaigns-section-module---cards.php`](../../04-Tours-Group/03-Campaign-Modules/tag__parent-campaigns-section-module---cards.php) |
| `[tg_campaign_empty_notice]` | Renders only when the same fetch path returns no cards | [`tag__parent-campaigns-section-module---notification.php`](../../04-Tours-Group/03-Campaign-Modules/tag__parent-campaigns-section-module---notification.php) |

All three can resolve the current singular `tg_campaign`. They also support
explicit Campaign selection through shortcode attributes. The hero and empty
notice can locate a Campaign by `_tg_campaign_code`; the cards shortcode uses an
explicit `code` without first resolving a Campaign record when no post ID is
available.

Detailed rendering behaviour is documented in the related hero, cards, and
empty-notice component documents below.

## Elementor Template Relationship

The captured template is
[`04-Tours-Group/04-Elementor/single-templates/tag__parent-promotion__elementor-single-post-template.json`](../../04-Tours-Group/04-Elementor/single-templates/tag__parent-promotion__elementor-single-post-template.json).

Despite `promotion` in the filename, the JSON identifies itself as **TAG -
Campaign Template**, is a `single-post` template, and previews
`single/tg_campaign` using post ID `12343`. It places the three Campaign
shortcodes in this order:

1. `[tg_campaign_hero]`
2. `[tg_campaign_cards]`
3. `[tg_campaign_empty_notice]`

This establishes the intended template-to-module relationship. The export does
not contain Elementor display-condition metadata, so the repository alone does
not prove which live Theme Builder condition attaches the template to Campaign
posts.

The CPT also filters `the_content` and contains a complete fallback Campaign
header and card grid. The exact interaction between that fallback and the active
Elementor Theme Builder template depends on live WordPress/Elementor rendering
configuration and is not established by these files. The captured Elementor
template uses shortcode widgets rather than a Post Content widget.

## Design and Brand Dependencies

The CPT’s built-in CSS uses `--tg-*` custom properties with local fallback values.
The shortcode modules optionally call `tg_brand_modules_enqueue_design_system()`
and can enrich brand profiles from the parent-site brand CPT and brand module
helpers. These are presentation enhancements outside the Campaign CPT itself.

The Campaign CPT source adds its fallback CSS to `wp_head` without checking that
the current request is a Campaign page. Consequently, this style block is emitted
site-wide whenever the snippet is active.

## Captured WordPress Records

The WXR export dated 3 July 2026 contains two published `tg_campaign` records:

| Post ID | Title | Slug | Campaign code | Selected sources |
| --- | --- | --- | --- | --- |
| `12343` | Schoolies Special | `schoolies-special` | `TAG-SCHOOLIES` | Empty array, therefore all configured sources |
| `12354` | Gold Coast Tourist Parks Guest Offer | `gold-coast-tourist-parks-guest-offer` | `TAG-GCTP` | Empty array, therefore all configured sources |

Both records store the same five source-logo attachment IDs. The export contains
the Campaign posts but no attachment items, so it is not a complete media backup.
Importing this WXR alone does not establish that those numeric attachment IDs will
resolve to the intended logos on another WordPress installation.

The Schoolies record is the Elementor template preview record and contains
`_tg_campaign_hero_pill_text`. The GCTP record does not contain that key in the
captured export.

## Troubleshooting Guide

### Campaign URL returns 404

1. Confirm the `tg_campaign` registration snippet is active.
2. Confirm the post is published and its URL uses `/promotions/{slug}/`.
3. Save WordPress permalinks to regenerate rewrite rules.
4. Inspect `tg_campaign_rewrite_flushed`. Because the code only flushes when this
   option is not `1`, a later rewrite change will not automatically flush while
   the old option remains set.

### Hero, cards, or notice shortcode returns nothing

1. Confirm the Campaign CPT snippet loads before the module and that
   `tg_campaign_remote_sources()`, `tg_campaign_get_selected_sources()`, and
   `tg_campaign_fetch_cards()` exist.
2. Confirm the shortcode can resolve a valid `tg_campaign` post or has a valid
   `id`/`code` attribute.
3. Confirm `_tg_campaign_code` is populated.
4. Confirm the Campaign module snippet itself is active.

### Page says there are no active Promotions

This message does not prove that no child Promotions exist. It can also mean:

- the Campaign code differs between parent and child records;
- a child Promotion is unpublished, not `live`, before its display start date, or
  after its display end date;
- the wrong child sources are selected;
- a child base URL or REST route is unavailable;
- DNS, TLS, timeout, redirect, HTTP status, or JSON validation failed;
- an empty/failure transient is still cached.

Test each selected endpoint directly using the exact stored Campaign code. Expect
HTTP 200 JSON with a top-level `cards` array. Then account for the ten-minute
failure cache or one-hour success cache on Tours Group.

### A newly published or edited Promotion is not visible

Check the child record and endpoint first. If the endpoint is correct, the parent
may still hold a successful response for up to one hour. The captured source has
no save-triggered or admin-triggered cache purge.

### Removing a brand logo does not persist

Logo resolution first checks the Campaign’s `_tg_campaign_source_logos`, then the
global `tg_campaign_remembered_source_logos` option. Saving a logo updates the
remembered option, but removing it from a Campaign does not delete its remembered
entry. Therefore, after save, a removed Campaign logo can reappear from the
remembered fallback. This behaviour is directly implied by the captured save and
resolution logic.

### Brand logos break after importing the WXR

The stored values are WordPress attachment IDs, and the supplied Campaign WXR
does not include attachment records. Verify or reselect every source logo after
import rather than assuming IDs are portable between sites.

### Campaign page is slow during an outage

Each uncached source request has an eight-second timeout and sources are queried
one after another. Test the selected child endpoints individually. Cached failure
results reduce repeat delays for ten minutes but also temporarily preserve the
empty state.

### Admin source selection behaves unexpectedly

An empty `_tg_campaign_sources` array deliberately means all configured sources.
The current data model cannot represent “query no child sites.” Invalid or removed
source keys are filtered out; if none remain, resolution also falls back to all.

## Uncertainties and Missing Evidence

- The repository does not show how these PHP snippets are deployed or ordered on
  the live Tours Group site.
- Elementor Theme Builder display conditions are not included in the template
  JSON.
- The repository does not establish whether the CPT’s built-in `the_content`
  renderer is visible in the current live Elementor configuration.
- There is no captured parent-side logging, cache-management interface, health
  check, or automated API-contract test.
- `04-Tours-Group/02-Campaign-API` is empty. The verified API direction here is
  Tours Group consuming child Promotion APIs; no Tours Group Campaign REST route
  is evidenced beyond WordPress exposing the CPT itself through `show_in_rest`.
- Paradise Jet Boating is the reference implementation for the shared child
  Promotion architecture. Its API contract is relevant here, but its Promotion
  content and WordPress records must not be treated as identical to other child
  sites.

## Related Documentation

- [TAG Promotions System Architecture](../Architecture/01-System-Overview.md)
- [Tours Group Campaign Hero](Tours-Group-Campaign-Hero.md)
- [Tours Group Campaign Cards](Tours-Group-Campaign-Cards.md)
- [Tours Group Campaign Empty Notice](Tours-Group-Campaign-Empty-Notice.md)
- [Tours Group Campaign Elementor Template](Tours-Group-Campaign-Elementor-Template.md)
- [Tours Group Campaign Design-System Dependency](Tours-Group-Campaign-Design-System-Dependency.md)
- [Tours Group Campaign `our-brand` Enrichment](Tours-Group-Campaign-Our-Brand-Enrichment.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
- [Child Promotion Lifecycle: Local and Tours Group Paths](../Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md)

The end-to-end child-to-parent Promotion flow is documented above.
