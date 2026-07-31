import { CheckCircle2, CircleAlert, Loader2 } from 'lucide-react'
import { useBilingual } from '../hooks/useBilingual'
import { labelFrom, statusLabels } from '../utils/domainLabels'

export function WorkspaceHeader({ eyebrow = 'SIMPA WORKSPACE', titleAr, titleEn, descriptionAr, descriptionEn, actions }) {
  const { bi } = useBilingual()
  return <header className="workspace-header">
    <div className="workspace-header-copy"><span>{eyebrow}</span><h1>{bi(titleAr, titleEn)}</h1><p>{bi(descriptionAr, descriptionEn)}</p></div>
    {actions && <div className="workspace-actions">{actions}</div>}
  </header>
}

export function MetricCard({ label, value, hint, icon: Icon }) {
  return <article className="metric-card"><div className="metric-card-heading">{Icon && <Icon size={18}/>}<span>{label}</span></div><strong>{value ?? '—'}</strong>{hint && <small>{hint}</small>}</article>
}

export function StatusBadge({ value, labels = {} }) {
  const { locale } = useBilingual()
  const normalized = value || 'unknown'
  const translated = labels[normalized] || labelFrom(statusLabels, normalized, locale)
  return <span className={`status-badge status-${String(normalized).replaceAll('_','-')}`}>{translated}</span>
}

export function CompletionBar({ value = 0, label }) {
  const safe = Math.max(0, Math.min(100, Number(value) || 0))
  return <div className="completion-block"><div><span>{label}</span><strong>{safe}%</strong></div><progress max="100" value={safe}/></div>
}

export function DataTable({ columns, rows, empty }) {
  if (!rows?.length) return <EmptyState title={empty}/>
  return <div className="table-wrap"><table className="compact-table"><thead><tr>{columns.map((c) => <th key={c.key}>{c.label}</th>)}</tr></thead><tbody>{rows.map((row, index) => <tr key={row.id ?? index}>{columns.map((c) => <td key={c.key}>{c.render ? c.render(row) : row[c.key] ?? '—'}</td>)}</tr>)}</tbody></table></div>
}

export function WorkspacePanel({ title, description, children, actions, className = '' }) {
  return <section className={`workspace-panel ${className}`}><header><div><h2>{title}</h2>{description && <p>{description}</p>}</div>{actions}</header>{children}</section>
}

export function EmptyState({ title, description, action }) {
  return <div className="workspace-empty"><CircleAlert size={22}/><strong>{title}</strong>{description && <p>{description}</p>}{action}</div>
}

export function InlineNotice({ type = 'success', children }) {
  const Icon = type === 'success' ? CheckCircle2 : CircleAlert
  return <div className={`inline-notice notice-${type}`}><Icon size={18}/><span>{children}</span></div>
}

export function SubmitButton({ pending, children, className = '', type = 'submit', ...props }) {
  return <button type={type} className={`button button-primary ${className}`} disabled={pending || props.disabled} {...props}>{pending && <Loader2 className="spin" size={17}/>}<span>{children}</span></button>
}

export function FormField({ label, hint, error, children, wide = false }) {
  return <label className={`form-field ${wide ? 'field-wide' : ''}`}><span>{label}</span>{children}{hint && <small>{hint}</small>}{error && <em>{Array.isArray(error) ? error[0] : error}</em>}</label>
}

export function JsonPreview({ value }) { return <pre className="json-preview">{JSON.stringify(value, null, 2)}</pre> }
