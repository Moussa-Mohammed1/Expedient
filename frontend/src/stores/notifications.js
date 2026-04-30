import { reactive } from 'vue'

const state = reactive({
  success: '',
  error: '',
  validation: '',
  message: '',
  visible: {
    success: false,
    error: false,
    validation: false,
  },
})

const timers = {}

function showType(type, text) {
  if (!text) return
  state[type] = text
  state.visible[type] = false

  if (timers[type]) {
    clearTimeout(timers[type])
  }

  requestAnimationFrame(() => {
    state.visible[type] = true
  })

  timers[type] = setTimeout(() => {
    state.visible[type] = false
  }, 3000)
}

export function useNotifications() {
  function notifySuccess(text) {
    showType('success', text)
  }

  function notifyError(text) {
    showType('error', text)
  }

  function notifyValidation(text) {
    showType('validation', text)
  }

  function notifyMessage(text) {
    state.message = text
  }

  function handleApiError(err, fallback = 'Something went wrong.') {
    const errors = err?.response?.data?.errors
    if (errors && typeof errors === 'object') {
      const firstKey = Object.keys(errors)[0]
      const firstMsg = Array.isArray(errors[firstKey]) ? errors[firstKey][0] : errors[firstKey]
      if (firstMsg) {
        notifyValidation(firstMsg)
        return firstMsg
      }
    }
    const msg = err?.response?.data?.message || fallback
    notifyError(msg)
    return msg
  }

  return {
    state,
    notifySuccess,
    notifyError,
    notifyValidation,
    notifyMessage,
    handleApiError,
  }
}
