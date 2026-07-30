# SIMPA

**Startup Investor Matching Platform Application**  
منصة مطابقة المستثمرين بالمشاريع الناشئة

هذه الحزمة هي نقطة الانطلاق الرسمية للمرحلة الأولى من مشروع SIMPA. وهي لا تعيد اختراع Laravel أو React، بل تنشئ المشروعين الرسميين ثم تطبق عليهما بنية SIMPA المعيارية.

## ما الذي تتضمنه الحزمة؟

- Laravel 10 API Backend.
- React + Vite Frontend.
- Docker Compose لخدمات Nginx وPHP-FPM وMySQL وRedis وQueue وScheduler وFrontend.
- بنية Modular Monolith داخل `backend/Modules`.
- Laravel Sanctum وSpatie Permission.
- `ApiResponse` موحد.
- أدوار وصلاحيات المرحلة الأولى.
- فحص صحة النظام API.
- واجهة React أولية عربية RTL متوافقة مع هوية SIMPA.
- وثائق المعمارية وقاعدة البيانات وخطة التنفيذ.
- اختبارات Feature وUnit أولية.

## البدء على Windows PowerShell

من داخل هذا المجلد شغّل:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
```

ثم:

```powershell
.\bootstrap.ps1
```

بعد نجاح التهيئة:

- الواجهة: `http://localhost:8080`
- فحص API: `http://localhost:8080/api/v1/health`
- MySQL: المنفذ `3307`

راجع `docs/setup.md` للتفاصيل.
