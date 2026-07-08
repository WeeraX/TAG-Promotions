# Tours Group Campaign `our-brand` Enrichment

## Scope

This document covers only how the Campaign hero and cards use parent-site
`our-brand` records. It does not document the full `our-brand` feature set.

| Item | Value |
| --- | --- |
| WordPress post type queried | `our-brand` |
| Campaign consumers | Hero and cards modules |
| Role | Optional presentation enrichment |
| Schema source | [`tag__parent-our-brand-schema-cpt.php`](../../04-Tours-Group/00-Brand-Assets(shared)/01-CPT/tag__parent-our-brand-schema-cpt.php) |
| Colour helper sources | [`brand hero module`](../../04-Tours-Group/00-Brand-Assets(shared)/03-Modules/tag__parent-webiste-section-module---hero.php), [`other brands module`](../../04-Tours-Group/00-Brand-Assets(shared)/03-Modules/tag__parent-webiste-section-module---other-brands.php) |

## Why Campaign Uses It

Child Promotion APIs provide the offer content and a brand name, image, and URL.
Campaign hero/cards can render from that data plus Campaign source configuration.
They optionally match the remote source/brand to a local Tours Group `our-brand`
record to improve:

- the display brand title;
- brand logo fallback;
- hero/card image fallback;
- brand accent and text colours.

This enrichment does not determine which Promotions are selected and does not
change the child Promotion URL, code, status, or offer content.

## Hard Dependency Versus Optional Enrichment

`our-brand` is **not required** for Campaign API fetching or basic module output.
If there is no matching record:

- brand title falls back to remote `brand` or configured source label;
- logo can still come from Campaign source-logo metadata or a remote logo field;
- hero/card imagery can still come from the remote Promotion card;
- colours fall back to source-key mappings embedded in each Campaign module.

The Campaign modules query `our-brand` directly without first verifying that the
post type exists. WordPress simply returns no matching posts when it is absent.

## Record-Matching Process

Hero and cards each contain their own copy of the matching algorithm:

1. Build hardcoded aliases for the source key.
2. Prepend the remote card’s `brand` value when present.
3. Normalize aliases by lowercasing and removing non-alphanumeric characters.
4. Query every published `our-brand` post, ordered by menu order and title.
5. Normalize each post title and slug.
6. Score exact title, exact slug, partial title/slug, and reverse partial matches.
7. Use the highest-scoring post.

Aliases exist for Aquaduck, Paradise Jet Boating, Southern Cross Tours,
Quack’R’Duck, and Paradise Waterbikes.

There is no cache for this lookup in the Campaign modules. Hero resolves at most
one profile per returned source. Cards resolve a profile for every returned card,
so multiple cards can repeat the full all-brands query.

If two records receive the same best score, the first encountered record remains
selected. Menu order/title query ordering can therefore affect ambiguous matches.

## Fields Used by Campaign

### Fields supported by the captured schema

| `our-brand` value | Hero use | Cards use |
| --- | --- | --- |
| Post title | Overrides profile display title | Overrides profile display title |
| Post slug | Matching and colour inference | Matching and colour inference |
| `brand_logo_light` | Logo fallback | First logo fallback |
| `brand_logo` | Logo fallback | Logo fallback |
| `hero_image` | Image fallback | First image fallback |
| Featured image | Final generic image-helper fallback | Final generic image-helper fallback |

The schema source stores the three media meta fields as WordPress attachment IDs.

### Extra aliases checked by cards

Cards also probe `logo_light`, `logo`, `brand_hero_image`, `brand_image`, and
`featured_image` meta keys before the helper finally tries the post thumbnail.
These keys are not defined in the captured `our-brand` schema file. They may be
legacy/compatibility aliases, but their origin and live population are not
evidenced here.

## Logo and Image Fallback Order

### Hero logo

1. Campaign `_tg_campaign_source_logos` or remembered logo helper.
2. Remote logo aliases, if supplied by a child API.
3. Matched `our-brand.brand_logo_light`.
4. Matched `our-brand.brand_logo`.
5. Matched brand featured image through the generic image helper.

### Hero image

1. Remote card `image` in the brand profile.
2. Matched `our-brand.hero_image`.
3. Matched brand featured image.
4. Shared hero fallback: first card image, then Campaign featured image.

### Cards logo

Campaign/remembered logo, remote logo aliases, then matched local logo aliases and
the brand featured image.

### Cards image

The remote card `image` remains preferred. Only when it is empty does the card use
the locally enriched brand image.

## Accent-Colour Dependency

Campaign modules first assign a source-key colour mapping. If a matched brand post
exists and `tg_brand_other_brands_get_accent_colour()` is active, its returned
`accent` and `text` replace that mapping.

That helper optionally delegates again to `tg_brand_hero_get_accent_colour()`.
This creates activation-dependent results. Most notably:

- the Campaign modules’ direct Aquaduck mapping uses Aquaduck blue;
- the other-brands helper’s own fallback uses Aquaduck blue;
- when the brand-hero helper is active, it returns Aquaduck red and the
  other-brands helper passes that through.

Therefore Aquaduck’s Campaign accent can change depending on whether both parent
brand modules are active. This is verified source behavior, not an assumed design
rule.

Other recognized brand mappings are PJB yellow/black, SCT green/light text,
QRD orange/light text, and a generic blue fallback.

## Diagnostic Findings

### Wrong local brand title/logo/image appears

Inspect the remote `brand` string and source key, then list published `our-brand`
titles/slugs that match their aliases. Loose substring scoring can choose an
unexpected record. Menu order and title determine which equal-scoring record is
encountered first.

### Campaign works but brand enrichment is absent

This is valid fallback behavior. Confirm:

- the `our-brand` post type exists on the live site;
- the expected record is published;
- its title or slug matches a known alias;
- media meta contains valid attachment IDs;
- the attachment records/files still exist.

### Aquaduck colour changes when snippets are toggled

Check availability of both `tg_brand_other_brands_get_accent_colour()` and
`tg_brand_hero_get_accent_colour()`. Their composition can override the Campaign
module’s blue mapping with red.

### Campaign page slows as cards increase

The cards module queries all published `our-brand` records once per card profile
resolution, without a local/static cache. Use query monitoring on the live site to
confirm impact; repository evidence establishes the repeated query pattern but
not production timing.

### Media breaks after migration

These fields contain attachment IDs, which are site-database identifiers. Verify
and reselect local brand media after migration rather than assuming IDs remain
portable.

## Missing Source Evidence

- No `register_post_type('our-brand', ...)` call exists in the repository. The
  captured file adds schema/meta-box/save behavior to a post type registered
  elsewhere, but that registration source is missing.
- There is no `our-brand` WordPress export in the repository, so live record
  titles, slugs, field values, attachment IDs, and publication state cannot be
  verified here.
- The repository does not establish why the extra legacy media keys are checked.
- Hero and cards duplicate matching/profile logic; no shared Campaign enrichment
  service is evidenced.

## Related Documentation

- [Tours Group Campaign Hero](Tours-Group-Campaign-Hero.md)
- [Tours Group Campaign Cards](Tours-Group-Campaign-Cards.md)
- [Tours Group Campaign Design-System Dependency](Tours-Group-Campaign-Design-System-Dependency.md)
- [Tours Group Campaign CPT](Tours-Group-Campaign-CPT.md)

