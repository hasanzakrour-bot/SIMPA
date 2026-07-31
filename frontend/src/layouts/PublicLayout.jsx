import { useState } from 'react'
import { Download, Headphones, Menu, X } from 'lucide-react'
import { Link, NavLink, Outlet } from 'react-router-dom'
import { Logo } from '../components/Logo'
import { useAuth } from '../contexts/AuthContext'
import { useBilingual } from '../hooks/useBilingual'

export function PublicLayout() {
  const [open, setOpen] = useState(false)
  const auth = useAuth()
  const { bi, locale, toggleLocale } = useBilingual()
  const links = [
    ['/', bi('الرئيسية','Home')],
    ['/how-it-works', bi('كيف تعمل المنصة','How it works')],
    ['/trust-transparency', bi('الأمان والشفافية','Trust & transparency')],
    ['/support', bi('الدعم','Support')],
  ]
  return <div className="public-shell">
    <header className="site-header"><div className="container header-content">
      <Logo/>
      <button className="public-menu-button" type="button" onClick={()=>setOpen(!open)} aria-label={bi('فتح القائمة','Open menu')}>{open?<X/>:<Menu/>}</button>
      <nav className={`main-nav ${open?'main-nav-open':''}`} aria-label={bi('التنقل الرئيسي','Main navigation')}>
        {links.map(([to,label])=><NavLink key={to} to={to} end={to==='/'} onClick={()=>setOpen(false)}>{label}</NavLink>)}
      </nav>
      <div className="header-actions">
        <Link className="button button-ghost button-icon" to="/download"><Download size={17}/>{bi('تنزيل التطبيق','Download app')}</Link>
        <button className="language-button" type="button" onClick={toggleLocale}>{locale==='ar'?'EN':'عربي'}</button>
        {auth.isAuthenticated?<Link className="button button-primary" to="/app">{bi('لوحة التحكم','Dashboard')}</Link>:<><Link className="button button-ghost" to="/login">{bi('دخول','Login')}</Link><Link className="button button-primary" to="/register">{bi('ابدأ الآن','Get started')}</Link></>}
      </div>
    </div></header>
    <main><Outlet/></main>
    <footer className="site-footer"><div className="container footer-grid"><div><Logo/><p>{bi('بنية موحدة لعرض المشاريع، المطابقة، التفاوض والعناية الواجبة.','One operating layer for startup profiles, matching, negotiation and due diligence.')}</p></div><div><strong>{bi('المنصة','Platform')}</strong><Link to="/how-it-works">{bi('كيف تعمل','How it works')}</Link><Link to="/trust-transparency">{bi('الأمان والشفافية','Trust & transparency')}</Link></div><div><strong>{bi('المساعدة','Help')}</strong><Link to="/support"><Headphones size={15}/>{bi('مركز الدعم','Support center')}</Link><Link to="/download"><Download size={15}/>{bi('تطبيق الهاتف','Mobile app')}</Link></div></div><div className="container footer-bottom"><span>© {new Date().getFullYear()} SIMPA</span><span>{bi('Startup Investor Matching Platform','Startup Investor Matching Platform')}</span></div></footer>
  </div>
}
