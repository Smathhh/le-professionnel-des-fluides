# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Industrial maintenance managers, factory directors, procurement officers, and facility operators across Casablanca and Morocco seeking rapid hydraulic, pneumatic, and mechanical machine repair, spare parts, or official quotes (Devis).

## Product Purpose

Showcase PHEM INDUSTRIE S.A.R.L's 9 specialized hydraulic, pneumatic, and mechanical services alongside a live spare-parts catalog, enabling instant WhatsApp contact, quote requests, and printable A4 Devis PDF generation per product.

## Positioning

Authorized Moroccan industrial fluid-power specialist combining field diagnostic & emergency repair, custom hydraulic power unit & cylinder fabrication, nitrogen accumulator charging, precision machining (tournage/fraisage), and instant A4 Devis generation backed by a mobile technician uploader.

## Operating Context

Visitors arrive on desktop (procurement/engineering offices) or mobile (on the factory floor via WhatsApp/QR/search) looking to verify technical capabilities, browse available components, generate an immediate Devis, or reach a technician via WhatsApp (`+212661533025`) or phone (`0661533025`).

## Capabilities and Constraints

- Laravel 12 + Tailwind CSS v4 + Vite (`resources/css/app.css`, `resources/views/`).
- Public routes: `/`, `/services`, `/products`, `/products/{product}/devis`, `/gallery`, `/about`, `/contact`.
- Top admin bar must remain completely removed from all public pages.
- Bilingual French primary with Arabic (`dir="rtl"`) field support on services, products, and gallery.
- No invented/fake products (catalog reflects real database items only).

## Brand Commitments

- Name: **PHEM INDUSTRIE S.A.R.L**
- Palette: Dark Charcoal `#1E2430`, Crimson Red `#C81E2B`, Clean Paper/Light Surface `#F7F8FA` / `#FFFFFF`, WhatsApp Emerald `#059669`.
- Logo: Gear + Crimson S-fluid curve (`public/images/logo.svg`, `logo-white.svg`, `logo-icon.svg`).
- Contact: GSM/WhatsApp `0661533025` (`+212661533025`), Tél/Fax `05 22 76 71 17`, Email `phemindustrie20@gmail.com`, Address `75 BD 11 Janvier ETG 1 APT 169 Casablanca`.
- Legal: `CAPITAL DE 100.000 DH • RC : 379533 • IF : 20794461 • PATENTE : 33391116 • ICE : 001951579000095 • CNSS : 5546281`.

## Evidence on Hand

- 9 official services seeded in `DatabaseSeeder.php` with technical SVG illustrations in `public/images/services/*.svg`.
- Printable A4 Devis template (`resources/views/products-devis.blade.php`) matching the official letterhead.
- Live SQLite + NoSQL backup store (`database/nosql_data/`).

## Product Principles

- Industrial precision over generic SaaS decoration: every element earns its place by proving capability or speeding up WhatsApp/Devis conversion.
- Instant scanability on both factory-floor mobile and office desktop.
- Direct action without friction: 1-click WhatsApp, 1-click Devis PDF, and clean navigation.
