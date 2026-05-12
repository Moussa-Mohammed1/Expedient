<template>
  <div class="bg-[#000] text-gray-300 font-sans antialiased min-h-screen">
    <AdminSidebar />

    <main class="flex-1 p-6 lg:p-10 lg:ml-64">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
        <div>
          <h2 class="text-2xl font-bold text-white tracking-tight">User Management</h2>
          <p class="text-zinc-400 text-sm mt-1">
            Search, filter, and manage all registered accounts on the platform.
          </p>
        </div>
      </div>

      <form
        @submit.prevent="applyFilters(1)"
        class="bg-[#111111] border border-zinc-800/80 rounded-lg p-4 mb-6 flex flex-col md:flex-row gap-4"
      >
        <div class="relative flex-1">
          <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <i class="fa-solid fa-magnifying-glass text-zinc-500"></i>
          </div>
          <input
            v-model="filters.q"
            type="text"
            placeholder="Search by name, email, or ID..."
            class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-lg pl-11 pr-4 py-3 focus:outline-none focus:border-[#FBBF24] focus:ring-1 focus:ring-[#FBBF24] transition-colors"
          />
        </div>

        <div class="flex gap-4 flex-wrap">
          <select
            v-model="filters.role"
            class="bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-lg px-4 py-3 focus:outline-none focus:border-[#FBBF24] appearance-none cursor-pointer min-w-35"
          >
            <option value="all">All Roles</option>
            <option v-for="role in roles" :key="role.id" :value="role.title.toLowerCase()" class="capitalize">
              {{ role.title }}
            </option>
          </select>

          <select
            v-model="filters.status"
            class="bg-[#1c1c1c] border border-zinc-700 appearance-none cursor-pointer text-white text-sm rounded-lg px-4 py-3 focus:outline-none focus:border-[#FBBF24] min-w-35"
          >
            <option value="all">All Statuses</option>
            <option value="active">Active</option>
            <option value="suspended">Suspended</option>
          </select>

          <button
            type="submit"
            class="bg-[#d1fa48] hover:bg-[#b4d83d] text-black text-sm font-bold px-4 py-3 rounded-lg transition-colors"
          >
            Apply
          </button>
        </div>
      </form>

      <div class="bg-[#111111] border border-zinc-800/80 rounded-lg overflow-hidden">
        <div class="w-full max-h-[70vh] overflow-auto [scrollbar-width:none]">
          <table class="w-full text-left">
            <thead class="sticky top-0 z-20">
              <tr class="bg-[#1c1c1c] border-b border-zinc-800 text-zinc-500 text-[10px] uppercase">
                <th class="px-6 py-4 font-bold">User Details</th>
                <th class="px-6 py-4 font-bold">Role</th>
                <th class="px-6 py-4 font-bold">ID</th>
                <th class="px-6 py-4 font-bold">Location</th>
                <th class="px-6 py-4 font-bold">Status</th>
                <th class="px-6 py-4 font-bold">Joined Date</th>
                <th class="px-6 py-4 font-bold text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800/50 text-sm h-fit">
              <template v-if="users.length">
                <tr v-for="user in users" :key="user.id" class="hover:bg-[#1c1c1c]/50 transition-colors">
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                      <img
                        :src="resolveAvatarUrl(user.avatar)"
                        class="w-10 h-10 rounded-full border border-zinc-700 object-cover"
                        :alt="user.name"
                      />
                      <div>
                        <p class="text-white font-bold text-sm">{{ user.name }}</p>
                        <p class="text-zinc-500 text-xs">{{ user.email }}</p>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4">
                    <span
                      :class="roleBadgeClass(user.role?.title)"
                      class="text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wide"
                    >
                      {{ user.role?.title || 'User' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 text-zinc-400">#{{ user.id }}</td>
                  <td class="px-6 py-4 text-zinc-400">{{ user.localisation || '-' }}</td>
                  <td class="px-6 py-4">
                    <div
                      class="flex items-center gap-1.5 text-xs font-bold"
                      :class="isSuspended(user.id) ? 'text-[#FBBF24]' : 'text-green-400'"
                    >
                      {{ isSuspended(user.id) ? 'Suspended' : 'Active' }}
                    </div>
                  </td>
                  <td class="px-6 py-4 text-zinc-500 text-xs font-medium">
                    {{ formatShortDate(user.created_at) }}
                  </td>
                  <td class="px-6 py-4 text-right">
                    <div class="relative inline-block text-left group" tabindex="0">
                      <button
                        type="button"
                        class="text-zinc-500 hover:text-white p-2 rounded-lg outline-none cursor-pointer transition-colors focus:bg-zinc-800"
                      >
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                      </button>
                      <div
                        class="absolute right-0 mt-2 w-40 bg-[#222222] border border-zinc-700 rounded-lg invisible opacity-0 group-focus-within:visible group-focus-within:opacity-100 transition-all z-50 overflow-hidden text-left origin-top-right"
                      >
                        <ul class="py-1 text-xs font-medium">
                          <li>
                            <RouterLink
                              :to="`/profile/${user.id}`"
                              class="block px-4 py-2.5 text-zinc-300 hover:bg-zinc-700 hover:text-white transition-colors"
                            >
                              View Profile
                            </RouterLink>
                          </li>

                          <li v-if="(user.role?.title || '').toLowerCase() === 'admin'">
                            <button
                              type="button"
                              @click="openUnassignModal(user)"
                              class="block px-4 py-2.5 text-[#ff5520] hover:bg-zinc-700 w-full text-start hover:text-[#ff7a00] transition-colors"
                            >
                              Revoke <span class="font-bold">Admin</span> Access
                            </button>
                          </li>
                          <li v-else>
                            <button
                              type="button"
                              @click="openAssignModal(user)"
                              class="block px-4 py-2.5 text-zinc-300 hover:bg-zinc-700 w-full text-start hover:text-white transition-colors"
                            >
                              Assign <span class="text-red-500">Admin</span> Role
                            </button>
                          </li>

                          <li>
                            <button
                              type="button"
                              @click="openSuspendModal(user)"
                              class="block px-4 py-2.5 text-red-300 hover:bg-zinc-700 w-full text-start hover:text-red-500 transition-colors"
                            >
                              Suspend
                            </button>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </td>
                </tr>
              </template>
              <tr v-else>
                <td colspan="7" class="px-6 py-6 text-center text-zinc-500">
                  No users found for your current filters.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="p-4 border-t border-zinc-800/80 bg-[#1c1c1c] rounded-b-lg flex items-center justify-between">
        <span class="text-xs text-zinc-500 font-medium">
          <template v-if="meta.total > 0">
            Showing {{ meta.from }} to {{ meta.to }} of {{ meta.total }} users
          </template>
          <template v-else>Showing 0 users</template>
        </span>
        <div class="flex items-center gap-2">
          <button
            type="button"
            :disabled="meta.current_page <= 1"
            @click="applyFilters(meta.current_page - 1)"
            class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors flex items-center justify-center disabled:opacity-50"
          >
            <i class="fa-solid fa-chevron-left text-xs"></i>
          </button>
          <button
            type="button"
            :disabled="meta.current_page >= meta.last_page"
            @click="applyFilters(meta.current_page + 1)"
            class="w-8 h-8 rounded-lg bg-[#222222] border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-500 transition-colors flex items-center justify-center disabled:opacity-50"
          >
            <i class="fa-solid fa-chevron-right text-xs"></i>
          </button>
        </div>
      </div>
    </main>

    <!-- Assign Role Modal -->
    <div
      v-if="assignModalUser"
      @click.self="assignModalUser = null"
      class="fixed inset-0 z-50 p-4 sm:p-6 flex items-center justify-center"
      role="dialog"
      aria-modal="true"
    >
      <div class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" @click="assignModalUser = null"></div>
      <div
        class="relative w-full max-w-md mx-auto bg-[#111111] border border-zinc-800/80 rounded-sm shadow-2xl overflow-hidden"
      >
        <div class="px-6 py-5 border-b border-zinc-800/80 flex items-center justify-between">
          <h3 class="text-lg font-bold text-white flex items-center gap-2">Assign Admin Role</h3>
          <button
            type="button"
            @click="assignModalUser = null"
            class="text-zinc-500 hover:text-white transition-colors outline-none cursor-pointer"
          >
            <i class="fa-solid fa-xmark text-lg"></i>
          </button>
        </div>

        <div class="px-6 py-6">
          <p class="text-sm text-zinc-400 mb-5">
            You are about to elevate the privileges for the following user. Please review their details carefully.
          </p>

          <div class="bg-[#1c1c1c] border border-zinc-700/80 rounded-xl p-4 flex items-center gap-4 mb-6">
            <img
              :src="resolveAvatarUrl(assignModalUser.avatar)"
              alt="User Avatar"
              class="w-12 h-12 rounded-full border border-zinc-600 shrink-0 object-cover"
            />
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between mb-1">
                <h4 class="text-white font-bold text-base truncate pr-2">{{ assignModalUser.name }}</h4>
                <span class="text-zinc-500 text-xs font-mono shrink-0">ID: {{ assignModalUser.id }}</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-xs text-zinc-500">Current Role:</span>
                <span
                  class="bg-zinc-800 text-zinc-300 border border-zinc-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider"
                >
                  {{ assignModalUser.role?.title || 'User' }}
                </span>
              </div>
            </div>
          </div>

          <div class="bg-[#FBBF24]/10 border border-[#FBBF24]/30 rounded-sm p-4 flex gap-3">
            <i class="fa-solid fa-triangle-exclamation text-[#FBBF24] mt-0.5"></i>
            <p class="text-xs text-[#FBBF24] leading-relaxed">
              <span class="font-bold">Warning:</span> Granting Admin rights gives this user full access to the
              Expedient dashboard, including user management, content moderation, and system settings.
            </p>
          </div>
        </div>

        <div class="px-6 py-5 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-end gap-3">
          <button
            type="button"
            @click="assignModalUser = null"
            class="bg-transparent hover:bg-zinc-800 text-zinc-300 text-sm font-bold py-2.5 px-5 rounded-xl transition-colors"
          >
            Cancel
          </button>
          <button
            type="button"
            @click="confirmAssignRole"
            class="bg-yellow-500 text-black text-sm font-bold py-2.5 px-6 rounded-xl transition-colors flex items-center gap-2 shadow-lg shadow-[#ff5520]/20"
          >
            <i class="fa-solid fa-check"></i> Confirm Assignment
          </button>
        </div>
      </div>
    </div>

    <!-- Unassign Role Modal -->
    <div
      v-if="unassignModalUser"
      class="fixed inset-0 z-50 p-4 sm:p-6 flex items-center justify-center"
      role="dialog"
      aria-modal="true"
    >
      <div class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" @click="unassignModalUser = null"></div>
      <div
        class="relative w-full max-w-md mx-auto bg-[#111111] border border-zinc-800/80 shadow-2xl overflow-hidden"
      >
        <div class="px-6 py-5 border-b border-zinc-800/80 flex items-center justify-between">
          <h3 class="text-lg font-bold text-white flex items-center gap-2">Revoke Admin Privileges</h3>
          <button
            type="button"
            @click="unassignModalUser = null"
            class="text-zinc-500 hover:text-white transition-colors outline-none cursor-pointer"
          >
            <i class="fa-solid fa-xmark text-lg"></i>
          </button>
        </div>

        <form @submit.prevent="confirmUnassignRole">
          <div class="px-6 py-6 space-y-6">
            <p class="text-sm text-zinc-400">
              You are about to remove administrative access for this user. They will immediately lose access to the
              system dashboard.
            </p>

            <div class="bg-[#1c1c1c] border border-zinc-700/80 p-4 flex items-center gap-4">
              <img
                :src="resolveAvatarUrl(unassignModalUser.avatar)"
                alt="User Avatar"
                class="w-12 h-12 rounded-full border border-zinc-600 shrink-0 object-cover"
              />
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-1">
                  <h4 class="text-white font-bold text-base truncate pr-2">{{ unassignModalUser.name }}</h4>
                  <span class="text-zinc-500 text-xs font-mono shrink-0">ID: {{ unassignModalUser.id }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-xs text-zinc-500">Current Role:</span>
                  <span
                    class="bg-[#d1fa48]/10 text-[#d1fa48] border border-[#d1fa48]/30 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider"
                  >
                    Admin
                  </span>
                </div>
              </div>
            </div>

            <div>
              <label for="new_role" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                Revert Account To <span class="text-[#ff5520]">*</span>
              </label>
              <select
                id="new_role"
                v-model="newRole"
                required
                class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-[#FBBF24] appearance-none cursor-pointer"
              >
                <option value="" disabled>Select new role...</option>
                <option value="trainee">Trainee (standard user)</option>
                <option value="coach">Coach</option>
              </select>
            </div>

            <div class="bg-[#ff5520]/10 border border-[#ff5520]/30 p-4 flex gap-3">
              <i class="fa-solid fa-triangle-exclamation text-[#ff5520] mt-0.5"></i>
              <p class="text-xs text-[#ff5520]">
                <span class="font-bold">Caution:</span> This action is immediate. Active sessions for this user will be
                terminated, and they will be redirected to the standard application upon their next request.
              </p>
            </div>
          </div>

          <div class="px-6 py-5 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-end gap-3">
            <button
              type="button"
              @click="unassignModalUser = null"
              class="bg-transparent hover:bg-zinc-800 text-zinc-300 text-sm font-bold py-2.5 px-5 rounded-full"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="bg-yellow-500 text-black text-sm font-bold py-2.5 px-6 rounded-full flex items-center gap-2"
            >
              <i class="fa-solid fa-user-minus"></i> Revoke Access
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Suspend Modal -->
    <div
      v-if="suspendModalUser"
      class="fixed inset-0 z-50 p-4 sm:p-6 flex items-center justify-center"
      role="dialog"
      aria-modal="true"
    >
      <div class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" @click="suspendModalUser = null"></div>
      <div
        class="relative w-full max-w-md bg-[#111111] border border-zinc-800/80 rounded-lg shadow-2xl overflow-hidden"
      >
        <div class="px-6 py-5 border-b border-zinc-800/80 flex items-center justify-between bg-[#111111]">
          <h3 class="text-lg font-bold text-white flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-[#FBBF24]/10 text-[#FBBF24] flex items-center justify-center">
              <i class="fa-solid fa-user-clock text-sm"></i>
            </div>
            Suspend Account
          </h3>
          <button
            type="button"
            @click="suspendModalUser = null"
            class="text-zinc-500 hover:text-white transition-colors outline-none cursor-pointer"
          >
            <i class="fa-solid fa-xmark text-lg"></i>
          </button>
        </div>

        <form @submit.prevent="confirmSuspend">
          <div class="px-6 py-6 space-y-6">
            <div class="bg-[#1c1c1c] border border-zinc-700/80 rounded-lg p-4 flex items-center gap-4">
              <img
                :src="resolveAvatarUrl(suspendModalUser.avatar)"
                alt="User Avatar"
                class="w-10 h-10 rounded-full border border-zinc-600 shrink-0 object-cover"
              />
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-0.5">
                  <h4 class="text-white font-bold text-sm truncate pr-2">{{ suspendModalUser.name }}</h4>
                  <span class="text-zinc-500 text-xs font-mono shrink-0">ID: {{ suspendModalUser.id }}</span>
                </div>
                <p class="text-xs text-zinc-500">{{ suspendModalUser.email }}</p>
              </div>
            </div>

            <div>
              <label for="preset_reason" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                Reason for Suspension <span class="text-[#ff5520]">*</span>
              </label>
              <select
                id="preset_reason"
                v-model="presetReason"
                @change="onPresetReasonChange"
                class="w-full bg-[#1c1c1c] border border-zinc-700 text-white text-sm rounded-lg px-4 py-2.5 focus:outline-none focus:border-[#FBBF24] appearance-none mb-3"
              >
                <option value="">Select a primary reason...</option>
                <option value="Community Guidelines Violation">Community Guidelines Violation</option>
                <option value="Spam / Scam Activity">Spam / Scam Activity</option>
                <option value="Harassment / Abusive Behavior">Harassment / Abusive Behavior</option>
                <option value="Fake Facility / Profile">Fake Facility / Profile</option>
                <option value="Other">Other</option>
              </select>
              <textarea
                v-model="suspendForm.reason"
                rows="2"
                placeholder="Provide specific details for the record..."
                required
                class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] resize-none"
              ></textarea>
            </div>

            <div>
              <label for="expires_at" class="block text-[10px] font-bold text-zinc-400 uppercase tracking-wide mb-2">
                Suspension Lift Date <span class="text-[#ff5520]">*</span>
              </label>
              <input
                id="expires_at"
                v-model="suspendForm.expires_at"
                type="datetime-local"
                :min="minDateTime"
                required
                class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
              />
              <p class="text-xs text-zinc-500 mt-2">
                <i class="fa-solid fa-circle-info mr-1"></i> The account will automatically revert after this date.
              </p>
            </div>
          </div>

          <div class="px-6 py-5 bg-[#1c1c1c] border-t border-zinc-800 flex items-center justify-end gap-3">
            <button
              type="button"
              @click="suspendModalUser = null"
              class="bg-transparent hover:bg-zinc-800 text-zinc-300 text-sm font-bold py-2.5 px-5 rounded-lg transition-colors"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="bg-[#FBBF24] hover:bg-[#d4a017] text-black text-sm font-bold py-2.5 px-6 rounded-lg transition-colors flex items-center gap-2"
            >
              <i class="fa-solid fa-pause"></i> Suspend User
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
import { formatShortDate, resolveAvatarUrl } from '@/utils/formatters'

const { notifySuccess, handleApiError } = useNotifications()

const users = ref([])
const roles = ref([])
const suspendedUserIds = ref([])
const meta = ref({ current_page: 1, last_page: 1, from: 0, to: 0, total: 0 })

const filters = reactive({
  q: '',
  role: 'all',
  status: 'all',
})

const assignModalUser = ref(null)
const unassignModalUser = ref(null)
const suspendModalUser = ref(null)

const newRole = ref('')
const presetReason = ref('')
const suspendForm = reactive({
  reason: '',
  expires_at: '',
})
const minDateTime = ref('')

function isSuspended(userId) {
  return suspendedUserIds.value.includes(userId)
}

function roleBadgeClass(roleTitle) {
  const title = (roleTitle || 'user').toLowerCase()
  if (title === 'admin') return 'bg-[#d1fa48]/10 text-[#d1fa48] border border-[#d1fa48]/30'
  if (title === 'coach') return 'bg-[#FBBF24]/10 text-[#FBBF24] border border-[#FBBF24]/30'
  return 'bg-zinc-800 text-zinc-300'
}

async function applyFilters(page = 1) {
  const { data } = await api.get('/admin/users', {
    params: { ...filters, page },
  })
  users.value = data.users?.data || []
  roles.value = data.roles || []
  suspendedUserIds.value = data.suspendedUserIds || []
  meta.value = {
    current_page: data.users?.current_page || 1,
    last_page: data.users?.last_page || 1,
    from: data.users?.from || 0,
    to: data.users?.to || 0,
    total: data.users?.total || 0,
  }
}

function openAssignModal(user) {
  assignModalUser.value = user
}

function openUnassignModal(user) {
  unassignModalUser.value = user
  newRole.value = ''
}

function openSuspendModal(user) {
  suspendModalUser.value = user
  presetReason.value = ''
  suspendForm.reason = ''
  suspendForm.expires_at = ''
  const now = new Date()
  minDateTime.value = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16)
}

function onPresetReasonChange() {
  if (!suspendForm.reason.trim() || suspendForm.reason === 'Other') {
    suspendForm.reason = presetReason.value
  }
}

async function confirmAssignRole() {
  try {
    const { data } = await api.post(`/admin/users/${assignModalUser.value.id}/assign-role`)
    notifySuccess(data.message)
    assignModalUser.value = null
    await applyFilters(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

async function confirmUnassignRole() {
  try {
    const { data } = await api.post(`/admin/users/${unassignModalUser.value.id}/unassign-role`, {
      new_role: newRole.value,
    })
    notifySuccess(data.message)
    unassignModalUser.value = null
    await applyFilters(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

async function confirmSuspend() {
  try {
    const { data } = await api.post(`/admin/users/${suspendModalUser.value.id}/suspend`, suspendForm)
    notifySuccess(data.message)
    suspendModalUser.value = null
    await applyFilters(meta.value.current_page)
  } catch (err) {
    handleApiError(err)
  }
}

onMounted(() => applyFilters(1))
</script>
