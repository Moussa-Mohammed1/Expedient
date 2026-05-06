<template>
  <div class="bg-black text-white font-sans min-h-screen">
    <AppHeader />

    <div v-if="user" class="max-w-4xl mx-auto pt-6 md:pt-10 px-4">
      <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="min-w-0 flex-1">
          <h1 class="text-2xl md:text-3xl font-bold text-white">Profile Overview</h1>
          <p class="text-sm text-zinc-400 mt-2">View your personal details, system role, and account status.</p>
        </div>

        <div v-if="isOwner" class="mt-4 flex md:ml-4 md:mt-0">
          <RouterLink
            :to="`/profile/${user.id}/edit`"
            class="inline-flex items-center rounded-md bg-[#ff5520] px-3 py-1.5 text-xs font-semibold text-white shadow-sm border border-[#ff5520] hover:bg-orange-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ff5520] transition-colors"
          >
            <svg class="-ml-0.5 mr-1.5 h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
              <path
                d="M2.695 14.763l-1.262 3.154a.5.5 0 00.65.65l3.155-1.262a4 4 0 001.343-.885L17.5 5.5a2.121 2.121 0 00-3-3L3.58 13.42a4 4 0 00-.885 1.343z"
              />
            </svg>
            Update Profile
          </RouterLink>
        </div>
      </div>

      <div class="overflow-hidden bg-[#111111] shadow-sm ring-1 ring-white/5 sm:rounded-xl border border-zinc-800">
        <div class="px-4 py-5 sm:px-6 flex items-center gap-x-5 bg-[#111111]">
          <img
            :src="avatarUrl"
            alt="User Avatar"
            class="h-20 w-20 rounded-full ring-2 ring-[#ff5520] object-cover shadow-sm"
          />
          <div>
            <h2 class="text-xl md:text-2xl font-bold text-white">{{ user.name }}</h2>
            <div class="mt-1 flex items-center gap-x-2">
              <p class="text-xs md:text-sm font-medium text-zinc-400 capitalize">
                {{ user.role?.title || 'User' }}
              </p>
              <svg class="h-1.5 w-1.5 fill-emerald-400" viewBox="0 0 6 6" aria-hidden="true">
                <circle cx="3" cy="3" r="3" />
              </svg>
              <p class="text-[11px] text-zinc-400">Active</p>
            </div>
          </div>
        </div>

        <div class="border-t border-zinc-800">
          <dl class="divide-y divide-zinc-800">
            <div class="px-4 py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 hover:bg-[#1c1c1c] transition-colors">
              <dt class="text-xs md:text-sm font-medium text-zinc-400 flex items-center">Email address</dt>
              <dd class="mt-1 text-xs md:text-sm text-white sm:col-span-2 sm:mt-0 flex items-center gap-3">
                {{ user.email }}
                <span
                  v-if="user.email_verified_at"
                  class="inline-flex items-center rounded-md bg-emerald-900/30 px-2 py-1 text-xs font-medium text-emerald-400 ring-1 ring-inset ring-emerald-700/20"
                >
                  Verified
                </span>
                <span
                  v-else
                  class="inline-flex items-center rounded-md bg-zinc-800 px-2 py-1 text-xs font-medium text-zinc-300 ring-1 ring-inset ring-zinc-700"
                >
                  Unverified
                </span>
              </dd>
            </div>

            <div class="px-4 py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 hover:bg-[#1c1c1c] transition-colors">
              <dt class="text-xs md:text-sm font-medium text-zinc-400 flex items-center">Phone number</dt>
              <dd class="mt-1 text-xs md:text-sm text-white sm:col-span-2 sm:mt-0">
                {{ user.phone || 'Not provided yet' }}
              </dd>
            </div>

            <div class="px-4 py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 hover:bg-[#1c1c1c] transition-colors">
              <dt class="text-xs md:text-sm font-medium text-zinc-400 flex items-center">System Role</dt>
              <dd class="mt-1 text-xs md:text-sm text-white sm:col-span-2 sm:mt-0">
                <span
                  class="inline-flex items-center rounded-md bg-yellow-500/10 px-2 py-0.5 text-[11px] font-medium text-[#FBBF24] ring-1 ring-inset ring-yellow-500/20 capitalize"
                >
                  {{ user.role?.title || 'Expedient User' }}
                </span>
              </dd>
            </div>

            <div class="px-4 py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 hover:bg-[#1c1c1c] transition-colors">
              <dt class="text-xs md:text-sm font-medium text-zinc-400 flex items-center">Localisation</dt>
              <dd class="mt-1 text-xs md:text-sm text-white sm:col-span-2 sm:mt-0">
                {{ user.localisation || 'Not specified yet' }}
              </dd>
            </div>

            <div class="px-4 py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 hover:bg-[#1c1c1c] transition-colors">
              <dt class="text-xs md:text-sm font-medium text-zinc-400 flex items-center">Coach Specialities</dt>
              <dd class="mt-1 text-xs md:text-sm text-white sm:col-span-2 sm:mt-0">
                <div v-if="user.coach && user.coach.specialities?.length" class="flex flex-wrap gap-2">
                  <span
                    v-for="speciality in user.coach.specialities"
                    :key="speciality.id"
                    class="inline-flex items-center rounded-md bg-yellow-500/10 px-2 py-0.5 text-[11px] font-medium text-[#FBBF24] ring-1 ring-inset ring-yellow-500/20"
                  >
                    {{ speciality.title }} + {{ speciality.pivot?.experienceYears ?? 0 }} years
                  </span>
                </div>
                <span v-else-if="user.coach" class="text-zinc-400">No speciality assigned yet.</span>
                <span v-else class="text-zinc-500">This user is not registered as a coach.</span>
              </dd>
            </div>

            <div
              v-if="isOwner"
              class="px-4 py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 hover:bg-[#1c1c1c] transition-colors"
            >
              <dt class="text-xs md:text-sm font-medium text-zinc-400 flex items-center">Password</dt>
              <p class="mt-1 text-xs md:text-sm text-white sm:col-span-2 sm:mt-0 flex items-center justify-between">
                <span>••••••••••••</span>
                <span class="text-[11px] text-zinc-500 italic">Hidden for security</span>
              </p>
            </div>
          </dl>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import api from '@/services/api'
import { useAuth } from '@/stores/auth'
import { resolveAvatarUrl } from '@/utils/formatters'

const route = useRoute()
const { state } = useAuth()

const user = ref(null)
const isOwner = computed(() => Number(state.user?.id) === Number(user.value?.id))
const avatarUrl = computed(() => resolveAvatarUrl(user.value?.avatar))

async function loadProfile() {
  const profileId = route.params.id || state.user?.id
  if (!profileId) return
  const { data } = await api.get(`/profile/${profileId}`)
  user.value = data.profileUser
}

onMounted(loadProfile)
watch(() => route.params.id, loadProfile)
</script>
