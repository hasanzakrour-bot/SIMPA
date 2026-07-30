# SIMPA API Contract — Integrated Phases 6-10

## Phase 6
- `GET /api/v1/interests`
- `POST /api/v1/startups/{project}/interests`
- `POST /api/v1/interests/{interest}/respond`
- `POST /api/v1/interests/{interest}/withdraw`
- `GET /api/v1/offers`
- `POST /api/v1/interests/{interest}/offers`
- `POST /api/v1/offers/{offer}/counter`
- `POST /api/v1/offers/{offer}/respond`
- `GET /api/v1/negotiations/{thread}`
- `POST /api/v1/negotiations/{thread}/messages`

## Phase 7
- `GET /api/v1/deals`
- `GET /api/v1/deals/{deal}`
- `POST /api/v1/deals/{deal}/transition`
- `POST /api/v1/deals/{deal}/payments`
- `POST /api/v1/deals/{deal}/documents`
- `GET /api/v1/startups/{project}/data-room`
- `POST /api/v1/data-rooms/{dataRoom}/folders`
- `POST /api/v1/data-room-folders/{folder}/files`
- `POST /api/v1/data-rooms/{dataRoom}/access-requests`
- `POST /api/v1/data-room-access-requests/{accessRequest}/respond`
- `GET /api/v1/data-room-files/{file}/download`

## Phase 8
- `GET|POST /api/v1/meetings`
- `POST /api/v1/meetings/{meeting}/respond`
- `PATCH /api/v1/meetings/{meeting}`
- `GET|POST /api/v1/conversations`
- `GET /api/v1/conversations/{conversation}`
- `POST /api/v1/conversations/{conversation}/messages`
- `POST /api/v1/conversations/{conversation}/read`
- `GET /api/v1/notifications`
- `POST /api/v1/notifications/{id}/read`
- `POST /api/v1/notifications/read-all`

## Phase 9
- `GET /api/v1/admin/operations/dashboard`
- `GET /api/v1/admin/reports`
- `GET /api/v1/admin/reports/export?format=csv|xls|pdf`
- `GET|POST /api/v1/complaints`
- `POST /api/v1/admin/complaints/{complaint}/review`

## Real-time channels
- `private-conversation.{conversationId}`
- `private-user.{userId}`
- `private-deal.{dealId}`

All endpoints use Sanctum authentication unless explicitly public. Record-level Policies prevent IDOR.
