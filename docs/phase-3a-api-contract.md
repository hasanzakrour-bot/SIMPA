# SIMPA Phase 3A API Contract

Base URL: `/api/v1`

## Public

| Method | URL | Purpose |
|---|---|---|
| GET | `/categories` | Active startup category tree |
| GET | `/projects` | Published startup list with filters and pagination |
| GET | `/projects/{slug}` | Published startup details |

Published project filters: `search`, `category_id`, `country_id`, `stage`, `round_type`, `min_amount`, `max_amount`, `sort`, `per_page`.

## Startup owner

All routes require Sanctum authentication and record-level policy checks.

| Method | URL | Purpose |
|---|---|---|
| GET | `/startups` | Owner project list |
| POST | `/startups` | Create draft |
| GET | `/startups/{id}` | Get authorized project details |
| PATCH | `/startups/{id}/basic` | Basic, taxonomy and location section |
| PATCH | `/startups/{id}/problem-solution` | Problem and solution section |
| PATCH | `/startups/{id}/market` | Target market section |
| PATCH | `/startups/{id}/traction` | Stage and traction section |
| PATCH | `/startups/{id}/business-model` | Business model and private financial summary |
| PUT | `/startups/{id}/funding` | Funding request |
| PUT | `/startups/{id}/funding/allocations` | Replace investment allocations; total must equal 100% |
| PUT | `/startups/{id}/milestones` | Replace milestones |
| POST | `/startups/{id}/submit` | Submit a 100%-complete draft for review |
| DELETE | `/startups/{id}` | Soft-delete an editable draft |
| GET | `/startups/{id}/documents` | Authorized document list |
| POST | `/startups/{id}/documents` | Upload private document, max 20 MB |
| GET | `/startup-documents/{id}/download` | Policy-protected download |
| DELETE | `/startup-documents/{id}` | Delete editable project document |

## Reviewer and administrator

| Method | URL | Permission | Purpose |
|---|---|---|---|
| GET | `/admin/startups/review-queue` | `startups.review` | Review queue |
| POST | `/admin/startups/{id}/review` | `startups.review` | `changes_requested`, `approved`, or `rejected` |
| POST | `/admin/startups/{id}/publish` | `startups.publish` | Publish an approved startup |

## Workflow

`draft -> pending_review -> changes_requested|approved|rejected`

`changes_requested -> pending_review`

`approved -> published`

Every transition is written to `startup_status_histories` and sensitive actions are written to `audit_logs`.

## Document privacy

Supported values:

- `public`
- `matched_investors`
- `access_approval_required`
- `nda_required`
- `private`

Phase 3A permits public-document access only when the project is published. The later Data Room phase will implement matched-investor, access-request and NDA grants.
