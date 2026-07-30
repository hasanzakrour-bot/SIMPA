import { zodResolver } from '@hookform/resolvers/zod'
import { useMemo, useState } from 'react'
import { useForm } from 'react-hook-form'
import { Link, useLocation, useNavigate } from 'react-router-dom'
import { z } from 'zod'
import { Alert, FormField, InlineLoader } from '../components/Ui'
import { useAuth } from '../contexts/AuthContext'
import { useLocale } from '../contexts/LocaleContext'
import { getApiError, getValidationErrors } from '../services/apiClient'

export function LoginPage() {
  const [serverError, setServerError] = useState('')
  const auth = useAuth()
  const locale = useLocale()
  const navigate = useNavigate()
  const location = useLocation()
  const schema = useMemo(() => z.object({
    email: z.string().email(locale.t('login.validation.email')),
    password: z.string().min(1, locale.t('login.validation.password')),
  }), [locale])
  const { register, handleSubmit, setError, formState: { errors, isSubmitting } } = useForm({ resolver: zodResolver(schema), defaultValues: { email: '', password: '' } })

  const onSubmit = async (values) => {
    setServerError('')
    try {
      await auth.login({ ...values, device_name: 'simpa-web' })
      navigate(location.state?.from?.pathname || '/app', { replace: true })
    } catch (error) {
      const validation = getValidationErrors(error)
      Object.entries(validation).forEach(([field, messages]) => setError(field, { message: messages[0] }))
      setServerError(getApiError(error, locale.t('login.error')))
    }
  }

  return <div className="auth-card"><div className="auth-card-header"><span className="eyebrow">{locale.t('login.eyebrow')}</span><h1>{locale.t('login.title')}</h1><p>{locale.t('login.description')}</p></div><Alert type="error">{serverError}</Alert><form className="form-stack" onSubmit={handleSubmit(onSubmit)} noValidate><FormField label={locale.t('login.email')} error={errors.email?.message} required><input type="email" autoComplete="email" {...register('email')} /></FormField><FormField label={locale.t('login.password')} error={errors.password?.message} required><input type="password" autoComplete="current-password" {...register('password')} /></FormField><button className="button button-primary button-block" type="submit" disabled={isSubmitting}>{isSubmitting ? <><InlineLoader /> {locale.t('login.submitting')}</> : locale.t('login.submit')}</button></form><p className="auth-switch">{locale.t('login.noAccount')} <Link to="/register">{locale.t('login.createAccount')}</Link></p></div>
}
