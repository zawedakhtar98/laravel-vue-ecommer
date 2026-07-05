import { defineStore } from 'pinia'
import API from '@/services/customer/APIService'
import { ref } from 'vue'

export const useCheckoutStore = defineStore('checkout', () => {
  const address = ref([])
  const shippingId = ref(null)
  const selectedShippingAddress = ref('')

  const UserShippingAddressList = async () => {
    try {
      const resp = await API.get('/shipping-addresses')
      address.value = resp.data.data
      return resp.data.data
    } catch (err) {
      return err.response
    }
  }

  const selectedShipAddress = (id) => {
    const result = address.value.find((shipaddress) => shipaddress.id == id)
    shippingId.value = id
    selectedShippingAddress.value = result
    return result
  }

  return {
    UserShippingAddressList,
    selectedShipAddress,
    selectedShippingAddress,
    shippingId,
  }
})
