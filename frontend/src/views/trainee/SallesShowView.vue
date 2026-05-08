<template>
  <div class="bg-black text-gray-300 min-h-screen">
    <AppHeader />

    <template v-if="salle">
      <div class="bg-[#111111] border-b border-zinc-800">
        <div class="h-64 sm:h-80 w-full bg-[#1c1c1c]">
          <img
            :src="coverImage"
            :alt="`${salle.name} cover`"
            @error="(e) => (e.target.src = defaultBackgroundImage)"
            class="w-full h-full object-cover"
          />
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 pb-6 relative">
          <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end -mt-16 sm:-mt-20 gap-4">
            <div
              class="flex flex-col sm:flex-row items-center sm:items-end gap-4 sm:gap-6 w-full bg-black/55 backdrop-blur-sm border border-zinc-800/80 rounded-2xl px-4 sm:px-5 py-4 shadow-xl"
            >
              <div class="w-32 h-32 rounded-lg border-4 border-[#111111] bg-[#1c1c1c] overflow-hidden">
                <img
                  :src="logoImage"
                  :alt="`${salle.name} logo`"
                  @error="(e) => (e.target.src = defaultLogoImage)"
                  class="w-full h-full object-cover"
                />
              </div>

              <div class="mb-1 w-full flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                  <h1 class="text-3xl font-bold text-white">{{ salle.name }}</h1>
                  <p class="text-zinc-400 mt-1">"{{ salle.tagline || 'Train smarter, train stronger.' }}"</p>
                  <div class="flex items-center gap-4 mt-2 text-sm font-medium text-zinc-500">
                    <span><i class="fa-solid fa-location-dot text-[#FBBF24]"></i> {{ salle.city }}</span>
                    <span><i class="fa-solid fa-users"></i> {{ salle.sessionType || 'Open sessions' }}</span>
                  </div>
                </div>

                <div class="flex gap-2">
                  <button
                    v-if="salle.is_favoris"
                    type="button"
                    @click="toggleFavorite(false)"
                    class="bg-[#1c1c1c] border border-zinc-700 text-[#ff5520] font-semibold py-2 px-4 rounded-lg flex items-center gap-2 hover:bg-[#ff5520] hover:text-white hover:border-[#ff5520] transition-colors"
                  >
                    <i class="fa-solid fa-heart"></i> Retirer des favoris
                  </button>
                  <button
                    v-else
                    type="button"
                    @click="toggleFavorite(true)"
                    class="bg-[#1c1c1c] border border-zinc-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 hover:bg-zinc-800 transition-colors"
                  >
                    <i class="fa-regular fa-heart"></i> Add favoris
                  </button>

                  <RouterLink
                    v-if="salle.can_update"
                    :to="`/coach/salles/${salle.id}/edit`"
                    class="bg-[#d1fa48] text-black font-semibold py-2 px-4 rounded-lg flex items-center gap-2 hover:bg-[#bde13f] transition-colors"
                  >
                    <i class="fa-solid fa-pen"></i> Edit
                  </RouterLink>

                  <RouterLink
                    to="/salles"
                    class="bg-[#1c1c1c] border border-zinc-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2"
                  >
                    <i class="fa-solid fa-arrow-left"></i> Back
                  </RouterLink>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 flex flex-col gap-4">
          <div class="bg-[#111111] border border-zinc-800 rounded-lg p-5">
            <h2 class="text-lg font-bold text-white mb-3">About</h2>
            <p class="text-sm text-zinc-300 mb-4">
              {{ salle.description || 'No detailed description has been added for this salle yet.' }}
            </p>
            <div class="space-y-3 text-sm">
              <div class="flex items-center gap-3 text-zinc-400">
                <i class="fa-solid fa-calendar-check w-5 text-center"></i>
                <span>
                  Established <strong class="text-white">{{ salle.existenceYears ?? 0 }} Years</strong> ago
                </span>
              </div>
              <div class="flex items-center gap-3 text-zinc-400">
                <i class="fa-solid fa-dumbbell w-5 text-center"></i>
                <span>
                  Primary Sport: <strong class="text-white">{{ salle.sport?.title || 'Not specified' }}</strong>
                </span>
              </div>
              <div class="flex items-center gap-3 text-zinc-400">
                <i class="fa-solid fa-user-tie w-5 text-center"></i>
                <span>
                  Head Coach: <strong class="text-white">{{ salle.coach?.user?.name || 'Assigned coach' }}</strong>
                </span>
              </div>
            </div>
          </div>

          <div class="bg-[#111111] border border-zinc-800 rounded-lg p-5">
            <h2 class="text-lg font-bold text-white mb-3">Opening Hours</h2>
            <ul v-if="salle.horaires?.length" class="text-sm space-y-2">
              <li
                v-for="day in dayOrder"
                :key="day"
                class="flex justify-between capitalize"
                :class="horaireMap[day] ? 'text-zinc-300' : 'text-zinc-500'"
              >
                <span>{{ day }}</span>
                <span>
                  <template v-if="horaireMap[day]?.openHour && horaireMap[day]?.closeHour">
                    {{ formatTimeHm(horaireMap[day].openHour) }} - {{ formatTimeHm(horaireMap[day].closeHour) }}
                  </template>
                  <template v-else>Closed</template>
                </span>
              </li>
            </ul>
            <p v-else class="text-sm text-zinc-500">No opening hours added yet.</p>
          </div>

          <div class="bg-[#111111] border border-zinc-800 rounded-lg p-5">
            <h2 class="text-lg font-bold text-white mb-3">Services</h2>
            <div v-if="salle.services?.length" class="flex flex-wrap gap-2">
              <span
                v-for="service in salle.services"
                :key="service.id"
                class="bg-[#1c1c1c] border border-zinc-700 text-zinc-300 text-xs px-3 py-1.5 rounded-lg"
              >
                {{ service.title }}
              </span>
            </div>
            <p v-else class="text-sm text-zinc-500">No services listed.</p>
          </div>

          <div class="bg-[#111111] border border-zinc-800 rounded-lg p-5">
            <h2 class="text-lg font-bold text-white mb-3">Equipment Inventory</h2>
            <div v-if="salle.equipments?.length" class="space-y-4">
              <div v-for="equipment in salle.equipments" :key="equipment.id" class="flex gap-3">
                <img
                  :src="resolveImageUrl(equipment.image, defaultBackgroundImage)"
                  :alt="equipment.name"
                  @error="(e) => (e.target.src = defaultBackgroundImage)"
                  class="w-12 h-12 rounded-lg object-cover bg-[#1c1c1c]"
                />
                <div>
                  <h4 class="text-white text-sm font-semibold">{{ equipment.name }}</h4>
                  <p class="text-xs text-zinc-500">
                    Condition: {{ equipment.pivot?.condition || 'Not specified' }}
                  </p>
                  <p v-if="equipment.pivot?.description" class="text-xs text-zinc-400 mt-1">
                    {{ equipment.pivot.description }}
                  </p>
                </div>
              </div>
            </div>
            <p v-else class="text-sm text-zinc-500">No equipment inventory added yet.</p>
          </div>
        </div>

        <div class="lg:col-span-2 flex flex-col gap-4">
          <div class="bg-[#111111] border border-zinc-800 rounded-lg p-5">
            <div class="flex justify-between items-center mb-3">
              <h2 class="text-lg font-bold text-white">Photos</h2>
            </div>
            <div v-if="salle.galleries?.length" class="grid grid-cols-2 sm:grid-cols-3 gap-2">
              <img
                v-for="gallery in salle.galleries"
                :key="gallery.id"
                :src="resolveImageUrl(gallery.content, defaultBackgroundImage)"
                :alt="`${salle.name} gallery`"
                @error="(e) => (e.target.src = defaultBackgroundImage)"
                class="w-full h-24 sm:h-32 object-cover rounded-lg border border-zinc-800"
              />
            </div>
            <p v-else class="text-sm text-zinc-500">No gallery images uploaded yet.</p>
          </div>

          <div class="bg-[#111111] border border-zinc-800 rounded-lg p-5">
            <h2 class="text-lg font-bold text-white mb-2">Quick Summary</h2>
            <p class="text-sm text-zinc-400 leading-relaxed">
              {{ salle.name }} is located in {{ salle.city }} and offers {{ salle.sessionType || 'open' }} sessions.
              {{ salle.services?.length || 0 }} services and {{ salle.equipments?.length || 0 }} equipment items are
              currently listed.
            </p>
          </div>

          <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-6 sm:p-8 mt-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
              <div>
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                  <span class="text-yellow-500">{{ salle.name }}</span> Reviews
                </h2>
                <p class="text-zinc-400 text-sm mt-1">
                  Based on {{ reviewsMeta.total }} athlete experiences.
                </p>
              </div>
            </div>

            <form
              @submit.prevent="postReview"
              class="bg-[#1c1c1c] border border-zinc-700/80 rounded-xl p-5 mb-10 shadow-inner"
            >
              <div class="flex gap-4">
                <img
                  :src="resolveAvatarUrl(state.user?.avatar)"
                  alt="Your Avatar"
                  class="w-10 h-10 rounded-full border border-zinc-600 object-cover shrink-0 hidden sm:block"
                />

                <div class="flex-1 w-full">
                  <textarea
                    v-model="reviewContent"
                    rows="3"
                    placeholder="Share details of your experience at this facility..."
                    required
                    class="w-full bg-[#111111] border border-zinc-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520] resize-none mb-3 placeholder-zinc-600"
                  ></textarea>

                  <div class="flex justify-end">
                    <button
                      type="submit"
                      class="bg-yellow-500 text-black text-sm font-bold py-2.5 px-6 rounded-lg transition-colors flex items-center gap-2"
                    >
                      Post Review
                    </button>
                  </div>
                </div>
              </div>
            </form>

            <div class="space-y-6">
              <template v-if="reviews.length">
                <div
                  v-for="review in reviews"
                  :key="review.id"
                  class="border-b border-zinc-800/80 pb-6 last:border-0 last:pb-0"
                >
                  <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-3">
                      <img
                        :src="resolveAvatarUrl(review.user?.avatar)"
                        alt="Reviewer"
                        class="w-10 h-10 rounded-full border border-zinc-700 object-cover"
                      />
                      <div>
                        <h4 class="text-white font-bold text-sm flex items-center gap-2">
                          {{ review.user?.name || 'Unknown user' }}
                          <span
                            v-if="(review.user?.role?.title || '').toLowerCase() === 'coach'"
                            class="bg-[#1c1c1c] text-[#ff5520] border border-zinc-700 text-[9px] px-1.5 py-0.5 rounded uppercase tracking-wider"
                          >
                            Coach
                          </span>
                        </h4>
                        <span class="text-xs text-zinc-500">{{ diffForHumans(review.created_at) }}</span>
                      </div>
                    </div>
                  </div>

                  <p class="text-zinc-300 text-sm leading-relaxed mb-1 whitespace-pre-line">
                    {{ review.content }}
                  </p>
                </div>
              </template>

              <div v-else class="bg-[#1c1c1c] border border-zinc-800/80 rounded-xl p-5 text-center">
                <p class="text-zinc-500 text-sm">No reviews yet for this salle.</p>
              </div>
            </div>

            <div
              v-if="reviewsMeta.last_page > 1"
              class="mt-8 flex items-center justify-between pt-6 border-t border-zinc-800/50"
            >
              <span class="text-xs text-zinc-500">
                Page {{ reviewsMeta.current_page }} of {{ reviewsMeta.last_page }}
              </span>
              <div class="flex items-center gap-2">
                <button
                  type="button"
                  :disabled="reviewsMeta.current_page <= 1"
                  @click="loadSalle(reviewsMeta.current_page - 1)"
                  class="px-3 py-1.5 rounded-lg bg-[#222222] border border-zinc-700 text-xs text-zinc-300 disabled:opacity-50"
                >
                  Previous
                </button>
                <button
                  type="button"
                  :disabled="reviewsMeta.current_page >= reviewsMeta.last_page"
                  @click="loadSalle(reviewsMeta.current_page + 1)"
                  class="px-3 py-1.5 rounded-lg bg-[#222222] border border-zinc-700 text-xs text-zinc-300 disabled:opacity-50"
                >
                  Next
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { diffForHumans, formatTimeHm, resolveAvatarUrl, resolveImageUrl } from '@/utils/formatters'

const route = useRoute()
const { state } = useAuth()
const { notifySuccess, handleApiError } = useNotifications()

const defaultBackgroundImage = '/assets/images/salle_default.jpeg'
const defaultLogoImage = '/assets/images/salle_logo_default.jpeg'
const dayOrder = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']

const salle = ref(null)
const reviews = ref([])
const reviewsMeta = ref({ current_page: 1, last_page: 1, total: 0 })
const reviewContent = ref('')

const coverImage = computed(() => resolveImageUrl(salle.value?.background, defaultBackgroundImage))
const logoImage = computed(() => resolveImageUrl(salle.value?.logo, defaultLogoImage))
const horaireMap = computed(() => {
  const map = {}
  for (const h of salle.value?.horaires || []) {
    map[String(h.day).toLowerCase()] = h
  }
  return map
})

async function loadSalle(page = 1) {
  const { data } = await api.get(`/salles/${route.params.id}`, { params: { page } })
  salle.value = data.salle
  reviews.value = data.reviews?.data || []
  reviewsMeta.value = {
    current_page: data.reviews?.current_page || 1,
    last_page: data.reviews?.last_page || 1,
    total: data.reviews?.total || 0,
  }
}

async function toggleFavorite(add) {
  try {
    const { data } = add
      ? await api.post(`/favorites/${salle.value.id}`)
      : await api.delete(`/favorites/${salle.value.id}`)
    salle.value.is_favoris = data.is_favoris
    notifySuccess(data.message)
  } catch (err) {
    handleApiError(err)
  }
}

async function postReview() {
  try {
    const { data } = await api.post(`/salles/${salle.value.id}/reviews`, {
      content: reviewContent.value,
    })
    reviewContent.value = ''
    notifySuccess(data.message || 'Your review was posted successfully.')
    await loadSalle(1)
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(() => loadSalle(1))
watch(() => route.params.id, () => loadSalle(1))
</script>
