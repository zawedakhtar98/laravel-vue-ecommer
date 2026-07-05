<template>
  <Navbar />
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="mb-4">
          <span class="badge bg-dark-subtle text-dark border">Step 3 of 3</span>
          <h2 class="mt-3 mb-1">Payment</h2>
          <p class="text-muted mb-0">Choose a payment method and complete your order.</p>
        </div>

        <div class="row g-4">
          <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
              <div class="card-body p-4">
                <h5 class="mb-3">Select payment method</h5>
                <div class="list-group mb-4">
                  <label
                    class="list-group-item list-group-item-action d-flex gap-3 align-items-start"
                  >
                    <input
                      class="form-check-input mt-1"
                      type="radio"
                      value="card"
                      v-model="paymentMethod"
                    />
                    <span>
                      <strong>Credit / Debit Card</strong>
                      <div class="small text-muted">Pay securely with your card details.</div>
                    </span>
                  </label>
                  <label
                    class="list-group-item list-group-item-action d-flex gap-3 align-items-start"
                  >
                    <input
                      class="form-check-input mt-1"
                      type="radio"
                      value="upi"
                      v-model="paymentMethod"
                    />
                    <span>
                      <strong>UPI</strong>
                      <div class="small text-muted">Use your UPI ID to complete payment.</div>
                    </span>
                  </label>
                  <label
                    class="list-group-item list-group-item-action d-flex gap-3 align-items-start"
                  >
                    <input
                      class="form-check-input mt-1"
                      type="radio"
                      value="cod"
                      v-model="paymentMethod"
                    />
                    <span>
                      <strong>Cash on Delivery</strong>
                      <div class="small text-muted">Pay when your order arrives.</div>
                    </span>
                  </label>
                </div>

                <form @submit.prevent="handlePayment">
                  <div v-if="paymentMethod === 'card'" class="row g-3">
                    <div class="col-12">
                      <label class="form-label fw-semibold">Card number</label>
                      <input
                        v-model="cardNumber"
                        type="text"
                        class="form-control form-control-lg"
                        placeholder="1234 5678 9012 3456"
                      />
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">Expiry</label>
                      <input
                        v-model="cardExpiry"
                        type="text"
                        class="form-control form-control-lg"
                        placeholder="MM/YY"
                      />
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">CVV</label>
                      <input
                        v-model="cardCvv"
                        type="password"
                        class="form-control form-control-lg"
                        placeholder="123"
                      />
                    </div>
                  </div>

                  <div v-else-if="paymentMethod === 'upi'" class="row g-3">
                    <div class="col-12">
                      <label class="form-label fw-semibold">UPI ID</label>
                      <input
                        v-model="upiId"
                        type="text"
                        class="form-control form-control-lg"
                        placeholder="name@upi"
                      />
                    </div>
                  </div>

                  <div v-if="paymentMethod === 'cod'" class="alert alert-light border mt-3 mb-0">
                    Cash on delivery will be confirmed at the time of delivery.
                  </div>

                  <div v-if="paymentError" class="alert alert-danger py-2 mt-3 mb-0">
                    {{ paymentError }}
                  </div>

                  <div v-if="paymentMessage" class="alert alert-success py-2 mt-3 mb-0">
                    {{ paymentMessage }}
                  </div>

                  <div class="d-flex flex-wrap gap-2 mt-4">
                    <router-link to="/shipping" class="btn btn-outline-dark rounded-pill px-4"
                      >Back to Shipping</router-link
                    >
                    <button
                      type="submit"
                      class="btn btn-dark rounded-pill px-4"
                      :disabled="isProcessing"
                    >
                      {{ isProcessing ? 'Processing...' : 'Pay now' }}
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-3">
              <div class="card-header bg-dark text-white rounded-top-4">
                <h5 class="mb-0">Order Summary</h5>
              </div>
              <div class="card-body p-4">
                <div v-if="selectedShippingAddress" class="mb-3 p-3 border rounded-3 bg-light">
                  <h6 class="mb-2">Shipping to</h6>
                  <div>{{ selectedShippingAddress.name }}</div>
                  <div class="small text-muted">
                    {{ selectedShippingAddress.address_line_1 }}
                    {{ selectedShippingAddress.address_line_2 }}
                  </div>
                  <div class="small text-muted">
                    {{ selectedShippingAddress.city }}, {{ selectedShippingAddress.state }} -
                    {{ selectedShippingAddress.pincode }}
                  </div>
                  <div class="small text-muted">{{ selectedShippingAddress.phone }}</div>
                </div>

                <div class="d-flex justify-content-between mb-2">
                  <span>Subtotal</span>
                  <span>₹ {{ subtotal }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span>Shipping</span>
                  <span>₹ {{ shipping }}</span>
                </div>
                <hr />
                <div class="d-flex justify-content-between mb-3">
                  <span class="fw-bold">Total</span>
                  <span class="fw-bold">₹ {{ total }}</span>
                </div>
                <p class="text-muted small mb-0">Your order will be confirmed after payment.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../components/Navbar.vue'
import { useCartStore } from '../stores/cart.js'
import { useCheckoutStore } from '../stores/checkoutStore.js'
import { makePayment } from '@/services/customer/PaymentService'

const router = useRouter()
const cartStore = useCartStore()
const checkoutStore = useCheckoutStore()
const paymentMethod = ref('card')
const cardNumber = ref('')
const cardExpiry = ref('')
const cardCvv = ref('')
const upiId = ref('')
const paymentMessage = ref('')
const paymentError = ref('')
const isProcessing = ref(false)

const subtotal = computed(() => Number(cartStore.subtotal).toFixed(2))
const shipping = computed(() => cartStore.shippingCharge)
const total = computed(() => Number(cartStore.total).toFixed(2))
const selectedShippingAddress = computed(() => checkoutStore.selectedShippingAddress)
const shippingId = computed(() => checkoutStore.shippingId)

const ConfirmOrder = async () => {
  const payload = {
    shipping_address_id: shippingId.value,
    payment_method: paymentMethod.value,
  }
  return await makePayment(payload)
}

const handlePayment = async () => {
  paymentError.value = ''
  paymentMessage.value = ''

  if (paymentMethod.value === 'card') {
    if (!cardNumber.value.trim() || !cardExpiry.value.trim() || !cardCvv.value.trim()) {
      paymentError.value = 'Please fill in all card details.'
      return
    }
  }

  if (!selectedShippingAddress.value) {
    paymentError.value = 'Please select a shipping address before payment.'
    return
  }

  if (paymentMethod.value === 'upi' && !upiId.value.trim()) {
    paymentError.value = 'Please enter your UPI ID.'
    return
  }

  isProcessing.value = true

  try {
    const orderRes = await ConfirmOrder()
    if (orderRes?.data?.status) {
      paymentMessage.value = 'Payment successful. Your order is being confirmed.'
      window.location.href = '/'
    } else {
      if (orderRes?.response?.data) {
        paymentError.value =
          orderRes?.response?.data?.message || 'Payment failed. Please try again.'
        // return false;
        window.location.href = '/cart'
      }
    }
  } finally {
    isProcessing.value = false
  }
}

onMounted(() => {
  if (!selectedShippingAddress.value) {
    router.push('/shipping')
    return
  }
})
</script>

<style>
body {
  background: #80808008;
}

.card {
  border-radius: 1rem;
}

.form-control-lg {
  border-radius: 0.85rem;
}

.badge {
  border-radius: 999px;
}

.list-group-item {
  border-left: 0;
  border-right: 0;
}
</style>
