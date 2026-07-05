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
                  <label class="list-group-item list-group-item-action d-flex gap-3 align-items-start">
                    <input class="form-check-input mt-1" type="radio" value="card" v-model="paymentMethod" />
                    <span>
                      <strong>Credit / Debit Card</strong>
                      <div class="small text-muted">Pay securely with your card details.</div>
                    </span>
                  </label>
                  <label class="list-group-item list-group-item-action d-flex gap-3 align-items-start">
                    <input class="form-check-input mt-1" type="radio" value="upi" v-model="paymentMethod" />
                    <span>
                      <strong>UPI</strong>
                      <div class="small text-muted">Use your UPI ID to complete payment.</div>
                    </span>
                  </label>
                  <label class="list-group-item list-group-item-action d-flex gap-3 align-items-start">
                    <input class="form-check-input mt-1" type="radio" value="cod" v-model="paymentMethod" />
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
                      <input v-model="cardNumber" type="text" class="form-control form-control-lg"
                        placeholder="1234 5678 9012 3456" />
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">Expiry</label>
                      <input v-model="cardExpiry" type="text" class="form-control form-control-lg"
                        placeholder="MM/YY" />
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">CVV</label>
                      <input v-model="cardCvv" type="password" class="form-control form-control-lg" placeholder="123" />
                    </div>
                  </div>

                  <div v-else-if="paymentMethod === 'upi'" class="row g-3">
                    <div class="col-12">
                      <label class="form-label fw-semibold">UPI ID</label>
                      <input v-model="upiId" type="text" class="form-control form-control-lg" placeholder="name@upi" />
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
                    <router-link to="/shipping" class="btn btn-outline-dark rounded-pill px-4">Back to
                      Shipping</router-link>
                    <button type="submit" class="btn btn-dark rounded-pill px-4" :disabled="isProcessing">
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
import { useCartStore } from '../stores/cart'
import { useCheckoutStore } from '../stores/checkoutStore'
import { makePayment, verifyPayment } from '@/services/customer/PaymentService'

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

// ─── Step 1: Load Razorpay Script ────────────────────────────────────────────
function loadRazorpayScript() {
  return new Promise((resolve) => {
    if (window.Razorpay) return resolve(true)
    const script = document.createElement('script')
    script.src = 'https://checkout.razorpay.com/v1/checkout.js'
    script.onload = () => resolve(true)
    script.onerror = () => resolve(false)
    document.body.appendChild(script)
  })
}

// ─── Step 2: Call Backend to Create Order ────────────────────────────────────
const confirmOrder = async () => {
  // card/upi both go as 'online' — backend only needs cod vs online
  const method = paymentMethod.value === 'cod' ? 'cod' : 'online'

  return await makePayment({
    shipping_address_id: shippingId.value,
    payment_method: method,
  })
}

// ─── Step 3: Open Razorpay Modal ─────────────────────────────────────────────
const openRazorpay = (razorpayData) => {
  return new Promise((resolve, reject) => {
    const options = {
      key: razorpayData.key_id,
      amount: razorpayData.amount,
      currency: razorpayData.currency,
      order_id: razorpayData.razorpay_order_id,
      name: 'My Store',
      description: 'Order Payment',

      // pre-select method based on what user chose
      config: {
        display: {
          preferred_payment_instrument:
            paymentMethod.value === 'upi' ? { method: 'upi' } : { method: 'card' },
        },
      },

      prefill: {
        name: selectedShippingAddress.value?.name || '',
        contact: selectedShippingAddress.value?.phone || '',
      },

      theme: { color: '#212529' },

      // ✅ Payment success handler
      handler: (response) => resolve(response),

      modal: {
        // ❌ User closed the modal
        ondismiss: () => reject(new Error('Payment cancelled by user.')),
      },
    }

    new window.Razorpay(options).open()
  })
}

// ─── Step 4: Verify Payment with Backend ─────────────────────────────────────
const confirmVerify = async (razorpayResponse, orderId) => {
  return await verifyPayment({
    razorpay_order_id: razorpayResponse.razorpay_order_id,
    razorpay_payment_id: razorpayResponse.razorpay_payment_id,
    razorpay_signature: razorpayResponse.razorpay_signature,
    order_id: orderId,
  })
}

// ─── Main Handler ─────────────────────────────────────────────────────────────
const handlePayment = async () => {
  paymentError.value = ''
  paymentMessage.value = ''

  // Validation
  if (paymentMethod.value === 'card') {
    if (!cardNumber.value.trim() || !cardExpiry.value.trim() || !cardCvv.value.trim()) {
      paymentError.value = 'Please fill in all card details.'
      return
    }
  }

  if (paymentMethod.value === 'upi' && !upiId.value.trim()) {
    paymentError.value = 'Please enter your UPI ID.'
    return
  }

  if (!selectedShippingAddress.value) {
    paymentError.value = 'Please select a shipping address before payment.'
    return
  }

  isProcessing.value = true

  try {
    // ── COD Flow ──────────────────────────────────────────────────────────
    if (paymentMethod.value === 'cod') {
      const res = await confirmOrder()

      if (res?.data?.data?.status) {
        paymentMessage.value = 'Order placed successfully. Pay on delivery.'
        cartStore.clearCart?.()
        setTimeout(() => router.push('/'), 1500)
      } else {
        paymentError.value = res?.response?.data?.message || 'Order failed. Please try again.'
      }
      return
    }

    // ── Online Flow (card / upi) ───────────────────────────────────────────

    // 1. Load Razorpay SDK
    const loaded = await loadRazorpayScript()
    if (!loaded) {
      paymentError.value = 'Payment gateway failed to load. Check your internet connection.'
      return
    }

    // 2. Create order on backend → get Razorpay order details

    const orderRes = await confirmOrder()

    if (!orderRes?.data?.data?.status) {
      paymentError.value = orderRes?.response?.data?.message || 'Failed to initiate payment.'
      return
    }

    const razorpayData = orderRes.data.data.razorpay
    const ourOrderId = orderRes.data.data.order_id

    // 3. Open Razorpay modal — wait for user to pay
    const razorpayResponse = await openRazorpay(razorpayData)
    /*
      response 
    {  
      razorpay_payment_id: "pay_T2kA7nMiYJj7xo",
      razorpay_order_id: "order_T2k9V7W6bWi9Xh",
      razorpay_signature: "02bcd9396fc2e6b46dc715ffba77d119ceacf11d14ca141121cee42edfa545de"
    }
    */
    // 4. Verify signature on backend

    const verifyRes = await confirmVerify(razorpayResponse, ourOrderId)

    if (verifyRes?.data?.status) {
      paymentMessage.value = 'Payment successful! Your order is confirmed.'
      setTimeout(() => router.push('/'), 1500)
    } else {
      paymentError.value = 'Payment verification failed. Contact support.'
    }
  } catch (err) {
    // Handles modal dismiss or any error
    console.log('payment')
    console.log(err)
    paymentError.value = err.message || 'Something went wrong. Please try again.'
  } finally {
    isProcessing.value = false
  }
}

onMounted(() => {
  if (!selectedShippingAddress.value) {
    router.push('/shipping')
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
