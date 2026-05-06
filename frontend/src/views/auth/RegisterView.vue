<template>
  <div class="h-screen w-full overflow-hidden bg-black text-gray-900 text-xs flex items-center justify-center p-3 sm:p-4">
    <div class="w-full max-w-sm sm:max-w-md">
      <AppLogo />
      <div class="w-full bg-white p-4 sm:p-5 rounded-lg flex items-center justify-center">
        <div class="w-full">
          <div class="text-black font-bold text-center">Create account</div>
          <div class="mt-4 flex flex-col items-center">
            <div class="w-full flex-1">
              <form class="mx-auto w-full max-w-md" @submit.prevent="submit">
                <div class="space-y-1">
                  <label class="block text-sm font-semibold text-gray-700" for="name">
                    <span class="text-red-600 font-bold">* </span>Full Name
                  </label>
                  <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    class="w-full px-4 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white"
                  />
                  <p v-if="errors.name" class="text-xs text-red-600 font-semibold">{{ errors.name[0] }}</p>
                </div>

                <div class="mt-3 space-y-1">
                  <label class="block text-sm font-semibold text-gray-700" for="email">
                    <span class="text-red-600 font-bold">* </span>Email
                  </label>
                  <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="w-full px-4 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white"
                  />
                  <p v-if="errors.email" class="text-xs text-red-600 font-semibold">{{ errors.email[0] }}</p>
                </div>

                <div class="mt-3 space-y-1">
                  <label class="block text-sm font-semibold text-gray-700" for="password">
                    <span class="text-red-600 font-bold">* </span>Password
                  </label>
                  <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    class="w-full px-4 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white"
                  />
                  <p v-if="errors.password" class="text-xs text-red-600 font-semibold">{{ errors.password[0] }}</p>
                </div>

                <div class="mt-3 space-y-1">
                  <label class="block text-sm font-semibold text-gray-700" for="password_confirmation">
                    <span class="text-red-600 font-bold">* </span>Confirm Password
                  </label>
                  <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="w-full px-4 py-2 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white"
                  />
                </div>

                <div class="mt-3 flex items-start gap-2">
                  <input
                    id="is-coach-checkbox"
                    v-model="form.isCoach"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 mt-0.5"
                  />
                  <div>
                    <label for="is-coach-checkbox" class="text-sm text-gray-700">
                      I am a specialized <span class="text-red-600 font-bold">coach</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1">
                      You can request your verification badge after registration.
                    </p>
                  </div>
                </div>

                <div class="mt-3 flex justify-center">
                  <button
                    type="submit"
                    :disabled="loading"
                    class="text-white bg-black cursor-pointer rounded-xl px-4 py-1.5 w-full inline-flex items-center justify-center gap-2 disabled:opacity-60"
                  >
                    <span class="font-semibold">{{ loading ? 'Signing Up...' : 'Sign Up' }}</span>
                  </button>
                </div>

                <p class="mt-3 text-xs text-gray-600 text-center">
                  already have an account?
                  <RouterLink to="/login" class="text-blue-600 font-sans hover:underline ml-1">Log in</RouterLink>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import AppLogo from '@/components/AppLogo.vue'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'

const router = useRouter()
const { register } = useAuth()
const { notifyValidation } = useNotifications()

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  isCoach: false,
})

const loading = ref(false)
const errors = ref({})

async function submit() {
  loading.value = true
  errors.value = {}
  try {
    await register(form)
    router.push('/home')
  } catch (err) {
    if (err.response?.status === 422 && err.response.data?.errors) {
      errors.value = err.response.data.errors
      const firstField = Object.values(errors.value)[0]
      if (firstField?.[0]) notifyValidation(firstField[0])
    } else {
      notifyValidation(err.response?.data?.message || 'Registration failed.')
    }
  } finally {
    loading.value = false
  }
}
</script>
