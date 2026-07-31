import { useEffect, useMemo, useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import {
  Check,
  ExternalLink,
  FileText,
  Link2,
  Loader2,
  Save,
  Send,
  Trash2,
  UploadCloud,
} from 'lucide-react'
import { Link, useParams } from 'react-router-dom'
import {
  CompletionBar,
  EmptyState,
  FormField,
  InlineNotice,
  StatusBadge,
  SubmitButton,
  WorkspaceHeader,
  WorkspacePanel,
} from '../../components/WorkspaceUi'
import { TermHelp } from '../../components/TermHelp'
import { useBilingual } from '../../hooks/useBilingual'
import { getApiError } from '../../services/apiClient'
import { workflowService } from '../../services/workflowService'
import {
  customerTypeLabels,
  documentTypeLabels,
  flattenCategories,
  labelFrom,
  legalStatusLabels,
  linkTypeLabels,
  localizedCategory,
  operatingScopeLabels,
  privacyLevelLabels,
  roundTypeLabels,
  startupStageLabels,
} from '../../utils/domainLabels'

const tabs = ['overview', 'problem', 'market', 'traction', 'business', 'funding', 'links', 'documents']

const initial = {
  overview: {
    name_ar: '',
    name_en: '',
    tagline: '',
    short_description: '',
    detailed_description: '',
    website_url: '',
    pitch_video_url: '',
    legal_registration_status: 'not_registered',
    presentation_language: 'ar',
    operating_scope: 'local',
    physical_headquarters_required: false,
    remote_work_supported: true,
    headquarters_location: '',
    expansion_regions: '',
    primary_category_id: '',
    category_ids: [],
    tags: '',
  },
  problem: {
    problem_statement: '',
    problem_audience: '',
    problem_size: '',
    solution_description: '',
    solution_workflow: '',
    value_proposition: '',
    competitive_advantage: '',
    defensibility: '',
    current_alternatives: '',
    impact_summary: '',
  },
  market: {
    customer_type: 'b2b',
    target_audience: '',
    target_market_summary: '',
    international_expansion: false,
    tam: '',
    sam: '',
    som: '',
    go_to_market_strategy: '',
    customer_acquisition_channels: '',
  },
  traction: {
    stage: 'idea',
    completion_percentage: 0,
    completed_work: '',
    remaining_work: '',
    expected_launch_date: '',
    registered_users: 0,
    monthly_active_users: 0,
    paying_customers: 0,
    growth_rate: '',
    retention_rate: '',
    churn_rate: '',
    downloads_count: 0,
    transactions_count: 0,
  },
  business: {
    revenue_model: '',
    revenue_sources: '',
    pricing_summary: '',
    monthly_revenue: '',
    annual_revenue: '',
    monthly_expenses: '',
    burn_rate: '',
    runway_months: '',
    financials_private: true,
  },
  funding: {
    amount_requested: '',
    currency: 'USD',
    minimum_investment: '',
    maximum_investment: '',
    round_type: 'seed',
    equity_offered_percentage: '',
    equity_negotiable: true,
    minimum_equity_percentage: '',
    maximum_equity_percentage: '',
    pre_money_valuation: '',
    post_money_valuation: '',
    has_existing_investors: false,
    previously_raised_amount: 0,
    distributed_equity_percentage: 0,
    accepts_multiple_investors: true,
    maximum_investors: '',
    strategic_investor_required: false,
    accepts_foreign_investors: true,
    support_needed: '',
  },
}

const tabLabels = {
  overview: ['الهوية والمجال', 'Identity & sector'],
  problem: ['المشكلة والحل', 'Problem & solution'],
  market: ['السوق والعملاء', 'Market'],
  traction: ['المرحلة والتقدم', 'Traction'],
  business: ['نموذج العمل', 'Business model'],
  funding: ['طلب الاستثمار', 'Funding'],
  links: ['الروابط', 'Links'],
  documents: ['الملفات والوسائط', 'Documents'],
}

export function StartupProjectWorkspacePage() {
  const { id } = useParams()
  const { bi, locale } = useBilingual()
  const client = useQueryClient()
  const [tab, setTab] = useState('overview')
  const [forms, setForms] = useState(initial)
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')
  const [links, setLinks] = useState([])

  const projectQuery = useQuery({ queryKey: ['startup', id], queryFn: () => workflowService.startup(id) })
  const documentsQuery = useQuery({ queryKey: ['startup-documents', id], queryFn: () => workflowService.startupDocuments(id) })
  const categoriesQuery = useQuery({ queryKey: ['categories'], queryFn: workflowService.categories })

  const categories = useMemo(() => {
    const rows = Array.isArray(categoriesQuery.data) ? categoriesQuery.data : categoriesQuery.data?.data ?? []
    return flattenCategories(rows)
  }, [categoriesQuery.data])

  useEffect(() => {
    const project = projectQuery.data
    if (!project) return

    setForms({
      overview: {
        ...initial.overview,
        ...project.basic,
        ...project.location,
        primary_category_id: project.taxonomy?.primary_category?.id ?? '',
        category_ids: (project.taxonomy?.categories || []).map((category) => category.id),
        tags: (project.taxonomy?.tags || []).map((tag) => tag.name).join(', '),
      },
      problem: { ...initial.problem, ...project.problem_solution },
      market: { ...initial.market, ...project.market },
      traction: { ...initial.traction, ...project.traction },
      business: { ...initial.business, ...project.business_model },
      funding: { ...initial.funding, ...(project.funding_request || {}) },
    })
    setLinks(project.links || [])
  }, [projectQuery.data])

  const save = useMutation({
    mutationFn: async () => {
      setError('')
      setMessage('')
      const payload = cleanPayload(forms[tab])

      if (tab === 'overview') {
        payload.tags = String(payload.tags || '').split(',').map((value) => value.trim()).filter(Boolean)
        payload.primary_category_id = payload.primary_category_id ? Number(payload.primary_category_id) : null
        payload.category_ids = (payload.category_ids || []).map(Number)
        return workflowService.updateStartupSection(id, 'basic', payload)
      }
      if (tab === 'funding') return workflowService.updateStartupFunding(id, payload)
      if (tab === 'links') return workflowService.replaceStartupLinks(id, links.map((link, index) => ({ ...link, sort_order: index })))

      const sections = {
        problem: 'problem-solution',
        market: 'market',
        traction: 'traction',
        business: 'business-model',
      }
      return workflowService.updateStartupSection(id, sections[tab], payload)
    },
    onSuccess: () => {
      setMessage(bi('تم حفظ القسم وتحديث بيانات المطابقة.', 'Section saved and matching data updated.'))
      client.invalidateQueries({ queryKey: ['startup', id] })
      client.invalidateQueries({ queryKey: ['matches'] })
    },
    onError: (requestError) => setError(getApiError(requestError)),
  })

  const submit = useMutation({
    mutationFn: () => workflowService.submitStartup(id),
    onSuccess: () => client.invalidateQueries({ queryKey: ['startup', id] }),
    onError: (requestError) => setError(getApiError(requestError)),
  })

  const project = projectQuery.data
  if (projectQuery.isLoading) return <div className="page-loader"><Loader2 className="spin"/></div>
  if (!project) return <EmptyState title={bi('تعذر تحميل المشروع', 'Startup could not be loaded')}/>

  const set = (section, key, value) => setForms((current) => ({
    ...current,
    [section]: { ...current[section], [key]: value },
  }))

  return <div className="workspace-page">
    <WorkspaceHeader
      titleAr={project.basic?.name_ar || 'مساحة المشروع'}
      titleEn={project.basic?.name_en || 'Startup workspace'}
      descriptionAr="أكمل مجال المشروع وسوقه وتقدمه وشروط الاستثمار. هذه البيانات هي التي تربط المشروع بالمستثمر المناسب."
      descriptionEn="Complete the startup sector, market, traction, and investment terms. These data points drive investor matching."
      actions={<>
        <Link className="button button-ghost" to="/app/startups">{bi('العودة للمشاريع', 'Back to startups')}</Link>
        <button className="button button-primary" onClick={() => submit.mutate()} disabled={submit.isPending || project.status !== 'draft'}>
          <Send size={17}/>{bi('إرسال للمراجعة', 'Submit for review')}
        </button>
      </>}
    />

    <div className="project-readiness-bar">
      <div><StatusBadge value={project.status}/><strong>{bi('جاهزية الملف', 'Profile readiness')}</strong></div>
      <CompletionBar value={project.profile_completion_score}/>
    </div>

    <div className="matching-flow-note">
      <strong>{bi('كيف يحدث الربط؟', 'How matching works')}</strong>
      <span>{bi(
        'المجال الرئيسي والمجالات الفرعية هنا تُقارن مع مجالات المستثمر المفضلة، ثم تُضاف المرحلة والمبلغ والنسبة والموقع والمؤشرات لحساب درجة المطابقة.',
        'The primary and secondary sectors are compared with investor preferences, then stage, amount, ownership, location, and traction are added to calculate the match score.',
      )}</span>
    </div>

    <div className="project-workspace">
      <nav className="project-tabs">
        {tabs.map((item) => <button
          key={item}
          className={tab === item ? 'active' : ''}
          onClick={() => { setTab(item); setMessage(''); setError('') }}
        >{bi(...tabLabels[item])}</button>)}
      </nav>

      <div className="project-editor">
        {message && <InlineNotice>{message}</InlineNotice>}
        {error && <InlineNotice type="error">{error}</InlineNotice>}

        {tab === 'overview' && <OverviewForm
          form={forms.overview}
          set={(key, value) => set('overview', key, value)}
          categories={categories}
          locale={locale}
          bi={bi}
        />}
        {tab === 'problem' && <ProblemForm form={forms.problem} set={(key, value) => set('problem', key, value)} bi={bi}/>} 
        {tab === 'market' && <MarketForm form={forms.market} set={(key, value) => set('market', key, value)} bi={bi} locale={locale}/>} 
        {tab === 'traction' && <TractionForm form={forms.traction} set={(key, value) => set('traction', key, value)} bi={bi} locale={locale}/>} 
        {tab === 'business' && <BusinessForm form={forms.business} set={(key, value) => set('business', key, value)} bi={bi}/>} 
        {tab === 'funding' && <FundingForm form={forms.funding} set={(key, value) => set('funding', key, value)} bi={bi} locale={locale}/>} 
        {tab === 'links' && <LinksEditor links={links} setLinks={setLinks} bi={bi} locale={locale}/>} 
        {tab === 'documents' && <DocumentsEditor
          projectId={id}
          documents={Array.isArray(documentsQuery.data) ? documentsQuery.data : documentsQuery.data?.data ?? []}
          bi={bi}
          locale={locale}
          client={client}
        />}

        {tab !== 'documents' && <div className="sticky-save">
          <SubmitButton type="button" pending={save.isPending} onClick={() => save.mutate()}>
            <Save size={17}/>{bi('حفظ هذا القسم', 'Save section')}
          </SubmitButton>
        </div>}
      </div>
    </div>
  </div>
}

function cleanPayload(object) {
  return Object.fromEntries(Object.entries(object || {})
    .map(([key, value]) => [key, value === '' ? null : value])
    .filter(([, value]) => value !== undefined))
}

function TextField({ label, value, onChange, rows = 4, wide = true, hint }) {
  return <FormField label={label} wide={wide} hint={hint}>
    <textarea rows={rows} value={value ?? ''} onChange={(event) => onChange(event.target.value)}/>
  </FormField>
}

function OverviewForm({ form, set, categories, locale, bi }) {
  const primaryId = Number(form.primary_category_id || 0)
  const selectedIds = (form.category_ids || []).map(Number)

  const selectPrimary = (value) => {
    const id = value ? Number(value) : ''
    set('primary_category_id', id)
    if (id && !selectedIds.includes(id)) set('category_ids', [id, ...selectedIds].slice(0, 10))
  }

  const toggleCategory = (categoryId) => {
    const id = Number(categoryId)
    if (id === primaryId) return
    const next = selectedIds.includes(id)
      ? selectedIds.filter((current) => current !== id)
      : [...selectedIds, id].slice(0, 10)
    set('category_ids', next)
  }

  return <>
    <WorkspacePanel
      title={bi('مجال المشروع الذي سيقود المطابقة', 'Startup sector used for matching')}
      description={bi(
        'اختر مجالًا رئيسيًا واحدًا، ثم أضف مجالات فرعية مرتبطة. المجال الرئيسي يحصل على أقوى وزن في مطابقة المستثمرين.',
        'Choose one primary sector, then add related secondary sectors. The primary sector receives the strongest matching weight.',
      )}
      className="sector-panel"
    >
      <div className="form-grid">
        <FormField label={bi('المجال الرئيسي للمشروع', 'Primary startup sector')} hint={bi('مثال: التقنية الصحية، الزراعة، التعليم، الطاقة.', 'Example: health tech, agriculture, education, or energy.')} wide>
          <select value={form.primary_category_id ?? ''} onChange={(event) => selectPrimary(event.target.value)}>
            <option value="">{bi('اختر المجال الرئيسي', 'Select primary sector')}</option>
            {categories.map((category) => <option key={category.id} value={category.id}>
              {'— '.repeat(category.depth || 0)}{localizedCategory(category, locale)}
            </option>)}
          </select>
        </FormField>
      </div>
      <div className="sector-selector-heading">
        <strong>{bi('المجالات الفرعية أو المتقاطعة', 'Secondary or cross-sector areas')}</strong>
        <small>{bi(`${selectedIds.length} من 10 محددة`, `${selectedIds.length} of 10 selected`)}</small>
      </div>
      <div className="selection-grid">
        {categories.map((category) => {
          const id = Number(category.id)
          const selected = selectedIds.includes(id)
          const primary = primaryId === id
          return <button
            type="button"
            key={category.id}
            className={`selection-chip ${selected ? 'selected' : ''} ${primary ? 'primary-sector-chip' : ''}`}
            onClick={() => toggleCategory(id)}
            disabled={primary}
          >
            {selected && <Check/>}
            {localizedCategory(category, locale)}
            {primary && <small>{bi('رئيسي', 'Primary')}</small>}
          </button>
        })}
      </div>
    </WorkspacePanel>

    <WorkspacePanel title={bi('هوية المشروع وقصته', 'Startup identity and story')}>
      <div className="form-grid">
        <FormField label={bi('الاسم بالعربية', 'Arabic name')}><input value={form.name_ar ?? ''} onChange={(event) => set('name_ar', event.target.value)}/></FormField>
        <FormField label={bi('الاسم بالإنجليزية', 'English name')}><input value={form.name_en ?? ''} onChange={(event) => set('name_en', event.target.value)}/></FormField>
        <FormField label={bi('الجملة التعريفية', 'Tagline')} wide><input value={form.tagline ?? ''} onChange={(event) => set('tagline', event.target.value)}/></FormField>
        <TextField label={bi('الوصف المختصر', 'Short description')} value={form.short_description} onChange={(value) => set('short_description', value)} rows={3}/>
        <TextField label={bi('القصة التفصيلية للمشروع', 'Detailed startup story')} value={form.detailed_description} onChange={(value) => set('detailed_description', value)} rows={8}/>
        <FormField label={bi('الموقع الإلكتروني', 'Website')}><input type="url" value={form.website_url ?? ''} onChange={(event) => set('website_url', event.target.value)}/></FormField>
        <FormField label={bi('رابط فيديو العرض', 'Pitch video URL')}><input type="url" value={form.pitch_video_url ?? ''} onChange={(event) => set('pitch_video_url', event.target.value)}/></FormField>
        <FormField label={bi('حالة التسجيل القانوني', 'Legal status')}>
          <select value={form.legal_registration_status ?? 'not_registered'} onChange={(event) => set('legal_registration_status', event.target.value)}>
            {Object.keys(legalStatusLabels).map((value) => <option key={value} value={value}>{labelFrom(legalStatusLabels, value, locale)}</option>)}
          </select>
        </FormField>
        <FormField label={bi('نطاق التشغيل', 'Operating scope')}>
          <select value={form.operating_scope ?? 'local'} onChange={(event) => set('operating_scope', event.target.value)}>
            {Object.keys(operatingScopeLabels).map((value) => <option key={value} value={value}>{labelFrom(operatingScopeLabels, value, locale)}</option>)}
          </select>
        </FormField>
        <FormField label={bi('الوسوم مفصولة بفاصلة', 'Tags separated by commas')} wide>
          <input value={form.tags ?? ''} onChange={(event) => set('tags', event.target.value)} placeholder={bi('ذكاء اصطناعي، صحة رقمية، SaaS', 'AI, digital health, SaaS')}/>
        </FormField>

        <div className="form-section-title field-wide">
          <h3>{bi('موقع المشروع وعنوانه', 'Startup location and address')}</h3>
          <p>{bi('اكتب العنوان يدويًا بأي صيغة ومن أي دولة.', 'Enter the address manually in any format and for any country.')}</p>
        </div>
        <FormField label={bi('العنوان الكامل للمقر أو موقع التنفيذ', 'Full headquarters or project location')} wide>
          <input value={form.headquarters_location ?? ''} onChange={(event) => set('headquarters_location', event.target.value)} placeholder={bi('الدولة، المدينة، المنطقة، الشارع أو وصف الموقع', 'Country, city, district, street, or location description')}/>
        </FormField>
        <TextField label={bi('مناطق التوسع المستهدفة', 'Target expansion regions')} value={form.expansion_regions} onChange={(value) => set('expansion_regions', value)} rows={3}/>
        <label className="check-field"><input type="checkbox" checked={!!form.physical_headquarters_required} onChange={(event) => set('physical_headquarters_required', event.target.checked)}/><span>{bi('يتطلب المشروع مقرًا فعليًا', 'Physical headquarters required')}</span></label>
        <label className="check-field"><input type="checkbox" checked={!!form.remote_work_supported} onChange={(event) => set('remote_work_supported', event.target.checked)}/><span>{bi('يدعم العمل عن بعد', 'Remote work supported')}</span></label>
      </div>
    </WorkspacePanel>
  </>
}

function ProblemForm({ form, set, bi }) {
  return <WorkspacePanel title={bi('المشكلة والحل والقيمة المقترحة', 'Problem, solution, and value proposition')}>
    <div className="form-grid">
      <TextField label={bi('المشكلة التي يعالجها المشروع', 'Problem statement')} value={form.problem_statement} onChange={(value) => set('problem_statement', value)}/>
      <TextField label={bi('من يعاني من المشكلة؟', 'Who experiences the problem?')} value={form.problem_audience} onChange={(value) => set('problem_audience', value)}/>
      <TextField label={bi('حجم المشكلة وأثرها', 'Problem size and impact')} value={form.problem_size} onChange={(value) => set('problem_size', value)}/>
      <TextField label={bi('وصف الحل', 'Solution description')} value={form.solution_description} onChange={(value) => set('solution_description', value)}/>
      <TextField label={bi('كيف يعمل الحل؟', 'How the solution works')} value={form.solution_workflow} onChange={(value) => set('solution_workflow', value)}/>
      <TextField label={bi('القيمة المقترحة', 'Value proposition')} value={form.value_proposition} onChange={(value) => set('value_proposition', value)}/>
      <TextField label={bi('الميزة التنافسية', 'Competitive advantage')} value={form.competitive_advantage} onChange={(value) => set('competitive_advantage', value)}/>
      <TextField label={bi('صعوبة تقليد المشروع', 'Defensibility')} value={form.defensibility} onChange={(value) => set('defensibility', value)}/>
      <TextField label={bi('البدائل الحالية', 'Current alternatives')} value={form.current_alternatives} onChange={(value) => set('current_alternatives', value)}/>
      <TextField label={bi('الأثر المتوقع', 'Expected impact')} value={form.impact_summary} onChange={(value) => set('impact_summary', value)}/>
    </div>
  </WorkspacePanel>
}

function MarketForm({ form, set, bi, locale }) {
  return <WorkspacePanel title={bi('السوق والعملاء وفرصة النمو', 'Market, customers, and growth opportunity')}>
    <div className="form-grid">
      <FormField label={bi('نوع العملاء', 'Customer type')}>
        <select value={form.customer_type ?? 'b2b'} onChange={(event) => set('customer_type', event.target.value)}>
          {Object.keys(customerTypeLabels).map((value) => <option key={value} value={value}>{labelFrom(customerTypeLabels, value, locale)}</option>)}
        </select>
      </FormField>
      <TextField label={bi('العملاء المستهدفون', 'Target customers')} value={form.target_audience} onChange={(value) => set('target_audience', value)}/>
      <TextField label={bi('ملخص السوق المستهدف', 'Target market summary')} value={form.target_market_summary} onChange={(value) => set('target_market_summary', value)}/>

      <FormField label={<TermHelp code="TAM"/>} hint={bi('اكتب القيمة المالية التقديرية للسوق الكلي.', 'Enter the estimated monetary value of the total market.')}>
        <input type="number" min="0" value={form.tam ?? ''} onChange={(event) => set('tam', event.target.value)}/>
      </FormField>
      <FormField label={<TermHelp code="SAM"/>} hint={bi('الجزء الذي تستطيع خدمته فعليًا بمنتجك.', 'The portion your product can realistically serve.')}>
        <input type="number" min="0" value={form.sam ?? ''} onChange={(event) => set('sam', event.target.value)}/>
      </FormField>
      <FormField label={<TermHelp code="SOM"/>} hint={bi('الحصة الواقعية التي تخطط لاكتسابها.', 'The realistic share you plan to capture.')}>
        <input type="number" min="0" value={form.som ?? ''} onChange={(event) => set('som', event.target.value)}/>
      </FormField>

      <TextField label={bi('استراتيجية دخول السوق', 'Go-to-market strategy')} value={form.go_to_market_strategy} onChange={(value) => set('go_to_market_strategy', value)}/>
      <TextField label={bi('قنوات اكتساب العملاء', 'Customer acquisition channels')} value={form.customer_acquisition_channels} onChange={(value) => set('customer_acquisition_channels', value)}/>
      <label className="check-field field-wide"><input type="checkbox" checked={!!form.international_expansion} onChange={(event) => set('international_expansion', event.target.checked)}/><span>{bi('يوجد توسع دولي مخطط', 'International expansion is planned')}</span></label>
    </div>
  </WorkspacePanel>
}

function TractionForm({ form, set, bi, locale }) {
  return <WorkspacePanel title={bi('مرحلة المشروع والتقدم والمؤشرات', 'Startup stage, progress, and traction')}>
    <div className="form-grid">
      <FormField label={bi('مرحلة المشروع', 'Startup stage')} hint={bi('تُقارن هذه المرحلة بالمراحل التي يفضلها المستثمر.', 'This stage is compared with investor stage preferences.')}>
        <select value={form.stage ?? 'idea'} onChange={(event) => set('stage', event.target.value)}>
          {Object.keys(startupStageLabels).map((value) => <option key={value} value={value}>{labelFrom(startupStageLabels, value, locale)}</option>)}
        </select>
      </FormField>
      <FormField label={bi('نسبة الإنجاز', 'Completion percentage')}><input type="number" min="0" max="100" value={form.completion_percentage ?? 0} onChange={(event) => set('completion_percentage', event.target.value)}/></FormField>
      {[
        ['registered_users', 'المستخدمون المسجلون', 'Registered users'],
        ['monthly_active_users', 'المستخدمون النشطون شهريًا', 'Monthly active users'],
        ['paying_customers', 'العملاء الدافعون', 'Paying customers'],
        ['growth_rate', 'نسبة النمو', 'Growth rate %'],
        ['retention_rate', 'نسبة الاحتفاظ', 'Retention %'],
        ['churn_rate', 'نسبة التسرب', 'Churn %'],
        ['downloads_count', 'عدد التنزيلات', 'Downloads'],
        ['transactions_count', 'عدد المعاملات', 'Transactions'],
      ].map(([key, ar, en]) => <FormField key={key} label={bi(ar, en)}><input type="number" value={form[key] ?? ''} onChange={(event) => set(key, event.target.value)}/></FormField>)}
      <TextField label={bi('ما تم إنجازه', 'Completed work')} value={form.completed_work} onChange={(value) => set('completed_work', value)}/>
      <TextField label={bi('العمل المتبقي', 'Remaining work')} value={form.remaining_work} onChange={(value) => set('remaining_work', value)}/>
    </div>
  </WorkspacePanel>
}

function BusinessForm({ form, set, bi }) {
  return <WorkspacePanel title={bi('نموذج الإيرادات والاستدامة المالية', 'Revenue model and financial sustainability')}>
    <div className="form-grid">
      <TextField label={bi('نموذج الإيرادات', 'Revenue model')} value={form.revenue_model} onChange={(value) => set('revenue_model', value)}/>
      <TextField label={bi('مصادر الإيرادات', 'Revenue sources')} value={form.revenue_sources} onChange={(value) => set('revenue_sources', value)}/>
      <TextField label={bi('آلية التسعير', 'Pricing model')} value={form.pricing_summary} onChange={(value) => set('pricing_summary', value)}/>
      {[
        ['monthly_revenue', 'الإيراد الشهري', 'Monthly revenue'],
        ['annual_revenue', 'الإيراد السنوي', 'Annual revenue'],
        ['monthly_expenses', 'المصروف الشهري', 'Monthly expenses'],
        ['burn_rate', 'معدل حرق السيولة', 'Cash burn rate'],
        ['runway_months', 'مدة الاستمرار بالأشهر', 'Runway in months'],
      ].map(([key, ar, en]) => <FormField key={key} label={bi(ar, en)}><input type="number" min="0" value={form[key] ?? ''} onChange={(event) => set(key, event.target.value)}/></FormField>)}
      <label className="check-field field-wide"><input type="checkbox" checked={!!form.financials_private} onChange={(event) => set('financials_private', event.target.checked)}/><span>{bi('إبقاء التفاصيل المالية خاصة', 'Keep detailed financials private')}</span></label>
    </div>
  </WorkspacePanel>
}

function FundingForm({ form, set, bi, locale }) {
  return <WorkspacePanel title={bi('طلب الاستثمار وشروط الملكية', 'Investment ask and ownership terms')} description={bi('تُقارن هذه القيم مباشرةً مع ميزانية المستثمر ونطاق الملكية المقبول لديه.', 'These values are compared directly with investor budget and accepted ownership range.')}>
    <div className="form-grid">
      {[
        ['amount_requested', 'إجمالي التمويل المطلوب', 'Amount requested'],
        ['minimum_investment', 'أقل استثمار مقبول', 'Minimum investment'],
        ['maximum_investment', 'أعلى استثمار من مستثمر واحد', 'Maximum investment'],
        ['equity_offered_percentage', 'نسبة الملكية المعروضة', 'Equity offered %'],
        ['minimum_equity_percentage', 'أقل نسبة ملكية', 'Minimum equity %'],
        ['maximum_equity_percentage', 'أعلى نسبة ملكية', 'Maximum equity %'],
        ['pre_money_valuation', 'تقييم المشروع قبل الاستثمار', 'Pre-money valuation'],
        ['post_money_valuation', 'تقييم المشروع بعد الاستثمار', 'Post-money valuation'],
        ['previously_raised_amount', 'تمويل جُمع سابقًا', 'Previously raised'],
      ].map(([key, ar, en]) => <FormField key={key} label={bi(ar, en)}><input type="number" min="0" step="0.01" value={form[key] ?? ''} onChange={(event) => set(key, event.target.value)}/></FormField>)}
      <FormField label={bi('العملة', 'Currency')}><input maxLength="3" value={form.currency ?? 'USD'} onChange={(event) => set('currency', event.target.value.toUpperCase())}/></FormField>
      <FormField label={bi('نوع الجولة أو أداة التمويل', 'Round or funding instrument')}>
        <select value={form.round_type ?? 'seed'} onChange={(event) => set('round_type', event.target.value)}>
          {Object.keys(roundTypeLabels).map((value) => <option key={value} value={value}>{labelFrom(roundTypeLabels, value, locale)}</option>)}
        </select>
      </FormField>
      {[
        ['equity_negotiable', 'نسبة الملكية قابلة للتفاوض', 'Equity is negotiable'],
        ['accepts_multiple_investors', 'يقبل عدة مستثمرين', 'Accept multiple investors'],
        ['strategic_investor_required', 'يفضل مستثمرًا استراتيجيًا', 'Strategic investor preferred'],
        ['accepts_foreign_investors', 'يقبل مستثمرين أجانب', 'Accept foreign investors'],
      ].map(([key, ar, en]) => <label key={key} className="check-field"><input type="checkbox" checked={!!form[key]} onChange={(event) => set(key, event.target.checked)}/><span>{bi(ar, en)}</span></label>)}
      <TextField label={bi('الدعم غير المالي المطلوب', 'Non-financial support needed')} value={form.support_needed} onChange={(value) => set('support_needed', value)}/>
    </div>
  </WorkspacePanel>
}

function LinksEditor({ links, setLinks, bi, locale }) {
  const add = () => setLinks([...links, { type: 'website', title: '', url: '', is_public: true }])
  return <WorkspacePanel title={bi('روابط المنتج والحضور الرقمي', 'Product and digital presence links')} actions={<button className="button button-secondary" onClick={add}><Link2 size={17}/>{bi('إضافة رابط', 'Add link')}</button>}>
    <div className="repeatable-list">
      {links.map((link, index) => <div className="repeatable-row" key={link.id ?? index}>
        <select value={link.type} onChange={(event) => setLinks(links.map((item, itemIndex) => itemIndex === index ? { ...item, type: event.target.value } : item))}>
          {Object.keys(linkTypeLabels).map((value) => <option key={value} value={value}>{labelFrom(linkTypeLabels, value, locale)}</option>)}
        </select>
        <input placeholder={bi('عنوان الرابط', 'Link title')} value={link.title} onChange={(event) => setLinks(links.map((item, itemIndex) => itemIndex === index ? { ...item, title: event.target.value } : item))}/>
        <input type="url" placeholder="https://" value={link.url} onChange={(event) => setLinks(links.map((item, itemIndex) => itemIndex === index ? { ...item, url: event.target.value } : item))}/>
        <label className="compact-check"><input type="checkbox" checked={!!link.is_public} onChange={(event) => setLinks(links.map((item, itemIndex) => itemIndex === index ? { ...item, is_public: event.target.checked } : item))}/>{bi('عام', 'Public')}</label>
        <button className="icon-danger" onClick={() => setLinks(links.filter((_, itemIndex) => itemIndex !== index))}><Trash2/></button>
      </div>)}
    </div>
  </WorkspacePanel>
}

function DocumentsEditor({ projectId, documents, bi, locale, client }) {
  const [form, setForm] = useState({ file: null, type: 'pitch_deck', name: '', description: '', privacy_level: 'matched_investors', requires_nda: false, is_downloadable: true })
  const [error, setError] = useState('')

  const upload = useMutation({
    mutationFn: () => {
      const data = new FormData()
      Object.entries(form).forEach(([key, value]) => {
        if (value !== null) data.append(key, typeof value === 'boolean' ? (value ? '1' : '0') : value)
      })
      return workflowService.uploadStartupDocument(projectId, data)
    },
    onSuccess: () => {
      client.invalidateQueries({ queryKey: ['startup-documents', projectId] })
      client.invalidateQueries({ queryKey: ['startup', projectId] })
      setForm({ ...form, file: null, name: '', description: '' })
      setError('')
    },
    onError: (requestError) => setError(getApiError(requestError)),
  })

  const remove = useMutation({
    mutationFn: workflowService.deleteStartupDocument,
    onSuccess: () => client.invalidateQueries({ queryKey: ['startup-documents', projectId] }),
  })

  return <>
    <WorkspacePanel title={bi('رفع ملف أو وسائط', 'Upload document or media')} description={bi('يمكن رفع PDF أو عرض تقديمي أو Word أو Excel أو صورة أو فيديو MP4 حتى 20MB.', 'Upload PDF, presentations, Word, Excel, images, or MP4 video up to 20MB.')}>
      <form className="form-grid" onSubmit={(event) => { event.preventDefault(); upload.mutate() }}>
        <FormField label={bi('الملف', 'File')} wide><input required type="file" accept=".pdf,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp,.mp4" onChange={(event) => setForm({ ...form, file: event.target.files?.[0] || null, name: form.name || event.target.files?.[0]?.name || '' })}/></FormField>
        <FormField label={bi('نوع الملف', 'Document type')}>
          <select value={form.type} onChange={(event) => setForm({ ...form, type: event.target.value })}>
            {Object.keys(documentTypeLabels).map((value) => <option key={value} value={value}>{labelFrom(documentTypeLabels, value, locale)}</option>)}
          </select>
        </FormField>
        <FormField label={bi('اسم العرض', 'Display name')}><input required value={form.name} onChange={(event) => setForm({ ...form, name: event.target.value })}/></FormField>
        <FormField label={bi('مستوى الخصوصية', 'Privacy level')}>
          <select value={form.privacy_level} onChange={(event) => setForm({ ...form, privacy_level: event.target.value })}>
            {Object.keys(privacyLevelLabels).map((value) => <option key={value} value={value}>{labelFrom(privacyLevelLabels, value, locale)}</option>)}
          </select>
        </FormField>
        <FormField label={bi('وصف الملف', 'Description')} wide><textarea rows="3" value={form.description} onChange={(event) => setForm({ ...form, description: event.target.value })}/></FormField>
        <label className="check-field"><input type="checkbox" checked={form.requires_nda} onChange={(event) => setForm({ ...form, requires_nda: event.target.checked })}/><span>{bi('يتطلب اتفاقية عدم إفصاح (NDA)', 'Requires a non-disclosure agreement (NDA)')}</span></label>
        <label className="check-field"><input type="checkbox" checked={form.is_downloadable} onChange={(event) => setForm({ ...form, is_downloadable: event.target.checked })}/><span>{bi('السماح بالتنزيل', 'Allow download')}</span></label>
        {error && <InlineNotice type="error">{error}</InlineNotice>}
        <div className="form-actions field-wide"><SubmitButton pending={upload.isPending}><UploadCloud size={17}/>{bi('رفع الملف', 'Upload file')}</SubmitButton></div>
      </form>
    </WorkspacePanel>

    <WorkspacePanel title={bi('مكتبة المشروع', 'Startup library')}>
      {documents.length ? <div className="document-grid">
        {documents.map((document) => <article key={document.id}>
          <FileText/>
          <div><strong>{document.name}</strong><span>{labelFrom(documentTypeLabels, document.type, locale)} · {Math.round((document.size_bytes || 0) / 1024)} KB</span></div>
          {document.download_url && <a href={document.download_url} target="_blank" rel="noreferrer"><ExternalLink/></a>}
          <button className="icon-danger" onClick={() => remove.mutate(document.id)}><Trash2/></button>
        </article>)}
      </div> : <EmptyState title={bi('لا توجد ملفات بعد', 'No files yet')} description={bi('ابدأ بالعرض الاستثماري أو دراسة الجدوى.', 'Start with a pitch deck or feasibility study.')}/>} 
    </WorkspacePanel>
  </>
}
