<template>
  <div class="bg-black text-gray-300 min-h-screen overflow-x-hidden">
    <AdminSidebar />

    <main class="flex-1 p-6 pt-24 lg:p-10 lg:ml-64">
      <div class="mb-8">
        <RouterLink
          to="/admin/management"
          class="inline-flex items-center text-xs font-bold text-zinc-500 hover:text-white transition-colors uppercase tracking-wider mb-3"
        >
          <i class="fa-solid fa-arrow-left mr-2"></i> Back to Overview
        </RouterLink>
        <div class="flex items-center gap-3">
          <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">Manage Sports</h2>
            <p class="text-zinc-400 text-sm mt-0.5">
              Add, update, or remove core sport categories used by facilities.
            </p>
          </div>
        </div>
      </div>

      <div class="flex flex-col xl:flex-row gap-6">
        <div class="w-full xl:w-2/3">
          <form
            @submit.prevent="loadSports(1)"
            class="bg-[#111111] border border-zinc-800/80 rounded-t-lg p-4 flex gap-4"
          >
            <div class="relative flex-1">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-zinc-500"></i>
              </div>
              <input
                v-model="search"
                type="text"
                placeholder="Search sports..."
                class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-lg pl-11 pr-4 py-2.5 focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24] transition-colors"
              />
            </div>
            <button
              type="submit"
              class="bg-[#222222] border border-zinc-700 text-zinc-300 hover:text-white hover:border-zinc-500 px-4 py-2.5 rounded-lg text-sm font-bold transition-colors"
            >
              Search
            </button>
          </form>

          <div class="bg-[#111111] border-x border-b border-zinc-800/80 rounded-b-lg overflow-hidden">
            <div class="overflow-x-auto [scrollbar-width:thin]">
              <table class="w-full min-w-190 text-left border-collapse">
                <thead>
                  <tr class="bg-[#1c1c1c] border-y border-zinc-800 text-zinc-500 text-[10px] uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold">ID</th>
                    <th class="px-6 py-4 font-bold">Sport Name</th>
                    <th class="px-6 py-4 font-bold">Associated Salles</th>
                    <th class="px-6 py-4 font-bold">Created Date</th>
                    <th class="px-6 py-4 font-bold text-right">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50 text-sm">
                  <template v-if="sports.length">
                    <tr
                      v-for="sport in sports"
                      :key="sport.id"
                      class="hover:bg-[#1c1c1c]/50 transition-colors group"
                      :class="{ 'bg-[#FBBF24]/5': editingSport?.id === sport.id }"
                    >
                      <td
                        class="px-6 py-4 font-mono text-xs"
                        :class="editingSport?.id === sport.id ? 'text-[#FBBF24]' : 'text-zinc-500'"
                      >
                        #{{ sport.id }}
                      </td>
                      <td class="px-6 py-4 font-bold text-white flex items-center gap-2">
                        <i class="fa-solid text-zinc-400" :class="sport.icon || 'fa-person-running'"></i>
                        <span>{{ sport.title }}</span>
                        <span
                          v-if="editingSport?.id === sport.id"
                          class="bg-[#FBBF24] text-black text-[9px] px-1.5 py-0.5 rounded-lg uppercase tracking-wider font-bold"
                        >
                          Editing
                        </span>
                      </td>
                      <td class="px-6 py-4">
                        <span class="bg-[#222222] border border-zinc-700 text-zinc-300 text-xs px-2 py-1 rounded-lg">
                          {{ sport.salles_count }} Facilities
                        </span>
                      </td>
                      <td class="px-6 py-4 text-zinc-500 text-xs">
                        {{ formatShortDate(sport.created_at) }}
                      </td>
                      <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                          <button
                            type="button"
                            @click="startEdit(sport)"
                            class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors flex items-center justify-center"
                            title="Edit"
                          >
                            <i class="fa-solid fa-pen text-xs"></i>
                          </button>
                          <button
                            type="button"
                            @click="deleteSport(sport.id)"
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
                    <td colspan="5" class="px-6 py-10 text-center text-zinc-500">No sports found.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="p-4 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-between">
              <span class="text-xs text-zinc-500 font-medium">
                <template v-if="meta.total > 0">
                  Showing {{ meta.from }} to {{ meta.to }} of {{ meta.total }} records
                </template>
                <template v-else>Showing 0 records</template>
              </span>
              <div class="flex items-center gap-2">
                <button
                  type="button"
                  :disabled="meta.current_page <= 1"
                  @click="loadSports(meta.current_page - 1)"
                  class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white transition-colors flex items-center justify-center disabled:opacity-50"
                >
                  <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button
                  type="button"
                  :disabled="meta.current_page >= meta.last_page"
                  @click="loadSports(meta.current_page + 1)"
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
              @submit.prevent="submitSport"
              class="bg-[#111111] border border-zinc-800/80 rounded-lg overflow-hidden shadow-2xl relative"
            >
              <div class="bg-[#FBBF24]/10 border-b border-[#FBBF24]/20 p-5 flex items-center justify-between">
                <h3 class="text-[#FBBF24] font-bold text-lg flex items-center gap-2">
                  {{ editingSport ? 'Edit Sport' : 'Add Sport' }}
                </h3>
                <button
                  v-if="editingSport"
                  type="button"
                  @click="resetForm"
                  class="text-zinc-500 hover:text-white text-xs font-bold uppercase tracking-wider transition-colors"
                >
                  Cancel
                </button>
              </div>

              <div class="p-6 space-y-6">
                <div>
                  <label for="title" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Sport Name <span class="text-[#FBBF24]">*</span>
                  </label>
                  <input
                    id="title"
                    v-model="form.title"
                    type="text"
                    required
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24]"
                  />
                </div>

                <div>
                  <label for="icon" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Icon <span class="text-[#FBBF24]">*</span>
                  </label>
                  <select
                    id="icon"
                    v-model="form.icon"
                    required
                    class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-lg px-4 py-3 focus:outline-none focus:border-[#FBBF24] appearance-none cursor-pointer"
                  >
                    <option v-for="(label, iconClass) in iconOptions" :key="iconClass" :value="iconClass">
                      {{ label }} ({{ iconClass }})
                    </option>
                  </select>
                </div>

                <div class="bg-[#1c1c1c] border border-zinc-800 rounded-lg p-4">
                  <p class="text-xs text-zinc-400 leading-relaxed">
                    <i class="fa-solid fa-circle-info text-zinc-500 mr-1"></i>
                    {{
                      editingSport
                        ? 'Changing this sport will update the label used by all assigned salles.'
                        : 'Create a new sport category that can be assigned to salles.'
                    }}
                  </p>
                </div>
              </div>

              <div class="px-6 py-5 bg-[#1c1c1c] border-t border-zinc-800 flex flex-col gap-3">
                <button
                  type="submit"
                  class="w-full bg-[#FBBF24] hover:bg-[#d4a017] text-black text-sm font-bold py-3 rounded-lg transition-colors flex items-center justify-center gap-2"
                >
                  <i class="fa-solid fa-check"></i>
                  {{ editingSport ? 'Save Changes' : 'Create Sport' }}
                </button>
                <button
                  type="button"
                  @click="resetForm"
                  class="w-full bg-transparent border border-zinc-600 text-zinc-400 hover:text-white hover:border-zinc-400 text-sm font-bold py-3 rounded-lg transition-colors text-center"
                >
                  + Switch to Add New Sport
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
import { onMounted, reactive, ref } from 'vue'
import AdminSidebar from '@/components/AdminSidebar.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'
import { formatShortDate } from '@/utils/formatters'

const { notifySuccess, handleApiError } = useNotifications()

const sports = ref([])
const iconOptions = ref({})
const search = ref('')
const meta = ref({ current_page: 1, last_page: 1, from: 0, to: 0, total: 0 })
const editingSport = ref(null)

const form = reactive({
  title: '',
  icon: 'fa-person-running',
})

async function loadSports(page = 1) {
  const { data } = await api.get('/admin/management/sports', {
    params: { q: search.value, page },
  })
  sports.value = data.sports?.data || []
  iconOptions.value = data.iconOptions || {}
  meta.value = {
    current_page: data.sports?.current_page || 1,
    last_page: data.sports?.last_page || 1,
    from: data.sports?.from || 0,
    to: data.sports?.to || 0,
    total: data.sports?.total || 0,
  }
}

function startEdit(sport) {
  editingSport.value = sport
  form.title = sport.title
  form.icon = sport.icon || Object.keys(iconOptions.value)[0] || 'fa-person-running'
}

function resetForm() {
  editingSport.value = null
  form.title = ''
  form.icon = Object.keys(iconOptions.value)[0] || 'fa-person-running'
}

async function submitSport() {
  try {
    if (editingSport.value) {
      const { data } = await api.put(`/admin/management/sports/${editingSport.value.id}`, form)
      notifySuccess(data.message)
      editingSport.value = data.sport
    } else {
      const { data } = await api.post('/admin/management/sports', form)
      notifySuccess(data.message)
      resetForm()
    }
    await loadSports(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

async function deleteSport(id) {
  try {
    const { data } = await api.delete(`/admin/management/sports/${id}`)
    notifySuccess(data.message)
    if (editingSport.value?.id === id) resetForm()
    await loadSports(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(() => loadSports(1))
</script>
