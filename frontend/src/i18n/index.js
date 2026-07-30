import i18n from 'i18next'
import { initReactI18next } from 'react-i18next'
import { ar } from './locales/ar'
import { en } from './locales/en'

const storedLanguage = localStorage.getItem('simpa_locale')
const initialLanguage = storedLanguage === 'en' ? 'en' : 'ar'

i18n
  .use(initReactI18next)
  .init({
    resources: { ar, en },
    lng: initialLanguage,
    fallbackLng: 'ar',
    supportedLngs: ['ar', 'en'],
    interpolation: { escapeValue: false },
    returnObjects: true,
  })

export default i18n
