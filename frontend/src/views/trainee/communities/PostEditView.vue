<template>
  <div class="bg-black text-gray-300 font-sans antialiased min-h-screen flex flex-col">
    <AppHeader />

    <div v-if="community && post" class="max-w-3xl w-full mx-auto px-4 sm:px-6 py-6 flex items-center justify-between">
      <RouterLink
        :to="`/communities/${community.id}`"
        class="inline-flex items-center text-sm font-medium text-zinc-400 hover:text-white transition-colors"
      >
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to Community
      </RouterLink>
      <span class="text-white font-bold text-lg tracking-tight">Edit Post</span>
      <div class="w-16"></div>
    </div>

    <div v-if="community && post" class="max-w-3xl w-full mx-auto px-4 sm:px-6 pb-12 flex-1 flex flex-col">
      <form
        @submit.prevent="submitUpdate"
        class="bg-[#111111] border border-zinc-800/80 rounded-lg flex flex-col flex-1 shadow-2xl overflow-hidden"
      >
        <div
          class="p-5 sm:p-6 border-b border-zinc-800/50 flex flex-col sm:flex-row sm:items-center gap-4 bg-[#111111]"
        >
          <div class="flex items-center gap-3">
            <img
              :src="resolveAvatarUrl(state.user?.avatar)"
              alt="User Avatar"
              class="w-12 h-12 rounded-full border border-zinc-700 object-cover"
            />
            <div>
              <h3 class="text-white font-bold text-sm">{{ state.user?.name || 'You' }}</h3>
              <p class="text-xs text-zinc-500">Editing as post owner</p>
            </div>
          </div>

          <div class="hidden sm:block text-zinc-600"><i class="fa-solid fa-caret-right"></i></div>

          <div class="flex-1">
            <div
              class="w-full sm:w-auto inline-flex items-center bg-[#1c1c1c] border border-zinc-700 text-white text-sm font-medium rounded-lg px-4 py-2.5"
            >
              {{ community.title }}
            </div>
          </div>
        </div>

        <div class="flex-1 p-5 sm:p-6 bg-[#111111] flex flex-col">
          <textarea
            v-model="content"
            placeholder="What's on your mind? Share your workout, PR, or ask for advice..."
            class="w-full h-48 sm:h-auto sm:flex-1 bg-transparent border-none text-white text-base sm:text-lg resize-none focus:outline-none focus:ring-0 placeholder-zinc-600"
          ></textarea>
          <p v-if="errors.content" class="mt-2 text-xs text-red-400">{{ errors.content[0] }}</p>

          <div v-if="post.images?.length" class="mt-6">
            <p class="text-xs uppercase tracking-wider text-zinc-500 mb-3 font-bold">Current Images</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
              <div
                v-for="image in post.images"
                :key="image.id"
                class="relative h-28 rounded-lg overflow-hidden border border-zinc-700"
              >
                <img :src="resolveImageUrl(image.content)" alt="Current post image" class="w-full h-full object-cover" />
              </div>
            </div>
          </div>

          <div v-if="previews.length" class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-3">
            <div
              v-for="(src, idx) in previews"
              :key="idx"
              class="relative h-24 rounded-lg overflow-hidden border border-zinc-700"
            >
              <img :src="src" alt="Preview" class="w-full h-full object-cover" />
            </div>
          </div>

          <div class="mt-3 flex items-center justify-between gap-3">
            <label
              class="h-24 w-24 bg-[#1c1c1c] border border-zinc-700 hover:border-zinc-500 rounded-lg flex flex-col items-center justify-center text-zinc-500 hover:text-white transition-colors cursor-pointer"
            >
              <i class="fa-solid fa-plus text-xl mb-1"></i>
              <span class="text-[10px] font-bold uppercase tracking-wider">Add</span>
              <input
                ref="fileInputRef"
                type="file"
                multiple
                accept="image/*"
                class="hidden"
                @change="onFilesChange"
              />
            </label>
            <p class="text-xs text-zinc-500">
              {{ selectedFiles.length ? `${selectedFiles.length}/3 images selected` : 'Max 3 images' }}
            </p>
          </div>
          <p v-if="errors.images" class="mt-2 text-xs text-red-400">{{ errors.images[0] }}</p>
        </div>

        <div class="p-4 sm:p-5 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <button
              type="button"
              @click="fileInputRef?.click()"
              class="text-zinc-400 hover:text-[#d1fa48] bg-[#222222] hover:bg-zinc-800 w-10 h-10 rounded-lg flex items-center justify-center transition-colors tooltip"
              title="Attach Image"
            >
              <i class="fa-solid fa-image text-lg"></i>
            </button>
          </div>

          <button
            type="submit"
            :disabled="submitting"
            class="bg-[#d1fa48] hover:bg-[#b4d83d] text-black font-bold px-8 py-2.5 rounded-lg text-sm transition-colors flex items-center gap-2 disabled:opacity-50"
          >
            {{ submitting ? 'Updating...' : 'Update Post' }} <i class="fa-solid fa-pen-to-square"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { resolveAvatarUrl, resolveImageUrl } from '@/utils/formatters'

const route = useRoute()
const router = useRouter()
const { state } = useAuth()
const { notifySuccess, handleApiError } = useNotifications()

const post = ref(null)
const community = ref(null)
const content = ref('')
const selectedFiles = ref([])
const previews = ref([])
const fileInputRef = ref(null)
const submitting = ref(false)
const errors = ref({})

onMounted(async () => {
  const { data } = await api.get(`/posts/${route.params.id}`, {
    params: route.query.community ? { community: route.query.community } : {},
  })
  post.value = data.post
  community.value = data.community
  content.value = data.post?.content || ''
})

function onFilesChange(event) {
  const files = Array.from(event.target.files || []).slice(0, 3)
  selectedFiles.value = files
  previews.value = files.map((file) => URL.createObjectURL(file))
}

async function submitUpdate() {
  submitting.value = true
  errors.value = {}
  try {
    const fd = new FormData()
    fd.append('_method', 'PUT')
    fd.append('content', content.value)
    selectedFiles.value.forEach((file) => fd.append('images[]', file))

    const { data } = await api.post(`/posts/${post.value.id}`, fd)
    notifySuccess(data.message || 'Post updated successfully.')
    router.push(`/communities/${community.value.id}`)
  } catch (err) {
    if (err.response?.status === 422 && err.response.data?.errors) {
      errors.value = err.response.data.errors
    }
    handleApiError(err)
  } finally {
    submitting.value = false
  }
}
</script>
