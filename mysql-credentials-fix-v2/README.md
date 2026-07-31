# SIMPA MySQL credential inspection fix v2

This package resumes from the failed database credential-reading step.

It does not run migrations, seeders, or destructive database commands.

The PowerShell 5.1 quoting-sensitive `sh -lc printf ...` command is replaced by `docker inspect` JSON parsing. The script then:

1. reads the exact MySQL or Laravel database environment values;
2. finds or publishes the MySQL host port;
3. verifies TCP access;
4. runs one read-only SQL query;
5. writes phpMyAdmin connection instructions to `docs/database`.

Run from the SIMPA project root:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
.\mysql-credentials-fix-v2\resume-mysql-access-from-credential-read.ps1
```
