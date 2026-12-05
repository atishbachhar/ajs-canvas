=== AJS Canvas ===

Contributors: Shuddha Coding
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.8.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Copyright: Copyright (C) 2026 AJS

A clean, superfast, responsive canvas theme that works on its own and pairs with the Visual Page Builder (AJS Builder), with a built-in SEO toolkit.

== Description ==

AJS Canvas is a deliberately minimal WordPress theme. It provides a fast,
accessible shell — header, footer, responsive layout and clean typography — and
works completely on its own with classic content, the block editor, blog posts,
archives and WooCommerce.

It is also the blank canvas for the optional **Visual Page Builder (AJS Builder)**
plugin. When that plugin is active the two connect automatically and every page
can be designed visually; when the plugin is not installed nothing is required
and the theme simply runs as a normal theme. Integration is detected at runtime
and can be disabled entirely with the `ajs_canvas_integrate_builder` filter.

= Superfast by default =

* The theme's own scripts are small, deferred and need no jQuery.
* When WordPress or a plugin loads jQuery, it is loaded with `defer` wherever
  that is safe (turn off with the `ajs_canvas_defer_jquery` filter).
* System font stack by default. Optional web fonts use `display=swap` and,
  like form styles, load without blocking the first paint.
* The block-library CSS is dropped on pages rendered by the builder (the
  builder brings its own).
* CSS custom properties for instant theming.

= One admin page =

Appearance options, SEO and site tools live together on the **AJS Canvas**
admin page, arranged as tabs:

* Theme Options: the same settings as the Customizer, kept in sync both ways.
  This tab also holds design presets and starter designs.
* SEO Report and SEO Settings.
* Custom CSS & JS: CSS is printed in `<head>` and JavaScript before `</body>`.
  Saving requires the `unfiltered_html` capability.
* Robots.txt & Sitemap: a virtual robots.txt (optionally written as a real
  file) and a sitemap at `/sitemap.xml` built on the core WordPress sitemap,
  with a choice of post types, taxonomies and authors. Physical files are only
  overwritten or removed when they carry the theme's marker.

= Header, blog and floating buttons =

* Header: logo size per device, header colours, menu position (left, center or
  right), search and an optional call-to-action button. On tablet and mobile
  the menu and search open in a drop-down panel.
* Blog: reading time, category badge, share buttons, author box, related posts
  and a reading progress bar (Customize → AJS Canvas Options → Blog & Pages).
* Floating buttons: "Back to top" and a WhatsApp chat button
  (Customize → AJS Canvas Options → Floating Buttons).

= Built-in SEO toolkit =

* Editable SEO title, meta description, focus keyword, robots and canonical per page.
* Per-page SEO analysis with weighted checks (title, description, keyword usage,
  headings, content length, images/alt text, links, keyword density).
* Analysis understands **AJS Builder content** as well as classic content.
* SEO Report admin page with scores for all content, summary cards, sorting and
  a one-click "Scan all content".
* SEO score column in the post list and a dashboard "SEO Overview" widget.
* Front-end output: meta description, robots, Open Graph, Twitter cards,
  canonical and schema.org JSON-LD (Organization, WebSite, WebPage, BlogPosting,
  Product, BreadcrumbList).
* Automatically steps aside when Yoast, Rank Math, AIOSEO or SEOPress is active.

= Brand Store homepage =

`front-page.php` ships a complete storefront homepage built entirely from
Customizer options (Appearance → Customize → AJS Canvas Options → Homepage):

* Hero banner with an optional multi-slide slider, overlay strength and alignment.
* Promo banners, a shop-by-category grid and featured / best seller / on-sale product rails.
* An optional special-offer banner with a deadline countdown and discount code.
* A closing call-to-action.

Every section is optional and needs no page builder. When the front page contains
AJS Builder content the theme renders that instead, so the two never compete.

= Starter designs =

AJS Canvas → Theme Options → Starter designs applies a complete look in one
click: colours, fonts and buttons plus a ready-made homepage (hero slides, promo
banners, special offer, call to action, announcement bar and header button) with
demo photos. Pages, products and menus are not touched, and "Undo last starter
design" restores the previous settings.

* Industrial Supply — B2B look for manufacturers and industrial suppliers.
* Tech Store — electronics storefront for gadgets, audio and devices.

Each starter design is also listed under Design presets (style only). Developers
can add designs with the `ajs_canvas_starter_designs` filter.

= WooCommerce =

Non-invasive support: declares theme support and renders WooCommerce templates
inside the theme shell. The theme overrides the shop/product templates in its
own `woocommerce/` folder (`archive-product.php`, `single-product.php` and the
`global/` content wrappers) so the grid, product cards, single product and
checkout match the theme. Layout options live under Appearance → Customize →
AJS Canvas Options → WooCommerce.

* Shop and category hero banner, category navigation strip, category label and
  "-xx%" sale badge on product cards.
* Single product: category eyebrow, trust badges, quantity +/- buttons, gallery
  thumbnails on the left, right or below, and an optional custom product tab.
* Separate button and link colours for the shop archives and the product page.
* Wishlist: a heart button on product cards and product pages. Guest lists are
  kept in a cookie and merged into the account when the shopper logs in. The
  list appears on the chosen Wishlist page automatically.
* Product enquiry: a "Send Enquiry" popup (name, phone with country code, email,
  comment) on external/affiliate products and on shop product cards. Enquiries
  are emailed to the "Enquiry email address" (by default the site admin email).
* My Account: a profile card with an icon menu, and a dashboard with summary
  tiles and recent orders.
* Shop page builder content: with AJS Builder active, the content of the "Shop"
  page can appear above or below the products, or replace the catalog. Page 2
  and later, searches and filtered views always show the normal product list.

= Contact Form 7 helpers =

These work without changing the plugin itself:

* Phone country picker: every `[tel]` field gets a searchable flag and
  dial-code dropdown, and the email shows the full number (for example
  "+91 98765 43210"). It uses the bundled intl-tel-input library, with no CDN.
  The default country is India (filter `ajs_canvas_cf7_phone_country`); add
  `class:phone-country-us` to a field to start it on another country.
* Word limit: textareas get a live "12 / 100 words" counter, and the limit is
  also checked on the server. The default is 100 words (filter
  `ajs_canvas_cf7_word_limit`); set it per field with `class:word-limit-50`, or
  turn it off with `class:word-limit-0`.

= Form Submissions =

Saving and managing form submissions is provided by the companion plugin
**AJS Form Submissions** (themes should not store data). The theme only
announces product enquiries: `ajs_canvas_wc_enquiry_validated` fires before the
email is sent and `ajs_canvas_wc_enquiry_sent` fires after it has been sent.
The plugin listens to these actions. Without the plugin, all forms keep
working exactly as before.

= Developer hooks =

Filters: `ajs_canvas_integrate_builder`, `ajs_canvas_trim_builder_assets`,
`ajs_canvas_defer_jquery`, `ajs_canvas_async_styles`, `ajs_canvas_fonts`,
`ajs_canvas_style_defaults`, `ajs_canvas_style_presets`, `ajs_canvas_var_map`,
`ajs_canvas_global_styles_css`, `ajs_canvas_starter_designs`,
`ajs_canvas_seo_disabled`, `ajs_canvas_seo_post_types`, `ajs_canvas_seo_image`,
`ajs_canvas_floating_buttons_allowed`, `ajs_canvas_cf7_phone_country`,
`ajs_canvas_cf7_phone_country_order`, `ajs_canvas_cf7_word_limit`.

Actions: `ajs_canvas_starter_design_applied`, `ajs_canvas_wc_enquiry_validated`,
`ajs_canvas_wc_enquiry_sent`.

== Installation ==

1. Upload the theme to `/wp-content/themes/ajs-canvas/` and activate it.
2. (Optional) Install and activate the **Visual Page Builder (AJS Builder)**
   plugin to design pages visually.
3. Review the **SEO Report** in the admin.

== Frequently Asked Questions ==

= Does it need the builder plugin? =

No. AJS Canvas is a standalone theme; posts, archives, search and standard pages
all render fine on their own. Installing the AJS Builder plugin simply unlocks
visual page design.

= How do I change colours? =

Override the CSS custom properties (e.g. `--ajs-canvas-primary`) in
Appearance → Customize → Additional CSS or a child theme. When the AJS Builder
plugin is active, its Global Styling tokens drive the shared `--ajs-*` variables.

= How do I disconnect the builder? =

Return `false` from the `ajs_canvas_integrate_builder` filter in a child theme or
a small plugin to keep the theme fully independent even when AJS Builder is
installed.

= Does the theme replace my SEO plugin? =

No. The built-in SEO output switches itself off when Yoast, Rank Math, AIOSEO
or SEOPress is active, so the two never output duplicate tags.

= Where do I add my own CSS or JavaScript? =

AJS Canvas → Custom CSS & JS. Only users with the `unfiltered_html` capability
can save it.

== Changelog ==

= 1.8.0 =
* New: Customizer → WooCommerce → "Show custom product tab" adds a title/content tab directly after the Description tab on every product page. Content accepts HTML and shortcodes.
* New: Customizer → WooCommerce → Shop / product colours lets you independently set button, button-hover and link colours for the shop/category archives and the product detail page. Changes preview instantly.
* New **Starter designs** in Theme Options: Industrial Supply and Tech Store. One click sets colours, fonts, buttons and the full homepage (3 hero slides, 4 promo banners, special offer, call to action, announcement bar, header button) with bundled CC0 demo photos. Includes one-step undo.
* Starter designs also work when the homepage is an AJS Builder page: the new Customize → Homepage → "Homepage layout" option shows the theme sections instead (the builder page is kept), and the colours and fonts are copied into AJS Builder Global Styling. Undo restores both, and always returns to the look from before the first starter design.
* Design presets are now visual cards with a mini page preview and colour swatches instead of plain buttons.
* New `ajs_canvas_starter_designs` filter and `ajs_canvas_starter_design_applied` action.

= 1.7.6 =
* New: Customizer → WooCommerce → Product gallery thumbnails lets you place single-product thumbnails on the left, right or below the main image on desktop (they always stack below on small screens).
* New: product archives now show a category navigation strip directly below the breadcrumb. Top-level categories appear on the shop and leaf categories; a parent category shows its child categories. An "All" chip links back to the shop and is active there. Toggle it in Customizer → WooCommerce → Show category navigation.
* Fixed: Customizer → WooCommerce → Shop columns now controls the product grid on shop, category, tag and attribute archives (the WooCommerce CSS was hard-coded to four columns).
* Fixed: WooCommerce → Product catalog → "Products per row" works again on all product archives when the theme's own column control has not been customized.
* Theme review compliance: the theme no longer registers the `[ajs_wishlist]` shortcode (shortcodes are plugin territory). The wishlist is now added to the chosen Wishlist page automatically, in place of an existing `[ajs_wishlist]` marker or after the page text. With AJS Builder active, `[ajs_wishlist]` keeps working anywhere, including Shortcode modules.
* New `ajs_canvas_wishlist_markup()` function for plugins that want to print the wishlist.
* All strings now use the `ajs-canvas` text domain (two strings used `woocommerce`), so the theme works with WordPress.org language packs.

= 1.7.0 =
* Theme review compliance: removed core `wp_head` output hacking and `wp_deregister_script( 'wp-embed' )` from `inc/performance.php` — that functionality belongs in a plugin.
* Added a copyright notice to the theme header.
* Added `wp-block-styles`, `custom-header` and `custom-background` theme support.
* Added custom block styles and a starter block pattern (`inc/blocks.php`).
* Added the recommended WordPress core CSS classes (`.alignleft`, `.alignright`, `.aligncenter`, `.wp-caption`, `.gallery-caption`, `.bypostauthor`, `.sticky`, `.screen-reader-text`).
* Fixed the theme-check text-domain false positive: the SEO word-count label no longer passes an array key (`$result['words']`) directly into `_n()`, which the tokenizer mistook for a second text domain; corrected the screenshot (1200×900) and reduced its size.
* Header: the primary navigation and the header actions (search + call-to-action button) now collapse into a single hamburger-toggled panel on tablet and mobile; the header search toggle and panel are driven by the theme script with `aria-expanded` state.

= 1.6.1 =
* Header: added an optional call-to-action button after the search icon (label, link).
* Header: added a Menu position option (left, center, right) for the primary navigation.
* Theme Options and the Customizer (Header section) both expose the new button and menu-position settings.

= 1.6.0 =
* Header rebuilt to match the AJS Theme shell: a single bar with branding, inline navigation and a CSS-only (JavaScript-free) menu toggle driven by a hidden checkbox, plus a header-image banner.
* Header search is now a CSS-only disclosure panel (no JavaScript).
* Removed the separate full-width navigation row and the announcement-bar/account/cart header markup; the front-end script no longer manages the menu toggle.

= 1.5.0 =
* New Brand Store style homepage: `front-page.php` builds the whole home page from Customizer options — hero banner, promo banners, "shop by category" grid, featured / best seller / on-sale product rails, an optional special-offer banner with a live countdown, and a closing call-to-action.
* Hero banner supports up to three slides; adding slides 2–3 turns it into a lightweight, dependency-free slider with dot navigation.
* New **Homepage** Customizer section covering every section above (hero, banners, categories, product rails, offer, call-to-action).
* Header: refreshed layout plus an optional announcement bar with a clickable link.
* Product cards: optional quick view button on the homepage and shop.
* WooCommerce: shop, product card and single-product styling refreshed to match the new homepage.
* When the front page has **AJS Builder** content the theme steps aside and renders the builder layout instead.
* All new homepage sections hide themselves automatically when WooCommerce is inactive or a section is empty.

= 1.3.1 =
* WooCommerce: product cards now fill their grid cell (out-specifies WooCommerce's `.columns-*` float/width rules).

= 1.3.0 =
* WooCommerce: override `archive-product.php` and `single-product.php` in the theme.
* WooCommerce: theme content wrappers (main + container + breadcrumbs) via `woocommerce/global/`.
* WooCommerce: refreshed layout for grid, product cards, single product, checkout and pagination.

= 1.2.0 =
* Added WooCommerce options (products per page, shop columns, related/upsells/cross-sells counts and display toggles).

= 1.1.0 =
* Built-in SEO toolkit.

= 1.0.0 =
* Initial release.

== Resources ==

intl-tel-input, Copyright (c) 2014-2016 Jack O'Connor
License: MIT, https://opensource.org/licenses/MIT
Source: https://github.com/jackocnor/intl-tel-input
Bundled in assets/vendor/intl-tel-input (see its LICENSE file).

Starter design demo photos, License: CC0 1.0 Universal (public domain), https://creativecommons.org/publicdomain/zero/1.0/
Source: pxhere.com. The hero-1-mobile.webp and preview.webp files are crops of the matching hero photo.

* assets/images/starter/industrial/hero-1.webp — https://pxhere.com/en/photo/897748
* assets/images/starter/industrial/hero-2.webp — https://pxhere.com/en/photo/1292551
* assets/images/starter/industrial/hero-3.webp — https://pxhere.com/en/photo/1292461
* assets/images/starter/industrial/promo-1.webp — https://pxhere.com/en/photo/1208083
* assets/images/starter/industrial/promo-2.webp — https://pxhere.com/en/photo/745884
* assets/images/starter/industrial/promo-3.webp — https://pxhere.com/en/photo/818429
* assets/images/starter/industrial/promo-4.webp — https://pxhere.com/en/photo/1324058
* assets/images/starter/industrial/offer.webp — https://pxhere.com/en/photo/1329822
* assets/images/starter/tech/hero-1.webp — https://pxhere.com/en/photo/745724
* assets/images/starter/tech/hero-2.webp — https://pxhere.com/en/photo/1338928
* assets/images/starter/tech/hero-3.webp — https://pxhere.com/en/photo/766903
* assets/images/starter/tech/promo-1.webp — https://pxhere.com/en/photo/1201573
* assets/images/starter/tech/promo-2.webp — https://pxhere.com/en/photo/100901
* assets/images/starter/tech/promo-3.webp — https://pxhere.com/en/photo/173
* assets/images/starter/tech/promo-4.webp — https://pxhere.com/en/photo/98985
* assets/images/starter/tech/offer.webp — https://pxhere.com/en/photo/911800
