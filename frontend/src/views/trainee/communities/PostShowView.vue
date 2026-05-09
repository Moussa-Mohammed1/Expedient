<template>
  <div class="bg-black text-gray-300 pb-16 min-h-screen">
    <AppHeader />

    <div v-if="community" class="max-w-3xl mx-auto px-4 sm:px-6 py-6">
      <RouterLink
        :to="`/communities/${community.id}`"
        class="inline-flex items-center text-sm font-medium text-zinc-400 hover:text-white transition-colors"
      >
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to {{ community.title }}
      </RouterLink>
    </div>

    <div v-if="post && community" class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">
      <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-5 sm:p-7 shadow-lg">
        <div class="flex justify-between items-start mb-5">
          <div class="flex items-center gap-3 sm:gap-4">
            <img
              :src="resolveAvatarUrl(post.user?.avatar)"
              alt="Author Avatar"
              class="w-12 h-12 rounded-full border border-zinc-700 object-cover"
            />
            <div>
              <h4 class="text-white font-bold text-base flex items-center gap-2">
                {{ post.user?.name || 'Unknown' }}
                <span
                  class="bg-[#1c1c1c] text-[#FBBF24] text-[10px] px-2 py-0.5 rounded uppercase tracking-wider border border-zinc-700"
                >
                  {{ post.author_community_role || 'member' }}
                </span>
              </h4>
              <span class="text-xs text-zinc-500">{{ diffForHumans(post.created_at) }}</span>
            </div>
          </div>

          <div class="relative group" tabindex="0">
            <button class="text-zinc-500 hover:text-white p-2 rounded-full outline-none cursor-pointer transition-colors">
              <i class="fa-solid fa-ellipsis"></i>
            </button>
            <div
              class="absolute right-0 mt-1 w-36 bg-[#1c1c1c] border border-zinc-700 rounded-xl shadow-2xl invisible opacity-0 group-focus-within:visible group-focus-within:opacity-100 transition-all z-10 overflow-hidden"
            >
              <ul class="py-1 text-sm text-zinc-300">
                <li>
                  <button
                    type="button"
                    @click="copyLink"
                    class="block w-full text-left px-4 py-2 hover:bg-zinc-800 transition-colors"
                  >
                    Copy Link
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    @click="reportModalOpen = true"
                    class="block w-full text-left px-4 py-2 hover:bg-zinc-800 transition-colors"
                  >
                    Report Post
                  </button>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <p class="text-white text-base sm:text-lg leading-relaxed mb-5 whitespace-pre-line">
          {{ post.content }}
        </p>

        <div
          v-if="post.images?.length"
          class="grid gap-2 mb-6 rounded-xl overflow-hidden border border-zinc-800"
          :class="post.images.length > 1 ? 'grid-cols-2' : 'grid-cols-1'"
        >
          <img
            v-for="image in post.images"
            :key="image.id"
            :src="resolveImageUrl(image.content)"
            alt="Post image"
            class="w-full h-48 sm:h-64 object-cover"
          />
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-zinc-800/80">
          <div class="flex items-center gap-6">
            <button
              type="button"
              @click="toggleLike"
              class="flex items-center gap-2 text-[#ff5520] transition-colors group"
            >
              <i class="fa-solid fa-fire text-lg group-hover:scale-110 transition-transform"></i>
              <span class="text-sm font-bold">{{ post.likes?.length || 0 }}</span>
            </button>
            <div class="flex items-center gap-2 text-zinc-300">
              <i class="fa-regular fa-comment text-lg"></i>
              <span class="text-sm font-bold">{{ post.comments?.length || 0 }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-5 sm:p-7">
        <form @submit.prevent="submitComment" class="flex gap-3 sm:gap-4 mb-8">
          <img
            :src="resolveAvatarUrl(state.user?.avatar)"
            alt="Your Avatar"
            class="w-10 h-10 rounded-full border border-zinc-700 shrink-0 object-cover"
          />
          <div class="flex-1 flex flex-col items-end">
            <textarea
              v-model="newComment"
              rows="2"
              placeholder="Add to the discussion..."
              class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24] resize-none transition-colors mb-3"
            ></textarea>
            <button
              type="submit"
              class="bg-[#d1fa48] hover:bg-[#b4d83d] text-black font-bold px-5 py-2 rounded-xl text-sm transition-colors"
            >
              Post Comment
            </button>
          </div>
        </form>

        <div class="space-y-6">
          <template v-if="post.comments?.length">
            <div v-for="comment in post.comments" :key="comment.id" class="flex gap-3 sm:gap-4">
              <img
                :src="resolveAvatarUrl(comment.user?.avatar)"
                alt="Commenter Avatar"
                class="w-10 h-10 rounded-full border border-zinc-700 shrink-0 object-cover"
              />
              <div class="flex-1">
                <div class="bg-[#1c1c1c] rounded-2xl rounded-tl-sm p-4 border border-zinc-800/50">
                  <div class="flex justify-between items-start mb-1 gap-3">
                    <h5 class="text-white font-bold text-sm">{{ comment.user?.name || 'Unknown' }}</h5>

                    <div
                      v-if="Number(state.user?.id) === Number(comment.user_id)"
                      class="relative group shrink-0"
                      tabindex="0"
                    >
                      <button type="button" class="text-zinc-500 hover:text-white px-2 outline-none cursor-pointer">
                        <i class="fa-solid fa-ellipsis"></i>
                      </button>
                      <div
                        class="absolute right-0 mt-1 w-36 bg-[#1c1c1c] border border-zinc-700 rounded-xl shadow-2xl invisible opacity-0 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100 transition-all z-20 overflow-hidden"
                      >
                        <ul class="py-1 text-sm text-zinc-300">
                          <li>
                            <button
                              type="button"
                              @click="startEditComment(comment)"
                              class="block w-full text-left px-4 py-2 hover:bg-zinc-800 transition-colors"
                            >
                              Update
                            </button>
                          </li>
                          <li>
                            <button
                              type="button"
                              @click="deleteComment(comment.id)"
                              class="w-full text-left px-4 py-2 hover:bg-zinc-800 transition-colors text-red-300"
                            >
                              Delete
                            </button>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  <p
                    v-if="editingCommentId !== comment.id"
                    class="text-zinc-300 text-sm leading-relaxed whitespace-pre-line"
                  >
                    {{ comment.content }}
                  </p>

                  <form v-else @submit.prevent="saveEditComment(comment.id)" class="mt-3">
                    <textarea
                      v-model="editCommentContent"
                      rows="3"
                      class="w-full bg-[#111111] border border-zinc-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24] resize-none transition-colors"
                    ></textarea>
                    <div class="mt-3 flex items-center justify-end gap-2">
                      <button
                        type="button"
                        @click="editingCommentId = null"
                        class="bg-zinc-700 hover:bg-zinc-600 text-white font-semibold px-4 py-2 rounded-xl text-sm transition-colors"
                      >
                        Cancel
                      </button>
                      <button
                        type="submit"
                        class="bg-[#d1fa48] hover:bg-[#b4d83d] text-black font-bold px-5 py-2 rounded-xl text-sm transition-colors"
                      >
                        Update
                      </button>
                    </div>
                  </form>
                </div>

                <div class="flex items-center gap-4 mt-2 ml-2 text-xs font-medium text-zinc-500">
                  <span class="text-zinc-600">{{ diffForHumans(comment.created_at) }}</span>
                </div>
              </div>
            </div>
          </template>

          <div
            v-else
            class="text-center text-zinc-500 text-sm py-6 border border-dashed border-zinc-800 rounded-xl"
          >
            No comments yet. Start the discussion.
          </div>
        </div>
      </div>
    </div>

    <ReportModal :open="reportModalOpen" @close="reportModalOpen = false" />
  </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import ReportModal from '@/components/ReportModal.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { diffForHumans, resolveAvatarUrl, resolveImageUrl } from '@/utils/formatters'

const route = useRoute()
const { state } = useAuth()
const { notifySuccess, handleApiError } = useNotifications()

const post = ref(null)
const community = ref(null)
const newComment = ref('')
const editingCommentId = ref(null)
const editCommentContent = ref('')
const reportModalOpen = ref(false)

async function loadPost() {
  const { data } = await api.get(`/posts/${route.params.id}`, {
    params: route.query.community ? { community: route.query.community } : {},
  })
  post.value = data.post
  community.value = data.community
}

async function toggleLike() {
  try {
    const { data } = await api.post(`/posts/${post.value.id}/like`)
    post.value.likes = data.likes
    notifySuccess(data.message)
  } catch (err) {
    handleApiError(err)
  }
}

async function submitComment() {
  try {
    const { data } = await api.post(`/posts/${post.value.id}/comments`, {
      content: newComment.value,
    })
    newComment.value = ''
    notifySuccess(data.message || 'Comment posted successfully.')
    await loadPost()
  } catch (err) {
    handleApiError(err)
  }
}

function startEditComment(comment) {
  editingCommentId.value = comment.id
  editCommentContent.value = comment.content
}

async function saveEditComment(commentId) {
  try {
    const { data } = await api.put(`/posts/${post.value.id}/comments/${commentId}`, {
      content: editCommentContent.value,
    })
    editingCommentId.value = null
    notifySuccess(data.message || 'Comment updated successfully.')
    await loadPost()
  } catch (err) {
    handleApiError(err)
  }
}

async function deleteComment(commentId) {
  try {
    const { data } = await api.delete(`/posts/${post.value.id}/comments/${commentId}`)
    notifySuccess(data.message || 'Comment deleted successfully.')
    await loadPost()
  } catch (err) {
    handleApiError(err)
  }
}

function copyLink() {
  navigator.clipboard?.writeText(window.location.href)
  notifySuccess('Link copied to clipboard.')
}

onMounted(loadPost)
watch(() => route.params.id, loadPost)
</script>
