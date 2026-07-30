# SIMPA API Contract

## الأساس

- Prefix: `/api/v1`
- Content Type: `application/json`
- Authentication: Laravel Sanctum Bearer Tokens.

## الاستجابة الموحدة

نجاح:

```json
{
  "success": true,
  "message": "تمت العملية بنجاح.",
  "data": {},
  "meta": {}
}
```

خطأ:

```json
{
  "success": false,
  "message": "تعذر تنفيذ العملية.",
  "errors": {},
  "code": "OPTIONAL_MACHINE_CODE"
}
```

## Endpoint المرحلة الأولى

### GET `/api/v1/health`

- Auth: غير مطلوب.
- Permission: غير مطلوب.
- Purpose: فحص اتصال التطبيق بقاعدة البيانات وRedis.
- Success: `200 OK`.

سيتم توسيع الملف مع كل ميزة، ولا يعتمد Endpoint قبل توثيق Request وValidation وResponses والصلاحيات.
