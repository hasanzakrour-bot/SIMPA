import { useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { ArrowLeft, ArrowRight, Filter, Headphones, UserRoundCheck } from 'lucide-react'
import { Link } from 'react-router-dom'
import { EmptyState, StatusBadge, WorkspaceHeader, WorkspacePanel } from '../../components/WorkspaceUi'
import { useBilingual } from '../../hooks/useBilingual'
import { workflowService } from '../../services/workflowService'

export function AdminSupportWorkspacePage(){
 const{bi,locale}=useBilingual(),Arrow=locale==='ar'?ArrowLeft:ArrowRight,client=useQueryClient(),[filters,setFilters]=useState({status:'',priority:'',search:''})
 const query=useQuery({queryKey:['admin-support',filters],queryFn:()=>workflowService.adminSupportTickets(filters)})
 const team=useQuery({queryKey:['admin-team-for-support'],queryFn:workflowService.adminTeam})
 const manage=useMutation({mutationFn:({id,payload})=>workflowService.manageSupportTicket(id,payload),onSuccess:()=>client.invalidateQueries({queryKey:['admin-support']})})
 const rows=Array.isArray(query.data)?query.data:query.data?.data??[]
 const agents=(Array.isArray(team.data)?team.data:team.data?.data??[]).filter(member=>member.status==='active'&&(member.roles||[]).some(role=>['support_agent','reviewer'].includes(role)))
 return <div className="workspace-page"><WorkspaceHeader titleAr="صندوق دعم المنصة" titleEn="Platform support inbox" descriptionAr="فرز الطلبات وتعيين المسؤول وتحديث الحالة مع إمكانية إضافة ملاحظات داخلية." descriptionEn="Triage tickets, assign ownership, update status and add internal notes."/>
 <WorkspacePanel title={bi('الطلبات','Tickets')} actions={<div className="filter-mark"><Filter/>{rows.length}</div>}><div className="filter-row"><input placeholder={bi('بحث بالمرجع أو الموضوع','Search reference or subject')} value={filters.search} onChange={e=>setFilters({...filters,search:e.target.value})}/><select value={filters.status} onChange={e=>setFilters({...filters,status:e.target.value})}><option value="">{bi('كل الحالات','All statuses')}</option>{['open','in_progress','waiting_for_user','resolved','closed'].map(x=><option key={x} value={x}>{x.replaceAll('_',' ')}</option>)}</select><select value={filters.priority} onChange={e=>setFilters({...filters,priority:e.target.value})}><option value="">{bi('كل الأولويات','All priorities')}</option>{['low','normal','high','urgent'].map(x=><option key={x} value={x}>{x}</option>)}</select></div>{rows.length?<div className="admin-ticket-table">{rows.map(t=><article key={t.id}><Link to={`/app/admin/support/${t.id}`}><Headphones/><div><span>{t.reference}</span><strong>{t.subject}</strong><small>{t.requester?.name} · {t.category}</small></div></Link><StatusBadge value={t.status}/><label className="ticket-assignee"><UserRoundCheck/><select aria-label={bi('الموظف المسؤول','Assignee')} value={t.assignee?.id??''} onChange={e=>manage.mutate({id:t.id,payload:{assigned_to_user_id:e.target.value?Number(e.target.value):null}})}><option value="">{bi('غير معين','Unassigned')}</option>{agents.map(agent=><option key={agent.id} value={agent.id}>{agent.name}</option>)}</select></label><select value={t.status} onChange={e=>manage.mutate({id:t.id,payload:{status:e.target.value}})}>{['open','in_progress','waiting_for_user','resolved','closed'].map(x=><option key={x} value={x}>{x.replaceAll('_',' ')}</option>)}</select><Link className="icon-link" to={`/app/admin/support/${t.id}`}><Arrow/></Link></article>)}</div>:<EmptyState title={bi('لا توجد طلبات مطابقة','No matching tickets')}/>}</WorkspacePanel></div>
}
