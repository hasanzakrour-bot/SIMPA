import { Link } from 'react-router-dom'
import { useLocale } from '../contexts/LocaleContext'

export function HomePage() {
  const locale = useLocale()
  const pillars = locale.t('public.how.pillars')

  return <>
    <section className="hero">
      <div className="container hero-grid">
        <div className="hero-copy">
          <span className="eyebrow">{locale.t('public.hero.eyebrow')}</span>
          <h1>{locale.t('public.hero.title')}</h1>
          <p>{locale.t('public.hero.description')}</p>
          <div className="hero-actions"><Link className="button button-primary button-large" to="/register?role=startup_owner">{locale.t('public.hero.ownerCta')}</Link><Link className="button button-secondary button-large" to="/register?role=investor">{locale.t('public.hero.investorCta')}</Link></div>
          <div className="trust-row"><span>{locale.t('public.hero.trust1')}</span><span>{locale.t('public.hero.trust2')}</span><span>{locale.t('public.hero.trust3')}</span></div>
        </div>
        <aside className="platform-panel">
          <div className="panel-header"><div><span>{locale.t('public.readiness.eyebrow')}</span><strong>{locale.t('public.readiness.title')}</strong></div><span className="status-badge">{locale.t('public.readiness.badge')}</span></div>
          <div className="metric-strip"><div><strong>88%</strong><span>{locale.t('public.readiness.expectedMatch')}</span></div><div><strong>100%</strong><span>{locale.t('public.readiness.sector')}</span></div><div><strong>90%</strong><span>{locale.t('public.readiness.budget')}</span></div></div>
          <div className="process-list"><div className="process-item active"><span>01</span><div><strong>{locale.t('public.readiness.step1')}</strong><small>{locale.t('public.readiness.step1Description')}</small></div></div><div className="process-item active"><span>02</span><div><strong>{locale.t('public.readiness.step2')}</strong><small>{locale.t('public.readiness.step2Description')}</small></div></div><div className="process-item"><span>03</span><div><strong>{locale.t('public.readiness.step3')}</strong><small>{locale.t('public.readiness.step3Description')}</small></div></div><div className="process-item"><span>04</span><div><strong>{locale.t('public.readiness.step4')}</strong><small>{locale.t('public.readiness.step4Description')}</small></div></div></div>
        </aside>
      </div>
    </section>
    <section className="section" id="how-it-works"><div className="container"><div className="section-heading"><span className="eyebrow">{locale.t('public.how.eyebrow')}</span><h2>{locale.t('public.how.title')}</h2></div><div className="pillar-grid">{pillars.map((pillar, index) => <article className="pillar-card" key={pillar.title}><span className="card-index">0{index + 1}</span><h3>{pillar.title}</h3><p>{pillar.description}</p></article>)}</div></div></section>
    <section className="section trust-section" id="trust"><div className="container trust-layout"><div><span className="eyebrow">{locale.t('public.trustSection.eyebrow')}</span><h2>{locale.t('public.trustSection.title')}</h2></div><div className="trust-list"><p>{locale.t('public.trustSection.item1')}</p><p>{locale.t('public.trustSection.item2')}</p><p>{locale.t('public.trustSection.item3')}</p></div></div></section>
  </>
}
