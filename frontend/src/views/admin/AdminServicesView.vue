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
            <h2 class="text-2xl font-bold text-white tracking-tight">Manage Services</h2>
            <p class="text-zinc-400 text-sm mt-0.5">
              Add, update, or remove amenities that facilities can offer to users.
            </p>
          </div>
        </div>
      </div>

      <div class="flex flex-col xl:flex-row gap-6">
        <div class="w-full xl:w-2/3">
          <form
            @submit.prevent="loadServices(1)"
            class="bg-[#111111] border border-zinc-800/80 rounded-t-lg p-4 flex gap-4"
          >
            <div class="relative flex-1">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-zinc-500"></i>
              </div>
              <input
                v-model="search"
                type="text"
                placeholder="Search services..."
                class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-lg pl-11 pr-4 py-2.5 focus:outline-none focus:border-[#d1fa48] focus:ring-1 focus:ring-[#d1fa48] transition-colors"
              />
            </div>
            <button
              type="submit"
              class="bg-[#222222] border border-zinc-700 text-zinc-300 hover:text-white hover:border-zinc-500 px-4 py-2.5 rounded-lg text-sm font-bold transition-colors"
            >
              Search
            </button>
          </form>

          <div class="bg-[#111111] border-x border-b border-zinc-800/80 rounded-b-lg">
            <div class="overflow-x-auto [scrollbar-width:thin]">
              <table class="w-full min-w-190 text-left border-collapse">
                <thead>
                  <tr class="bg-[#1c1c1c] border-y border-zinc-800 text-zinc-500 text-[10px] uppercase">
                    <th class="px-6 py-4 font-bold">ID</th>
                    <th class="px-6 py-4 font-bold">Service Name</th>
                    <th class="px-6 py-4 font-bold">Facilities Offering</th>
                    <th class="px-6 py-4 font-bold">Added Date</th>
                    <th class="px-6 py-4 font-bold text-right">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50 text-sm">
                  <template v-if="services.length">
                    <tr
                      v-for="service in services"
                      :key="service.id"
                      class="group hover:bg-[#1c1c1c]/50 transition-colors"
                      :class="{ 'bg-[#d1fa48]/5': editingService?.id === service.id }"
                    >
                      <td
                        class="px-6 py-4 font-mono text-xs"
                        :class="editingService?.id === service.id ? 'text-[#d1fa48]' : 'text-zinc-500'"
                      >
                        #{{ service.id }}
                      </td>
                      <td class="px-6 py-4 font-bold text-white flex items-center gap-2">
                        <span>{{ service.title }}</span>
                        <span
                          v-if="editingService?.id === service.id"
                          class="bg-[#d1fa48] text-black text-[9px] px-1.5 py-0.5 rounded uppercase tracking-wider font-bold"
                        >
                          Editing
                        </span>
                      </td>
                      <td class="px-6 py-4">
                        <span class="bg-[#222222] border border-zinc-700 text-zinc-300 text-xs px-2 py-1 rounded-lg">
                          {{ service.salles_count }} Salles
                        </span>
                      </td>
                      <td class="px-6 py-4 text-zinc-500 text-xs">
                        {{ formatShortDate(service.created_at) }}
                      </td>
                      <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                          <button
                            type="button"
                            @click="startEdit(service)"
                            class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-[#d1fa48] transition-colors flex items-center justify-center"
                            title="Edit"
                          >
                            <i class="fa-solid fa-pen text-xs"></i>
                          </button>
                          <button
                            type="button"
                            @click="deleteService(service.id)"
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
                    <td colspan="5" class="px-6 py-10 text-center text-zinc-500">No services found.</td>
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
                  @click="loadServices(meta.current_page - 1)"
                  class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white transition-colors flex items-center justify-center disabled:opacity-50"
                >
                  <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button
                  type="button"
                  :disabled="meta.current_page >= meta.last_page"
                  @click="loadServices(meta.current_page + 1)"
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
              @submit.prevent="submitService"
              class="bg-[#111111] border border-zinc-800/80 rounded-lg overflow-hidden shadow-2xl relative"
            >
              <div class="bg-[#d1fa48]/10 border-b border-[#d1fa48]/20 p-5 flex items-center justify-between">
                <h3 class="text-[#d1fa48] font-bold text-lg flex items-center gap-2">
                  {{ editingService ? 'Edit Service' : 'Add Service' }}
                </h3>
                <button
                  v-if="editingService"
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
                    Service Name <span class="text-[#d1fa48]">*</span>
                  </label>
                  <input
                    id="title"
                    v-model="title"
                    type="text"
                    required
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-[#d1fa48] focus:ring-1 focus:ring-[#d1fa48]"
                  />
                </div>

                <div class="bg-[#1c1c1c] border border-zinc-800 rounded-lg p-4">
                  <p class="text-xs text-zinc-400 leading-relaxed">
                    <i class="fa-solid fa-circle-info text-zinc-500 mr-1"></i>
                    {{
                      editingService
                        ? 'Changing this name updates the label used by every salle linked to this service.'
                        : 'Create a new amenity that can be assigned to salles.'
                    }}
                  </p>
                </div>
              </div>

              <div class="px-6 py-5 bg-[#1c1c1c] border-t border-zinc-800 flex flex-col gap-3">
                <button
                  type="submit"
                  class="w-full bg-[#d1fa48] hover:bg-[#b4d83d] text-black text-sm font-bold py-3 rounded-lg transition-colors flex items-center justify-center gap-2"
                >
                  <i class="fa-solid fa-check"></i>
                  {{ editingService ? 'Save Changes' : 'Create Service' }}
                </button>
                <button
                  type="button"
                  @click="resetForm"
                  class="w-full bg-transparent border border-zinc-600 text-zinc-400 hover:text-white hover:border-zinc-400 text-sm font-bold py-3 rounded-lg transition-colors text-center"
                >
                  + Switch to Add New Service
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
import { onMounted, ref } from 'vue'
import AdminSidebar from '@/components/AdminSidebar.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'
import { formatShortDate } from '@/utils/formatters'

const { notifySuccess, handleApiError } = useNotifications()

const services = ref([])
const search = ref('')
const meta = ref({ current_page: 1, last_page: 1, from: 0, to: 0, total: 0 })
const editingService = ref(null)
const title = ref('')

async function loadServices(page = 1) {
  const { data } = await api.get('/admin/management/services', {
    params: { q: search.value, page },
  })
  services.value = data.services?.data || []
  meta.value = {
    current_page: data.services?.current_page || 1,
    last_page: data.services?.last_page || 1,
    from: data.services?.from || 0,
    to: data.services?.to || 0,
    total: data.services?.total || 0,
  }
}

function startEdit(service) {
  editingService.value = service
  title.value = service.title
}

function resetForm() {
  editingService.value = null
  title.value = ''
}

async function submitService() {
  try {
    if (editingService.value) {
      const { data } = await api.put(`/admin/management/services/${editingService.value.id}`, {
        title: title.value,
      })
      notifySuccess(data.message)
      editingService.value = data.service
    } else {
      const { data } = await api.post('/admin/management/services', { title: title.value })
      notifySuccess(data.message)
      resetForm()
    }
    await loadServices(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

async function deleteService(id) {
  try {
    const { data } = await api.delete(`/admin/management/services/${id}`)
    notifySuccess(data.message)
    if (editingService.value?.id === id) resetForm()
    await loadServices(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(() => loadServices(1))
</script>
