import { useBilingual } from '../hooks/useBilingual'

export function WorkspaceHeader({ titleAr, titleEn, descriptionAr, descriptionEn, actions }) {
  const { bi } = useBilingual()
  return <header className="workspace-header"><div><span>SIMPA WORKSPACE</span><h1>{bi(titleAr, titleEn)}</h1><p>{bi(descriptionAr, descriptionEn)}</p></div>{actions && <div className="workspace-actions">{actions}</div>}</header>
}

export function MetricCard({ label, value, hint }) {
  return <article className="metric-card"><span>{label}</span><strong>{value ?? '—'}</strong>{hint && <small>{hint}</small>}</article>
}

export function DataTable({ columns, rows, empty }) {
  if (!rows?.length) return <div className="workspace-empty">{empty}</div>
  return <div className="table-wrap"><table className="compact-table"><thead><tr>{columns.map((c) => <th key={c.key}>{c.label}</th>)}</tr></thead><tbody>{rows.map((row, index) => <tr key={row.id ?? index}>{columns.map((c) => <td key={c.key}>{c.render ? c.render(row) : row[c.key] ?? '—'}</td>)}</tr>)}</tbody></table></div>
}

export function WorkspacePanel({ title, children, actions }) {
  return <section className="workspace-panel"><header><h2>{title}</h2>{actions}</header>{children}</section>
}

export function JsonPreview({ value }) {
  return <pre className="json-preview">{JSON.stringify(value, null, 2)}</pre>
}
