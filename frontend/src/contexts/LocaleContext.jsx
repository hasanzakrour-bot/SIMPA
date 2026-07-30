import { createContext, useContext, useEffect, useMemo } from 'react'
import { useTranslation } from 'react-i18next'

const LocaleContext = createContext(null)

export function LocaleProvider({ children }) {
  const { i18n, t } = useTranslation()
  const locale = i18n.resolvedLanguage === 'en' ? 'en' : 'ar'

  useEffect(() => {
    localStorage.setItem('simpa_locale', locale)
    document.documentElement.lang = locale
    document.documentElement.dir = locale === 'ar' ? 'rtl' : 'ltr'
  }, [locale])

  const value = useMemo(() => ({
    locale,
    direction: locale === 'ar' ? 'rtl' : 'ltr',
    dateLocale: locale === 'ar' ? 'ar-SY' : 'en-US',
    setLocale: (nextLocale) => i18n.changeLanguage(nextLocale === 'en' ? 'en' : 'ar'),
    toggleLocale: () => i18n.changeLanguage(locale === 'ar' ? 'en' : 'ar'),
    t,
    formatDate: (value, options = {}) => value ? new Intl.DateTimeFormat(locale === 'ar' ? 'ar-SY' : 'en-US', options).format(new Date(value)) : '—',
    formatDateTime: (value, options = {}) => value ? new Intl.DateTimeFormat(locale === 'ar' ? 'ar-SY' : 'en-US', { dateStyle: 'medium', timeStyle: 'short', ...options }).format(new Date(value)) : '—',
    formatNumber: (value, options = {}) => new Intl.NumberFormat(locale === 'ar' ? 'ar-SY' : 'en-US', options).format(value ?? 0),
  }), [i18n, locale, t])

  return <LocaleContext.Provider value={value}>{children}</LocaleContext.Provider>
}

export function useLocale() {
  const context = useContext(LocaleContext)
  if (!context) throw new Error('useLocale must be used inside LocaleProvider')
  return context
}
