import { useState } from 'react'
import { useTranslation } from 'react-i18next'

export function TagInput({ value = [], onChange, placeholder, max = 50 }) {
  const [draft, setDraft] = useState('')
  const { t } = useTranslation()

  const add = () => {
    const item = draft.trim()
    if (!item || value.includes(item) || value.length >= max) return
    onChange([...value, item])
    setDraft('')
  }

  return <div className="tag-input">
    <div className="tag-list">
      {value.map((item) => <span className="tag" key={item}>{item}<button type="button" aria-label={t('common.remove', { item })} onClick={() => onChange(value.filter((current) => current !== item))}>×</button></span>)}
    </div>
    <input value={draft} placeholder={placeholder || t('common.typeAndEnter')} onChange={(event) => setDraft(event.target.value)} onKeyDown={(event) => {
      if (event.key === 'Enter' || event.key === ',') { event.preventDefault(); add() }
    }} onBlur={add} />
  </div>
}
