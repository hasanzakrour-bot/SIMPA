const pillars = [
  {
    title: 'مطابقة قابلة للتفسير',
    description: 'درجة توافق واضحة مبنية على المجال والمرحلة والميزانية والموقع والشروط الاستثمارية.',
  },
  {
    title: 'تفاوض منظم',
    description: 'اهتمامات وعروض وعروض مقابلة وسجل كامل لا يمكن تعديله بعد الإرسال.',
  },
  {
    title: 'خصوصية حسب الصلاحية',
    description: 'غرف بيانات وطلبات وصول وتسجيل لعمليات فتح الملفات الحساسة وتنزيلها.',
  },
]

export function HomePage() {
  return (
    <>
      <section className="hero">
        <div className="container hero-grid">
          <div className="hero-copy">
            <span className="eyebrow">SIMPA INVESTMENT NETWORK</span>
            <h1>نربط المشروع المناسب بالمستثمر المناسب.</h1>
            <p>
              منصة استثمار رقمية تنظّم رحلة المشروع من التحقق والمراجعة، مرورًا بالمطابقة والتفاوض،
              وصولًا إلى إغلاق الصفقة ومتابعة الاستثمار.
            </p>
            <div className="hero-actions">
              <button className="button button-primary button-large" type="button">سجّل مشروعك</button>
              <button className="button button-secondary button-large" type="button">استكشف فرص الاستثمار</button>
            </div>
            <div className="trust-row" aria-label="خصائص المنصة">
              <span>مطابقة موزونة</span>
              <span>صلاحيات دقيقة</span>
              <span>تفاوض موثّق</span>
            </div>
          </div>

          <aside className="platform-panel" aria-label="ملخص رحلة الاستثمار">
            <div className="panel-header">
              <div>
                <span>Investment Readiness</span>
                <strong>جاهزية المشروع للاستثمار</strong>
              </div>
              <span className="status-badge">قيد المطابقة</span>
            </div>

            <div className="score-row">
              <div>
                <strong>88%</strong>
                <span>توافق متوقع</span>
              </div>
              <div className="score-details">
                <span><b>100%</b> المجال</span>
                <span><b>90%</b> الميزانية</span>
                <span><b>80%</b> النسبة</span>
              </div>
            </div>

            <div className="process-list">
              <div className="process-item active"><span>01</span><div><strong>التحقق والمراجعة</strong><small>الهوية والوثائق والمشروع</small></div></div>
              <div className="process-item active"><span>02</span><div><strong>المطابقة</strong><small>نتيجة مفهومة وقابلة للتعديل</small></div></div>
              <div className="process-item"><span>03</span><div><strong>الاهتمام والتفاوض</strong><small>عروض محفوظة بالإصدارات</small></div></div>
              <div className="process-item"><span>04</span><div><strong>الصفقة</strong><small>Due Diligence حتى الإغلاق</small></div></div>
            </div>
          </aside>
        </div>
      </section>

      <section className="section" id="foundation">
        <div className="container">
          <div className="section-heading">
            <span className="eyebrow">FOUNDATION</span>
            <h2>بنية مصممة لصفقات حقيقية، لا لعرض تجريبي.</h2>
          </div>
          <div className="pillar-grid">
            {pillars.map((pillar) => (
              <article className="pillar-card" key={pillar.title}>
                <h3>{pillar.title}</h3>
                <p>{pillar.description}</p>
              </article>
            ))}
          </div>
        </div>
      </section>
    </>
  )
}
