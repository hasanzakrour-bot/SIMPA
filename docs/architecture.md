# SIMPA Architecture

## النمط المعتمد

SIMPA هو **Modular Monolith**: تطبيق Laravel واحد قابل للنشر كوحدة واحدة، لكن نطاقات الأعمال داخله منفصلة إلى Modules واضحة. هذا يمنح المشروع بساطة التشغيل في البداية مع الحفاظ على حدود قابلة للتحويل مستقبلًا إلى خدمات مستقلة عند وجود حاجة فعلية.

## القواعد

1. Controller مسؤول عن HTTP فقط: استقبال الطلب، استدعاء Service أو Action، وإرجاع Resource أو ApiResponse.
2. Form Request مسؤول عن Validation وAuthorization الأولي.
3. Policy مسؤول عن صلاحية المستخدم على Record محدد.
4. Service/Action يحتوي منطق الأعمال والمعاملات Transactions.
5. API Resource يحدد الشكل الخارجي للعقد API.
6. Enum هو المصدر الوحيد للحالات والأنواع الثابتة.
7. Events تربط الوحدات دون استدعاءات متشابكة.
8. Queue Jobs للرسائل والملفات والمطابقة والتقارير والعمليات الثقيلة.
9. لا تستخدم Repository لكل Model بصورة آلية؛ يُضاف فقط للاستعلامات المعقدة أو الحاجة إلى عقد بيانات.
10. جميع أسماء Foreign Keys وIndexes صريحة وأقل من 64 محرفًا.

## تدفق نموذجي

`Route -> Middleware -> FormRequest -> Controller -> Service/Action -> Models/Repositories -> Event -> Listener/Job -> Resource -> ApiResponse`

## الوحدات

تبدأ المرحلة الأولى بوحدة Administration لفحص النظام وبنية تحميل الوحدات، ثم تضاف Auth وUsers وProfiles وVerification، وبعدها بقية النطاقات وفق الخطة.
