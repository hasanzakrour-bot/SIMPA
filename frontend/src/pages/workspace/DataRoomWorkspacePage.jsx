import { useQuery } from '@tanstack/react-query'
import { useParams } from 'react-router-dom'
import { workflowService } from '../../services/workflowService'
import { useBilingual } from '../../hooks/useBilingual'
import { JsonPreview, WorkspaceHeader, WorkspacePanel } from '../../components/WorkspaceUi'
export function DataRoomWorkspacePage(){const{projectId}=useParams();const{bi}=useBilingual();const q=useQuery({queryKey:['data-room',projectId],queryFn:()=>workflowService.dataRoom(projectId)});return <div className="workspace-page"><WorkspaceHeader titleAr="غرفة البيانات" titleEn="Data room" descriptionAr="مجلدات ووثائق خاصة مع صلاحيات مؤقتة وسجل فتح وتنزيل." descriptionEn="Private folders and documents with expiring permissions and file activity logs."/><WorkspacePanel title={bi('محتويات غرفة البيانات','Data room contents')}><JsonPreview value={q.data}/></WorkspacePanel></div>}
