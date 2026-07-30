import { Navigate, Outlet, useLocation } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'
import { PageLoader } from '../components/Ui'

export function ProtectedRoute() {
  const auth = useAuth()
  const location = useLocation()
  if (auth.isBootstrapping) return <PageLoader />
  if (!auth.isAuthenticated) return <Navigate to="/login" replace state={{ from: location }} />
  return <Outlet />
}

export function GuestRoute() {
  const auth = useAuth()
  if (auth.isBootstrapping) return <PageLoader />
  if (auth.isAuthenticated) return <Navigate to="/app" replace />
  return <Outlet />
}

export function AccessRoute({ roles = [], permission }) {
  const auth = useAuth()
  const allowedByRole = roles.length === 0 || roles.some((role) => auth.roles.includes(role))
  const allowedByPermission = !permission || auth.can(permission)
  if (!allowedByRole || !allowedByPermission) return <Navigate to="/app" replace />
  return <Outlet />
}
