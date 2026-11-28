---
title: Upgrading from 2.x
intro: Update a Kirby SEO 2.x site for Kirby SEO 3.0
---

Kirby SEO 3.0 requires Kirby 6 and PHP 8.3 or later. Follow [Kirby's upgrade guide](https://getkirby.com/docs/guide/updates/update-to-v6) for the Kirby update. Kirby SEO 2.x does not run on Kirby 6, and Kirby SEO 3.0 does not run on Kirby 5. Update both at the same time.

Your content, your options and the `seo/page` and `seo/site` tab blueprints continue to work without changes.

## Move SEO sections to fields

Kirby 6 replaces sections with fields. Kirby converts its own sections automatically, but not the sections of plugins. If one of your blueprints uses a section of Kirby SEO, the Panel shows an "Invalid section type" error in its place.

These section types are fields now:

- `heading-structure`
- `seo-preview`
- `seo-search-console`

Move them from `sections` to `fields`, and rename `headline` to `label`:

```yaml
# 2.x
columns:
  - width: 1/3
    sections:
      headingStructure:
        type: heading-structure
        headline: Headings

# 3.0
columns:
  - width: 1/3
    fields:
      headingStructure:
        type: heading-structure
        label: Headings
```

If the column has other sections, convert them to fields too. See [Sections become fields](https://getkirby.com/docs/guide/updates/update-to-v6/site-developers#blueprints__sections-become-fields) in Kirby's upgrade guide.
