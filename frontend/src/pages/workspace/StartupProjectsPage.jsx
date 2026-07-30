import { useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { workflowService } from '../../services/workflowService'
import { useBilingual } from '../../hooks/useBilingual'
import { DataTable, WorkspaceHeader, WorkspacePanel } from '../../components/WorkspaceUi'

export function StartupProjectsPage() {
  const { bi } = useBilingual(); const client = useQueryClient(); const [form, setForm] = useState({ name_ar: '', name_en: '', project_type: 'startup', short_description: '' })
  const query = useQuery({ queryKey: ['startups'], queryFn: workflowService.startups })
  const create = useMutation({ mutationFn: workflowService.createStartup, onSuccess: () => { client.invalidateQueries({ queryKey: ['startups'] }); setForm({ name_ar: '', name_en: '', project_type: 'startup', short_description: '' }) } })
  const rows = Array.isArray(query.data) ? query.data : query.data?.data ?? []
  return <div className="workspace-page"><WorkspaceHeader titleAr="مشاريعي الناشئة" titleEn="My startups" descriptionAr="إدارة المسودات، الاكتمال، المراجعة والنشر من مساحة واحدة." descriptionEn="Manage drafts, completion, review and publication from one workspace." />
    <WorkspacePanel title={bi('إنشاء مسودة سريعة', 'Create a quick draft')}><form className="workspace-form" onSubmit={(e) => { e.preventDefault(); create.mutate(form) }}><input required placeholder={bi('اسم المشروع بالعربية','Arabic project name')} value={form.name_ar} onChange={(e)=>setForm({...form,name_ar:e.target.value})}/><input placeholder="English name" value={form.name_en} onChange={(e)=>setForm({...form,name_en:e.target.value})}/><input placeholder={bi('وصف مختصر','Short description')} value={form.short_description} onChange={(e)=>setForm({...form,short_description:e.target.value})}/><button className="button button-primary" disabled={create.isPending}>{bi('إنشاء المسودة','Create draft')}</button></form></WorkspacePanel>
    <WorkspacePanel title={bi('قائمة المشاريع','Startup list')}><DataTable empty={bi('لا توجد مشاريع بعد.','No startups yet.')} rows={rows} columns={[{key:'name_ar',label:bi('المشروع','Startup'),render:(r)=>r.name_ar||r.name_en},{key:'status',label:bi('الحالة','Status')},{key:'profile_completion_score',label:bi('الاكتمال','Completion'),render:(r)=>`${r.profile_completion_score ?? r.completion_percentage ?? 0}%`},{key:'stage',label:bi('المرحلة','Stage')}]} /></WorkspacePanel></div>
}
