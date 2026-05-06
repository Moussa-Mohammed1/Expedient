<template>
  <div class="bg-black text-white min-h-screen pb-12">
    <AppHeader />

    <div v-if="user" class="max-w-4xl mx-auto px-4">
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Profile Settings</h1>
        <p class="text-gray-400 mt-1 text-sm">
          Manage your Expedient account details and preferences. Each field can be updated independently.
        </p>
      </div>

      <div
        v-if="allErrors.length"
        class="mb-5 rounded-lg border border-red-500/20 bg-red-900/20 px-4 py-3 text-sm text-red-300"
      >
        <ul class="space-y-1">
          <li v-for="(err, idx) in allErrors" :key="idx">{{ err }}</li>
        </ul>
      </div>

      <div class="bg-[#1c1c1c] shadow-sm ring-1 ring-white/5 overflow-hidden rounded-lg">
        <form @submit.prevent="submitUpdate" class="divide-y divide-zinc-800">
          <div class="p-6 flex flex-col lg:flex-row lg:items-center gap-6 hover:bg-zinc-700/30 transition-colors">
            <div class="lg:w-1/3 flex flex-col items-center lg:items-start gap-3">
              <img
                :src="previewAvatarUrl"
                alt="Avatar"
                class="h-20 w-20 rounded-full object-cover shadow-md ring-2 ring-[#ff5520]"
              />
              <label for="avatar" class="block text-xs font-medium text-gray-300">Profile Avatar</label>
              <input
                id="avatar"
                type="file"
                accept="image/*"
                @change="onAvatarChange"
                class="cursor-pointer block w-full text-xs text-gray-400 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#ff5520] file:text-white hover:file:bg-orange-600"
              />
              <p class="text-xs text-gray-400">PNG, JPG up to 2MB</p>
              <p v-if="errors.avatar" class="text-xs text-red-400">{{ errors.avatar[0] }}</p>
            </div>

            <div class="lg:w-2/3 grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
              <div>
                <label for="name" class="block text-xs font-medium text-gray-300 mb-2">Full Name</label>
                <input
                  id="name"
                  v-model="form.name"
                  type="text"
                  class="w-full rounded-md border-zinc-700 border py-2 px-3 text-sm text-white bg-zinc-800 shadow-sm focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520]"
                />
                <p v-if="errors.name" class="mt-1 text-xs text-red-400">{{ errors.name[0] }}</p>
              </div>

              <div>
                <label for="email" class="block text-xs font-medium text-gray-300 mb-2">Email Address</label>
                <input
                  id="email"
                  v-model="form.email"
                  type="email"
                  class="w-full rounded-md border-zinc-700 border py-2 px-3 text-sm text-white bg-zinc-800 shadow-sm focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520]"
                />
                <p v-if="errors.email" class="mt-1 text-xs text-red-400">{{ errors.email[0] }}</p>
              </div>

              <div>
                <label for="phone" class="block text-xs font-medium text-gray-300 mb-2">Phone Number</label>
                <input
                  id="phone"
                  v-model="form.phone"
                  type="tel"
                  placeholder="e.g. +1 234 567 8900"
                  class="w-full rounded-md border-zinc-700 border py-2 px-3 text-sm text-white bg-zinc-800 shadow-sm focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520] placeholder-gray-500"
                />
                <p v-if="errors.phone" class="mt-1 text-xs text-red-400">{{ errors.phone[0] }}</p>
              </div>

              <div>
                <label for="localisation" class="block text-xs font-medium text-gray-300 mb-2">Localisation</label>
                <input
                  id="localisation"
                  v-model="form.localisation"
                  type="text"
                  placeholder="City, Region, or Hub"
                  class="w-full rounded-md border-zinc-700 border py-2 px-3 text-sm text-white bg-zinc-800 shadow-sm focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520] placeholder-gray-500"
                />
                <p v-if="errors.localisation" class="mt-1 text-xs text-red-400">{{ errors.localisation[0] }}</p>
              </div>
            </div>
          </div>

          <div
            v-if="user.coach"
            class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-4 hover:bg-zinc-700/30 transition-colors"
          >
            <div>
              <label class="block text-xs font-medium text-gray-300 mb-2">Coach Specialities</label>
              <p class="text-xs text-gray-400">
                Select one or more specialities. Unchecked items are removed when you save.
              </p>
            </div>
            <div class="lg:col-span-2">
              <div v-if="allSpecialities.length" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label
                  v-for="speciality in allSpecialities"
                  :key="speciality.id"
                  class="flex items-center gap-2 rounded-md border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-white cursor-pointer hover:border-[#ff5520]"
                >
                  <input
                    type="checkbox"
                    :value="speciality.id"
                    v-model="form.speciality_ids"
                    class="h-4 w-4 rounded border-zinc-600 bg-zinc-900 text-[#ff5520] focus:ring-[#ff5520]"
                  />
                  <span>{{ speciality.title }}</span>
                </label>
              </div>
              <p v-else class="text-xs text-gray-400">No specialities are available yet.</p>
            </div>
          </div>

          <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-4 hover:bg-zinc-700/30 transition-colors">
            <div>
              <label for="password" class="block text-xs font-medium text-gray-300 mb-2">Password Modification</label>
              <p class="text-xs text-gray-400">
                Leave blank to keep your current password. Current password is required to make any changes.
              </p>
            </div>
            <div class="lg:col-span-2 grid grid-cols-1 gap-4">
              <div>
                <label for="current_password" class="block text-xs font-medium text-gray-300 mb-2">
                  Current Password
                </label>
                <input
                  id="current_password"
                  v-model="form.current_password"
                  type="password"
                  autocomplete="current-password"
                  class="w-full rounded-md border-zinc-700 border py-2 px-3 text-sm text-white bg-zinc-800 shadow-sm focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520] placeholder-gray-500"
                  placeholder="Enter your current password"
                />
                <p v-if="errors.current_password" class="mt-1 text-xs text-red-400">{{ errors.current_password[0] }}</p>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label for="password" class="block text-xs font-medium text-gray-300 mb-2">New Password</label>
                  <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    autocomplete="new-password"
                    class="w-full rounded-md border-zinc-700 border py-2 px-3 text-sm text-white bg-zinc-800 shadow-sm focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520] placeholder-gray-500"
                    placeholder="New password"
                  />
                  <p v-if="errors.password" class="mt-1 text-xs text-red-400">{{ errors.password[0] }}</p>
                </div>

                <div>
                  <label for="password_confirmation" class="block text-xs font-medium text-gray-300 mb-2">
                    Confirm Password
                  </label>
                  <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    class="w-full rounded-md border-zinc-700 border py-2 px-3 text-sm text-white bg-zinc-800 shadow-sm focus:border-[#ff5520] focus:ring-1 focus:ring-[#ff5520] placeholder-gray-500"
                    placeholder="Confirm new password"
                  />
                </div>
              </div>
            </div>
          </div>

          <div class="p-6 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
            <div class="text-xs text-gray-400">
              <span class="text-[#FBBF24] font-semibold">Note:</span> password changes use your current password for
              confirmation.
            </div>
            <button
              type="submit"
              :disabled="saving"
              class="bg-[#ff5520] cursor-pointer border border-[#ff5520] text-white hover:bg-orange-600 font-medium py-2 px-4 rounded-md shadow-sm text-sm w-full lg:w-auto transition-colors disabled:opacity-50"
            >
              {{ saving ? 'Saving...' : 'Save Changes' }}
            </button>
          </div>
        </form>

        <div class="mt-10 px-6 py-6 border-t border-gray-800">
          <div class="flex flex-col gap-2">
            <h3 class="text-sm font-semibold text-white">Danger Zone</h3>
            <p class="text-xs text-gray-500 mb-2">
              Once you delete your account, there is no going back. Please be certain.
            </p>
            <form @submit.prevent="deleteAccount">
              <button
                type="submit"
                class="group relative flex items-center justify-center gap-2 w-full sm:w-auto px-6 py-2.5 bg-transparent border border-red-900/50 text-red-500 text-sm font-medium rounded-lg hover:bg-red-600 hover:text-white hover:border-red-600 transition-all duration-200"
              >
                Delete Account
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { useNotifications } from '@/stores/notifications'
import { resolveAvatarUrl } from '@/utils/formatters'

const route = useRoute()
const router = useRouter()
const { state, fetchMe, clearAuth } = useAuth()
const { notifySuccess, handleApiError } = useNotifications()

const user = ref(null)
const allSpecialities = ref([])
const avatarFile = ref(null)
const localAvatarPreview = ref('')
const saving = ref(false)
const errors = ref({})

const form = reactive({
  name: '',
  email: '',
  phone: '',
  localisation: '',
  speciality_ids: [],
  current_password: '',
  password: '',
  password_confirmation: '',
})

const previewAvatarUrl = computed(() => localAvatarPreview.value || resolveAvatarUrl(user.value?.avatar))
const allErrors = computed(() => Object.values(errors.value).flat())

onMounted(async () => {
  try {
    const { data } = await api.get(`/profile/${route.params.id}/edit`)
    user.value = data.profileUser
    allSpecialities.value = data.allSpecialities || []

    form.name = user.value.name || ''
    form.email = user.value.email || ''
    form.phone = user.value.phone || ''
    form.localisation = user.value.localisation || ''
    form.speciality_ids = (user.value.coach?.specialities || []).map((s) => s.id)
  } catch {
    router.push('/home')
  }
})

function onAvatarChange(event) {
  const file = event.target.files?.[0]
  if (!file) return
  avatarFile.value = file
  localAvatarPreview.value = URL.createObjectURL(file)
}

async function submitUpdate() {
  saving.value = true
  errors.value = {}
  try {
    const fd = new FormData()
    fd.append('_method', 'PATCH')
    fd.append('name', form.name)
    fd.append('email', form.email)
    if (form.phone) fd.append('phone', form.phone)
    if (form.localisation) fd.append('localisation', form.localisation)
    if (avatarFile.value) fd.append('avatar', avatarFile.value)

    if (user.value?.coach) {
      form.speciality_ids.forEach((id) => fd.append('speciality_ids[]', String(id)))
    }

    if (form.password) {
      fd.append('current_password', form.current_password)
      fd.append('password', form.password)
      fd.append('password_confirmation', form.password_confirmation)
    }

    const { data } = await api.post(`/profile/${user.value.id}`, fd)
    notifySuccess(data.message || 'Profile updated successfully.')
    if (Number(state.user?.id) === Number(user.value.id)) {
      await fetchMe(true)
    }
    router.push(`/profile/${user.value.id}`)
  } catch (err) {
    if (err.response?.status === 422 && err.response.data?.errors) {
      errors.value = err.response.data.errors
    }
    handleApiError(err, 'Failed to update profile.')
  } finally {
    saving.value = false
  }
}

async function deleteAccount() {
  try {
    const { data } = await api.delete(`/profile/${user.value.id}`)
    clearAuth()
    notifySuccess(data.message || 'Your account has been permanently deleted.')
    router.push('/')
  } catch (err) {
    handleApiError(err, 'Failed to delete account.')
  }
}
</script>
