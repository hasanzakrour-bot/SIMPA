import { Link } from 'react-router-dom'
import { useTranslation } from 'react-i18next'

export function Logo({ compact = false }) {
  const { t } = useTranslation()
  return (
    <Link className="brand" to="/" aria-label={t('brand.homeAria')}>
      <span className="brand-mark">S</span>
      {!compact && <span className="brand-copy"><strong>SIMPA</strong><small>{t('brand.tagline')}</small></span>}
    </Link>
  )
}
