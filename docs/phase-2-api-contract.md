# SIMPA Phase 2 API Contract

## Authentication

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| POST | `/api/v1/auth/register` | Public | Register `startup_owner` or `investor` and return a Sanctum token. |
| POST | `/api/v1/auth/login` | Public | Authenticate and return a Sanctum token. |
| GET | `/api/v1/auth/me` | Sanctum | Return the current user, roles and permissions. |
| POST | `/api/v1/auth/logout` | Sanctum | Revoke the current token. |
| POST | `/api/v1/auth/logout-all` | Sanctum | Revoke all user tokens. |

## Locations

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| GET | `/api/v1/locations/countries` | Public | Active countries. |
| GET | `/api/v1/locations/countries/{country}/governorates` | Public | Active governorates for a country. |
| GET | `/api/v1/locations/governorates/{governorate}/cities` | Public | Active cities for a governorate. |

## Profiles

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| GET | `/api/v1/profile` | Sanctum | Current common profile. |
| PATCH | `/api/v1/profile` | Sanctum | Update current common profile. |
| GET | `/api/v1/profile/startup-owner` | Startup owner | Current startup-owner profile. |
| PATCH | `/api/v1/profile/startup-owner` | Startup owner | Update startup-owner profile. |
| GET | `/api/v1/profile/investor` | Investor | Current investor profile. |
| PATCH | `/api/v1/profile/investor` | Investor | Update investor profile. |

## Verification

`{type}` is one of: `identity`, `startup_owner`, `investor`, `organization`.

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| GET | `/api/v1/verifications/{type}` | Sanctum | Get or initialize the user's verification request. |
| POST | `/api/v1/verifications/{type}/documents` | Sanctum | Upload a private PDF/JPEG/PNG up to 10 MB. |
| POST | `/api/v1/verifications/{type}/submit` | Sanctum | Submit a request containing at least one document. |
| GET | `/api/v1/verifications/documents/{document}/download` | Owner/reviewer | Authorized private download. |
| DELETE | `/api/v1/verifications/documents/{document}` | Owner | Delete a document before submission or after changes requested. |
| GET | `/api/v1/admin/verifications` | `verifications.manage` | Paginated review queue. |
| GET | `/api/v1/admin/verifications/{verification}` | `verifications.manage` | Verification details. |
| POST | `/api/v1/admin/verifications/{verification}/review` | `verifications.manage` | Verify, reject, or request changes. |

## Verification states

`not_submitted`, `pending`, `under_review`, `changes_requested`, `verified`, `rejected`, `expired`, `suspended`.

## Security decisions

- Verification files are stored on Laravel's non-public `local` disk.
- Downloads always pass through authorization policies.
- SHA-256 checksums are stored for every uploaded document.
- Review and profile changes are written to `audit_logs`.
- Public registration cannot assign administrative roles.
- Email and queued notification transport configuration remains an environment concern.
