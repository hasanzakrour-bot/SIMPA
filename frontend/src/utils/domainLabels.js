const bilingual = (ar, en) => ({ ar, en })

export const statusLabels = {
  draft: bilingual('مسودة', 'Draft'),
  pending_review: bilingual('بانتظار المراجعة', 'Pending review'),
  submitted: bilingual('مُرسل للمراجعة', 'Submitted'),
  changes_requested: bilingual('مطلوب تعديلات', 'Changes requested'),
  approved: bilingual('مقبول', 'Approved'),
  published: bilingual('منشور', 'Published'),
  temporarily_hidden: bilingual('مخفي مؤقتًا', 'Temporarily hidden'),
  fundraising_paused: bilingual('جمع التمويل متوقف', 'Fundraising paused'),
  funded: bilingual('مموّل', 'Funded'),
  rejected: bilingual('مرفوض', 'Rejected'),
  suspended: bilingual('معلّق', 'Suspended'),
  archived: bilingual('مؤرشف', 'Archived'),
  active: bilingual('نشط', 'Active'),
  inactive: bilingual('غير نشط', 'Inactive'),
  deactivated: bilingual('معطّل', 'Deactivated'),
  open: bilingual('مفتوح', 'Open'),
  in_progress: bilingual('قيد المعالجة', 'In progress'),
  waiting_for_user: bilingual('بانتظار المستخدم', 'Waiting for user'),
  resolved: bilingual('تم الحل', 'Resolved'),
  closed: bilingual('مغلق', 'Closed'),
  accepted: bilingual('مقبول', 'Accepted'),
  declined: bilingual('مرفوض', 'Declined'),
  cancelled: bilingual('ملغى', 'Cancelled'),
}

export const startupStageLabels = {
  idea: bilingual('فكرة', 'Idea'),
  market_research: bilingual('بحث السوق', 'Market research'),
  proof_of_concept: bilingual('إثبات المفهوم', 'Proof of concept'),
  prototype: bilingual('نموذج أولي', 'Prototype'),
  mvp: bilingual('منتج أولي قابل للاستخدام (MVP)', 'Minimum viable product (MVP)'),
  pilot: bilingual('تشغيل تجريبي', 'Pilot'),
  beta_users: bilingual('مستخدمون تجريبيون', 'Beta users'),
  active_users: bilingual('مستخدمون نشطون', 'Active users'),
  early_sales: bilingual('مبيعات أولية', 'Early sales'),
  recurring_revenue: bilingual('إيرادات متكررة', 'Recurring revenue'),
  growth: bilingual('نمو', 'Growth'),
  expansion: bilingual('توسع', 'Expansion'),
  established: bilingual('شركة مستقرة', 'Established'),
}

export const roundTypeLabels = {
  pre_seed: bilingual('ما قبل التأسيس', 'Pre-seed'),
  seed: bilingual('التمويل التأسيسي', 'Seed'),
  series_a: bilingual('الجولة A', 'Series A'),
  series_b: bilingual('الجولة B', 'Series B'),
  bridge: bilingual('جولة جسرية', 'Bridge round'),
  project_finance: bilingual('تمويل مشروع', 'Project finance'),
  equity: bilingual('تمويل مقابل حصة', 'Equity'),
  convertible_note: bilingual('قرض قابل للتحويل', 'Convertible note'),
  debt: bilingual('تمويل بالدين', 'Debt'),
  strategic: bilingual('استثمار استراتيجي', 'Strategic investment'),
  strategic_partnership: bilingual('شراكة استراتيجية', 'Strategic partnership'),
  grant: bilingual('منحة', 'Grant'),
  other: bilingual('أخرى', 'Other'),
}

export const riskLevelLabels = {
  low: bilingual('منخفض', 'Low'),
  medium: bilingual('متوسط', 'Medium'),
  high: bilingual('مرتفع', 'High'),
}

export const customerTypeLabels = {
  b2b: bilingual('شركات إلى شركات (B2B)', 'Business to business (B2B)'),
  b2c: bilingual('شركات إلى أفراد (B2C)', 'Business to consumer (B2C)'),
  b2g: bilingual('شركات إلى جهات حكومية (B2G)', 'Business to government (B2G)'),
  mixed: bilingual('نموذج مختلط', 'Mixed model'),
}

export const operatingScopeLabels = {
  local: bilingual('محلي', 'Local'),
  regional: bilingual('إقليمي', 'Regional'),
  global: bilingual('عالمي', 'Global'),
}

export const legalStatusLabels = {
  not_registered: bilingual('غير مسجل قانونيًا', 'Not registered'),
  in_progress: bilingual('التسجيل قيد الإجراء', 'Registration in progress'),
  registered: bilingual('مسجل قانونيًا', 'Registered'),
}

export const linkTypeLabels = {
  website: bilingual('الموقع الإلكتروني', 'Website'),
  demo: bilingual('نسخة تجريبية', 'Demo'),
  app_store: bilingual('متجر التطبيقات', 'App store'),
  social: bilingual('شبكة اجتماعية', 'Social media'),
  video: bilingual('فيديو', 'Video'),
  repository: bilingual('مستودع الشيفرة', 'Code repository'),
  press: bilingual('تغطية إعلامية', 'Press coverage'),
  other: bilingual('أخرى', 'Other'),
}

export const documentTypeLabels = {
  pitch_deck: bilingual('العرض الاستثماري', 'Pitch deck'),
  feasibility_study: bilingual('دراسة الجدوى', 'Feasibility study'),
  business_plan: bilingual('خطة العمل', 'Business plan'),
  financial_model: bilingual('النموذج المالي', 'Financial model'),
  legal_document: bilingual('مستند قانوني', 'Legal document'),
  company_certificate: bilingual('شهادة تأسيس الشركة', 'Company certificate'),
  commercial_registration: bilingual('السجل التجاري', 'Commercial registration'),
  patent: bilingual('براءة اختراع', 'Patent'),
  product_image: bilingual('صورة المنتج', 'Product image'),
  prototype_image: bilingual('صورة النموذج الأولي', 'Prototype image'),
  contract: bilingual('عقد', 'Contract'),
  letter_of_intent: bilingual('خطاب نوايا', 'Letter of intent'),
  sales_report: bilingual('تقرير مبيعات', 'Sales report'),
  market_research: bilingual('بحث السوق', 'Market research'),
  other: bilingual('أخرى', 'Other'),
}

export const privacyLevelLabels = {
  public: bilingual('عام', 'Public'),
  matched_investors: bilingual('للمستثمرين المتوافقين فقط', 'Matched investors only'),
  access_approval_required: bilingual('يتطلب موافقة للوصول', 'Access approval required'),
  nda_required: bilingual('يتطلب اتفاقية عدم إفصاح', 'NDA required'),
  private: bilingual('خاص', 'Private'),
}

export const termDefinitions = {
  TAM: {
    title: bilingual('إجمالي السوق المتاح', 'Total addressable market'),
    description: bilingual('القيمة الكلية للسوق إذا تمكن المشروع نظريًا من خدمة جميع العملاء المحتملين دون قيود.', 'The total market value if the startup could theoretically serve every potential customer without constraints.'),
  },
  SAM: {
    title: bilingual('السوق المتاح الذي يمكن خدمته', 'Serviceable available market'),
    description: bilingual('الجزء من السوق الكلي الذي يناسب المنتج والموقع والقدرات الحالية للمشروع.', 'The portion of the total market that fits the product, geography, and current delivery capabilities.'),
  },
  SOM: {
    title: bilingual('السوق الممكن الحصول عليه', 'Serviceable obtainable market'),
    description: bilingual('الحصة الواقعية التي يتوقع المشروع اكتسابها خلال فترة محددة وفق موارده ومنافسيه.', 'The realistic share the startup expects to capture within a defined period given its resources and competition.'),
  },
  MVP: {
    title: bilingual('الحد الأدنى من المنتج القابل للاستخدام', 'Minimum viable product'),
    description: bilingual('أبسط نسخة تعمل من المنتج وتسمح باختبار الفكرة مع مستخدمين حقيقيين وجمع ملاحظاتهم.', 'The simplest working product version used to test the idea with real users and collect feedback.'),
  },
  NDA: {
    title: bilingual('اتفاقية عدم الإفصاح', 'Non-disclosure agreement'),
    description: bilingual('اتفاق قانوني يمنع مشاركة المعلومات السرية التي يطلع عليها المستثمر.', 'A legal agreement that prevents disclosure of confidential information shared with an investor.'),
  },
  B2B: {
    title: bilingual('من شركة إلى شركة', 'Business to business'),
    description: bilingual('يبيع المشروع منتجاته أو خدماته لشركات ومؤسسات أخرى.', 'The startup sells products or services to other companies and organizations.'),
  },
  B2C: {
    title: bilingual('من شركة إلى مستهلك', 'Business to consumer'),
    description: bilingual('يبيع المشروع مباشرة للأفراد المستخدمين النهائيين.', 'The startup sells directly to individual end consumers.'),
  },
  B2G: {
    title: bilingual('من شركة إلى حكومة', 'Business to government'),
    description: bilingual('يقدم المشروع منتجات أو خدمات لجهات حكومية أو عامة.', 'The startup provides products or services to government or public-sector entities.'),
  },
}

export function labelFrom(map, value, locale = 'ar') {
  if (value === null || value === undefined || value === '') return '—'
  const item = map[value]
  if (item) return item[locale] ?? item.ar ?? item.en
  return String(value).replaceAll('_', ' ')
}

export function localizedCategory(category, locale = 'ar') {
  if (!category) return '—'
  return locale === 'ar'
    ? (category.name_ar || category.name_en || category.name || '—')
    : (category.name_en || category.name_ar || category.name || '—')
}

export function flattenCategories(categories = [], depth = 0) {
  return categories.flatMap((category) => [
    { ...category, depth },
    ...flattenCategories(category.children || [], depth + 1),
  ])
}
