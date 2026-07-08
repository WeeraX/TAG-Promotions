# Tours Group Campaign Empty-Notice Module

## Component Summary

| Item | Value |
| --- | --- |
| System | Tours Group parent site |
| Shortcode | `[tg_campaign_empty_notice]` |
| Source | [`tag__parent-campaigns-section-module---notification.php`](../../04-Tours-Group/03-Campaign-Modules/tag__parent-campaigns-section-module---notification.php) |
| Render condition | No cards returned for the resolved Campaign |

The empty-notice module is the Campaign page’s no-results state. It runs the same
source selection and card-fetch path as the cards module. It renders nothing when
cards exist; when none exist, it outputs a full-page notice and uses client-side
JavaScript to hide the other Elementor or Divi sections.

This is not an error-specific message. The module cannot distinguish “there are
no active Promotions” from remote API or response failures hidden by the Campaign
CPT fetch helper.

## Why It Exists

The cards shortcode deliberately returns no HTML for an empty dataset. This
module supplies a customer-facing state for that condition and prevents the page
from displaying a Campaign hero without any actionable Promotion cards.

## Relationship to the Campaign CPT

The notice requires the same three CPT helper functions as the hero and cards:

- `tg_campaign_remote_sources()`;
- `tg_campaign_get_selected_sources()`;
- `tg_campaign_fetch_cards()`.

It resolves a Campaign by explicit `id`, the current singular Campaign, or an
exact `_tg_campaign_code` query. Code-based resolution includes published, draft,
pending, scheduled, and private Campaigns.

Only these Campaign values are consumed:

| Value | Purpose |
| --- | --- |
| `_tg_campaign_code` | Selects matching child Promotion cards |
| `_tg_campaign_sources` | Determines child APIs queried; empty means all |

Other Campaign copy and media fields do not control the notice. Its text and URLs
come entirely from shortcode attributes.

## Shortcode Interface

| Attribute | Default role |
| --- | --- |
| `id` | Optional Campaign post ID |
| `code` | Optional Campaign code |
| `home_url` | Return Home link; defaults to `/` |
| `contact_url` | Contact link; defaults to `/contact-us/` |
| `contact_text` | Contact button label |
| `label` | `Coming Soon` pill |
| `heading` | Main no-active-Promotions message |
| `intro` | Explanatory body copy |
| `card_heading` | Secondary card heading |
| `card_text` | Secondary card copy |

The captured Elementor template invokes `[tg_campaign_empty_notice]` without
attributes, so all default customer-facing copy and paths are active there.

The file removes any previous shortcode registration before adding its own.

## Remote Data and Conditional Behaviour

For each selected child source, the module calls `tg_campaign_fetch_cards()` and
combines all returned cards. If at least one card exists, the shortcode returns an
empty string. If the combined array is empty, it renders the notice.

Because hero, cards, and notice are evaluated separately, all three request the
same logical data. Under normal execution, the first request populates the CPT
transient and later calls reuse it. If the cache implementation or keys change,
this repeated-fetch design is an important impact area.

## Page-Hiding JavaScript

When the notice renders, its script:

1. finds the first `.tgCampaignNotification` element;
2. adds `tgCampaignNotificationOnly` to the document root;
3. identifies the containing Elementor or Divi module;
4. searches the nearest page/root container for Elementor and Divi elements;
5. sets unrelated elements to `display: none` and `aria-hidden="true"`;
6. restores the notice module and its ancestor path.

The Elementor template gives its notice wrapper the same
`tgCampaignNotification` class that the PHP section uses. This is an intentional
template/module connection.

The hiding step occurs on `DOMContentLoaded` or immediately if the DOM is already
ready. It is not a server-side layout decision.

## Design Dependencies

The module optionally calls `tg_brand_modules_enqueue_design_system()` and relies
on shared typography, spacing, colour, radius, icon, and button classes/tokens.
It renders a minimum one-viewport-height section with Return Home and Contact Us
actions.

The Elementor wrapper supplies its own gradient, background overlay image, shape
divider, and custom heading/paragraph colour rule. Those details are documented
with the template because they do not originate in this PHP module.

## Failure States and Troubleshooting

### Notice appears even though Promotions should be live

Treat this as an API-path investigation, not proof of an empty campaign:

1. Verify the parent Campaign code and selected sources.
2. Test each exact child cards endpoint.
3. Verify child Promotion publish/live state, display dates, and Campaign/Product
   code.
4. Check for transport, TLS, timeout, HTTP-status, or JSON-shape failures.
5. Account for the CPT’s ten-minute empty/failure transient.

### Notice is absent and the page is empty

- Confirm the empty-notice shortcode module is active.
- Confirm the Elementor template includes the shortcode.
- Confirm a Campaign code can be resolved.
- Confirm all three required CPT helpers exist.

If helper functions or the Campaign code are missing, card retrieval returns an
empty array and the notice can still render after shortcode resolution; however,
if the shortcode itself is missing, Elementor may display its raw/unprocessed
shortcode or no useful content depending on WordPress configuration.

### Hero or cards remain visible with the notice

Confirm JavaScript is enabled and inspect the browser console for earlier script
errors. Check that `.tgCampaignNotification` exists on the rendered notice or its
Elementor wrapper and that the page uses a root/element structure recognized by
the script. The PHP does not hide the other modules by itself.

### Page flashes before changing to the notice

Hero and template markup can render before the notice’s DOM-ready hiding script
runs. This is consistent with the current client-side approach. With JavaScript
disabled, the other rendered sections remain visible alongside the notice.

### Header, footer, or unexpected page elements disappear

The script hides Elementor/Divi elements within the nearest root it resolves. The
exact scope depends on live theme markup. Inspect which ancestor was selected as
`pageRoot`; the repository cannot prove the live DOM boundary.

### Contact or home link is wrong

The default links are hardcoded shortcode defaults, not Campaign metadata. Change
the Elementor shortcode attributes if a Campaign requires different destinations.

## Uncertainty

The repository establishes the JavaScript selection logic but not the complete
live theme DOM. Its exact hiding scope must be verified in the rendered page. No
server-side distinction exists between a legitimate zero-card campaign and an
API failure.

## Related Documentation

- [Tours Group Campaign CPT](Tours-Group-Campaign-CPT.md)
- [Tours Group Campaign Hero](Tours-Group-Campaign-Hero.md)
- [Tours Group Campaign Cards](Tours-Group-Campaign-Cards.md)
- [Tours Group Campaign Elementor Template](Tours-Group-Campaign-Elementor-Template.md)
- [Tours Group Campaign Design-System Dependency](Tours-Group-Campaign-Design-System-Dependency.md)
- [Child Promotion Cards API](../APIs/Child-Promotion-Cards-API.md)
