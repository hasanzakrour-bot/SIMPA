# SIMPA Sector Matching and Arabic Terminology

## How the startup and investor are connected

The startup owner selects:

- One primary sector in `startup_projects.primary_category_id`.
- Up to ten related sectors through `startup_project_categories`.
- Optional descriptive tags through `startup_project_tags`.
- Startup stage, funding request, ownership offered, location, traction, and team information.

The investor selects:

- Ordered preferred sectors in `investor_preferred_categories`.
- Excluded sectors in `investor_excluded_categories`.
- Ordered preferred startup stages.
- Preferred funding instruments.
- Minimum and maximum investment amount.
- Target ownership range, valuation range, location, traction, and risk conditions.

The matching engine stores one result for each startup-investor pair in `project_matches` and stores the criterion breakdown in `match_score_details`.

Sector scoring rules:

1. A project in an excluded sector is ineligible.
2. A primary-sector match receives the strongest category score.
3. Investor sector priority affects the category score.
4. A secondary-sector match receives a slightly lower score.
5. No sector match receives a low category score but the remaining criteria are still explained.

Other criteria include stage, investment amount, deal terms, location, traction, team, risk conditions, and strategic value.

## Terminology

- TAM: Total addressable market / إجمالي السوق المتاح.
- SAM: Serviceable available market / السوق المتاح الذي يمكن خدمته.
- SOM: Serviceable obtainable market / السوق الممكن الحصول عليه.
- MVP: Minimum viable product / الحد الأدنى من المنتج القابل للاستخدام.
- NDA: Non-disclosure agreement / اتفاقية عدم الإفصاح.
- B2B: Business to business / من شركة إلى شركة.
- B2C: Business to consumer / من شركة إلى مستهلك.
- B2G: Business to government / من شركة إلى جهة حكومية.

The UI displays the Arabic explanation when Arabic is active and the English explanation when English is active. Internal enum values remain English identifiers in the database and API because those values are technical keys, not user-facing labels.
