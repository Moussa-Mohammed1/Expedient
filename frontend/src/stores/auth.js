import { computed, reactive } from 'vue'
import api from '@/services/api'

const state = reactive({
  user: null,
  token: localStorage.getItem('expedient_token') || null,
  initialized: false,
  loading: false,
  isSuspended: false,
  suspension: null,
})

export function useAuth() {
  const isAuthenticated = computed(() => Boolean(state.token && state.user))
  const roleTitle = computed(() => (state.user?.role?.title || 'user').toLowerCase())
  const isAdmin = computed(() => roleTitle.value === 'admin')
  const isCoach = computed(() => roleTitle.value === 'coach')
  const canAccessCoach = computed(() => Boolean(state.user?.coach) || isAdmin.value || isCoach.value)

  async function fetchMe(force = false) {
    if (!state.token) {
      state.user = null
      state.initialized = true
      return null
    }

    if (state.initialized && !force && state.user) {
      return state.user
    }

    state.loading = true
    try {
      const { data } = await api.get('/auth/me')
      state.user = data.user
      state.isSuspended = Boolean(data.isSuspended)
      state.suspension = data.suspension || null
      state.initialized = true
      return state.user
    } catch (error) {
      if (error.response?.status === 401) {
        clearAuth()
      }
      state.initialized = true
      return null
    } finally {
      state.loading = false
    }
  }

  async function login(credentials) {
    const { data } = await api.post('/auth/login', credentials)
    state.token = data.token
    localStorage.setItem('expedient_token', data.token)
    state.user = data.user
    state.isSuspended = Boolean(data.isSuspended)
    state.suspension = data.suspension || null
    state.initialized = true
    return data
  }

  async function register(payload) {
    const { data } = await api.post('/auth/register', payload)
    state.token = data.token
    localStorage.setItem('expedient_token', data.token)
    state.user = data.user
    state.isSuspended = Boolean(data.isSuspended)
    state.suspension = data.suspension || null
    state.initialized = true
    return data
  }

  async function logout() {
    try {
      if (state.token) {
        await api.post('/auth/logout')
      }
    } catch {
      // ignore logout error if token already invalid
    } finally {
      clearAuth()
    }
  }

  function clearAuth() {
    state.token = null
    state.user = null
    state.isSuspended = false
    state.suspension = null
    state.initialized = true
    localStorage.removeItem('expedient_token')
  }

  function setUser(user) {
    state.user = user
  }

  return {
    state,
    isAuthenticated,
    roleTitle,
    isAdmin,
    isCoach,
    canAccessCoach,
    fetchMe,
    login,
    register,
    logout,
    clearAuth,
    setUser,
  }
}
