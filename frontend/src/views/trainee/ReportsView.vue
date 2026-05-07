<template>
  <div class="bg-black text-gray-300 font-sans antialiased min-h-screen">
    <AppHeader />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
      <div class="mb-10 border-b border-zinc-800 pb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <h1 class="text-3xl font-bold text-white tracking-tight mb-2">My Reports</h1>
          <p class="text-zinc-400 text-sm">
            Track the status of the issues, profiles, or facilities you have reported to the Expedient admin team.
          </p>
        </div>
        <button
          type="button"
          @click="reportModalOpen = true"
          class="inline-flex items-center justify-center gap-2 rounded-full border border-[#ff5520]/40 bg-[#ff5520]/10 px-4 py-2 text-sm font-semibold text-[#ff7a00] hover:bg-[#ff5520]/20 hover:border-[#ff5520]/60 transition-colors"
        >
          <i class="fa-solid fa-flag"></i>
          Add New Report
        </button>
      </div>

      <div class="space-y-6">
        <template v-if="reports.length">
          <div
            v-for="report in reports"
            :key="report.id"
            class="bg-[#111111] border border-zinc-800/80 rounded-xl p-5 sm:p-6 transition-colors hover:border-zinc-700"
          >
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-4">
              <div>
                <div class="flex items-center gap-3 mb-1">
                  <span class="text-xs text-zinc-500 font-medium">
                    Submitted {{ formatLongDate(report.created_at) }}
                  </span>
                  <span class="text-xs text-zinc-600">Age: {{ diffForHumans(report.created_at) }}</span>
                </div>
                <h3 class="text-lg font-bold text-white mt-2 capitalize">{{ report.cause }} Report</h3>
              </div>
            </div>

            <div class="mb-6">
              <p
                class="text-zinc-300 text-sm leading-relaxed bg-[#1c1c1c] p-4 rounded-lg border border-zinc-800/50 whitespace-pre-line"
              >
                {{ report.description }}
              </p>
            </div>

            <div
              class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-4 border-t border-zinc-800/50"
            >
              <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-zinc-500 uppercase tracking-wide">Evidence:</span>
                <a
                  :href="resolveImageUrl(report.proof, '')"
                  :download="basename(report.proof)"
                  class="flex items-center gap-2 bg-[#1c1c1c] hover:bg-zinc-800 border border-zinc-700 text-zinc-300 text-xs font-medium px-3 py-1.5 rounded-lg transition-colors"
                >
                  <i class="fa-solid fa-file-arrow-down text-zinc-500"></i> {{ basename(report.proof) }}
                </a>
              </div>

              <span v-if="report.isCancelled" class="text-xs font-semibold uppercase tracking-wide text-red-400">
                Cancelled
              </span>
              <button
                v-else
                type="button"
                @click="cancelReport(report.id)"
                class="text-[#ff5520] hover:text-white text-sm font-medium transition-colors flex items-center gap-2"
              >
                <i class="fa-solid fa-xmark"></i> Cancel Report
              </button>
            </div>
          </div>
        </template>

        <div v-else class="bg-[#111111] border border-zinc-800/80 rounded-xl p-8 text-center">
          <h3 class="text-white font-semibold text-lg mb-2">No reports yet</h3>
          <p class="text-zinc-500 text-sm">
            Submitted reports will appear here with their age and downloadable evidence.
          </p>
        </div>
      </div>
    </div>

    <ReportModal :open="reportModalOpen" @close="reportModalOpen = false" @submitted="loadReports" />
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import AppHeader from '@/components/AppHeader.vue'
import ReportModal from '@/components/ReportModal.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'
import { diffForHumans, formatLongDate, resolveImageUrl } from '@/utils/formatters'

const { notifySuccess, handleApiError } = useNotifications()
const reports = ref([])
const reportModalOpen = ref(false)

function basename(path) {
  return String(path || '').split('/').pop() || 'file'
}

async function loadReports() {
  const { data } = await api.get('/reports')
  reports.value = data.reports || []
}

async function cancelReport(reportId) {
  try {
    const { data } = await api.patch(`/reports/${reportId}/cancel`)
    notifySuccess(data.message || 'Report cancelled successfully.')
    await loadReports()
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(loadReports)
</script>
