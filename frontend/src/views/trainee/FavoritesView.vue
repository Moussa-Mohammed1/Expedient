<template>
  <div class="bg-black text-gray-300 font-sans antialiased min-h-screen">
    <AppHeader />

    <div class="max-w-350 mx-auto px-3 sm:px-6 lg:px-8 py-8 lg:py-12">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4 border-b border-zinc-800 pb-5">
        <div>
          <h1 class="text-2xl lg:text-4xl font-bold text-white tracking-tight mb-2">Saved Spaces</h1>
          <p class="text-zinc-400 text-sm lg:text-base flex items-center gap-2">
            <i class="fa-solid fa-bookmark text-white"></i>
            You have <span class="text-white font-bold">{{ favoriteCount }}</span> favorited facilities
          </p>
        </div>
      </div>

      <div v-if="!favoriteSalles.length" class="bg-[#111111] border border-zinc-800/80 p-8 sm:p-12 text-center">
        <h2 class="text-xl font-bold text-white mb-2">No favorites yet</h2>
        <p class="text-zinc-400 mb-6">Save your favorite gyms while exploring to see them here.</p>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <RouterLink
          v-for="salle in favoriteSalles"
          :key="salle.id"
          :to="`/salles/${salle.id}`"
          class="bg-[#111111] border border-zinc-800/80 rounded-xl overflow-hidden hover:border-zinc-600 transition-colors group flex flex-col relative"
        >
          <div class="relative h-32 sm:h-40 cursor-pointer lg:h-48 overflow-hidden bg-[#1c1c1c]">
            <img
              :src="salleCover(salle)"
              :alt="salle.name"
              @error="onImgError"
              class="w-full h-full object-cover transition-transform duration-500"
            />

            <button
              type="button"
              @click.prevent.stop="removeFavorite(salle.id)"
              class="absolute top-2 right-2 z-10 bg-black/60 backdrop-blur-md border border-zinc-700 text-[#ff5520] hover:text-white hover:bg-[#ff5520] hover:border-[#ff5520] w-8 h-8 rounded-full flex items-center justify-center transition-all"
              title="Remove from favorites"
            >
              <i class="fa-solid fa-heart text-sm"></i>
            </button>
          </div>

          <div class="p-3 sm:p-5 flex flex-col flex-1">
            <div class="mb-2">
              <div class="flex justify-between items-start gap-2">
                <h3 class="text-sm sm:text-lg font-bold text-white leading-tight truncate" :title="salle.name">
                  {{ salle.name }}
                </h3>
              </div>
              <p class="text-[10px] sm:text-xs text-zinc-500 mt-1">
                <i class="fa-solid fa-location-dot mr-1 text-zinc-600"></i>{{ salle.city || 'Unknown city' }}
              </p>
            </div>

            <p class="text-[10px] sm:text-sm text-zinc-400 italic line-clamp-2 mb-3">
              "{{ salle.tagline || salle.description || 'No description available.' }}"
            </p>

            <div class="flex flex-wrap gap-1 mb-4 sm:mb-5 mt-auto">
              <span
                class="bg-[#1c1c1c] border border-zinc-800 text-zinc-300 text-[9px] sm:text-[11px] px-1.5 sm:px-2 py-0.5 rounded-md"
              >
                {{ salle.sport?.title || 'General' }}
              </span>
              <span
                class="bg-[#1c1c1c] border border-zinc-800 text-zinc-300 text-[9px] sm:text-[11px] px-1.5 sm:px-2 py-0.5 rounded-md"
              >
                {{ salle.galleries?.length || 0 }} Photos
              </span>
            </div>
          </div>
        </RouterLink>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'
import { resolveImageUrl } from '@/utils/formatters'

const { notifySuccess, handleApiError } = useNotifications()
const favoriteSalles = ref([])
const favoriteCount = ref(0)

const defaultBackgroundImage = '/assets/images/salle_default.jpeg'

function salleCover(salle) {
  const coverPath = salle.galleries?.[0]?.content
  return coverPath
    ? resolveImageUrl(coverPath, defaultBackgroundImage)
    : resolveImageUrl(salle.background, defaultBackgroundImage)
}

function onImgError(e) {
  e.target.src = defaultBackgroundImage
}

async function loadFavorites() {
  const { data } = await api.get('/favorites')
  favoriteSalles.value = data.favoriteSalles || []
  favoriteCount.value = data.favoriteCount || 0
}

async function removeFavorite(salleId) {
  try {
    const { data } = await api.delete(`/favorites/${salleId}`)
    notifySuccess(data.message || 'Salle removed from favorites.')
    await loadFavorites()
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(loadFavorites)
</script>
