import { zodResolver } from '@hookform/resolvers/zod'
import { useMemo, useState } from 'react'
import { useForm } from 'react-hook-form'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import { z } from 'zod'
import { Alert, FormField, InlineLoader } from '../components/Ui'
import { useAuth } from '../contexts/AuthContext'
import { useLocale } from '../contexts/LocaleContext'
import { getApiError, getValidationErrors } from '../services/apiClient'

export function RegisterPage() {
  const [params] = useSearchParams()
  const initialRole = params.get('role') === 'investor' ? 'investor' : 'startup_owner'
  const [serverError, setServerError] = useState('')
  const auth = useAuth()
  const locale = useLocale()
  const navigate = useNavigate()
  const schema = useMemo(() => z.object({
    role: z.enum(['startup_owner', 'investor']),
    name: z.string().min(2, locale.t('register.validation.name')).max(120),
    email: z.string().email(locale.t('register.validation.email')),
    password: z.string().min(8, locale.t('register.validation.passwordLength')).regex(/[A-Za-z]/, locale.t('register.validation.passwordLetter')).regex(/[0-9]/, locale.t('register.validation.passwordNumber')),
    password_confirmation: z.string(),
  }).refine((data) => data.password === data.password_confirmation, { path: ['password_confirmation'], message: locale.t('register.validation.confirmation') }), [locale])
  const { register, watch, setValue, handleSubmit, setError, formState: { errors, isSubmitting } } = useForm({ resolver: zodResolver(schema), defaultValues: { role: initialRole, name: '', email: '', password: '', password_confirmation: '' } })
  const role = watch('role')

  const onSubmit = async (values) => {
    setServerError('')
    try {
      await auth.register({ ...values, device_name: 'simpa-web' })
      navigate('/app/profile', { replace: true })
    } catch (error) {
      Object.entries(getValidationErrors(error)).forEach(([field, messages]) => setError(field, { message: messages[0] }))
      setServerError(getApiError(error, locale.t('register.error')))
    }
  }

  return <div className="auth-card auth-card-wide"><div className="auth-card-header"><span className="eyebrow">{locale.t('register.eyebrow')}</span><h1>{locale.t('register.title')}</h1><p>{locale.t('register.description')}</p></div><div className="role-selector"><button className={role === 'startup_owner' ? 'active' : ''} type="button" onClick={() => setValue('role', 'startup_owner')}><strong>{locale.t('register.ownerTitle')}</strong><span>{locale.t('register.ownerDescription')}</span></button><button className={role === 'investor' ? 'active' : ''} type="button" onClick={() => setValue('role', 'investor')}><strong>{locale.t('register.investorTitle')}</strong><span>{locale.t('register.investorDescription')}</span></button></div><Alert type="error">{serverError}</Alert><form className="form-grid" onSubmit={handleSubmit(onSubmit)} noValidate><input type="hidden" {...register('role')} /><FormField label={locale.t('register.fullName')} error={errors.name?.message} required><input autoComplete="name" {...register('name')} /></FormField><FormField label={locale.t('register.email')} error={errors.email?.message} required><input type="email" autoComplete="email" {...register('email')} /></FormField><FormField label={locale.t('register.password')} error={errors.password?.message} hint={locale.t('register.passwordHint')} required><input type="password" autoComplete="new-password" {...register('password')} /></FormField><FormField label={locale.t('register.passwordConfirmation')} error={errors.password_confirmation?.message} required><input type="password" autoComplete="new-password" {...register('password_confirmation')} /></FormField><div className="form-actions full-width"><button className="button button-primary button-block" type="submit" disabled={isSubmitting}>{isSubmitting ? <><InlineLoader /> {locale.t('register.submitting')}</> : locale.t('register.submit')}</button></div></form><p className="auth-switch">{locale.t('register.hasAccount')} <Link to="/login">{locale.t('register.login')}</Link></p></div>
}
