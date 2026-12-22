// Small client for the Laravel API (/api/*).
// In dev, Vite proxies /api to the Laravel server (see vite.config.js).
const BASE = import.meta.env.VITE_API_URL || '/api'

async function request(path, options = {}) {
  const res = await fetch(BASE + path, {
    headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
    ...options,
  })
  const body = await res.json().catch(() => ({}))
  if (!res.ok) {
    const error = new Error(body.message || `Fehler ${res.status}`)
    error.status = res.status
    error.errors = body.errors || {}
    throw error
  }
  return body
}

const query = (params = {}) => {
  const q = new URLSearchParams(
    Object.entries(params).filter(([, v]) => v !== undefined && v !== null && v !== '' && v !== false),
  ).toString()
  return q ? `?${q}` : ''
}

export const api = {
  kategorien: () => request('/kategorien').then((r) => r.data),
  orte: () => request('/orte').then((r) => r.data),
  /** params: kategorie, ort, q, zertifiziert, min_halal, sort (halal|kunden|neu|name), per_page, page */
  laeden: (params) => request('/laeden' + query(params)),
  laden: (slug) => request(`/laeden/${encodeURIComponent(slug)}`).then((r) => r.data),
  bewerten: (slug, data) =>
    request(`/laeden/${encodeURIComponent(slug)}/bewertungen`, {
      method: 'POST',
      body: JSON.stringify(data),
    }).then((r) => r.data),
}

export const FALLBACK_BILD = new URL('./assets/media/shopImage.jpeg', import.meta.url).href
