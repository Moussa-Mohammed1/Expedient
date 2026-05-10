<template>
  <div class="bg-[#18181b] text-gray-300 min-h-screen">
    <CoachNavbar />

    <div class="w-full min-h-screen px-4 sm:px-6 lg:px-10 py-10 lg:py-16">
      <form
        @submit.prevent="submitCreate"
        class="w-full min-h-screen bg-[#222222] border border-zinc-800 rounded-md p-6 sm:p-8"
      >
        <div
          v-if="hasErrors"
          class="mb-6 rounded-md border border-red-500/40 bg-red-500/10 p-4 text-sm text-red-200"
        >
          <p class="font-semibold">Please fix the form errors and try again.</p>
        </div>

        <div class="space-y-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label for="name" class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
                Salle Name <span class="text-[#ff5520]">*</span>
              </label>
              <input
                id="name"
                v-model="form.name"
                type="text"
                required
                placeholder="e.g., Iron Impact Dojo"
                class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24]"
              />
            </div>

            <div>
              <label for="city" class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
                City <span class="text-[#ff5520]">*</span>
              </label>
              <input
                id="city"
                v-model="form.city"
                type="text"
                required
                placeholder="e.g., Safi"
                class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24]"
              />
            </div>
          </div>

          <div>
            <label for="tagline" class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
              Tagline <span class="text-zinc-600 font-normal normal-case ml-1">(Optional)</span>
            </label>
            <input
              id="tagline"
              v-model="form.tagline"
              type="text"
              placeholder="A short, catchy phrase for your space"
              class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24]"
            />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label for="sport_id" class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
                Primary Sport <span class="text-[#ff5520]">*</span>
              </label>
              <select
                id="sport_id"
                v-model="form.sport_id"
                required
                class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24] appearance-none"
              >
                <option value="" disabled>Select primary focus...</option>
                <option v-for="sport in sports" :key="sport.id" :value="sport.id">
                  {{ sport.title }}
                </option>
              </select>
            </div>

            <div>
              <label for="sessionType" class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
                Session Type <span class="text-zinc-600 font-normal normal-case ml-1">(Optional)</span>
              </label>
              <select
                id="sessionType"
                v-model="form.sessionType"
                class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24] appearance-none"
              >
                <option value="">Select session type...</option>
                <option value="Mixed">Mixed</option>
                <option value="Women Only">Women Only</option>
                <option value="Men Only">Men Only</option>
              </select>
            </div>
          </div>

          <div>
            <label for="existenceYears" class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
              Years of Existence <span class="text-zinc-600 font-normal normal-case ml-1">(Optional)</span>
            </label>
            <input
              id="existenceYears"
              v-model="form.existenceYears"
              type="number"
              min="0"
              placeholder="e.g., 5"
              class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24]"
            />
          </div>

          <div>
            <label for="description" class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
              Description <span class="text-zinc-600 font-normal normal-case ml-1">(Optional)</span>
            </label>
            <textarea
              id="description"
              v-model="form.description"
              rows="4"
              placeholder="Describe the atmosphere, equipment, and community..."
              class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24] resize-none"
            ></textarea>
          </div>
        </div>

        <div class="mt-8 pt-6 border-t border-zinc-800 flex flex-col sm:flex-row items-center justify-end gap-4">
          <RouterLink
            to="/coach/salles"
            class="w-full sm:w-auto text-center bg-transparent border border-zinc-700 text-zinc-300 text-sm font-bold py-3 px-6 rounded-full"
          >
            Cancel
          </RouterLink>
          <button
            type="submit"
            :disabled="submitting"
            class="w-full sm:w-auto bg-[#d1fa48] text-black text-sm font-bold py-3 px-8 rounded-full flex items-center justify-center gap-2 disabled:opacity-50"
          >
            <i class="fa-solid fa-check"></i> {{ submitting ? 'Creating...' : 'Create Space' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import CoachNavbar from '@/components/CoachNavbar.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'

const router = useRouter()
const { notifySuccess, handleApiError } = useNotifications()

const coachId = ref(null)
const sports = ref([])
const submitting = ref(false)
const errors = ref({})

const form = reactive({
  name: '',
  city: '',
  tagline: '',
  sport_id: '',
  sessionType: '',
  existenceYears: '',
  description: '',
})

const hasErrors = computed(() => Object.keys(errors.value).length > 0)

onMounted(async () => {
  const { data } = await api.get('/coach/salles/create')
  coachId.value = data.coach?.id || null
  sports.value = data.sports || []
})

async function submitCreate() {
  submitting.value = true
  errors.value = {}
  try {
    const payload = {
      ...form,
      coach_id: coachId.value,
      existenceYears: form.existenceYears === '' ? null : Number(form.existenceYears),
    }
    const { data } = await api.post('/coach/salles', payload)
    notifySuccess(data.message || 'Salle created successfully.')
    router.push('/coach/salles')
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
