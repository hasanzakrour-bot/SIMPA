import { zodResolver } from '@hookform/resolvers/zod'
import { useMutation, useQuery } from '@tanstack/react-query'
import { useEffect, useState } from 'react'
import { useForm } from 'react-hook-form'
import { z } from 'zod'
import { queryClient } from '../app/queryClient'
import { Alert, CompletionBar, FormField, InlineLoader, PageHeader, PageLoader } from '../components/Ui'
import { getApiError } from '../services/apiClient'
import { locationService } from '../services/locationService'
import { profileService } from '../services/profileService'
import { emptyToNull, numberOrNull } from '../utils/payload'

const schema = z.object({
  location_input_mode: z.enum(['manual', 'directory']),
  nationality_country_id: z.any().optional(),
  residence_country_id: z.any().optional(),
  governorate_id: z.any().optional(),
  city_id: z.any().optional(),
  nationality_text: z.string().max(120).optional(),
  residence_country_text: z.string().max(120).optional(),
  region_text: z.string().max(160).optional(),
  city_text: z.string().max(160).optional(),
  postal_code: z.string().max(32).optional(),
  phone_country_code: z.string().max(12).optional(),
  phone_number: z.string().optional(),
  general_address: z.string().max(255).optional(),
  birth_date: z.string().optional(),
  job_title: z.string().max(120).optional(),
  bio: z.string().max(3000).optional(),
  years_experience: z.any().optional(),
  linkedin_url: z.union([z.literal(''), z.string().url('رابط LinkedIn غير صالح.')]).optional(),
  website_url: z.union([z.literal(''), z.string().url('رابط الموقع غير صالح.')]).optional(),
  preferred_language: z.enum(['ar', 'en']).optional(),
  email_notifications: z.boolean(),
  phone_notifications: z.boolean(),
  in_app_notifications: z.boolean(),
})

export function ProfilePage() {
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')
  const profile = useQuery({ queryKey: ['profile', 'common'], queryFn: profileService.getCommon })
  const countries = useQuery({ queryKey: ['locations', 'countries'], queryFn: locationService.countries })
  const {
    register,
    handleSubmit,
    reset,
    watch,
    formState: { errors },
  } = useForm({
    resolver: zodResolver(schema),
    defaultValues: {
      location_input_mode: 'manual',
      preferred_language: 'ar',
      email_notifications: true,
      phone_notifications: false,
      in_app_notifications: true,
    },
  })

  const locationMode = watch('location_input_mode')
  const residenceCountryId = watch('residence_country_id')
  const governorateId = watch('governorate_id')
  const governorates = useQuery({
    queryKey: ['locations', 'governorates', residenceCountryId],
    queryFn: () => locationService.governorates(residenceCountryId),
    enabled: locationMode === 'directory' && Boolean(residenceCountryId),
  })
  const cities = useQuery({
    queryKey: ['locations', 'cities', governorateId],
    queryFn: () => locationService.cities(governorateId),
    enabled: locationMode === 'directory' && Boolean(governorateId),
  })

  useEffect(() => {
    if (!profile.data) return
    const p = profile.data
    reset({
      location_input_mode: p.location_input_mode || (p.residence_country_text || p.city_text ? 'manual' : 'directory'),
      nationality_country_id: p.nationality_country_id || '',
      residence_country_id: p.residence_country_id || '',
      governorate_id: p.governorate_id || '',
      city_id: p.city_id || '',
      nationality_text: p.nationality_text || '',
      residence_country_text: p.residence_country_text || '',
      region_text: p.region_text || '',
      city_text: p.city_text || '',
      postal_code: p.postal_code || '',
      phone_country_code: p.phone_country_code || '',
      phone_number: p.phone_number || '',
      general_address: p.general_address || '',
      birth_date: p.birth_date || '',
      job_title: p.job_title || '',
      bio: p.bio || '',
      years_experience: p.years_experience ?? '',
      linkedin_url: p.linkedin_url || '',
      website_url: p.website_url || '',
      preferred_language: p.preferred_language || 'ar',
      email_notifications: p.communication_preferences?.email ?? true,
      phone_notifications: p.communication_preferences?.phone ?? false,
      in_app_notifications: p.communication_preferences?.in_app ?? true,
    })
  }, [profile.data, reset])

  const mutation = useMutation({
    mutationFn: profileService.updateCommon,
    onSuccess: (data) => {
      queryClient.setQueryData(['profile', 'common'], data)
      setMessage('تم حفظ الملف الشخصي والعنوان بنجاح.')
      setError('')
    },
    onError: (err) => {
      setError(getApiError(err))
      setMessage('')
    },
  })

  const onSubmit = (values) => {
    const manual = values.location_input_mode === 'manual'
    mutation.mutate({
      location_input_mode: values.location_input_mode,
      nationality_country_id: manual ? null : numberOrNull(values.nationality_country_id),
      residence_country_id: manual ? null : numberOrNull(values.residence_country_id),
      governorate_id: manual ? null : numberOrNull(values.governorate_id),
      city_id: manual ? null : numberOrNull(values.city_id),
      nationality_text: manual ? emptyToNull(values.nationality_text) : null,
      residence_country_text: manual ? emptyToNull(values.residence_country_text) : null,
      region_text: manual ? emptyToNull(values.region_text) : null,
      city_text: manual ? emptyToNull(values.city_text) : null,
      postal_code: emptyToNull(values.postal_code),
      years_experience: numberOrNull(values.years_experience),
      phone_country_code: emptyToNull(values.phone_country_code),
      phone_number: emptyToNull(values.phone_number),
      general_address: emptyToNull(values.general_address),
      birth_date: emptyToNull(values.birth_date),
      job_title: emptyToNull(values.job_title),
      bio: emptyToNull(values.bio),
      linkedin_url: emptyToNull(values.linkedin_url),
      website_url: emptyToNull(values.website_url),
      preferred_language: values.preferred_language,
      communication_preferences: {
        email: values.email_notifications,
        phone: values.phone_notifications,
        in_app: values.in_app_notifications,
      },
    })
  }

  if (profile.isLoading || countries.isLoading) return <PageLoader />

  return (
    <div className="page-stack">
      <PageHeader
        eyebrow="PROFILE"
        title="الملف الشخصي العام"
        description="أدخل عنوانك يدوياً من أي دولة أو استخدم القوائم الجاهزة عند توفر موقعك. لن يظهر العنوان الدقيق للمستخدمين الآخرين."
      />
      <section className="content-card">
        <CompletionBar value={profile.data?.completion_percentage} />
        <Alert type="success" onClose={() => setMessage('')}>{message}</Alert>
        <Alert type="error" onClose={() => setError('')}>{error}</Alert>

        <form className="form-grid section-form" onSubmit={handleSubmit(onSubmit)}>
          <div className="form-section-title full-width">
            <h2>الموقع والتواصل</h2>
            <p>الإدخال اليدوي هو الخيار الافتراضي ولا يعتمد على الدول والمدن الموجودة في قاعدة البيانات.</p>
          </div>

          <FormField label="طريقة إدخال الموقع" className="full-width">
            <select {...register('location_input_mode')}>
              <option value="manual">إدخال يدوي لأي دولة ومدينة</option>
              <option value="directory">استخدام القوائم الجاهزة</option>
            </select>
          </FormField>

          {locationMode === 'manual' ? (
            <>
              <FormField label="الجنسية">
                <input placeholder="مثال: سوري" {...register('nationality_text')} />
              </FormField>
              <FormField label="دولة الإقامة">
                <input placeholder="اكتب الدولة يدوياً" {...register('residence_country_text')} />
              </FormField>
              <FormField label="المحافظة أو الولاية أو الإقليم">
                <input placeholder="اكتب المنطقة الإدارية" {...register('region_text')} />
              </FormField>
              <FormField label="المدينة">
                <input placeholder="اكتب المدينة" {...register('city_text')} />
              </FormField>
            </>
          ) : (
            <>
              <FormField label="الجنسية" error={errors.nationality_country_id?.message}>
                <select {...register('nationality_country_id')}>
                  <option value="">اختر الدولة</option>
                  {countries.data?.map((country) => <option value={country.id} key={country.id}>{country.name_ar}</option>)}
                </select>
              </FormField>
              <FormField label="بلد الإقامة">
                <select {...register('residence_country_id')}>
                  <option value="">اختر الدولة</option>
                  {countries.data?.map((country) => <option value={country.id} key={country.id}>{country.name_ar}</option>)}
                </select>
              </FormField>
              <FormField label="المحافظة أو الولاية">
                <select {...register('governorate_id')} disabled={!residenceCountryId || governorates.isLoading}>
                  <option value="">اختر المحافظة</option>
                  {governorates.data?.map((item) => <option value={item.id} key={item.id}>{item.name_ar}</option>)}
                </select>
              </FormField>
              <FormField label="المدينة">
                <select {...register('city_id')} disabled={!governorateId || cities.isLoading}>
                  <option value="">اختر المدينة</option>
                  {cities.data?.map((item) => <option value={item.id} key={item.id}>{item.name_ar}</option>)}
                </select>
              </FormField>
            </>
          )}

          <FormField label="الرمز البريدي">
            <input placeholder="اختياري" {...register('postal_code')} />
          </FormField>
          <FormField label="رمز الاتصال">
            <input placeholder="+963" {...register('phone_country_code')} />
          </FormField>
          <FormField label="رقم الهاتف" error={errors.phone_number?.message}>
            <input inputMode="tel" {...register('phone_number')} />
          </FormField>
          <FormField label="العنوان الكامل" className="full-width">
            <input
              placeholder="الحي، الشارع، رقم المبنى، الطابق أو أي تفاصيل يحتاجها المستخدم"
              {...register('general_address')}
            />
          </FormField>

          <div className="form-section-title full-width"><h2>الخبرة المهنية</h2></div>
          <FormField label="المسمى الوظيفي"><input {...register('job_title')} /></FormField>
          <FormField label="سنوات الخبرة"><input type="number" min="0" max="80" {...register('years_experience')} /></FormField>
          <FormField label="تاريخ الميلاد"><input type="date" {...register('birth_date')} /></FormField>
          <FormField label="اللغة المفضلة">
            <select {...register('preferred_language')}><option value="ar">العربية</option><option value="en">English</option></select>
          </FormField>
          <FormField label="نبذة شخصية" className="full-width"><textarea rows="5" {...register('bio')} /></FormField>
          <FormField label="LinkedIn" error={errors.linkedin_url?.message}><input type="url" placeholder="https://linkedin.com/in/..." {...register('linkedin_url')} /></FormField>
          <FormField label="الموقع الإلكتروني" error={errors.website_url?.message}><input type="url" placeholder="https://..." {...register('website_url')} /></FormField>

          <div className="form-section-title full-width"><h2>تفضيلات التواصل</h2></div>
          <div className="checkbox-group full-width">
            <label><input type="checkbox" {...register('email_notifications')} /><span>البريد الإلكتروني</span></label>
            <label><input type="checkbox" {...register('phone_notifications')} /><span>الهاتف</span></label>
            <label><input type="checkbox" {...register('in_app_notifications')} /><span>إشعارات داخل المنصة</span></label>
          </div>
          <div className="form-actions full-width">
            <button className="button button-primary" disabled={mutation.isPending} type="submit">
              {mutation.isPending ? <><InlineLoader /> جارٍ الحفظ...</> : 'حفظ التغييرات'}
            </button>
          </div>
        </form>
      </section>
    </div>
  )
}
