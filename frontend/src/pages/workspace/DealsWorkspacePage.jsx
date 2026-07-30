import { useQuery } from '@tanstack/react-query'
import { Link } from 'react-router-dom'
import { workflowService } from '../../services/workflowService'
import { useBilingual } from '../../hooks/useBilingual'
import { DataTable, WorkspaceHeader, WorkspacePanel } from '../../components/WorkspaceUi'

export function DealsWorkspacePage(){const{bi}=useBilingual();const q=useQuery({queryKey:['deals'],queryFn:workflowService.deals});const rows=Array.isArray(q.data)?q.data:q.data?.data??[];return <div className="workspace-page"><WorkspaceHeader titleAr="الصفقات الاستثمارية" titleEn="Investment deals" descriptionAr="خط زمني كامل من قبول العرض حتى التمويل والإغلاق." descriptionEn="A complete timeline from offer acceptance to funding and closing."/><WorkspacePanel title={bi('الصفقات المفتوحة والمكتملة','Open and completed deals')}><DataTable empty={bi('لا توجد صفقات.','No deals.')} rows={rows} columns={[{key:'project',label:bi('المشروع','Startup'),render:(r)=>r.project?.name_ar||r.project?.name_en},{key:'status',label:bi('المرحلة','Stage')},{key:'agreed_amount',label:bi('المبلغ','Amount'),render:(r)=>`${r.agreed_amount} ${r.currency}`},{key:'id',label:bi('التفاصيل','Details'),render:(r)=><Link to={`/app/deals/${r.id}`}>{bi('عرض','Open')}</Link>}]} /></WorkspacePanel></div>}
