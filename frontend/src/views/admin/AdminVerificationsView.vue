<template>
  <div class="bg-black text-gray-300 min-h-screen overflow-x-hidden">
    <AdminSidebar />

    <main class="flex-1 p-6 pt-24 lg:p-10 lg:ml-64">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
        <div>
          <h2 class="text-2xl font-bold text-white tracking-tight">Coach Verifications</h2>
          <p class="text-zinc-400 text-sm mt-1">
            Review identity and certification documents submitted by coaches.
          </p>
        </div>
        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 text-xs">
          <span class="bg-[#1c1c1c] border border-zinc-700 rounded-lg px-3 py-2 text-zinc-300">
            Total: {{ counts.total || 0 }}
          </span>
          <span class="bg-[#FBBF24]/10 border border-[#FBBF24]/30 rounded-lg px-3 py-2 text-[#FBBF24]">
            Pending: {{ counts.pending || 0 }}
          </span>
          <span class="bg-green-500/10 border border-green-500/30 rounded-lg px-3 py-2 text-green-400">
            Approved: {{ counts.approved || 0 }}
          </span>
          <span class="bg-red-500/10 border border-red-500/30 rounded-lg px-3 py-2 text-red-300">
            Rejected: {{ counts.rejected || 0 }}
          </span>
        </div>
      </div>

      <form
        @submit.prevent="loadVerifications(1)"
        class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-4 mb-6 flex flex-col md:flex-row gap-4"
      >
        <div class="relative flex-1">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <i class="fa-solid fa-magnifying-glass text-zinc-500"></i>
          </div>
          <input
            v-model="filters.q"
            type="text"
            placeholder="Search by request ID, coach ID, name, or reason..."
            class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-[#FBBF24] transition-colors"
          />
        </div>
        <div class="flex gap-3 flex-wrap">
          <select
            v-model="filters.status"
            class="bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-[#FBBF24] appearance-none cursor-pointer"
          >
            <option value="pending">Status: Pending</option>
            <option value="approved">Status: Approved</option>
            <option value="rejected">Status: Rejected</option>
            <option value="all">All Applications</option>
          </select>
          <button
            type="submit"
            class="bg-[#FBBF24] hover:bg-[#f6cd4f] text-black text-sm font-bold px-5 py-3 rounded-xl transition-colors"
          >
            Apply
          </button>
        </div>
      </form>

      <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto [scrollbar-width:thin]">
          <table class="w-full min-w-300 text-left border-collapse">
            <thead>
              <tr class="bg-[#1c1c1c] border-b border-zinc-800 text-zinc-500 text-[10px] uppercase tracking-wider">
                <th class="px-6 py-4 font-bold w-1/5">Applicant</th>
                <th class="px-6 py-4 font-bold w-1/6">Submitted Document</th>
                <th class="px-6 py-4 font-bold w-1/4">Description</th>
                <th class="px-6 py-4 font-bold w-1/6">Timeline</th>
                <th class="px-6 py-4 font-bold w-1/6">Status & Feedback</th>
                <th class="px-6 py-4 font-bold text-right w-1/6">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800/50 text-sm">
              <template v-if="verifications.length">
                <tr v-for="v in verifications" :key="v.id" class="hover:bg-[#1c1c1c]/40 transition-colors group">
                  <td class="px-6 py-5 align-top">
                    <div class="flex items-center gap-3">
                      <img
                        :src="resolveAvatarUrl(v.coach?.user?.avatar)"
                        class="w-10 h-10 rounded-full border border-zinc-700 object-cover"
                        :alt="v.coach?.user?.name || 'Unknown coach'"
                      />
                      <div>
                        <p class="text-white font-bold text-sm">{{ v.coach?.user?.name || 'Unknown coach' }}</p>
                        <p class="text-zinc-500 text-xs font-mono mt-0.5">Coach ID: {{ v.coach_id }}</p>
                        <p class="text-zinc-600 text-[11px] mt-0.5">Request #VER-{{ v.id }}</p>
                        <RouterLink
                          v-if="v.coach?.user"
                          :to="`/profile/${v.coach.user.id}`"
                          class="text-[10px] text-zinc-500 hover:text-white underline"
                        >
                          View Profile
                        </RouterLink>
                      </div>
                    </div>
                  </td>

                  <td class="px-6 py-5 align-top">
                    <a
                      v-if="v.proof_document"
                      :href="resolveImageUrl(v.proof_document, '')"
                      target="_blank"
                      class="inline-flex items-center gap-2 bg-[#1c1c1c] border border-zinc-700 hover:border-[#FBBF24] hover:text-[#FBBF24] text-zinc-300 text-xs font-medium px-3 py-2 rounded-lg transition-colors w-fit"
                    >
                      <i class="fa-solid fa-file-arrow-down text-zinc-500"></i>
                      {{ basename(v.proof_document) }}
                    </a>
                    <span v-else class="text-xs text-zinc-600 italic">No document</span>
                  </td>

                  <td class="px-6 py-5 align-top">
                    <p
                      class="text-zinc-300 text-xs leading-relaxed bg-[#1c1c1c] p-3 rounded-lg border border-zinc-800/50 whitespace-pre-line"
                    >
                      {{ v.document_description }}
                    </p>
                  </td>

                  <td class="px-6 py-5 align-top">
                    <div class="flex flex-col gap-1 text-xs">
                      <span class="text-zinc-300">
                        <span class="text-zinc-500">Requested:</span> {{ formatShortDate(v.requested_at) }}
                      </span>
                      <span class="text-zinc-500">
                        <span class="text-zinc-600">Reviewed:</span> {{ formatShortDate(v.reviewed_at) }}
                      </span>
                    </div>
                  </td>

                  <td class="px-6 py-5 align-top">
                    <div class="space-y-2">
                      <span
                        :class="statusBadgeClass(v.status)"
                        class="text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wide inline-flex items-center w-fit gap-1.5"
                      >
                        {{ v.status }}
                      </span>
                      <p
                        v-if="v.status === 'rejected' && v.rejection_cause"
                        class="text-xs text-zinc-400 bg-[#1c1c1c] p-2 rounded border border-zinc-800/50 whitespace-pre-line"
                      >
                        <span class="font-bold text-zinc-300">Reason:</span> {{ v.rejection_cause }}
                      </p>
                    </div>
                  </td>

                  <td class="px-6 py-5 align-top text-right">
                    <div class="space-y-2 inline-flex flex-col items-end">
                      <button
                        v-if="v.status !== 'approved'"
                        type="button"
                        @click="updateStatus(v.id, 'approved')"
                        class="text-xs bg-green-500/15 hover:bg-green-500/25 border border-green-500/40 text-green-300 px-3 py-1.5 rounded-lg transition-colors"
                      >
                        Approve
                      </button>

                      <button
                        v-if="v.status !== 'rejected'"
                        type="button"
                        @click="openRejectModal(v)"
                        class="text-xs bg-[#ff5520]/10 hover:bg-[#ff5520]/20 border border-[#ff5520]/30 text-[#ff5520] px-3 py-1.5 rounded-lg transition-colors"
                      >
                        Reject
                      </button>

                      <button
                        v-if="v.status !== 'pending'"
                        type="button"
                        @click="updateStatus(v.id, 'pending')"
                        class="text-xs bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 text-zinc-300 px-3 py-1.5 rounded-lg transition-colors"
                      >
                        Mark Pending
                      </button>
                    </div>
                  </td>
                </tr>
              </template>
              <tr v-else>
                <td class="px-6 py-10 text-center text-zinc-500 text-sm" colspan="6">
                  No verification requests found for the selected filters.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="p-4 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-between">
          <span class="text-xs text-zinc-500 font-medium">
            Showing {{ meta.from || 0 }} to {{ meta.to || 0 }} of {{ meta.total || 0 }} requests
          </span>
          <div class="flex items-center gap-2">
            <button
              type="button"
              :disabled="meta.current_page <= 1"
              @click="loadVerifications(meta.current_page - 1)"
              class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors flex items-center justify-center disabled:opacity-50"
            >
              <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>
            <button
              type="button"
              :disabled="meta.current_page >= meta.last_page"
              @click="loadVerifications(meta.current_page + 1)"
              class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors flex items-center justify-center disabled:opacity-50"
            >
              <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>
          </div>
        </div>
      </div>
    </main>

    <!-- Reject Verification Modal -->
    <div
      v-if="rejectTarget"
      class="fixed inset-0 z-50 p-4 sm:p-6 flex items-center justify-center"
      role="dialog"
      aria-modal="true"
    >
      <div class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" @click="rejectTarget = null"></div>

      <div
        class="relative w-full max-w-md mx-auto bg-[#111111] border border-zinc-800/80 rounded-sm shadow-2xl overflow-hidden"
      >
        <div class="px-6 py-5 border-b border-zinc-800/80 flex items-center justify-between">
          <h3 class="text-lg font-bold text-white flex items-center gap-2">Reject Verification Request</h3>
          <button
            type="button"
            @click="rejectTarget = null"
            class="text-zinc-500 hover:text-white transition-colors outline-none cursor-pointer"
          >
            <i class="fa-solid fa-xmark text-lg"></i>
          </button>
        </div>

        <form @submit.prevent="confirmReject">
          <div class="px-6 py-6 space-y-6">
            <p class="text-sm text-zinc-400">
              You are about to reject this coach verification request. Please provide a clear reason that will help
              the coach resubmit correctly.
            </p>

            <div class="bg-[#1c1c1c] border border-zinc-700/80 rounded-xl p-4 flex items-center gap-4">
              <img
                :src="resolveAvatarUrl(rejectTarget.coach?.user?.avatar)"
                alt="Coach Avatar"
                class="w-12 h-12 rounded-full border border-zinc-600 shrink-0 object-cover"
              />
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-1">
                  <h4 class="text-white font-bold text-base truncate pr-2">
                    {{ rejectTarget.coach?.user?.name || 'Unknown coach' }}
                  </h4>
                  <span class="text-zinc-500 text-xs font-mono shrink-0">
                    Coach ID: {{ rejectTarget.coach_id }}
                  </span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-xs text-zinc-500">Request:</span>
                  <span
                    class="bg-zinc-800 text-zinc-300 border border-zinc-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider"
                  >
                    #VER-{{ rejectTarget.id }}
                  </span>
                </div>
              </div>
            </div>

            <div>
              <label for="rejection_cause" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                Rejection Cause <span class="text-[#ff5520]">*</span>
              </label>
              <textarea
                id="rejection_cause"
                v-model="rejectionCause"
                rows="3"
                required
                placeholder="e.g., Document is unreadable, expired, or missing identity details..."
                class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-[#ff5520] resize-none"
              ></textarea>
            </div>

            <div class="bg-[#ff5520]/10 border border-[#ff5520]/30 rounded-sm p-4 flex gap-3">
              <i class="fa-solid fa-triangle-exclamation text-[#ff5520] mt-0.5"></i>
              <p class="text-xs text-[#ff5520] leading-relaxed">
                <span class="font-bold">Notice:</span> This reason will be visible to the coach and used as guidance
                for their next submission.
              </p>
            </div>
          </div>

          <div class="px-6 py-5 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-end gap-3">
            <button
              type="button"
              @click="rejectTarget = null"
              class="bg-transparent hover:bg-zinc-800 text-zinc-300 text-sm font-bold py-2.5 px-5 rounded-xl transition-colors"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="bg-yellow-500 text-black text-sm font-bold py-2.5 px-6 rounded-xl transition-colors flex items-center gap-2"
            >
              <i class="fa-solid fa-ban"></i> Confirm Rejection
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import AdminSidebar from '@/components/AdminSidebar.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'
import { formatShortDate, resolveAvatarUrl, resolveImageUrl } from '@/utils/formatters'

const { notifySuccess, handleApiError } = useNotifications()

const verifications = ref([])
const counts = ref({})
const meta = ref({ current_page: 1, last_page: 1, from: 0, to: 0, total: 0 })

const filters = reactive({
  q: '',
  status: 'pending',
})

const rejectTarget = ref(null)
const rejectionCause = ref('')

function statusBadgeClass(status) {
  if (status === 'approved') return 'bg-green-500/10 border border-green-500/30 text-green-400'
  if (status === 'rejected') return 'bg-red-500/10 border border-red-500/30 text-red-300'
  return 'bg-[#FBBF24]/10 border border-[#FBBF24]/30 text-[#FBBF24]'
}

function basename(path) {
  const clean = String(path || '').split('?')[0]
  return clean.split('/').pop() || 'document'
}

async function loadVerifications(page = 1) {
  const { data } = await api.get('/admin/verifications', {
    params: { ...filters, page },
  })
  verifications.value = data.verifications?.data || []
  counts.value = data.counts || {}
  meta.value = {
    current_page: data.verifications?.current_page || 1,
    last_page: data.verifications?.last_page || 1,
    from: data.verifications?.from || 0,
    to: data.verifications?.to || 0,
    total: data.verifications?.total || 0,
  }
}

function openRejectModal(v) {
  rejectTarget.value = v
  rejectionCause.value = ''
}

async function updateStatus(id, status, cause = '') {
  try {
    const { data } = await api.patch(`/admin/verifications/${id}/status`, {
      status,
      ...(cause ? { rejection_cause: cause } : {}),
    })
    notifySuccess(data.message)
    rejectTarget.value = null
    await loadVerifications(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

async function confirmReject() {
  if (!rejectTarget.value) return
  await updateStatus(rejectTarget.value.id, 'rejected', rejectionCause.value)
}

onMounted(() => loadVerifications(1))
</script>
