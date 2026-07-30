import { createBrowserRouter } from 'react-router-dom'
import { AuthLayout } from '../layouts/AuthLayout'
import { DashboardLayout } from '../layouts/DashboardLayout'
import { PublicLayout } from '../layouts/PublicLayout'
import { AdminVerificationDetailPage } from '../pages/admin/AdminVerificationDetailPage'
import { AdminVerificationsPage } from '../pages/admin/AdminVerificationsPage'
import { DashboardPage } from '../pages/DashboardPage'
import { HomePage } from '../pages/HomePage'
import { InvestorProfilePage } from '../pages/InvestorProfilePage'
import { LoginPage } from '../pages/LoginPage'
import { NotFoundPage } from '../pages/NotFoundPage'
import { ProfilePage } from '../pages/ProfilePage'
import { RegisterPage } from '../pages/RegisterPage'
import { StartupOwnerProfilePage } from '../pages/StartupOwnerProfilePage'
import { VerificationPage } from '../pages/VerificationPage'
import { AccessRoute, GuestRoute, ProtectedRoute } from './guards'
import { StartupProjectsPage } from '../pages/workspace/StartupProjectsPage'
import { InvestorPreferencesWorkspacePage } from '../pages/workspace/InvestorPreferencesWorkspacePage'
import { MatchingWorkspacePage } from '../pages/workspace/MatchingWorkspacePage'
import { InvestmentWorkflowPage } from '../pages/workspace/InvestmentWorkflowPage'
import { DealsWorkspacePage } from '../pages/workspace/DealsWorkspacePage'
import { DealDetailWorkspacePage } from '../pages/workspace/DealDetailWorkspacePage'
import { CollaborationWorkspacePage } from '../pages/workspace/CollaborationWorkspacePage'
import { NotificationsWorkspacePage } from '../pages/workspace/NotificationsWorkspacePage'
import { ComplaintsWorkspacePage } from '../pages/workspace/ComplaintsWorkspacePage'
import { AdminOperationsWorkspacePage } from '../pages/workspace/AdminOperationsWorkspacePage'
import { AdminReportsWorkspacePage } from '../pages/workspace/AdminReportsWorkspacePage'
import { ConversationDetailWorkspacePage } from '../pages/workspace/ConversationDetailWorkspacePage'
import { DataRoomWorkspacePage } from '../pages/workspace/DataRoomWorkspacePage'

export const router = createBrowserRouter([
 { element:<PublicLayout/>,children:[{path:'/',element:<HomePage/>}] },
 { element:<GuestRoute/>,children:[{element:<AuthLayout/>,children:[{path:'/login',element:<LoginPage/>},{path:'/register',element:<RegisterPage/>}]}]},
 { element:<ProtectedRoute/>,children:[{element:<DashboardLayout/>,children:[
  {path:'/app',element:<DashboardPage/>},{path:'/app/profile',element:<ProfilePage/>},{path:'/app/notifications',element:<NotificationsWorkspacePage/>},{path:'/app/complaints',element:<ComplaintsWorkspacePage/>},{path:'/app/investments',element:<InvestmentWorkflowPage/>},{path:'/app/deals',element:<DealsWorkspacePage/>},{path:'/app/deals/:id',element:<DealDetailWorkspacePage/>},{path:'/app/collaboration',element:<CollaborationWorkspacePage/>},{path:'/app/conversations/:id',element:<ConversationDetailWorkspacePage/>},{path:'/app/data-rooms/:projectId',element:<DataRoomWorkspacePage/>},
  {element:<AccessRoute roles={['startup_owner']}/>,children:[{path:'/app/startup-owner-profile',element:<StartupOwnerProfilePage/>},{path:'/app/startups',element:<StartupProjectsPage/>}]},
  {element:<AccessRoute roles={['investor']}/>,children:[{path:'/app/investor-profile',element:<InvestorProfilePage/>},{path:'/app/investor/preferences',element:<InvestorPreferencesWorkspacePage/>},{path:'/app/investor/matches',element:<MatchingWorkspacePage/>}]},
  {element:<AccessRoute roles={['startup_owner','investor']}/>,children:[{path:'/app/verification',element:<VerificationPage/>}]},
  {element:<AccessRoute permission="verifications.manage"/>,children:[{path:'/app/admin/verifications',element:<AdminVerificationsPage/>},{path:'/app/admin/verifications/:id',element:<AdminVerificationDetailPage/>}]},
  {element:<AccessRoute roles={['super_admin','reviewer']}/>,children:[{path:'/app/admin/operations',element:<AdminOperationsWorkspacePage/>},{path:'/app/admin/reports',element:<AdminReportsWorkspacePage/>}]},
 ]}]},
 {path:'*',element:<NotFoundPage/>},
])
