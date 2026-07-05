import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import API from '@/services/customer/APIService'

export const useCartStore = defineStore('cart', () => {
  const items = ref([])
  const error = ref(null)
  const errorMessage = ref('')

  const clearError = () => {
    error.value = null
    errorMessage.value = ''
  }

  const addToCart = async (formdata) => {
    const resp = await API.post('cart', formdata)
    if (resp.data && resp.data.data && resp.data.data.items) {
      items.value = resp.data.data.items
    }
    return resp.data
  }

  const fetchCartItems = async () => {
    try {
      const resp = await API.get('cart')
      if (resp.data && resp.data.data && resp.data.data.items) {
        items.value = resp.data.data.items
      }
      return items.value
    } catch (error) {
      console.error('Error fetching cart items:', error)
      return []
    }
  }

  const totalItems = computed(() => {
    return items.value.reduce((sum, item) => sum + item.quantity, 0)
  })

  const subtotal = computed(() => {
    return items.value.reduce((sum, item) => sum + item.price * item.quantity, 0)
  })

  const shippingCharge = 99

  const total = computed(() => subtotal.value + shippingCharge)

  async function incrementQty(id) {
    const item = items.value.find((i) => i.id === id)
    if (item) {
      item.quantity++
      try {
        const resp = await API.put('cart/' + id, { quantity: item.quantity })
        if (resp.data && resp.data.data) {
          clearError()
          if (Array.isArray(resp.data.data.items)) {
            items.value = resp.data.data.items
          } else if (Array.isArray(resp.data.data)) {
            items.value = resp.data.data
          }
        }
        return resp.data
      } catch (err) {
        item.quantity--

        // Handle stock error
        if (err.response?.status === 400) {
          error.value = err
          errorMessage.value = err.response?.data?.message || 'Insufficient stock available'
        } else if (err.response?.status === 409) {
          error.value = err
          errorMessage.value = 'Stock conflict: Product out of stock'
        } else {
          error.value = err
          errorMessage.value = err.response?.data?.message || 'Failed to update quantity'
        }

        console.error('Error incrementing quantity:', err)
        throw err
      }
    }
  }

  async function decrementQty(id) {
    const item = items.value.find((i) => i.id === id)
    if (item && item.quantity > 1) {
      const decQty = item.quantity - 1
      try {
        item.quantity--
        const resp = await API.put('cart/' + id, { quantity: decQty })
        if (resp.data && resp.data.data) {
          clearError()
          if (Array.isArray(resp.data.data.items)) {
            items.value = resp.data.data.items
          } else if (Array.isArray(resp.data.data)) {
            items.value = resp.data.data
          }
        }
        return items.value
      } catch (err) {
        item.quantity++
        error.value = err
        errorMessage.value = err.response?.data?.message || 'Error updating cart quantity'
        console.error('Error updating cart quantity:', err)
        return items.value
      }
    }
  }

  async function removeItem(id) {
    try {
      const respItemR = await API.delete('cart/' + id)
      if (respItemR.data && respItemR.data.data) {
        items.value = items.value.filter((item) => item.id !== id)
        return respItemR.data.data
      }
      return null
    } catch (err) {
      console.error('Error removing cart item:', err)
      throw err
    }
  }

  const checkout = async () => {
    try {
      const resp = await API.get('/cart/checkout')
      return resp.data
    } catch (err) {
      return err.response
    }
  }

  return {
    items,
    totalItems,
    subtotal,
    shippingCharge,
    total,
    error,
    errorMessage,
    clearError,
    incrementQty,
    decrementQty,
    removeItem,
    addToCart,
    checkout,
    fetchCartItems,
  }
})
