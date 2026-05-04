<template>
  <div
    v-if="open"
    id="review-report-modal"
    @click.self="$emit('close')"
    class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm px-4 py-6 overflow-y-auto"
  >
    <div class="max-w-lg mx-auto bg-[#1b1c1f] border border-zinc-800 rounded-xl p-5 sm:p-6 mt-10">
      <div class="flex items-center justify-between border-b border-zinc-800 pb-3 mb-5">
        <div>
          <h3 class="text-white text-lg font-bold">Report Review</h3>
          <p class="text-zinc-500 text-xs mt-1">Flag a review for admin moderation.</p>
        </div>
        <button
          type="button"
          @click="$emit('close')"
          class="w-8 h-8 rounded-full border border-zinc-700 text-zinc-400 hover:text-white flex items-center justify-center"
        >
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form @submit.prevent="submitReport" class="space-y-4">
        <div>
          <label for="report-reason" class="block text-xs font-bold text-zinc-400 uppercase mb-2">Reason</label>
          <select
            id="report-reason"
            v-model="reason"
            class="w-full bg-[#111214] border border-zinc-700 rounded-md px-3 py-2 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
          >
            <option value="Abusive Language">Abusive Language</option>
            <option value="Spam / Promotional">Spam / Promotional</option>
            <option value="False Information">False Information</option>
            <option value="other">Other</option>
          </select>
        </div>

        <div>
          <label for="report-note" class="block text-xs font-bold text-zinc-400 uppercase mb-2">Additional Notes</label>
          <textarea
            id="report-note"
            v-model="note"
            rows="4"
            class="w-full bg-[#111214] border border-zinc-700 rounded-md px-3 py-2 text-white text-sm focus:outline-none focus:border-[#FBBF24] resize-none"
            placeholder="Describe why this review should be reviewed by admins."
          ></textarea>
        </div>

        <div>
          <label for="report-proof" class="block text-xs font-bold text-zinc-400 uppercase mb-2">Proof Attachment</label>
          <label
            class="flex flex-col items-center justify-center gap-2 border border-zinc-700 bg-[#111214] px-4 py-5 text-center cursor-pointer hover:border-[#FBBF24] transition-colors rounded-md"
          >
            <i class="fa-solid fa-paperclip text-[#FBBF24]"></i>
            <span class="text-sm text-zinc-300 font-medium">Upload proof image or file</span>
            <span class="text-[11px] text-zinc-500">PNG, JPG, PDF up to 5MB</span>
            <input id="report-proof" type="file" class="hidden" accept="image/*,.pdf" @change="onFileChange" />
          </label>
          <p class="mt-2 text-xs text-zinc-500">{{ selectedFile ? selectedFile.name : 'No file selected.' }}</p>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
          <button
            type="button"
            @click="$emit('close')"
            class="border border-zinc-700 text-zinc-300 text-sm font-bold py-2.5 px-4 rounded-md"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="submitting"
            class="bg-[#ff5520] hover:bg-[#ff6f42] text-white text-sm font-bold py-2.5 px-5 rounded-md transition-colors disabled:opacity-50"
          >
            {{ submitting ? 'Submitting...' : 'Submit Report' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'

const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  opinionId: {
    type: [Number, String, null],
    default: null,
  },
})

const emit = defineEmits(['close', 'submitted'])
const { notifySuccess, handleApiError } = useNotifications()

const reason = ref('Abusive Language')
const note = ref('')
const selectedFile = ref(null)
const submitting = ref(false)

watch(
  () => props.open,
  (isOpen) => {
    if (isOpen) {
      reason.value = 'Abusive Language'
      note.value = ''
      selectedFile.value = null
    }
  }
)

function onFileChange(event) {
  selectedFile.value = event.target.files?.[0] || null
}

async function submitReport() {
  submitting.value = true
  try {
    const formData = new FormData()
    if (props.opinionId) {
      formData.append('opinion_id', String(props.opinionId))
    }
    formData.append('reason', reason.value)
    formData.append('note', note.value)
    if (selectedFile.value) {
      formData.append('proof', selectedFile.value)
    }

    const { data } = await api.post('/reports', formData)
    notifySuccess(data.message || 'Report submitted successfully.')
    emit('submitted', data.report)
    emit('close')
  } catch (err) {
    handleApiError(err, 'Report rejected. Please complete all required fields and attach proof.')
  } finally {
    submitting.value = false
  }
}
</script>
