import { useEffect, useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { ArrowLeft, ArrowRight, Send } from 'lucide-react'
import { Link, useParams } from 'react-router-dom'
import { EmptyState, StatusBadge, SubmitButton, WorkspaceHeader, WorkspacePanel } from '../../components/WorkspaceUi'
import { useAuth } from '../../contexts/AuthContext'
import { useBilingual } from '../../hooks/useBilingual'
import { getEcho } from '../../realtime/echo'
import { workflowService } from '../../services/workflowService'

export function SupportTicketDetailPage({admin=false}){
 const{id}=useParams(),auth=useAuth(),{bi,locale,formatDateTime}=useBilingual(),Arrow=locale==='ar'?ArrowRight:ArrowLeft,client=useQueryClient(),[body,setBody]=useState(''),[internal,setInternal]=useState(false)
 const query=useQuery({queryKey:['support-ticket',id],queryFn:()=>workflowService.supportTicket(id)})
 const reply=useMutation({mutationFn:()=>workflowService.replySupportTicket(id,{body,is_internal:internal},admin),onSuccess:()=>{setBody('');setInternal(false);client.invalidateQueries({queryKey:['support-ticket',id]})}})
 useEffect(()=>{const echo=getEcho();const channel=echo.private(`support-ticket.${id}`);channel.listen('.support.message.sent',()=>client.invalidateQueries({queryKey:['support-ticket',id]}));return()=>echo.leave(`support-ticket.${id}`)},[id,client])
 const ticket=query.data
 if(!ticket&&!query.isLoading)return <EmptyState title={bi('الطلب غير موجود','Ticket not found')}/>
 if(!ticket)return null
 return <div className="workspace-page"><WorkspaceHeader titleAr={ticket.subject} titleEn={ticket.subject} descriptionAr={`${ticket.reference} · ${ticket.category}`} descriptionEn={`${ticket.reference} · ${ticket.category}`} actions={<Link className="button button-ghost" to={admin?'/app/admin/support':'/app/support'}><Arrow/>{bi('العودة','Back')}</Link>}/><div className="ticket-detail-meta"><StatusBadge value={ticket.status}/><span>{bi('الأولوية','Priority')}: <strong>{ticket.priority}</strong></span><span>{bi('المسؤول','Assignee')}: <strong>{ticket.assignee?.name||bi('غير معين','Unassigned')}</strong></span></div><WorkspacePanel title={bi('المحادثة','Conversation')}><div className="support-thread">{(ticket.messages||[]).map(m=><article className={`${m.sender?.id===auth.user?.id?'own':''} ${m.is_internal?'internal':''}`} key={m.id}><header><strong>{m.sender?.name}</strong><span>{formatDateTime(m.created_at||m.sent_at)}</span>{m.is_internal&&<em>{bi('ملاحظة داخلية','Internal note')}</em>}</header><p>{m.body}</p></article>)}</div>{ticket.status!=='closed'&&<form className="support-reply" onSubmit={e=>{e.preventDefault();reply.mutate()}}><textarea required rows="4" value={body} onChange={e=>setBody(e.target.value)} placeholder={bi('اكتب ردك...','Write your reply...')}/>{admin&&<label className="check-field"><input type="checkbox" checked={internal} onChange={e=>setInternal(e.target.checked)}/><span>{bi('ملاحظة داخلية لا تظهر للمستخدم','Internal note hidden from requester')}</span></label>}<SubmitButton pending={reply.isPending}><Send/>{bi('إرسال','Send')}</SubmitButton></form>}</WorkspacePanel></div>
}
