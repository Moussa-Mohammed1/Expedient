<template>
  <div>
    <CoachNavbar />

    <section class="max-w-5xl mx-auto px-4 py-8">
      <div class="bg-[#222222] border border-zinc-800 rounded-md p-6 sm:p-8">
        <div class="mb-6 border-b border-zinc-800/50 pb-4">
          <h2 class="text-lg font-bold text-white tracking-tight">Manage Specialities</h2>
          <p class="text-xs text-zinc-500 mt-1">
            Update your expertise and keep your coaching profile current.
          </p>
        </div>

        <div class="space-y-4 mb-8">
          <template v-if="assignedSpecialities.length">
            <div
              v-for="speciality in assignedSpecialities"
              :key="speciality.id"
              class="bg-[#1c1c1c] border border-zinc-700 rounded-md p-4"
            >
              <div class="flex items-center justify-between gap-4 mb-4">
                <div>
                  <p class="text-sm text-zinc-400">Speciality</p>
                  <h3 class="text-base font-bold text-white">{{ speciality.title }}</h3>
                </div>

                <button
                  type="button"
                  @click="removeSpeciality(speciality.id)"
                  class="bg-[#222222] border border-zinc-700 text-[#ff5520] w-9 h-9 rounded-full flex items-center justify-center shrink-0"
                  title="Remove speciality"
                >
                  <i class="fa-solid fa-trash text-xs"></i>
                </button>
              </div>

              <form
                @submit.prevent="updateSpeciality(speciality)"
                class="flex flex-col sm:flex-row sm:items-end gap-4"
              >
                <div class="w-full sm:flex-1">
                  <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1.5">Level</label>
                  <select
                    v-model="speciality.pivot.level"
                    class="w-full bg-[#222222] border border-zinc-700 rounded-md px-3 py-2 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                  >
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                  </select>
                </div>

                <div class="w-full sm:w-36">
                  <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1.5">Years Exp.</label>
                  <input
                    v-model.number="speciality.pivot.experienceYears"
                    type="number"
                    min="0"
                    max="80"
                    class="w-full bg-[#222222] border border-zinc-700 rounded-md px-3 py-2 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                  />
                </div>

                <div class="w-full sm:w-auto">
                  <button
                    type="submit"
                    class="w-full sm:w-auto bg-zinc-700 text-white text-xs font-bold px-4 py-2.5 rounded-full shrink-0"
                  >
                    Update
                  </button>
                </div>
              </form>
            </div>
          </template>

          <div v-else class="bg-[#1c1c1c] border border-zinc-700 rounded-md p-6 text-center">
            <p class="text-sm text-zinc-400">No specialities added yet.</p>
          </div>
        </div>

        <div class="border-t border-zinc-800/50 pt-6">
          <h3 class="text-sm font-bold text-white mb-4">Add Existing Speciality</h3>
          <form @submit.prevent="addSpeciality" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
              <div>
                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1.5">Speciality</label>
                <select
                  v-model="newForm.speciality_id"
                  class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                >
                  <option value="">Select admin-defined speciality</option>
                  <option v-for="available in allSpecialities" :key="available.id" :value="available.id">
                    {{ available.title }}
                  </option>
                </select>
              </div>

              <div>
                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1.5">Level</label>
                <select
                  v-model="newForm.level"
                  class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                >
                  <option value="beginner">Beginner</option>
                  <option value="intermediate">Intermediate</option>
                  <option value="advanced">Advanced</option>
                </select>
              </div>

              <div>
                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1.5">Years Exp.</label>
                <input
                  v-model.number="newForm.experienceYears"
                  type="number"
                  min="0"
                  max="80"
                  class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                />
              </div>

              <div>
                <button
                  type="submit"
                  :disabled="!allSpecialities.length"
                  class="w-full sm:w-auto bg-[#d1fa48] text-black text-sm font-bold py-2.5 px-6 rounded-full shrink-0 flex items-center justify-center gap-2 disabled:opacity-50"
                >
                  <i class="fa-solid fa-plus"></i> Add
                </button>
              </div>
            </div>

            <p v-if="!allSpecialities.length" class="text-xs text-zinc-500">
              All available specialities are already assigned. Ask an admin to create new ones.
            </p>

            <div
              v-if="allErrors.length"
              class="rounded-md border border-red-400/40 bg-red-900/20 p-3 text-sm text-red-200"
            >
              <ul class="list-disc list-inside space-y-1">
                <li v-for="(err, idx) in allErrors" :key="idx">{{ err }}</li>
              </ul>
            </div>
          </form>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import CoachNavbar from '@/components/CoachNavbar.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'

const { notifySuccess, handleApiError } = useNotifications()

const assignedSpecialities = ref([])
const allSpecialities = ref([])
const errors = ref({})

const newForm = reactive({
  speciality_id: '',
  level: 'beginner',
  experienceYears: 1,
})

const allErrors = computed(() => Object.values(errors.value).flat())

async function loadSpecialities() {
  const { data } = await api.get('/coach/specialities')
  assignedSpecialities.value = data.coach?.specialities || []
  allSpecialities.value = data.allSpecialities || []
}

async function addSpeciality() {
  errors.value = {}
  try {
    const { data } = await api.post('/coach/specialities', newForm)
    notifySuccess(data.message || 'Speciality added successfully.')
    newForm.speciality_id = ''
    newForm.level = 'beginner'
    newForm.experienceYears = 1
    await loadSpecialities()
  } catch (err) {
    if (err.response?.status === 422 && err.response.data?.errors) {
      errors.value = err.response.data.errors
    }
    handleApiError(err)
  }
}

async function updateSpeciality(speciality) {
  try {
    const { data } = await api.put(`/coach/specialities/${speciality.id}`, {
      level: speciality.pivot.level,
      experienceYears: speciality.pivot.experienceYears,
    })
    notifySuccess(data.message || 'Speciality updated successfully.')
    await loadSpecialities()
  } catch (err) {
    handleApiError(err)
  }
}

async function removeSpeciality(id) {
  try {
    const { data } = await api.delete(`/coach/specialities/${id}`)
    notifySuccess(data.message || 'Speciality removed successfully.')
    await loadSpecialities()
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(loadSpecialities)
</script>
