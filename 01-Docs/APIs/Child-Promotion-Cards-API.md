# Child Promotion Cards API

## Scope and Evidence

This is the public API contract consumed by the Tours Group Campaign system. The
implementation evidence is the Paradise Jet Boating reference child site:

- [`tag__child-campaign-api.php`](../../05-Brand-Sites/Paradise-Jet-Boating/02-Promotion-API/tag__child-campaign-api.php)
- [`tag__child-cpt---promotion-hub.php`](../../05-Brand-Sites/Paradise-Jet-Boating/01-Promotion-CPT/tag__child-cpt---promotion-hub.php)

PJB represents the shared child Promotion architecture. Its live Promotion
records and content are PJB-owned and must not be assumed identical on other
child sites.

For the complete child metadata model and lifecycle differences between local
display and API eligibility, see [PJB Promotion CPT](../Components/PJB-Promotion-CPT.md).

## Endpoint Contract

```http
GET /wp-json/tag-promos/v1/cards/{campaign-code}
```

The route namespace is `tag-promos/v1`; the code path accepts letters, numbers,
underscore, and hyphen. It is public through `permission_callback =>
__return_true` and has no authentication requirement in the captured source.

Tours Group builds this path from each configured child base URL and the parent
Campaign’s `_tg_campaign_code`.

## Selection Rules

The child API queries up to 50 published `tag_promotion` posts where
`_tag_promo_promotion_product_code` equals the requested code. Every match must
also pass all active checks:

- post type is `tag_promotion`;
- WordPress status is `publish`;
- `_tag_promo_status` is exactly `live`;
- current child-site date is not before `_tag_promo_display_start_date`;
- current child-site date is not after `_tag_promo_display_end_date`.

Empty start/end dates impose no boundary. Date comparison uses the child
WordPress site’s `current_time('Y-m-d')`, so child timezone configuration affects
the day on which a Promotion enters or leaves the response.

The child CPT sanitizes the Promotion Product Code as text but does not uppercase
it. Tours Group uppercases codes saved through its Campaign admin, so operational
consistency still depends on editors entering the matching child code.

## Response

```json
{
  "campaignCode": "TAG-SCHOOLIES",
  "count": 1,
  "cards": []
}
```

Each card maps child Promotion data as follows:

| API field | Child source |
| --- | --- |
| `id` | Child Promotion post ID |
| `promotionProductCode` | Requested route code |
| `title` | Promotion post title |
| `brand` | `_tag_promo_operator` |
| `headline` | `_tag_promo_campaign_headline` |
| `intro` | `_tag_promo_campaign_intro` |
| `offerLabel` | `_tag_promo_offer_label` |
| `offer` | `_tag_promo_price_display` |
| `promoCode` | `_tag_promo_promo_code` |
| `products` | Non-empty lines from `_tag_promo_products_included` |
| `image` | Card image, hero image, then featured image |
| `url` | Child Promotion permalink |
| `priority` | Absolute integer from `_tag_promo_display_priority` |

Cards are sorted by priority, treating zero/empty as `999`, then title. Tours
Group combines results from multiple sites and sorts them again.

The reference response does not include a brand-logo field, although parent hero
and cards modules check several optional logo aliases. Parent Campaign logos and
`our-brand` enrichment are the evidenced logo sources for PJB’s current contract.

## Tours Group Consumers

`tg_campaign_fetch_cards()` is the parent transport/cache boundary. Campaign
hero, cards, and empty notice all consume its returned `cards` array. Elementor
does not call the API directly.

The parent accepts only HTTP 200 with decodable JSON containing a non-empty array
at `cards`; otherwise it returns/caches an empty result. A valid response with
`cards: []` and a broken response therefore become the same module state.

## Diagnostic Path

### Parent Campaign shows no cards

Request every selected child endpoint directly with the exact parent Campaign
code. Check:

1. HTTP status is 200.
2. JSON contains a top-level `cards` array.
3. The child Promotion is published and `_tag_promo_status` is `live`.
4. Display dates include today in the child site timezone.
5. `_tag_promo_promotion_product_code` matches the requested code.
6. The result is not beyond the 50-post query limit.
7. Parent failure/empty cache has expired or been cleared externally.

### API returns 200 with zero cards

This is a valid API response. Inspect eligibility fields on the child record. The
API does not include excluded-record reasons, debugging metadata, or partial
errors.

### Image is absent

Verify `_tag_promo_card_image`, then `_tag_promo_hero_image`, then the child post
featured image and attachment files. Invalid/missing attachments fall through in
that order.

### Promotion activates/expires on the wrong day

Check the child WordPress timezone and stored `YYYY-MM-DD` display dates. The API
does not use the parent site’s clock.

### Large Campaign misses child Promotions

The query is capped at 50 posts and does not paginate. The repository does not
define expected behavior for more than 50 matching published Promotions.

## Missing Evidence and Boundaries

- Only PJB’s child implementation is captured; deployment equality on every child
  site must be verified.
- No schema version header, automated contract test, monitoring, rate limit, or
  API error logging is evidenced.
- The route is public and exposes the fields above by design; no authorization or
  audience restriction is present in the source.
- PJB’s captured WXR confirms two Promotion records and their own content only. It
  is not a canonical dataset for other children.

## Related Documentation

- [PJB Promotion CPT](../Components/PJB-Promotion-CPT.md)
- [PJB Promotion Landing Page](../Components/PJB-Promotion-Landing-Page.md)
- [PJB Promotion Design-System Dependency](../Components/PJB-Promotion-Design-System-Dependency.md)
- [Child Promotion Lifecycle: Local and Tours Group Paths](../Data-Flows/Child-Promotion-Local-and-Campaign-Flow.md)
- [Tours Group Campaign CPT](../Components/Tours-Group-Campaign-CPT.md)
- [Tours Group Campaign Hero](../Components/Tours-Group-Campaign-Hero.md)
- [Tours Group Campaign Cards](../Components/Tours-Group-Campaign-Cards.md)
- [Tours Group Campaign Empty Notice](../Components/Tours-Group-Campaign-Empty-Notice.md)
