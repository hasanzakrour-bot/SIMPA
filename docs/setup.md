# Setup

## المتطلبات

- Windows 10/11.
- Docker Desktop مع Docker Compose v2.
- Git.
- اتصال إنترنت أثناء أول تهيئة لتنزيل الصور والحزم.

## التهيئة

من PowerShell داخل جذر الحزمة:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
```

```powershell
.\bootstrap.ps1
```

## أوامر التشغيل اليومية

```powershell
docker compose up -d
```

```powershell
docker compose down
```

```powershell
docker compose exec backend php artisan test
```

```powershell
docker compose exec backend php artisan migrate:fresh --seed
```

```powershell
docker compose logs -f backend
```

## المنافذ

- SIMPA Web: `8080`
- MySQL Host Port: `3307`

لا ترفع ملفات `.env` أو مفاتيح التطبيق إلى Git.
