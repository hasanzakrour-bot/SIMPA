import { Link, Outlet } from 'react-router-dom'

export function PublicLayout() {
  return (
    <div className="app-shell">
      <header className="site-header">
        <div className="container header-content">
          <Link className="brand" to="/" aria-label="SIMPA الرئيسية">
            <span className="brand-mark">S</span>
            <span>
              <strong>SIMPA</strong>
              <small>Startup Investor Matching Platform</small>
            </span>
          </Link>

          <nav className="main-nav" aria-label="التنقل الرئيسي">
            <a href="#how-it-works">كيف تعمل المنصة</a>
            <a href="#roles">لمن صُممت</a>
            <a href="#foundation">بنية المنصة</a>
          </nav>

          <div className="header-actions">
            <button className="button button-ghost" type="button">تسجيل الدخول</button>
            <button className="button button-primary" type="button">إنشاء حساب</button>
          </div>
        </div>
      </header>

      <main>
        <Outlet />
      </main>

      <footer className="site-footer">
        <div className="container footer-content">
          <span>© 2026 SIMPA</span>
          <span>منصة مطابقة المستثمرين بالمشاريع الناشئة</span>
        </div>
      </footer>
    </div>
  )
}
