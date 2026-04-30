import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
  headers: {
    Accept: 'application/json',
  },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('expedient_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

api.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error.response?.status
    const data = error.response?.data

    if (status === 403 && data?.suspended && data?.user_id) {
      const target = `/suspended/${data.user_id}`
      if (window.location.pathname !== target) {
        window.location.href = target
      }
    } else if (status === 401) {
      localStorage.removeItem('expedient_token')
      const publicPaths = ['/', '/login', '/register']
      if (!publicPaths.includes(window.location.pathname) && !window.location.pathname.startsWith('/suspended')) {
        window.location.href = '/login'
      }
    }

    return Promise.reject(error)
  }
)

export default api
