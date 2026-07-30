# SIMPA Phase 3B API Contract

جميع المسارات التالية تحتاج `auth:sanctum`، وتُحكم بواسطة Policies على المشروع.

## Team
- `GET /api/v1/startups/{project}/team`
- `POST /api/v1/startups/{project}/team`
- `PATCH /api/v1/startups/{project}/team/{member}`
- `DELETE /api/v1/startups/{project}/team/{member}`
- `POST /api/v1/startups/{project}/team/{member}/resend-invitation`
- `POST /api/v1/team-invitations/{token}/accept`

## Extended startup profile
- `PUT /api/v1/startups/{project}/metrics`
- `PUT /api/v1/startups/{project}/financials`
- `PUT /api/v1/startups/{project}/competitors`
- `PUT /api/v1/startups/{project}/markets`
- `PUT /api/v1/startups/{project}/partnerships`
- `PUT /api/v1/startups/{project}/ownerships`

استجابات النظام تستخدم `ApiResponse`. هيكل الملكية يجب أن يساوي 100%. البيانات المالية لا تظهر للعامة إلا عندما تكون الفترة `public`، بينما Cap Table لا يظهر إلا للمالك أو المراجع.
