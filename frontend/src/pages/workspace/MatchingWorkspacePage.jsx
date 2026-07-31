import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import {
  ArrowLeft,
  ArrowRight,
  CheckCircle2,
  CircleAlert,
  Layers3,
  MapPin,
  RefreshCw,
  Sparkles,
  Target,
  WalletCards,
} from 'lucide-react'
import { Link } from 'react-router-dom'
import { EmptyState, WorkspaceHeader } from '../../components/WorkspaceUi'
import { useBilingual } from '../../hooks/useBilingual'
import { workflowService } from '../../services/workflowService'
import { labelFrom, localizedCategory, startupStageLabels } from '../../utils/domainLabels'

const criterionLabels = {
  category: { ar: 'توافق المجال', en: 'Sector fit' },
  stage: { ar: 'توافق المرحلة', en: 'Stage fit' },
  amount: { ar: 'توافق المبلغ', en: 'Amount fit' },
  deal_terms: { ar: 'توافق شروط الصفقة', en: 'Deal terms fit' },
  location: { ar: 'توافق الموقع', en: 'Location fit' },
  traction: { ar: 'توافق مؤشرات التقدم', en: 'Traction fit' },
  team: { ar: 'توافق الفريق', en: 'Team fit' },
  risk_conditions: { ar: 'توافق المخاطر والشروط', en: 'Risk and conditions fit' },
  strategic_value: { ar: 'القيمة الاستراتيجية', en: 'Strategic value' },
}

export function MatchingWorkspacePage() {
  const { bi, locale } = useBilingual()
  const Arrow = locale === 'ar' ? ArrowLeft : ArrowRight
  const client = useQueryClient()
  const query = useQuery({ queryKey: ['matches'], queryFn: workflowService.matches })
  const recalculate = useMutation({
    mutationFn: workflowService.recalculateMatches,
    onSuccess: () => client.invalidateQueries({ queryKey: ['matches'] }),
  })
  const rows = Array.isArray(query.data) ? query.data : query.data?.data ?? []

  return <div className="workspace-page">
    <WorkspaceHeader
      titleAr="المشاريع المتوافقة مع اهتماماتك"
      titleEn="Startups aligned with your preferences"
      descriptionAr="تعتمد النتيجة على المجال أولًا، ثم المرحلة والمبلغ والنسبة والموقع والمؤشرات والفريق والمخاطر. يمكنك رؤية درجة كل معيار بوضوح."
      descriptionEn="Results start with sector fit, then stage, amount, ownership, location, traction, team, and risk. Each criterion is shown clearly."
      actions={<button className="button button-primary" onClick={() => recalculate.mutate()} disabled={recalculate.isPending}>
        <RefreshCw className={recalculate.isPending ? 'spin' : ''} size={17}/>{bi('إعادة احتساب المطابقة', 'Recalculate matches')}
      </button>}
    />

    {rows.length ? <div className="match-card-grid">
      {rows.map((row) => <MatchCard key={row.id} row={row} bi={bi} locale={locale} Arrow={Arrow}/>)}
    </div> : !query.isLoading && <EmptyState
      title={bi('لا توجد نتائج مطابقة بعد', 'No match results yet')}
      description={bi('حدد مجالات اهتمامك وبقية شروط الاستثمار، ثم أعد احتساب النتائج.', 'Define preferred sectors and investment criteria, then recalculate matches.')}
      action={<Link className="button button-primary" to="/app/investor/preferences">{bi('تحديد الاهتمامات', 'Set preferences')}</Link>}
    />}
  </div>
}

function MatchCard({ row, bi, locale, Arrow }) {
  const project = row.project || {}
  const funding = project.funding || {}
  const category = project.primary_category
  const categoryDetail = (row.details || []).find((detail) => detail.criterion === 'category')

  return <article className={`match-card ${row.is_eligible ? 'eligible' : 'ineligible'}`}>
    <div className="match-score"><span>{Math.round(row.score)}%</span><small>{row.is_eligible ? bi('مؤهل', 'Eligible') : bi('غير مؤهل', 'Not eligible')}</small></div>
    <div className="match-card-body">
      <div className="match-title">
        <div><span>{localizedCategory(category, locale)}</span><h2>{locale === 'ar' ? (project.name_ar || project.name_en) : (project.name_en || project.name_ar)}</h2></div>
        {row.is_eligible ? <CheckCircle2/> : <CircleAlert/>}
      </div>

      <div className="match-facts">
        <span><Layers3/>{labelFrom(startupStageLabels, project.stage, locale)}</span>
        <span><MapPin/>{locale === 'ar' ? (project.location?.country_name_ar || '—') : (project.location?.country_name_en || '—')}</span>
        <span><WalletCards/>{funding.amount_requested ? `${Number(funding.amount_requested).toLocaleString(locale === 'ar' ? 'ar' : 'en')} ${funding.currency}` : '—'}</span>
        <span><Sparkles/>{funding.equity_offered_percentage ? `${funding.equity_offered_percentage}%` : '—'}</span>
      </div>

      {categoryDetail && <div className="sector-match-summary">
        <div><Target/><strong>{bi('توافق المجال', 'Sector fit')}</strong><span>{Math.round(categoryDetail.raw_score)}%</span></div>
        <p>{locale === 'ar' ? categoryDetail.explanation_ar : categoryDetail.explanation_en}</p>
      </div>}

      <div className="criterion-score-grid">
        {(row.details || []).map((detail) => <div key={detail.criterion} className={`criterion-score criterion-${detail.status || 'neutral'}`}>
          <span>{criterionLabels[detail.criterion]?.[locale] || String(detail.criterion || '').replaceAll('_', ' ')}</span>
          <strong>{Math.round(detail.raw_score)}%</strong>
        </div>)}
      </div>

      <div className="match-explanation">
        <strong>{bi('أسباب التوافق', 'Why it matches')}</strong>
        {(row.strengths || []).slice(0, 3).map((item, index) => <p key={index}><CheckCircle2/>{readText(item, locale)}</p>)}
        {(row.weaknesses || []).slice(0, 2).map((item, index) => <p className="weakness" key={`weakness-${index}`}><CircleAlert/>{readText(item, locale)}</p>)}
      </div>

      {row.exclusion_reasons?.length > 0 && <div className="exclusion-box">
        <strong>{bi('أسباب الاستبعاد', 'Exclusion reasons')}</strong>
        {row.exclusion_reasons.map((item, index) => <span key={index}>{readText(item, locale)}</span>)}
      </div>}

      <div className="match-card-actions">
        <Link className="button button-secondary" to={`/app/investments?project=${project.id}`}>
          {bi('فتح مسار الاستثمار', 'Open investment workflow')}<Arrow size={17}/>
        </Link>
      </div>
    </div>
  </article>
}

function readText(value, locale) {
  if (typeof value === 'string') return value
  if (!value) return ''
  return locale === 'ar'
    ? (value.label_ar || value.message_ar || value.label || JSON.stringify(value))
    : (value.label_en || value.message_en || value.label || JSON.stringify(value))
}
