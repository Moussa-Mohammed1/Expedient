<template>
  <div>
    <h1 class="my-4 text-center text-2xl font-bold text-white">
      <RouterLink v-if="isAuthenticated" to="/home">Expedient.</RouterLink>
      <RouterLink v-else to="/">Expedient.</RouterLink>
    </h1>
  </div>
</template>

<script setup>
import { useAuth } from '@/stores/auth'

const { isAuthenticated } = useAuth()
</script>
