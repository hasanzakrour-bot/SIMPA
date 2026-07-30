import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react'
import { queryClient } from '../app/queryClient'
import { authService } from '../services/authService'
import { tokenStorage } from '../services/apiClient'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null)
  const [isBootstrapping, setIsBootstrapping] = useState(Boolean(tokenStorage.get()))

  const clearSession = useCallback(() => {
    tokenStorage.clear()
    setUser(null)
    queryClient.clear()
  }, [])

  const refreshUser = useCallback(async () => {
    if (!tokenStorage.get()) {
      setIsBootstrapping(false)
      return null
    }
    try {
      const currentUser = await authService.me()
      setUser(currentUser)
      return currentUser
    } catch {
      clearSession()
      return null
    } finally {
      setIsBootstrapping(false)
    }
  }, [clearSession])

  useEffect(() => { refreshUser() }, [refreshUser])
  useEffect(() => {
    const listener = () => clearSession()
    window.addEventListener('simpa:unauthorized', listener)
    return () => window.removeEventListener('simpa:unauthorized', listener)
  }, [clearSession])

  const authenticate = async (operation, payload) => {
    const session = await operation(payload)
    tokenStorage.set(session.access_token)
    setUser(session.user)
    return session.user
  }

  const login = (payload) => authenticate(authService.login, payload)
  const register = (payload) => authenticate(authService.register, payload)

  const logout = async () => {
    try { await authService.logout() } finally { clearSession() }
  }

  const logoutAll = async () => {
    try { await authService.logoutAll() } finally { clearSession() }
  }

  const value = useMemo(() => ({
    user,
    isBootstrapping,
    isAuthenticated: Boolean(user),
    roles: user?.roles || [],
    permissions: user?.permissions || [],
    login,
    register,
    logout,
    logoutAll,
    refreshUser,
    hasRole: (...roles) => roles.some((role) => user?.roles?.includes(role)),
    can: (permission) => user?.permissions?.includes(permission) || user?.roles?.includes('super_admin'),
  }), [user, isBootstrapping, refreshUser])

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
}

export function useAuth() {
  const context = useContext(AuthContext)
  if (!context) throw new Error('useAuth must be used inside AuthProvider')
  return context
}
