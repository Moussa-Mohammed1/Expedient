<template>
  <div ref="containerRef" class="relative z-50 text-left coach-badge-container">
    <button
      title="Badge"
      type="button"
      @click="dropdownOpen = !dropdownOpen"
      class="text-white text-sm font-medium flex justify-center items-center rounded-sm p-2 mr-2 bg-[#2f2e2e] cursor-pointer transition focus:outline-none"
    >
      <i class="fa-solid fa-id-card text-yellow-500 text-xl"></i>
    </button>

    <div
      v-show="dropdownOpen"
      class="absolute -left-50 z-50 w-64 mt-2 p-4 bg-[#322e2e] border border-black rounded-lg shadow-lg"
    >
      <div v-if="!verification" class="text-sm">
        <p class="mb-3 text-white">You are not verified yet.</p>
        <button
          type="button"
          @click="openModal"
          class="cursor-pointer font-semibold px-4 py-2 text-black bg-yellow-500 rounded-md hover:bg-yellow-700 transition-colors"
        >
          Request Verification Badge
        </button>
      </div>

      <div v-else-if="verification.status === 'pending'" class="text-sm">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-700 text-white mb-2">
          Pending
        </span>
        <p class="text-white">
          Your verification request is currently under review by
          <span class="text-yellow-500">Expedient</span> admins.
        </p>
        <p class="mt-2 text-xs text-gray-400">
          Requested at: {{ formatShortDate(verification.requested_at) }}
        </p>
      </div>

      <div v-else-if="verification.status === 'rejected'" class="text-sm">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 mb-2">
          Rejected
        </span>
        <p class="text-gray-300 mt-1">
          <strong>Cause:</strong> {{ verification.rejection_cause || 'No reason provided.' }}
        </p>

        <div class="mt-4">
          <button
            type="button"
            @click="openModal"
            class="px-4 py-2 text-white bg-green-600 rounded-md hover:bg-green-700 transition-colors"
          >
            Request Verification Again
          </button>
        </div>
      </div>

      <div v-else-if="verification.status === 'approved'" class="text-sm text-center">
        <div class="flex justify-center mb-2">
          <svg class="w-8 h-8 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
            <path
              fill-rule="evenodd"
              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
              clip-rule="evenodd"
            />
          </svg>
        </div>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mb-2">
          Approved
        </span>
        <p class="text-gray-200 font-semibold text-base mt-1">You have a verification badge!</p>
        <p class="mt-2 text-xs text-gray-400">
          Verified on: {{ formatShortDate(verification.reviewed_at) }}
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="modalOpen"
    @click.self="closeModal"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm"
  >
    <div class="w-full max-w-md p-6 mx-4 bg-[#1c1c1c] border border-gray-800 shadow-2xl">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-white">Request Verification</h3>
        <button
          type="button"
          @click="closeModal"
          class="text-gray-400 hover:text-white cursor-pointer text-lg transition-colors"
        >
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <p class="text-sm text-gray-400 mb-6">
        Upload your professional certifications or identity documents to earn your coach verification badge.
      </p>
      <form @submit.prevent="submitVerification" class="space-y-5">
        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Proof Document (PDF, PNG, JPG)</label>
          <div class="relative group">
            <input
              type="file"
              accept=".pdf,image/png,image/jpeg"
              required
              @change="onFileChange"
              class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#111111] file:text-yellow-500 hover:file:bg-gray-800 cursor-pointer border border-gray-700 rounded-md bg-[#111111] focus:outline-none focus:ring-1 focus:ring-yellow-500"
            />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Brief Description</label>
          <textarea
            v-model="description"
            rows="3"
            required
            placeholder="e.g., Certification of a Master of Taekwondo"
            class="w-full px-4 py-2 text-white bg-[#111111] border border-gray-700 rounded-md focus:ring-1 focus:ring-yellow-500 focus:outline-none placeholder:text-gray-600"
          ></textarea>
        </div>

        <div class="flex gap-3 pt-2">
          <button
            type="button"
            @click="closeModal"
            class="flex-1 px-4 py-2 cursor-pointer font-semibold text-gray-300 bg-gray-800 rounded-md hover:bg-gray-700 transition-colors"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="submitting"
            class="flex-1 px-4 py-2 cursor-pointer font-semibold text-black bg-yellow-500 rounded-md hover:bg-yellow-600 transition-colors disabled:opacity-50"
          >
            {{ submitting ? 'Submitting...' : 'Submit Request' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { formatShortDate } from '@/utils/formatters'

const props = defineProps({
  coach: {
    type: Object,
    required: true,
  },
})

const { fetchMe } = useAuth()
const { notifySuccess, handleApiError } = useNotifications()

const containerRef = ref(null)
const dropdownOpen = ref(false)
const modalOpen = ref(false)
const submitting = ref(false)
const description = ref('')
const proofFile = ref(null)

const verification = computed(() => props.coach?.latest_verification || props.coach?.latestVerification || null)

function handleOutsideClick(event) {
  if (containerRef.value && !containerRef.value.contains(event.target)) {
    dropdownOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener('click', handleOutsideClick)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleOutsideClick)
  document.body.style.overflow = 'auto'
})

function openModal() {
  dropdownOpen.value = false
  modalOpen.value = true
  document.body.style.overflow = 'hidden'
}

function closeModal() {
  modalOpen.value = false
  document.body.style.overflow = 'auto'
}

function onFileChange(event) {
  proofFile.value = event.target.files?.[0] || null
}

async function submitVerification() {
  if (!proofFile.value) return
  submitting.value = true
  try {
    const formData = new FormData()
    formData.append('proof_document', proofFile.value)
    formData.append('description', description.value)

    const { data } = await api.post('/coach-verifications', formData)
    notifySuccess(data.message || 'Verification request submitted successfully.')
    description.value = ''
    proofFile.value = null
    closeModal()
    await fetchMe(true)
  } catch (err) {
    handleApiError(err, 'Failed to submit verification request.')
  } finally {
    submitting.value = false
  }
}
</script>
