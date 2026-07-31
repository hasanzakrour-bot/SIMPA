import { createBrowserRouter } from 'react-router-dom'
import { AuthLayout } from '../layouts/AuthLayout'
import { DashboardLayout } from '../layouts/DashboardLayout'
import { PublicLayout } from '../layouts/PublicLayout'
import { AdminVerificationDetailPage } from '../pages/admin/AdminVerificationDetailPage'
import { AdminVerificationsPage } from '../pages/admin/AdminVerificationsPage'
import { DashboardPage } from '../pages/DashboardPage'
import { DownloadAppPage } from '../pages/DownloadAppPage'
import { HomePage } from '../pages/HomePage'
import { HowItWorksPage } from '../pages/HowItWorksPage'
import { InvestorProfilePage } from '../pages/InvestorProfilePage'
import { LoginPage } from '../pages/LoginPage'
import { NotFoundPage } from '../pages/NotFoundPage'
import { ProfilePage } from '../pages/ProfilePage'
import { PublicSupportPage } from '../pages/PublicSupportPage'
import { RegisterPage } from '../pages/RegisterPage'
import { StartupOwnerProfilePage } from '../pages/StartupOwnerProfilePage'
import { TrustTransparencyPage } from '../pages/TrustTransparencyPage'
import { VerificationPage } from '../pages/VerificationPage'
import { AccessRoute, GuestRoute, ProtectedRoute } from './guards'
import { AdminOperationsWorkspacePage } from '../pages/workspace/AdminOperationsWorkspacePage'
import { AdminReportsWorkspacePage } from '../pages/workspace/AdminReportsWorkspacePage'
import { AdminSupportWorkspacePage } from '../pages/workspace/AdminSupportWorkspacePage'
import { AdminTeamWorkspacePage } from '../pages/workspace/AdminTeamWorkspacePage'
import { CollaborationWorkspacePage } from '../pages/workspace/CollaborationWorkspacePage'
import { ComplaintsWorkspacePage } from '../pages/workspace/ComplaintsWorkspacePage'
import { ConversationDetailWorkspacePage } from '../pages/workspace/ConversationDetailWorkspacePage'
import { DataRoomWorkspacePage } from '../pages/workspace/DataRoomWorkspacePage'
import { DealDetailWorkspacePage } from '../pages/workspace/DealDetailWorkspacePage'
import { DealsWorkspacePage } from '../pages/workspace/DealsWorkspacePage'
import { InvestmentWorkflowPage } from '../pages/workspace/InvestmentWorkflowPage'
import { InvestorPreferencesWorkspacePage } from '../pages/workspace/InvestorPreferencesWorkspacePage'
import { MatchingWorkspacePage } from '../pages/workspace/MatchingWorkspacePage'
import { NotificationsWorkspacePage } from '../pages/workspace/NotificationsWorkspacePage'
import { StartupProjectsPage } from '../pages/workspace/StartupProjectsPage'
import { StartupProjectWorkspacePage } from '../pages/workspace/StartupProjectWorkspacePage'
import { SupportTicketDetailPage } from '../pages/workspace/SupportTicketDetailPage'
import { SupportWorkspacePage } from '../pages/workspace/SupportWorkspacePage'

export const router = createBrowserRouter([
 {element:<PublicLayout/>,children:[
  {path:'/',element:<HomePage/>},
  {path:'/how-it-works',element:<HowItWorksPage/>},
  {path:'/trust-transparency',element:<TrustTransparencyPage/>},
  {path:'/support',element:<PublicSupportPage/>},
  {path:'/download',element:<DownloadAppPage/>},
 ]},
 {element:<GuestRoute/>,children:[{element:<AuthLayout/>,children:[{path:'/login',element:<LoginPage/>},{path:'/register',element:<RegisterPage/>}]}]},
 {element:<ProtectedRoute/>,children:[{element:<DashboardLayout/>,children:[
  {path:'/app',element:<DashboardPage/>},{path:'/app/profile',element:<ProfilePage/>},{path:'/app/notifications',element:<NotificationsWorkspacePage/>},{path:'/app/complaints',element:<ComplaintsWorkspacePage/>},{path:'/app/support',element:<SupportWorkspacePage/>},{path:'/app/support/:id',element:<SupportTicketDetailPage/>},{path:'/app/investments',element:<InvestmentWorkflowPage/>},{path:'/app/deals',element:<DealsWorkspacePage/>},{path:'/app/deals/:id',element:<DealDetailWorkspacePage/>},{path:'/app/collaboration',element:<CollaborationWorkspacePage/>},{path:'/app/conversations/:id',element:<ConversationDetailWorkspacePage/>},{path:'/app/data-rooms/:projectId',element:<DataRoomWorkspacePage/>},
  {element:<AccessRoute roles={['startup_owner']}/>,children:[{path:'/app/startup-owner-profile',element:<StartupOwnerProfilePage/>},{path:'/app/startups',element:<StartupProjectsPage/>},{path:'/app/startups/:id',element:<StartupProjectWorkspacePage/>}]},
  {element:<AccessRoute roles={['investor']}/>,children:[{path:'/app/investor-profile',element:<InvestorProfilePage/>},{path:'/app/investor/preferences',element:<InvestorPreferencesWorkspacePage/>},{path:'/app/investor/matches',element:<MatchingWorkspacePage/>}]},
  {element:<AccessRoute roles={['startup_owner','investor']}/>,children:[{path:'/app/verification',element:<VerificationPage/>}]},
  {element:<AccessRoute permission="verifications.manage"/>,children:[{path:'/app/admin/verifications',element:<AdminVerificationsPage/>},{path:'/app/admin/verifications/:id',element:<AdminVerificationDetailPage/>}]},
  {element:<AccessRoute permission="support.tickets.manage"/>,children:[{path:'/app/admin/support',element:<AdminSupportWorkspacePage/>},{path:'/app/admin/support/:id',element:<SupportTicketDetailPage admin/>}]},
  {element:<AccessRoute permission="admin-team.manage"/>,children:[{path:'/app/admin/team',element:<AdminTeamWorkspacePage/>}]},
  {element:<AccessRoute roles={['super_admin','reviewer','platform_analyst']}/>,children:[{path:'/app/admin/operations',element:<AdminOperationsWorkspacePage/>},{path:'/app/admin/reports',element:<AdminReportsWorkspacePage/>}]},
 ]}]},
 {path:'*',element:<NotFoundPage/>},
])
