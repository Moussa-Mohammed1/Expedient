<template>
  <div class="bg-black font-mono text-gray-100 flex items-center justify-center min-h-screen p-6">
    <section class="py-4 font-sans">
      <div class="max-w-md w-full p-8 rounded-2xl shadow-2xl text-center">
        <AppLogo />
        <h2 class="text-xl font-semibold text-gray-200">Account Suspended</h2>
        <p class="mt-2 text-sm text-gray-400">Your access has been restricted by the Expedient Admin team.</p>

        <hr class="my-6 border-gray-800" />

        <div v-if="user" class="text-left space-y-4">
          <div>
            <label class="text-xs font-uppercase tracking-widest text-gray-500 uppercase">User Details</label>
            <div class="mt-1 flex items-center space-x-3 bg-white/5 p-3 rounded-lg border border-white/10">
              <img
                class="h-10 w-10 rounded-full bg-gray-700 flex items-center justify-center text-lg font-bold text-white object-cover"
                :src="resolveAvatarUrl(user.avatar)"
                alt="Avatar"
              />
              <div>
                <p class="text-sm font-medium text-white">{{ user.name }}</p>
                <p class="text-xs text-gray-400">{{ user.email }}</p>
              </div>
            </div>
          </div>

          <div v-if="suspension">
            <label class="text-[10px] font-bold tracking-[0.2em] text-gray-500 uppercase">Suspension Period</label>
            <div class="mt-2 flex items-center justify-between bg-white/5 border border-white/10 p-3 rounded-xl">
              <span class="text-xs text-gray-400">Expires at:</span>
              <span class="text-sm font-mono text-white">
                {{ formatSuspensionExpiry(suspension.expires_at) }}
              </span>
            </div>
          </div>

          <div v-if="suspension">
            <label class="text-xs font-uppercase tracking-widest text-gray-500 uppercase">Reason for Suspension</label>
            <div class="mt-1 bg-red-500/5 border border-red-500/20 p-4 rounded-lg">
              <p class="text-sm text-gray-300 leading-relaxed italic">
                "{{ suspension.reason }}"
              </p>
            </div>
          </div>
        </div>

        <div class="mt-8">
          <form @submit.prevent="handleLogout">
            <button
              type="submit"
              class="w-full py-3 px-4 bg-white text-black font-bold rounded-full hover:bg-gray-200 transition-colors duration-200"
            >
              Log Out
            </button>
          </form>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLogo from '@/components/AppLogo.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { formatSuspensionExpiry, resolveAvatarUrl } from '@/utils/formatters'

const route = useRoute()
const router = useRouter()
const { logout } = useAuth()

const user = ref(null)
const suspension = ref(null)

onMounted(async () => {
  try {
    const { data } = await api.get(`/suspended/${route.params.user}`)
    user.value = data.user
    suspension.value = data.suspension
  } catch {
    // ignore
  }
})

async function handleLogout() {
  await logout()
  router.push('/login')
}
</script>
