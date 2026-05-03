<template>
  <div>
    <header
      class="fixed top-0 left-0 right-0 flex w-full items-center justify-between bg-[#111111] px-6 lg:px-8 py-3 z-50"
    >
      <button
        type="button"
        @click="mobileMenuOpen = !mobileMenuOpen"
        class="text-white md:hidden hover:text-gray-300 focus:outline-none p-2"
      >
        <i class="fa-solid fa-bars"></i>
      </button>

      <div class="z-10">
        <RouterLink to="/home" class="text-white font-bold text-xl tracking-wide">Expedient</RouterLink>
      </div>

      <nav
        class="hidden lg:flex w-auto min-w-[50%] left-1/2 top-5 items-center justify-center rounded-full bg-[#373636] px-8 py-3 cursor-pointer ring-white/5 transition"
      >
        <ul class="flex items-center justify-around gap-8 text-sm font-medium tracking-wide">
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
        <ProfileIcon />
      </div>

      <div class="flex lg:hidden z-10">
        <ProfileIcon />
      </div>
    </header>

    <div class="h-26"></div>

    <div
      v-show="mobileMenuOpen"
      class="lg:hidden bg-[#1c1c1c] fixed top-26 left-0 right-0 z-50 border-t border-white/10 shadow-lg max-h-[calc(100vh-6.5rem)] overflow-y-auto"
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
        </ul>

        <div class="border-t border-white/10 pt-4 flex flex-col gap-4">
          <button
            type="button"
            @click="handleLogout"
            class="w-full bg-yellow-500 text-black font-semibold py-2 rounded-lg text-center"
          >
            Logout
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import ProfileIcon from '@/components/ProfileIcon.vue'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'

const route = useRoute()
const router = useRouter()
const { logout } = useAuth()
const { notifyError } = useNotifications()

const mobileMenuOpen = ref(false)

const navLinks = [
  { name: 'My salles', path: 'coach/salles' },
  { name: 'Reviews', path: 'coach/opinions' },
  { name: 'Specialities', path: 'specialities' },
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
