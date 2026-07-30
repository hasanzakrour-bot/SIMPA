# SIMPA Release Candidate Checklist

## Automated checks

- Full backend test suite passes.
- Production frontend build passes.
- `php artisan simpa:health-audit` passes.
- Public Health API responds successfully.
- All four demo roles can authenticate.
- Startup owner can access owned projects and deals.
- Investor can access preferences, matches, interests, and deals.
- Reviewer can access the verification queue.
- Super admin can access the operations dashboard.
- MySQL release backup is created.

## Manual acceptance checks

### Public experience

- Open the home page in Arabic and English.
- Confirm RTL and LTR switching updates both text and layout.
- Browse published projects and open a project detail page.
- Confirm private financial and document data is not exposed publicly.

### Startup owner

- Sign in using `owner@simpa.test`.
- Review the project list and open the FinTech project.
- Review funding data, milestones, match results, interests, offers, deal, data room, meeting, and conversation.
- Confirm unrelated investor identities are not exposed before an allowed relationship exists.

### Investor

- Sign in using `investor@simpa.test`.
- Review preferences and matching explanations.
- Open interests, offers, negotiations, deal, data room, meetings, and messages.
- Confirm private document downloads require an active permission.

### Reviewer and administrator

- Sign in using the reviewer and administrator accounts.
- Review verification queues, project review queues, complaints, reports, matching settings, and audit data.
- Export a CSV, SpreadsheetML `.xls`, and PDF report.

### Real-time

- Open the owner and investor accounts in separate browser sessions.
- Send a conversation message and confirm it appears in real time.
- Change a deal stage and confirm the authorized participant receives the update.
- Confirm an unrelated user cannot authorize the private conversation or deal channel.

## Production hardening still required before public deployment

- Replace all demo and Reverb secrets.
- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Configure TLS for HTTP and WebSocket traffic.
- Restrict CORS and Reverb allowed origins.
- Configure production email, queues, monitoring, backups, log retention, and disaster recovery.
- Review Composer security advisories and plan the Laravel upgrade path.
- Remove or disable demo accounts and demo data.
- Complete legal review for privacy, terms, investment disclaimers, KYC, and data retention.
