<template>
  <div class="bg-[#18181b] text-gray-300 min-h-screen">
    <CoachNavbar />

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12">
      <div
        class="mb-10 flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-zinc-800/80 pb-6"
      >
        <div>
          <h1 class="text-2xl sm:text-3xl font-black text-white">Your Reviews</h1>
          <p class="text-zinc-500 text-sm mt-1">Track feedback and moderate reported content.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
          <div class="bg-[#222222] border border-zinc-700 px-5 py-2 rounded-full flex items-center gap-3">
            <div class="flex items-center gap-1.5 text-[#FBBF24]">
              <i class="fa-solid fa-star"></i>
              <span class="text-white font-bold text-lg leading-none mt-0.5">
                {{ Number(averageRating || 0).toFixed(1) }}
              </span>
            </div>
            <div class="w-px h-4 bg-zinc-600"></div>
            <span class="text-sm text-zinc-400 font-medium">{{ totalReviews }} Total Reviews</span>
          </div>

          <span class="bg-[#222222] border border-zinc-700 text-zinc-300 px-3 py-1.5 rounded-full text-sm">
            {{ approvedReviews }} Approved
          </span>
          <span class="bg-[#222222] border border-zinc-700 text-zinc-300 px-3 py-1.5 rounded-full text-sm">
            {{ unapprovedReviews }} Unapproved
          </span>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-4 sm:gap-6">
        <template v-if="opinions.length">
          <div
            v-for="opinion in opinions"
            :key="opinion.id"
            class="bg-[#222222] border border-zinc-800 rounded-md p-5 sm:p-6"
          >
            <div class="flex justify-between items-start mb-4">
              <div class="flex items-center gap-3">
                <img
                  :src="resolveAvatarUrl(opinion.author?.avatar)"
                  :alt="opinion.author?.name || 'Anonymous'"
                  class="h-10 w-10 rounded-full border border-zinc-700 object-cover"
                />
                <div>
                  <h4 class="text-white font-bold text-sm">{{ opinion.author?.name || 'Anonymous' }}</h4>
                  <span class="text-xs text-zinc-500">{{ formatLongDate(opinion.created_at) }}</span>
                </div>
              </div>

              <div class="relative group" tabindex="0">
                <button type="button" class="text-zinc-500 p-2 rounded-full outline-none cursor-pointer">
                  <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
                <div
                  class="absolute right-0 mt-1 w-40 bg-[#1c1c1c] border border-zinc-700 rounded-md shadow-2xl invisible opacity-0 group-focus-within:visible group-focus-within:opacity-100 z-10 overflow-hidden"
                >
                  <div class="py-1">
                    <button
                      type="button"
                      @click="openReport(opinion.id)"
                      class="w-full text-left px-4 py-2.5 text-sm text-[#ff5520] font-medium"
                    >
                      <i class="fa-solid fa-flag w-5 text-center mr-1"></i> Report
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <div class="flex text-[#FBBF24] text-xs mb-3 gap-0.5">
              <template v-for="star in 5" :key="star">
                <i v-if="star <= Math.round(Number(opinion.rate))" class="fa-solid fa-star"></i>
                <i v-else class="fa-regular fa-star text-zinc-600"></i>
              </template>
            </div>

            <p class="text-zinc-300 text-sm leading-relaxed mb-4">
              "{{ opinion.content }}"
            </p>
          </div>
        </template>

        <div v-else class="bg-[#222222] border border-zinc-800 rounded-md p-10 text-center">
          <p class="text-zinc-400">No reviews yet for your profile.</p>
        </div>
      </div>

      <div v-if="meta.last_page > 1" class="mt-8 flex items-center justify-between">
        <span class="text-xs text-zinc-500">Page {{ meta.current_page }} of {{ meta.last_page }}</span>
        <div class="flex gap-2">
          <button
            type="button"
            :disabled="meta.current_page <= 1"
            @click="loadOpinions(meta.current_page - 1)"
            class="px-3 py-1.5 rounded-lg bg-[#222222] border border-zinc-700 text-xs text-zinc-300 disabled:opacity-50"
          >
            Previous
          </button>
          <button
            type="button"
            :disabled="meta.current_page >= meta.last_page"
            @click="loadOpinions(meta.current_page + 1)"
            class="px-3 py-1.5 rounded-lg bg-[#222222] border border-zinc-700 text-xs text-zinc-300 disabled:opacity-50"
          >
            Next
          </button>
        </div>
      </div>
    </div>

    <ReportModal
      :open="reportModalOpen"
      :opinion-id="reportOpinionId"
      @close="reportModalOpen = false"
    />
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import CoachNavbar from '@/components/CoachNavbar.vue'
import ReportModal from '@/components/ReportModal.vue'
import api from '@/services/api'
import { formatLongDate, resolveAvatarUrl } from '@/utils/formatters'

const opinions = ref([])
const totalReviews = ref(0)
const approvedReviews = ref(0)
const unapprovedReviews = ref(0)
const averageRating = ref(0)
const meta = ref({ current_page: 1, last_page: 1 })

const reportModalOpen = ref(false)
const reportOpinionId = ref(null)

function openReport(opinionId) {
  reportOpinionId.value = opinionId
  reportModalOpen.value = true
}

async function loadOpinions(page = 1) {
  const { data } = await api.get('/coach/opinions', { params: { page } })
  opinions.value = data.opinions?.data || []
  meta.value = {
    current_page: data.opinions?.current_page || 1,
    last_page: data.opinions?.last_page || 1,
  }
  totalReviews.value = data.totalReviews || 0
  approvedReviews.value = data.approvedReviews || 0
  unapprovedReviews.value = data.unapprovedReviews || 0
  averageRating.value = data.averageRating || 0
}

onMounted(() => loadOpinions(1))
</script>
