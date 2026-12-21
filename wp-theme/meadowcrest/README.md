# Meadowcrest Family Physicians — WordPress theme

Custom theme built from the approved static build (the `.html` files one level up). Every page is assembled from ACF Pro flexible-content sections that output the same markup and classes as the static pages, so `assets/css/layout.css` is unchanged.

## Install

1. Install and activate **Advanced Custom Fields PRO** (6.0+).
2. Upload `meadowcrest.zip` under Appearance → Themes → Add New → Upload, and activate it.
3. Go to **Tools → Meadowcrest Setup** and click **Import content**. This adds the images, all pages with their sections, 12 providers, 6 open positions, 6 stories, the three menus and Site Settings, and sets Home / News & Stories as the front and posts pages. Running it again skips anything that already exists.
4. Set **Site Settings → Forms → Send form submissions to** to the practice inbox, and make sure the site can send mail (an SMTP plugin is recommended).

## Where things are edited

| What | Where |
| --- | --- |
| Page content | Each page's **Sections** (Hero, Intro Box, Image + Text Rows, Service Slider, Providers, Call to Action, …) |
| Logos, address, phone, hours, locations, default call to action, form email | **Site Settings** |
| Header links, slide-out menu, footer columns | Appearance → Menus (footer: top-level items are the column headings) |
| Providers and their bio pages (`/our-team/name/`) | **Providers** (featured image = portrait, Order = sort order) |
| Careers listings | **Open Positions** |
| News & Stories | Posts (categories drive the filter buttons; **Story Details** sets the wide hero image) |

## Templates

- `page.php` renders a page's sections (`template-parts/sections/{layout}.php`).
- `home.php` is the News & Stories page; `single.php` is a story; `single-provider.php` is a provider bio.
- Shared pieces are in `template-parts/components/` (forms, cards, team list, call to action band).
- Field groups are registered in code in `inc/acf-fields.php`.

## Forms

Appointment, careers, insurance and general forms post to `admin-post.php` (`inc/forms.php`). They check a nonce and a honeypot field, email the practice and redirect to the Thank You page. Submissions are **not** stored in WordPress. The `mc_form_submitted` action is available for sending them to a CRM.
