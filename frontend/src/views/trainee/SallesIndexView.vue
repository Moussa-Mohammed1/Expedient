<template>
  <div class="bg-black text-gray-300 min-h-screen">
    <AppHeader />

    <div v-if="requiresLocalisation" class="max-w-350 mx-auto px-3 sm:px-6 lg:px-8 py-8 lg:py-12">
      <div class="border border-zinc-800 rounded-xl p-6 sm:p-10 text-center bg-[#111111]">
        <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">Localisation Required</h2>
        <p class="text-zinc-400">
          You havent entered your localisation yet, go to your profile and enter it.
        </p>
      </div>
    </div>

    <div v-else class="max-w-350 mx-auto px-3 sm:px-6 lg:px-8 py-8 lg:py-12">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4 border-b border-zinc-800 pb-5">
        <div>
          <h1 class="text-2xl lg:text-4xl font-bold text-white tracking-tight mb-2">Explore Facilities</h1>
          <p class="text-zinc-400 text-sm lg:text-base flex items-center gap-2">
            Showing salles near <span class="text-white font-medium">{{ userLocation || 'your area' }}</span>
          </p>
        </div>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
        <template v-if="salles.length">
          <RouterLink
            v-for="salle in salles"
            :key="salle.id"
            :to="`/salles/${salle.id}`"
            class="bg-[#111111] border border-zinc-800/80 rounded-xl overflow-hidden hover:border-zinc-600 transition-colors flex flex-col"
          >
            <div class="relative h-28 sm:h-40 lg:h-48 overflow-hidden bg-[#1c1c1c]">
              <img
                :src="resolveImageUrl(salle.background || salle.galleries?.[0]?.content, '/assets/images/salle_default.jpeg')"
                :alt="salle.name"
                class="w-full h-full object-cover transition-transform duration-500"
              />
              <div
                class="absolute top-2 left-2 bg-black/80 backdrop-blur-sm border border-zinc-700 text-white text-[10px] sm:text-xs font-bold px-2 py-1 rounded-md uppercase tracking-wider"
              >
                {{ salle.sessionType || 'Any Session' }}
              </div>
            </div>

            <div class="p-3 sm:p-5 flex flex-col flex-1">
              <div class="mb-2">
                <div class="flex justify-between items-start gap-2">
                  <h3 class="text-sm sm:text-lg font-bold text-white leading-tight truncate" :title="salle.name">
                    {{ salle.name }}
                  </h3>
                  <div class="flex items-center gap-1 text-zinc-400 text-[10px] sm:text-xs shrink-0">
                    <i class="fa-solid fa-dumbbell"></i>
                    {{ salle.sport?.title || 'Sport' }}
                  </div>
                </div>
                <p class="text-[10px] sm:text-xs text-zinc-500 mt-1">
                  <i class="fa-solid fa-location-dot mr-1"></i>{{ salle.city }}
                </p>
              </div>

              <p class="text-[10px] sm:text-sm text-zinc-400 italic line-clamp-2 mb-3">
                "{{ salle.tagline || salle.description || 'Start your training journey today.' }}"
              </p>

              <div class="flex flex-wrap gap-1 mb-4 sm:mb-5 mt-auto">
                <span
                  v-if="salle.coach"
                  class="bg-[#1c1c1c] border border-zinc-800 text-zinc-300 text-[9px] sm:text-[11px] px-1.5 sm:px-2 py-0.5 rounded-md"
                >
                  Coach: {{ salle.coach.user?.name || 'Assigned' }}
                </span>
                <span
                  v-if="salle.existenceYears !== null && salle.existenceYears !== undefined"
                  class="bg-[#1c1c1c] border border-zinc-800 text-zinc-300 text-[9px] sm:text-[11px] px-1.5 sm:px-2 py-0.5 rounded-md"
                  title="Established"
                >
                  Est. {{ salle.existenceYears }}y
                </span>
              </div>
            </div>
          </RouterLink>
        </template>

        <div v-else class="col-span-2 lg:col-span-4 border border-zinc-800 rounded-xl p-6 text-center bg-[#111111]">
          <p class="text-white font-semibold mb-1">No salles found for your location.</p>
          <p class="text-zinc-400 text-sm">Update your location or check back later for new facilities.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { resolveImageUrl } from '@/utils/formatters'

const requiresLocalisation = ref(false)
const salles = ref([])
const userLocation = ref('')

onMounted(async () => {
  const { data } = await api.get('/salles')
  requiresLocalisation.value = Boolean(data.requiresLocalisation)
  salles.value = data.salles || []
  userLocation.value = data.userLocation || ''
})
</script>
