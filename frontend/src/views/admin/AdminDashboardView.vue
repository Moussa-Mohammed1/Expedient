<template>
  <div class="bg-black text-gray-300 min-h-screen overflow-x-hidden">
    <AdminSidebar />

    <main class="flex-1 p-6 pt-24 lg:p-10 lg:ml-64">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
        <div>
          <h2 class="text-2xl font-bold text-white tracking-tight">Expedient Overview</h2>
          <p class="text-zinc-400 text-sm mt-1">Live platform metrics for {{ todayLabel }}.</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <div class="bg-[#111111] border border-zinc-800/80 rounded-lg p-5 relative overflow-hidden">
          <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-2">Total Users</p>
          <h3 class="text-3xl font-black text-white mb-2">{{ Number(stats.totalUsers || 0).toLocaleString() }}</h3>
        </div>

        <div class="bg-[#111111] border border-zinc-800/80 rounded-lg p-5 relative overflow-hidden">
          <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-2">Total Posts</p>
          <h3 class="text-3xl font-black text-white mb-2">{{ Number(stats.totalPosts || 0).toLocaleString() }}</h3>
        </div>

        <div class="bg-[#111111] border border-zinc-800/80 rounded-lg p-5 relative overflow-hidden">
          <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-2">Active Communities</p>
          <h3 class="text-3xl font-black text-[#FBBF24] mb-2">
            {{ Number(stats.activeCommunities || 0).toLocaleString() }}
          </h3>
        </div>

        <div class="bg-[#111111] border border-zinc-800/80 rounded-lg p-5 relative overflow-hidden">
          <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider mb-2">Covered Cities</p>
          <h3 class="text-3xl font-black text-white mb-2">{{ Number(stats.coveredCities || 0).toLocaleString() }}</h3>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
          <div class="bg-[#111111] border border-zinc-800/80 rounded-lg overflow-hidden">
            <div class="p-5 border-b border-zinc-800/80 flex items-center justify-between bg-[#111111]">
              <h3 class="text-white font-bold text-lg">Recent Registrations</h3>
              <RouterLink to="/admin/users" class="text-xs font-bold text-zinc-400 hover:text-white transition-colors">
                View All
              </RouterLink>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-[#1c1c1c] text-zinc-500 text-[10px] uppercase tracking-wider">
                    <th class="px-5 py-3 font-bold">User</th>
                    <th class="px-5 py-3 font-bold">Role</th>
                    <th class="px-5 py-3 font-bold">Location</th>
                    <th class="px-5 py-3 font-bold">Joined</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50 text-sm">
                  <template v-if="recentUsers.length">
                    <tr v-for="user in recentUsers" :key="user.id" class="hover:bg-[#1c1c1c] transition-colors">
                      <td class="px-5 py-3 flex items-center gap-3">
                        <img
                          :src="resolveAvatarUrl(user.avatar)"
                          class="w-8 h-8 rounded-full border border-zinc-700 object-cover"
                          :alt="user.name"
                        />
                        <div class="min-w-0">
                          <p class="text-white font-medium truncate">{{ user.name }}</p>
                          <p class="text-zinc-500 text-xs truncate">{{ user.email }}</p>
                        </div>
                      </td>
                      <td class="px-5 py-3">
                        <span class="bg-zinc-800 text-zinc-300 text-[10px] font-bold px-2 py-1 rounded uppercase">
                          {{ user.role?.title || 'User' }}
                        </span>
                      </td>
                      <td class="px-5 py-3 text-zinc-400">{{ user.localisation || '-' }}</td>
                      <td class="px-5 py-3 text-zinc-500 text-xs">{{ diffForHumans(user.created_at) }}</td>
                    </tr>
                  </template>
                  <tr v-else>
                    <td class="px-5 py-4 text-zinc-500 text-sm" colspan="4">No recent registrations found.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="bg-[#111111] border border-[#ff5520]/30 rounded-lg overflow-hidden relative">
            <div class="p-5 border-b border-zinc-800/80 flex items-center justify-between">
              <h3 class="text-white font-bold text-lg flex items-center gap-2">
                Needs Attention (Reports)
              </h3>
              <span class="bg-yellow-500 text-black text-xs font-bold px-3 py-1 rounded-full">
                {{ Number(pendingReportsCount || 0).toLocaleString() }} Pending
              </span>
            </div>

            <div class="p-5 space-y-4">
              <template v-if="recentReports.length">
                <div
                  v-for="report in recentReports"
                  :key="report.id"
                  class="bg-[#1c1c1c] border border-zinc-700/50 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                >
                  <div>
                    <div class="flex items-center gap-2 mb-1">
                      <span
                        class="text-[10px] font-bold uppercase tracking-wider capitalize"
                        :class="!report.isCancelled ? 'text-[#ff5520]' : 'text-zinc-400'"
                      >
                        {{ report.cause }}
                      </span>
                      <span class="text-zinc-600 text-xs">• #REP-{{ report.id }}</span>
                    </div>
                    <h4 class="text-sm font-bold text-white mb-1 line-clamp-1">{{ report.description }}</h4>
                    <p class="text-xs text-zinc-400">
                      Reporter: {{ report.reporter?.name || 'Unknown' }} (User ID: {{ report.reporter_id }})
                    </p>
                  </div>
                  <RouterLink
                    to="/admin/reports"
                    class="text-xs font-bold px-4 py-2 rounded-lg transition-colors shrink-0"
                    :class="!report.isCancelled ? 'bg-yellow-500 text-black' : 'bg-[#222222] text-white border border-zinc-700 hover:bg-zinc-800'"
                  >
                    Review Case
                  </RouterLink>
                </div>
              </template>
              <div v-else class="bg-[#1c1c1c] border border-zinc-700/50 rounded-xl p-4">
                <p class="text-sm text-zinc-400">No reports found.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-1">
          <div class="bg-[#111111] border border-zinc-800/80 rounded-lg h-full flex flex-col">
            <div class="p-5 border-b border-zinc-800/80 flex items-center justify-between">
              <h3 class="text-white font-bold text-lg flex items-center gap-2">
                Recent Posts
              </h3>
            </div>

            <div class="p-5 space-y-5 flex-1 overflow-y-auto">
              <template v-if="recentPosts.length">
                <div v-for="(post, idx) in recentPosts" :key="post.id">
                  <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2 min-w-0">
                      <img
                        :src="resolveAvatarUrl(post.user?.avatar)"
                        class="w-6 h-6 rounded-full border border-zinc-700 object-cover"
                        :alt="post.user?.name || 'User'"
                      />
                      <span class="text-xs font-bold text-white truncate">
                        {{ post.user?.name || 'Unknown User' }}
                      </span>
                    </div>
                    <span class="text-[10px] text-zinc-500 shrink-0">{{ diffForHumans(post.created_at) }}</span>
                  </div>
                  <p class="text-sm text-zinc-300 line-clamp-2 mb-2">
                    {{ post.content }}
                  </p>
                  <div
                    class="text-[10px] font-medium text-zinc-500 bg-[#1c1c1c] border border-zinc-800 truncate inline-block px-2 py-1 rounded"
                  >
                    Community: {{ post.community?.title || 'No community' }}
                  </div>
                  <div v-if="idx < recentPosts.length - 1" class="h-px w-full bg-zinc-800/50 mt-5"></div>
                </div>
              </template>
              <div v-else class="text-center text-zinc-500 text-sm py-4">No recent posts found.</div>
            </div>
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
import { diffForHumans, formatFullDayDate, resolveAvatarUrl } from '@/utils/formatters'

const todayLabel = formatFullDayDate()
const stats = ref({})
const recentUsers = ref([])
const recentReports = ref([])
const pendingReportsCount = ref(0)
const recentPosts = ref([])

onMounted(async () => {
  const { data } = await api.get('/admin/dashboard')
  stats.value = data.stats || {}
  recentUsers.value = data.recentUsers || []
  recentReports.value = data.recentReports || []
  pendingReportsCount.value = data.pendingReportsCount || 0
  recentPosts.value = data.recentPosts || []
})
</script>
