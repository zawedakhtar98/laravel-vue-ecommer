<template>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">MyShop</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <router-link to="/" class="nav-link">Home</router-link>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Contact</a>
          </li>
          <li class="nav-item" v-if="!isLogin">
            <router-link to="/login" class="nav-link">Login</router-link>
          </li>
          <li class="nav-item" v-else-if="isLogin">
            <a class="nav-link" href="#" @click.prevent="logout">Logout</a>
          </li>
        </ul>
        <div class="d-flex align-items-center">
          <router-link to="/cart" class="btn btn-outline-light position-relative">
            <i class="bi bi-cart"></i> Cart
            <span
              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
            >
              {{ cartCount }}
            </span>
          </router-link>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useCartStore } from '../stores/cart'
import { useAuthStore } from '../stores/auth'

const cartStore = useCartStore()
const authStore = useAuthStore()
const cartCount = computed(() => cartStore.totalItems)
const isLogin = computed(() => authStore.isLogin)

const logout = async () => {
  await authStore.logout()
}

onMounted(async () => {
  console.log('isLogin')
  console.log(isLogin.value)
})
</script>

<style scoped>
.navbar {
  padding: 0.75rem 0;
}

.nav-link {
  margin-right: 1rem;
}

.btn-outline-light {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}
</style>
