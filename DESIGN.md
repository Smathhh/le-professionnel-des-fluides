# Design System — PHEM INDUSTRIE S.A.R.L

<!-- impeccable:design-schema 1 -->

## Visual World

**Engineering Catalog & Live Devis Workbench** (`seed:9264452385e642bc`) — Built from Moroccan industrial fluid-power catalogs and PHEM INDUSTRIE S.A.R.L's printed A4 Devis stationery.

## Color Tokens

| Role | Hex | Usage |
|---|---|---|
| Ground (Paper) | `#F7F8FA` | Primary page canvas |
| Surface (Card) | `#FFFFFF` | Elevated workbench cards (`1px solid rgba(30,36,48,0.09)`) |
| Obsidian / Ink | `#1E2430` | Primary typography, dark engineering index, footer |
| Brand Accent (Crimson) | `#C81E2B` | Active brand highlight, technical index codes (`SRV-xx`), Devis hover |
| Action (WhatsApp Emerald) | `#059669` | Primary conversion CTAs |
| Muted Ink | `#475569` | Body copy (`>= 4.5:1` contrast on `#F7F8FA` and `#FFFFFF`) |

## Typography

- **Display & UI:** `Plus Jakarta Sans` (`--font-sans`), tight tracking (`-0.035em`) on H1, `text-wrap: balance`.
- **Technical & Tabular Data:** `JetBrains Mono` (`--font-mono`, `.tf-tabular`) exclusively for `SRV-xx` service codes, `PH-xxxx` part references, prices, and phone/fax numbers.
- **Arabic RTL:** `Cairo` (`--font-arabic`) when `[dir="rtl"]`.

## Components & Craft Rules

- **No eyebrow kickers** above headings; headings carry their own weight.
- **Fixed 16:9 service specimen plates** (`public/images/services/*.svg`) for all 9 official services.
- **Browser surfaces themed:** `::selection` (`#C81E2B`), `:focus-visible` (`2px solid #C81E2B`), custom scrollbar.
- **Printable A4 Devis:** `GET /products/{product}/devis` matches the official letterhead and supports `@media print`.
