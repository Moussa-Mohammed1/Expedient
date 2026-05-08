<template>
  <div>
    <AppHeader />

    <section v-if="requiresLocalisation" class="bg-[#1c1c1c] py-16 px-6 lg:px-24">
      <div class="mb-10">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">
          Coaches <span class="text-[#d1fa48]">Near You</span>
        </h2>
        <p class="text-gray-400 max-w-md">
          Connect with professional trainers in your area to accelerate your fitness journey.
        </p>
      </div>
      <div class="md:p-8 text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">Localisation Required</h2>
        <p class="text-gray-300">
          You havent entered your localisation yet, go to your profile and enter it.
        </p>
      </div>
    </section>

    <section v-else class="bg-[#1c1c1c] py-16 px-6 lg:px-24">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
          <div>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">
              Coaches <span class="text-[#d1fa48]">Near You</span>
            </h2>
            <p class="text-gray-400 max-w-md">
              Connect with professional trainers in your area to accelerate your fitness journey.
            </p>
          </div>
          <RouterLink
            to="/explore"
            class="text-[#ff7a00] hover:text-[#ff9533] font-medium transition-colors flex items-center gap-2"
          >
            View all coaches
            <i class="fa-solid fa-arrow-right"></i>
          </RouterLink>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 lg:gap-8">
          <template v-if="coaches.length">
            <RouterLink
              v-for="coach in coaches"
              :key="coach.id"
              :to="`/coaches/${coach.coach.id}`"
              class="group block w-full bg-[#1c1c1c] rounded-xl overflow-hidden border border-white/5 hover:border-[#d1fa48]/30 transition-all duration-300"
            >
              <div class="relative aspect-4/3 overflow-hidden">
                <img
                  :src="resolveAvatarUrl(coach.avatar)"
                  :alt="coach.name"
                  class="object-cover w-full h-full transition-transform duration-500"
                />
                <div
                  class="absolute top-3 left-3 bg-[#111111]/80 backdrop-blur-md text-[#d1fa48] text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider"
                >
                  {{ coach.coach?.specialities?.[0]?.title || 'Fitness' }}
                </div>
                <div
                  v-if="coach.coach?.hasBadge"
                  class="absolute top-3 right-3 bg-yellow-500 text-black text-xs font-bold px-2 py-1 rounded-full flex items-center gap-1"
                >
                  <i class="fa-solid fa-star"></i> Verified
                </div>
              </div>
              <div class="p-3 md:p-4">
                <div class="flex justify-between items-start mb-1 gap-1">
                  <h3 class="text-white font-bold text-sm md:text-base truncate">{{ coach.name }}</h3>
                  <div class="flex items-center text-[#ff7a00]">
                    <span class="text-xs font-bold mr-1">
                      {{ Number(coach.coach?.reputation_rate || 0).toFixed(1) }}
                    </span>
                    <i class="fa-solid fa-star"></i>
                  </div>
                </div>
                <p class="text-gray-500 text-xs mb-3 line-clamp-1">
                  {{ coach.localisation }} • {{ coach.coach?.reviews_count ?? 0 }} reviews
                </p>
              </div>
            </RouterLink>
          </template>

          <div v-else class="col-span-full text-center py-12">
            <p class="text-gray-400">No coaches found in your area.</p>
            <p class="text-gray-400">Try explore some other coaches</p>
            <RouterLink class="text-white" to="/explore"> Explore</RouterLink>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { resolveAvatarUrl } from '@/utils/formatters'

const requiresLocalisation = ref(false)
const coaches = ref([])

onMounted(async () => {
  const { data } = await api.get('/coaches')
  requiresLocalisation.value = Boolean(data.requiresLocalisation)
  coaches.value = data.coaches || []
})
</script>
