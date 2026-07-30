# Phase 10 Final Review Checklist

- Run full PHP test suite.
- Run production frontend build.
- Run `php artisan simpa:health-audit`.
- Confirm MySQL, Redis, queue, scheduler and Reverb containers are running.
- Confirm private file endpoints return 403 to unrelated users.
- Confirm offer versions are immutable.
- Confirm deal transitions are recorded in `deal_stage_histories`.
- Confirm every data-room file view/download is recorded.
- Confirm admin report exports work for CSV, SpreadsheetML `.xls`, and PDF.
- Review `.env` secrets before production deployment.
- Set `APP_DEBUG=false` in production.
- Configure backups, TLS, allowed Reverb origins and retention policies before launch.
