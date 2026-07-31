import { CircleHelp } from 'lucide-react'
import { useBilingual } from '../hooks/useBilingual'
import { termDefinitions } from '../utils/domainLabels'

export function TermHelp({ code, compact = false }) {
  const { locale } = useBilingual()
  const definition = termDefinitions[code]
  if (!definition) return <span>{code}</span>

  const title = definition.title[locale] ?? definition.title.ar
  const description = definition.description[locale] ?? definition.description.ar

  return <span className={`term-help ${compact ? 'term-help-compact' : ''}`} tabIndex="0">
    <span className="term-help-label">{compact ? code : `${title} (${code})`}</span>
    <CircleHelp size={15} aria-hidden="true"/>
    <span className="term-help-popover" role="tooltip">
      <strong>{title} ({code})</strong>
      <small>{description}</small>
    </span>
  </span>
}
