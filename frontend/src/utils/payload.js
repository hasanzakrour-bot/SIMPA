export function emptyToNull(value) {
  return value === '' || value === undefined ? null : value
}

export function numberOrNull(value) {
  if (value === '' || value === null || value === undefined) return null
  const parsed = Number(value)
  return Number.isNaN(parsed) ? null : parsed
}

export function compactStrings(values = []) {
  return values.map((value) => String(value).trim()).filter(Boolean)
}

export function downloadBlob(response, fallbackName = 'document') {
  const disposition = response.headers?.['content-disposition'] || ''
  const utf8Name = disposition.match(/filename\*=UTF-8''([^;]+)/i)?.[1]
  const plainName = disposition.match(/filename="?([^";]+)"?/i)?.[1]
  const filename = decodeURIComponent(utf8Name || plainName || fallbackName)
  const url = URL.createObjectURL(response.data)
  const link = document.createElement('a')
  link.href = url
  link.download = filename
  document.body.appendChild(link)
  link.click()
  link.remove()
  URL.revokeObjectURL(url)
}
