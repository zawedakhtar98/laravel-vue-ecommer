<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from './customer/stores/auth'
const authStore = useAuthStore()

onMounted(() => {
  authStore.checkAuth()
})
</script>

<template>
  <router-view></router-view>
</template>

<style scoped></style>
