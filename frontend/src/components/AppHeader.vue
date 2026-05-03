<template>
  <div>
    <header
      class="fixed top-0 left-0 right-0 z-50 flex w-full items-center justify-between bg-[#111111] px-6 lg:px-8 py-3"
    >
      <button
        type="button"
        @click="mobileMenuOpen = !mobileMenuOpen"
        class="text-white md:hidden hover:text-gray-300 focus:outline-none p-2"
      >
        <i class="fa-solid fa-bars"></i>
      </button>

      <div class="z-10">
        <AppLogo />
      </div>

      <nav
        class="hidden lg:flex w-auto min-w-[50%] left-1/2 top-5 items-center justify-center rounded-full bg-[#373636] px-8 py-3 cursor-pointer ring-white/5 transition"
      >
        <ul class="flex items-center justify-around gap-8 text-sm font-medium">
          <li v-for="link in navLinks" :key="link.path" class="relative">
            <RouterLink
              :to="`/${link.path}`"
              class="text-white hover:text-gray-300 transition-colors"
              :class="{ 'font-bold': isActive(link.path) }"
            >
              {{ link.name }}
            </RouterLink>
            <span
              v-if="isActive(link.path)"
              class="absolute -bottom-1.5 left-1/2 h-1 w-1 -translate-x-1/2 rounded-full bg-[#ff5520]"
            ></span>
          </li>
        </ul>
      </nav>

      <div class="hidden lg:flex items-center px-3 justify-center rounded-full gap-3 box-border z-10">
        <template v-if="isAuthenticated">
          <span
            v-if="isVerifiedCoach"
            class="inline-flex items-center gap-1 rounded-full border border-yellow-500/50 bg-yellow-500/15 px-2.5 py-1 text-xs font-semibold text-yellow-400"
          >
            <i class="fa-solid fa-circle-check"></i>
            Verified
          </span>
          <CoachBadge v-else-if="showCoachBadgeButton" :coach="user.coach" />
          <ProfileIcon />
        </template>
      </div>

      <div class="flex lg:hidden z-10">
        <template v-if="isAuthenticated">
          <span
            v-if="isVerifiedCoach"
            class="inline-flex items-center gap-1 rounded-full border border-yellow-500/50 bg-yellow-500/15 px-2 py-1 text-[10px] font-semibold text-yellow-400 mr-2"
          >
            <i class="fa-solid fa-circle-check"></i>
            Verified
          </span>
          <CoachBadge v-else-if="showCoachBadgeButton" :coach="user.coach" />
        </template>
        <ProfileIcon />
      </div>
    </header>

    <div class="h-26"></div>

    <div
      v-show="mobileMenuOpen"
      class="lg:hidden bg-[#1c1c1c] fixed top-26 left-0 right-0 z-50 border-t border-white/10 shadow-lg overflow-y-auto"
    >
      <div class="px-6 py-4 flex flex-col gap-4">
        <ul class="flex flex-col gap-4 text-white">
          <li v-for="link in navLinks" :key="link.path">
            <RouterLink
              :to="`/${link.path}`"
              @click="mobileMenuOpen = false"
              :class="{ 'text-[#ff5520] font-bold': isActive(link.path) }"
            >
              {{ link.name }}
            </RouterLink>
          </li>
          <li v-if="user">
            <RouterLink
              :to="`/profile/${user.id}`"
              @click="mobileMenuOpen = false"
              :class="{ 'text-[#ff5520] font-bold': isActive('profile') }"
            >
              Profile
            </RouterLink>
          </li>
          <li v-if="roleTitle === 'admin'">
            <RouterLink
              to="/admin/dashboard"
              @click="mobileMenuOpen = false"
              :class="{ 'text-[#ff5520] font-bold': isActive('admin/dashboard') }"
            >
              Admin
            </RouterLink>
          </li>
        </ul>

        <div class="border-t border-white/10 pt-4 flex flex-col gap-4">
          <button
            v-if="isAuthenticated"
            type="button"
            @click="handleLogout"
            class="w-full bg-yellow-500 text-black font-semibold py-2 rounded-lg text-center"
          >
            Logout
          </button>
          <RouterLink
            v-else
            to="/login"
            class="w-full bg-[#ff5520] text-white py-2 rounded-xl text-center"
          >
            Login
          </RouterLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLogo from '@/components/AppLogo.vue'
import CoachBadge from '@/components/CoachBadge.vue'
import ProfileIcon from '@/components/ProfileIcon.vue'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'

const route = useRoute()
const router = useRouter()
const { state, isAuthenticated, roleTitle, logout } = useAuth()
const { notifyError } = useNotifications()

const mobileMenuOpen = ref(false)
const user = computed(() => state.user)

const isVerifiedCoach = computed(
  () => roleTitle.value === 'coach' && Boolean(user.value?.coach?.hasBadge)
)
const showCoachBadgeButton = computed(
  () => roleTitle.value === 'coach' && Boolean(user.value?.coach) && !user.value?.coach?.hasBadge
)

const navLinks = [
  { name: 'Home', path: 'home' },
  { name: 'Explore', path: 'explore' },
  { name: 'Coaches', path: 'coaches' },
  { name: 'Salles', path: 'salles' },
  { name: 'Communities', path: 'communities' },
  { name: 'Favorites', path: 'favorites' },
]

function isActive(path) {
  const current = route.path.replace(/^\/+/, '')
  return current === path || current.startsWith(`${path}/`)
}

async function handleLogout() {
  mobileMenuOpen.value = false
  await logout()
  notifyError('You have been logged out.')
  router.push('/login')
}
</script>
