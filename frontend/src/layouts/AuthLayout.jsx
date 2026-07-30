import { Outlet } from 'react-router-dom'
import { Logo } from '../components/Logo'
import { useLocale } from '../contexts/LocaleContext'

export function AuthLayout() {
  const locale = useLocale()
  return <div className="auth-shell">
    <aside className="auth-intro">
      <Logo />
      <div className="auth-intro-copy">
        <span className="eyebrow">{locale.t('authLayout.eyebrow')}</span>
        <h1>{locale.t('authLayout.title')}</h1>
        <p>{locale.t('authLayout.description')}</p>
        <div className="auth-facts"><div><strong>01</strong><span>{locale.t('authLayout.fact1')}</span></div><div><strong>02</strong><span>{locale.t('authLayout.fact2')}</span></div><div><strong>03</strong><span>{locale.t('authLayout.fact3')}</span></div></div>
      </div>
      <small>SIMPA · Startup Investor Matching Platform</small>
    </aside>
    <main className="auth-main">
      <button className="language-button auth-language-switch" type="button" onClick={locale.toggleLocale} aria-label={locale.t('authLayout.languageAria')}>{locale.locale === 'ar' ? 'EN' : 'عربي'}</button>
      <Outlet />
    </main>
  </div>
}
