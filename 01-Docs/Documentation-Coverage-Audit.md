# TAG Promotions Documentation Coverage Audit

**Audit date:** 3 July 2026  
**Scope:** all non-placeholder repository evidence: 25 PHP snippets, two
Elementor JSON exports, two WordPress WXR exports, 13 pre-audit documentation
files, and the contributor instruction Markdown in `02-Prompts`.

## Coverage Summary

The core parent Campaign flow and reference child Promotion flow are functionally
documented end to end. Coverage is weakest around the separate Tours Group
`our-brand`/`team-member` website system, deployment/activation configuration,
and operational runbooks.

“Fully documented” below means the source’s component role, data inputs,
dependencies, outputs, fallbacks, and known failures are covered. It does not mean
every CSS declaration is reproduced.

## 1. Source Files Fully Documented

### Tours Group Campaign system

- `04-Tours-Group/01-Campaign-CPT/tag__parent-campaigns---cpt.php`
- all three files in `04-Tours-Group/03-Campaign-Modules`
- `04-Tours-Group/04-Elementor/single-templates/tag__parent-promotion__elementor-single-post-template.json`
- `04-Tours-Group/10-WordPress-Exports/tag__parent-campaigns-data.xml`

Covered by the Campaign CPT, hero, cards, empty-notice, Elementor-template,
design dependency, `our-brand` enrichment, API, and data-flow documents.

### PJB reference Promotion system

- `05-Brand-Sites/Paradise-Jet-Boating/01-Promotion-CPT/tag__child-cpt---promotion-hub.php`
- `05-Brand-Sites/Paradise-Jet-Boating/02-Promotion-API/tag__child-campaign-api.php`
- `05-Brand-Sites/Paradise-Jet-Boating/04-Elementor/single-templates/tag__child-promotion__elementor-single-post-template.json`
- `05-Brand-Sites/Paradise-Jet-Boating/09-WordPress-Exports/tag__child-campaigns-data(pjb).xml`

Their registration, metadata, eligibility, API boundary, template composition,
captured records, and local-versus-parent flow are covered.

## 2. Source Files Partially Documented

| Source | Covered | Remaining gap |
| --- | --- | --- |
| `04-Tours-Group/00-Brand-Assets(shared)/02-Design-Tokens/tag__parent-design-tokens.php` | Campaign-required tokens/classes/loading | Full parent design system and non-Campaign consumers intentionally out of scope |
| `04-Tours-Group/00-Brand-Assets(shared)/01-CPT/tag__parent-our-brand-schema-cpt.php` | Fields/media used by Campaign enrichment; missing registration noted | Full schema, admin behavior, save behavior, gallery helper, and independent brand-page role |
| `.../03-Modules/tag__parent-webiste-section-module---hero.php` | Campaign colour helper | Full `[tg_brand_hero]` behavior |
| `.../03-Modules/tag__parent-webiste-section-module---other-brands.php` | Campaign colour helper and enrichment relationship | Full `[tg_brand_other_brands]` module |
| `05-Brand-Sites/05A-shared/design-system/tag__child---design-tokens.php` | Promotion-required tokens/classes/loading | Full child design system intentionally out of scope |
| six files in `Paradise-Jet-Boating/03-Promotion-Modules` | Shortcodes, CPT fields, lifecycle, fallbacks, template order, major JavaScript dependencies | Detailed per-module interaction behavior, accessibility, responsive CSS, gallery modal mechanics, and booking presentation are summarized rather than line-by-line |

The PJB modules are sufficiently covered for the core Promotion lifecycle, but a
future frontend-maintenance phase could deepen their individual UI/JavaScript
references.

## 3. Source Files Not Yet Documented

### Tours Group `our-brand` / team website system

- `00-Brand-Assets(shared)/01-CPT/tag__parent-team-member-schema-cpt.php`
- `00-Brand-Assets(shared)/03-Modules/tag__parent-webiste-section-module----our-brand-difference-cards.php`
- `.../tag__parent-webiste-section-module---our-brand-contact.php`
- `.../tag__parent-webiste-section-module---our-brand-intro-video.php`
- `.../tag__parent-webiste-section-module---our-brand-location.php`
- `.../tag__parent-webiste-section-module---our-brand-product-images-gallery.php`
- `.../tag__parent-webiste-section-module---our-brand-resources.php`
- `.../tag__parent-webiste-section-module---our-brand-trust-badge.php`

These belong to the Tours Group parent site, not to child brand sites. Their full
purpose and data flow have not been audited beyond dependencies encountered by
Campaign enrichment.

### No standalone CSS or JavaScript evidence

The parent and PJB `05-CSS`/`06-JavaScript` folders contain placeholders only.
Current styling and scripts are embedded in PHP modules and Elementor JSON. There
are therefore no additional standalone CSS/JS files awaiting documentation.

## 4. Referenced Dependencies Missing from the Repository

- Registration code for the `our-brand` post type.
- Registration code for the `team-member` post type.
- `ride_enqueue_rezdy_js()`, referenced optionally by the PJB booking module.
- Live Code Snippets/WPCode activation, priority, version, and ordering data.
- Elementor Theme Builder display conditions for both captured templates.
- Live Elementor global colour/typography settings referenced by templates and
  design systems.
- Parent `our-brand` and `team-member` WXR data/media exports.
- Implementations/deployed copies for non-PJB child sites.
- Mail-delivery, spam-control, and monitoring configuration used by the parent
  brand contact form.

The empty `04-Tours-Group/02-Campaign-API` and
`08-Remote-Promotion-API/{Clients,Helpers,Mapping,Requests,Responses}` folders do
not contain the missing parent client implementation; the current fetch/client
logic is embedded in the Campaign CPT.

## 5. Contradictions, Ambiguities, and Duplicated Explanations

### Source/document ambiguities

- `00-Brand-Assets(shared)` is parent-site material. “Shared” can be mistaken for
  parent/child sharing; the architecture documentation now clarifies this.
- The parent Elementor filename says `promotion`, while its title/context are
  Campaign/`tg_campaign`.
- Several PJB filenames/docblocks say `campaign`, while their post type and system
  responsibility are Promotion.
- The PJB booking module docblock references the gallery shortcode near its header,
  apparently a copy/paste error.
- The parent design-system comment says it prints in `wp_footer`, but Campaign
  modules can call and print its loader earlier in the request.
- The overview’s “Campaign API logic” can be read as a parent public API. No such
  route is captured; the evidenced parent role is an API client.
- The child design-system source calls itself shared across TAG brand websites,
  while architecture correctly treats each child site as having its own deployed
  site-level design system. Shared code and shared runtime ownership should remain
  distinguished.

### Intentional duplication with drift risk

Lifecycle/eligibility rules appear in the PJB CPT, cards API, landing-page, and
comparative data-flow documents. Parent caching/failure behavior similarly appears
in several Campaign documents. The repetitions serve different troubleshooting
contexts, but the canonical sources should remain:

- API contract: `APIs/Child-Promotion-Cards-API.md`;
- child lifecycle comparison: `Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md`;
- parent cache/client behavior: `Components/Tours-Group-Campaign-CPT.md`.

Other documents should link to those rather than accumulate new copies.

## 6. Important Live-System Risks Not Yet Fully Captured

- No repository manifest proves which snippets and versions are active or their
  execution order on either live site.
- No automated contract, integration, lifecycle, or rendered-page tests exist in
  the captured evidence.
- The unauthenticated parent `our-brand` contact endpoint has a nonce but no
  evidenced rate limiting, CAPTCHA/spam control, required-field validation, or
  handling of `wp_mail()` failure.
- `our-brand` map/embed fields are saved with `wp_kses_post`; whether required
  iframe markup survives must be tested against live allowed tags.
- Parent `our-brand` and `team-member` schema save handlers depend on post types
  registered elsewhere and lack captured data exports for recovery.
- No operational cache purge mechanism is captured for parent Promotion-card
  transients.
- No monitoring distinguishes an empty Campaign from child API failure.
- Template/display-condition configuration is outside both Elementor exports.
- Source and template assets depend on external Google Fonts/Material Symbols;
  outage, consent, or CSP behavior is not centrally monitored in evidence.
- Empty placeholder folders may imply planned architecture that is not deployed;
  they must not be treated as implemented components.

Core risks already captured include sequential remote timeouts, duplicate card
IDs, logo fallback persistence, public API exposure, API/local expiry divergence,
client-side inactive-page hiding, non-enforced `site_visibility`, media-ID
portability, and the ambiguous PJB GCTP Rezdy account.

## 7. Missing Troubleshooting Paths

- Snippet activation/order/version verification and rollback procedure.
- Elementor template import, display-condition verification, and safe rollback.
- Exact operational procedure for locating/clearing Campaign transients.
- Adding or renaming a child source across source registry, aliases, colours,
  logos, Elementor behavior, and child deployment.
- WordPress WXR import plus attachment remapping/verification checklist.
- Parent `our-brand` and `team-member` recovery, relationship, and missing-CPT
  registration diagnosis.
- Parent brand contact-form delivery/spam/failure diagnosis.
- Map/embed sanitization diagnosis.
- Cross-child parity check to prove that another brand runs the same core snippet
  and template versions as PJB.
- A concise “first five checks” incident index linking local-page, API, and parent
  Campaign symptoms to existing detailed documents.

## 8. Missing or Broken Cross-Links

- No documentation index links the architecture overview to every component,
  API, data-flow, and future audit/runbook document.
- The architecture overview does not yet link directly to the completed parent and
  child system documents.
- Tours Group `our-brand` enrichment docs do not link to future full `our-brand`
  documentation because it does not exist.
- No missing relative target was confirmed in the existing component/API/data-flow
  link graph. Paths containing balanced parentheses require a CommonMark-capable
  parser and may confuse simplistic link-checking expressions, but are valid
  CommonMark destinations.
- No document links to the agent/contributor instructions as a maintenance entry
  point.

## 9. WordPress Export Evidence: Confirmations and Tensions

### Confirmed

- Parent Campaign codes `TAG-SCHOOLIES` and `TAG-GCTP` exactly match PJB Promotion
  Product Codes, confirming the cross-system join key.
- Parent `_tg_campaign_sources` is empty on both captured records, confirming the
  code path that treats empty as all configured child sites.
- Parent Elementor preview ID `12343` is the exported Schoolies Campaign.
- Both PJB records are WordPress-published and Promotion-status `live`.
- Schoolies has a finite display window; GCTP has none, validating both dated and
  open-ended API eligibility cases.
- PJB `site_visibility` contains PJB only, while the API code ignores that field;
  the export reinforces that the field cannot be assumed to control Tours Group.
- The PJB export contains the Schoolies logo attachment but not most other media
  IDs; both parent and child exports are incomplete media backups.

### Tensions requiring live verification

- The PJB GCTP record identifies Paradise Jet Boating as operator/brand but stores
  Rezdy account `paradisewaterbikes`.
- Parent source-logo IDs have no attachment items in the parent WXR.
- Neither WXR contains Elementor Theme Builder display conditions.
- No `our-brand`/`team-member` records exist in the supplied exports, so Campaign
  enrichment and parent brand pages cannot be reconstructed from current data.
- No exports from other children exist, so PJB architecture parity is asserted by
  project context but not independently evidenced in this repository.

## 10. Unclear Purpose or Ownership

| Source/location | Uncertainty |
| --- | --- |
| `04-Tours-Group/02-Campaign-API` | Empty; name suggests parent API, but no public parent Campaign route exists in evidence |
| `04-Tours-Group/08-Remote-Promotion-API/*` | Empty planned decomposition; relationship to embedded CPT fetcher is undocumented |
| `04-Tours-Group/00-Brand-Assets(shared)` | Ownership is Tours Group; “shared” scope within the parent system needs naming explanation, not restructuring |
| `our-brand` and `team-member` schema files | Clearly parent-side schemas, but registration source and deployment ownership are missing |
| `05-Brand-Sites/05A-shared` | Shared child architecture is plausible; per-site deployed versions are absent |
| `ride_enqueue_rezdy_js()` | Optional helper purpose is inferable, implementation and owner are absent |
| Parent/PJB placeholder CSS, JS, API, screenshot, documentation folders | Planned/intended purpose only; no evidence of implemented contents |

## Recommended Next Documentation Phase

Document the **Tours Group `our-brand` and `team-member` subsystem** next, because
it is the largest body of real source not yet covered and already enriches the
Campaign UI.

The phase should begin by resolving the evidence boundary—not assuming missing CPT
registration—and then document:

1. the two schema/save files and their missing registration dependency;
2. the `our-brand` → `team-member` relationship;
3. each parent brand shortcode and its actual field consumers;
4. contact-form submission/mail/security behavior;
5. parent brand design-system usage;
6. missing WXR/Elementor evidence and recovery implications.

Before or during that phase, add a central documentation index and verify source
links with a CommonMark-capable checker. Do not pursue the optional Rezdy helper
unless new evidence establishes it as core.

No next-phase component documentation was created during this audit.
