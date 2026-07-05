<template>
  <Navbar />
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="mb-4">
          <span class="badge bg-dark-subtle text-dark border">Step 2 of 3</span>
          <h2 class="mt-3 mb-1">Shipping Address</h2>
          <p class="text-muted mb-0">Add the delivery details for your order.</p>
        </div>

        <div class="row g-4" v-if="loading">
          <div class="col-12 text-center py-5">
            <div class="spinner-border text-dark" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>

        <div class="row g-4" v-else-if="cartItems.length === 0">
          <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
              <div class="card-body text-center py-5">
                <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                <h5 class="mb-2">Your cart is empty</h5>
                <p class="text-muted mb-4">
                  Add products to cart before choosing a shipping address.
                </p>
                <router-link to="/" class="btn btn-dark rounded-pill px-4"
                  >Continue Shopping</router-link
                >
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4" v-else>
          <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
              <div class="card-body p-4">
                <div v-if="hasSavedAddress" class="mb-3">
                  <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <h5 class="mb-0">Choose a saved address</h5>
                      <button
                        class="btn btn-sm btn-primary"
                        @click="showShippingModal"
                        data-bs-toggle="modal"
                        data-bs-target="#shippingModal"
                      >
                        Add New
                      </button>
                    </div>
                    <div class="list-group">
                      <label
                        v-for="address in shippingAddress"
                        :key="address.id"
                        class="list-group-item list-group-item-action d-flex gap-3 align-items-start"
                      >
                        <input
                          class="form-check-input mt-1"
                          type="radio"
                          name="saved-shipping-address"
                          :value="address.id"
                          v-model="selectedAddressId"
                          @change="chooseShippingAddress"
                        />
                        <span>
                          <strong>{{ address.name }}</strong>
                          <div class="small text-muted mt-1">
                            {{ address.address_line_1 }} {{ address.address_line_2 }}
                          </div>
                          <div class="small text-muted">
                            {{ address.city }}, {{ address.state }} - {{ address.pincode }}
                          </div>
                        </span>
                      </label>
                    </div>
                  </div>
                </div>

                <div v-if="submitMessage" class="alert alert-success py-2 mb-4">
                  {{ submitMessage }}
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3">
                  <router-link to="/cart" class="btn btn-outline-dark rounded-pill px-4"
                    >Back to Cart</router-link
                  >
                  <button
                    type="button"
                    class="btn btn-dark rounded-pill px-4"
                    @click="submitAddress"
                  >
                    Continue to Payment
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-3">
              <div class="card-header bg-dark text-white rounded-top-4">
                <h5 class="mb-0">Order Summary</h5>
              </div>
              <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-2">
                  <span>Subtotal ({{ totalItems }} items)</span>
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
                <!-- <p class="text-muted small mb-0">Estimated delivery: 2-4 working days</p> -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div
    class="modal modal-lg fade"
    id="shippingModal"
    tabindex="-1"
    aria-labelledby="shippingModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <!-- @click="showModal = true" -->
          <h5 class="modal-title" id="shippingModalLabel">Add new address</h5>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"
          ></button>
        </div>

        <form @submit.prevent="submitAddress">
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-6">
                <label class="form-label">Name</label>
                <input
                  type="text"
                  class="form-control"
                  placeholder="John"
                  v-model="shippingForm.name"
                />
                <span class="text-danger" v-if="errors.name">{{ errors.name }}</span>
              </div>

              <div class="col-6">
                <label class="form-label">Phone number</label>
                <input
                  type="tel"
                  class="form-control"
                  placeholder="+91 00000 00000"
                  v-model="shippingForm.phone"
                />
                <span class="text-danger" v-if="errors.phone">{{ errors.phone }}</span>
              </div>

              <div class="col-12">
                <label class="form-label">Address line 1</label>
                <input
                  type="text"
                  class="form-control"
                  placeholder="House / flat no., building name"
                  v-model="shippingForm.addressLine1"
                />
                <span class="text-danger" v-if="errors.addressLine1">{{
                  errors.addressLine1
                }}</span>
              </div>

              <div class="col-12">
                <label class="form-label"
                  >Address line 2
                  <span class="text-muted" style="font-size: 12px">(optional)</span></label
                >
                <input
                  type="text"
                  class="form-control"
                  placeholder="Street, area, locality"
                  v-model="shippingForm.addressLine2"
                />
                <span class="text-danger" v-if="errors.addressLine2">{{
                  errors.addressLine2
                }}</span>
              </div>

              <div class="col-6">
                <label class="form-label">City</label>
                <input
                  type="text"
                  class="form-control"
                  placeholder="Mumbai"
                  v-model="shippingForm.city"
                />
                <span class="text-danger" v-if="errors.city">{{ errors.city }}</span>
              </div>
              <div class="col-6">
                <label class="form-label">State</label>
                <select class="form-select" v-model="shippingForm.state">
                  <option value="">Select state</option>
                  <option v-for="(state, idx) in states" :key="idx" :value="state">
                    {{ state }}
                  </option>
                </select>
                <span class="text-danger" v-if="errors.state">{{ errors.state }}</span>
              </div>

              <div class="col-6">
                <label class="form-label">PIN code</label>
                <input
                  type="text"
                  class="form-control"
                  placeholder="400001"
                  maxlength="6"
                  v-model="shippingForm.pinCode"
                />
                <span class="text-danger" v-if="errors.pinCode">{{ errors.pinCode }}</span>
              </div>
              <div class="col-6">
                <label class="form-label">Country</label>
                <select class="form-select" v-model="shippingForm.country">
                  <option value="India" selected>India</option>
                </select>
                <span class="text-danger" v-if="errors.country">{{ errors.country }}</span>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              Cancel
            </button>
            <button type="submit" class="btn btn-primary px-4">Save address</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '../components/Navbar.vue'
import { useCartStore } from '../stores/cart'
import { useCheckoutStore } from '../stores/checkoutStore'
import API from '@/services/customer/APIService'

const cartStore = useCartStore()
const checkoutStore = useCheckoutStore()
const router = useRouter()
const loading = ref(true)
const submitMessage = ref('')

const shippingForm = reactive({
  name: '',
  phone: '',
  addressLine1: '',
  addressLine2: '',
  city: '',
  state: '',
  pinCode: '',
  country: 'India',
})

const errors = reactive({
  name: '',
  phone: '',
  addressLine1: '',
  city: '',
  state: '',
  pinCode: '',
  country: '',
})

const shippingAddress = ref([])
const hasSavedAddress = computed(
  () => Array.isArray(shippingAddress.value) && shippingAddress.value.length > 0,
)
const selectedAddressId = ref(null)
const selectedAddress = computed(() => {
  if (!hasSavedAddress.value || !selectedAddressId.value) {
    return null
  }

  return (
    shippingAddress.value.find(
      (address) => String(address.id) === String(selectedAddressId.value),
    ) || null
  )
})

const cartItems = computed(() => cartStore.items)
const totalItems = computed(() => cartStore.totalItems)
const subtotal = computed(() => Number(cartStore.subtotal).toFixed(2))
const shipping = computed(() => cartStore.shippingCharge)
const total = computed(() => Number(cartStore.total).toFixed(2))
const states = reactive([
  'Andhra Pradesh',
  'Bihar',
  'Delhi',
  'Goa',
  'Gujarat',
  'Haryana',
  'Karnataka',
  'Kerala',
  'Madhya Pradesh',
  'Maharashtra',
  'Punjab',
  'Rajasthan',
  'Tamil Nadu',
  'Telangana',
  'Uttar Pradesh',
  'West Bengal',
])

const proceedToPayment = () => {
  router.push('/payment')
}

const validateForm = () => {
  Object.keys(errors).forEach((key) => {
    errors[key] = ''
  })

  let valid = true

  if (!shippingForm.name.trim()) {
    errors.name = 'Full name is required.'
    valid = false
  }

  if (!shippingForm.phone.trim()) {
    errors.phone = 'Phone number is required.'
    valid = false
  }

  if (!shippingForm.addressLine1.trim()) {
    errors.addressLine1 = 'Address line 1 is required.'
    valid = false
  }

  if (!shippingForm.city.trim()) {
    errors.city = 'City is required.'
    valid = false
  }

  if (!shippingForm.state.trim()) {
    errors.state = 'State is required.'
    valid = false
  }

  if (!shippingForm.pinCode.trim()) {
    errors.pinCode = 'Pin code is required.'
    valid = false
  }

  if (!shippingForm.country.trim()) {
    errors.country = 'Country is required.'
    valid = false
  }

  return valid
}

const showShippingModal = () => {
  selectedAddressId.value = null
  submitMessage.value = ''
}

const submitAddress = async () => {
  const status = false

  if (selectedAddress.value) {
    console.log('select address conditon')
    submitMessage.value = 'Shipping address selected. You can now continue to payment.'
    proceedToPayment()
    return
  }

  if (!validateForm()) {
    submitMessage.value = ''
    return
  } else {
    const saveAdd = await API.post('shipping-addresses', shippingForm)
    if (saveAdd.status) {
      proceedToPayment()
      return
    }
    proceedToPayment()
    return
  }
}

const chooseShippingAddress = () => {
  const shipSelected = checkoutStore.selectedShipAddress(selectedAddressId.value)
  // console.log(selectedAddressId.value);
  return shipSelected
}

onMounted(async () => {
  loading.value = true
  const savedAddresses = await checkoutStore.UserShippingAddressList()
  shippingAddress.value = Array.isArray(savedAddresses) ? savedAddresses : []

  if (hasSavedAddress.value) {
    selectedAddressId.value = String(shippingAddress.value[0]?.id || '')
    // const shipSelected = checkoutStore.selectedShipAddress(selectedAddressId.value);
  }

  await cartStore.fetchCartItems()
  loading.value = false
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
