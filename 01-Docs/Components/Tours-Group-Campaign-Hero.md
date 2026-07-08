# Tours Group Campaign Hero Module

## Component Summary

| Item | Value |
| --- | --- |
| System | Tours Group parent site |
| Shortcode | `[tg_campaign_hero]` |
| Source | [`tag__parent-campaigns-section-module---hero.php`](../../04-Tours-Group/03-Campaign-Modules/tag__parent-campaigns-section-module---hero.php) |
| Primary record | `tg_campaign` |
| Remote input | Aggregated child Promotion cards |

The Campaign hero is the first visual section of a Campaign page. It combines
parent-owned Campaign copy with child-owned Promotion data to build a rotating
brand-image hero, offer summary, promo-code display, and links to matching cards
lower on the page.

The file removes any existing `tg_campaign_hero` shortcode before registering its
implementation. Snippet activation order therefore matters if another active
snippet uses the same shortcode name.

## Why It Exists

The parent Campaign needs stable page-level messaging while still reflecting the
brands and offers currently returned by child sites. The hero keeps the Campaign
heading and introduction under Tours Group control, but derives participating
brand panels, imagery, offer labels, and promo codes from live card responses.

## Relationship to the Campaign CPT

The module will not render unless these Campaign CPT functions exist:

- `tg_campaign_remote_sources()`;
- `tg_campaign_get_selected_sources()`;
- `tg_campaign_fetch_cards()`.

It resolves a Campaign record in this order:

1. A valid `id` attribute whose post type is `tg_campaign`.
2. The current post on a singular `tg_campaign` request.
3. The first Campaign with an exact `_tg_campaign_code` match, including
   unpublished statuses.

If it cannot obtain a Campaign code from the shortcode or resolved record, it
returns no HTML.

### Campaign fields consumed

| Field | Use in the hero | Fallback chain |
| --- | --- | --- |
| `_tg_campaign_code` | Selects child Promotion cards and forms card anchor IDs | Explicit `code` attribute takes precedence |
| `_tg_campaign_sources` | Limits child sites queried | Empty means all configured sites |
| `_tg_campaign_source_logos` | First source for brand logos | Remembered global logo, remote logo, then `our-brand` logo |
| `_tg_campaign_label` | Label above the main heading | First card offer label, then `Current Promotion` |
| `_tg_campaign_heading` | Main `h1` | First card headline, first card title, then Campaign post title |
| `_tg_campaign_intro` | Main introduction | First card intro; otherwise omitted |
| `_tg_campaign_hero_pill_text` | Offer/pill override in the right card | First card offer label, then Campaign label |
| Featured image | Last-resort hero background | Used only when no first-card image exists |

The shortcode does not read the Campaign editor content or excerpt.

## Shortcode Interface

```text
[tg_campaign_hero]
[tg_campaign_hero id="123"]
[tg_campaign_hero code="TAG-SCHOOLIES"]
```

| Attribute | Default | Purpose |
| --- | --- | --- |
| `id` | Empty | Explicit Campaign post ID |
| `code` | Empty | Explicit Campaign code; normalized to uppercase |
| `button_text` | `View Promotions` | Main scroll-link label |
| `target` | `#tgCampaignCardsSection` | Fragment target for the main action |
| `icon` | `celebration` | Material Icon text in the offer panel |

The Elementor Campaign template calls the shortcode without attributes, so its
normal live context is the current singular `tg_campaign` post.

## Where Remote Promotion Data Enters

The module asks the CPT fetch helper for cards from every selected child source.
It adds `sourceKey`, `sourceSite`, and `sourceLabel`, then sorts all cards by:

1. numeric `priority`, with empty/zero treated as `999`;
2. preferred source order: Paradise Jet Boating, Paradise Waterbikes, Aquaduck;
3. title alphabetically.

The first sorted card influences fallback heading, intro, offer label, hero image,
and the initial visual state. All returned cards contribute promo codes. A promo
code is displayed only when every non-empty returned code reduces to one unique
uppercase value. If multiple codes exist, no promo code is shown.

Cards are grouped into one hero brand profile per `sourceKey`. The first card from
a source establishes its profile; a later card can fill a missing profile image.

## Brand Profile Dependencies

For each source, the hero attempts to resolve presentation data in layers:

- title from remote `brand`, then a matched Tours Group `our-brand` post, then the
  configured source label;
- logo from Campaign source-logo metadata/remembered option, a remote logo field,
  or `brand_logo_light`/`brand_logo` on a matched `our-brand` post;
- image from the remote card, then `hero_image` on `our-brand`, then the shared
  fallback hero image;
- colours from hardcoded source-to-design-token mappings, optionally overridden
  by `tg_brand_other_brands_get_accent_colour()`.

Brand-post matching loads all published `our-brand` posts and scores normalized
titles/slugs against a hardcoded alias list. This dependency is optional: the hero
can render without a matched brand post, but its logo, title, image, or colours may
fall back.

The reference child API does not currently emit any of the logo field aliases the
hero checks. Campaign source logos and `our-brand` records are therefore the
verified local logo paths for that response shape.

## Output and Relationship to Cards

The module outputs:

- a rotating background slide for each resolved brand profile;
- Campaign label, heading, and introduction;
- a scroll action;
- an offer or single shared promo code;
- one linked brand tile per source;
- the anchor `<span id="tgCampaignCardsSection">` after the hero.

Each brand tile targets:

```text
#tgCampaignCard-{sanitized Campaign code}-{source key}
```

The cards module must generate the corresponding ID. This is a direct runtime
coupling between the two modules.

Inline JavaScript rotates slides every 5.2 seconds and updates accent variables.
Without JavaScript, the first slide remains visible and the content still exists.

The module optionally calls `tg_brand_modules_enqueue_design_system()`. Its CSS
relies extensively on the shared `--tg-*` variables and Elementor global tokens.

## Failure States and Troubleshooting

### The entire hero is absent

- Confirm this module snippet is active and wins any shortcode-name collision.
- Confirm all three required Campaign CPT helper functions exist.
- Confirm the current/explicit post resolves to `tg_campaign`.
- Confirm `_tg_campaign_code` or `code` is non-empty.

### Hero text is unexpected

Inspect the fallback order, not just the Campaign post. Empty Campaign label,
heading, or intro fields allow the first sorted remote card to supply content.
Changing child priority can therefore change which fallback copy is selected.

### Wrong brand appears first

Check the child `priority` value first. Source preference is only a tie-breaker.
Because the code uses `!empty()`, priority `0` behaves as unspecified (`999`).

### Promo code is missing

The hero intentionally suppresses promo-code output when the returned cards have
more than one unique code. Inspect all selected-source responses, not only the
first card. When one promo code is shown, the offer-label pill is not separately
rendered.

### Brand logo, image, or colour is wrong

Check Campaign-specific/remembered logos, remote card fields, `our-brand` alias
matching and media, then hardcoded source colour mappings in that order. A loose
alias match can select an unexpected `our-brand` record.

### Brand tile does not reach the expected card

Confirm the cards module rendered and used the same Campaign code and source key.
If a source returns multiple cards, the cards module generates the same HTML ID
for each card from that source. Duplicate IDs make the exact scroll destination
ambiguous; this is current source behaviour.

### Empty Campaign briefly shows the hero

The hero can render from Campaign metadata even when no remote cards exist. The
empty-notice module later hides other Elementor sections with JavaScript. A brief
hero appearance before that script runs is possible; with JavaScript disabled,
the hero is not hidden.

## Related Documentation

- [Tours Group Campaign CPT](Tours-Group-Campaign-CPT.md)
- [Tours Group Campaign Cards](Tours-Group-Campaign-Cards.md)
- [Tours Group Campaign Empty Notice](Tours-Group-Campaign-Empty-Notice.md)
- [Tours Group Campaign Elementor Template](Tours-Group-Campaign-Elementor-Template.md)
- [Tours Group Campaign Design-System Dependency](Tours-Group-Campaign-Design-System-Dependency.md)
- [Tours Group Campaign `our-brand` Enrichment](Tours-Group-Campaign-Our-Brand-Enrichment.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
