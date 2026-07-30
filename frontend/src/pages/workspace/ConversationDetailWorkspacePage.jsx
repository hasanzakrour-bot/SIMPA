import { useEffect, useMemo, useState } from 'react'
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { useParams } from 'react-router-dom'
import { workflowService } from '../../services/workflowService'
import { getEcho } from '../../realtime/echo'
import { useBilingual } from '../../hooks/useBilingual'
import { WorkspaceHeader, WorkspacePanel } from '../../components/WorkspaceUi'

export function ConversationDetailWorkspacePage(){
  const {id}=useParams(); const {bi}=useBilingual(); const client=useQueryClient(); const [body,setBody]=useState('')
  const q=useQuery({queryKey:['conversation',id],queryFn:()=>workflowService.conversation(id)})
  const send=useMutation({mutationFn:()=>workflowService.sendMessage(id,{body}),onSuccess:()=>{setBody('');client.invalidateQueries({queryKey:['conversation',id]})}})
  useEffect(()=>{const echo=getEcho();const channel=echo.private(`conversation.${id}`);channel.listen('.message.sent',()=>client.invalidateQueries({queryKey:['conversation',id]}));return()=>echo.leave(`conversation.${id}`)},[id,client])
  const messages=useMemo(()=>q.data?.messages??[],[q.data])
  return <div className="workspace-page"><WorkspaceHeader titleAr="المحادثة الاستثمارية" titleEn="Investment conversation" descriptionAr="رسائل ومرفقات فورية محمية بصلاحيات المشاركين." descriptionEn="Real-time messages and attachments protected by participant policies."/><WorkspacePanel title={bi('الرسائل','Messages')}><div className="conversation-stream">{messages.map((m)=><article key={m.id}><strong>{m.sender_name||m.sender_user_id}</strong><p>{m.body}</p><small>{m.created_at}</small></article>)}</div><form className="workspace-form" onSubmit={(e)=>{e.preventDefault();if(body.trim())send.mutate()}}><textarea value={body} onChange={(e)=>setBody(e.target.value)} placeholder={bi('اكتب رسالة...','Write a message...')}/><button className="button button-primary" disabled={send.isPending}>{bi('إرسال','Send')}</button></form></WorkspacePanel></div>
}
