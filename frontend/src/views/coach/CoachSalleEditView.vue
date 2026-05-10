<template>
  <div class="bg-black text-gray-300 min-h-screen">
    <CoachNavbar />

    <div v-if="salle" class="relative w-full min-h-[calc(100vh-72px)] px-4 sm:px-6 lg:px-10 py-8 lg:py-10">
      <div class="relative max-w-350 mx-auto">
        <form @submit.prevent="submitUpdate" class="grid grid-cols-1 xl:grid-cols-12 gap-6">
          <div
            v-if="allErrors.length"
            class="xl:col-span-12 bg-[#2a1414] border border-red-500/40 rounded-xl p-4 sm:p-5"
          >
            <div class="flex items-center gap-2 text-red-300 font-semibold text-sm mb-2">
              Please fix the following errors:
            </div>
            <ul class="list-disc list-inside text-red-200 text-xs sm:text-sm space-y-1">
              <li v-for="(err, idx) in allErrors" :key="idx">{{ err }}</li>
            </ul>
          </div>

          <div class="rounded-xl p-6 sm:p-8 xl:col-span-8">
            <h2 class="text-lg font-bold text-white mb-6 border-b border-zinc-800/50 pb-2">
              1. Basic Information
            </h2>

            <div class="space-y-6">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                  <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Salle Name
                  </label>
                  <input
                    v-model="form.name"
                    type="text"
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                  />
                </div>
                <div>
                  <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">City</label>
                  <input
                    v-model="form.city"
                    type="text"
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                  />
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">Tagline</label>
                <input
                  v-model="form.tagline"
                  type="text"
                  class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                />
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                  <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Primary Sport
                  </label>
                  <select
                    v-model="form.sport_id"
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] appearance-none"
                  >
                    <option v-for="sport in sports" :key="sport.id" :value="sport.id">
                      {{ sport.title }}
                    </option>
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Session Type
                  </label>
                  <select
                    v-model="form.sessionType"
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] appearance-none"
                  >
                    <option value="Mixed">Mixed</option>
                    <option value="Women Only">Women Only</option>
                    <option value="Men Only">Men Only</option>
                  </select>
                </div>

                <div>
                  <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">
                    Years of Existence
                  </label>
                  <input
                    v-model="form.existenceYears"
                    type="number"
                    min="0"
                    class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24]"
                  />
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wide mb-2">Description</label>
                <textarea
                  v-model="form.description"
                  rows="4"
                  class="w-full bg-[#1c1c1c] border border-zinc-700 rounded-md px-4 py-3 text-white text-sm focus:outline-none focus:border-[#FBBF24] resize-none"
                ></textarea>
              </div>
            </div>
          </div>

          <div class="bg-[#17181b] border border-zinc-800/80 rounded-xl p-6 sm:p-8 xl:col-span-4">
            <div class="flex items-center justify-between mb-6 border-b border-zinc-800/50 pb-2">
              <h2 class="text-lg font-bold text-white">2. Media</h2>
              <span class="text-xs text-zinc-500">Logo + gallery</span>
            </div>

            <div class="space-y-6">
              <div class="bg-[#1c1c1c] border border-zinc-700 rounded-md p-4">
                <div class="flex items-start justify-between gap-4 mb-4">
                  <div>
                    <p class="text-sm font-semibold text-white">Salle Logo</p>
                    <p class="text-xs text-zinc-500 mt-1">Square image recommended for the profile header.</p>
                  </div>
                  <label
                    class="inline-flex items-center gap-2 text-black bg-[#FBBF24] font-bold text-xs px-3 py-1.5 rounded-full cursor-pointer"
                  >
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    Upload
                    <input type="file" class="hidden" accept="image/*" @change="onLogoChange" />
                  </label>
                </div>

                <div class="flex items-center gap-4">
                  <div class="w-20 h-20 rounded-lg border border-zinc-700 bg-[#222222] overflow-hidden shrink-0">
                    <img
                      :src="logoPreview || resolveImageUrl(salle.logo, defaultLogoImage)"
                      :alt="`${salle.name} logo`"
                      @error="(e) => (e.target.src = defaultLogoImage)"
                      class="w-full h-full object-cover"
                    />
                  </div>
                  <div class="text-xs text-zinc-500 leading-relaxed">
                    This logo will appear on the salle profile and in compact cards.
                  </div>
                </div>
              </div>

              <div class="bg-[#1c1c1c] border border-zinc-700 rounded-md p-4">
                <div class="flex items-start justify-between gap-4 mb-4">
                  <div>
                    <p class="text-sm font-semibold text-white">Background Image</p>
                    <p class="text-xs text-zinc-500 mt-1">
                      Wide image used for the salle banner and cover sections.
                    </p>
                  </div>
                  <label
                    class="inline-flex items-center gap-2 text-black bg-[#FBBF24] font-bold text-xs px-3 py-1.5 rounded-full cursor-pointer"
                  >
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    Upload
                    <input type="file" class="hidden" accept="image/*" @change="onBackgroundChange" />
                  </label>
                </div>

                <div class="flex items-center gap-4">
                  <div class="w-28 h-20 rounded-lg border border-zinc-700 bg-[#222222] overflow-hidden shrink-0">
                    <img
                      :src="backgroundPreview || resolveImageUrl(salle.background, defaultBackgroundImage)"
                      :alt="`${salle.name} background`"
                      @error="(e) => (e.target.src = defaultBackgroundImage)"
                      class="w-full h-full object-cover"
                    />
                  </div>
                  <div class="text-xs text-zinc-500 leading-relaxed">
                    This background will be used as the main visual cover for the salle.
                  </div>
                </div>
              </div>

              <div>
                <div class="flex items-center justify-between mb-3">
                  <h3 class="text-sm font-semibold text-white uppercase tracking-wide">Photo Gallery</h3>
                  <span class="text-xs text-zinc-500">Max 5 images</span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div
                    v-for="gallery in remainingGalleries"
                    :key="gallery.id"
                    class="relative h-28 bg-[#1c1c1c] rounded-md border border-zinc-700 overflow-hidden"
                  >
                    <img
                      :src="resolveImageUrl(gallery.content, defaultBackgroundImage)"
                      :alt="`${salle.name} gallery`"
                      @error="(e) => (e.target.src = defaultBackgroundImage)"
                      class="w-full h-full object-cover"
                    />
                    <button
                      type="button"
                      @click="markGalleryRemoval(gallery.id)"
                      class="absolute top-1 right-1 bg-black/80 text-white w-6 h-6 rounded-full text-xs flex items-center justify-center border border-zinc-700"
                      aria-label="Remove gallery image"
                    >
                      <i class="fa-solid fa-xmark"></i>
                    </button>
                  </div>

                  <div
                    v-for="(preview, idx) in galleryPreviews"
                    :key="`new-${idx}`"
                    class="relative h-28 bg-[#1c1c1c] rounded-md border border-zinc-700 overflow-hidden"
                  >
                    <img :src="preview" alt="Gallery preview" class="w-full h-full object-cover" />
                  </div>

                  <label
                    v-if="remainingGalleries.length < 5"
                    class="h-28 bg-[#1c1c1c] rounded-md border border-zinc-700 flex flex-col items-center justify-center text-zinc-500 cursor-pointer hover:border-[#FBBF24] hover:text-white transition-colors"
                  >
                    <i class="fa-solid fa-cloud-arrow-up text-xl mb-1"></i>
                    <span class="text-[10px] font-bold uppercase tracking-wide">Upload Images</span>
                    <span class="text-[10px] text-zinc-600 uppercase tracking-wide">Up to 5</span>
                    <input type="file" class="hidden" multiple accept="image/*" @change="onGalleriesChange" />
                  </label>
                </div>

                <p class="mt-3 text-xs text-zinc-500">{{ galleryHint }}</p>
              </div>
            </div>
          </div>

          <div class="bg-[#17181b] border border-zinc-800/80 rounded-xl p-6 sm:p-8 xl:col-span-12">
            <h2 class="text-lg font-bold text-white mb-6 border-b border-zinc-800/50 pb-2">
              3. Amenities & Services
            </h2>

            <div v-if="services.length" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <label
                v-for="service in services"
                :key="service.id"
                class="flex items-center gap-3 bg-[#1c1c1c] border border-zinc-700 p-3 rounded-md cursor-pointer"
              >
                <input type="checkbox" :value="service.id" v-model="selectedServices" />
                <span class="text-sm text-zinc-300 font-medium">{{ service.title }}</span>
              </label>
            </div>
            <p v-else class="text-white text-center">empty, plateform under dev</p>
          </div>

          <div class="bg-[#17181b] border border-zinc-800/80 rounded-xl p-6 sm:p-8 xl:col-span-7">
            <h2 class="text-lg font-bold text-white mb-6 border-b border-zinc-800/50 pb-2">
              4. Operating Hours
            </h2>

            <div class="space-y-4">
              <div
                v-for="day in days"
                :key="day.key"
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#1c1c1c] border border-zinc-700 p-4 rounded-md"
                :class="{ 'opacity-60': !horaires[day.key].isOpen }"
              >
                <span
                  class="w-24 text-sm font-bold uppercase tracking-wide"
                  :class="horaires[day.key].isOpen ? 'text-white' : 'text-zinc-500'"
                >
                  {{ day.label }}
                </span>

                <div v-if="horaires[day.key].isOpen" class="flex items-center gap-3">
                  <input
                    v-model="horaires[day.key].open"
                    type="time"
                    class="bg-[#222222] border border-zinc-700 rounded-md px-3 py-2 text-sm text-white focus:outline-none focus:border-[#FBBF24]"
                  />
                  <span class="text-zinc-500 text-xs">TO</span>
                  <input
                    v-model="horaires[day.key].close"
                    type="time"
                    class="bg-[#222222] border border-zinc-700 rounded-md px-3 py-2 text-sm text-white focus:outline-none focus:border-[#FBBF24]"
                  />
                </div>

                <div v-else class="flex items-center gap-3">
                  <span class="text-xs font-bold text-[#ff5520] uppercase tracking-wider px-4">Closed</span>
                </div>

                <button
                  type="button"
                  @click="toggleDay(day.key)"
                  class="text-xs font-medium text-zinc-400 underline"
                >
                  {{ horaires[day.key].isOpen ? 'Close Day' : 'Set Hours' }}
                </button>
              </div>
            </div>
          </div>

          <div class="bg-[#17181b] border border-zinc-800/80 rounded-xl p-6 sm:p-8 xl:col-span-5">
            <div class="flex items-center justify-between mb-6 border-b border-zinc-800/50 pb-2">
              <h2 class="text-lg font-bold text-white">5. Equipment Inventory</h2>
              <button
                type="button"
                @click="equipmentModalOpen = true"
                class="text-black bg-[#FBBF24] font-bold text-xs px-3 py-1.5 rounded-full"
              >
                + Add Item
              </button>
            </div>

            <div class="space-y-4">
              <div
                v-for="(item, idx) in selectedEquipments"
                :key="item.equipment_id"
                class="bg-[#1c1c1c] border border-zinc-700 rounded-md p-4 flex flex-col sm:flex-row sm:items-center gap-4"
              >
                <div class="w-14 h-14 rounded-md border border-zinc-700 overflow-hidden bg-[#222222] shrink-0">
                  <img
                    :src="resolveImageUrl(findEquipment(item.equipment_id)?.image, defaultEquipmentImage)"
                    :alt="findEquipment(item.equipment_id)?.name || 'Equipment'"
                    @error="(e) => (e.target.src = defaultEquipmentImage)"
                    class="w-full h-full object-cover"
                  />
                </div>
                <div class="flex-1">
                  <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Equipment</label>
                  <p class="text-sm text-white font-medium">
                    {{ findEquipment(item.equipment_id)?.name || 'Unknown equipment' }}
                  </p>
                </div>
                <div class="sm:w-1/3">
                  <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Condition</label>
                  <select
                    v-model="item.condition"
                    class="w-full bg-[#222222] border border-zinc-700 rounded-md px-3 py-1.5 text-white text-sm focus:outline-none focus:border-[#FBBF24] appearance-none"
                  >
                    <option value="excellent">Excellent</option>
                    <option value="good">Good</option>
                    <option value="fair">Fair</option>
                    <option value="needs_repair">Needs Repair</option>
                  </select>
                </div>
                <div class="pt-4 sm:pt-0">
                  <button
                    type="button"
                    @click="selectedEquipments.splice(idx, 1)"
                    class="text-zinc-500 w-8 h-8 flex items-center justify-center rounded-full border border-zinc-700 bg-[#222222]"
                  >
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </div>
            </div>

            <div v-if="!selectedEquipments.length" class="text-xs text-zinc-500">
              No equipment selected yet.
            </div>
          </div>

          <div
            class="xl:col-span-12 sticky bottom-0 z-20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-4 pb-3 bg-[#101113]/95 backdrop-blur-md border-t border-zinc-800/70"
          >
            <RouterLink
              to="/coach/salles"
              class="bg-transparent border border-zinc-700 text-zinc-300 text-sm font-bold py-3 px-6 rounded-full"
            >
              Cancel
            </RouterLink>
            <button
              type="submit"
              :disabled="saving"
              class="bg-yellow-500 active:scale-95 duration-300 text-black text-sm font-bold py-3 px-8 rounded-full flex items-center justify-center gap-2 disabled:opacity-50"
            >
              {{ saving ? 'Saving...' : 'Save All Changes' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <div
      v-if="equipmentModalOpen"
      @click.self="equipmentModalOpen = false"
      class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm px-4 py-6 sm:py-10 overflow-y-auto"
    >
      <div class="max-w-4xl mx-auto bg-[#17181b] border border-zinc-800 rounded-xl p-5 sm:p-6">
        <div class="flex items-center justify-between mb-5 border-b border-zinc-800 pb-3">
          <h3 class="text-lg font-bold text-white">Select Equipment</h3>
          <button
            type="button"
            @click="equipmentModalOpen = false"
            class="w-8 h-8 rounded-full border border-zinc-700 text-zinc-400 hover:text-white flex items-center justify-center"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <button
            v-for="equipment in equipments"
            :key="equipment.id"
            type="button"
            :disabled="isEquipmentSelected(equipment.id)"
            @click="pickEquipment(equipment.id)"
            class="text-left bg-[#1c1c1c] border border-zinc-700 rounded-md p-3 transition-colors"
            :class="isEquipmentSelected(equipment.id) ? 'opacity-50 cursor-not-allowed' : 'hover:border-[#FBBF24]'"
          >
            <div class="w-full h-28 rounded-md overflow-hidden bg-[#222222] border border-zinc-700 mb-3">
              <img
                :src="resolveImageUrl(equipment.image, defaultEquipmentImage)"
                :alt="equipment.name"
                @error="(e) => (e.target.src = defaultEquipmentImage)"
                class="w-full h-full object-cover"
              />
            </div>
            <p class="text-sm font-semibold text-white">{{ equipment.name }}</p>
            <p class="text-xs text-zinc-500 mt-1">
              {{ isEquipmentSelected(equipment.id) ? 'Already selected' : 'Click to select' }}
            </p>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import CoachNavbar from '@/components/CoachNavbar.vue'
import api from '@/services/api'
import { useNotifications } from '@/stores/notifications'
import { formatTimeHm, resolveImageUrl } from '@/utils/formatters'

const route = useRoute()
const router = useRouter()
const { notifySuccess, handleApiError } = useNotifications()

const defaultBackgroundImage = '/assets/images/salle_default.jpeg'
const defaultLogoImage = '/assets/images/salle_logo_default.jpeg'
const defaultEquipmentImage = '/assets/images/equipment_default.jpeg'

const days = [
  { key: 'monday', label: 'Monday' },
  { key: 'tuesday', label: 'Tuesday' },
  { key: 'wednesday', label: 'Wednesday' },
  { key: 'thursday', label: 'Thursday' },
  { key: 'friday', label: 'Friday' },
  { key: 'saturday', label: 'Saturday' },
  { key: 'sunday', label: 'Sunday' },
]

const salle = ref(null)
const sports = ref([])
const services = ref([])
const equipments = ref([])

const form = reactive({
  name: '',
  city: '',
  tagline: '',
  sport_id: '',
  sessionType: 'Mixed',
  existenceYears: '',
  description: '',
})

const selectedServices = ref([])
const selectedEquipments = ref([])
const horaires = reactive({
  monday: { isOpen: false, open: '', close: '' },
  tuesday: { isOpen: false, open: '', close: '' },
  wednesday: { isOpen: false, open: '', close: '' },
  thursday: { isOpen: false, open: '', close: '' },
  friday: { isOpen: false, open: '', close: '' },
  saturday: { isOpen: false, open: '', close: '' },
  sunday: { isOpen: false, open: '', close: '' },
})

const logoFile = ref(null)
const logoPreview = ref('')
const backgroundFile = ref(null)
const backgroundPreview = ref('')
const galleryFiles = ref([])
const galleryPreviews = ref([])
const removeGalleryIds = ref([])
const galleryHint = ref('Choose up to 5 images. New selections preview instantly.')

const equipmentModalOpen = ref(false)
const saving = ref(false)
const errors = ref({})

const allErrors = computed(() => Object.values(errors.value).flat())
const remainingGalleries = computed(() =>
  (salle.value?.galleries || []).filter((g) => !removeGalleryIds.value.includes(g.id))
)

onMounted(async () => {
  const { data } = await api.get(`/coach/salles/${route.params.id}/edit`)
  salle.value = data.salle
  sports.value = data.sports || []
  services.value = data.services || []
  equipments.value = data.equipments || []

  form.name = salle.value.name || ''
  form.city = salle.value.city || ''
  form.tagline = salle.value.tagline || ''
  form.sport_id = salle.value.sport_id || ''
  form.sessionType = salle.value.sessionType || 'Mixed'
  form.existenceYears = salle.value.existenceYears ?? ''
  form.description = salle.value.description || ''

  selectedServices.value = (salle.value.services || []).map((s) => s.id)
  selectedEquipments.value = (salle.value.equipments || []).map((eq) => ({
    equipment_id: eq.id,
    condition: eq.pivot?.condition || 'good',
  }))

  for (const h of salle.value.horaires || []) {
    const key = String(h.day).toLowerCase()
    if (horaires[key]) {
      const open = formatTimeHm(h.openHour)
      const close = formatTimeHm(h.closeHour)
      horaires[key].open = open
      horaires[key].close = close
      horaires[key].isOpen = Boolean(open && close)
    }
  }
})

function onLogoChange(event) {
  const file = event.target.files?.[0]
  if (!file) return
  logoFile.value = file
  logoPreview.value = URL.createObjectURL(file)
}

function onBackgroundChange(event) {
  const file = event.target.files?.[0]
  if (!file) return
  backgroundFile.value = file
  backgroundPreview.value = URL.createObjectURL(file)
}

function onGalleriesChange(event) {
  const available = Math.max(0, 5 - remainingGalleries.value.length)
  const rawFiles = Array.from(event.target.files || [])
  const chosen = rawFiles.slice(0, available)
  galleryFiles.value = chosen
  galleryPreviews.value = chosen.map((file) => URL.createObjectURL(file))

  if (!available) {
    galleryHint.value = 'This gallery already has 5 images.'
  } else if (chosen.length < rawFiles.length) {
    galleryHint.value = `Only ${available} new image${available === 1 ? '' : 's'} can be added. Maximum 5 images total.`
  } else {
    galleryHint.value = 'Choose up to 5 images. New selections preview instantly.'
  }
}

function markGalleryRemoval(galleryId) {
  removeGalleryIds.value.push(galleryId)
}

function toggleDay(dayKey) {
  const slot = horaires[dayKey]
  if (slot.isOpen) {
    slot.isOpen = false
    slot.open = ''
    slot.close = ''
  } else {
    slot.isOpen = true
    if (!slot.open) slot.open = '06:00'
    if (!slot.close) slot.close = '22:00'
  }
}

function findEquipment(id) {
  return equipments.value.find((e) => Number(e.id) === Number(id))
}

function isEquipmentSelected(id) {
  return selectedEquipments.value.some((e) => Number(e.equipment_id) === Number(id))
}

function pickEquipment(id) {
  if (isEquipmentSelected(id)) return
  selectedEquipments.value.push({ equipment_id: id, condition: 'good' })
  equipmentModalOpen.value = false
}

async function submitUpdate() {
  saving.value = true
  errors.value = {}
  try {
    const fd = new FormData()
    fd.append('_method', 'PUT')
    fd.append('name', form.name)
    fd.append('city', form.city)
    if (form.tagline) fd.append('tagline', form.tagline)
    if (form.description) fd.append('description', form.description)
    if (form.sessionType) fd.append('sessionType', form.sessionType)
    fd.append('sport_id', String(form.sport_id))
    if (form.existenceYears !== '' && form.existenceYears !== null) {
      fd.append('existenceYears', String(form.existenceYears))
    }

    if (logoFile.value) fd.append('logo', logoFile.value)
    if (backgroundFile.value) fd.append('background', backgroundFile.value)
    galleryFiles.value.forEach((file) => fd.append('galleries[]', file))
    removeGalleryIds.value.forEach((id) => fd.append('remove_gallery_ids[]', String(id)))

    selectedServices.value.forEach((id) => fd.append('services[]', String(id)))

    selectedEquipments.value.forEach((item, idx) => {
      fd.append(`equipment[${idx}][equipment_id]`, String(item.equipment_id))
      fd.append(`equipment[${idx}][condition]`, item.condition)
    })

    for (const day of days) {
      const slot = horaires[day.key]
      fd.append(`horaires[${day.key}][open]`, slot.isOpen ? slot.open : '')
      fd.append(`horaires[${day.key}][close]`, slot.isOpen ? slot.close : '')
    }

    const { data } = await api.post(`/coach/salles/${salle.value.id}`, fd)
    notifySuccess(data.message || 'Salle updated successfully.')
    router.push('/coach/salles')
  } catch (err) {
    if (err.response?.status === 422 && err.response.data?.errors) {
      errors.value = err.response.data.errors
    }
    handleApiError(err)
  } finally {
    saving.value = false
  }
}
</script>
