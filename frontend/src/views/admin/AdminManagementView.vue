<template>
  <div class="bg-black text-gray-300 min-h-screen overflow-x-hidden">
    <AdminSidebar />

    <main class="flex-1 p-6 pt-24 lg:p-10 lg:ml-64">
      <div class="mb-7 border-b border-zinc-800/80 pb-5">
        <h2 class="text-xl font-bold text-white tracking-tight">System Data Overview</h2>
        <p class="text-zinc-400 text-sm mt-1">
          Select a resource category below to add, edit, or remove global taxonomies.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl flex flex-col h-100">
          <div class="p-5 border-b border-zinc-800/50 flex items-center justify-between shrink-0">
            <h3 class="text-white font-bold text-lg flex items-center gap-3">Sports Categories</h3>
            <span class="bg-[#1c1c1c] text-zinc-400 text-xs font-bold px-3 py-1.5 rounded-lg border border-zinc-700">
              {{ sportsCount }} Active
            </span>
          </div>

          <div
            class="flex-1 overflow-y-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden p-5 space-y-2.5"
          >
            <template v-if="recentSports.length">
              <div
                v-for="sport in recentSports"
                :key="sport.id"
                class="bg-[#1c1c1c] border border-zinc-800/50 rounded-xl p-3.5 flex items-center justify-between"
              >
                <span class="text-zinc-300 font-medium text-sm flex items-center gap-2">
                  <i class="fa-solid text-zinc-500" :class="sport.icon || 'fa-person-running'"></i>
                  {{ sport.title }}
                </span>
              </div>
            </template>
            <div v-else class="bg-[#1c1c1c] border border-zinc-800/50 rounded-xl p-3.5 text-zinc-500 text-sm">
              No sports available.
            </div>
          </div>

          <div class="p-5 pt-0 shrink-0">
            <RouterLink
              to="/admin/management/sports"
              class="w-full bg-[#1c1c1c] border border-zinc-700 hover:bg-[#FBBF24] hover:text-black hover:border-[#FBBF24] text-white font-bold py-3 rounded-xl transition-colors flex justify-center items-center gap-2"
            >
              Manage Sports <i class="fa-solid fa-arrow-right text-sm"></i>
            </RouterLink>
          </div>
        </div>

        <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl flex flex-col h-100">
          <div class="p-5 border-b border-zinc-800/50 flex items-center justify-between shrink-0">
            <h3 class="text-white font-bold text-lg flex items-center gap-3">Facility Services</h3>
            <span class="bg-[#1c1c1c] text-zinc-400 text-xs font-bold px-3 py-1.5 rounded-lg border border-zinc-700">
              {{ servicesCount }} Active
            </span>
          </div>

          <div
            class="flex-1 overflow-y-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden p-5 space-y-2.5"
          >
            <template v-if="recentServices.length">
              <div
                v-for="service in recentServices"
                :key="service.id"
                class="bg-[#1c1c1c] border border-zinc-800/50 rounded-xl p-3.5 flex items-center justify-between"
              >
                <span class="text-zinc-300 font-medium text-sm">{{ service.title }}</span>
              </div>
            </template>
            <div v-else class="bg-[#1c1c1c] border border-zinc-800/50 rounded-xl p-3.5 text-zinc-500 text-sm">
              No services available.
            </div>
          </div>

          <div class="p-5 pt-0 shrink-0">
            <RouterLink
              to="/admin/management/services"
              class="w-full bg-[#1c1c1c] border border-zinc-700 hover:bg-[#d1fa48] hover:text-black hover:border-[#d1fa48] text-white font-bold py-3 rounded-xl transition-colors flex justify-center items-center gap-2"
            >
              Manage Services <i class="fa-solid fa-arrow-right text-sm"></i>
            </RouterLink>
          </div>
        </div>

        <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl flex flex-col h-100">
          <div class="p-5 border-b border-zinc-800/50 flex items-center justify-between shrink-0">
            <h3 class="text-white font-bold text-lg flex items-center gap-3">Coach Specialties</h3>
            <span class="bg-[#1c1c1c] text-zinc-400 text-xs font-bold px-3 py-1.5 rounded-lg border border-zinc-700">
              {{ specialitiesCount }} Active
            </span>
          </div>

          <div
            class="flex-1 overflow-y-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden p-5 space-y-2.5"
          >
            <template v-if="recentSpecialities.length">
              <div
                v-for="speciality in recentSpecialities"
                :key="speciality.id"
                class="bg-[#1c1c1c] border border-zinc-800/50 rounded-xl p-3.5 flex items-center justify-between"
              >
                <span class="text-zinc-300 font-medium text-sm">{{ speciality.title }}</span>
              </div>
            </template>
            <div v-else class="bg-[#1c1c1c] border border-zinc-800/50 rounded-xl p-3.5 text-zinc-500 text-sm">
              No specialities available.
            </div>
          </div>

          <div class="p-5 pt-0 shrink-0">
            <RouterLink
              to="/admin/management/specialities"
              class="w-full bg-[#1c1c1c] border border-zinc-700 hover:bg-white hover:text-black hover:border-white text-white font-bold py-3 rounded-xl transition-colors flex justify-center items-center gap-2"
            >
              Manage Specialties <i class="fa-solid fa-arrow-right text-sm"></i>
            </RouterLink>
          </div>
        </div>

        <div class="bg-[#111111] border border-zinc-800/80 rounded-2xl flex flex-col h-100">
          <div class="p-5 border-b border-zinc-800/50 flex items-center justify-between shrink-0">
            <h3 class="text-white font-bold text-lg flex items-center gap-3">Equipment Inventory</h3>
            <span class="bg-[#1c1c1c] text-zinc-400 text-xs font-bold px-3 py-1.5 rounded-lg border border-zinc-700">
              {{ equipmentsCount }} Active
            </span>
          </div>

          <div
            class="flex-1 overflow-y-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden p-5 space-y-2.5"
          >
            <template v-if="recentEquipments.length">
              <div
                v-for="equipment in recentEquipments"
                :key="equipment.id"
                class="bg-[#1c1c1c] border border-zinc-800/50 rounded-xl p-3.5 flex items-center gap-3"
              >
                <div
                  class="w-8 h-8 rounded bg-zinc-800 overflow-hidden shrink-0 border border-zinc-700 flex items-center justify-center text-zinc-600"
                >
                  <img
                    v-if="equipment.image"
                    :src="resolveImageUrl(equipment.image, '')"
                    :alt="equipment.name"
                    class="w-full h-full object-cover"
                  />
                  <i v-else class="fa-solid fa-image"></i>
                </div>
                <div class="flex flex-col min-w-0">
                  <span class="text-zinc-300 font-medium text-sm truncate">{{ equipment.name }}</span>
                  <span class="text-zinc-500 text-[10px] uppercase tracking-wider">
                    {{ categoryLabels[equipment.category] || equipment.category || 'general' }}
                  </span>
                </div>
              </div>
            </template>
            <div v-else class="bg-[#1c1c1c] border border-zinc-800/50 rounded-xl p-3.5 text-zinc-500 text-sm">
              No equipment available.
            </div>
          </div>

          <div class="p-5 pt-0 shrink-0">
            <RouterLink
              to="/admin/management/equipments"
              class="w-full bg-[#1c1c1c] border border-zinc-700 hover:bg-[#ff5520] hover:text-white hover:border-[#ff5520] text-white font-bold py-3 rounded-xl transition-colors flex justify-center items-center gap-2"
            >
              Manage Equipment <i class="fa-solid fa-arrow-right text-sm"></i>
            </RouterLink>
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
import { resolveImageUrl } from '@/utils/formatters'

const sportsCount = ref(0)
const servicesCount = ref(0)
const specialitiesCount = ref(0)
const equipmentsCount = ref(0)
const recentSports = ref([])
const recentServices = ref([])
const recentSpecialities = ref([])
const recentEquipments = ref([])
const categoryLabels = ref({})

onMounted(async () => {
  const { data } = await api.get('/admin/management')
  sportsCount.value = data.sportsCount || 0
  servicesCount.value = data.servicesCount || 0
  specialitiesCount.value = data.specialitiesCount || 0
  equipmentsCount.value = data.equipmentsCount || 0
  recentSports.value = data.recentSports || []
  recentServices.value = data.recentServices || []
  recentSpecialities.value = data.recentSpecialities || []
  recentEquipments.value = data.recentEquipments || []
  categoryLabels.value = data.categoryLabels || {}
})
</script>
