<template>
  <div>
    <div id="popup">
      <div
        v-if="state.message"
        class="fixed top-5 right-5 bg-yellow-500 text-black text-sm sm:text-base px-4 py-2 rounded shadow z-50"
      >
        {{ state.message }}
      </div>
    </div>

    <div
      v-if="state.validation"
      id="validation-notification"
      class="fixed top-6 z-50 left-1/2 text-sm sm:text-lg -translate-x-1/2
             bg-red-900/80 text-red-100 px-7 py-3 rounded-full shadow-lg
             backdrop-blur-md border border-red-300/30 max-w-[90vw] whitespace-nowrap overflow-hidden text-ellipsis
             transition-all duration-700 ease-in-out"
      :class="state.visible.validation ? 'opacity-100 translate-y-0 pointer-events-auto' : 'opacity-0 -translate-y-5 pointer-events-none'"
    >
      {{ state.validation }}
    </div>

    <div
      v-if="state.success"
      id="success-notification"
      class="fixed top-6 z-50 left-1/2 text-sm sm:text-lg -translate-x-1/2
             bg-yellow-500 backdrop-blur-sm text-black font-semibold px-7 py-3 rounded-full shadow-lg
             border border-white/10 transition-all duration-700 ease-in-out truncate"
      :class="state.visible.success ? 'opacity-100 translate-y-0 pointer-events-auto' : 'opacity-0 -translate-y-5 pointer-events-none'"
    >
      {{ state.success }}
    </div>

    <div
      v-if="state.error"
      id="error-notification"
      class="fixed top-6 w-fit z-50 left-1/2 text-sm sm:text-lg -translate-x-1/2
             bg-red-900/80 text-red-100 px-7 py-3 rounded-full shadow-lg
             backdrop-blur-md border border-red-300/30
             transition-all duration-700 ease-in-out"
      :class="state.visible.error ? 'opacity-100 translate-y-0 pointer-events-auto' : 'opacity-0 -translate-y-5 pointer-events-none'"
    >
      {{ state.error }}
    </div>
  </div>
</template>

<script setup>
import { useNotifications } from '@/stores/notifications'

const { state } = useNotifications()
</script>
