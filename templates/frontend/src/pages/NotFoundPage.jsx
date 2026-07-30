import { Link } from 'react-router-dom'

export function NotFoundPage() {
  return (
    <section className="not-found">
      <div className="container narrow-container">
        <span className="eyebrow">404</span>
        <h1>الصفحة غير موجودة</h1>
        <p>تحقق من الرابط أو عد إلى الصفحة الرئيسية.</p>
        <Link className="button button-primary" to="/">العودة إلى الرئيسية</Link>
      </div>
    </section>
  )
}
