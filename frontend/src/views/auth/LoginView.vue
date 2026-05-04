<template>
  <div class="min-h-screen w-full bg-black text-gray-900 text-sm flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-sm sm:max-w-md">
      <RouterLink to="/">
        <AppLogo />
      </RouterLink>

      <div class="w-full bg-white p-5 sm:p-8 rounded-lg mt-10 sm:mt-8 flex items-center justify-center">
        <div class="w-full">
          <div class="text-black font-bold text-center">
            Login
          </div>
          <div class="mt-6 flex flex-col items-center">
            <div class="w-full flex-1">
              <form class="mx-auto w-full max-w-md" @submit.prevent="submit">
                <div class="space-y-1">
                  <label class="block text-sm font-semibold text-gray-700" for="email">
                    <span class="text-red-600 font-bold">* </span>Email
                  </label>
                  <input
                    id="email"
                    v-model="form.email"
                    class="w-full px-6 py-3 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white"
                    type="email"
                    placeholder=""
                  />
                  <p v-if="errors.email" class="text-xs text-red-600 font-semibold">{{ errors.email[0] }}</p>
                  <p class="text-xs text-gray-600 font-semibold">Format: exemple@mail.com</p>
                </div>

                <div class="mt-4 space-y-1">
                  <label class="block text-sm font-semibold text-gray-700" for="password">
                    <span class="text-red-600 font-bold">* </span>Password
                  </label>
                  <input
                    id="password"
                    v-model="form.password"
                    class="w-full px-6 py-3 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white"
                    :type="showPassword ? 'text' : 'password'"
                    placeholder=""
                  />
                  <p v-if="errors.password" class="text-xs text-red-600 font-semibold">{{ errors.password[0] }}</p>
                </div>

                <div class="mt-4 flex items-center gap-2">
                  <input id="show-password" v-model="showPassword" type="checkbox" class="h-4 w-4 rounded border-gray-300" />
                  <label for="show-password" class="text-sm text-gray-500">Show Password</label>
                </div>

                <div class="mt-4 flex justify-center">
                  <button
                    type="submit"
                    :disabled="loading"
                    class="text-white bg-black cursor-pointer rounded-xl px-4 py-2 w-full inline-flex items-center justify-center gap-2 disabled:opacity-60"
                  >
                    <span class="font-semibold">{{ loading ? 'Logging in...' : 'Login' }}</span>
                  </button>
                </div>

                <p class="mt-4 text-xs text-gray-600 text-center">
                  don't have an account yet ?
                  <RouterLink to="/register" class="text-blue-600 font-sans hover:underline ml-1">Sign up</RouterLink>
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
const { login } = useAuth()
const { notifyValidation } = useNotifications()

const form = reactive({
  email: '',
  password: '',
})
const showPassword = ref(false)
const loading = ref(false)
const errors = ref({})

async function submit() {
  loading.value = true
  errors.value = {}
  try {
    const data = await login(form)
    if (data.isSuspended) {
      router.push(`/suspended/${data.user.id}`)
      return
    }
    router.push('/home')
  } catch (err) {
    if (err.response?.status === 422 && err.response.data?.errors) {
      errors.value = err.response.data.errors
      const firstField = Object.values(errors.value)[0]
      if (firstField?.[0]) notifyValidation(firstField[0])
    } else {
      notifyValidation(err.response?.data?.message || 'Login failed.')
    }
  } finally {
    loading.value = false
  }
}
</script>
