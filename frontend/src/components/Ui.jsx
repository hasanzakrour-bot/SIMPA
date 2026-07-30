import { useTranslation } from 'react-i18next'

export function PageLoader({ label }) {
  const { t } = useTranslation()
  return <div className="page-loader"><span className="spinner" aria-hidden="true" /><p>{label || t('common.loading')}</p></div>
}

export function InlineLoader() {
  const { t } = useTranslation()
  return <span className="spinner spinner-small" aria-label={t('common.loading')} />
}

export function Alert({ type = 'info', children, onClose }) {
  const { t } = useTranslation()
  if (!children) return null
  return <div className={`alert alert-${type}`} role="alert"><span>{children}</span>{onClose && <button type="button" onClick={onClose} aria-label={t('common.close')}>×</button>}</div>
}

export function FormField({ label, error, hint, required, children, className = '' }) {
  return (
    <label className={`form-field ${className}`}>
      <span className="field-label">{label}{required && <b aria-hidden="true">*</b>}</span>
      {children}
      {hint && !error && <small className="field-hint">{hint}</small>}
      {error && <small className="field-error">{Array.isArray(error) ? error[0] : error}</small>}
    </label>
  )
}

export function PageHeader({ eyebrow, title, description, actions }) {
  return <header className="page-header"><div><span className="eyebrow">{eyebrow}</span><h1>{title}</h1>{description && <p>{description}</p>}</div>{actions && <div className="page-actions">{actions}</div>}</header>
}

export function CompletionBar({ value = 0, label }) {
  const { t } = useTranslation()
  const safe = Math.min(100, Math.max(0, Number(value) || 0))
  return <div className="completion"><div className="completion-row"><span>{label || t('common.completion')}</span><strong>{safe}%</strong></div><div className="progress-track"><span style={{ width: `${safe}%` }} /></div></div>
}

export function StatusBadge({ status }) {
  const { t } = useTranslation()
  return <span className={`status status-${status || 'neutral'}`}>{status ? t(`status.${status}`, { defaultValue: status }) : t('common.notSpecified')}</span>
}

export function EmptyState({ title, description, action }) {
  return <div className="empty-state"><div className="empty-icon">—</div><h3>{title}</h3><p>{description}</p>{action}</div>
}

export function ErrorState({ message, onRetry }) {
  const { t } = useTranslation()
  return <div className="empty-state error-state"><div className="empty-icon">!</div><h3>{t('common.errorTitle')}</h3><p>{message || t('common.loadError')}</p>{onRetry && <button className="button button-secondary" type="button" onClick={onRetry}>{t('common.retry')}</button>}</div>
}
