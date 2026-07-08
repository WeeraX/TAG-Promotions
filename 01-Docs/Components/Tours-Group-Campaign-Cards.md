# Tours Group Campaign Cards Module

## Component Summary

| Item | Value |
| --- | --- |
| System | Tours Group parent site |
| Shortcode | `[tg_campaign_cards]` |
| Source | [`tag__parent-campaigns-section-module---cards.php`](../../04-Tours-Group/03-Campaign-Modules/tag__parent-campaigns-section-module---cards.php) |
| Primary record | `tg_campaign` |
| Remote input | Child Promotion card arrays |

The cards module is the principal display of child-owned Promotions on a Tours
Group Campaign page. It fetches matching cards through Campaign CPT helpers,
enriches their brand presentation using parent-site data, and links visitors to
the Promotion permalink on the owning child site.

The file removes any existing `tg_campaign_cards` shortcode before registering
its version, so active snippet order matters if the shortcode is defined twice.

## Relationship to the Campaign CPT

The module requires `tg_campaign_remote_sources()`,
`tg_campaign_get_selected_sources()`, and `tg_campaign_fetch_cards()`. If any is
missing, the shortcode returns no output.

On a singular Campaign page, it uses the current post unless an `id` attribute is
provided. It reads:

| Campaign value | Purpose |
| --- | --- |
| `_tg_campaign_code` | API lookup key and generated anchor IDs |
| `_tg_campaign_sources` | Child sites to query; empty means all |
| `_tg_campaign_source_logos` | First-choice brand logo attachment map |
| `tg_campaign_remembered_source_logos` option | Logo fallback shared across Campaigns |

Unlike the hero, an explicit `id` is converted to an integer but is not validated
as a `tg_campaign`. An unrelated post ID will normally have no Campaign metadata
and selected-source resolution will fall back to all sources.

No Campaign label, heading, intro, hero pill, editor content, excerpt, or featured
image is used by the cards section.

## Shortcode Interface

```text
[tg_campaign_cards]
[tg_campaign_cards id="123"]
[tg_campaign_cards code="TAG-SCHOOLIES"]
```

| Attribute | Default | Purpose |
| --- | --- | --- |
| `id` | Empty | Campaign post used for code, sources, and logos |
| `code` | Empty | Explicit API Campaign code |
| `section_label` | `Current Offers` | Section label |
| `section_heading` | `Choose Your Experience` | Section heading |
| `section_intro` | Default explanatory sentence | Section introduction |
| `button_text` | `View Promotion` | Card action and accessible-link prefix |

The section label, heading, and introduction are shortcode configuration, not
Campaign CPT fields. The captured Elementor template uses all defaults.

## Remote Data Flow

The module calls the CPT fetch helper for each selected source, then adds source
key, URL, and label. With no cards across all sources, it returns an empty string.
That empty output is what allows the later empty-notice shortcode to occupy the
page instead.

Cards are sorted by priority, then preferred source order, then title—the same
algorithm used by the hero. Empty or zero priority is treated as `999`.

### Remote fields consumed

| Card field | Display use |
| --- | --- |
| `brand` | Brand-profile matching and title fallback |
| `intro` | Card summary, stripped and trimmed to 24 words |
| `image` | Card background image |
| `url` | Link to the child Promotion |
| `offerLabel`, `offer_label`, or `label` | Offer pill |
| `priceDisplay`, `price_display`, `price`, or `offer` | Price/offer line |
| `priority` | Cross-source ordering |
| optional logo aliases | Brand logo fallback if a child API supplies one |

The current module does not display remote `headline`, `title`, `promoCode`,
`products`, `promotionProductCode`, or child post `id`. The card’s main heading is
the resolved brand title, not the Promotion title/headline.

## Brand Enrichment

The cards module independently implements the same source aliases and brand-post
matching strategy as the hero. It can obtain:

- logo from Campaign source logos, remembered logos, remote logo aliases, or a
  matched `our-brand` post;
- fallback background image from `hero_image`, `brand_hero_image`, `brand_image`,
  `featured_image`, or the brand post’s featured image;
- accent colours from source mappings or
  `tg_brand_other_brands_get_accent_colour()`.

It optionally prints the shared design system through
`tg_brand_modules_enqueue_design_system()`. The static guard in that helper is
intended to print it only once even though multiple modules call it.

## Output and Hero Coupling

Every card is a full-card link that opens the child URL in a new tab. Its ID is:

```text
tgCampaignCard-{sanitized Campaign code}-{source key}
```

The hero uses this exact pattern for its brand-tile links. Because the ID omits
the remote Promotion ID, multiple Promotions returned by one source receive
duplicate HTML IDs. The browser will generally target the first matching card,
but duplicate IDs are invalid markup and make the destination ambiguous.

If a remote card has no URL, the module uses `#` but still opens it with
`target="_blank"`. The card remains visually actionable even though it does not
lead to a child Promotion.

## Failure States and Troubleshooting

### Cards section is completely absent

- Confirm the shortcode module and Campaign CPT helpers are active.
- Confirm the Campaign code exists or is supplied explicitly.
- Test each selected child API endpoint with the exact code.
- Remember that transport errors, non-200 responses, invalid responses, and
  genuinely empty results all become an empty array in the CPT fetch helper.
- Account for ten-minute empty/failure caching and one-hour success caching.

The absence of cards is expected to activate the empty-notice module in the full
Elementor template.

### Cards appear in an unexpected order

Inspect every child card’s `priority`. Source preference only resolves equal
priorities. A priority of `0` is treated as missing by the parent sorter.

### Card shows the wrong brand identity

Inspect the remote `brand`, source key, Campaign/remembered logo IDs, and the
published `our-brand` records. Matching is based on hardcoded aliases plus fuzzy
title/slug scoring and can select a parent brand record even though the Promotion
content originates remotely.

### Card image or logo is missing

Verify the remote image URL first, then the matched `our-brand` media fields and
attachment IDs. For logos, also check the Campaign and remembered logo maps. The
reference PJB response supplies an image but no logo field.

### Hero brand link reaches the wrong card

Check whether one child source returned multiple Promotions. All cards from that
source share the same generated ID; this is an implementation limitation visible
in the current source.

### Card opens a blank/current fragment tab

The child response likely has an empty `url`. The module substitutes `#` and does
not disable the link. Verify the child Promotion permalink and API payload.

## Related Documentation

- [Tours Group Campaign CPT](Tours-Group-Campaign-CPT.md)
- [Tours Group Campaign Hero](Tours-Group-Campaign-Hero.md)
- [Tours Group Campaign Empty Notice](Tours-Group-Campaign-Empty-Notice.md)
- [Tours Group Campaign Elementor Template](Tours-Group-Campaign-Elementor-Template.md)
- [Tours Group Campaign Design-System Dependency](Tours-Group-Campaign-Design-System-Dependency.md)
- [Tours Group Campaign `our-brand` Enrichment](Tours-Group-Campaign-Our-Brand-Enrichment.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
