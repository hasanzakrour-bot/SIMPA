import { Link, NavLink, Outlet } from 'react-router-dom'
import { Logo } from '../components/Logo'
import { useAuth } from '../contexts/AuthContext'
import { useLocale } from '../contexts/LocaleContext'

export function PublicLayout() {
  const auth = useAuth()
  const locale = useLocale()
  return <div className="public-shell">
    <header className="site-header">
      <div className="container header-content">
        <Logo />
        <nav className="main-nav" aria-label={locale.t('public.navAria')}>
          <NavLink to="/">{locale.t('public.home')}</NavLink>
          <a href="/#how-it-works">{locale.t('public.how.eyebrow')}</a>
          <a href="/#trust">{locale.t('public.trust')}</a>
        </nav>
        <div className="header-actions">
          <button className="language-button" type="button" onClick={locale.toggleLocale} aria-label={locale.t('authLayout.languageAria')}>{locale.locale === 'ar' ? 'EN' : 'عربي'}</button>
          {auth.isAuthenticated ? <Link className="button button-primary" to="/app">{locale.t('public.dashboard')}</Link> : <>
            <Link className="button button-ghost" to="/login">{locale.t('public.login')}</Link>
            <Link className="button button-primary" to="/register">{locale.t('public.register')}</Link>
          </>}
        </div>
      </div>
    </header>
    <main><Outlet /></main>
    <footer className="site-footer"><div className="container footer-content"><Logo compact /><p>{locale.t('public.footer')}</p></div></footer>
  </div>
}
