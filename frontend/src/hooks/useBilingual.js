import { useLocale } from '../contexts/LocaleContext'

export function useBilingual() {
  const locale = useLocale()
  const bi = (ar, en) => locale.locale === 'ar' ? ar : en
  return { ...locale, bi }
}
