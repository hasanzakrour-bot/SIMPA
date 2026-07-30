# SIMPA Database Design

## مبادئ التصميم

- MySQL 8.
- استخدام `bigint unsigned` للمفاتيح الأساسية.
- أسماء قيود وفهارس قصيرة وصريحة.
- Soft Deletes للكيانات القابلة للاسترجاع مثل المشاريع والوثائق.
- عدم حذف تاريخ العروض والتفاوض والصفقات نهائيًا.
- المال يخزن باستخدام `decimal` وليس `float`، مع `currency_code` مستقل.
- النسب تخزن باستخدام `decimal(5,2)` عند تمثيل 0–100.
- البيانات المرنة المحدودة فقط يمكن وضعها في JSON، ولا يستخدم JSON بدل العلاقات الأساسية.

## مجموعات الجداول

### الهوية والوصول
`users`, `personal_access_tokens`, `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`.

### الملفات الشخصية والتحقق
`user_profiles`, `identity_verifications`, `verification_documents`, `investor_profiles`, `investor_organizations`.

### المواقع والتصنيفات
`countries`, `governorates`, `cities`, `startup_categories`, `startup_tags`.

### المشاريع
`startup_projects`, `startup_project_categories`, `startup_project_tags`, `startup_team_members`, `startup_milestones`, `startup_metrics`, `startup_financials`, `startup_funding_requests`, `startup_funding_allocations`, `startup_documents`, `startup_competitors`, `startup_markets`, `startup_partnerships`, `startup_ownerships`.

### المطابقة والاستثمار
`investor_preferences`, `investor_preferred_categories`, `investor_preferred_locations`, `investor_excluded_categories`, `project_matches`, `match_score_details`, `match_settings`, `investment_interests`, `investment_offers`, `investment_offer_versions`, `negotiation_threads`, `negotiation_messages`.

### الصفقة والتعاون
`deals`, `deal_stage_histories`, `deal_participants`, `deal_documents`, `deal_payments`, `data_rooms`, `data_room_folders`, `data_room_files`, `data_room_access_requests`, `data_room_permissions`, `data_room_file_activities`, `meetings`, `meeting_participants`, `meeting_notes`, `conversations`, `conversation_participants`, `messages`, `message_attachments`.

### التشغيل والإدارة
`favorites`, `saved_searches`, `search_alerts`, `notifications`, `reports`, `complaints`, `audit_logs`, `activity_logs`, `subscriptions`, `subscription_plans`, `payments`, `invoices`.

التفصيل النهائي للعلاقات سيحوّل إلى ERD ومهاجرات على دفعات، ولا تُنشأ جميع الجداول في Migration واحدة.
