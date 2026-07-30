import { useMutation, useQuery } from '@tanstack/react-query'
import { useEffect, useState } from 'react'
import { useForm } from 'react-hook-form'
import { Alert, CompletionBar, FormField, InlineLoader, PageHeader, PageLoader } from '../components/Ui'
import { TagInput } from '../components/TagInput'
import { queryClient } from '../app/queryClient'
import { useLocale } from '../contexts/LocaleContext'
import { getApiError } from '../services/apiClient'
import { profileService } from '../services/profileService'
import { emptyToNull, numberOrNull } from '../utils/payload'

const investorTypeValues = ['angel_investor', 'venture_capital', 'investment_company', 'incubator', 'accelerator', 'strategic_corporate', 'family_office', 'institutional_investor', 'government_investor', 'investor_network']

export function InvestorProfilePage() {
  const locale = useLocale()
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')
  const profile = useQuery({ queryKey: ['profile', 'investor'], queryFn: profileService.getInvestor })
  const { register, handleSubmit, reset, setValue, watch } = useForm({ defaultValues: { investor_type: '', investor_bio: '', investment_years_experience: '', expertise_areas: [], languages: [], total_investment_capacity: '', capacity_currency: 'USD', represents_organization: false } })
  const expertise = watch('expertise_areas') || []
  const languages = watch('languages') || []

  useEffect(() => {
    if (!profile.data) return
    reset({ investor_type: profile.data.investor_type || '', investor_bio: profile.data.investor_bio || '', investment_years_experience: profile.data.investment_years_experience ?? '', expertise_areas: profile.data.expertise_areas || [], languages: profile.data.languages || [], total_investment_capacity: profile.data.total_investment_capacity ?? '', capacity_currency: profile.data.capacity_currency || 'USD', represents_organization: Boolean(profile.data.represents_organization) })
  }, [profile.data, reset])

  const mutation = useMutation({ mutationFn: profileService.updateInvestor, onSuccess: (data) => { queryClient.setQueryData(['profile', 'investor'], data); setMessage(locale.t('investorProfile.saved')); setError('') }, onError: (err) => { setError(getApiError(err)); setMessage('') } })
  const onSubmit = (values) => mutation.mutate({ investor_type: emptyToNull(values.investor_type), investor_bio: emptyToNull(values.investor_bio), investment_years_experience: numberOrNull(values.investment_years_experience), expertise_areas: values.expertise_areas || [], languages: values.languages || [], total_investment_capacity: numberOrNull(values.total_investment_capacity), capacity_currency: values.capacity_currency?.toUpperCase() || null, represents_organization: Boolean(values.represents_organization) })

  if (profile.isLoading) return <PageLoader />
  return <div className="page-stack"><PageHeader eyebrow={locale.t('investorProfile.eyebrow')} title={locale.t('investorProfile.title')} description={locale.t('investorProfile.description')} /><section className="content-card"><CompletionBar value={profile.data?.completion_percentage} label={locale.t('investorProfile.completion')} /><Alert type="success" onClose={() => setMessage('')}>{message}</Alert><Alert type="error" onClose={() => setError('')}>{error}</Alert><form className="form-grid section-form" onSubmit={handleSubmit(onSubmit)}><FormField label={locale.t('investorProfile.type')}><select {...register('investor_type')}><option value="">{locale.t('investorProfile.selectType')}</option>{investorTypeValues.map((value) => <option value={value} key={value}>{locale.t(`investorProfile.types.${value}`)}</option>)}</select></FormField><FormField label={locale.t('investorProfile.experienceYears')}><input type="number" min="0" max="80" {...register('investment_years_experience')} /></FormField><FormField label={locale.t('investorProfile.capacity')}><input type="number" min="0" step="0.01" {...register('total_investment_capacity')} /></FormField><FormField label={locale.t('investorProfile.currency')}><input maxLength="3" placeholder="USD" {...register('capacity_currency')} /></FormField><FormField label={locale.t('investorProfile.bio')} className="full-width"><textarea rows="5" {...register('investor_bio')} /></FormField><div className="form-section-title full-width"><h2>{locale.t('investorProfile.expertise')}</h2><p>{locale.t('investorProfile.expertiseHint')}</p></div><div className="full-width"><TagInput value={expertise} onChange={(value) => setValue('expertise_areas', value, { shouldDirty: true })} placeholder={locale.t('investorProfile.expertisePlaceholder')} /></div><div className="form-section-title full-width"><h2>{locale.t('investorProfile.languages')}</h2></div><div className="full-width"><TagInput value={languages} onChange={(value) => setValue('languages', value, { shouldDirty: true })} placeholder={locale.t('investorProfile.languagePlaceholder')} max={20} /></div><div className="checkbox-group full-width"><label><input type="checkbox" {...register('represents_organization')} /><span>{locale.t('investorProfile.representsOrganization')}</span></label></div><div className="form-actions full-width"><button className="button button-primary" disabled={mutation.isPending} type="submit">{mutation.isPending ? <><InlineLoader /> {locale.t('common.saving')}</> : locale.t('common.save')}</button></div></form></section></div>
}
