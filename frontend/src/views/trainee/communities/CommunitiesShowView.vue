<template>
  <div class="bg-black text-gray-300 font-sans antialiased min-h-screen">
    <AppHeader />

    <div class="max-w-300 mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <RouterLink
        to="/communities"
        class="inline-flex items-center text-sm font-medium text-zinc-400 hover:text-white transition-colors"
      >
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to Hub
      </RouterLink>
    </div>

    <div v-if="community" class="max-w-300 mx-auto px-4 sm:px-6 lg:px-8 pb-16">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 mb-8">
        <div class="lg:col-span-2">
          <div class="w-full h-48 sm:h-64 rounded-2xl overflow-hidden relative border border-zinc-800">
            <img :src="coverImage" :alt="community.title" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-linear-to-t from-[#111111] via-black/60 to-transparent"></div>

            <div
              class="absolute bottom-0 left-0 w-full p-6 sm:p-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4"
            >
              <div>
                <h1 class="text-3xl sm:text-4xl font-bold text-white tracking-tight mb-2">
                  {{ community.title }}
                </h1>
                <p class="text-zinc-300 text-sm sm:text-base max-w-2xl">
                  {{ community.description }}
                </p>
              </div>
              <div class="flex items-center gap-3 shrink-0">
                <span
                  class="bg-black/60 backdrop-blur-md border border-zinc-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl flex items-center gap-2"
                >
                  <i class="fa-solid fa-user-group text-zinc-400"></i>
                  {{ community.users?.length || 0 }} Members
                </span>

                <button
                  v-if="isMember"
                  type="button"
                  @click="leaveCommunity"
                  class="bg-red-800 text-white font-bold px-6 py-2.5 rounded-lg transition-colors hover:bg-yellow-600"
                >
                  Leave
                </button>
                <button
                  v-else
                  type="button"
                  @click="joinCommunity"
                  class="bg-[#ff5520] text-white font-bold px-6 py-2.5 rounded-lg transition-colors hover:bg-[#ff6f42]"
                >
                  Join
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-1">
          <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-6 h-full">
            <h3 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
              <i class="fa-solid fa-circle-info text-zinc-500"></i> About Community
            </h3>
            <p class="text-sm text-zinc-400 mb-5">
              {{ community.description }}
            </p>

            <div class="space-y-3 pt-4 border-t border-zinc-800/50">
              <div class="flex items-center justify-between text-sm">
                <span class="text-zinc-500">Created</span>
                <span class="text-zinc-300 font-medium">{{ formatShortDate(community.created_at) }}</span>
              </div>
              <div class="flex items-center justify-between text-sm">
                <span class="text-zinc-500">Privacy</span>
                <span class="text-zinc-300 font-medium flex items-center gap-1.5">
                  <i class="fa-solid fa-earth-africa text-zinc-500"></i> Public
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="max-w-4xl mx-auto space-y-6">
        <RouterLink
          v-if="isMember"
          :to="`/posts/create?community=${community.id}`"
          class="block bg-[#111111] border border-zinc-800/80 rounded-2xl p-4 sm:p-5 hover:border-zinc-700 transition-colors"
        >
          <div class="flex items-center gap-3">
            <img
              :src="resolveAvatarUrl(state.user?.avatar)"
              alt="Current user"
              class="w-10 h-10 rounded-full border border-zinc-700 object-cover"
            />
            <div
              class="flex-1 rounded-full bg-[#1c1c1c] border border-zinc-700 px-4 py-2.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors"
            >
              What do you think today?
            </div>
            <i class="fa-solid fa-pen-to-square text-zinc-500"></i>
          </div>
        </RouterLink>

        <div v-else class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-4 sm:p-5">
          <p class="text-sm text-zinc-400">Join this community to share your ideas.</p>
        </div>

        <template v-if="posts.length">
          <div
            v-for="post in posts"
            :key="post.id"
            class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-5 sm:p-6 hover:border-zinc-700 transition-colors"
          >
            <div class="flex justify-between items-start mb-4">
              <div class="flex items-center gap-3">
                <RouterLink :to="`/profile/${post.user?.id}`">
                  <img
                    :src="resolveAvatarUrl(post.user?.avatar)"
                    :alt="post.user?.name || 'Author'"
                    class="w-10 h-10 hover:border border-yellow-500 rounded-full transition-colors object-cover"
                  />
                </RouterLink>
                <div>
                  <h4>
                    <RouterLink :to="`/profile/${post.user?.id}`" class="text-white font-bold text-sm">
                      {{ post.user?.name || 'Unknown' }}
                    </RouterLink>
                  </h4>
                  <span class="text-xs text-zinc-500">{{ diffForHumans(post.created_at) }}</span>
                </div>
              </div>

              <div class="relative group" tabindex="0">
                <button class="text-zinc-500 hover:text-white p-2 rounded-full outline-none cursor-pointer">
                  <i class="fa-solid fa-ellipsis"></i>
                </button>
                <div
                  class="absolute right-0 mt-1 w-32 bg-[#1c1c1c] border border-zinc-700 rounded-xl shadow-2xl invisible opacity-0 group-focus-within:visible group-focus-within:opacity-100 z-10 overflow-hidden"
                >
                  <ul class="py-1 text-sm text-zinc-300">
                    <li>
                      <button
                        type="button"
                        @click="reportModalOpen = true"
                        class="block px-4 py-2 w-full text-left hover:bg-zinc-800 transition-colors"
                      >
                        Report
                      </button>
                    </li>
                    <li v-if="post.can_update">
                      <RouterLink
                        :to="`/posts/${post.id}/edit?community=${community.id}`"
                        class="block px-4 py-2 hover:bg-zinc-800 transition-colors"
                      >
                        Edit
                      </RouterLink>
                    </li>
                    <li v-if="post.can_delete">
                      <button
                        type="button"
                        @click="deletePost(post.id)"
                        class="block w-full text-left px-4 text-red-500 py-2 hover:bg-zinc-800 transition-colors"
                      >
                        Delete
                      </button>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <p class="text-zinc-300 text-sm mb-4 whitespace-pre-line">{{ post.content }}</p>

            <div
              v-if="post.images?.length"
              class="grid grid-cols-2 gap-2 mb-5 rounded-xl overflow-hidden border border-zinc-800"
            >
              <img
                v-for="image in post.images"
                :key="image.id"
                :src="resolveImageUrl(image.content)"
                alt="Post image"
                class="w-full h-48 object-cover hover:opacity-90 transition-opacity cursor-pointer"
              />
            </div>

            <div class="flex items-center gap-6 pt-4 border-t border-zinc-800/50">
              <button
                type="button"
                @click="toggleLike(post)"
                class="flex items-center gap-2 transition-colors group"
                :class="isLiked(post) ? 'text-[#ff5520]' : 'text-zinc-400 hover:text-[#ff5520]'"
              >
                <i class="fa-solid fa-fire transition-transform"></i>
                <span class="text-sm font-medium">{{ post.likes?.length || 0 }}</span>
              </button>

              <RouterLink
                :to="`/posts/${post.id}?community=${community.id}`"
                class="flex items-center gap-2 text-zinc-400 hover:text-white transition-colors"
              >
                <i class="fa-regular fa-comment"></i>
                <span class="text-sm font-medium">{{ post.comments?.length || 0 }}</span>
              </RouterLink>
            </div>
          </div>
        </template>

        <div v-else class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-8 text-center">
          <p class="text-zinc-400 text-sm">No posts in this community yet.</p>
        </div>

        <div v-if="postsMeta.last_page > 1" class="flex items-center justify-between pt-4">
          <span class="text-xs text-zinc-500">Page {{ postsMeta.current_page }} of {{ postsMeta.last_page }}</span>
          <div class="flex gap-2">
            <button
              type="button"
              :disabled="postsMeta.current_page <= 1"
              @click="loadCommunity(postsMeta.current_page - 1)"
              class="px-3 py-1.5 rounded-lg bg-[#222222] border border-zinc-700 text-xs text-zinc-300 disabled:opacity-50"
            >
              Previous
            </button>
            <button
              type="button"
              :disabled="postsMeta.current_page >= postsMeta.last_page"
              @click="loadCommunity(postsMeta.current_page + 1)"
              class="px-3 py-1.5 rounded-lg bg-[#222222] border border-zinc-700 text-xs text-zinc-300 disabled:opacity-50"
            >
              Next
            </button>
          </div>
        </div>
      </div>
    </div>

    <ReportModal :open="reportModalOpen" @close="reportModalOpen = false" />
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import ReportModal from '@/components/ReportModal.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { diffForHumans, formatShortDate, resolveAvatarUrl, resolveImageUrl } from '@/utils/formatters'

const route = useRoute()
const { state } = useAuth()
const { notifySuccess, handleApiError } = useNotifications()

const defaultCommunityImage = '/assets/images/communities_default.jpeg'
const community = ref(null)
const posts = ref([])
const postsMeta = ref({ current_page: 1, last_page: 1 })
const isMember = ref(false)
const reportModalOpen = ref(false)

const coverImage = computed(() =>
  resolveImageUrl(community.value?.backgroundImage, defaultCommunityImage)
)

function isLiked(post) {
  return (post.likes || []).some((like) => Number(like.user_id) === Number(state.user?.id))
}

async function loadCommunity(page = 1) {
  const { data } = await api.get(`/communities/${route.params.id}`, { params: { page } })
  community.value = data.community
  posts.value = data.posts?.data || []
  postsMeta.value = {
    current_page: data.posts?.current_page || 1,
    last_page: data.posts?.last_page || 1,
  }
  isMember.value = Boolean(data.isMember)
}

async function joinCommunity() {
  try {
    const { data } = await api.post(`/communities/${community.value.id}/join`)
    notifySuccess(data.message || 'Joined community successfully.')
    await loadCommunity(postsMeta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

async function leaveCommunity() {
  try {
    const { data } = await api.delete(`/communities/${community.value.id}/leave`)
    notifySuccess(data.message || 'Left community successfully.')
    await loadCommunity(postsMeta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

async function toggleLike(post) {
  try {
    const { data } = await api.post(`/posts/${post.id}/like`)
    post.likes = data.likes
    notifySuccess(data.message)
  } catch (err) {
    handleApiError(err)
  }
}

async function deletePost(postId) {
  try {
    const { data } = await api.delete(`/posts/${postId}`)
    notifySuccess(data.message || 'Post deleted successfully.')
    await loadCommunity(postsMeta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(() => loadCommunity(1))
watch(() => route.params.id, () => loadCommunity(1))
</script>
