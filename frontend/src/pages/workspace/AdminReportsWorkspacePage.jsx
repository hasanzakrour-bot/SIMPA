import { useQuery } from '@tanstack/react-query'
import { workflowService } from '../../services/workflowService'
import { useBilingual } from '../../hooks/useBilingual'
import { JsonPreview, WorkspaceHeader, WorkspacePanel } from '../../components/WorkspaceUi'

export function AdminReportsWorkspacePage(){
  const {bi}=useBilingual(); const q=useQuery({queryKey:['reports'],queryFn:workflowService.reports})
  const download=async(format)=>{const response=await workflowService.downloadReport(format);const url=URL.createObjectURL(response.data);const a=document.createElement('a');a.href=url;a.download=`simpa-report.${format}`;a.click();URL.revokeObjectURL(url)}
  return <div className="workspace-page"><WorkspaceHeader titleAr="التقارير والتحليلات" titleEn="Reports and analytics" descriptionAr="تقارير التحويل وقيمة الصفقات وأداء المطابقة مع تصدير متعدد الصيغ." descriptionEn="Conversion, deal value and matching performance with multi-format exports." actions={<div className="button-row"><button className="button button-secondary" onClick={()=>download('csv')}>CSV</button><button className="button button-secondary" onClick={()=>download('xls')}>Excel</button><button className="button button-secondary" onClick={()=>download('pdf')}>PDF</button></div>}/><WorkspacePanel title={bi('ملخص التقرير','Report summary')}><JsonPreview value={q.data}/></WorkspacePanel></div>
}
