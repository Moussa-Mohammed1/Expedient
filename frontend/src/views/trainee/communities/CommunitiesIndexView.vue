<template>
  <div class="bg-black text-gray-300 font-sans antialiased min-h-screen">
    <AppHeader />

    <div class="max-w-350 mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6 border-b border-zinc-800 pb-6">
        <div>
          <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight mb-2">Community Hub</h1>
          <p class="text-zinc-400 text-sm lg:text-base flex items-center gap-2">
            <i class="fa-solid fa-location-dot text-white"></i> Showing active groups in
            <span class="text-white font-medium">{{ state.user?.localisation }}</span>
          </p>
        </div>

        <form @submit.prevent="applySearch" class="w-full md:w-auto flex gap-2">
          <div class="relative flex-1 md:flex-initial md:w-72">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <i class="fa-solid fa-magnifying-glass text-zinc-500"></i>
            </div>
            <input
              v-model="searchInput"
              type="text"
              placeholder="Find a community..."
              class="w-full bg-[#111111] border border-zinc-700 text-white text-sm rounded-xl pl-10 pr-4 py-2.5 focus:outline-none focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520] transition-colors"
            />
          </div>
          <button
            type="submit"
            class="bg-yellow-500 hover:bg-yellow-600 text-black font-semibold py-2.5 px-4 rounded-full transition-colors text-sm whitespace-nowrap"
          >
            Search
          </button>
          <button
            v-if="searchQuery"
            type="button"
            @click="clearSearch"
            class="bg-zinc-700 hover:bg-zinc-600 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors text-sm whitespace-nowrap"
          >
            Clear
          </button>
        </form>
      </div>

      <div class="mb-12">
        <h2 class="text-xl font-bold text-yellow-500 mb-5 flex items-center gap-2">
          My Communities
        </h2>

        <div
          class="flex overflow-x-auto lg:grid lg:grid-cols-3 gap-4 lg:gap-6 hide-scrollbar pb-4 -mx-4 px-4 lg:mx-0 lg:px-0 lg:pb-0"
        >
          <template v-if="joinedCommunities.length">
            <RouterLink
              v-for="community in joinedCommunities"
              :key="community.id"
              :to="`/communities/${community.id}`"
              class="min-w-70 lg:min-w-0 bg-[#111111] border border-zinc-800/80 rounded-lg overflow-hidden hover:border-zinc-600 transition-all group shrink-0"
            >
              <div class="h-24 relative overflow-hidden bg-[#1c1c1c]">
                <img
                  :src="resolveImageUrl(community.backgroundImage, defaultCommunityImage)"
                  :alt="community.title"
                  class="w-full h-full object-cover transition-transform duration-500 opacity-60"
                />
                <div class="absolute inset-0 bg-linear-to-t from-[#111111] to-transparent"></div>
                <div
                  class="absolute top-3 right-3 bg-zinc-800/80 border border-zinc-600 text-zinc-300 text-[10px] font-bold px-2 py-0.5 rounded uppercase"
                >
                  Member
                </div>
              </div>
              <div class="p-5 pt-2">
                <h3 class="text-lg font-bold text-white truncate mb-1">{{ community.title }}</h3>
                <p class="text-xs text-zinc-500 mb-4 flex items-center gap-1.5">
                  <i class="fa-solid fa-user-group"></i> {{ community.active_members_count }} Members
                </p>
              </div>
            </RouterLink>
          </template>
          <div v-else class="col-span-full bg-[#111111] border border-zinc-800/80 rounded-lg p-8 text-center">
            <p class="text-zinc-400 text-sm">No communities available yet.</p>
          </div>
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between mb-5 border-b border-zinc-800/50 pb-2">
          <h2 class="text-xl font-bold text-yellow-500 flex items-center gap-2">
            <template v-if="searchQuery">Search Results for "{{ searchQuery }}"</template>
            <template v-else>Discover Local Groups</template>
          </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
          <template v-if="communities.length">
            <RouterLink
              v-for="community in communities"
              :key="community.id"
              :to="`/communities/${community.id}`"
              class="bg-[#111111] border border-zinc-800/80 rounded-lg overflow-hidden hover:border-zinc-600 transition-colors group flex flex-col"
            >
              <div class="h-32 relative overflow-hidden bg-[#1c1c1c]">
                <img
                  :src="resolveImageUrl(community.backgroundImage, defaultCommunityImage)"
                  :alt="community.title"
                  class="w-full h-full object-cover transition-transform duration-500"
                />
                <div class="absolute inset-0 bg-black/20"></div>
                <div
                  class="absolute top-2 left-2 bg-black/60 backdrop-blur-md border border-zinc-700 text-[#d1fa48] text-[10px] font-bold px-2 py-0.5 rounded-md uppercase"
                >
                  {{ joinedCommunityIds.includes(community.id) ? 'Joined' : 'Community' }}
                </div>
              </div>
              <div class="p-5 flex flex-col flex-1">
                <h3 class="text-lg font-bold text-white leading-tight mb-1 truncate">{{ community.title }}</h3>
                <p class="text-xs text-zinc-500 mb-3 flex items-center gap-1.5">
                  <i class="fa-solid fa-user-group text-zinc-600"></i> {{ community.active_members_count }} Members
                </p>
                <p class="text-sm text-zinc-400 line-clamp-2 mb-5">
                  {{ community.description || 'No desription yet' }}
                </p>
              </div>
            </RouterLink>
          </template>

          <div v-else class="col-span-full bg-[#111111] border border-zinc-800/80 rounded-lg p-8 text-center">
            <p class="text-zinc-400 text-sm">
              <template v-if="searchQuery">
                No communities found matching "{{ searchQuery }}". Try a different search term.
              </template>
              <template v-else>
                No communities available in your area yet.
              </template>
            </p>
          </div>
        </div>

        <div v-if="meta.last_page > 1" class="mt-8 flex items-center justify-between pt-4 border-t border-zinc-800">
          <span class="text-xs text-zinc-500">Page {{ meta.current_page }} of {{ meta.last_page }}</span>
          <div class="flex gap-2">
            <button
              type="button"
              :disabled="meta.current_page <= 1"
              @click="goPage(meta.current_page - 1)"
              class="px-3 py-1.5 rounded-lg bg-[#222222] border border-zinc-700 text-xs text-zinc-300 disabled:opacity-50"
            >
              Previous
            </button>
            <button
              type="button"
              :disabled="meta.current_page >= meta.last_page"
              @click="goPage(meta.current_page + 1)"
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

<script setup>
import { onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { resolveImageUrl } from '@/utils/formatters'

const route = useRoute()
const router = useRouter()
const { state } = useAuth()
const { notifyError } = useNotifications()

const defaultCommunityImage = '/assets/images/communities_default.jpeg'
const searchInput = ref('')
const searchQuery = ref('')
const communities = ref([])
const joinedCommunities = ref([])
const joinedCommunityIds = ref([])
const meta = ref({ current_page: 1, last_page: 1 })

async function loadCommunities() {
  const search = String(route.query.search || '').trim()
  const page = Number(route.query.page || 1)
  searchInput.value = search

  try {
    const { data } = await api.get('/communities', {
      params: { ...(search ? { search } : {}), page },
    })
    communities.value = data.communities?.data || []
    meta.value = {
      current_page: data.communities?.current_page || 1,
      last_page: data.communities?.last_page || 1,
    }
    joinedCommunities.value = data.joinedCommunities || []
    joinedCommunityIds.value = data.joinedCommunityIds || []
    searchQuery.value = data.searchQuery || ''
  } catch (err) {
    if (err.response?.status === 422 && err.response.data?.requiresLocalisation) {
      notifyError(err.response.data.message || 'Please add your localisation in your profile.')
      if (state.user?.id) {
        router.push(`/profile/${state.user.id}/edit`)
      }
    }
  }
}

function applySearch() {
  const q = searchInput.value.trim()
  router.push({ path: '/communities', query: q ? { search: q } : {} })
}

function clearSearch() {
  searchInput.value = ''
  router.push({ path: '/communities' })
}

function goPage(page) {
  router.push({
    path: '/communities',
    query: { ...(searchQuery.value ? { search: searchQuery.value } : {}), page },
  })
}

onMounted(loadCommunities)
watch(() => [route.query.search, route.query.page], loadCommunities)
</script>
