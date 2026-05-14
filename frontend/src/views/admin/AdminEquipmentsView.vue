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
            <h2 class="text-2xl font-bold text-white tracking-tight">Manage Equipment</h2>
            <p class="text-zinc-400 text-sm mt-0.5">
              Manage the global dictionary of machines, free weights, and accessories.
            </p>
          </div>
        </div>
      </div>

      <div class="flex flex-col xl:flex-row gap-6">
        <div class="w-full xl:w-2/3">
          <form
            @submit.prevent="loadEquipments(1)"
            class="bg-[#111111] border border-zinc-800/80 rounded-t-2xl p-4 flex gap-4"
          >
            <div class="relative flex-1">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-zinc-500"></i>
              </div>
              <input
                v-model="search"
                type="text"
                placeholder="Search equipment by name or category..."
                class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-xl pl-11 pr-4 py-2.5 focus:outline-none focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520] transition-colors"
              />
            </div>
            <button
              type="submit"
              class="bg-[#222222] border border-zinc-700 text-zinc-300 hover:text-white hover:border-zinc-500 px-4 py-2.5 rounded-xl text-sm font-bold transition-colors"
            >
              Search
            </button>
          </form>

          <div class="bg-[#111111] border-x border-b border-zinc-800/80 rounded-b-2xl overflow-hidden">
            <div class="overflow-x-auto [scrollbar-width:thin]">
              <table class="w-full min-w-225 text-left border-collapse">
                <thead>
                  <tr class="bg-[#1c1c1c] border-y border-zinc-800 text-zinc-500 text-[10px] uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold">ID</th>
                    <th class="px-6 py-4 font-bold">Equipment Details</th>
                    <th class="px-6 py-4 font-bold">Category</th>
                    <th class="px-6 py-4 font-bold">Salles Using</th>
                    <th class="px-6 py-4 font-bold">Added Date</th>
                    <th class="px-6 py-4 font-bold text-right">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50 text-sm">
                  <template v-if="equipments.length">
                    <tr
                      v-for="equipment in equipments"
                      :key="equipment.id"
                      class="hover:bg-[#1c1c1c]/50 transition-colors group"
                      :class="{ 'bg-[#ff5520]/5': editingEquipment?.id === equipment.id }"
                    >
                      <td
                        class="px-6 py-4 font-mono text-xs"
                        :class="editingEquipment?.id === equipment.id ? 'text-[#ff5520]' : 'text-zinc-500'"
                      >
                        #{{ equipment.id }}
                      </td>
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                          <div class="w-10 h-10 rounded-lg bg-zinc-800 overflow-hidden shrink-0 border border-zinc-700">
                            <img
                              v-if="equipment.image"
                              :src="resolveImageUrl(equipment.image, '')"
                              :alt="equipment.name"
                              class="w-full h-full object-cover"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center text-zinc-600">
                              <i class="fa-solid fa-image"></i>
                            </div>
                          </div>
                          <div class="flex flex-col">
                            <span class="font-bold text-white flex items-center gap-2">
                              {{ equipment.name }}
                              <span
                                v-if="editingEquipment?.id === equipment.id"
                                class="bg-[#ff5520] text-white text-[9px] px-1.5 py-0.5 rounded uppercase tracking-wider font-bold"
                              >
                                Editing
                              </span>
                            </span>
                            <span class="text-zinc-500 font-mono text-[10px] uppercase tracking-wider">
                              ID: #EQ-{{ String(equipment.id).padStart(3, '0') }}
                            </span>
                          </div>
                        </div>
                      </td>
                      <td class="px-6 py-4">
                        <span
                          class="bg-[#1c1c1c] border border-zinc-700 text-zinc-400 text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider"
                        >
                          {{ categoryOptions[equipment.category] || equipment.category || 'general' }}
                        </span>
                      </td>
                      <td class="px-6 py-4">
                        <span class="bg-[#222222] border border-zinc-700 text-zinc-300 text-xs px-2 py-1 rounded">
                          {{ equipment.salles_count }} Salles
                        </span>
                      </td>
                      <td class="px-6 py-4 text-zinc-500 text-xs">
                        {{ formatShortDate(equipment.created_at) }}
                      </td>
                      <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                          <button
                            type="button"
                            @click="startEdit(equipment)"
                            class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-[#ff5520] transition-colors flex items-center justify-center"
                            title="Edit"
                          >
                            <i class="fa-solid fa-pen text-xs"></i>
                          </button>
                          <button
                            type="button"
                            @click="deleteEquipment(equipment.id)"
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
                    <td colspan="6" class="px-6 py-10 text-center text-zinc-500">No equipments found.</td>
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
                  @click="loadEquipments(meta.current_page - 1)"
                  class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white transition-colors flex items-center justify-center disabled:opacity-50"
                >
                  <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button
                  type="button"
                  :disabled="meta.current_page >= meta.last_page"
                  @click="loadEquipments(meta.current_page + 1)"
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
              @submit.prevent="submitEquipment"
              class="bg-[#111111] border border-zinc-800/80 rounded-2xl overflow-hidden shadow-2xl relative"
            >
              <div class="bg-[#ff5520]/10 border-b border-[#ff5520]/20 p-5 flex items-center justify-between">
                <h3 class="text-[#ff5520] font-bold text-lg flex items-center gap-2">
                  {{ editingEquipment ? 'Edit Equipment' : 'Add Equipment' }}
                </h3>
                <button
                  v-if="editingEquipment"
                  type="button"
                  @click="resetForm"
                  class="text-zinc-500 hover:text-white text-xs font-bold uppercase tracking-wider transition-colors"
                >
                  Cancel
                </button>
              </div>

              <div class="p-6 space-y-6">
                <div>
                  <label class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Display Image
                  </label>
                  <div class="flex items-center gap-4">
                    <div
                      class="w-16 h-16 rounded-xl bg-[#1c1c1c] border-2 border-zinc-700 overflow-hidden shrink-0 flex items-center justify-center text-zinc-600"
                    >
                      <img
                        v-if="currentPreviewUrl"
                        :src="currentPreviewUrl"
                        alt="Equipment preview"
                        class="w-full h-full object-cover"
                      />
                    </div>
                    <label
                      class="bg-[#1c1c1c] border border-zinc-700 hover:bg-zinc-800 text-zinc-300 text-xs font-bold px-4 py-2.5 rounded-lg cursor-pointer transition-colors flex items-center gap-2"
                    >
                      <i class="fa-solid fa-cloud-arrow-up"></i> Upload Image
                      <input type="file" class="hidden" accept="image/*" @change="onFileChange" />
                    </label>
                  </div>
                  <p v-if="errors.image" class="mt-2 text-xs text-[#ff5520]">{{ errors.image[0] }}</p>
                </div>

                <div>
                  <label for="name" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Equipment Name <span class="text-[#ff5520]">*</span>
                  </label>
                  <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    required
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520]"
                  />
                  <p v-if="errors.name" class="mt-2 text-xs text-[#ff5520]">{{ errors.name[0] }}</p>
                </div>

                <div>
                  <label for="category" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Category <span class="text-[#ff5520]">*</span>
                  </label>
                  <select
                    id="category"
                    v-model="form.category"
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#ff5520] appearance-none cursor-pointer"
                  >
                    <option v-for="(label, key) in categoryOptions" :key="key" :value="key">
                      {{ label }}
                    </option>
                  </select>
                  <p v-if="errors.category" class="mt-2 text-xs text-[#ff5520]">{{ errors.category[0] }}</p>
                </div>

                <div class="bg-[#1c1c1c] border border-zinc-800 rounded-xl p-4">
                  <p class="text-xs text-zinc-400 leading-relaxed">
                    <i class="fa-solid fa-circle-info text-zinc-500 mr-1"></i>
                    {{
                      editingEquipment
                        ? 'Updating this item changes the catalog entry used across all linked salles.'
                        : 'Create a new equipment entry that can be used throughout the facility catalog.'
                    }}
                  </p>
                </div>
              </div>

              <div class="px-6 py-5 bg-[#1c1c1c] border-t border-zinc-800 flex flex-col gap-3">
                <button
                  type="submit"
                  class="w-full bg-[#ff5520] hover:bg-[#ff7a00] text-white text-sm font-bold py-3 rounded-xl transition-colors flex items-center justify-center gap-2"
                >
                  <i class="fa-solid fa-check"></i>
                  {{ editingEquipment ? 'Save Changes' : 'Create Equipment' }}
                </button>
                <button
                  type="button"
                  @click="resetForm"
                  class="w-full bg-transparent text-center border border-zinc-600 text-zinc-400 hover:text-white hover:border-zinc-400 text-sm font-bold py-3 rounded-xl transition-colors"
                >
                  + Switch to Add New Equipment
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

const equipments = ref([])
const categoryOptions = ref({})
const search = ref('')
const meta = ref({ current_page: 1, last_page: 1, from: 0, to: 0, total: 0 })
const editingEquipment = ref(null)
const imageFile = ref(null)
const imagePreview = ref('')
const errors = ref({})

const form = reactive({
  name: '',
  category: 'cardio',
})

const currentPreviewUrl = computed(() => {
  if (imagePreview.value) return imagePreview.value
  if (editingEquipment.value?.image) return resolveImageUrl(editingEquipment.value.image, '')
  return ''
})

async function loadEquipments(page = 1) {
  const { data } = await api.get('/admin/management/equipments', {
    params: { q: search.value, page },
  })
  equipments.value = data.equipments?.data || []
  categoryOptions.value = data.categoryOptions || {}
  meta.value = {
    current_page: data.equipments?.current_page || 1,
    last_page: data.equipments?.last_page || 1,
    from: data.equipments?.from || 0,
    to: data.equipments?.to || 0,
    total: data.equipments?.total || 0,
  }
}

function startEdit(equipment) {
  editingEquipment.value = equipment
  form.name = equipment.name
  form.category = equipment.category || 'cardio'
  imageFile.value = null
  imagePreview.value = ''
  errors.value = {}
}

function resetForm() {
  editingEquipment.value = null
  form.name = ''
  form.category = 'cardio'
  imageFile.value = null
  imagePreview.value = ''
  errors.value = {}
}

function onFileChange(event) {
  const file = event.target.files?.[0]
  if (!file) return
  imageFile.value = file
  imagePreview.value = URL.createObjectURL(file)
}

async function submitEquipment() {
  errors.value = {}
  try {
    const fd = new FormData()
    fd.append('name', form.name)
    fd.append('category', form.category)
    if (imageFile.value) fd.append('image', imageFile.value)

    if (editingEquipment.value) {
      fd.append('_method', 'PUT')
      const { data } = await api.post(`/admin/management/equipments/${editingEquipment.value.id}`, fd)
      notifySuccess(data.message)
      editingEquipment.value = data.equipment
    } else {
      const { data } = await api.post('/admin/management/equipments', fd)
      notifySuccess(data.message)
      resetForm()
    }
    await loadEquipments(meta.value.current_page)
  } catch (err) {
    if (err.response?.status === 422 && err.response.data?.errors) {
      errors.value = err.response.data.errors
    }
    handleApiError(err)
  }
}

async function deleteEquipment(id) {
  try {
    const { data } = await api.delete(`/admin/management/equipments/${id}`)
    notifySuccess(data.message)
    if (editingEquipment.value?.id === id) resetForm()
    await loadEquipments(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(() => loadEquipments(1))
</script>
