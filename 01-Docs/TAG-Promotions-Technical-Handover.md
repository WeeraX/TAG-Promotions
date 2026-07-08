# TAG Promotions Technical Handover

## Document Status

This is the operational handover for the documented TAG Promotions production
architecture. It is written from repository evidence captured on 3 July 2026.

Evidence labels used throughout:

- **Confirmed** — directly supported by PHP, Elementor JSON, WXR data, or project
  architecture documentation.
- **Inferred** — a reasonable interpretation of captured implementation, not a
  verified live procedure or runtime result.
- **Live verification required** — configuration or behavior is outside the
  repository.

The [Documentation Coverage Audit](Documentation-Coverage-Audit.md) controls this
handover’s scope. The parent Campaign and reference child Promotion systems are
the completed core. The wider Tours Group `our-brand`/`team-member` subsystem is
included only where it affects Campaign enrichment.

## 1. Project Overview

TAG Promotions coordinates cross-brand promotion discovery without centralizing
ownership of child-site content.

- **Tours Group** owns `tg_campaign` records and central Campaign landing pages.
- **Child brand sites** own `tag_promotion` records, local Promotion pages,
  booking/content, and public Promotion-card APIs.
- **Tours Group pulls** eligible summaries from child APIs when rendering a
  Campaign. Children do not push data to Tours Group or to one another.
- **Paradise Jet Boating (PJB)** is the captured reference implementation for the
  shared child Promotion architecture. Other children use the same core approach,
  but their records, products, media, booking values, and content are independent.

Business purpose: publish one Tours Group Campaign that can surface current offers
from several independently managed brand sites, then send the visitor to the
owning child’s Promotion page for the detailed offer and conversion experience.

Start with the [System Architecture](Architecture/01-System-Overview.md) and the
[local-versus-central data flow](Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md).

## 2. Current State

### Confirmed implemented in repository evidence

- Public Tours Group Campaign CPT at `/promotions/{slug}/`.
- Five hardcoded child API sources on Tours Group.
- Campaign metadata for join code, participating sources, logos, and page copy.
- Parent HTTP client and transient caching embedded in the Campaign CPT snippet.
- Parent hero, cards, and empty-notice shortcodes assembled by an Elementor single
  Campaign template.
- Public child cards endpoint at
  `/wp-json/tag-promos/v1/cards/{campaign-code}`.
- PJB Promotion CPT at `/promotion/{slug}/` with a broad metadata schema.
- PJB hero, gallery, booking, snapshot, responsive CTA, and inactive-notice
  shortcodes assembled by an Elementor Canvas single template.
- Separate parent and child site-level design-system snippets.
- Matching captured data for `TAG-SCHOOLIES` and `TAG-GCTP` in both parent and PJB
  WXR exports.

The exports and source are internally consistent enough to confirm the intended
join and render paths. They do **not** prove that every live snippet/template is
currently active or that production requests are succeeding.

### Incomplete, optional, or unresolved

- No live snippet manifest, activation status, priorities, versions, or ordering.
- No Elementor Theme Builder display conditions in either JSON export.
- No source for registering parent `our-brand` or `team-member` post types.
- No WXR records/media for those parent post types.
- Optional `ride_enqueue_rezdy_js()` implementation is absent; core booking PHP
  also constructs direct Rezdy iframe URLs.
- No deployed copies or exports from non-PJB child sites.
- Parent API decomposition folders, standalone CSS/JS folders, screenshots, and
  several documentation folders are placeholders.
- No automated tests, API monitoring, or evidenced cache-purge interface.

See the [coverage audit](Documentation-Coverage-Audit.md) for the complete boundary.

## 3. System Architecture

### Parent Campaign system

The Tours Group
[`tg_campaign` CPT](Components/Tours-Group-Campaign-CPT.md) stores a central
Campaign’s identity, display copy, selected child sources, and source logos. The
required join field is `_tg_campaign_code`.

Core source:
[`04-Tours-Group/01-Campaign-CPT/tag__parent-campaigns---cpt.php`](../04-Tours-Group/01-Campaign-CPT/tag__parent-campaigns---cpt.php).

That same snippet defines the hardcoded source registry and
`tg_campaign_fetch_cards()`, which calls each selected child sequentially. A
successful cards array is cached for one hour; transport, HTTP, JSON, and empty
results become an empty array cached for ten minutes.

The parent modules are:

- [Campaign hero](Components/Tours-Group-Campaign-Hero.md) — Campaign copy plus
  remote offer/brand summary.
- [Campaign cards](Components/Tours-Group-Campaign-Cards.md) — aggregated remote
  Promotion links.
- [Campaign empty notice](Components/Tours-Group-Campaign-Empty-Notice.md) — shown
  when no child returns cards.

The [Campaign Elementor template](Components/Tours-Group-Campaign-Elementor-Template.md)
assembles `[tg_campaign_hero]`, `[tg_campaign_cards]`, then
`[tg_campaign_empty_notice]`.

### Child Promotion system

PJB’s [`tag_promotion` CPT](Components/PJB-Promotion-CPT.md) owns the offer,
lifecycle, media, booking, detailed landing content, and the Product Code used for
cross-system lookup.

Core source:
[`05-Brand-Sites/Paradise-Jet-Boating/01-Promotion-CPT/tag__child-cpt---promotion-hub.php`](../05-Brand-Sites/Paradise-Jet-Boating/01-Promotion-CPT/tag__child-cpt---promotion-hub.php).

The [public child cards API](APIs/Child-Promotion-Cards-API.md) selects matching,
published, `live`, date-eligible Promotions and exposes only a curated summary.
Booking configuration, detailed terms/content, gallery, CTAs, and most lifecycle
and design fields remain local.

### Two consumption paths from one child record

```text
PJB tag_promotion
      |
      +--> Local PJB Elementor template
      |      --> six local shortcodes
      |      --> detailed landing/booking page
      |
      +--> Public cards API (on Tours Group request)
             --> curated JSON summary
             --> parent cache/aggregation
             --> Tours Group Campaign hero/cards
```

The local PJB path reads post meta directly and makes no request to Tours Group.
The parent path begins only when Tours Group requests the child endpoint.

### Elementor assembly

- Parent template source:
  [`04-Tours-Group/04-Elementor/single-templates/tag__parent-promotion__elementor-single-post-template.json`](../04-Tours-Group/04-Elementor/single-templates/tag__parent-promotion__elementor-single-post-template.json).
- PJB template source:
  [`05-Brand-Sites/Paradise-Jet-Boating/04-Elementor/single-templates/tag__child-promotion__elementor-single-post-template.json`](../05-Brand-Sites/Paradise-Jet-Boating/04-Elementor/single-templates/tag__child-promotion__elementor-single-post-template.json).

Both templates use shortcode widgets. Neither export includes its live Theme
Builder display condition. PJB uses `elementor_canvas`; the parent template is a
single-post Campaign template previewing exported Campaign ID `12343`.

### Design-system boundaries

- The [Tours Group Campaign design dependency](Components/Tours-Group-Campaign-Design-System-Dependency.md)
  belongs to the parent site.
- The [PJB Promotion design dependency](Components/PJB-Promotion-Design-System-Dependency.md)
  is the captured child-brand implementation.

They have related naming and both define `tg_brand_modules_enqueue_design_system()`,
but they are separate site-level deployments. Do not install one as a substitute
for the other.

### Optional parent brand enrichment

Parent Campaign hero/cards can enrich brand titles, logos, images, and colours
from `our-brand` records. This is optional for basic card fetching/rendering. The
[known enrichment behavior](Components/Tours-Group-Campaign-Our-Brand-Enrichment.md)
is documented, but post-type registration and record exports are missing.

## 4. Repository and File Structure

| Path | Purpose and current evidence |
| --- | --- |
| `01-Docs/` | Citadel documentation, API reference, data flow, audit, and this handover |
| `02-Prompts/` | Contributor/assistant documentation rules |
| `03-Shared/` | Empty shared-reference placeholders; do not infer implementation |
| `04-Tours-Group/01-Campaign-CPT/` | Parent CPT, source registry, HTTP/cache client, fallback rendering |
| `04-Tours-Group/03-Campaign-Modules/` | Parent hero/cards/notice shortcodes |
| `04-Tours-Group/04-Elementor/` | Parent Campaign template export |
| `04-Tours-Group/10-WordPress-Exports/` | Two captured Campaign records |
| `04-Tours-Group/00-Brand-Assets(shared)/` | Reusable **parent-site** brand schemas, modules, and design system |
| `04-Tours-Group/02-Campaign-API/` | Empty placeholder; no parent public API evidence |
| `04-Tours-Group/08-Remote-Promotion-API/` | Empty planned decomposition; current client is in Campaign CPT |
| `05-Brand-Sites/05A-shared/` | Captured shared child architecture; only design-system source is populated |
| `05-Brand-Sites/Paradise-Jet-Boating/01-Promotion-CPT/` | Reference child Promotion CPT/schema/admin UI |
| `.../02-Promotion-API/` | Public cards API |
| `.../03-Promotion-Modules/` | Six local landing-page shortcodes |
| `.../04-Elementor/` | Child single Promotion template export |
| `.../09-WordPress-Exports/` | Two PJB Promotion records plus one attachment |

The parent and PJB standalone CSS/JavaScript/screenshot folders are placeholders.
Current frontend CSS and JavaScript are primarily embedded in PHP modules and
Elementor exports.

## 5. Confirmed Technical Decisions and Observed Behavior

| Item | Classification | Explanation |
| --- | --- | --- |
| Separate Campaign and Promotion CPTs | Confirmed architecture decision | Tours Group controls central Campaign presentation; each child controls its own offer and conversion content |
| Child ownership of Promotion data | Confirmed architecture decision | Prevents parent from becoming the content authority for independent brand sites |
| Parent pulls; child does not push | Confirmed architecture decision | Children expose public read endpoints; Tours Group controls when aggregation occurs |
| PJB as child reference | Confirmed project decision | Repository captures PJB source/template/data as the example of the shared child architecture, not universal content |
| Campaign/Product Code join | Confirmed implementation | Text codes connect independent databases without shared IDs |
| Elementor shortcode composition | Confirmed implementation | PHP owns data/render logic; Elementor provides section assembly |
| Hardcoded parent source registry | Observed behavior | No evidence establishes this as a desired long-term decision |
| One-hour success/ten-minute empty cache | Observed behavior | Implemented in the parent CPT; no purge UI or rationale is captured |
| Client-side inactive/empty page hiding | Observed behavior | JavaScript hides other Elementor sections; no architectural rationale is recorded |
| Parent `our-brand` enrichment | Observed optional behavior | Basic Campaign function survives without it |

## 6. Deployment and Change Procedures

### Evidence boundary

Exact production deployment procedures are **not captured**. There is no manifest,
CI/CD configuration, WPCode export, active-snippet list, credential process,
staging workflow, or rollback record. The following is an evidence-based handover
checklist, not a claim about the current team’s established procedure.

### Required pre-change checks

1. Identify the target system: Tours Group parent or a specific child site.
2. Export/copy the currently active live snippet/template/data before changing it.
3. Compare live content with the repository file; do not assume the repository is
   the newest production version.
4. Record snippet name, activation scope, priority/order, and dependencies.
5. Confirm a staging or reversible validation path. None is documented here.
6. Check impact links in the relevant component document.

### WPCode / PHP snippets

**Evidence:** the PJB CPT header explicitly says it is for Code Snippets/WPCode;
the repository PHP files are standalone WordPress hook snippets rather than a
plugin. Parent deployment by the same mechanism is plausible but not proven.

Before activation:

- load the CPT/helper snippet before modules that require its functions;
- avoid activating two versions of a shortcode: modules call
  `remove_shortcode()` before registration, so load order decides the winner;
- ensure the correct site-level design-system snippet is active;
- preserve current live snippet code for rollback.

After activation, verify admin edit screens, public singular pages, PHP error logs,
shortcode output, and the exact API endpoint where applicable.

### Elementor templates

The JSON files are importable Elementor template artifacts. The repository does
not evidence the exact import command or Theme Builder assignment procedure.

Post-import validation must include:

- template title/type;
- shortcode widgets and their attributes/order;
- Theme Builder condition for the correct CPT;
- preview context;
- parent hardcoded background media URL/ID;
- PJB Canvas layout;
- inactive/empty notification wrapper class;
- desktop/mobile rendered output.

Keep/export the previous live template before replacing it.

### WordPress CPT/content data

The `.xml` files are WXR exports and include standard WordPress importer comments.
They are not complete backups. Attachment coverage is incomplete and numeric media
IDs are not portable.

After any import, verify post type, publish state, slug, Campaign/Product Code,
serialized source/brand values, date/status fields, logos/media/gallery, booking
values, and Elementor preview/display conditions. Never import live data merely to
deploy schema code.

### CSS and JavaScript

No populated standalone CSS/JS files exist. Change the owning PHP module,
site-level design-system snippet, or Elementor template according to where the
rule/script is defined. Validate external Poppins/Material Symbols requests,
reveal scripts, slideshow/gallery behavior, sticky CTA, and notification hiding.

### API changes

Child response changes begin in
`05-Brand-Sites/Paradise-Jet-Boating/02-Promotion-API/`. Parent consumption and
caching live in `04-Tours-Group/01-Campaign-CPT/`; hero/cards may interpret fields
independently.

Before changing the contract:

1. Compare the current [API contract](APIs/Child-Promotion-Cards-API.md).
2. Search every parent consumer for the field name and fallback aliases.
3. Preserve backward compatibility across child sites that may not deploy at once.
4. Test 200-with-cards, 200-empty, non-200, invalid JSON, timeout, future/expired,
   zero-priority, missing-image, and multiple-card-per-source cases.
5. Account for parent transients after deployment.

There is no captured automated contract test or safe cache-purge procedure.

## 7. Known Issues and Bugs

| Status | Component | Issue and impact | Diagnostic/workaround evidence |
| --- | --- | --- | --- |
| Confirmed | Parent cards/hero | Card anchor IDs omit Promotion ID; multiple cards from one source duplicate IDs and hero links become ambiguous | Inspect returned card count/source keys; no repository workaround |
| Confirmed | Parent fetch/notice | API failure and legitimate zero cards both become `[]`; users see the same empty state | Test each endpoint directly and account for ten-minute failure cache |
| Confirmed | Parent fetch | Five sources are sequential with eight-second timeout each; uncached outages can delay rendering | Test sources individually; transient reduces repeat delay |
| Confirmed | Parent cache | Successful data can remain stale for one hour; no purge mechanism captured | Wait for expiry or clear transient through a live-approved method not documented here |
| Confirmed | Parent logo admin | Removing a Campaign logo can fall back to remembered global logo and reappear | Inspect post meta and `tg_campaign_remembered_source_logos`; no UI deletion path evidenced |
| Confirmed | Parent source selection | Empty/invalid selected sources means all; “no sources” cannot be represented | Inspect `_tg_campaign_sources` and configured keys |
| Confirmed | Parent Campaign CPT | Fallback CSS prints site-wide when snippet is active | Inspect `wp_head`; change only with regression testing |
| Confirmed | Parent enrichment | Cards repeat an uncached query across all published `our-brand` records | Query-monitor live page; basic rendering can fall back without enrichment |
| Confirmed | Parent enrichment | Aquaduck accent may be blue or red depending on optional helper activation | Inspect helper availability and matched `our-brand` record |
| Confirmed | PJB lifecycle | `scheduled`/`expired` are manual labels; no automatic status transition | Set status deliberately; dates alone do not change it |
| Confirmed | PJB local/API | API always applies display end; local page can ignore it when auto-hide is off | Compare end date and `_tag_promo_auto_hide_after_expiry` |
| Confirmed | PJB visibility | `_tag_promo_site_visibility` is not read by the cards API | Product Code plus publish/live/display dates control inclusion |
| Confirmed | PJB inactive page | Non-hero modules do not enforce status; JavaScript must hide them | Check notice shortcode, class, DOM, and JS; no server-side fallback captured |
| Confirmed | PJB API | Public query is capped at 50 matching posts without pagination | Count matching records; no pagination workaround evidenced |
| Confirmed | Media/templates | Attachment IDs and parent template media URL/ID are site-specific | Reselect/remap media after import |
| Requires live verification | PJB GCTP data | PJB-branded record stores `paradisewaterbikes` Rezdy account | Verify intended booking destination before changing |
| Unresolved | Parent brand subsystem | `our-brand`/`team-member` registration and WXR data are absent | Treat enrichment as optional; locate live registration before work |
| Unresolved optional | PJB booking | `ride_enqueue_rezdy_js()` implementation is absent | Direct iframe path exists; do not invent helper behavior |

## 8. Operational Gotchas

- Campaign and Promotion are different CPTs in different databases. Never match by
  post ID; use the exact Campaign/Product Code.
- Parent admin saves Campaign codes uppercase; child Product Code sanitizer does
  not uppercase automatically.
- Priority `0` is treated as missing (`999`) by current sort logic.
- Parent and child design systems use related names but must remain site-specific.
- The parent template filename says Promotion even though it is the Campaign
  template.
- PJB module filenames often say Campaign although they render child Promotions.
- Parent client code is inside the Campaign CPT, not the empty API/client folders.
- Elementor JSON does not carry the live Theme Builder display condition.
- Editors bypass PJB’s inactive notice, but the hero still performs its default
  active check; editor preview can look incomplete.
- PJB hero/mobile actions use template shortcode targets rather than the record’s
  stored main CTA URL; booking uses stored CTA URLs as fallback.
- PJB `brands_included` affects style identity, not API eligibility.
- Campaign/travel dates are not the API display dates.
- WXR files are evidence/transfers, not full backups.
- All child sites may share architecture without sharing data or deployed version.
- Placeholder directories are not proof of implemented architecture.

## 9. Troubleshooting Guide

### Promotion works locally but is missing from Tours Group

First inspect:

1. PJB record: WordPress `publish`, Promotion `live`, display dates, exact
   `_tag_promo_promotion_product_code`.
2. Direct child endpoint with that code.
3. Parent Campaign `_tg_campaign_code` and `_tg_campaign_sources`.
4. Parent transient age/failure state.

Do not use local page visibility, `site_visibility`, brand selection, Campaign
dates, or travel dates as proof of API eligibility.

Read: [comparative flow](Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md),
[API contract](APIs/Child-Promotion-Cards-API.md), and
[Campaign CPT](Components/Tours-Group-Campaign-CPT.md).

### Campaign shows no cards

- Confirm Campaign code exists.
- Resolve selected sources; empty means all.
- Call each endpoint directly and require HTTP 200 with top-level `cards`.
- Separate zero cards from transport/HTTP/JSON failure manually.
- Check ten-minute negative cache.
- Confirm cards shortcode and CPT helpers are active.

### Child API failure

Inspect the API snippet, REST route, Promotion CPT activation, WordPress error log,
TLS/DNS/redirect behavior, response status/body, and child timezone. No repository
logging/health endpoint exists.

### Legitimate zero active Promotions

Check every matching child record for publish state, `live` status, start/end
dates, and exact Product Code. A valid response is HTTP 200 with `count: 0` and
`cards: []`; Tours Group still reduces it to its normal empty state.

### Wrong brand logo, name, image, or colour

Parent order: Campaign/remembered logo → optional remote logo → matched
`our-brand` record → source fallback. Inspect source key, remote `brand`, alias
matching, attachment IDs, helper activation, and design tokens.

Read: [`our-brand` enrichment](Components/Tours-Group-Campaign-Our-Brand-Enrichment.md).

### Colours, typography, buttons, or icons are wrong

Confirm the correct site-level design snippet, shared style block, token values,
Elementor globals, and external font requests. Literal `celebration` or
`arrow_forward` usually indicates missing Material Symbols.

Read the parent or [child design dependency](Components/PJB-Promotion-Design-System-Dependency.md),
depending on the affected site.

### Elementor template problem

Check correct imported template, type, shortcode order/attributes, active modules,
display condition, preview context, notification class, page layout, media
references, and live DOM. The repository cannot verify display conditions.

### Expired Promotion remains visible locally

Check display end and auto-hide. Auto-hide `0` deliberately allows local active
rendering after end while the API excludes the record. Decide intended behavior
before changing data.

### Promotion is unexpectedly hidden

Check both WordPress status and Promotion status, child timezone, display start,
display end, auto-hide, visitor permissions, hero active check, and notice
JavaScript. `scheduled` does not automatically become `live`.

### Local inactive page exposes booking/gallery

Check `[tag_promotion_inactive_notice]`, `.tgPromotionNotification`, JavaScript
errors, and the Elementor root. Gallery/booking/snapshot/mobile CTA have no
independent lifecycle guard.

## 10. Known Evidence Gaps

- Exact live deployment, credentials, staging, rollback, and approval procedures.
- Active snippet inventory, priorities, versions, and execution order.
- Elementor Theme Builder conditions and live Site Settings.
- Live logs, monitoring, cache operations, WAF/CSP/consent behavior.
- Parent `our-brand`/`team-member` registration, data exports, and full subsystem
  documentation.
- Non-PJB child source/templates/data and cross-child version parity.
- Optional Rezdy helper implementation and owner.
- Complete media backups for parent Campaigns and PJB Promotions.
- Automated tests and known production baselines.
- Mail delivery/spam configuration for the adjacent parent brand contact form.

Treat absence from the repository as unknown—not as evidence that a dependency is
unnecessary on the live site.

## 11. Prioritized Next Steps

### Urgent reliability work

1. Capture a live snippet/template manifest for parent and each child: code version,
   activation, priority, owner, and rollback copy.
2. Add endpoint monitoring that distinguishes failure from valid zero cards.
3. Establish and document an approved transient inspection/purge procedure.
4. Verify inactive child pages do not expose booking content when JavaScript fails;
   consider server-side enforcement only through an approved future change.
5. Validate the PJB GCTP Rezdy account/product destinations in production.
6. Back up/import-test media referenced by both WXR exports and templates.

These are recommendations from confirmed risks, not changes already authorized or
implemented by this handover.

### Documentation and recovery improvements

1. Add a central Citadel index and first-five-checks incident page.
2. Capture Elementor display conditions and import/rollback screenshots.
3. Document live snippet deployment and cache operations after confirming them.
4. Document the adjacent parent `our-brand`/`team-member` subsystem without
   inventing missing registrations/data.
5. Capture equivalent snippets/templates/exports from another child to validate
   parity with PJB.

### Future engineering candidates

- Distinguish remote error from valid empty response.
- Add cache invalidation/observability.
- Make card IDs unique per Promotion.
- Centralize duplicated sorting/brand-profile/lifecycle logic.
- Enforce visibility semantics consistently or rename/document the field.
- Add pagination or an explicit limit policy to the child API.
- Add automated API contract, lifecycle, and rendered-page tests.

These are candidates, not redesign decisions.

## 12. New Developer First-Day Checklist

1. Read, in order:
   - [System Architecture](Architecture/01-System-Overview.md)
   - [Coverage Audit](Documentation-Coverage-Audit.md)
   - [Child/local versus Campaign flow](Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md)
   - [Campaign CPT](Components/Tours-Group-Campaign-CPT.md)
   - [PJB Promotion CPT](Components/PJB-Promotion-CPT.md)
   - [Child API contract](APIs/Child-Promotion-Cards-API.md)
2. Obtain live read access and capture the active snippet/template manifest before
   editing anything.
3. Do not rename folders/files, normalize legacy “Campaign/Promotion” naming, or
   move client code based on placeholder directories.
4. Do not change a Campaign Code, Product Code, source key, brand alias, or
   Elementor shortcode without tracing every consumer.
5. Trace one captured example:
   - parent Campaign `TAG-SCHOOLIES`;
   - PJB Promotion Product Code `TAG-SCHOOLIES`;
   - direct PJB cards endpoint;
   - parent transient/fetch;
   - parent hero/cards;
   - PJB local Elementor page and six shortcodes.
6. During an incident, identify the failing layer before editing:
   child record → child local page → child endpoint → parent fetch/cache → parent
   shortcode → Elementor template/design system.
7. Use repository source as evidence, but compare it with live code before assuming
   it is deployed.
8. Record every newly verified live-only fact back into the Citadel with its date
   and source.

## Handover Principle

The safest mental model is simple: **the child owns the Promotion; Tours Group owns
the Campaign; the text code joins them; the child serves data only when asked.**
When something breaks, diagnose that chain one boundary at a time.
