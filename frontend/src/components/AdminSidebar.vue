<template>
  <div>
    <header class="lg:hidden sticky top-0 z-40 h-16 bg-[#111111] border-b border-zinc-800/80 px-4">
      <div class="h-full grid grid-cols-3 items-center">
        <div class="flex justify-start">
          <button
            type="button"
            @click="openMenu"
            aria-controls="admin-sidebar"
            :aria-expanded="mobileOpen ? 'true' : 'false'"
            class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-zinc-700 bg-[#111111] text-zinc-200 hover:text-white hover:border-zinc-500"
          >
            <span class="sr-only">Open admin menu</span>
            <i class="fa-solid fa-bars text-base"></i>
          </button>
        </div>

        <div class="flex justify-center">
          <AppLogo />
        </div>

        <div class="flex justify-end">
          <ProfileIcon />
        </div>
      </div>
    </header>

    <div
      v-if="mobileOpen"
      @click="closeMenu"
      class="fixed inset-0 z-40 bg-black/60 lg:hidden"
      aria-hidden="true"
    ></div>

    <aside
      id="admin-sidebar"
      :class="mobileOpen ? 'flex' : 'hidden lg:flex'"
      class="w-64 h-full bg-[#111111] border-r border-zinc-800/80 flex-col fixed left-0 top-0 bottom-0 z-50 shadow-2xl"
    >
      <div class="h-20 flex items-center justify-between px-6 border-b border-zinc-800/50 shrink-0">
        <AppLogo />
        <div class="flex items-center gap-3">
          <span class="text-yellow-500 text-[9px] font-bold rounded-md">
            Admin
          </span>
          <button
            type="button"
            @click="closeMenu"
            class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded-lg border border-zinc-700 text-zinc-300 hover:text-white hover:border-zinc-500"
          >
            <span class="sr-only">Close admin menu</span>
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>

      <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
        <RouterLink
          v-for="item in navItems"
          :key="item.href"
          :to="item.href"
          @click="closeMenu"
          class="flex items-center gap-3 px-3 py-3 rounded-xl font-medium group"
          :class="isActive(item) ? 'bg-[#111] text-yellow-500 font-semibold' : 'text-zinc-400 hover:text-white hover:bg-[#1c1c1c]'"
        >
          {{ item.label }}
        </RouterLink>
      </nav>

      <div class="p-4 border-t border-zinc-800/50 shrink-0">
        <div class="flex items-center justify-between p-3">
          <div class="flex items-center gap-3">
            <img
              :src="adminAvatar"
              alt="Admin Avatar"
              class="w-9 h-9 rounded-full object-cover border border-zinc-700"
            />
            <div>
              <p class="text-xs font-bold text-white leading-tight truncate max-w-28">
                {{ adminUser?.name || 'Admin' }}
              </p>
              <p class="text-[10px] text-zinc-500 leading-tight">Admin</p>
            </div>
          </div>
          <form @submit.prevent="handleLogout">
            <button type="submit" class="text-zinc-500 hover:text-[#ff5520] tooltip" title="Log Out">
              <i class="fa-solid fa-right-from-bracket"></i>
            </button>
          </form>
        </div>
      </div>
    </aside>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLogo from '@/components/AppLogo.vue'
import ProfileIcon from '@/components/ProfileIcon.vue'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { resolveAvatarUrl } from '@/utils/formatters'

const route = useRoute()
const router = useRouter()
const { state, logout } = useAuth()
const { notifyError } = useNotifications()

const mobileOpen = ref(false)
const adminUser = computed(() => state.user)
const adminAvatar = computed(() => resolveAvatarUrl(adminUser.value?.avatar))

const navItems = [
  { label: 'Dashboard', href: '/admin/dashboard', exact: true },
  { label: 'Users', href: '/admin/users', exact: false },
  { label: 'Management', href: '/admin/management', exact: false },
  { label: 'Reports', href: '/admin/reports', exact: false },
  { label: 'Verifications', href: '/admin/verifications', exact: false },
  { label: 'Communities', href: '/admin/communities', exact: false },
]

function isActive(item) {
  if (item.exact) {
    return route.path === item.href
  }
  return route.path === item.href || route.path.startsWith(`${item.href}/`)
}

function openMenu() {
  mobileOpen.value = true
  document.body.classList.add('overflow-hidden')
}

function closeMenu() {
  mobileOpen.value = false
  document.body.classList.remove('overflow-hidden')
}

function onKeydown(event) {
  if (event.key === 'Escape' && mobileOpen.value) {
    closeMenu()
  }
}

onMounted(() => {
  document.addEventListener('keydown', onKeydown)
})

onBeforeUnmount(() => {
  document.removeEventListener('keydown', onKeydown)
  document.body.classList.remove('overflow-hidden')
})

async function handleLogout() {
  closeMenu()
  await logout()
  notifyError('You have been logged out.')
  router.push('/login')
}
</script>
