# Tax Q&A Post CTA

For: Nahuel (development) · From: Saneesha Sahni, Marketing
Asana task: Add CTA to Tax Q and A posts

**Live prototype:** desktop https://saneeshas-mktg.github.io/qa-post-cta-preview-1nyc/ · mobile https://saneeshas-mktg.github.io/qa-post-cta-preview-1nyc/mobile.html

Both prototype pages carry a noindex tag and a robots.txt, so search engines skip it. The URL itself is public, though: anyone with the link can open it, so please don't post it anywhere.

A call-to-action card that appears after the answer on every Tax Q&A post (post type `tax_qa`). There are two design options below, both built with the site's Lora and DM Sans type and forest green palette.

## Preview

Two design options. Both are built in; the final pick will be confirmed before launch.

### Option A: Forest Card

Matches the services page final CTA: forest green card, white Lora headline, green button.

**Desktop**

![Option A desktop](docs/option-a-desktop.png)

**Mobile**

<img src="docs/option-a-mobile.png" alt="Option A mobile" width="390">

### Option B: White Card With Forest Lines

White card with a thin forest border and a thicker forest top line, forest Lora headline and a forest button.

**Desktop**

![Option B desktop](docs/option-b-desktop.png)

**Mobile**

<img src="docs/option-b-mobile.png" alt="Option B mobile" width="390">

To click through both, open the live desktop and mobile prototypes linked above.

## Copy

The copy is the same on every Tax Q&A post and can be edited in WP admin under **Tax Q&A > CTA Settings**, with no code change. These are the defaults:

| Element | Copy |
|---|---|
| Headline | Your Situation Has Details a Short Answer Can’t Cover |
| Subline | Share them in a free account, and a dedicated expat tax accountant will review them and handle the filing. |
| Button | Create My Free Account |

## Placement

- On every Tax Q&A post, in the post template (not a block added per post).
- Copy and design option are managed in one place: **Tax Q&A > CTA Settings**.
- Directly after the answer content and before the "Last updated" line.

## Button Behavior

- **Default:** opens the existing Get Started (signup) modal, the same one the landing page background CTA opens.
- **Per-post override:** if the post has a URL in the **CTA Custom Link** field, the button links to that URL instead.

## Design Spec

| Property | Option A: Forest Card | Option B: White Card With Forest Lines |
|---|---|---|
| Card | `#005C40` background, 8px radius | `#FFFFFF` background, 1px `#005C40` border, 4px `#005C40` top line, 8px radius |
| Card padding | 48px 40px (desktop), 40px 24px (mobile) | Same as A |
| Headline | Lora 500, 32px (26px mobile), line height 1.25, `#FFFFFF` | Lora 500, same sizes, `#005C40` |
| Subline | DM Sans 300, 17px, line height 1.6, `#FFFFFF` | DM Sans 400, 17px, line height 1.6, `#3A3A3A` |
| Button | DM Sans 500, 16px, `#17C28E` background, `#001A12` label, 12px 24px padding, 4px radius | DM Sans 500, 16px, `#005C40` background, `#FFFFFF` label, same padding and radius |
| Button hover | `#119D73` background | `#00291C` background |
| Mobile | Button goes full width under 768px | Same as A |

## Files

| File | Purpose |
|---|---|
| `template-parts/qa-post-cta.php` | Markup. Reads the copy and design option from CTA Settings. Include it in the single `tax_qa` template. |
| `inc/qa-post-cta-fields.php` | Adds the **Tax Q&A > CTA Settings** screen (headline, subline, button text, design option, with the default copy as fallback), the per-post CTA Custom Link field, and loads the stylesheet on Tax Q&A posts. |
| `assets/qa-post-cta.css` | Card, headline, subline and button styles for both options (Option B adds the `qa-post-cta--light` class). |
| `index.html` | Desktop prototype: Options A and B at the end of a post (noindex, with a yellow prototype bar). |
| `mobile.html` | Mobile prototype: Options A and B at phone width (noindex, with a yellow prototype bar). |
| `robots.txt` | Keeps the prototype out of search. |
| `assets/fonts/` | Lora and DM Sans, used only by the prototype (the site already loads both). |

## Integration Steps

1. Copy `template-parts/qa-post-cta.php`, `inc/qa-post-cta-fields.php` and `assets/qa-post-cta.css` into the theme.
2. In `functions.php`, add `require get_template_directory() . '/inc/qa-post-cta-fields.php';`
3. Choose the design option and edit the copy in **Tax Q&A > CTA Settings** (Option A by default). The `qa_post_cta_variant` filter can still override the option in code.
4. In the single `tax_qa` template, add `get_template_part( 'template-parts/qa-post-cta' );` after the post content and before the "Last updated" line.
5. Point the modal at the existing Get Started modal. The template uses `#get-started-modal` by default; change it with the `qa_post_cta_modal_target` filter if the modal has a different ID.
6. If the theme already uses ACF for the landing CTA link, an ACF URL field named `_qa_cta_custom_url` can replace the meta box in `inc/qa-post-cta-fields.php`.
7. Remove the noindex tag and the yellow prototype bar if any of the prototype markup is reused. Both are on the GitHub prototype on purpose.
