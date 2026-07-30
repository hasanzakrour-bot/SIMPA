# SIMPA Modules

كل وحدة تمثل نطاق أعمال مستقلًا داخل Modular Monolith. يجب ألا يستدعي Controller نموذجًا من وحدة أخرى لتنفيذ منطق أعمال مباشر. التكامل بين الوحدات يتم عبر Services أو Actions أو Events أو عقود واضحة.

الوحدات المعتمدة:

- Auth
- Users
- Profiles
- Verification
- Locations
- Categories
- Startups
- StartupTeams
- StartupDocuments
- InvestorProfiles
- InvestmentPreferences
- Matching
- Interests
- InvestmentOffers
- Negotiations
- Deals
- DataRooms
- Meetings
- Conversations
- Notifications
- Favorites
- Reports
- Complaints
- Subscriptions
- Payments
- AuditLogs
- Administration

لا تُنشأ طبقة Repository افتراضيًا لكل Model؛ تُستخدم فقط عندما توجد استعلامات معقدة أو مصدر بيانات قابل للاستبدال.
