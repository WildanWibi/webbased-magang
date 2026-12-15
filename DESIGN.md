# Design Direction: Indoprima HRIS

## Design Read
Reading this as: Internal HRIS web application (Login, Dashboard, Employee CRUD) for HR & IT staff at PT. Indoprima Gemilang, in an Industrial Ledger / Swiss-grid utilitarian style aligned with the official indoprimagemilang.com brand palette, dial ENERGY 2 / RHYTHM 3 / MOTION 1.

## Dial Settings
- **ENERGY: 2 (Balanced)** — Official Indoprima Midnight Navy (`#03214A`) anchor paired with Indoprima Red (`#D92033`) accent.
- **RHYTHM: 3 (Varied)** — Asymmetric ledger bands (5/7 executive summary, 7/5 primary chart split, 5/7 trend + recent table) instead of identical card grids.
- **MOTION: 1 (Calm)** — Hover, focus, and modal transitions only; zero decorative scroll animations or endless loops.

## Palette (Extracted from indoprimagemilang.com/about-us)
- **Neutrals:** Cool Light Canvas `#F5F6F8`, Pure White `#FFFFFF`, Hairline Border `#D8DCE2`, Neutral Grey `#5F6360` (6.10:1 on white), Charcoal Ink `#111111` (17.46:1 on canvas).
- **Core 1 (Indoprima Navy):** `#002E6E` (13.00:1 with white) and Deep Navy `#03214A` (15.91:1 with white) — Top navigation bar, Dashboard dark focal anchor, data bars, and secondary actions.
- **Single Deliberate Accent (Indoprima Red):** `#D92033` (4.99:1 with white, hover `#A61726` at 7.58:1) — Top 2px structural rule, active navigation underline, primary CTA buttons, and largest-department chart highlight.

## Typography
- **UI & Headings:** `Inter` — Matches PT. Indoprima Group's official Human Capital portal (`hc.indoprima.co.id/career/home`).
- **Data & Identifiers:** `IBM Plex Mono` — Strictly for NIP codes, tabular dates, and Rupiah/KPI numerals (`tabular-nums`).

## Identity Motif & Shape Language
- **Identity Motif:** 2px solid Indoprima Red (`#D92033`) structural top bar paired with Indoprima Deep Navy (`#03214A`) header/focal anchor and 1px architectural hairlines (`#D8DCE2`).
- **Radius Scale:** `2px` on containers/tables/status tags (rectangular micro-tags with 1px borders), `4px` on buttons and form inputs.
- **Elevation:** Flat architectural hairlines for all cards and panels; shadow reserved strictly for the confirmation modal overlay.
