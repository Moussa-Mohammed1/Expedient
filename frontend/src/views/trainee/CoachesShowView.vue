<template>
  <div class="bg-black text-gray-300 font-sans antialiased min-h-screen">
    <AppHeader />

    <div v-if="coach && coachUser" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
      <div class="flex flex-col lg:flex-row gap-6">
        <div class="w-full lg:w-1/3 flex flex-col gap-6">
          <div class="bg-[#111111] border border-zinc-800/80 rounded-lg p-5 lg:p-6 relative overflow-hidden">
            <div class="flex items-center gap-4 mb-5">
              <div class="relative inline-block shrink-0">
                <img
                  :src="resolveAvatarUrl(coachUser.avatar)"
                  alt="Coach Avatar"
                  @error="(e) => (e.target.src = '/assets/images/profile.jpeg')"
                  class="h-24 w-24 rounded-full object-cover border border-zinc-700 shadow-sm"
                />
                <div v-if="coach.hasBadge" class="absolute -bottom-3 -right-3 bg-[#111111] rounded-full p-1.5">
                  <div
                    class="bg-[#FBBF24] text-black w-7 h-7 rounded-full flex items-center justify-center text-xs shadow-lg"
                  >
                    <i class="fa-solid fa-check"></i>
                  </div>
                </div>
              </div>

              <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-2xl font-bold text-white tracking-tight leading-none">{{ coachUser.name }}</h1>
                <p class="text-zinc-400 text-sm font-medium flex items-center gap-2">
                  <i class="fa-solid fa-location-dot text-xs text-white"></i>
                  {{ coachUser.localisation || 'No localisation provided' }}
                </p>
              </div>
            </div>

            <div class="flex items-center justify-between bg-[#1c1c1c] rounded-lg p-3 border border-zinc-800/50 mb-5">
              <div class="flex items-center gap-2 text-[#FBBF24] text-base">
                <i class="fa-solid fa-star"></i>
                <span class="text-white font-bold leading-none mt-0.5">{{ Number(rating || 0).toFixed(1) }}</span>
              </div>
              <div class="h-8 w-px bg-zinc-800"></div>
              <div class="text-right">
                <span class="text-xs text-zinc-400 block">Reviews</span>
                <span class="text-xs text-green-400 font-medium">{{ coach.reviews_count }} approved</span>
              </div>
            </div>

            <div class="mb-5">
              <h3 class="text-[11px] font-bold text-zinc-600 uppercase tracking-wider mb-2">Specialities</h3>
              <div class="flex flex-wrap gap-2">
                <template v-if="coach.specialities?.length">
                  <span
                    v-for="speciality in coach.specialities"
                    :key="speciality.id"
                    class="inline-flex items-center rounded-md bg-yellow-500/10 px-2 py-1 text-[11px] font-medium text-[#FBBF24] ring-1 ring-inset ring-yellow-500/20"
                  >
                    {{ speciality.title }} ({{ speciality.pivot?.experienceYears ?? 0 }} years)
                  </span>
                </template>
                <span v-else class="text-xs text-zinc-500">No speciality assigned yet.</span>
              </div>
            </div>

            <div class="mb-6 space-y-3">
              <h3 class="text-xs font-bold text-zinc-600 uppercase tracking-wider mb-2">Coach Information</h3>

              <div class="flex items-center gap-3">
                <div class="w-9 h-9 flex items-center justify-center text-white text-sm">
                  <i class="fa-solid fa-envelope"></i>
                </div>
                <div class="flex-1">
                  <p class="text-[11px] text-zinc-500 font-medium uppercase">Email</p>
                  <p class="text-xs text-zinc-200 truncate">{{ coachUser.email }}</p>
                </div>
                <div v-if="coachUser.email_verified_at" class="text-[#d1fa48]" title="Email Verified">
                  <i class="fa-solid fa-circle-check"></i>
                </div>
              </div>

              <div class="flex items-center gap-3">
                <div class="w-9 h-9 flex items-center justify-center text-white text-sm">
                  <i class="fa-solid fa-phone"></i>
                </div>
                <div>
                  <p class="text-[11px] text-zinc-500 font-medium uppercase">Phone</p>
                  <p class="text-xs text-zinc-200">{{ coachUser.phone || 'Not provided' }}</p>
                </div>
              </div>

              <div class="flex items-center gap-3">
                <div class="w-9 h-9 flex items-center justify-center text-white text-sm">
                  <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                  <p class="text-[11px] text-zinc-500 font-medium uppercase">Account Role</p>
                  <p class="text-xs text-zinc-200 capitalize">
                    {{ coachUser.role?.title || 'Coach' }}
                    <span v-if="isAdmin" class="ml-1 text-[11px] text-zinc-500">(ID: {{ coachUser.role_id }})</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="w-full lg:w-2/3 flex flex-col gap-6">
          <div class="border-b border-zinc-800 pb-4">
            <h2 class="text-xl font-bold text-white">
              Trainees Reviews
              <span class="text-zinc-500 text-base font-medium ml-2">({{ coach.reviews_count }})</span>
            </h2>
          </div>

          <div class="bg-[#111111] border border-zinc-800/80 rounded-lg p-4 shadow-sm">
            <form @submit.prevent="submitReview">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-3 gap-3">
                <h3 class="text-white font-semibold text-sm">Add a Review</h3>

                <div class="flex items-center gap-2">
                  <span class="text-xs text-zinc-500 font-medium">Rate:</span>
                  <div class="star-rating flex flex-row-reverse justify-end gap-1 text-lg text-zinc-600 cursor-pointer">
                    <button
                      v-for="i in [5, 4, 3, 2, 1]"
                      :key="i"
                      type="button"
                      @click="newReview.rate = i"
                      :aria-label="`Rate ${i} stars`"
                      class="rating-star"
                    >
                      <i
                        class="fa-solid fa-star transition-colors"
                        :class="i <= newReview.rate ? 'text-[#FBBF24]' : 'text-zinc-600'"
                      ></i>
                    </button>
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <textarea
                  v-model="newReview.content"
                  rows="3"
                  placeholder="Share your experience working with this coach..."
                  class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-sm p-3 text-xs text-zinc-200 placeholder-zinc-500 focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24] transition-all resize-none"
                ></textarea>
              </div>

              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-[11px] leading-relaxed text-zinc-500 max-w-md">
                  <span class="text-white font-semibold">Note: </span> Respectful reviews are welcome.
                  Inappropriate or abusive content may be removed and may lead to account penalties.
                </p>

                <div class="flex justify-end">
                  <button
                    type="submit"
                    class="bg-[#d1fa48] hover:bg-[#b4d83d] text-black font-bold py-2 px-5 rounded-lg text-xs transition-colors flex items-center gap-2"
                  >
                    <i class="fa-solid fa-paper-plane"></i> Post Review
                  </button>
                </div>
              </div>
            </form>
          </div>

          <div class="space-y-4 max-h-[70vh] overflow-y-auto [scrollbar-width:none] pr-1">
            <template v-if="reviews.length">
              <div
                v-for="review in reviews"
                :key="review.id"
                :id="`review-${review.id}`"
                class="group bg-[#111111] border border-zinc-800/60 rounded-lg p-4 hover:border-zinc-700 transition-colors"
              >
                <div class="flex justify-between items-start mb-3">
                  <div class="flex items-center gap-3">
                    <img
                      :src="resolveAvatarUrl(review.author?.avatar)"
                      @error="(e) => (e.target.src = '/assets/images/profile.jpeg')"
                      alt="Author"
                      class="h-9 w-9 rounded-full object-cover"
                    />
                    <div>
                      <h4 class="text-white font-semibold text-xs">
                        {{ review.author?.name || 'Anonymous' }}
                      </h4>
                      <span class="text-[11px] text-zinc-500">{{ diffForHumans(review.created_at) }}</span>
                    </div>
                  </div>

                  <div
                    class="relative"
                    :class="Number(state.user?.id) === Number(review.author_id) ? 'visible' : 'invisible'"
                  >
                    <button
                      type="button"
                      @click.stop="toggleMenu(review.id)"
                      class="h-8 w-8 rounded-md border cursor-pointer border-zinc-700 bg-[#1c1c1c] text-zinc-300 hover:text-white hover:border-zinc-600"
                    >
                      <i class="fa-solid fa-ellipsis"></i>
                    </button>

                    <div
                      v-show="openMenuId === review.id"
                      class="absolute right-0 mt-2 w-36 rounded-md border border-zinc-700 bg-[#171717] p-1 z-10"
                    >
                      <button
                        type="button"
                        @click="startEdit(review)"
                        class="block w-full text-left rounded px-3 py-2 text-xs text-zinc-200 hover:bg-zinc-800"
                      >
                        Update
                      </button>
                      <button
                        type="button"
                        @click="deleteReview(review.id)"
                        class="cursor-pointer block w-full text-left rounded px-3 py-2 text-xs text-red-300 hover:bg-zinc-800"
                      >
                        Delete
                      </button>
                    </div>
                  </div>
                </div>

                <div class="flex text-[#FBBF24] text-[10px] mb-2 gap-0.5">
                  <template v-for="i in 5" :key="i">
                    <i v-if="i <= Math.round(Number(review.rate))" class="fa-solid fa-star"></i>
                    <i v-else class="fa-regular fa-star text-zinc-600"></i>
                  </template>
                </div>

                <p class="text-zinc-300 text-xs leading-relaxed">
                  {{ review.content || 'No comment provided.' }}
                </p>

                <form
                  v-if="editingReviewId === review.id && Number(state.user?.id) === Number(review.author_id)"
                  @submit.prevent="saveEdit(review.id)"
                  class="mt-3 border-t border-zinc-800 pt-3"
                >
                  <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                    <div class="sm:col-span-1">
                      <label class="text-[11px] text-zinc-500">Rate</label>
                      <select
                        v-model.number="editForm.rate"
                        class="mt-1 w-full bg-[#1c1c1c] border border-zinc-700 rounded-md p-2 text-xs text-zinc-100"
                      >
                        <option v-for="i in 5" :key="i" :value="i">{{ i }}</option>
                      </select>
                    </div>
                    <div class="sm:col-span-3">
                      <label class="text-[11px] text-zinc-500">Content</label>
                      <textarea
                        v-model="editForm.content"
                        rows="2"
                        class="mt-1 w-full bg-[#1c1c1c] border border-zinc-700 rounded-md p-2 text-xs text-zinc-100 resize-none"
                      ></textarea>
                    </div>
                  </div>
                  <div class="mt-2 flex justify-end gap-2">
                    <button
                      type="button"
                      @click="editingReviewId = null"
                      class="px-3 py-1.5 text-xs rounded-md border border-zinc-700 text-zinc-300 hover:bg-zinc-800"
                    >
                      Cancel
                    </button>
                    <button
                      type="submit"
                      class="px-3 py-1.5 text-xs rounded-md bg-[#d1fa48] text-black font-semibold hover:bg-[#b4d83d]"
                    >
                      Save
                    </button>
                  </div>
                </form>
              </div>
            </template>

            <div v-else class="bg-[#111111] border border-zinc-800/60 rounded-lg p-5 text-center">
              <p class="text-zinc-400 text-sm">No reviews yet for this coach.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onBeforeUnmount, onMounted, reactive, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { diffForHumans, resolveAvatarUrl } from '@/utils/formatters'

const route = useRoute()
const { state, isAdmin } = useAuth()
const { notifySuccess, handleApiError } = useNotifications()

const coach = ref(null)
const coachUser = ref(null)
const reviews = ref([])
const rating = ref(0)

const newReview = reactive({
  rate: 5,
  content: '',
})

const openMenuId = ref(null)
const editingReviewId = ref(null)
const editForm = reactive({
  rate: 5,
  content: '',
})

function closeAllMenus() {
  openMenuId.value = null
}

onMounted(() => {
  document.addEventListener('click', closeAllMenus)
  loadCoach()
})

onBeforeUnmount(() => {
  document.removeEventListener('click', closeAllMenus)
})

watch(() => route.params.id, loadCoach)

async function loadCoach() {
  const { data } = await api.get(`/coaches/${route.params.id}`)
  coach.value = data.coach
  coachUser.value = data.coachUser
  reviews.value = data.reviews || []
  rating.value = data.rating || 0
}

function toggleMenu(id) {
  openMenuId.value = openMenuId.value === id ? null : id
}

function startEdit(review) {
  openMenuId.value = null
  editingReviewId.value = review.id
  editForm.rate = Math.round(Number(review.rate)) || 5
  editForm.content = review.content || ''
}

async function submitReview() {
  try {
    const { data } = await api.post(`/coaches/${route.params.id}/opinions`, newReview)
    notifySuccess(data.message || 'Your review was posted successfully.')
    newReview.content = ''
    newReview.rate = 5
    await loadCoach()
  } catch (err) {
    handleApiError(err)
  }
}

async function saveEdit(reviewId) {
  try {
    const { data } = await api.put(`/opinions/${reviewId}`, editForm)
    notifySuccess(data.message || 'Your review was updated.')
    editingReviewId.value = null
    await loadCoach()
  } catch (err) {
    handleApiError(err)
  }
}

async function deleteReview(reviewId) {
  openMenuId.value = null
  try {
    const { data } = await api.delete(`/opinions/${reviewId}`)
    notifySuccess(data.message || 'Your review was deleted.')
    await loadCoach()
  } catch (err) {
    handleApiError(err)
  }
}
</script>
