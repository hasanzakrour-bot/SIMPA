import { Link } from 'react-router-dom'
import { useLocale } from '../contexts/LocaleContext'

export function NotFoundPage() {
  const locale = useLocale()
  return <main className="not-found"><span className="eyebrow">404 · {locale.t('notFound.eyebrow')}</span><h1>{locale.t('notFound.title')}</h1><p>{locale.t('notFound.description')}</p><Link className="button button-primary" to="/">{locale.t('notFound.home')}</Link></main>
}
