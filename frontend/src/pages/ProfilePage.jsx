import { zodResolver } from '@hookform/resolvers/zod'
import { useMutation, useQuery } from '@tanstack/react-query'
import { useEffect, useMemo, useState } from 'react'
import { useForm } from 'react-hook-form'
import { z } from 'zod'
import { Alert, CompletionBar, FormField, InlineLoader, PageHeader, PageLoader } from '../components/Ui'
import { queryClient } from '../app/queryClient'
import { useLocale } from '../contexts/LocaleContext'
import { locationService } from '../services/locationService'
import { profileService } from '../services/profileService'
import { getApiError } from '../services/apiClient'
import { emptyToNull, numberOrNull } from '../utils/payload'

export function ProfilePage() {
  const locale = useLocale()
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')
  const profile = useQuery({ queryKey: ['profile', 'common'], queryFn: profileService.getCommon })
  const countries = useQuery({ queryKey: ['locations', 'countries'], queryFn: locationService.countries })
  const schema = useMemo(() => z.object({
    nationality_country_id: z.any().optional(), residence_country_id: z.any().optional(), governorate_id: z.any().optional(), city_id: z.any().optional(),
    phone_country_code: z.string().max(12).optional(), phone_number: z.string().optional(), general_address: z.string().max(255).optional(),
    birth_date: z.string().optional(), job_title: z.string().max(120).optional(), bio: z.string().max(3000).optional(), years_experience: z.any().optional(),
    linkedin_url: z.union([z.literal(''), z.string().url(locale.t('profile.validation.linkedin'))]).optional(), website_url: z.union([z.literal(''), z.string().url(locale.t('profile.validation.website'))]).optional(),
    preferred_language: z.enum(['ar', 'en']).optional(), email_notifications: z.boolean(), phone_notifications: z.boolean(), in_app_notifications: z.boolean(),
  }), [locale])
  const { register, handleSubmit, reset, watch, formState: { errors } } = useForm({ resolver: zodResolver(schema), defaultValues: { preferred_language: 'ar', email_notifications: true, phone_notifications: false, in_app_notifications: true } })
  const residenceCountryId = watch('residence_country_id')
  const governorateId = watch('governorate_id')
  const governorates = useQuery({ queryKey: ['locations', 'governorates', residenceCountryId], queryFn: () => locationService.governorates(residenceCountryId), enabled: Boolean(residenceCountryId) })
  const cities = useQuery({ queryKey: ['locations', 'cities', governorateId], queryFn: () => locationService.cities(governorateId), enabled: Boolean(governorateId) })
  const localizedName = (item) => item?.[locale.locale === 'ar' ? 'name_ar' : 'name_en'] || item?.name_en || item?.name_ar || ''

  useEffect(() => {
    if (!profile.data) return
    const p = profile.data
    reset({
      nationality_country_id: p.nationality_country_id || '', residence_country_id: p.residence_country_id || '', governorate_id: p.governorate_id || '', city_id: p.city_id || '',
      phone_country_code: p.phone_country_code || '', phone_number: p.phone_number || '', general_address: p.general_address || '', birth_date: p.birth_date || '', job_title: p.job_title || '', bio: p.bio || '', years_experience: p.years_experience ?? '', linkedin_url: p.linkedin_url || '', website_url: p.website_url || '', preferred_language: p.preferred_language || 'ar',
      email_notifications: p.communication_preferences?.email ?? true, phone_notifications: p.communication_preferences?.phone ?? false, in_app_notifications: p.communication_preferences?.in_app ?? true,
    })
  }, [profile.data, reset])

  const mutation = useMutation({ mutationFn: profileService.updateCommon, onSuccess: (data) => { queryClient.setQueryData(['profile', 'common'], data); setMessage(locale.t('profile.saved')); setError('') }, onError: (err) => { setError(getApiError(err)); setMessage('') } })
  const onSubmit = (values) => mutation.mutate({
    nationality_country_id: numberOrNull(values.nationality_country_id), residence_country_id: numberOrNull(values.residence_country_id), governorate_id: numberOrNull(values.governorate_id), city_id: numberOrNull(values.city_id), years_experience: numberOrNull(values.years_experience),
    phone_country_code: emptyToNull(values.phone_country_code), phone_number: emptyToNull(values.phone_number), general_address: emptyToNull(values.general_address), birth_date: emptyToNull(values.birth_date), job_title: emptyToNull(values.job_title), bio: emptyToNull(values.bio), linkedin_url: emptyToNull(values.linkedin_url), website_url: emptyToNull(values.website_url), preferred_language: values.preferred_language,
    communication_preferences: { email: values.email_notifications, phone: values.phone_notifications, in_app: values.in_app_notifications },
  })

  if (profile.isLoading || countries.isLoading) return <PageLoader />

  return <div className="page-stack"><PageHeader eyebrow={locale.t('profile.eyebrow')} title={locale.t('profile.title')} description={locale.t('profile.description')} /><section className="content-card"><CompletionBar value={profile.data?.completion_percentage} /><Alert type="success" onClose={() => setMessage('')}>{message}</Alert><Alert type="error" onClose={() => setError('')}>{error}</Alert><form className="form-grid section-form" onSubmit={handleSubmit(onSubmit)}><div className="form-section-title full-width"><h2>{locale.t('profile.locationContact')}</h2><p>{locale.t('profile.privacyHint')}</p></div><FormField label={locale.t('profile.nationality')} error={errors.nationality_country_id?.message}><select {...register('nationality_country_id')}><option value="">{locale.t('common.selectCountry')}</option>{countries.data?.map((country) => <option value={country.id} key={country.id}>{localizedName(country)}</option>)}</select></FormField><FormField label={locale.t('profile.residenceCountry')}><select {...register('residence_country_id')}><option value="">{locale.t('common.selectCountry')}</option>{countries.data?.map((country) => <option value={country.id} key={country.id}>{localizedName(country)}</option>)}</select></FormField><FormField label={locale.t('profile.governorate')}><select {...register('governorate_id')} disabled={!residenceCountryId || governorates.isLoading}><option value="">{locale.t('common.selectGovernorate')}</option>{governorates.data?.map((item) => <option value={item.id} key={item.id}>{localizedName(item)}</option>)}</select></FormField><FormField label={locale.t('profile.city')}><select {...register('city_id')} disabled={!governorateId || cities.isLoading}><option value="">{locale.t('common.selectCity')}</option>{cities.data?.map((item) => <option value={item.id} key={item.id}>{localizedName(item)}</option>)}</select></FormField><FormField label={locale.t('profile.phoneCode')}><input placeholder="+963" {...register('phone_country_code')} /></FormField><FormField label={locale.t('profile.phone')} error={errors.phone_number?.message}><input inputMode="tel" {...register('phone_number')} /></FormField><FormField label={locale.t('profile.generalAddress')} className="full-width"><input placeholder={locale.t('profile.addressPlaceholder')} {...register('general_address')} /></FormField><div className="form-section-title full-width"><h2>{locale.t('profile.professionalExperience')}</h2></div><FormField label={locale.t('profile.jobTitle')}><input {...register('job_title')} /></FormField><FormField label={locale.t('profile.experienceYears')}><input type="number" min="0" max="80" {...register('years_experience')} /></FormField><FormField label={locale.t('profile.birthDate')}><input type="date" {...register('birth_date')} /></FormField><FormField label={locale.t('profile.preferredLanguage')}><select {...register('preferred_language')}><option value="ar">{locale.t('common.arabic')}</option><option value="en">{locale.t('common.english')}</option></select></FormField><FormField label={locale.t('profile.bio')} className="full-width"><textarea rows="5" {...register('bio')} /></FormField><FormField label="LinkedIn" error={errors.linkedin_url?.message}><input type="url" placeholder="https://linkedin.com/in/..." {...register('linkedin_url')} /></FormField><FormField label={locale.t('profile.website')} error={errors.website_url?.message}><input type="url" placeholder="https://..." {...register('website_url')} /></FormField><div className="form-section-title full-width"><h2>{locale.t('profile.communicationPreferences')}</h2></div><div className="checkbox-group full-width"><label><input type="checkbox" {...register('email_notifications')} /><span>{locale.t('profile.emailNotifications')}</span></label><label><input type="checkbox" {...register('phone_notifications')} /><span>{locale.t('profile.phoneNotifications')}</span></label><label><input type="checkbox" {...register('in_app_notifications')} /><span>{locale.t('profile.inAppNotifications')}</span></label></div><div className="form-actions full-width"><button className="button button-primary" disabled={mutation.isPending} type="submit">{mutation.isPending ? <><InlineLoader /> {locale.t('common.saving')}</> : locale.t('common.save')}</button></div></form></section></div>
}
