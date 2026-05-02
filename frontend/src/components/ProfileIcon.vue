<template>
  <div v-if="user">
    <div class="relative z-60 inline-block text-left group">
      <button
        type="button"
        class="flex items-center justify-center h-10 w-10 rounded-full overflow-hidden border cursor-pointer focus:outline-none"
      >
        <img :src="avatarUrl" alt="User Avatar" class="h-full w-full object-cover" />
      </button>

      <div
        class="absolute right-0 mt-2 w-70 bg-[#1c1c1c] rounded-md shadow-xl border border-gray-700 opacity-0 invisible group-focus-within:visible group-focus-within:opacity-100 transition-all duration-200 z-50 overflow-hidden"
      >
        <div class="px-4 py-3 border-b border-gray-700 flex items-center justify-between">
          <div class="min-w-0 max-w-38">
            <p class="text-xs text-gray-400">Signed in as</p>
            <p class="block max-w-38 truncate text-xs font-semibold text-white">{{ user.name }}</p>
            <p class="text-xs text-gray-500 mt-0.5 capitalize">
              {{ user.role?.title || 'User' }}
            </p>
          </div>
          <img
            :src="avatarUrl"
            alt="User Avatar"
            class="h-10 w-10 rounded-full object-cover border border-gray-600"
          />
        </div>

        <div class="py-1 border-b border-gray-700">
          <RouterLink
            to="/home"
            class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
          >
            <i class="fa-solid fa-house w-5 text-center mr-1"></i>Home
          </RouterLink>
          <RouterLink
            :to="`/profile/${user.id}`"
            class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
          >
            <i class="fa-regular fa-user w-5 text-center mr-1"></i>Profile
          </RouterLink>
          <RouterLink
            to="/explore"
            class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
          >
            <i class="fa-regular fa-compass w-5 text-center mr-1"></i>Explore
          </RouterLink>
          <RouterLink
            to="/salles"
            class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
          >
            <i class="fa-regular fa-building w-5 text-center mr-1"></i>Salles
          </RouterLink>
          <RouterLink
            to="/communities"
            class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
          >
            <i class="fa-regular fa-message w-5 text-center mr-1"></i> Communities
          </RouterLink>
          <RouterLink
            to="/favorites"
            class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
          >
            <i class="fa-regular fa-bookmark w-5 text-center mr-1"></i> Favorites
          </RouterLink>

          <template v-if="roleTitle === 'admin'">
            <RouterLink
              to="/admin/dashboard"
              class="block px-4 py-2 text-sm text-yellow-500 hover:bg-[#30363d] hover:text-white transition-colors"
            >
              <i class="fa-solid fa-crown mr-1 text-center w-5"></i> Admin
            </RouterLink>
            <RouterLink
              to="/coach/salles"
              class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
            >
              <i class="fa-solid fa-crown mr-1 text-center w-5"></i> Coach
            </RouterLink>
          </template>

          <RouterLink
            v-if="roleTitle === 'coach'"
            to="/coach/salles"
            class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
          >
            <i class="fa-solid fa-crown mr-1 text-center w-5"></i> Coach
          </RouterLink>
        </div>

        <RouterLink
          to="/reports"
          class="block px-4 py-2 mt-1 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white transition-colors"
        >
          <i class="fa-solid fa-flag mr-1 text-center w-5"></i> Reports
        </RouterLink>

        <form @submit.prevent="handleLogout" class="py-1">
          <button
            type="submit"
            class="w-full text-left px-4 cursor-pointer py-2 text-sm text-gray-300 hover:bg-[#30363d] hover:text-white"
          >
            <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center mr-1"></i> Sign out
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { resolveAvatarUrl } from '@/utils/formatters'

const router = useRouter()
const { state, roleTitle, logout } = useAuth()
const { notifyError } = useNotifications()

const user = computed(() => state.user)
const avatarUrl = computed(() => resolveAvatarUrl(user.value?.avatar))

async function handleLogout() {
  await logout()
  notifyError('You have been logged out.')
  router.push('/login')
}
</script>
