<template>
  <div class="relative w-full z-50">
    <header
      class="fixed top-0 left-0 right-0 lg:relative flex w-full items-center justify-between bg-[#111111] px-6 lg:px-8 py-3 lg:py-5 font-sans antialiased z-50"
    >
      <div class="z-10">
        <AppLogo />
      </div>

      <nav
        class="hidden lg:flex fixed w-auto min-w-[50%] left-1/2 top-8 -translate-x-1/2 items-center justify-center rounded-full bg-[#4e4646] px-8 py-3 shadow-xs ring-1 ring-white/5 transition z-70"
      >
        <ul class="flex items-center justify-around gap-8 text-sm font-medium tracking-wide w-full">
          <li v-for="link in navLinks" :key="link.id" class="relative">
            <a :href="`#${link.id}`" class="text-white hover:text-gray-300 transition-colors">
              {{ link.name }}
            </a>
          </li>
        </ul>
      </nav>

      <div class="hidden lg:flex items-center gap-3 z-10">
        <RouterLink
          to="/login"
          class="flex h-10 px-4 items-center justify-center font-bold text-xs rounded-lg bg-yellow-500 text-black transition-colors hover:bg-yellow-600"
        >
          Login / Sign Up
        </RouterLink>
      </div>

      <div class="flex lg:hidden z-10">
        <button
          type="button"
          @click="mobileMenuOpen = !mobileMenuOpen"
          class="text-white hover:text-gray-300 focus:outline-none"
        >
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </header>

    <div class="h-20 lg:hidden"></div>

    <div
      v-show="mobileMenuOpen"
      class="lg:hidden bg-[#1c1c1c] fixed top-20 left-0 right-0 z-40 border-t border-white/10 shadow-lg max-h-[calc(100vh-5rem)] overflow-y-auto"
    >
      <div class="px-6 py-4 flex flex-col gap-4">
        <ul class="flex flex-col gap-4 text-white text-base">
          <li v-for="link in navLinks" :key="link.id">
            <a
              :href="`#${link.id}`"
              @click="mobileMenuOpen = false"
              class="hover:text-gray-300 transition-colors"
            >
              {{ link.name }}
            </a>
          </li>
        </ul>

        <div class="border-t border-white/10 pt-4 flex flex-col gap-4">
          <RouterLink
            to="/login"
            class="w-full bg-yellow-500 text-black font-bold py-2 rounded-xl text-center transition-colors hover:bg-yellow-600"
          >
            Login / Sign Up
          </RouterLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import AppLogo from '@/components/AppLogo.vue'

const mobileMenuOpen = ref(false)
const navLinks = [
  { name: 'Top', id: 'top' },
  { name: 'Stats', id: 'stats' },
  { name: 'Coaches', id: 'coaches' },
  { name: 'About Us', id: 'about' },
]
</script>
