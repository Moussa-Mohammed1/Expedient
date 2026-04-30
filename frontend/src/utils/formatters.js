export function resolveImageUrl(path, fallbackUrl = '/assets/images/salle_default.jpeg') {
  if (!path) {
    return fallbackUrl
  }

  const trimmed = String(path).trim()
  if (!trimmed) {
    return fallbackUrl
  }

  if (/^https?:\/\//i.test(trimmed)) {
    return trimmed
  }

  const normalizedPath = trimmed.replace(/^\/+/, '')

  if (normalizedPath.startsWith('assets/') || normalizedPath.startsWith('storage/')) {
    return `/${normalizedPath}`
  }

  return `/storage/${normalizedPath}`
}

export function resolveAvatarUrl(path, fallbackUrl = '/assets/images/profile.jpeg') {
  if (!path) {
    return fallbackUrl
  }

  const trimmed = String(path).trim()
  if (!trimmed) {
    return fallbackUrl
  }

  if (/^https?:\/\//i.test(trimmed)) {
    return trimmed
  }

  const normalizedPath = trimmed.replace(/^\/+/, '')

  if (normalizedPath.startsWith('assets/') || normalizedPath.startsWith('storage/')) {
    return `/${normalizedPath}`
  }

  return `/storage/users/profiles/${normalizedPath}`
}

export function diffForHumans(dateStr) {
  if (!dateStr) return ''
  const date = new Date(dateStr)
  if (Number.isNaN(date.getTime())) return ''

  const diffSeconds = Math.floor((Date.now() - date.getTime()) / 1000)
  const abs = Math.abs(diffSeconds)
  const suffix = diffSeconds >= 0 ? 'ago' : 'from now'

  if (abs < 60) return `${abs} second${abs === 1 ? '' : 's'} ${suffix}`
  const mins = Math.floor(abs / 60)
  if (mins < 60) return `${mins} minute${mins === 1 ? '' : 's'} ${suffix}`
  const hours = Math.floor(mins / 60)
  if (hours < 24) return `${hours} hour${hours === 1 ? '' : 's'} ${suffix}`
  const days = Math.floor(hours / 24)
  if (days < 30) return `${days} day${days === 1 ? '' : 's'} ${suffix}`
  const months = Math.floor(days / 30)
  if (months < 12) return `${months} month${months === 1 ? '' : 's'} ${suffix}`
  const years = Math.floor(months / 12)
  return `${years} year${years === 1 ? '' : 's'} ${suffix}`
}

export function formatShortDate(dateStr) {
  if (!dateStr) return '--'
  const date = new Date(dateStr)
  if (Number.isNaN(date.getTime())) return '--'
  return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' })
}

export function formatLongDate(dateStr) {
  if (!dateStr) return '--'
  const date = new Date(dateStr)
  if (Number.isNaN(date.getTime())) return '--'
  return date.toLocaleDateString('en-US', { month: 'long', day: '2-digit', year: 'numeric' })
}

export function formatSuspensionExpiry(dateStr) {
  if (!dateStr) return '--'
  const date = new Date(dateStr)
  if (Number.isNaN(date.getTime())) return '--'
  const datePart = date.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })
  const timePart = date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true })
  return `${datePart} • ${timePart}`
}

export function formatFullDayDate() {
  return new Date().toLocaleDateString('en-US', {
    weekday: 'long',
    month: 'long',
    day: 'numeric',
    year: 'numeric',
  })
}

export function formatTimeHm(timeStr) {
  if (!timeStr) return ''
  const parts = String(timeStr).split(':')
  if (parts.length >= 2) {
    return `${parts[0].padStart(2, '0')}:${parts[1].padStart(2, '0')}`
  }
  return String(timeStr)
}
