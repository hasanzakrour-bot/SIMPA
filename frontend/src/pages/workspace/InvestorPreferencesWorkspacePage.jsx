import { useEffect, useMemo, useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import {
  ArrowDown,
  ArrowUp,
  Ban,
  BriefcaseBusiness,
  Check,
  CircleDollarSign,
  Save,
  ShieldCheck,
  SlidersHorizontal,
  Target,
} from 'lucide-react'
import { FormField, InlineNotice, SubmitButton, WorkspaceHeader, WorkspacePanel } from '../../components/WorkspaceUi'
import { TermHelp } from '../../components/TermHelp'
import { useBilingual } from '../../hooks/useBilingual'
import { getApiError } from '../../services/apiClient'
import { workflowService } from '../../services/workflowService'
import {
  flattenCategories,
  labelFrom,
  localizedCategory,
  riskLevelLabels,
} from '../../utils/domainLabels'

const blank = {
  available_amount: '',
  currency: 'USD',
  min_investment_per_project: '',
  max_investment_per_project: '',
  target_projects_count: '',
  remaining_amount: '',
  investment_frequency: '',
  can_co_invest: true,
  can_lead_round: false,
  needs_co_investors: false,
  accepts_remote_projects: true,
  accepts_international_projects: false,
  preferred_team_size_min: '',
  preferred_team_size_max: '',
  min_completion_percentage: 0,
  min_annual_revenue: '',
  min_customers: '',
  min_growth_rate: '',
  requires_mvp: false,
  requires_sales: false,
  requires_registered_company: false,
  target_ownership_percentage: '',
  min_ownership_percentage: '',
  max_ownership_percentage: '',
  ownership_negotiable: true,
  min_valuation: '',
  max_valuation: '',
  risk_level: 'medium',
  expected_payback_months: '',
  expected_holding_years: '',
  expected_return_percentage: '',
  exit_strategy: '',
  cares_about_impact: false,
  board_seat_required: false,
  voting_rights_required: false,
  decision_participation_required: false,
  offers_mentorship: false,
  offers_network_access: false,
  offers_technical_support: false,
  offers_marketing_support: false,
  offers_legal_support: false,
  exclude_without_mvp: false,
  exclude_without_sales: false,
  exclude_above_budget: true,
  exclude_below_ownership: false,
  exclude_non_negotiable: false,
  exclude_unregistered_company: false,
  excluded_risk_levels: [],
  preferred_category_ids: [],
  excluded_category_ids: [],
  preferred_stages: [],
  preferred_funding_types: [],
}

export function InvestorPreferencesWorkspacePage() {
  const { bi, locale } = useBilingual()
  const client = useQueryClient()
  const [form, setForm] = useState(blank)
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')

  const preferenceQuery = useQuery({ queryKey: ['preferences'], queryFn: workflowService.preferences })
  const optionsQuery = useQuery({ queryKey: ['preference-options'], queryFn: workflowService.preferenceOptions })
  const categoriesQuery = useQuery({ queryKey: ['categories'], queryFn: workflowService.categories })

  const categories = useMemo(() => {
    const rows = Array.isArray(categoriesQuery.data) ? categoriesQuery.data : categoriesQuery.data?.data ?? []
    return flattenCategories(rows)
  }, [categoriesQuery.data])

  useEffect(() => {
    if (!preferenceQuery.data) return
    const preference = preferenceQuery.data
    setForm({
      ...blank,
      ...preference.capacity,
      ...preference.project_requirements,
      ...preference.deal_terms,
      ...preference.strategic_value,
      ...preference.exclusion_rules,
      preferred_category_ids: (preference.preferred_categories || [])
        .sort((left, right) => (left.priority || 0) - (right.priority || 0))
        .map((category) => category.id),
      excluded_category_ids: (preference.excluded_categories || []).map((category) => category.id),
      preferred_stages: (preference.preferred_stages || [])
        .sort((left, right) => (left.priority || 0) - (right.priority || 0))
        .map((stage) => stage.value),
      preferred_funding_types: (preference.preferred_funding_types || [])
        .sort((left, right) => (left.priority || 0) - (right.priority || 0))
        .map((type) => type.value),
    })
  }, [preferenceQuery.data])

  const save = useMutation({
    mutationFn: () => workflowService.savePreferences(clean(form)),
    onSuccess: () => {
      setMessage(bi('تم حفظ اهتماماتك وإرسالها إلى محرك المطابقة.', 'Your preferences were saved and sent to the matching engine.'))
      setError('')
      client.invalidateQueries({ queryKey: ['preferences'] })
      client.invalidateQueries({ queryKey: ['matches'] })
    },
    onError: (requestError) => {
      setError(getApiError(requestError))
      setMessage('')
    },
  })

  const set = (key, value) => setForm((current) => ({ ...current, [key]: value }))

  const togglePreferredCategory = (categoryId) => {
    const id = Number(categoryId)
    const current = form.preferred_category_ids.map(Number)
    const next = current.includes(id) ? current.filter((value) => value !== id) : [...current, id]
    setForm((state) => ({
      ...state,
      preferred_category_ids: next,
      excluded_category_ids: state.excluded_category_ids.map(Number).filter((value) => value !== id),
    }))
  }

  const toggleExcludedCategory = (categoryId) => {
    const id = Number(categoryId)
    const current = form.excluded_category_ids.map(Number)
    const next = current.includes(id) ? current.filter((value) => value !== id) : [...current, id]
    setForm((state) => ({
      ...state,
      excluded_category_ids: next,
      preferred_category_ids: state.preferred_category_ids.map(Number).filter((value) => value !== id),
    }))
  }

  const toggleArrayValue = (key, value) => {
    const current = form[key] || []
    set(key, current.includes(value) ? current.filter((item) => item !== value) : [...current, value])
  }

  const movePreferred = (index, direction) => {
    const target = index + direction
    if (target < 0 || target >= form.preferred_category_ids.length) return
    const next = [...form.preferred_category_ids]
    ;[next[index], next[target]] = [next[target], next[index]]
    set('preferred_category_ids', next)
  }

  const categoryById = useMemo(
    () => new Map(categories.map((category) => [Number(category.id), category])),
    [categories],
  )

  const options = optionsQuery.data || {}
  const completion = preferenceQuery.data?.completion_percentage ?? 0

  return <div className="workspace-page">
    <WorkspaceHeader
      titleAr="اهتمامات المستثمر ومعايير الاختيار"
      titleEn="Investor interests and selection criteria"
      descriptionAr="حدد المجالات التي تريد الاستثمار فيها، ميزانيتك، المرحلة المناسبة، والنسبة المقبولة. يقارن النظام هذه البيانات بملفات المشاريع المنشورة."
      descriptionEn="Define preferred sectors, budget, startup stage, and ownership range. The platform compares them with published startup profiles."
      actions={<div className="preference-score"><Target/><span>{bi('اكتمال المعايير', 'Criteria completion')}</span><strong>{completion}%</strong></div>}
    />

    {message && <InlineNotice>{message}</InlineNotice>}
    {error && <InlineNotice type="error">{error}</InlineNotice>}

    <div className="criteria-overview">
      <article><CircleDollarSign/><div><span>{bi('الميزانية المتاحة', 'Available capital')}</span><strong>{form.available_amount || '—'} {form.currency}</strong></div></article>
      <article><BriefcaseBusiness/><div><span>{bi('نطاق الاستثمار', 'Ticket size')}</span><strong>{form.min_investment_per_project || '—'} – {form.max_investment_per_project || '—'}</strong></div></article>
      <article><Target/><div><span>{bi('الملكية المستهدفة', 'Target ownership')}</span><strong>{form.target_ownership_percentage || '—'}%</strong></div></article>
      <article><ShieldCheck/><div><span>{bi('مستوى المخاطر', 'Risk level')}</span><strong>{labelFrom(riskLevelLabels, form.risk_level, locale)}</strong></div></article>
    </div>

    <div className="matching-flow-note">
      <strong>{bi('طريقة الربط بالمشاريع', 'How startups are linked')}</strong>
      <span>{bi(
        'يتطابق المجال الرئيسي للمشروع أولًا مع قائمة اهتماماتك. بعد ذلك تُحسب المرحلة، مبلغ الاستثمار، النسبة، الموقع، الإيرادات، العملاء، الفريق، والمخاطر.',
        'The startup primary sector is matched first, followed by stage, investment amount, ownership, location, revenue, customers, team, and risk.',
      )}</span>
    </div>

    <WorkspacePanel
      title={bi('1. المجالات الاستثمارية المفضلة', '1. Preferred investment sectors')}
      description={bi('رتّب المجالات حسب الأولوية. الأولوية الأولى هي الأهم في عرض نتائجك.', 'Order sectors by priority. Priority one is the most important in your results.')}
      className="sector-panel"
    >
      <div className="selection-grid">
        {categories.map((category) => {
          const id = Number(category.id)
          const selectedIndex = form.preferred_category_ids.map(Number).indexOf(id)
          const selected = selectedIndex >= 0
          return <button
            type="button"
            className={`selection-chip ${selected ? 'selected' : ''}`}
            key={category.id}
            onClick={() => togglePreferredCategory(id)}
          >
            {selected && <span className="priority-number">{selectedIndex + 1}</span>}
            {selected && <Check/>}
            {localizedCategory(category, locale)}
          </button>
        })}
      </div>

      {form.preferred_category_ids.length > 0 && <div className="priority-list">
        <strong>{bi('ترتيب الأولوية', 'Priority order')}</strong>
        {form.preferred_category_ids.map((categoryId, index) => {
          const category = categoryById.get(Number(categoryId))
          return <div key={categoryId} className="priority-row">
            <span className="priority-number">{index + 1}</span>
            <span>{localizedCategory(category, locale)}</span>
            <button type="button" onClick={() => movePreferred(index, -1)} disabled={index === 0} aria-label={bi('رفع الأولوية', 'Move up')}><ArrowUp/></button>
            <button type="button" onClick={() => movePreferred(index, 1)} disabled={index === form.preferred_category_ids.length - 1} aria-label={bi('خفض الأولوية', 'Move down')}><ArrowDown/></button>
          </div>
        })}
      </div>}
    </WorkspacePanel>

    <WorkspacePanel
      title={bi('2. المجالات المستبعدة', '2. Excluded sectors')}
      description={bi('أي مشروع ينتمي إلى مجال مستبعد يصبح غير مؤهل للمطابقة حتى لو تطابقت بقية الشروط.', 'A startup in an excluded sector becomes ineligible even when other criteria match.')}
    >
      <div className="selection-grid exclusion-selection-grid">
        {categories.map((category) => {
          const id = Number(category.id)
          const selected = form.excluded_category_ids.map(Number).includes(id)
          return <button
            type="button"
            className={`selection-chip exclusion-chip ${selected ? 'selected' : ''}`}
            key={category.id}
            onClick={() => toggleExcludedCategory(id)}
          >
            {selected && <Ban/>}
            {localizedCategory(category, locale)}
          </button>
        })}
      </div>
    </WorkspacePanel>

    <WorkspacePanel title={bi('3. رأس المال وحجم الاستثمار', '3. Capital and ticket size')}>
      <div className="form-grid">
        {[
          ['available_amount', 'إجمالي المبلغ المتاح', 'Available amount'],
          ['remaining_amount', 'المبلغ المتبقي', 'Remaining amount'],
          ['min_investment_per_project', 'أقل استثمار في المشروع', 'Minimum per startup'],
          ['max_investment_per_project', 'أعلى استثمار في المشروع', 'Maximum per startup'],
          ['target_projects_count', 'عدد المشاريع المستهدف', 'Target portfolio size'],
        ].map(([key, ar, en]) => <FormField key={key} label={bi(ar, en)}><input type="number" min="0" value={form[key] ?? ''} onChange={(event) => set(key, event.target.value)}/></FormField>)}
        <FormField label={bi('العملة', 'Currency')}><input maxLength="3" value={form.currency} onChange={(event) => set('currency', event.target.value.toUpperCase())}/></FormField>
        <FormField label={bi('وتيرة الاستثمار', 'Investment frequency')}>
          <select value={form.investment_frequency ?? ''} onChange={(event) => set('investment_frequency', event.target.value)}>
            <option value="">—</option>
            {(options.investment_frequencies || []).map((item) => <option key={item.value} value={item.value}>{locale === 'ar' ? item.label_ar : item.label_en}</option>)}
          </select>
        </FormField>
        <CheckField label={bi('يقبل الاستثمار المشترك', 'Can co-invest')} checked={form.can_co_invest} onChange={(value) => set('can_co_invest', value)}/>
        <CheckField label={bi('يمكنه قيادة الجولة', 'Can lead a round')} checked={form.can_lead_round} onChange={(value) => set('can_lead_round', value)}/>
        <CheckField label={bi('يحتاج مستثمرين مشاركين', 'Needs co-investors')} checked={form.needs_co_investors} onChange={(value) => set('needs_co_investors', value)}/>
      </div>
    </WorkspacePanel>

    <WorkspacePanel title={bi('4. مراحل المشاريع وأدوات التمويل', '4. Startup stages and funding instruments')}>
      <div className="subsection-label"><strong>{bi('المراحل المفضلة', 'Preferred stages')}</strong><small>{bi('ترتيب الاختيار يُحفظ كترتيب أولوية.', 'Selection order is saved as priority order.')}</small></div>
      <div className="selection-grid stage-grid">
        {(options.startup_stages || []).map((item) => <button
          type="button"
          className={form.preferred_stages.includes(item.value) ? 'selection-chip selected' : 'selection-chip'}
          key={item.value}
          onClick={() => toggleArrayValue('preferred_stages', item.value)}
        >{form.preferred_stages.includes(item.value) && <Check/>}{locale === 'ar' ? item.label_ar : item.label_en}</button>)}
      </div>

      <div className="subsection-label panel-form-gap"><strong>{bi('أنواع التمويل المفضلة', 'Preferred funding instruments')}</strong></div>
      <div className="selection-grid">
        {(options.funding_types || []).map((item) => <button
          type="button"
          className={form.preferred_funding_types.includes(item.value) ? 'selection-chip selected' : 'selection-chip'}
          key={item.value}
          onClick={() => toggleArrayValue('preferred_funding_types', item.value)}
        >{form.preferred_funding_types.includes(item.value) && <Check/>}{locale === 'ar' ? item.label_ar : item.label_en}</button>)}
      </div>

      <div className="form-grid panel-form-gap">
        <FormField label={bi('أقل نسبة إنجاز', 'Minimum completion %')}><input type="number" min="0" max="100" value={form.min_completion_percentage ?? 0} onChange={(event) => set('min_completion_percentage', event.target.value)}/></FormField>
        <FormField label={bi('أقل إيراد سنوي', 'Minimum annual revenue')}><input type="number" min="0" value={form.min_annual_revenue ?? ''} onChange={(event) => set('min_annual_revenue', event.target.value)}/></FormField>
        <FormField label={bi('أقل عدد عملاء', 'Minimum customers')}><input type="number" min="0" value={form.min_customers ?? ''} onChange={(event) => set('min_customers', event.target.value)}/></FormField>
        <FormField label={bi('أقل معدل نمو', 'Minimum growth %')}><input type="number" value={form.min_growth_rate ?? ''} onChange={(event) => set('min_growth_rate', event.target.value)}/></FormField>
        <CheckField label={<span>{bi('يشترط وجود ', 'Require ')}<TermHelp code="MVP" compact/></span>} checked={form.requires_mvp} onChange={(value) => set('requires_mvp', value)}/>
        <CheckField label={bi('يشترط وجود مبيعات', 'Require sales')} checked={form.requires_sales} onChange={(value) => set('requires_sales', value)}/>
        <CheckField label={bi('يشترط شركة مسجلة قانونيًا', 'Require registered company')} checked={form.requires_registered_company} onChange={(value) => set('requires_registered_company', value)}/>
      </div>
    </WorkspacePanel>

    <WorkspacePanel title={bi('5. شروط الصفقة والملكية', '5. Deal and ownership terms')}>
      <div className="form-grid">
        {[
          ['target_ownership_percentage', 'نسبة الملكية المستهدفة', 'Target ownership %'],
          ['min_ownership_percentage', 'أقل نسبة مقبولة', 'Minimum ownership %'],
          ['max_ownership_percentage', 'أعلى نسبة مقبولة', 'Maximum ownership %'],
          ['min_valuation', 'أقل تقييم للمشروع', 'Minimum valuation'],
          ['max_valuation', 'أعلى تقييم للمشروع', 'Maximum valuation'],
          ['expected_return_percentage', 'العائد المتوقع', 'Expected return %'],
          ['expected_holding_years', 'مدة الاحتفاظ بالسنوات', 'Holding years'],
        ].map(([key, ar, en]) => <FormField key={key} label={bi(ar, en)}><input type="number" min="0" step="0.01" value={form[key] ?? ''} onChange={(event) => set(key, event.target.value)}/></FormField>)}
        <FormField label={bi('مستوى المخاطر', 'Risk level')}>
          <select value={form.risk_level ?? ''} onChange={(event) => set('risk_level', event.target.value)}>
            <option value="">—</option>
            {(options.risk_levels || []).map((item) => <option key={item.value} value={item.value}>{locale === 'ar' ? item.label_ar : item.label_en}</option>)}
          </select>
        </FormField>
        <FormField label={bi('استراتيجية الخروج', 'Exit strategy')}>
          <select value={form.exit_strategy ?? ''} onChange={(event) => set('exit_strategy', event.target.value)}>
            <option value="">—</option>
            {(options.exit_strategies || []).map((item) => <option key={item.value} value={item.value}>{locale === 'ar' ? item.label_ar : item.label_en}</option>)}
          </select>
        </FormField>
        <CheckField label={bi('الملكية قابلة للتفاوض', 'Ownership negotiable')} checked={form.ownership_negotiable} onChange={(value) => set('ownership_negotiable', value)}/>
        <CheckField label={bi('يتطلب مقعدًا في مجلس الإدارة', 'Board seat required')} checked={form.board_seat_required} onChange={(value) => set('board_seat_required', value)}/>
        <CheckField label={bi('يتطلب حقوق تصويت', 'Voting rights required')} checked={form.voting_rights_required} onChange={(value) => set('voting_rights_required', value)}/>
      </div>
    </WorkspacePanel>

    <WorkspacePanel title={bi('6. القيمة التي تضيفها للمشروع', '6. Strategic value you provide')}>
      <div className="checkbox-grid">
        {[
          ['offers_mentorship', 'إرشاد وخبرة', 'Mentorship'],
          ['offers_network_access', 'شبكة علاقات', 'Network access'],
          ['offers_technical_support', 'دعم تقني', 'Technical support'],
          ['offers_marketing_support', 'دعم تسويقي', 'Marketing support'],
          ['offers_legal_support', 'دعم قانوني', 'Legal support'],
          ['cares_about_impact', 'يهتم بالأثر الاجتماعي أو البيئي', 'Impact focus'],
        ].map(([key, ar, en]) => <CheckField key={key} label={bi(ar, en)} checked={form[key]} onChange={(value) => set(key, value)}/>)}
      </div>
    </WorkspacePanel>

    <div className="floating-save-bar">
      <div><SlidersHorizontal/><span>{bi('بعد الحفظ سيعيد النظام احتساب المشاريع المتوافقة مع هذه المعايير.', 'After saving, the platform recalculates startups aligned with these criteria.')}</span></div>
      <SubmitButton pending={save.isPending} onClick={() => save.mutate()}><Save size={17}/>{bi('حفظ الاهتمامات', 'Save preferences')}</SubmitButton>
    </div>
  </div>
}

function CheckField({ label, checked, onChange }) {
  return <label className="check-field"><input type="checkbox" checked={!!checked} onChange={(event) => onChange(event.target.checked)}/><span>{label}</span></label>
}

function clean(form) {
  return Object.fromEntries(Object.entries(form).map(([key, value]) => [key, value === '' ? null : value]))
}
