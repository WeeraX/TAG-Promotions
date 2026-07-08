# Tours Group Campaign Elementor Template

## Component Summary

| Item | Value |
| --- | --- |
| Export title | TAG - Campaign Template |
| Elementor type | `single-post` |
| Preview type | `single/tg_campaign` |
| Preview post | `12343` |
| Export version | `0.4` |
| Source | [`tag__parent-promotion__elementor-single-post-template.json`](../../04-Tours-Group/04-Elementor/single-templates/tag__parent-promotion__elementor-single-post-template.json) |

The Elementor Campaign template assembles the public Tours Group Campaign page.
It does not reproduce Campaign logic inside Elementor. Instead, three shortcode
widgets bridge the template to PHP modules that resolve the current Campaign and
retrieve remote child Promotion data.

Despite `promotion` in the export filename, the JSON title, preview type, and
shortcodes identify it as the parent `tg_campaign` template.

## Why It Exists

The template supplies page composition and Elementor-owned presentation around
the PHP sections. Campaign data remains in the CPT, remote Promotion data remains
behind the child APIs, and rendering logic remains in the three shortcode modules.
This allows one Theme Builder template to serve every Campaign record.

## Assembly Order

```text
Single tg_campaign request
        |
        v
Elementor: HeroWrapper
  [tg_campaign_hero]
        |
        v
Elementor: BrandWrapper (#currentOffers)
  [tg_campaign_cards]
        |
        v
Elementor: PromotionNotifications (.tgCampaignNotification)
  [tg_campaign_empty_notice]
```

All containers are full width with zero Elementor padding. The PHP modules supply
their own internal layout and inline styles.

### HeroWrapper

- Contains only `[tg_campaign_hero]`.
- Uses a bottom curve shape divider.
- Uses Elementor global accent colour for the divider.
- The hero shortcode itself outputs `#tgCampaignCardsSection`, its default main
  action destination.

### BrandWrapper

- Contains only `[tg_campaign_cards]`.
- Has Elementor CSS ID `currentOffers`.
- The hero does not use `#currentOffers` by default; it targets the anchor emitted
  by the hero immediately before this wrapper.

### PromotionNotifications

- Contains only `[tg_campaign_empty_notice]`.
- Has CSS class `tgCampaignNotification`, used by the notice JavaScript.
- Adds a wave shape divider, gradient/global colours, and a repeating background
  overlay.
- Adds widget custom CSS forcing `h2` and `p` text white.

The overlay references live media URL
`https://toursgroup.com.au/wp-content/uploads/2026/05/background-pattern-7.jpeg`
and attachment ID `8050`. The JSON is therefore not fully site-independent.

## Data and Control Flow

1. Elementor renders each shortcode in template order.
2. The hero resolves the current `tg_campaign`, asks CPT helpers for selected
   sources, and retrieves cards from child Promotion APIs.
3. The cards module repeats the same logical lookup, normally receiving transient
   cache hits, and renders one link per returned Promotion card.
4. The notice repeats the lookup. It returns no HTML if any cards exist.
5. If no cards exist, the notice renders and its JavaScript hides the hero, cards
   wrapper, and other recognized Elementor/Divi elements in its page root.

Remote child data therefore enters through PHP shortcode execution, not through
Elementor dynamic tags or an Elementor API widget.

## Campaign CPT and Meta Relationship

The template contains no hardcoded Campaign code or post ID in its shortcode
widgets. Each module relies on the current singular `tg_campaign` context.

Across the assembled page:

| Campaign data | Hero | Cards | Empty notice |
| --- | --- | --- | --- |
| `_tg_campaign_code` | Yes | Yes | Yes |
| `_tg_campaign_sources` | Yes | Yes | Yes |
| `_tg_campaign_source_logos` | Yes | Yes | No |
| `_tg_campaign_label` | Yes | No | No |
| `_tg_campaign_heading` | Yes | No | No |
| `_tg_campaign_intro` | Yes | No | No |
| `_tg_campaign_hero_pill_text` | Yes | No | No |
| Campaign featured image | Hero fallback | No | No |

The template does not include a Post Content widget. The captured Campaign WXR
records also have empty editor content. The CPT’s separate `the_content` fallback
renderer is therefore not evidenced as part of this template composition.

## Runtime Dependencies

For the assembled page to work as captured, the live site needs:

- the `tg_campaign` CPT and its source/fetch helpers;
- all three Campaign shortcode modules;
- the imported and correctly assigned Elementor Theme Builder template;
- child Promotion API endpoints reachable from Tours Group;
- shared design-system output and its Elementor global tokens for intended styling;
- Material Icons or an equivalent setup for icon text used by modules;
- JavaScript for hero rotation and notice-only page hiding.

The modules can render fallback content without an `our-brand` match, but parent
brand records and helpers enrich logos, images, names, and colours.

## Failure States and Troubleshooting

### Campaign URL uses the theme’s default single layout

Check that this JSON was imported as a Theme Builder single-post template and that
its display condition targets `tg_campaign`. Display conditions are not included
in the captured JSON, so they must be verified in live Elementor configuration.

### Raw shortcode text or empty containers appear

Confirm the corresponding PHP module is active and that no later snippet removed
or replaced its shortcode. Then verify Campaign CPT helpers are loaded.

### All three sections appear but styles are broken

Confirm the shared design-system function is available and inspect Elementor
global colour/typography variables. The modules print substantial local CSS, but
they rely on shared classes and variables for the intended result.

### Notification background is missing after migration

The template stores both a live-site URL and attachment ID for the overlay image.
Verify the media item exists on the target site and update the Elementor overlay
selection. An ID from the source site is not safely portable by itself.

### Empty notice appears for API failures

This is current expected control flow: all remote failures collapse to an empty
card array. Use the endpoint/cache troubleshooting path in the Campaign CPT and
empty-notice documents before concluding that the campaign legitimately has no
active Promotions.

### Empty notice does not hide the other wrappers

Inspect JavaScript and confirm the wrapper retains class
`tgCampaignNotification`. The notice’s hide/show behavior is coupled to that
class and the live Elementor DOM structure.

### Hero links do not align with cards

The template order is correct, but the PHP modules must receive the same Campaign
context/code. Multiple Promotions from one child source create duplicate card IDs
because IDs are source-based rather than Promotion-based.

## Uncertainties and Missing Evidence

- Elementor Theme Builder display conditions are not present in the JSON.
- The export does not establish the Elementor/Elementor Pro version required by
  the live template or whether widget custom CSS requires a particular edition.
- Header, footer, and theme layout are outside this export.
- The exact live interaction between Elementor rendering and the CPT’s
  `the_content` filter is not demonstrated by repository evidence.

## Related Documentation

- [TAG Promotions System Architecture](../Architecture/01-System-Overview.md)
- [Tours Group Campaign CPT](Tours-Group-Campaign-CPT.md)
- [Tours Group Campaign Hero](Tours-Group-Campaign-Hero.md)
- [Tours Group Campaign Cards](Tours-Group-Campaign-Cards.md)
- [Tours Group Campaign Empty Notice](Tours-Group-Campaign-Empty-Notice.md)
- [Tours Group Campaign Design-System Dependency](Tours-Group-Campaign-Design-System-Dependency.md)
- [Tours Group Campaign `our-brand` Enrichment](Tours-Group-Campaign-Our-Brand-Enrichment.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
