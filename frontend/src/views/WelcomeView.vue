<template>
  <div class="bg-black min-h-screen">
    <section id="top" class="min-h-screen bg-black relative overflow-hidden">
      <GuestNavbar />
      <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-10 pt-10 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-12 min-h-[calc(100vh-120px)]">
          <div class="max-w-xl lg:pl-8">
            <h1 class="text-3xl md:text-3xl lg:text-5xl font-extrabold tracking-tight text-white">
              Find your
              <br />
              sport, perfect gym
              <br />
              <span class="text-[#FBBF24]">Your coach and your</span>
              <br />
              <span class="text-yellow-500">energy.</span>
            </h1>

            <div class="flex items-center gap-6 mt-10 text-5xl">
              <span class="text-emerald-200"><i class="fa-solid fa-dumbbell text-yellow-500"></i></span>
              <span class="text-violet-200"><i class="fa-solid fa-running text-red-500"></i></span>
              <span class="text-rose-300"><i class="fa-solid fa-swimmer text-white"></i></span>
              <span class="text-zinc-700"><i class="fa-solid fa-hand-fist text-blue-500"></i></span>
            </div>

            <p class="mt-10 text-white text-lg leading-relaxed max-w-lg">
              Explore gyms, discover qualified coaches and join a community that helps you progress, near you
              or anywhere in <span class="text-red-600 font-bold">Morocco</span>
            </p>

            <p class="mt-10 text-white font-semibold text-lg">
              Available for athletes, coaches and gyms, online
            </p>
          </div>

          <div class="flex items-center justify-center">
            <div
              class="w-full max-w-155 h-155 overflow-hidden rounded-xl bg-black border-yellow-400 flex items-center justify-center"
            >
              <div class="text-center px-6">
                <p class="mt-3 text-zinc-400 text-lg"></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="stats" class="py-12 bg-black border-y border-zinc-800 relative z-10 w-full mt-10">
      <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="flex flex-col md:flex-row items-center justify-between gap-10 md:gap-4 text-center">
          <div class="flex flex-col items-center space-y-2 w-full">
            <h3 class="text-4xl lg:text-5xl font-extrabold text-white">
              {{ Number(stats.activeAthletes).toLocaleString() }}+
            </h3>
            <p class="text-yellow-400 text-lg font-semibold">Active Athletes</p>
          </div>

          <div class="flex flex-col items-center space-y-2 w-full">
            <h3 class="text-4xl lg:text-5xl font-extrabold text-white">
              {{ Number(stats.verifiedCoaches).toLocaleString() }}+
            </h3>
            <p class="text-zinc-400 text-lg font-medium">Verified Coaches</p>
          </div>

          <div class="flex flex-col items-center space-y-2 w-full">
            <h3 class="text-4xl lg:text-5xl font-extrabold text-white">
              {{ Number(stats.gymsCount).toLocaleString() }}+
            </h3>
            <p class="text-zinc-400 text-lg font-medium">Gyms Across {{ stats.citiesCount }} Cities</p>
          </div>

          <div class="flex flex-col items-center space-y-2 w-full">
            <h3 class="text-4xl lg:text-5xl font-extrabold text-white">{{ stats.averageRating }}</h3>
            <p class="text-zinc-400 text-lg font-medium">Average Rating</p>
          </div>
        </div>
      </div>
    </section>

    <section id="coaches" class="py-24 bg-black relative overflow-hidden border-b border-zinc-800">
      <div
        class="absolute top-1/2 left-0 -translate-y-1/2 w-125 h-125 bg-yellow-500/5 blur-[120px] rounded-full pointer-events-none"
      ></div>
      <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
          <div class="max-w-xl">
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-[1.05] tracking-tight">
              Elevate your game with <br />
              <span class="text-[#FBBF24]">top-tier coaches.</span>
            </h2>

            <p class="mt-6 text-zinc-400 text-lg leading-relaxed max-w-lg">
              Expedient brings the experts directly to you. Whether you are mastering deadlifts in Safi,
              perfecting your striking in Casablanca, or looking for online guidance, our verified
              professionals are ready to push your limits.
            </p>

            <div class="mt-12 flex items-center gap-10 pl-6">
              <div>
                <p class="text-4xl md:text-5xl font-extrabold text-white">{{ stats.coaches }}</p>
                <p class="text-sm text-zinc-500 font-semibold uppercase tracking-wider mt-2">Verified Coaches</p>
              </div>
              <div class="h-12 w-px bg-zinc-800"></div>
              <div>
                <p class="text-4xl md:text-5xl font-extrabold text-white">{{ stats.sports }}</p>
                <p class="text-sm text-zinc-500 font-semibold uppercase tracking-wider mt-2">Sports Disciplines</p>
              </div>
            </div>
          </div>

          <div class="relative w-full max-w-md mx-auto lg:mx-0 lg:ml-auto">
            <div class="rounded-lg border border-zinc-800/80 p-6 md:p-8 shadow-2xl relative z-10">
              <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-bold text-white">Featured Experts</h3>
                <div class="flex gap-3 text-lg">
                  <i class="fa-solid fa-dumbbell text-yellow-500"></i>
                  <i class="fa-solid fa-hand-fist text-blue-500"></i>
                  <i class="fa-solid fa-swimmer text-emerald-400"></i>
                </div>
              </div>

              <div class="space-y-3">
                <template v-if="stats.featuredCoaches.length">
                  <div
                    v-for="(coach, idx) in stats.featuredCoaches"
                    :key="idx"
                    class="flex items-center gap-4 p-3 rounded-lg bg-[#1c1c1c] border border-transparent hover:border-yellow-500/50 cursor-pointer group transition-all relative"
                  >
                    <div class="relative">
                      <div
                        class="w-14 h-14 rounded-full overflow-hidden border-2"
                        :class="coach.hasBadge ? 'border-yellow-500' : 'border-zinc-600'"
                      >
                        <img
                          :src="resolveAvatarUrl(coach.avatar)"
                          alt="Coach"
                          class="w-full h-full object-cover transition-transform duration-300"
                        />
                      </div>
                    </div>
                    <span
                      v-if="coach.hasBadge"
                      class="absolute top-2 right-2 bg-black ring text-yellow-500 text-[10px] font-bold px-2 py-1 rounded-md flex items-center gap-1"
                    >
                      Verified
                    </span>
                    <div class="min-w-0 flex-1">
                      <p class="truncate text-white font-bold text-base">{{ coach.name }}</p>
                      <p class="truncate text-zinc-400 text-sm">{{ coach.speciality }}</p>
                    </div>
                  </div>
                </template>
                <div
                  v-else
                  class="rounded-xl bg-[#1c1c1c] p-4 text-sm text-zinc-400 border border-zinc-800"
                >
                  Coaches will appear here soon.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="about" class="py-20 bg-black text-white">
      <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-14">
          <h2 class="text-4xl md:text-5xl font-extrabold text-white">
            One for all, all for one
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-10">
          <div v-for="(col, colIdx) in aboutColumns" :key="colIdx" class="space-y-6">
            <div v-for="(item, itemIdx) in col" :key="itemIdx" class="group flex items-start gap-3">
              <span
                class="mt-1 w-6 flex justify-center items-center font-bold text-black h-fit rounded-sm bg-yellow-400 -rotate-45 transition-transform duration-300 group-hover:rotate-0"
              >
                Ex
              </span>
              <p class="text-xl text-white leading-snug">{{ item }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted, reactive } from 'vue'
import GuestNavbar from '@/components/GuestNavbar.vue'
import api from '@/services/api'
import { resolveAvatarUrl } from '@/utils/formatters'

const stats = reactive({
  sports: 0,
  coaches: 0,
  activeAthletes: 0,
  verifiedCoaches: 0,
  gymsCount: 0,
  citiesCount: 0,
  averageRating: '0.0',
  featuredCoaches: [],
})

const aboutColumns = [
  [
    'Search for gyms and coaches',
    'Quick session booking',
    'Discover multiple sports disciplines',
    'Advanced filters by city, sport and availability',
    'Consult reviews and ratings',
    'Add to favorites',
    'Explore sports communities',
    'Seamless access on mobile and desktop',
  ],
  [
    'Complete profile for each coach',
    'Detailed presentation of gyms',
    'Clear display of essential information',
    'Location and visibility of establishments',
    'Simple journey for visitors and members',
    'Messaging or direct contact with coaches',
    'Personalized dashboard',
    'Smart recommendations',
  ],
  [
    'Advanced management for gym owners',
    'Statistics and performance tracking',
    'Premium profile highlighting',
    'Enriched search and targeted suggestions',
    'Early access to new features',
    'Distraction-free experience',
  ],
]

onMounted(async () => {
  try {
    const { data } = await api.get('/welcome')
    Object.assign(stats, data)
  } catch {
    // keep defaults if API fails
  }
})
</script>
