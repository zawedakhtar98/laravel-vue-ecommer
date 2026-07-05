<template>
  <Navbar />
  <div class="container py-4">
    <h2 class="mb-4">Shopping Cart</h2>

    <!-- Error Alert -->
    <div
      v-if="cartStore.errorMessage"
      class="alert alert-danger alert-dismissible fade show"
      role="alert"
    >
      <i class="fas fa-exclamation-circle me-2"></i>
      <strong>Error:</strong> {{ cartStore.errorMessage }}
      <button type="button" class="btn-close" @click="cartStore.clearError()"></button>
    </div>

    <div class="row" v-if="loading">
      <div class="col-md-12 text-center py-5">
        <div class="spinner-border text-dark" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
    </div>
    <div class="row" v-else-if="cartItems.length === 0">
      <div class="col-md-12">
        <div class="card shadow">
          <div class="card-body text-center py-5">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <p class="text-muted">Your cart is empty.</p>
            <router-link to="/" class="btn btn-dark">Continue Shopping</router-link>
          </div>
        </div>
      </div>
    </div>
    <div class="row" v-else>
      <!-- Cart Items List -->
      <div class="col-md-8 col-sm-12">
        <div class="card mb-3" v-for="item in cartItems" :key="item.id">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-md-3 col-sm-4">
                <img
                  :src="item.image"
                  :alt="item.name"
                  class="img-fluid rounded"
                  style="max-height: 100px; object-fit: cover"
                />
              </div>
              <div class="col-md-5 col-sm-8">
                <h5 class="mb-1">{{ item.name }}</h5>
                <p class="text-muted mb-2">₹ {{ item.price }}</p>
                <button class="btn btn-sm btn-outline-danger" @click="removeItem(item.id)">
                  <i class="fas fa-trash"></i> Remove
                </button>
              </div>
              <div class="col-md-4 col-sm-12 mt-3 mt-md-0">
                <div class="d-flex align-items-center justify-content-md-end">
                  <button class="btn btn-outline-secondary btn-sm" @click="decrementQty(item)">
                    <i class="fas fa-minus"></i>
                  </button>
                  <span class="mx-3 fw-bold">{{ item.quantity }}</span>
                  <button class="btn btn-outline-secondary btn-sm" @click="incrementQty(item)">
                    <i class="fas fa-plus"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Order Summary -->
      <div class="col-md-4 col-sm-12">
        <div class="card">
          <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Order Summary</h5>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
              <span>Subtotal ({{ totalItems }} items)</span>
              <span>₹ {{ subtotal }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Shipping</span>
              <span>₹ {{ shippingCharge }}</span>
            </div>
            <hr />
            <div class="d-flex justify-content-between mb-3">
              <span class="fw-bold">Total</span>
              <span class="fw-bold">₹ {{ total }}</span>
            </div>
            <!-- <router-link to="/shipping" class="btn btn-dark w-100 rounded-pill">Proceed to
                            Checkout</router-link> -->
            <button class="btn btn-dark w-100 rounded-pill" @click="checkout">
              Proceed to Checkout
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import Navbar from '../components/Navbar.vue'
import { useCartStore } from '../stores/cart'
import { useRouter } from 'vue-router'

const cartStore = useCartStore()
const loading = ref(true)
const router = useRouter()

const cartItems = computed(() => cartStore.items)
const totalItems = computed(() => cartStore.totalItems)
const subtotal = computed(() => Number(cartStore.subtotal).toFixed(2))
const shippingCharge = computed(() => cartStore.shippingCharge)
const total = computed(() => Number(cartStore.total).toFixed(2))

const incrementQty = async (item) => {
  try {
    cartStore.clearError()
    await cartStore.incrementQty(item.id)
  } catch (err) {
    console.error('Stock error:', err)
    // Error is already handled and stored in cartStore.errorMessage
    // Auto-clear error after 5 seconds
    setTimeout(() => {
      cartStore.clearError()
    }, 5000)
  }
}

const decrementQty = async (item) => {
  cartStore.clearError()
  await cartStore.decrementQty(item.id)
  if (cartStore.errorMessage) {
    setTimeout(() => {
      cartStore.clearError()
    }, 5000)
  }
}

const removeItem = (id) => {
  const rest = cartStore.removeItem(id)
  console.log(rest)
}

const checkout = async () => {
  const resp = await cartStore.checkout()
  if (resp.status) {
    router.push('shipping')
  }
}

onMounted(async () => {
  loading.value = true
  await cartStore.fetchCartItems()
  loading.value = false
})
</script>

<style scoped>
.card {
  border-radius: 10px;
}

.btn-outline-danger:hover {
  color: white;
}
</style>
