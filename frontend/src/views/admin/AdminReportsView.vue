<template>
  <div class="bg-black text-gray-300 min-h-screen overflow-x-hidden">
    <AdminSidebar />

    <main class="flex-1 p-6 pt-24 lg:p-10 lg:ml-64">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
        <div>
          <h2 class="text-2xl font-bold text-white tracking-tight">Platform Reports</h2>
          <p class="text-zinc-400 text-sm mt-1">
            Review user-submitted complaints regarding behavior, facilities, and content.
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
            Resolved: {{ counts.resolved || 0 }}
          </span>
          <span class="bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-zinc-400">
            Cancelled: {{ counts.cancelled || 0 }}
          </span>
        </div>
      </div>

      <form
        @submit.prevent="loadReports(1)"
        class="bg-[#111111] border border-zinc-800/80 rounded-2xl p-4 mb-6 flex flex-col md:flex-row gap-4"
      >
        <div class="relative flex-1">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <i class="fa-solid fa-magnifying-glass text-zinc-500"></i>
          </div>
          <input
            v-model="filters.q"
            type="text"
            placeholder="Search by ticket ID, reporter, cause, or text..."
            class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-xl pl-11 pr-4 py-3 focus:outline-none focus:border-[#ff5520] transition-colors"
          />
        </div>
        <div class="flex gap-3 flex-wrap">
          <select
            v-model="filters.cause"
            class="bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-[#ff5520] appearance-none cursor-pointer"
          >
            <option value="all">All Causes</option>
            <option v-for="cause in causes" :key="cause" :value="cause" class="capitalize">
              {{ cause }}
            </option>
          </select>
          <select
            v-model="filters.status"
            class="bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-[#ff5520] appearance-none cursor-pointer"
          >
            <option value="all">All Statuses</option>
            <option value="pending">Pending Review</option>
            <option value="resolved">Resolved</option>
            <option value="cancelled">User Cancelled</option>
          </select>
          <button
            type="submit"
            class="bg-[#ff5520] hover:bg-[#ff6a3d] text-black text-sm font-bold px-5 py-3 rounded-xl transition-colors"
          >
            Apply
          </button>
        </div>
      </form>

      <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto [scrollbar-width:thin]">
          <table class="w-full min-w-275 text-left border-collapse">
            <thead>
              <tr class="bg-[#1c1c1c] border-b border-zinc-800 text-zinc-500 text-[10px] uppercase tracking-wider">
                <th class="px-6 py-4 font-bold w-1/4">Ticket Info & Reporter</th>
                <th class="px-6 py-4 font-bold w-5/12">Cause & Description</th>
                <th class="px-6 py-4 font-bold w-1/6">Status</th>
                <th class="px-6 py-4 font-bold w-1/6">Proof</th>
                <th class="px-6 py-4 font-bold text-right w-1/12">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800/50 text-sm">
              <template v-if="reports.length">
                <tr
                  v-for="report in reports"
                  :key="report.id"
                  class="hover:bg-[#1c1c1c]/40 transition-colors group"
                  :class="{ 'opacity-75': reportStatus(report) === 'cancelled' }"
                >
                  <td class="px-6 py-5 align-top">
                    <div class="flex items-center gap-2 mb-2">
                      <span class="bg-zinc-800 border border-zinc-700 text-zinc-300 text-[10px] font-mono px-2 py-0.5 rounded">
                        #REP-{{ report.id }}
                      </span>
                      <span class="text-xs text-zinc-500">{{ formatShortDate(report.created_at) }}</span>
                    </div>
                    <div class="flex items-center gap-3 mt-3">
                      <img
                        :src="resolveAvatarUrl(report.reporter?.avatar)"
                        class="w-8 h-8 rounded-full border border-zinc-700 object-cover"
                        :alt="report.reporter?.name || 'Unknown user'"
                      />
                      <div>
                        <p class="text-white font-bold text-xs">{{ report.reporter?.name || 'Unknown user' }}</p>
                        <RouterLink
                          v-if="report.reporter"
                          :to="`/profile/${report.reporter_id}`"
                          class="text-[10px] text-zinc-500 hover:text-white underline"
                        >
                          View Profile
                        </RouterLink>
                      </div>
                    </div>
                  </td>

                  <td class="px-6 py-5 align-top">
                    <h4 class="text-white font-bold text-sm mb-1 capitalize">{{ report.cause || 'Unethical' }}</h4>
                    <p
                      class="text-zinc-400 text-xs leading-relaxed line-clamp-4 bg-[#1c1c1c] p-3 rounded-lg border border-zinc-800/50 whitespace-pre-line"
                    >
                      {{ report.description }}
                    </p>
                  </td>

                  <td class="px-6 py-5 align-top">
                    <div class="mb-3">
                      <span
                        :class="statusBadgeClass(reportStatus(report))"
                        class="text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wide flex items-center w-fit gap-1.5"
                      >
                        {{ statusLabel(reportStatus(report)) }}
                      </span>
                    </div>
                  </td>

                  <td class="px-6 py-5 align-top">
                    <a
                      v-if="report.proof"
                      :href="resolveImageUrl(report.proof, '')"
                      target="_blank"
                      class="flex items-center gap-2 text-xs font-medium text-zinc-400 hover:text-white transition-colors bg-[#1c1c1c] border border-zinc-800 px-3 py-1.5 rounded-lg w-fit"
                    >
                      <i class="fa-solid fa-file-arrow-down text-zinc-500"></i> {{ basename(report.proof) }}
                    </a>
                    <span v-else class="text-xs font-medium text-zinc-600 italic">No proof attached</span>
                  </td>

                  <td class="px-6 py-5 align-top text-right">
                    <div class="space-y-2 inline-flex flex-col items-end">
                      <button
                        v-if="!report.isCancelled && reportStatus(report) !== 'resolved'"
                        type="button"
                        @click="updateStatus(report.id, 'resolved')"
                        class="bg-green-500/15 hover:bg-green-500/25 border border-green-500/40 text-green-300 px-1 py-1.5 truncate text-xs rounded-lg transition-colors"
                      >
                        Mark Resolved
                      </button>

                      <button
                        v-if="!report.isCancelled && reportStatus(report) === 'resolved'"
                        type="button"
                        @click="updateStatus(report.id, 'pending')"
                        class="text-xs bg-[#FBBF24]/10 hover:bg-[#FBBF24]/20 border border-[#FBBF24]/30 text-[#FBBF24] px-3 py-1.5 rounded-lg transition-colors"
                      >
                        Reopen Case
                      </button>

                      <span class="text-[11px] text-zinc-500">{{ diffForHumans(report.updated_at) }}</span>
                    </div>
                  </td>
                </tr>
              </template>
              <tr v-else>
                <td class="px-6 py-10 text-center text-zinc-500 text-sm" colspan="5">
                  No reports found for the selected filters.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="p-4 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-between">
          <span class="text-xs text-zinc-500 font-medium">
            Showing {{ meta.from || 0 }} to {{ meta.to || 0 }} of {{ meta.total || 0 }} reports
          </span>
          <div class="flex items-center gap-2">
            <button
              type="button"
              :disabled="meta.current_page <= 1"
              @click="loadReports(meta.current_page - 1)"
              class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors flex items-center justify-center disabled:opacity-50"
            >
              <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>
            <button
              type="button"
              :disabled="meta.current_page >= meta.last_page"
              @click="loadReports(meta.current_page + 1)"
              class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors flex items-center justify-center disabled:opacity-50"
            >
              <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>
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
import { diffForHumans, formatShortDate, resolveAvatarUrl, resolveImageUrl } from '@/utils/formatters'

const { notifySuccess, handleApiError } = useNotifications()

const reports = ref([])
const causes = ref([])
const counts = ref({})
const meta = ref({ current_page: 1, last_page: 1, from: 0, to: 0, total: 0 })

const filters = reactive({
  q: '',
  cause: 'all',
  status: 'pending',
})

function reportStatus(report) {
  return report.isCancelled ? 'cancelled' : (report.status || 'pending')
}

function statusLabel(status) {
  if (status === 'resolved') return 'Resolved'
  if (status === 'cancelled') return 'Cancelled'
  return 'Needs Review'
}

function statusBadgeClass(status) {
  if (status === 'resolved') return 'bg-green-500/10 border border-green-500/30 text-green-400'
  if (status === 'cancelled') return 'bg-zinc-800 border border-zinc-700 text-zinc-400'
  return 'bg-[#FBBF24]/10 border border-[#FBBF24]/30 text-[#FBBF24]'
}

function basename(path) {
  return String(path || '').split('/').pop() || 'file'
}

async function loadReports(page = 1) {
  const { data } = await api.get('/admin/reports', {
    params: { ...filters, page },
  })
  reports.value = data.reports?.data || []
  causes.value = data.causes || []
  counts.value = data.counts || {}
  meta.value = {
    current_page: data.reports?.current_page || 1,
    last_page: data.reports?.last_page || 1,
    from: data.reports?.from || 0,
    to: data.reports?.to || 0,
    total: data.reports?.total || 0,
  }
}

async function updateStatus(reportId, status) {
  try {
    const { data } = await api.patch(`/admin/reports/${reportId}/status`, { status })
    notifySuccess(data.message)
    await loadReports(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(() => loadReports(1))
</script>
