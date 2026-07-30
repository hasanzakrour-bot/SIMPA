# SIMPA Phase 5 API Contract — Matching Engine

Base URL: `/api/v1`

## Investor

### GET `/investor/matches`
يعيد مطابقات المستثمر الحالي مع Pagination.

Filters:
- `eligible`
- `min_score`, `max_score`
- `algorithm_version`
- `sort=score|calculated_at|created_at`
- `direction=asc|desc`
- `per_page`

Permission: `matches.view`

### GET `/investor/matches/{match}`
تفاصيل نتيجة مطابقة واحدة مع تفاصيل المعايير.

### POST `/investor/matches/recalculate`
يضيف Job لإعادة احتساب مشاريع المستثمر.

Permission: `matches.recalculate`

## Startup owner

### GET `/startups/{project}/matches`
يعيد المستثمرين المتوافقين مع مشروع المالك. هوية المستثمر مخفية وتظهر كمرجع `INV-000001`.

### POST `/startups/{project}/matches/recalculate`
يضيف Job لإعادة احتساب مستثمري المشروع.

## Administration

### GET `/admin/matching/matches`
قائمة جميع النتائج مع فلاتر المشروع والمستثمر والدرجة والأهلية.

### POST `/admin/matching/recalculate`
Body:

```json
{
  "scope": "all|project|investor",
  "startup_project_id": 10,
  "investor_user_id": 22
}
```

### GET `/admin/matching/settings`
يعيد الأوزان الحالية.

### PUT `/admin/matching/settings`
يجب إرسال المعايير التسعة، ومجموع أوزان المعايير المفعلة يجب أن يساوي 100.

```json
{
  "settings": [
    {"key":"category","weight":20,"is_enabled":true},
    {"key":"stage","weight":10,"is_enabled":true},
    {"key":"amount","weight":15,"is_enabled":true},
    {"key":"deal_terms","weight":15,"is_enabled":true},
    {"key":"location","weight":10,"is_enabled":true},
    {"key":"traction","weight":10,"is_enabled":true},
    {"key":"team","weight":10,"is_enabled":true},
    {"key":"risk_conditions","weight":5,"is_enabled":true},
    {"key":"strategic_value","weight":5,"is_enabled":true}
  ]
}
```

Permission: `matches.manage-settings`

## نتيجة المطابقة

```json
{
  "score": 88.5,
  "is_eligible": true,
  "has_exclusions": false,
  "exclusion_reasons": [],
  "strengths": [],
  "weaknesses": [],
  "suggestions": [],
  "algorithm_version": "weighted-v1",
  "details": [
    {
      "criterion": "category",
      "raw_score": 100,
      "weight": 20,
      "weighted_score": 20,
      "status": "matched",
      "explanation_ar": "...",
      "explanation_en": "...",
      "evidence": {}
    }
  ]
}
```

## معايير الاستبعاد

- مجال مستبعد.
- موقع مستبعد.
- عدم وجود MVP أو مبيعات عند تفعيل الاستبعاد.
- تجاوز القدرة الاستثمارية.
- نسبة ملكية أقل من الحد الأدنى.
- شروط غير قابلة للتفاوض خارج النطاق.
- شركة غير مسجلة.
- مستوى مخاطر مستبعد.

يتم تخزين الدرجة التفسيرية حتى عند وجود استبعاد، لكن `is_eligible=false` يمنع ظهورها كتوصية مؤهلة.
