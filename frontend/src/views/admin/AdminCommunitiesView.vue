<template>
  <div class="bg-black text-gray-300 min-h-screen overflow-x-hidden">
    <AdminSidebar />

    <main class="flex-1 p-6 pt-24 lg:p-10 lg:ml-64">
      <div class="mb-8">
        <RouterLink
          to="/admin/dashboard"
          class="inline-flex items-center text-xs font-bold text-zinc-500 hover:text-white transition-colors uppercase tracking-wider mb-3"
        >
          <i class="fa-solid fa-arrow-left mr-2"></i> Back to Dashboard
        </RouterLink>
        <div class="flex items-center gap-3">
          <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">Manage Communities</h2>
            <p class="text-zinc-400 text-sm mt-0.5">
              Search, filter, and maintain local communities from one place.
            </p>
          </div>
        </div>
      </div>

      <div class="flex flex-col xl:flex-row gap-6">
        <div class="w-full xl:w-2/3">
          <form
            @submit.prevent="loadCommunities(1)"
            class="bg-[#111111] border border-zinc-800/80 rounded-t-lg p-4 flex flex-col md:flex-row gap-4"
          >
            <div class="relative flex-1">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-zinc-500"></i>
              </div>
              <input
                v-model="filters.q"
                type="text"
                placeholder="Search community title or description..."
                class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-lg pl-11 pr-4 py-2.5 focus:outline-none focus:border-[#06b6d4] focus:ring-1 focus:ring-[#06b6d4] transition-colors"
              />
            </div>

            <div class="flex items-center gap-2">
              <div class="rounded-lg flex items-center gap-2 w-full md:w-auto">
                <i class="fa-solid fa-location-dot text-zinc-500"></i>
                <select
                  v-model="filters.localisation"
                  class="bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-[#FBBF24] appearance-none cursor-pointer"
                >
                  <option value="all">All Locations</option>
                  <option v-for="option in localisationOptions" :key="option" :value="option">
                    {{ option }}
                  </option>
                </select>
              </div>

              <button
                type="submit"
                class="bg-[#222222] border border-zinc-700 text-zinc-300 hover:text-white hover:border-zinc-500 px-4 py-2.5 rounded-lg text-sm font-bold transition-colors"
              >
                Apply
              </button>
            </div>
          </form>

          <div class="bg-[#111111] border-x border-b border-zinc-800/80 rounded-b-lg overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full min-w-190 text-left border-collapse">
                <thead>
                  <tr class="bg-[#1c1c1c] border-y border-zinc-800 text-zinc-500 text-[10px] uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold">Community & Cover</th>
                    <th class="px-6 py-4 font-bold">Localisation</th>
                    <th class="px-6 py-4 font-bold">Members</th>
                    <th class="px-6 py-4 font-bold">Created Date</th>
                    <th class="px-6 py-4 font-bold text-right">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50 text-sm">
                  <template v-if="communities.length">
                    <tr
                      v-for="community in communities"
                      :key="community.id"
                      class="hover:bg-[#1c1c1c]/50 transition-colors group"
                      :class="{ 'bg-[#06b6d4]/5': editingCommunity?.id === community.id }"
                    >
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                          <div
                            class="w-16 h-10 rounded-lg bg-zinc-800 overflow-hidden shrink-0 border relative"
                            :class="editingCommunity?.id === community.id ? 'border-[#06b6d4]/50' : 'border-zinc-700'"
                          >
                            <img
                              :src="resolveImageUrl(community.backgroundImage, defaultCover)"
                              class="w-full h-full object-cover"
                              :alt="community.title"
                            />
                          </div>
                          <div class="flex flex-col min-w-0">
                            <span class="font-bold text-white flex items-center gap-2 truncate">
                              {{ community.title }}
                              <span
                                v-if="editingCommunity?.id === community.id"
                                class="bg-[#06b6d4] text-black text-[9px] px-1.5 py-0.5 rounded-lg uppercase tracking-wider font-bold"
                              >
                                Editing
                              </span>
                            </span>
                            <span class="text-zinc-500 text-xs line-clamp-1 max-w-65">
                              {{ community.description || 'No description yet.' }}
                            </span>
                          </div>
                        </div>
                      </td>

                      <td class="px-6 py-4">
                        <span
                          class="bg-[#222222] border border-zinc-700 text-zinc-300 text-xs px-2.5 py-1 rounded-lg flex items-center w-fit gap-1.5"
                        >
                          <i class="fa-solid fa-map-pin text-[#06b6d4]"></i>
                          {{ community.localisation || 'Not set' }}
                        </span>
                      </td>

                      <td class="px-6 py-4 text-zinc-300 font-medium">
                        {{ Number(community.active_members_count || 0).toLocaleString() }}
                      </td>

                      <td class="px-6 py-4 text-zinc-500 text-xs">
                        {{ formatShortDate(community.created_at) }}
                      </td>

                      <td class="px-6 py-4 text-right">
                        <div
                          class="flex items-center justify-end gap-2 transition-opacity"
                          :class="editingCommunity?.id === community.id ? '' : 'opacity-0 group-hover:opacity-100'"
                        >
                          <button
                            type="button"
                            @click="startEdit(community)"
                            class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-[#06b6d4] transition-colors flex items-center justify-center"
                            title="Edit"
                          >
                            <i class="fa-solid fa-pen text-xs"></i>
                          </button>
                          <button
                            type="button"
                            @click="deleteCommunity(community.id)"
                            class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-[#ff5520] hover:bg-[#ff5520] hover:text-white hover:border-[#ff5520] transition-colors flex items-center justify-center"
                            title="Delete"
                          >
                            <i class="fa-solid fa-trash text-xs"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  </template>
                  <tr v-else>
                    <td colspan="5" class="px-6 py-8 text-center text-zinc-500">
                      No communities found for your current filters.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="p-4 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-between">
              <span class="text-xs text-zinc-500 font-medium">
                <template v-if="meta.total > 0">
                  Showing {{ meta.from }} to {{ meta.to }} of {{ meta.total }} communities
                </template>
                <template v-else>Showing 0 communities</template>
              </span>
              <div class="flex items-center gap-2">
                <button
                  type="button"
                  :disabled="meta.current_page <= 1"
                  @click="loadCommunities(meta.current_page - 1)"
                  class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white transition-colors flex items-center justify-center disabled:opacity-50"
                >
                  <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button
                  type="button"
                  :disabled="meta.current_page >= meta.last_page"
                  @click="loadCommunities(meta.current_page + 1)"
                  class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white transition-colors flex items-center justify-center disabled:opacity-50"
                >
                  <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="w-full xl:w-1/3">
          <div class="sticky top-6">
            <form
              @submit.prevent="submitCommunity"
              class="bg-[#111111] border border-zinc-800/80 rounded-lg overflow-hidden shadow-2xl relative"
            >
              <div class="bg-[#06b6d4]/10 border-b border-[#06b6d4]/20 p-5 flex items-center justify-between">
                <h3 class="text-[#06b6d4] font-bold text-lg flex items-center gap-2">
                  {{ editingCommunity ? 'Edit Community' : 'Create Community' }}
                </h3>
                <button
                  v-if="editingCommunity"
                  type="button"
                  @click="resetForm"
                  class="text-zinc-500 hover:text-white text-xs font-bold uppercase tracking-wider transition-colors"
                >
                  Cancel
                </button>
              </div>

              <div class="p-6 space-y-5">
                <div>
                  <label class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Cover Background
                  </label>
                  <div class="w-full h-36 rounded-lg bg-[#1c1c1c] border border-zinc-700 overflow-hidden">
                    <img :src="currentCover" class="w-full h-full object-cover" alt="Current cover" />
                  </div>
                  <input
                    type="file"
                    accept="image/*"
                    @change="onFileChange"
                    class="mt-3 w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-3 py-2.5 text-white text-sm file:bg-[#222222] file:text-zinc-300 file:border-0 file:rounded-lg file:px-3 file:py-1.5 file:mr-3"
                  />
                  <label
                    v-if="editingCommunity && editingCommunity.backgroundImage"
                    class="mt-3 inline-flex items-center gap-2 text-xs text-zinc-400"
                  >
                    <input
                      v-model="form.remove_background"
                      type="checkbox"
                      class="rounded-lg border-zinc-600 bg-[#1c1c1c] text-[#06b6d4] focus:ring-[#06b6d4]"
                    />
                    Remove existing cover image
                  </label>
                </div>

                <div>
                  <label for="title" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Community Title <span class="text-[#06b6d4]">*</span>
                  </label>
                  <input
                    id="title"
                    v-model="form.title"
                    type="text"
                    required
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-[#06b6d4] focus:ring-1 focus:ring-[#06b6d4]"
                  />
                </div>

                <div>
                  <label
                    for="localisation"
                    class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2"
                  >
                    Localisation
                  </label>
                  <input
                    id="localisation"
                    v-model="form.localisation"
                    type="text"
                    placeholder="e.g. Safi"
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-[#06b6d4] focus:ring-1 focus:ring-[#06b6d4]"
                  />
                </div>

                <div>
                  <label
                    for="description"
                    class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2"
                  >
                    Description
                  </label>
                  <textarea
                    id="description"
                    v-model="form.description"
                    rows="4"
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-[#06b6d4] resize-none"
                  ></textarea>
                </div>
              </div>

              <div class="px-6 py-5 bg-[#1c1c1c] border-t border-zinc-800 flex flex-col gap-3">
                <button
                  type="submit"
                  class="w-full bg-[#06b6d4] hover:bg-[#0891b2] text-black text-sm font-bold py-3 rounded-lg transition-colors flex items-center justify-center gap-2"
                >
                  <i class="fa-solid fa-check"></i>
                  {{ editingCommunity ? 'Save Changes' : 'Create Community' }}
                </button>
                <button
                  v-if="editingCommunity"
                  type="button"
                  @click="resetForm"
                  class="w-full bg-transparent border border-dashed border-zinc-600 text-zinc-400 hover:text-white hover:border-zinc-400 text-sm font-bold py-3 rounded-lg transition-colors text-center"
                >
                  + Create New Community
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import AdminSidebar from '@/components/AdminSidebar.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'
import { formatShortDate, resolveImageUrl } from '@/utils/formatters'

const { notifySuccess, handleApiError } = useNotifications()
const defaultCover = '/assets/images/communities_default.jpeg'

const communities = ref([])
const localisationOptions = ref([])
const meta = ref({ current_page: 1, last_page: 1, from: 0, to: 0, total: 0 })
const filters = reactive({ q: '', localisation: 'all' })

const editingCommunity = ref(null)
const coverPreview = ref('')
const backgroundFile = ref(null)

const form = reactive({
  title: '',
  localisation: '',
  description: '',
  remove_background: false,
})

const currentCover = computed(() => {
  if (coverPreview.value) return coverPreview.value
  if (editingCommunity.value?.backgroundImage) {
    return resolveImageUrl(editingCommunity.value.backgroundImage, defaultCover)
  }
  return defaultCover
})

async function loadCommunities(page = 1) {
  const { data } = await api.get('/admin/communities', { params: { ...filters, page } })
  communities.value = data.communities?.data || []
  localisationOptions.value = data.localisationOptions || []
  meta.value = {
    current_page: data.communities?.current_page || 1,
    last_page: data.communities?.last_page || 1,
    from: data.communities?.from || 0,
    to: data.communities?.to || 0,
    total: data.communities?.total || 0,
  }
}

function startEdit(community) {
  editingCommunity.value = community
  form.title = community.title || ''
  form.localisation = community.localisation || ''
  form.description = community.description || ''
  form.remove_background = false
  backgroundFile.value = null
  coverPreview.value = ''
}

function resetForm() {
  editingCommunity.value = null
  form.title = ''
  form.localisation = ''
  form.description = ''
  form.remove_background = false
  backgroundFile.value = null
  coverPreview.value = ''
}

function onFileChange(event) {
  const file = event.target.files?.[0]
  if (!file) return
  backgroundFile.value = file
  coverPreview.value = URL.createObjectURL(file)
}

async function submitCommunity() {
  try {
    const fd = new FormData()
    fd.append('title', form.title)
    if (form.localisation) fd.append('localisation', form.localisation)
    if (form.description) fd.append('description', form.description)
    if (backgroundFile.value) fd.append('backgroundImage', backgroundFile.value)
    if (form.remove_background) fd.append('remove_background', '1')

    if (editingCommunity.value) {
      fd.append('_method', 'PUT')
      const { data } = await api.post(`/admin/communities/${editingCommunity.value.id}`, fd)
      notifySuccess(data.message)
      editingCommunity.value = data.community
    } else {
      const { data } = await api.post('/admin/communities', fd)
      notifySuccess(data.message)
      resetForm()
    }
    await loadCommunities(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

async function deleteCommunity(id) {
  try {
    const { data } = await api.delete(`/admin/communities/${id}`)
    notifySuccess(data.message)
    if (editingCommunity.value?.id === id) resetForm()
    await loadCommunities(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(() => loadCommunities(1))
</script>
